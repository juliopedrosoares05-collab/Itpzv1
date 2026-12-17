<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\NivelAcademico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NivelAcademicoController extends Controller
{
    public function store(Request $request, Curso $curso): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:60', Rule::unique('niveis_academicos', 'nome')->where('curso_id', $curso->id)],
            'ordem' => ['nullable', 'integer', 'min:1', 'max:20'],
        ], [
            'nome.required' => 'Indique o nome do nível/classe.',
            'nome.unique' => 'Este nível já existe neste curso.',
        ]);

        $dados['curso_id'] = $curso->id;
        $dados['ordem'] = $dados['ordem'] ?? 1;
        $dados['activo'] = true;

        NivelAcademico::query()->create($dados);

        return redirect()->route('cursos.show', $curso)->with('status', 'Nível criado com sucesso.');
    }

    public function update(Request $request, Curso $curso, NivelAcademico $nivel): RedirectResponse
    {
        abort_unless($nivel->curso_id === $curso->id, 404);

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:60', Rule::unique('niveis_academicos', 'nome')->where('curso_id', $curso->id)->ignore($nivel->id)],
            'ordem' => ['nullable', 'integer', 'min:1', 'max:20'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'nome.required' => 'Indique o nome do nível/classe.',
            'nome.unique' => 'Este nível já existe neste curso.',
        ]);

        $dados['ordem'] = $dados['ordem'] ?? 1;
        $dados['activo'] = $request->boolean('activo', true);
        $nivel->update($dados);

        return redirect()->route('cursos.show', $curso)->with('status', 'Nível actualizado com sucesso.');
    }

    public function destroy(Curso $curso, NivelAcademico $nivel): RedirectResponse
    {
        abort_unless($nivel->curso_id === $curso->id, 404);
        $nivel->delete();

        return redirect()->route('cursos.show', $curso)->with('status', 'Nível removido.');
    }
}
