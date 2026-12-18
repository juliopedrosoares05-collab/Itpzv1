<?php

namespace App\Http\Controllers\Financeiro;

use App\Financeiro\NumeroReciboGerador;
use App\Financeiro\ReferenciaCobrancaGerador;
use App\Http\Controllers\Controller;
use App\Models\AnoLectivo;
use App\Models\Cobranca;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\PreRegistoEstudante;
use App\Mail\Estudantes\ConfirmacaoPreRegistoMail;
use App\Models\Recibo;
use App\Models\TabelaPreco;
use App\Models\TipoEmolumento;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CobrancaController extends Controller
{
    public function index(Request $request): View
    {
        $cobrancas = Cobranca::query()
            ->with(['estudante', 'tipoEmolumento', 'anoLectivo', 'matricula'])
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->string('estado')))
            ->when($request->filled('tipo_emolumento_id'), fn ($q) => $q->where('tipo_emolumento_id', $request->integer('tipo_emolumento_id')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $termo = trim((string) $request->query('q'));
                $q->where(function ($qq) use ($termo) {
                    $qq->where('referencia', 'like', "%{$termo}%")
                        ->orWhereHas('estudante', function ($qe) use ($termo) {
                            $qe->where('nome_completo', 'like', "%{$termo}%")
                                ->orWhere('numero_estudante', 'like', "%{$termo}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('financeiro.cobrancas.index', [
            'cobrancas' => $cobrancas,
            'tipos' => TipoEmolumento::query()->orderBy('nome')->get(),
        ]);
    }

    public function create(): View
    {
        return view('financeiro.cobrancas.create', [
            'estudantes' => Estudante::query()->where('activo', true)->orderBy('nome_completo')->get(),
            'tipos' => TipoEmolumento::query()->where('activo', true)->orderBy('nome')->get(),
            'anos' => AnoLectivo::query()->where('activo', true)->orderByDesc('nome')->get(),
            'matriculas' => Matricula::query()->with(['estudante', 'anoLectivo'])->orderByDesc('id')->limit(200)->get(),
        ]);
    }

    public function store(Request $request, ReferenciaCobrancaGerador $gerador): RedirectResponse
    {
        $dados = $request->validate([
            'estudante_id' => ['required', 'integer', Rule::exists('estudantes', 'id')],
            'matricula_id' => ['nullable', 'integer', Rule::exists('matriculas', 'id')],
            'tipo_emolumento_id' => ['required', 'integer', Rule::exists('tipos_emolumento', 'id')],
            'ano_lectivo_id' => ['nullable', 'integer', Rule::exists('anos_lectivos', 'id')],
            'periodo_referencia' => ['nullable', 'string', 'max:7', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'descricao' => ['required', 'string', 'max:255'],
            'valor_mzn' => ['required', 'numeric', 'min:0.01'],
            'data_vencimento' => ['nullable', 'date'],
            'observacao' => ['nullable', 'string', 'max:500'],
        ], [
            'periodo_referencia.regex' => 'O período de referência deve ter o formato AAAA-MM (ex.: 2026-03).',
        ]);

        $cobranca = DB::transaction(function () use ($dados, $request, $gerador) {
            if (! empty($dados['periodo_referencia'])) {
                $duplicado = Cobranca::query()
                    ->where('estudante_id', $dados['estudante_id'])
                    ->where('tipo_emolumento_id', $dados['tipo_emolumento_id'])
                    ->where('periodo_referencia', $dados['periodo_referencia'])
                    ->whereIn('estado', [Cobranca::ESTADO_PENDENTE, Cobranca::ESTADO_PAGA])
                    ->lockForUpdate()
                    ->first();

                if ($duplicado) {
                    throw ValidationException::withMessages([
                        'periodo_referencia' => 'Já existe uma cobrança ' . $duplicado->estado . ' para este estudante/tipo/período (referência ' . $duplicado->referencia . ').',
                    ]);
                }
            }

            $dadosCriar = [
                'estudante_id' => $dados['estudante_id'],
                'matricula_id' => $dados['matricula_id'] ?? null,
                'tipo_emolumento_id' => $dados['tipo_emolumento_id'],
                'ano_lectivo_id' => $dados['ano_lectivo_id'] ?? null,
                'periodo_referencia' => $dados['periodo_referencia'] ?? null,
                'referencia' => $gerador->gerar(),
                'descricao' => $dados['descricao'],
                'valor_centavos' => (int) round(((float) $dados['valor_mzn']) * 100),
                'data_vencimento' => $dados['data_vencimento'] ?? null,
                'estado' => Cobranca::ESTADO_PENDENTE,
                'observacao' => $dados['observacao'] ?? null,
                'registado_por' => $request->user()->id,
            ];
            return Cobranca::query()->create($dadosCriar);
        });

        return redirect()->route('financeiro.cobrancas.show', $cobranca)->with('status', "Cobrança criada. Referência: {$cobranca->referencia}.");
    }

    public function show(Cobranca $cobranca): View
    {
        $cobranca->load(['estudante.curso', 'tipoEmolumento', 'anoLectivo', 'matricula', 'registadoPor', 'confirmadoPor', 'recibo.emitidoPor']);
        return view('financeiro.cobrancas.show', compact('cobranca'));
    }

    public function confirmarPagamento(Request $request, Cobranca $cobranca, NumeroReciboGerador $reciboGerador): RedirectResponse
    {
        $dados = $request->validate([
            'metodo_pagamento' => ['nullable', 'string', 'max:50'],
            'observacao' => ['nullable', 'string', 'max:500'],
        ]);

        $activacao = null;

        DB::transaction(function () use ($cobranca, $dados, $request, $reciboGerador, &$activacao) {
            $actual = Cobranca::query()->with(['estudante.utilizador', 'tipoEmolumento'])->lockForUpdate()->findOrFail($cobranca->id);
            if ($actual->estado === Cobranca::ESTADO_CANCELADA) {
                abort(409, 'Cobran?a cancelada n?o pode ser confirmada.');
            }
            if ($actual->estado !== Cobranca::ESTADO_PAGA) {
                $actual->update([
                    'estado' => Cobranca::ESTADO_PAGA,
                    'pago_em' => now(),
                    'metodo_pagamento' => $dados['metodo_pagamento'] ?? $actual->metodo_pagamento,
                    'observacao' => $dados['observacao'] ?? $actual->observacao,
                    'confirmado_por' => $request->user()->id,
                ]);
            }

            $reciboExiste = Recibo::query()->where('cobranca_id', $actual->id)->lockForUpdate()->exists();
            if (! $reciboExiste) {
                Recibo::query()->create([
                    'cobranca_id' => $actual->id,
                    'numero_recibo' => $reciboGerador->gerar(),
                    'emitido_em' => $actual->pago_em ?? now(),
                    'emitido_por' => $request->user()->id,
                    'valor_centavos' => $actual->valor_centavos,
                    'observacao' => $actual->observacao,
                ]);
            }

            $activacao = $this->prepararActivacaoContaEstudante($actual);
        });

        $mensagem = 'Pagamento confirmado com sucesso. Recibo emitido.';

        if ($activacao) {
            $mensagem .= ' ' . $this->activarContaEstudante($activacao);
        }

        return back()->with('status', $mensagem);
    }

    /**
     * @return array{user:User,estudante:Estudante,preRegisto:PreRegistoEstudante,senha:string}|null
     */
    private function prepararActivacaoContaEstudante(Cobranca $cobranca): ?array
    {
        $tipo = $cobranca->tipoEmolumento;
        $nomeTipo = mb_strtolower((string) ($tipo->codigo ?? '') . ' ' . (string) ($tipo->nome ?? ''));
        if (! str_contains($nomeTipo, 'matric')) {
            return null;
        }

        $estudante = $cobranca->estudante;
        if (! $estudante || ! $estudante->utilizador_id) {
            return null;
        }

        $user = User::query()->lockForUpdate()->find($estudante->utilizador_id);
        if (! $user || $user->activo || ! $user->hasRole(User::PERFIL_ALUNO)) {
            return null;
        }

        $preRegisto = PreRegistoEstudante::query()
            ->where('estudante_id', $estudante->id)
            ->where('estado', PreRegistoEstudante::ESTADO_CONFIRMADO)
            ->first();

        if (! $preRegisto) {
            return null;
        }

        $senha = $this->gerarSenhaTemporaria();
        $user->forceFill([
            'senha' => Hash::make($senha),
            'deve_alterar_senha' => true,
            'activo' => true,
        ])->save();

        return [
            'user' => $user,
            'estudante' => $estudante,
            'preRegisto' => $preRegisto,
            'senha' => $senha,
        ];
    }

    /**
     * @param array{user:User,estudante:Estudante,preRegisto:PreRegistoEstudante,senha:string} $activacao
     */
    private function activarContaEstudante(array $activacao): string
    {
        $user = $activacao['user'];
        $estudante = $activacao['estudante'];
        $preRegisto = $activacao['preRegisto'];
        $senha = $activacao['senha'];

        $notaEmail = 'Conta do estudante activada. Sem email (entregue as credenciais manualmente).';
        $destinatario = $user->email ?: $preRegisto->email;

        if (! empty($destinatario)) {
            try {
                Mail::to($destinatario)->send(new ConfirmacaoPreRegistoMail(
                    preRegisto: $preRegisto,
                    estudante: $estudante,
                    senhaTemporaria: $senha,
                    reenviando: false,
                ));
                $preRegisto->forceFill(['email_confirmacao_enviado_em' => now()])->save();
                $notaEmail = "Conta do estudante activada e credenciais enviadas para {$destinatario}.";
            } catch (\Throwable $e) {
                Log::warning('Falha ao enviar email de activa??o de conta do estudante.', [
                    'estudante_id' => $estudante->id,
                    'email' => $destinatario,
                    'erro' => $e->getMessage(),
                ]);
                $notaEmail = 'Conta do estudante activada, mas falhou o envio do email (entregue as credenciais manualmente).';
            }
        }

        return $notaEmail . " Utilizador: {$user->utilizador}. Senha tempor?ria: {$senha}.";
    }

    private function gerarSenhaTemporaria(): string
    {
        $letras = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $base = '';
        for ($i = 0; $i < 4; $i++) {
            $base .= $letras[random_int(0, strlen($letras) - 1)];
        }

        return $base . '@' . random_int(1000, 9999);
    }
    public function cancelar(Request $request, Cobranca $cobranca): RedirectResponse
    {
        DB::transaction(function () use ($cobranca, $request) {
            $actual = Cobranca::query()->lockForUpdate()->findOrFail($cobranca->id);
            if ($actual->estado === Cobranca::ESTADO_PAGA) {
                abort(409, 'Cobrança paga não pode ser cancelada.');
            }
            $actual->update([
                'estado' => Cobranca::ESTADO_CANCELADA,
                'observacao' => $request->input('observacao', $actual->observacao),
            ]);
        });

        return back()->with('status', 'Cobrança cancelada.');
    }
}
