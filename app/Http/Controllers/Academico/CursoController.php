<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CursoController extends Controller
{
    public function index(): View
    {
        $cursos = Curso::query()
            ->withCount('niveis')
            ->orderBy('nome')
            ->paginate(15);

        return view('academico.cursos.index', compact('cursos'));
    }

    public function create(): View
    {
        return view('academico.cursos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);
        Curso::query()->create($dados);

        return redirect()->route('cursos.index')->with('status', 'Curso criado com sucesso.');
    }

    public function show(Curso $curso): View
    {
        $curso->load('niveis');

        return view('academico.cursos.show', compact('curso'));
    }

    public function edit(Curso $curso): View
    {
        return view('academico.cursos.edit', compact('curso'));
    }

    public function update(Request $request, Curso $curso): RedirectResponse
    {
        $dados = $this->validar($request, $curso);
        $curso->update($dados);

        return redirect()->route('cursos.show', $curso)->with('status', 'Curso actualizado com sucesso.');
    }

    public function toggleActivo(Curso $curso): RedirectResponse
    {
        $curso->update(['activo' => ! $curso->activo]);

        return back()->with('status', $curso->activo ? 'Curso activado.' : 'Curso desactivado.');
    }

    private function validar(Request $request, ?Curso $curso = null): array
    {
        $dados = $request->validate([
            'codigo' => ['required', 'string', 'max:10', Rule::unique('cursos', 'codigo')->ignore($curso?->id)],
            'nome' => ['required', 'string', 'max:150'],
            'prefixo_matricula' => ['required', 'string', 'size:2', 'regex:/^[0-9]{2}$/', Rule::unique('cursos', 'prefixo_matricula')->ignore($curso?->id)],
            'duracao_anos' => ['nullable', 'integer', 'min:1', 'max:10'],
            'descricao' => ['nullable', 'string', 'max:255'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'codigo.required' => 'Indique o código do curso.',
            'codigo.unique' => 'Este código já existe.',
            'nome.required' => 'Indique o nome do curso.',
            'prefixo_matricula.required' => 'Indique o prefixo de matrícula.',
            'prefixo_matricula.size' => 'O prefixo deve ter exactamente 2 dígitos.',
            'prefixo_matricula.regex' => 'O prefixo deve conter apenas 2 dígitos (ex.: 01).',
            'prefixo_matricula.unique' => 'Este prefixo já está a ser usado por outro curso.',
            'duracao_anos.integer' => 'A duração deve ser um número.',
        ]);

        $dados['activo'] = $request->boolean('activo', true);
        $dados['codigo'] = strtoupper(trim($dados['codigo']));
        $dados['prefixo_matricula'] = trim($dados['prefixo_matricula']);

        return $dados;
    }
}
