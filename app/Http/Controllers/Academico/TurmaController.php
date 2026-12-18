<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\AnoLectivo;
use App\Models\Curso;
use App\Models\NivelAcademico;
use App\Models\Turma;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TurmaController extends Controller
{
    public function index(Request $request): View
    {
        $turmas = Turma::query()
            ->with(['anoLectivo', 'curso', 'nivel'])
            ->withCount('atribuicoes')
            ->when($request->filled('ano_lectivo_id'), fn ($q) => $q->where('ano_lectivo_id', $request->integer('ano_lectivo_id')))
            ->when($request->filled('curso_id'), fn ($q) => $q->where('curso_id', $request->integer('curso_id')))
            ->orderByDesc('ano_lectivo_id')
            ->orderBy('curso_id')
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        $anos = AnoLectivo::query()->orderByDesc('nome')->get();
        $cursos = Curso::query()->orderBy('nome')->get();

        return view('academico.turmas.index', compact('turmas', 'anos', 'cursos'));
    }

    public function create(): View
    {
        return view('academico.turmas.create', $this->opcoesForm());
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);
        $turma = Turma::query()->create($dados);

        return redirect()->route('turmas.show', $turma)->with('status', 'Turma criada com sucesso.');
    }

    public function show(Turma $turma): View
    {
        $turma->load(['anoLectivo', 'curso', 'nivel', 'atribuicoes.disciplina', 'atribuicoes.docente']);

        $disciplinas = \App\Models\Disciplina::query()->where('activo', true)->orderBy('nome')->get();
        $docentes = \App\Models\User::query()
            ->where('activo', true)
            ->role(\App\Models\User::PERFIL_PROFESSOR)
            ->orderBy('nome')
            ->get();

        return view('academico.turmas.show', compact('turma', 'disciplinas', 'docentes'));
    }

    public function edit(Turma $turma): View
    {
        return view('academico.turmas.edit', array_merge(['turma' => $turma], $this->opcoesForm()));
    }

    public function update(Request $request, Turma $turma): RedirectResponse
    {
        $dados = $this->validar($request, $turma);
        $turma->update($dados);

        return redirect()->route('turmas.show', $turma)->with('status', 'Turma actualizada com sucesso.');
    }

    public function toggleActivo(Turma $turma): RedirectResponse
    {
        $turma->update(['activo' => ! $turma->activo]);

        return back()->with('status', $turma->activo ? 'Turma activada.' : 'Turma desactivada.');
    }

    private function opcoesForm(): array
    {
        return [
            'anos' => AnoLectivo::query()->where('activo', true)->orderByDesc('nome')->get(),
            'cursos' => Curso::query()->where('activo', true)->orderBy('nome')->get(),
            'niveis' => NivelAcademico::query()->with('curso')->where('activo', true)->orderBy('curso_id')->orderBy('ordem')->get(),
        ];
    }

    private function validar(Request $request, ?Turma $turma = null): array
    {
        $dados = $request->validate([
            'ano_lectivo_id' => ['required', 'integer', Rule::exists('anos_lectivos', 'id')],
            'curso_id' => ['required', 'integer', Rule::exists('cursos', 'id')],
            'nivel_academico_id' => [
                'required',
                'integer',
                Rule::exists('niveis_academicos', 'id')->where('curso_id', $request->input('curso_id')),
            ],
            'codigo' => ['required', 'string', 'max:40', Rule::unique('turmas', 'codigo')->where('ano_lectivo_id', $request->input('ano_lectivo_id'))->ignore($turma?->id)],
            'nome' => ['required', 'string', 'max:120'],
            'turno' => ['nullable', 'string', 'max:40'],
            'capacidade' => ['nullable', 'integer', 'min:1', 'max:500'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'ano_lectivo_id.required' => 'Seleccione o ano lectivo.',
            'curso_id.required' => 'Seleccione o curso.',
            'nivel_academico_id.required' => 'Seleccione o nível/classe.',
            'nivel_academico_id.exists' => 'O nível deve pertencer ao curso seleccionado.',
            'codigo.required' => 'Indique o código da turma.',
            'codigo.unique' => 'Este código de turma já existe neste ano lectivo.',
            'nome.required' => 'Indique o nome da turma.',
        ]);

        $nivel = NivelAcademico::query()->find($dados['nivel_academico_id']);
        if (! $nivel || (int) $nivel->curso_id !== (int) $dados['curso_id']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'nivel_academico_id' => 'O nível deve pertencer ao curso seleccionado.',
            ]);
        }

        $dados['activo'] = $request->boolean('activo', true);
        $dados['codigo'] = strtoupper(trim($dados['codigo']));

        return $dados;
    }
}
