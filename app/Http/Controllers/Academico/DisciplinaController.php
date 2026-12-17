<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Disciplina;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DisciplinaController extends Controller
{
    public function index(Request $request): View
    {
        $pesquisa = trim((string) $request->query('q', ''));

        $disciplinas = Disciplina::query()
            ->when($pesquisa !== '', function ($q) use ($pesquisa) {
                $q->where(function ($qq) use ($pesquisa) {
                    $qq->where('nome', 'like', "%{$pesquisa}%")
                        ->orWhere('codigo', 'like', "%{$pesquisa}%");
                });
            })
            ->orderBy('nome')
            ->paginate(20)
            ->withQueryString();

        return view('academico.disciplinas.index', compact('disciplinas', 'pesquisa'));
    }

    public function create(): View
    {
        return view('academico.disciplinas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);
        Disciplina::query()->create($dados);

        return redirect()->route('disciplinas.index')->with('status', 'Disciplina criada com sucesso.');
    }

    public function edit(Disciplina $disciplina): View
    {
        return view('academico.disciplinas.edit', compact('disciplina'));
    }

    public function update(Request $request, Disciplina $disciplina): RedirectResponse
    {
        $dados = $this->validar($request, $disciplina);
        $disciplina->update($dados);

        return redirect()->route('disciplinas.index')->with('status', 'Disciplina actualizada com sucesso.');
    }

    public function toggleActivo(Disciplina $disciplina): RedirectResponse
    {
        $disciplina->update(['activo' => ! $disciplina->activo]);

        return back()->with('status', $disciplina->activo ? 'Disciplina activada.' : 'Disciplina desactivada.');
    }

    private function validar(Request $request, ?Disciplina $disciplina = null): array
    {
        $dados = $request->validate([
            'codigo' => ['nullable', 'string', 'max:30', Rule::unique('disciplinas', 'codigo')->ignore($disciplina?->id)],
            'nome' => ['required', 'string', 'max:150'],
            'carga_horaria' => ['nullable', 'integer', 'min:1', 'max:2000'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'nome.required' => 'Indique o nome da disciplina.',
            'codigo.unique' => 'Este código já existe.',
        ]);

        $dados['activo'] = $request->boolean('activo', true);
        $dados['codigo'] = $dados['codigo'] !== null && trim($dados['codigo']) !== '' ? strtoupper(trim($dados['codigo'])) : null;

        return $dados;
    }
}
