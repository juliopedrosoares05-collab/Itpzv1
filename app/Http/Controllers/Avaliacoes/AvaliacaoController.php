<?php

namespace App\Http\Controllers\Avaliacoes;

use App\Http\Controllers\Controller;
use App\Models\AnoLectivo;
use App\Models\AtribuicaoDocente;
use App\Models\Avaliacao;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\Estudante;
use App\Models\Matricula;
use App\Models\Nota;
use App\Models\PeriodoAcademico;
use App\Models\PlanoCurricularItem;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AvaliacaoController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $dados = $request->validate([
            'ano_lectivo_id' => ['nullable', 'integer', Rule::exists('anos_lectivos', 'id')],
            'curso_id' => ['nullable', 'integer', Rule::exists('cursos', 'id')],
            'turma_id' => ['nullable', 'integer', Rule::exists('turmas', 'id')],
            'estudante_id' => ['nullable', 'integer', Rule::exists('estudantes', 'id')],
        ]);

        $anos = AnoLectivo::query()->orderByDesc('nome')->get();
        $cursos = Curso::query()->where('activo', true)->orderBy('nome')->get();

        $turmasQuery = Turma::query()
            ->with(['curso', 'nivel', 'anoLectivo'])
            ->where('activo', true)
            ->orderByDesc('ano_lectivo_id')
            ->orderBy('nome');

        if ($this->ehProfessorRestrito($user)) {
            $turmasQuery->whereIn('id', $this->turmasAtribuidasIds($user));
        }

        if (! empty($dados['ano_lectivo_id'])) {
            $turmasQuery->where('ano_lectivo_id', (int) $dados['ano_lectivo_id']);
        }

        if (! empty($dados['curso_id'])) {
            $turmasQuery->where('curso_id', (int) $dados['curso_id']);
        }

        $turmas = $turmasQuery->get();

        $turma = null;
        if (! empty($dados['turma_id'])) {
            $turma = $turmas->firstWhere('id', (int) $dados['turma_id']);
        }
        if (! $turma && $turmas->isNotEmpty()) {
            $turma = $turmas->first();
        }

        $matriculas = collect();
        $matricula = null;

        if ($turma) {
            $matriculas = Matricula::query()
                ->with('estudante')
                ->where('turma_id', $turma->id)
                ->where('estado', Matricula::ESTADO_MATRICULADO)
                ->get()
                ->sortBy(fn (Matricula $item) => mb_strtolower((string) $item->estudante?->nome_completo))
                ->values();

            if (! empty($dados['estudante_id'])) {
                $matricula = $matriculas->firstWhere('estudante_id', (int) $dados['estudante_id']);
            }
            if (! $matricula && $matriculas->isNotEmpty()) {
                $matricula = $matriculas->first();
            }
        }

        $disciplinas = $turma ? $this->disciplinasDaTurma($turma, $user) : collect();
        $matriz = [];

        if ($turma && $matricula) {
            $nomesAvaliacoes = [...array_values(Avaliacao::SLOTS), Avaliacao::EXAME];
            $avaliacoes = Avaliacao::query()
                ->where('turma_id', $turma->id)
                ->whereIn('nome', $nomesAvaliacoes)
                ->orderBy('id')
                ->get()
                ->keyBy(fn (Avaliacao $avaliacao) => $avaliacao->disciplina_id.'|'.$avaliacao->nome);

            $notas = Nota::query()
                ->where('matricula_id', $matricula->id)
                ->whereIn('avaliacao_id', $avaliacoes->pluck('id'))
                ->get()
                ->keyBy('avaliacao_id');

            foreach ($disciplinas as $disciplina) {
                $valores = [];

                foreach (Avaliacao::SLOTS as $chave => $rotulo) {
                    $avaliacao = $avaliacoes->get($disciplina->id.'|'.$rotulo);
                    $nota = $avaliacao ? $notas->get($avaliacao->id) : null;
                    $valores[$chave] = $nota?->valor !== null ? (string) $nota->valor : null;
                }

                $avaliacaoExame = $avaliacoes->get($disciplina->id.'|'.Avaliacao::EXAME);
                $notaExame = $avaliacaoExame ? $notas->get($avaliacaoExame->id) : null;
                $exame = $notaExame?->valor !== null ? (string) $notaExame->valor : null;

                $mediaTestes = $this->mediaSlots($valores, ['teste_1', 'teste_2', 'teste_3']);
                $mediaTrabalhos = $this->mediaSlots($valores, ['trabalho_1', 'trabalho_2', 'trabalho_3']);
                $classificacao = $this->classificacaoFinal($mediaTestes, $mediaTrabalhos);

                $matriz[] = [
                    'disciplina' => $disciplina,
                    'valores' => $valores,
                    'exame' => $exame,
                    'media_testes' => $mediaTestes,
                    'media_trabalhos' => $mediaTrabalhos,
                    'classificacao' => $classificacao,
                    'estado' => $this->estadoFinal($classificacao, $exame),
                ];
            }
        }

        return view('avaliacoes.index', [
            'anos' => $anos,
            'cursos' => $cursos,
            'turmas' => $turmas,
            'matriculas' => $matriculas,
            'turma' => $turma,
            'matricula' => $matricula,
            'disciplinas' => $disciplinas,
            'matriz' => $matriz,
            'slots' => Avaliacao::SLOTS,
            'filtros' => [
                'ano_lectivo_id' => $turma?->ano_lectivo_id ?? ($dados['ano_lectivo_id'] ?? null),
                'curso_id' => $turma?->curso_id ?? ($dados['curso_id'] ?? null),
                'turma_id' => $turma?->id,
                'estudante_id' => $matricula?->estudante_id,
            ],
        ]);
    }

    public function registos(Request $request): View
    {
        $user = $request->user();
        $turmasQuery = Turma::query()->with(['curso', 'nivel', 'anoLectivo'])->where('activo', true)->orderByDesc('ano_lectivo_id')->orderBy('nome');
        if ($this->ehProfessorRestrito($user)) {
            $turmasQuery->whereIn('id', $this->turmasAtribuidasIds($user));
        }
        $turmas = $turmasQuery->get();

        $avaliacoes = Avaliacao::query()
            ->with(['turma.curso', 'turma.nivel', 'turma.anoLectivo', 'disciplina', 'periodoAcademico'])
            ->withCount('notas')
            ->when($request->filled('turma_id'), fn ($q) => $q->where('turma_id', $request->integer('turma_id')))
            ->when($request->filled('disciplina_id'), fn ($q) => $q->where('disciplina_id', $request->integer('disciplina_id')))
            ->when($this->ehProfessorRestrito($user), function ($q) use ($user) {
                $q->whereIn('turma_id', $this->turmasAtribuidasIds($user));
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $disciplinas = Disciplina::query()->where('activo', true)->orderBy('nome')->get();

        return view('avaliacoes.registos', compact('avaliacoes', 'turmas', 'disciplinas'));
    }

    public function create(Request $request): View
    {
        $this->autorizarGestao($request->user());

        return view('avaliacoes.create', $this->opcoesForm($request->user()));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $this->autorizarGestao($user);
        $dados = $this->validarAvaliacao($request);
        $this->garantirAcessoTurmaDisciplina($user, (int) $dados['turma_id'], (int) $dados['disciplina_id']);
        $avaliacao = Avaliacao::query()->create($dados);

        return redirect()->route('avaliacoes.show', $avaliacao)->with('status', 'Avaliação criada com sucesso.');
    }

    public function show(Request $request, Avaliacao $avaliacao): View
    {
        $this->garantirAcessoTurmaDisciplina($request->user(), $avaliacao->turma_id, $avaliacao->disciplina_id);
        $avaliacao->load(['turma.curso', 'turma.nivel', 'turma.anoLectivo', 'disciplina', 'periodoAcademico']);

        $matriculas = Matricula::query()
            ->with('estudante')
            ->where('turma_id', $avaliacao->turma_id)
            ->where('estado', Matricula::ESTADO_MATRICULADO)
            ->orderBy(Estudante::select('nome_completo')->whereColumn('estudantes.id', 'matriculas.estudante_id'))
            ->get();

        $notas = Nota::query()->where('avaliacao_id', $avaliacao->id)->get()->keyBy('matricula_id');

        return view('avaliacoes.show', compact('avaliacao', 'matriculas', 'notas'));
    }

    public function edit(Request $request, Avaliacao $avaliacao): View
    {
        $user = $request->user();
        $this->autorizarGestao($user);
        $this->garantirAcessoTurmaDisciplina($user, $avaliacao->turma_id, $avaliacao->disciplina_id);

        return view('avaliacoes.edit', array_merge(['avaliacao' => $avaliacao], $this->opcoesForm($user)));
    }

    public function update(Request $request, Avaliacao $avaliacao): RedirectResponse
    {
        $user = $request->user();
        $this->autorizarGestao($user);
        $this->garantirAcessoTurmaDisciplina($user, $avaliacao->turma_id, $avaliacao->disciplina_id);
        $dados = $this->validarAvaliacao($request);
        $this->garantirAcessoTurmaDisciplina($user, (int) $dados['turma_id'], (int) $dados['disciplina_id']);
        $avaliacao->update($dados);

        return redirect()->route('avaliacoes.show', $avaliacao)->with('status', 'Avaliação actualizada.');
    }

    /**
     * Gravação rápida da matriz (disciplina × Teste/Trabalho) de um estudante.
     */
    public function guardarMatriz(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Aceitar vírgula como separador decimal (PT-MZ) antes de validar.
        foreach (['notas', 'exames'] as $campo) {
            $valoresEntrada = $request->input($campo);
            if (! is_array($valoresEntrada)) {
                continue;
            }

            foreach ($valoresEntrada as $disciplinaId => $valorOuLinha) {
                if (is_array($valorOuLinha)) {
                    foreach ($valorOuLinha as $slot => $valor) {
                        if (is_string($valor)) {
                            $valoresEntrada[$disciplinaId][$slot] = trim(str_replace(',', '.', $valor));
                        }
                    }
                } elseif (is_string($valorOuLinha)) {
                    $valoresEntrada[$disciplinaId] = trim(str_replace(',', '.', $valorOuLinha));
                }
            }

            $request->merge([$campo => $valoresEntrada]);
        }

        $dados = $request->validate([
            'ano_lectivo_id' => ['nullable', 'integer', Rule::exists('anos_lectivos', 'id')],
            'turma_id' => ['required', 'integer', Rule::exists('turmas', 'id')],
            'estudante_id' => ['required', 'integer', Rule::exists('estudantes', 'id')],
            'notas' => ['nullable', 'array'],
            'notas.*' => ['array'],
            'notas.*.*' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'exames' => ['nullable', 'array'],
            'exames.*' => ['nullable', 'numeric', 'min:0', 'max:20'],
        ], [
            'notas.*.*.numeric' => 'Introduza um valor numérico entre 0 e 20.',
            'notas.*.*.min' => 'A nota deve estar entre 0 e 20.',
            'notas.*.*.max' => 'A nota deve estar entre 0 e 20.',
            'exames.*.numeric' => 'Introduza um valor numérico entre 0 e 20.',
            'exames.*.min' => 'A nota deve estar entre 0 e 20.',
            'exames.*.max' => 'A nota deve estar entre 0 e 20.',
        ]);

        $turma = Turma::query()->findOrFail((int) $dados['turma_id']);

        if ($this->ehProfessorRestrito($user) && ! in_array($turma->id, $this->turmasAtribuidasIds($user), true)) {
            abort(403);
        }

        $matricula = Matricula::query()
            ->where('turma_id', $turma->id)
            ->where('estudante_id', (int) $dados['estudante_id'])
            ->where('estado', Matricula::ESTADO_MATRICULADO)
            ->first();

        abort_unless($matricula, 404);

        $disciplinasValidas = $this->disciplinasDaTurma($turma, $user)->pluck('id')->all();
        $linhas = $dados['notas'] ?? [];
        $exames = $dados['exames'] ?? [];

        DB::transaction(function () use ($linhas, $exames, $turma, $matricula, $user, $disciplinasValidas) {
            foreach ($linhas as $disciplinaId => $valores) {
                $disciplinaId = (int) $disciplinaId;

                if (! in_array($disciplinaId, $disciplinasValidas, true)) {
                    continue;
                }

                $this->garantirAcessoTurmaDisciplina($user, $turma->id, $disciplinaId);

                foreach (Avaliacao::SLOTS as $chave => $rotulo) {
                    if (! array_key_exists($chave, $valores)) {
                        continue;
                    }

                    $valor = $valores[$chave];

                    if ($valor === null || $valor === '') {
                        Nota::query()
                            ->where('matricula_id', $matricula->id)
                            ->whereHas('avaliacao', function ($query) use ($turma, $disciplinaId, $rotulo): void {
                                $query->where('turma_id', $turma->id)
                                    ->where('disciplina_id', $disciplinaId)
                                    ->where('nome', $rotulo);
                            })
                            ->first()
                            ?->delete();

                        continue;
                    }

                    $avaliacao = Avaliacao::query()->firstOrCreate(
                        [
                            'turma_id' => $turma->id,
                            'disciplina_id' => $disciplinaId,
                            'nome' => $rotulo,
                        ],
                        [
                            'periodo_academico_id' => null,
                            'peso' => '1.00',
                            'activo' => true,
                        ]
                    );

                    Nota::query()->updateOrCreate(
                        ['avaliacao_id' => $avaliacao->id, 'matricula_id' => $matricula->id],
                        [
                            'valor' => number_format((float) $valor, 2, '.', ''),
                            'lancado_por' => $user->id,
                        ]
                    );
                }
            }

            foreach ($exames as $disciplinaId => $valor) {
                $disciplinaId = (int) $disciplinaId;

                if (! in_array($disciplinaId, $disciplinasValidas, true)) {
                    continue;
                }

                $this->garantirAcessoTurmaDisciplina($user, $turma->id, $disciplinaId);
                $notaExame = $this->notaExame($turma->id, $disciplinaId, $matricula->id);

                if ($valor === null || $valor === '') {
                    $notaExame?->delete();

                    continue;
                }

                // Quem já tem média de frequência >= 10 não faz exame.
                $mediaFrequencia = $this->mediaFrequencia($turma->id, $disciplinaId, $matricula->id);
                if ($mediaFrequencia !== null && $mediaFrequencia >= 10) {
                    $notaExame?->delete();

                    continue;
                }

                $avaliacao = Avaliacao::query()->firstOrCreate(
                    [
                        'turma_id' => $turma->id,
                        'disciplina_id' => $disciplinaId,
                        'nome' => Avaliacao::EXAME,
                    ],
                    [
                        'periodo_academico_id' => null,
                        'peso' => '1.00',
                        'activo' => true,
                    ]
                );

                Nota::query()->updateOrCreate(
                    ['avaliacao_id' => $avaliacao->id, 'matricula_id' => $matricula->id],
                    [
                        'valor' => number_format((float) $valor, 2, '.', ''),
                        'lancado_por' => $user->id,
                    ]
                );
            }
        });

        return redirect()->route('avaliacoes.index', array_filter([
            'ano_lectivo_id' => $turma->ano_lectivo_id,
            'curso_id' => $turma->curso_id,
            'turma_id' => $turma->id,
            'estudante_id' => $matricula->estudante_id,
        ]))->with('status', 'Notas guardadas com sucesso.');
    }

    public function guardarNotas(Request $request, Avaliacao $avaliacao): RedirectResponse
    {
        $user = $request->user();
        $this->garantirAcessoTurmaDisciplina($user, $avaliacao->turma_id, $avaliacao->disciplina_id);

        $dados = $request->validate([
            'notas' => ['required', 'array'],
            'notas.*.matricula_id' => ['required', 'integer', Rule::exists('matriculas', 'id')],
            'notas.*.valor' => ['nullable', 'numeric', 'min:0', 'max:20'],
            'notas.*.observacao' => ['nullable', 'string', 'max:255'],
        ], [
            'notas.*.valor.min' => 'A nota deve ser entre 0 e 20.',
            'notas.*.valor.max' => 'A nota deve ser entre 0 e 20.',
        ]);

        $matriculasValidas = Matricula::query()
            ->where('turma_id', $avaliacao->turma_id)
            ->where('estado', Matricula::ESTADO_MATRICULADO)
            ->pluck('id')->all();

        DB::transaction(function () use ($dados, $avaliacao, $user, $matriculasValidas) {
            foreach ($dados['notas'] as $linha) {
                $matriculaId = (int) $linha['matricula_id'];
                if (! in_array($matriculaId, $matriculasValidas, true)) {
                    continue;
                }
                $valor = ($linha['valor'] === null || $linha['valor'] === '') ? null : number_format((float) $linha['valor'], 2, '.', '');
                Nota::query()->updateOrCreate(
                    ['avaliacao_id' => $avaliacao->id, 'matricula_id' => $matriculaId],
                    ['valor' => $valor, 'observacao' => $linha['observacao'] ?? null, 'lancado_por' => $user->id]
                );
            }
        });

        return redirect()->route('avaliacoes.show', $avaliacao)->with('status', 'Notas guardadas com sucesso.');
    }

    /**
     * Disciplinas associadas à turma (plano curricular, atribuições e avaliações já existentes).
     *
     * @return Collection<int, Disciplina>
     */
    private function disciplinasDaTurma(Turma $turma, User $user): Collection
    {
        $plano = PlanoCurricularItem::query()
            ->with('disciplina')
            ->where('curso_id', $turma->curso_id)
            ->where('nivel_academico_id', $turma->nivel_academico_id)
            ->where('activo', true)
            ->orderBy('ordem')
            ->get()
            ->pluck('disciplina');

        $atribuidas = AtribuicaoDocente::query()
            ->with('disciplina')
            ->where('turma_id', $turma->id)
            ->where('activo', true)
            ->get()
            ->pluck('disciplina');

        $comAvaliacao = Avaliacao::query()
            ->with('disciplina')
            ->where('turma_id', $turma->id)
            ->get()
            ->pluck('disciplina');

        $todas = $plano
            ->concat($atribuidas)
            ->concat($comAvaliacao)
            ->filter()
            ->unique('id')
            ->sortBy(fn (Disciplina $disciplina) => mb_strtolower((string) $disciplina->nome))
            ->values();

        if ($this->ehProfessorRestrito($user)) {
            $permitidas = $this->disciplinasAtribuidasIds($user);
            $todas = $todas->whereIn('id', $permitidas)->values();
        }

        return $todas;
    }

    /**
     * Média dos slots preenchidos de um grupo (Testes ou Trabalhos).
     *
     * @param  array<string, string|null>  $valores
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

    /**
     * Classificação final: média das médias de Testes e Trabalhos disponíveis.
     */
    private function classificacaoFinal(?float $mediaTestes, ?float $mediaTrabalhos): ?float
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

    private function notaExame(int $turmaId, int $disciplinaId, int $matriculaId): ?Nota
    {
        return Nota::query()
            ->where('matricula_id', $matriculaId)
            ->whereHas('avaliacao', function ($query) use ($turmaId, $disciplinaId): void {
                $query->where('turma_id', $turmaId)
                    ->where('disciplina_id', $disciplinaId)
                    ->where('nome', Avaliacao::EXAME);
            })
            ->first();
    }

    private function mediaFrequencia(int $turmaId, int $disciplinaId, int $matriculaId): ?float
    {
        $notas = Nota::query()
            ->with('avaliacao')
            ->where('matricula_id', $matriculaId)
            ->whereHas('avaliacao', function ($query) use ($turmaId, $disciplinaId): void {
                $query->where('turma_id', $turmaId)
                    ->where('disciplina_id', $disciplinaId)
                    ->whereIn('nome', array_values(Avaliacao::SLOTS));
            })
            ->get();

        $valores = [];
        foreach ($notas as $nota) {
            $chave = array_search($nota->avaliacao?->nome, Avaliacao::SLOTS, true);
            if ($chave !== false && $nota->valor !== null) {
                $valores[$chave] = (string) $nota->valor;
            }
        }

        return $this->classificacaoFinal(
            $this->mediaSlots($valores, ['teste_1', 'teste_2', 'teste_3']),
            $this->mediaSlots($valores, ['trabalho_1', 'trabalho_2', 'trabalho_3'])
        );
    }

    /**
     * Estado final: quem tem média >= 10 está admitido sem exame; quem tem média < 10
     * pode recuperar com nota de exame >= 10.
     */
    private function estadoFinal(?float $classificacao, ?string $exame): string
    {
        if ($classificacao === null) {
            return 'pendente';
        }

        if ($classificacao >= 10) {
            return 'admitido';
        }

        if ($exame !== null && (float) $exame >= 10) {
            return 'admitido';
        }

        return 'excluido';
    }

    private function validarAvaliacao(Request $request): array
    {
        $dados = $request->validate([
            'turma_id' => ['required', 'integer', Rule::exists('turmas', 'id')],
            'disciplina_id' => ['required', 'integer', Rule::exists('disciplinas', 'id')],
            'periodo_academico_id' => ['nullable', 'integer', Rule::exists('periodos_academicos', 'id')],
            'nome' => ['required', 'string', 'max:100'],
            'peso' => ['required', 'numeric', 'min:0.01', 'max:100'],
            'data_avaliacao' => ['nullable', 'date'],
            'activo' => ['nullable', 'boolean'],
        ]);
        $dados['activo'] = $request->boolean('activo', true);
        $dados['peso'] = number_format((float) $dados['peso'], 2, '.', '');

        return $dados;
    }

    private function opcoesForm(User $user): array
    {
        $turmasQuery = Turma::query()->with(['curso', 'anoLectivo'])->where('activo', true)->orderByDesc('ano_lectivo_id')->orderBy('nome');
        $disciplinasQuery = Disciplina::query()->where('activo', true)->orderBy('nome');
        if ($this->ehProfessorRestrito($user)) {
            $turmasQuery->whereIn('id', $this->turmasAtribuidasIds($user));
            $disciplinasQuery->whereIn('id', $this->disciplinasAtribuidasIds($user));
        }

        return [
            'turmas' => $turmasQuery->get(),
            'disciplinas' => $disciplinasQuery->get(),
            'periodos' => PeriodoAcademico::query()->with('anoLectivo')->where('activo', true)->orderByDesc('ano_lectivo_id')->orderBy('ordem')->get(),
        ];
    }

    private function autorizarGestao(User $user): void
    {
        if (! $user->hasAnyRole([User::PERFIL_ADMINISTRADOR, User::PERFIL_SECRETARIA, User::PERFIL_PROFESSOR])) {
            abort(403);
        }
    }

    private function ehProfessorRestrito(User $user): bool
    {
        return $user->hasRole(User::PERFIL_PROFESSOR) && ! $user->hasAnyRole([User::PERFIL_ADMINISTRADOR, User::PERFIL_SECRETARIA]);
    }

    private function turmasAtribuidasIds(User $user): array
    {
        return AtribuicaoDocente::query()->where('user_id', $user->id)->where('activo', true)->pluck('turma_id')->unique()->values()->all();
    }

    private function disciplinasAtribuidasIds(User $user): array
    {
        return AtribuicaoDocente::query()->where('user_id', $user->id)->where('activo', true)->pluck('disciplina_id')->unique()->values()->all();
    }

    private function garantirAcessoTurmaDisciplina(User $user, int $turmaId, int $disciplinaId): void
    {
        if ($user->hasAnyRole([User::PERFIL_ADMINISTRADOR, User::PERFIL_SECRETARIA])) {
            return;
        }
        if ($this->ehProfessorRestrito($user)) {
            $ok = AtribuicaoDocente::query()->where('user_id', $user->id)->where('turma_id', $turmaId)->where('disciplina_id', $disciplinaId)->where('activo', true)->exists();
            abort_unless($ok, 403);

            return;
        }
        if ($user->hasRole(User::PERFIL_DIRECAO)) {
            return; // leitura
        }
        abort(403);
    }
}
