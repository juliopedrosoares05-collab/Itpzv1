<?php

namespace App\Http\Controllers;

use App\Models\AnoLectivo;
use App\Models\AtribuicaoDocente;
use App\Models\Avaliacao;
use App\Models\Cobranca;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\Nota;
use App\Models\PreRegistoEstudante;
use App\Models\Recibo;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PainelController extends Controller
{
    public function __invoke(Request $request): View
    {
        $utilizador = $request->user();
        $perfil = $this->perfil($utilizador);

        $dados = match ($perfil) {
            'aluno' => $this->dadosAluno($utilizador),
            'professor' => $this->dadosProfessor($utilizador),
            'tesouraria' => $this->dadosTesouraria(),
            default => $this->dadosGestao(),
        };

        return view('painel', array_merge([
            'utilizador' => $utilizador,
            'perfil' => $perfil,
            'perfilLabel' => $utilizador->perfilLabel(),
        ], $dados));
    }

    private function perfil(User $utilizador): string
    {
        if ($utilizador->hasAnyRole([User::PERFIL_ADMINISTRADOR, User::PERFIL_DIRECAO, User::PERFIL_SECRETARIA])) {
            return 'gestao';
        }
        if ($utilizador->hasRole(User::PERFIL_TESOURARIA)) {
            return 'tesouraria';
        }
        if ($utilizador->hasRole(User::PERFIL_PROFESSOR)) {
            return 'professor';
        }

        return 'aluno';
    }

    private function dadosGestao(): array
    {
        $ano = AnoLectivo::query()->where('actual', true)->first();

        $indicadores = [
            ['rotulo' => 'Pré-registos pendentes', 'valor' => (string) PreRegistoEstudante::query()
                ->where('estado', PreRegistoEstudante::ESTADO_INSCRITO_POR_CADASTRAR)->count()],
            ['rotulo' => 'Estudantes activos', 'valor' => (string) Estudante::query()->where('activo', true)->count()],
            ['rotulo' => 'Matrículas no ano actual', 'valor' => (string) ($ano
                ? Matricula::query()->where('ano_lectivo_id', $ano->id)->where('estado', Matricula::ESTADO_MATRICULADO)->count()
                : 0)],
            ['rotulo' => 'Cobranças pendentes', 'valor' => (string) Cobranca::query()->where('estado', Cobranca::ESTADO_PENDENTE)->count()],
            ['rotulo' => 'Cobranças pagas', 'valor' => (string) Cobranca::query()->where('estado', Cobranca::ESTADO_PAGA)->count()],
            ['rotulo' => 'Recibos emitidos', 'valor' => (string) Recibo::query()->count()],
        ];

        return [
            'indicadores' => $indicadores,
            'links' => [
                ['rotulo' => 'Pré-registos', 'rota' => 'pre-registos.index', 'descricao' => 'Confirmar candidatos e emitir acesso definitivo.'],
                ['rotulo' => 'Estudantes', 'rota' => 'estudantes.index', 'descricao' => 'Consultar e gerir registos de estudantes.'],
                ['rotulo' => 'Matrículas', 'rota' => 'matriculas.index', 'descricao' => 'Inscrições e matrículas por ano lectivo.'],
                ['rotulo' => 'Anos lectivos', 'rota' => 'anos-lectivos.index', 'descricao' => 'Períodos, cursos e planos curriculares.'],
                ['rotulo' => 'Cobranças', 'rota' => 'financeiro.cobrancas.index', 'descricao' => 'Referências de pagamento e confirmação.'],
                ['rotulo' => 'Relatórios financeiros', 'rota' => 'financeiro.relatorios.index', 'descricao' => 'Resumos e exportação CSV.'],
            ],
            'aviso' => null,
        ];
    }

    private function dadosTesouraria(): array
    {
        $pendente = (int) (Cobranca::query()->where('estado', Cobranca::ESTADO_PENDENTE)->sum('valor_centavos') ?? 0);
        $pago = (int) (Cobranca::query()->where('estado', Cobranca::ESTADO_PAGA)->sum('valor_centavos') ?? 0);

        return [
            'indicadores' => [
                ['rotulo' => 'Cobranças pendentes', 'valor' => (string) Cobranca::query()->where('estado', Cobranca::ESTADO_PENDENTE)->count()],
                ['rotulo' => 'Valor pendente', 'valor' => $this->mzn($pendente)],
                ['rotulo' => 'Cobranças pagas', 'valor' => (string) Cobranca::query()->where('estado', Cobranca::ESTADO_PAGA)->count()],
                ['rotulo' => 'Valor pago', 'valor' => $this->mzn($pago)],
                ['rotulo' => 'Recibos emitidos', 'valor' => (string) Recibo::query()->count()],
            ],
            'links' => [
                ['rotulo' => 'Cobranças', 'rota' => 'financeiro.cobrancas.index', 'descricao' => 'Confirmar pagamentos e emitir recibos.'],
                ['rotulo' => 'Recibos', 'rota' => 'financeiro.recibos.index', 'descricao' => 'Comprovativos emitidos.'],
                ['rotulo' => 'Relatórios financeiros', 'rota' => 'financeiro.relatorios.index', 'descricao' => 'Resumos e exportação CSV.'],
                ['rotulo' => 'Tabela de preços', 'rota' => 'financeiro.tabelas-precos.index', 'descricao' => 'Valores por emolumento/curso/ano.'],
            ],
            'aviso' => null,
        ];
    }

    private function dadosProfessor(User $utilizador): array
    {
        $atribuicoes = AtribuicaoDocente::query()
            ->where('user_id', $utilizador->id)
            ->where('activo', true);

        $turmasIds = (clone $atribuicoes)->pluck('turma_id')->unique()->values()->all();
        $disciplinasIds = (clone $atribuicoes)->pluck('disciplina_id')->unique()->values()->all();

        $avaliacoes = Avaliacao::query()
            ->when($turmasIds === [], fn ($q) => $q->whereRaw('1 = 0'))
            ->when($turmasIds !== [], fn ($q) => $q->whereIn('turma_id', $turmasIds))
            ->count();

        return [
            'indicadores' => [
                ['rotulo' => 'Turmas atribuídas', 'valor' => (string) count($turmasIds)],
                ['rotulo' => 'Turmas activas', 'valor' => (string) Turma::query()->whereIn('id', $turmasIds)->where('activo', true)->count()],
                ['rotulo' => 'Disciplinas atribuídas', 'valor' => (string) count($disciplinasIds)],
                ['rotulo' => 'Avaliações nas minhas turmas', 'valor' => (string) $avaliacoes],
            ],
            'links' => [
                ['rotulo' => 'Avaliações', 'rota' => 'avaliacoes.index', 'descricao' => 'Lançar e consultar notas das suas turmas.'],
            ],
            'aviso' => null,
        ];
    }

    private function dadosAluno(User $utilizador): array
    {
        $estudante = Estudante::query()->where('utilizador_id', $utilizador->id)->first();

        if (! $estudante) {
            return [
                'indicadores' => [],
                'links' => [],
                'aviso' => 'A sua conta ainda não está associada a um registo de estudante. Contacte a Secretaria.',
            ];
        }

        $matriculas = Matricula::query()->where('estudante_id', $estudante->id)->pluck('id')->all();
        $matriculaActual = Matricula::query()
            ->with(['curso', 'anoLectivo'])
            ->where('estudante_id', $estudante->id)
            ->where('estado', Matricula::ESTADO_MATRICULADO)
            ->orderByDesc('id')
            ->first();

        $pendente = (int) (Cobranca::query()
            ->where('estudante_id', $estudante->id)
            ->where('estado', Cobranca::ESTADO_PENDENTE)
            ->sum('valor_centavos') ?? 0);

        return [
            'indicadores' => [
                ['rotulo' => 'Nº de estudante', 'valor' => $estudante->numero_estudante],
                ['rotulo' => 'Matrícula actual', 'valor' => $matriculaActual?->numero_matricula ?? 'Sem matrícula'],
                ['rotulo' => 'Notas lançadas', 'valor' => (string) ($matriculas === [] ? 0 : Nota::query()->whereIn('matricula_id', $matriculas)->count())],
                ['rotulo' => 'Cobranças pendentes', 'valor' => (string) Cobranca::query()
                    ->where('estudante_id', $estudante->id)
                    ->where('estado', Cobranca::ESTADO_PENDENTE)->count()],
                ['rotulo' => 'Valor pendente', 'valor' => $this->mzn($pendente)],
                ['rotulo' => 'Os meus recibos', 'valor' => (string) Recibo::query()
                    ->whereHas('cobranca', fn ($q) => $q->where('estudante_id', $estudante->id))->count()],
            ],
            'links' => [
                ['rotulo' => 'Notas de Frequência', 'rota' => 'portal.minhas-notas', 'descricao' => 'Avaliações e classificações por disciplina.'],
                ['rotulo' => 'Situação Financeira', 'rota' => 'portal.situacao-financeira', 'descricao' => 'Dívidas e mensalidades em atraso.'],
                ['rotulo' => 'Mensalidades', 'rota' => 'portal.mensalidades', 'descricao' => 'Mensalidades geradas por mês.'],
                ['rotulo' => 'Emolumentos', 'rota' => 'portal.emolumentos', 'descricao' => 'Certificados, declarações e outras taxas.'],
            ],
            'aviso' => null,
        ];
    }

    private function mzn(int $centavos): string
    {
        $absoluto = abs($centavos);

        return ($centavos < 0 ? '-' : '')
            .number_format(intdiv($absoluto, 100), 0, ',', '.')
            .','.str_pad((string) ($absoluto % 100), 2, '0', STR_PAD_LEFT).' MZN';
    }
}
