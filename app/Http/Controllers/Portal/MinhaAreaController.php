<?php

namespace App\Http\Controllers\Portal;

use App\Financeiro\FichaPagamento;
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

        $matriculasPorId = $matriculas->keyBy('id');
        $matriculaIds = $matriculas->pluck('id')->all();

        $notas = \App\Models\Nota::query()
            ->with(['avaliacao.disciplina', 'avaliacao.periodoAcademico'])
            ->whereIn('matricula_id', $matriculaIds)
            ->get();

        $slots = \App\Models\Avaliacao::SLOTS;

        $grupos = [];
        foreach ($notas as $nota) {
            $avaliacao = $nota->avaliacao;
            $disciplina = $avaliacao?->disciplina;
            if (! $avaliacao || ! $disciplina) {
                continue;
            }

            $matricula = $matriculasPorId->get($nota->matricula_id);
            $periodo = $avaliacao->periodoAcademico;
            $ano = $matricula?->anoLectivo?->nome;
            $periodoLabel = trim(($periodo?->nome ?? 'Sem período') . ($ano ? ' — ' . $ano : ''));
            $disciplinaId = $disciplina->id;
            $chave = ($periodo?->id ?? 0) . '|' . ($nota->matricula_id ?? 0);

            if (! isset($grupos[$chave])) {
                $grupos[$chave] = [
                    'label' => $periodoLabel,
                    'disciplinas' => [],
                ];
            }

            if (! isset($grupos[$chave]['disciplinas'][$disciplinaId])) {
                $grupos[$chave]['disciplinas'][$disciplinaId] = [
                    'nome' => $disciplina->nome,
                    'nivel' => $matricula?->nivel?->nome ?? '-',
                    'notas' => array_fill_keys(array_keys($slots), null),
                    'exame' => null,
                ];
            }

            $nomeAvaliacao = trim((string) $avaliacao->nome);
            $slotKey = array_search($nomeAvaliacao, $slots, true);
            if ($slotKey === false) {
                $slotKey = array_search(mb_strtolower($nomeAvaliacao), array_map('mb_strtolower', $slots), true);
            }

            if ($nomeAvaliacao === \App\Models\Avaliacao::EXAME) {
                $grupos[$chave]['disciplinas'][$disciplinaId]['exame'] = $nota->valor;
            } elseif ($slotKey !== false) {
                $grupos[$chave]['disciplinas'][$disciplinaId]['notas'][$slotKey] = $nota->valor;
            }
        }

        foreach ($grupos as &$grupo) {
            foreach ($grupo['disciplinas'] as &$disc) {
                $mediaTestes = $this->mediaSlots($disc['notas'], ['teste_1', 'teste_2', 'teste_3']);
                $mediaTrabalhos = $this->mediaSlots($disc['notas'], ['trabalho_1', 'trabalho_2', 'trabalho_3']);
                $mediaFinal = $this->mediaFinal($mediaTestes, $mediaTrabalhos);
                $disc['media'] = $mediaFinal;
                $disc['classificacao'] = $this->classificacaoLabel($mediaFinal, $disc['exame']);
            }
            unset($disc);
            uasort($grupo['disciplinas'], fn ($a, $b) => strcmp($a['nome'], $b['nome']));
        }
        unset($grupo);

        return view('portal.minhas-notas', [
            'estudante' => $estudante,
            'gruposNotas' => $grupos,
            'slots' => $slots,
        ]);
    }

    /**
     * @param  array<string, mixed>  $valores
     * @param  array<int, string>  $chaves
     */
    private function mediaSlots(array $valores, array $chaves): ?float
    {
        $preenchidos = [];
        foreach ($chaves as $chave) {
            $valor = $valores[$chave] ?? null;
            if ($valor !== null && $valor !== '') {
                $preenchidos[] = (float) $valor;
            }
        }

        return $preenchidos === [] ? null : array_sum($preenchidos) / count($preenchidos);
    }

    private function mediaFinal(?float $mediaTestes, ?float $mediaTrabalhos): ?float
    {
        if ($mediaTestes === null && $mediaTrabalhos === null) {
            return null;
        }
        if ($mediaTestes === null) {
            return $mediaTrabalhos;
        }
        if ($mediaTrabalhos === null) {
            return $mediaTestes;
        }

        return ($mediaTestes + $mediaTrabalhos) / 2;
    }

    private function classificacaoLabel(?float $media, mixed $exame = null): string
    {
        if ($media === null) {
            return '-';
        }

        if ($media >= 10) {
            return 'Admitido';
        }

        if ($exame !== null && $exame !== '' && (float) $exame >= 10) {
            return 'Admitido';
        }

        return 'Excluído';
    }

    public function mensalidades(Request $request): View|RedirectResponse
    {
        return $this->listarCobrancas($request, 'mensalidades');
    }

    public function emolumentos(Request $request): View|RedirectResponse
    {
        return $this->listarCobrancas($request, 'emolumentos');
    }

    private function listarCobrancas(Request $request, string $modo): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $tiposQuery = TipoEmolumento::query()
            ->where('activo', true)
            ->where('permite_auto_servico_aluno', true)
            ->orderBy('nome');

        $tiposQuery = $this->aplicarFiltroModoTipo($tiposQuery, $modo);
        $tipos = $tiposQuery->get();

        $cobrancasQuery = Cobranca::query()
            ->with(['tipoEmolumento', 'anoLectivo', 'recibo'])
            ->where('estudante_id', $estudante->id)
            ->whereHas('tipoEmolumento', fn ($q) => $this->aplicarFiltroModoTipo($q, $modo));

        $cobrancas = $cobrancasQuery->orderByDesc('id')->get();

        $config = $this->configModoCobranca($modo);

        return view('portal.minhas-cobrancas', [
            'estudante' => $estudante,
            'cobrancas' => $cobrancas,
            'tipos' => $tipos,
            'modo' => $modo,
            'titulo' => $config['titulo'],
            'subtitulo' => $config['subtitulo'],
            'gerarRoute' => $config['gerarRoute'],
            'reciboRoute' => 'portal.cobrancas.recibo',
            'labelGerar' => $config['labelGerar'],
            'labelEmolumento' => $config['labelEmolumento'],
            'mostrarPeriodo' => $config['mostrarPeriodo'],
            'vazio' => $config['vazio'],
        ]);
    }

    public function gerarMensalidade(Request $request, ReferenciaCobrancaGerador $gerador): RedirectResponse
    {
        return $this->gerarCobrancaPorModo($request, $gerador, 'mensalidades');
    }

    public function gerarEmolumento(Request $request, ReferenciaCobrancaGerador $gerador): RedirectResponse
    {
        return $this->gerarCobrancaPorModo($request, $gerador, 'emolumentos');
    }

    public function gerarMensalidadesAno(Request $request, ReferenciaCobrancaGerador $gerador): RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $dados = $request->validate([
            'tipo_emolumento_id' => ['required', 'integer', Rule::exists('tipos_emolumento', 'id')],
            'ano_referencia' => ['required', 'integer', 'min:2020', 'max:2100'],
        ], [
            'ano_referencia.required' => 'Indique o ano para gerar as mensalidades.',
        ]);

        $tipo = TipoEmolumento::query()
            ->where('id', $dados['tipo_emolumento_id'])
            ->where('activo', true)
            ->where('permite_auto_servico_aluno', true)
            ->where(function ($q) {
                $q->where('codigo', 'like', '%MENSAL%')
                    ->orWhere('nome', 'like', '%Mensal%');
            })
            ->firstOrFail();

        $matricula = Matricula::query()
            ->where('estudante_id', $estudante->id)
            ->orderByDesc('id')
            ->first();

        $cursoId = $matricula?->curso_id ?? $estudante->curso_id;
        $anoLectivoId = $matricula?->ano_lectivo_id;

        $preco = $this->resolverPreco($tipo->id, $cursoId, $anoLectivoId);
        if (! $preco) {
            return back()->withErrors(['tipo_emolumento_id' => 'Não existe preço configurado para esta mensalidade. Contacte a Tesouraria/Secretaria.'])->withInput();
        }

        $ano = (int) $dados['ano_referencia'];
        $criadas = 0;
        $existentes = 0;

        DB::transaction(function () use ($estudante, $matricula, $tipo, $preco, $anoLectivoId, $gerador, $request, $ano, &$criadas, &$existentes) {
            for ($mes = 1; $mes <= 12; $mes++) {
                $periodo = sprintf('%04d-%02d', $ano, $mes);

                $duplicado = Cobranca::query()
                    ->where('estudante_id', $estudante->id)
                    ->where('tipo_emolumento_id', $tipo->id)
                    ->where('periodo_referencia', $periodo)
                    ->whereIn('estado', [Cobranca::ESTADO_PENDENTE, Cobranca::ESTADO_PAGA])
                    ->lockForUpdate()
                    ->exists();

                if ($duplicado) {
                    $existentes++;
                    continue;
                }

                Cobranca::query()->create([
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
                $criadas++;
            }
        });

        $mensagem = "Mensalidades geradas para {$ano}: {$criadas} criada(s).";
        if ($existentes > 0) {
            $mensagem .= " {$existentes} já existia(m) e foi(foram) mantida(s).";
        }

        return redirect()->route('portal.mensalidades')->with('status', $mensagem);
    }

    private function gerarCobrancaPorModo(Request $request, ReferenciaCobrancaGerador $gerador, string $modo): RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $regras = [
            'tipo_emolumento_id' => ['required', 'integer', Rule::exists('tipos_emolumento', 'id')],
            'matricula_id' => ['nullable', 'integer', Rule::exists('matriculas', 'id')],
        ];
        if ($modo === 'mensalidades') {
            $regras['periodo_referencia'] = ['required', 'string', 'max:7', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'];
        } else {
            $regras['periodo_referencia'] = ['nullable', 'string', 'max:7', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'];
        }

        $dados = $request->validate($regras, [
            'periodo_referencia.required' => 'Indique o mês de referência da mensalidade (AAAA-MM).',
            'periodo_referencia.regex' => 'O período de referência deve ter o formato AAAA-MM (ex.: 2026-03).',
        ]);

        $tipoQuery = TipoEmolumento::query()
            ->where('id', $dados['tipo_emolumento_id'])
            ->where('activo', true)
            ->where('permite_auto_servico_aluno', true);
        $tipoQuery = $this->aplicarFiltroModoTipo($tipoQuery, $modo);
        $tipo = $tipoQuery->firstOrFail();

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

        return redirect()->route('portal.cobrancas.ficha', $cobranca)
            ->with('status', "Referência gerada: {$cobranca->referencia} ({$cobranca->valorFormatado()}).");
    }

    private function aplicarFiltroModoTipo($query, string $modo)
    {
        if ($modo === 'mensalidades') {
            return $query->where(function ($q) {
                $q->where('codigo', 'like', '%MENSAL%')
                    ->orWhere('nome', 'like', '%Mensal%');
            });
        }

        return $query->where(function ($q) {
            $q->where(function ($qq) {
                $qq->where('codigo', 'not like', '%MENSAL%')
                    ->where('nome', 'not like', '%Mensal%');
            })->orWhereNull('codigo');
        })->where(function ($q) {
            $q->where('codigo', 'not like', '%MATRIC%')
                ->where('nome', 'not like', '%Matric%');
        });
    }

    private function configModoCobranca(string $modo): array
    {
        if ($modo === 'mensalidades') {
            return [
                'titulo' => 'Mensalidades',
                'subtitulo' => 'Mensalidades geradas por mês. Consulte e gere a referência da sua mensalidade.',
                'gerarRoute' => 'portal.mensalidades.gerar',
                'labelGerar' => 'Gerar referência de mensalidade',
                'labelEmolumento' => 'Mensalidade',
                'mostrarPeriodo' => true,
                'vazio' => 'Ainda não tem mensalidades geradas.',
            ];
        }

        return [
            'titulo' => 'Pagamento de Emolumentos',
            'subtitulo' => 'Taxas e emolumentos (certificados, declarações, taxas de recorrência, entre outros).',
            'gerarRoute' => 'portal.emolumentos.gerar',
            'labelGerar' => 'Gerar referência de emolumento',
            'labelEmolumento' => 'Emolumento',
            'mostrarPeriodo' => false,
            'vazio' => 'Ainda não tem emolumentos gerados.',
        ];
    }

    public function fichaPagamento(Request $request, FichaPagamento $fichaPagamento, int $cobranca): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $cobranca = $this->cobrancaDoEstudante($estudante->id, $cobranca);
        $cobranca->load(['estudante.curso', 'tipoEmolumento']);

        return view('portal.ficha-pagamento', [
            'cobranca' => $cobranca,
            'pag' => $fichaPagamento->paraCobranca($cobranca),
        ]);
    }

    public function descarregarFichaPagamento(Request $request, FichaPagamento $fichaPagamento, int $cobranca): Response|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $cobranca = $this->cobrancaDoEstudante($estudante->id, $cobranca);
        $cobranca->load(['estudante.curso', 'tipoEmolumento']);

        $pdf = Pdf::loadView('portal.ficha-pagamento-pdf', [
            'cobranca' => $cobranca,
            'pag' => $fichaPagamento->paraCobranca($cobranca),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('ficha-pagamento-' . preg_replace('/[^A-Za-z0-9\-]/', '_', $cobranca->referencia) . '.pdf');
    }

    private function cobrancaDoEstudante(int $estudanteId, int $cobrancaId): Cobranca
    {
        return Cobranca::query()
            ->where('id', $cobrancaId)
            ->where('estudante_id', $estudanteId)
            ->firstOrFail();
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

    public function situacaoFinanceira(Request $request): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $cobrancas = Cobranca::query()
            ->with(['tipoEmolumento', 'anoLectivo', 'recibo'])
            ->where('estudante_id', $estudante->id)
            ->where('estado', Cobranca::ESTADO_PENDENTE)
            ->orderByRaw('data_vencimento is null')
            ->orderBy('data_vencimento')
            ->orderByDesc('id')
            ->get();

        $hoje = now()->toDateString();
        $totalPendente = (int) $cobrancas->sum('valor_centavos');
        $totalAtrasado = (int) $cobrancas
            ->filter(fn ($c) => $c->data_vencimento && $c->data_vencimento->toDateString() < $hoje)
            ->sum('valor_centavos');
        $qtdAtrasadas = $cobrancas
            ->filter(fn ($c) => $c->data_vencimento && $c->data_vencimento->toDateString() < $hoje)
            ->count();

        return view('portal.situacao-financeira', [
            'estudante' => $estudante,
            'cobrancas' => $cobrancas,
            'totalPendente' => $totalPendente,
            'totalAtrasado' => $totalAtrasado,
            'qtdAtrasadas' => $qtdAtrasadas,
        ]);
    }

    public function meusDados(Request $request): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $estudante->load(['curso', 'utilizador']);

        $matricula = Matricula::query()
            ->with(['anoLectivo', 'curso', 'nivel', 'turma'])
            ->where('estudante_id', $estudante->id)
            ->orderByDesc('id')
            ->first();

        return view('portal.meus-dados', [
            'estudante' => $estudante,
            'matricula' => $matricula,
        ]);
    }

    public function emBreve(Request $request, ?string $pagina = null): View|RedirectResponse
    {
        $estudante = $this->estudanteDoUtilizador($request);
        if (! $estudante) {
            return redirect()->route('painel')->withErrors(['portal' => 'A sua conta não está associada a um registo de estudante. Contacte a Secretaria.']);
        }

        $titulos = [
            'exames' => 'Exames',
            'avaliacao-docente' => 'Avaliação do Corpo Docente',
            'inscricoes' => 'Inscrições',
            'horarios' => 'Horários',
            'material-academico' => 'Material Académico',
            'actividades' => 'Actividades',
            'dados-estudante' => 'Dados do Estudante',
            'plano-curricular' => 'Plano Curricular',
            'certificado' => 'Certificado',
            'pedidos' => 'Pedidos',
            'avisos' => 'Avisos',
            'personalizacoes' => 'Personalizações',
            'historico-sessoes' => 'Histórico de sessões',
        ];

        $titulo = $titulos[$pagina] ?? 'Página';

        return view('portal.em-breve', [
            'estudante' => $estudante,
            'titulo' => $titulo,
        ]);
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
