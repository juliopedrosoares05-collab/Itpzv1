<?php

namespace App\Http\Controllers\Estudantes;

use App\Estudantes\NumeroEstudanteGerador;
use App\Http\Controllers\Controller;
use App\Mail\Estudantes\ConfirmacaoPreRegistoMail;
use App\Models\Curso;
use App\Models\Estudante;
use App\Models\PreRegistoEstudante;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PreRegistoController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q', ''));
        $estado = (string) $request->query('estado', PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR);
        $cursoId = $request->query('curso_id');

        $preRegistos = PreRegistoEstudante::query()
            ->with(['curso', 'estudante'])
            ->when($pesquisa !== '', function ($query) use ($pesquisa) {
                $query->where(function ($q) use ($pesquisa) {
                    $q->where('nome_completo', 'like', "%{$pesquisa}%")
                        ->orWhere('codigo_protocolo', 'like', "%{$pesquisa}%")
                        ->orWhere('utilizador_consulta', 'like', "%{$pesquisa}%")
                        ->orWhere('numero_documento', 'like', "%{$pesquisa}%");
                });
            })
            ->when($estado !== '', fn ($q) => $q->where('estado', $estado))
            ->when($cursoId, fn ($q) => $q->where('curso_id', $cursoId))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('estudantes.pre-registos.index', [
            'preRegistos' => $preRegistos,
            'cursos' => Curso::query()->orderBy('nome')->get(),
            'pesquisa' => $pesquisa,
            'estado' => $estado,
            'cursoId' => $cursoId,
        ]);
    }

    public function show(PreRegistoEstudante $preRegisto): View
    {
        $preRegisto->load(['curso', 'estudante.utilizador', 'confirmadoPor']);

        return view('estudantes.pre-registos.show', [
            'preRegisto' => $preRegisto,
            'anoIngressoPadrao' => (int) now()->format('Y'),
        ]);
    }

    public function confirmar(Request $request, PreRegistoEstudante $preRegisto, NumeroEstudanteGerador $gerador): RedirectResponse
    {
        $dados = $request->validate([
            'ano_ingresso' => ['required', 'integer', 'min:2000', 'max:2100'],
        ], [
            'ano_ingresso.required' => 'Indique o ano de ingresso.',
            'ano_ingresso.integer' => 'O ano de ingresso deve ser um número.',
        ]);

        if ($preRegisto->estado !== PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR) {
            return redirect()
                ->route('pre-registos.show', $preRegisto)
                ->with('erro', 'Este pré-registo já foi confirmado ou não está disponível para confirmação.');
        }

        $senhaTemporaria = $this->gerarSenhaTemporaria();

        $resultado = DB::transaction(function () use ($preRegisto, $dados, $gerador, $request, $senhaTemporaria) {
            $preRegistoBloqueado = PreRegistoEstudante::query()
                ->whereKey($preRegisto->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($preRegistoBloqueado->estado !== PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR) {
                return ['ja_confirmado' => true, 'preRegisto' => $preRegistoBloqueado];
            }

            $anoIngresso = (int) $dados['ano_ingresso'];
            $numero = $gerador->gerar((int) $preRegistoBloqueado->curso_id, $anoIngresso);

            $user = User::query()->create([
                'nome' => $preRegistoBloqueado->nome_completo,
                'utilizador' => $numero,
                'email' => $preRegistoBloqueado->email,
                'telefone' => $preRegistoBloqueado->telefone ? '+258' . preg_replace('/\D+/', '', $preRegistoBloqueado->telefone) : null,
                'senha' => Hash::make($senhaTemporaria),
                'deve_alterar_senha' => true,
                'activo' => true,
            ]);
            $user->syncRoles([User::PERFIL_ALUNO]);

            $estudante = Estudante::query()->create([
                'numero_estudante' => $numero,
                'nome_completo' => $preRegistoBloqueado->nome_completo,
                'data_nascimento' => $preRegistoBloqueado->data_nascimento,
                'sexo' => $preRegistoBloqueado->sexo,
                'tipo_documento' => $preRegistoBloqueado->tipo_documento,
                'numero_documento' => $preRegistoBloqueado->numero_documento,
                'bi_numero' => $preRegistoBloqueado->tipo_documento === 'BI' ? $preRegistoBloqueado->numero_documento : null,
                'email' => $preRegistoBloqueado->email,
                'telefone' => $preRegistoBloqueado->telefone ? '+258' . preg_replace('/\D+/', '', $preRegistoBloqueado->telefone) : null,
                'endereco' => $preRegistoBloqueado->morada,
                'curso_id' => $preRegistoBloqueado->curso_id,
                'ano_ingresso' => $anoIngresso,
                'regime' => $preRegistoBloqueado->regime,
                'centro' => $preRegistoBloqueado->centro,
                'activo' => true,
                'utilizador_id' => $user->id,
                'registado_por' => $request->user()->id,
            ]);

            $preRegistoBloqueado->forceFill([
                'estado' => PreRegistoEstudante::ESTADO_CONFIRMADO,
                'estudante_id' => $estudante->id,
                'confirmado_por' => $request->user()->id,
                'confirmado_em' => now(),
            ])->save();

            return [
                'ja_confirmado' => false,
                'preRegisto' => $preRegistoBloqueado,
                'estudante' => $estudante,
                'senha' => $senhaTemporaria,
            ];
        });

        if (! empty($resultado['ja_confirmado'])) {
            return redirect()
                ->route('pre-registos.show', $preRegisto)
                ->with('erro', 'Este pré-registo já foi confirmado.');
        }

        $estudante = $resultado['estudante'];
        $preRegisto->refresh()->load('curso');

        $notaEmail = 'Sem email do candidato (entregue as credenciais manualmente).';
        if (! empty($preRegisto->email)) {
            try {
                Mail::to($preRegisto->email)->send(new ConfirmacaoPreRegistoMail(
                    preRegisto: $preRegisto,
                    estudante: $estudante,
                    senhaTemporaria: $resultado['senha'],
                    reenviando: false,
                ));
                $preRegisto->forceFill(['email_confirmacao_enviado_em' => now()])->save();
                $notaEmail = "Email de confirmação enviado para {$preRegisto->email}.";
            } catch (\Throwable $e) {
                Log::warning('Falha ao enviar email de confirmação de pré-registo.', [
                    'pre_registo_id' => $preRegisto->id,
                    'email' => $preRegisto->email,
                    'erro' => $e->getMessage(),
                ]);
                $notaEmail = 'Confirmação concluída, mas falhou o envio do email (entregue as credenciais manualmente).';
            }
        }

        return redirect()
            ->route('pre-registos.show', $preRegisto)
            ->with('status', "Pré-registo confirmado com sucesso. Nº de estudante: {$estudante->numero_estudante}. Utilizador: {$estudante->numero_estudante}. Senha temporária: {$resultado['senha']} (deve ser alterada no primeiro acesso). {$notaEmail}");
    }

    public function reenviarEmail(PreRegistoEstudante $preRegisto): RedirectResponse
    {
        $preRegisto->load(['curso', 'estudante']);

        if ($preRegisto->estado !== PreRegistoEstudante::ESTADO_CONFIRMADO || ! $preRegisto->estudante) {
            return redirect()->route('pre-registos.show', $preRegisto)
                ->with('erro', 'Só é possível reenviar email para pré-registos confirmados.');
        }

        if (empty($preRegisto->email)) {
            return redirect()->route('pre-registos.show', $preRegisto)
                ->with('erro', 'Este pré-registo não tem email associado.');
        }

        try {
            Mail::to($preRegisto->email)->send(new ConfirmacaoPreRegistoMail(
                preRegisto: $preRegisto,
                estudante: $preRegisto->estudante,
                senhaTemporaria: null,
                reenviando: true,
            ));
            $preRegisto->forceFill(['email_confirmacao_enviado_em' => now()])->save();

            return redirect()->route('pre-registos.show', $preRegisto)
                ->with('status', "Email reenviado para {$preRegisto->email} (sem senha; inclui apenas nº de estudante e instruções).");
        } catch (\Throwable $e) {
            Log::warning('Falha ao reenviar email de confirmação de pré-registo.', [
                'pre_registo_id' => $preRegisto->id,
                'email' => $preRegisto->email,
                'erro' => $e->getMessage(),
            ]);

            return redirect()->route('pre-registos.show', $preRegisto)
                ->with('erro', 'Falha ao reenviar o email. Verifique a configuração de correio.');
        }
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
}
