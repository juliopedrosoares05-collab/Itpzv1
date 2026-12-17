<?php

namespace App\Http\Controllers\Portal;

use App\Financeiro\ReferenciaCobrancaGerador;
use App\Http\Controllers\Controller;
use App\Models\Cobranca;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\Recibo;
use App\Models\TabelaPreco;
use App\Models\TipoEmolumento;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MinhaAreaController extends Controller
{
    public function matriculas(Request $request): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }
        $matriculas = Matricula::query()
            ->with(['anoLectivo', 'curso', 'nivel', 'turma'])
            ->where('estudante_id', $estudante->id)
            ->orderByDesc('id')
            ->get();

        return view('portal.minhas-matriculas', compact('estudante', 'matriculas'));
    }

    public function notas(Request $request): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }
        $matriculas = Matricula::query()
            ->with(['anoLectivo', 'curso', 'nivel', 'turma'])
            ->where('estudante_id', $estudante->id)
            ->orderByDesc('id')
            ->get();

        $matriculaIds = $matriculas->pluck('id')->all();
        $notas = \App\Models\Nota::query()
            ->with(['avaliacao.disciplina', 'avaliacao.turma', 'avaliacao.periodoAcademico', 'matricula.anoLectivo'])
            ->whereIn('matricula_id', $matriculaIds)
            ->get()
            ->sortByDesc(fn ($n) => $n->avaliacao?->data_avaliacao?->format('Y-m-d') ?? '');

        return view('portal.minhas-notas', compact('estudante', 'matriculas', 'notas'));
    }

    public function cobrancas(Request $request): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }
        $cobrancas = Cobranca::query()
            ->with(['tipoEmolumento', 'anoLectivo', 'matricula'])
            ->where('estudante_id', $estudante->id)
            ->orderByDesc('id')
            ->get();

        $tipos = TipoEmolumento::query()
            ->where('activo', true)
            ->where('permite_auto_servico_aluno', true)
            ->orderBy('nome')
            ->get();

        $matriculas = Matricula::query()
            ->with(['anoLectivo', 'curso', 'nivel'])
            ->where('estudante_id', $estudante->id)
            ->orderByDesc('id')
            ->get();

        return view('portal.minhas-cobrancas', compact('estudante', 'cobrancas', 'tipos', 'matriculas'));
    }

    public function gerarCobranca(Request $request, ReferenciaCobrancaGerador $gerador): RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $dados = $request->validate([
            'tipo_emolumento_id' => ['required', 'integer', Rule::exists('tipos_emolumento', 'id')],
            'matricula_id' => ['nullable', 'integer', Rule::exists('matriculas', 'id')],
            'periodo_referencia' => ['nullable', 'string', 'max:7', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ], [
            'periodo_referencia.regex' => 'O período de referência deve ter o formato AAAA-MM (ex.: 2026-03).',
        ]);

        $tipo = TipoEmolumento::query()
            ->where('id', $dados['tipo_emolumento_id'])
            ->where('activo', true)
            ->where('permite_auto_servico_aluno', true)
            ->firstOrFail();

        $matricula = null;
        if (! empty($dados['matricula_id'])) {
            $matricula = Matricula::query()
                ->where('id', $dados['matricula_id'])
                ->where('estudante_id', $estudante->id)
                ->firstOrFail();
        } else {
            $matricula = Matricula::query()
                ->where('estudante_id', $estudante->id)
                ->orderByDesc('id')
                ->first();
        }

        $cursoId = $matricula?->curso_id ?? $estudante->curso_id;
        $anoLectivoId = $matricula?->ano_lectivo_id;

        $preco = $this->resolverPreco($tipo->id, $cursoId, $anoLectivoId);
        if (! $preco) {
            return back()->withErrors(['tipo_emolumento_id' => 'Não existe preço configurado para este emolumento. Contacte a Tesouraria/Secretaria.'])->withInput();
        }

        $periodo = $dados['periodo_referencia'] ?? null;

        $cobranca = DB::transaction(function () use ($estudante, $matricula, $tipo, $preco, $anoLectivoId, $periodo, $gerador, $request) {
            if (! empty($periodo)) {
                $duplicado = Cobranca::query()
                    ->where('estudante_id', $estudante->id)
                    ->where('tipo_emolumento_id', $tipo->id)
                    ->where('periodo_referencia', $periodo)
                    ->whereIn('estado', [Cobranca::ESTADO_PENDENTE, Cobranca::ESTADO_PAGA])
                    ->lockForUpdate()
                    ->first();

                if ($duplicado) {
                    throw ValidationException::withMessages([
                        'periodo_referencia' => 'Já existe uma referência ' . $duplicado->estado . ' para este período (' . $duplicado->referencia . ').',
                    ]);
                }
            }

            return Cobranca::query()->create([
                'estudante_id' => $estudante->id,
                'matricula_id' => $matricula?->id,
                'tipo_emolumento_id' => $tipo->id,
                'ano_lectivo_id' => $anoLectivoId,
                'periodo_referencia' => $periodo,
                'referencia' => $gerador->gerar(),
                'descricao' => $tipo->nome,
                'valor_centavos' => $preco->valor_centavos,
                'estado' => Cobranca::ESTADO_PENDENTE,
                'registado_por' => $request->user()->id,
            ]);
        });

        return redirect()->route('portal.minhas-cobrancas')->with('status', "Referência gerada: {$cobranca->referencia} ({$cobranca->valorFormatado()}).");
    }

    public function descarregarRecibo(Request $request, Recibo $recibo): Response|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante || $recibo->cobranca?->estudante_id !== $estudante->id) {
            abort(403);
        }

        $recibo->load(['cobranca.estudante.curso', 'cobranca.tipoEmolumento', 'cobranca.anoLectivo', 'cobranca.matricula', 'emitidoPor', 'cobranca.confirmadoPor']);
        $pdf = Pdf::loadView('financeiro.recibos.pdf', [
            'recibo' => $recibo,
            'instituto' => config('instituto'),
        ])->setPaper('a4', 'portrait');

        $nome = 'recibo-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $recibo->numero_recibo) . '.pdf';
        return $pdf->download($nome);
    }

    private function resolverPreco(int $tipoId, ?int $cursoId, ?int $anoLectivoId): ?TabelaPreco
    {
        // Mais específico primeiro: tipo+curso+ano, depois tipo+curso, depois tipo+ano, depois tipo geral
        $base = TabelaPreco::query()->where('tipo_emolumento_id', $tipoId)->where('activo', true);

        $candidatos = [
            ['curso_id' => $cursoId, 'ano_lectivo_id' => $anoLectivoId],
            ['curso_id' => $cursoId, 'ano_lectivo_id' => null],
            ['curso_id' => null, 'ano_lectivo_id' => $anoLectivoId],
            ['curso_id' => null, 'ano_lectivo_id' => null],
        ];

        foreach ($candidatos as $c) {
            if ($c['curso_id'] === null && $c['ano_lectivo_id'] === null) {
                $q = (clone $base)->whereNull('curso_id')->whereNull('ano_lectivo_id');
            } elseif ($c['curso_id'] !== null && $c['ano_lectivo_id'] !== null) {
                $q = (clone $base)->where('curso_id', $c['curso_id'])->where('ano_lectivo_id', $c['ano_lectivo_id']);
            } elseif ($c['curso_id'] !== null) {
                $q = (clone $base)->where('curso_id', $c['curso_id'])->whereNull('ano_lectivo_id');
            } else {
                $q = (clone $base)->whereNull('curso_id')->where('ano_lectivo_id', $c['ano_lectivo_id']);
            }
            $preco = $q->orderByDesc('id')->first();
            if ($preco) {
                return $preco;
            }
        }

        return null;
    }

    private function estudanteDoUtilizador(Request $request): ?Estudante
    {
        return Estudante::query()->where('utilizador_id', $request->user()->id)->first();
    }
}
