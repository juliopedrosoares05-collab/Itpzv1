<?php

namespace App\Http\Controllers\Acessos;

use App\Http\Controllers\Controller;
use App\Models\Avaliacao;
use App\Models\Estudante;
use App\Models\Nota;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use OwenIt\Auditing\Models\Audit;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditoriaController extends Controller
{
    /** @var array<string, string> */
    private const EVENTOS = [
        'created' => 'Criação',
        'updated' => 'Alteração',
        'deleted' => 'Eliminação',
        'restored' => 'Restauro',
    ];

    /** @var array<string, string> */
    private const ENTIDADES = [
        User::class => 'Utilizador',
        Estudante::class => 'Estudante',
        Avaliacao::class => 'Avaliação',
        Nota::class => 'Nota',
    ];

    /** @var array<string, string> */
    private const CAMPOS = [
        'nome' => 'Nome',
        'utilizador' => 'Utilizador',
        'email' => 'Email',
        'telefone' => 'Telefone',
        'activo' => 'Activo',
        'deve_alterar_senha' => 'Deve alterar senha',
        'senha_alterada_em' => 'Senha alterada em',
        'ultimo_acesso_em' => 'Último acesso',
        'termos_aceites_em' => 'Termos aceites em',
        'numero_estudante' => 'Número de estudante',
        'nome_completo' => 'Nome completo',
        'sexo' => 'Sexo',
        'data_nascimento' => 'Data de nascimento',
        'naturalidade' => 'Naturalidade',
        'provincia' => 'Província',
        'distrito' => 'Distrito',
        'bi_numero' => 'Nº do BI',
        'nuit' => 'NUIT',
        'morada' => 'Morada',
        'nome_pai' => 'Nome do pai',
        'nome_mae' => 'Nome da mãe',
        'curso_id' => 'Curso',
        'ano_ingresso' => 'Ano de ingresso',
        'regime' => 'Regime',
        'centro' => 'Centro',
        'turno' => 'Turno',
        'estado_civil' => 'Estado civil',
        'observacoes' => 'Observações',
        'utilizador_id' => 'Utilizador associado',
        'registado_por' => 'Registado por',
        'avaliacao_id' => 'Avaliação',
        'matricula_id' => 'Matrícula',
        'valor' => 'Nota',
        'turma_id' => 'Turma',
        'disciplina_id' => 'Disciplina',
        'periodo_academico_id' => 'Período académico',
        'peso' => 'Peso',
        'data_avaliacao' => 'Data da avaliação',
        'lancado_por' => 'Lançado por',
    ];

    public function index(Request $request): View
    {
        $filtros = $this->filtros($request);

        $auditorias = $this->consulta($filtros)
            ->with(['user', 'auditable'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $auditorias->getCollection()->transform(function (Audit $auditoria): Audit {
            $auditoria->setAttribute('alteracoes_resumo', $this->alteracoes($auditoria));

            return $auditoria;
        });

        return view('acessos.auditoria.index', [
            'auditorias' => $auditorias,
            'filtros' => $filtros,
            'eventos' => self::EVENTOS,
            'entidades' => self::ENTIDADES,
        ]);
    }

    public function exportar(Request $request): StreamedResponse
    {
        $filtros = $this->filtros($request);

        return response()->streamDownload(function () use ($filtros): void {
            $saida = fopen('php://output', 'w');
            fwrite($saida, "\xEF\xBB\xBF");
            fputcsv($saida, ['Data', 'Utilizador', 'Entidade', 'ID', 'Evento', 'Alterações'], ';');

            $auditorias = $this->consulta($filtros)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->cursor();

            foreach ($auditorias as $auditoria) {
                $alteracoes = array_map(
                    fn (array $alteracao): string => "{$alteracao['campo']}: {$alteracao['antes']} -> {$alteracao['depois']}",
                    $this->alteracoes($auditoria)
                );

                fputcsv($saida, [
                    $auditoria->created_at?->format('d/m/Y H:i'),
                    $auditoria->user?->nome ?? 'Sistema',
                    self::ENTIDADES[$auditoria->auditable_type] ?? class_basename((string) $auditoria->auditable_type),
                    $auditoria->auditable_id,
                    self::EVENTOS[$auditoria->event] ?? $auditoria->event,
                    implode(' | ', $alteracoes),
                ], ';');
            }

            fclose($saida);
        }, 'auditoria-'.now()->format('Ymd-His').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function consulta(array $filtros): Builder
    {
        return Audit::query()
            ->when($filtros['q'] !== '', function (Builder $query) use ($filtros): void {
                $pesquisa = $filtros['q'];
                $query->where(function (Builder $q) use ($pesquisa): void {
                    $q->whereHas('user', function (Builder $u) use ($pesquisa): void {
                        $u->where('nome', 'like', "%{$pesquisa}%")
                            ->orWhere('utilizador', 'like', "%{$pesquisa}%");
                    })->orWhere('auditable_id', $pesquisa);
                });
            })
            ->when($filtros['evento'] !== '', fn (Builder $q) => $q->where('event', $filtros['evento']))
            ->when($filtros['entidade'] !== '', fn (Builder $q) => $q->where('auditable_type', $filtros['entidade']))
            ->when($filtros['data_inicio'], fn (Builder $q, $valor) => $q->whereDate('created_at', '>=', $valor))
            ->when($filtros['data_fim'], fn (Builder $q, $valor) => $q->whereDate('created_at', '<=', $valor));
    }

    /**
     * @return array{q:string,evento:string,entidade:string,data_inicio:?string,data_fim:?string}
     */
    private function filtros(Request $request): array
    {
        $dados = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'evento' => ['nullable', 'string', Rule::in(array_keys(self::EVENTOS))],
            'entidade' => ['nullable', 'string', Rule::in(array_keys(self::ENTIDADES))],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', Rule::when($request->filled('data_inicio'), ['after_or_equal:data_inicio'])],
        ]);

        return [
            'q' => trim((string) ($dados['q'] ?? '')),
            'evento' => (string) ($dados['evento'] ?? ''),
            'entidade' => (string) ($dados['entidade'] ?? ''),
            'data_inicio' => $dados['data_inicio'] ?? null,
            'data_fim' => $dados['data_fim'] ?? null,
        ];
    }

    /**
     * @return array<int, array{campo:string,antes:string,depois:string}>
     */
    private function alteracoes(Audit $auditoria): array
    {
        $novos = is_array($auditoria->new_values) ? $auditoria->new_values : [];
        $antigos = is_array($auditoria->old_values) ? $auditoria->old_values : [];
        $ignorados = ['criado_em', 'actualizado_em', 'apagado_em', 'created_at', 'updated_at', 'deleted_at'];

        $linhas = [];
        $campos = array_unique(array_merge(array_keys($novos), array_keys($antigos)));

        foreach ($campos as $campo) {
            if (in_array($campo, $ignorados, true)) {
                continue;
            }

            $antes = $antigos[$campo] ?? null;
            $depois = $novos[$campo] ?? null;

            if ($auditoria->event === 'updated' && $antes === $depois) {
                continue;
            }

            $linhas[] = [
                'campo' => self::CAMPOS[$campo] ?? Str::headline((string) $campo),
                'antes' => $this->formatar($antes),
                'depois' => $this->formatar($depois),
            ];
        }

        return $linhas;
    }

    private function formatar(mixed $valor): string
    {
        if ($valor === null) {
            return '—';
        }

        if (is_bool($valor)) {
            return $valor ? 'Sim' : 'Não';
        }

        if (is_array($valor)) {
            $valor = json_encode($valor, JSON_UNESCAPED_UNICODE) ?: '';
        }

        return Str::limit((string) $valor, 60);
    }
}
