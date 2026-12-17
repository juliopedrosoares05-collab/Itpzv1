<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\AtribuicaoDocente;
use App\Models\Disciplina;
use App\Models\Turma;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AtribuicaoDocenteController extends Controller
{
    public function store(Request $request, Turma $turma): RedirectResponse
    {
        $dados = $request->validate([
            'disciplina_id' => ['required', 'integer', Rule::exists('disciplinas', 'id')],
            'user_id' => ['required', 'integer', Rule::exists('utilizadores', 'id')],
        ], [
            'disciplina_id.required' => 'Seleccione a disciplina.',
            'user_id.required' => 'Seleccione o professor.',
        ]);

        $docente = User::query()->where('id', $dados['user_id'])->where('activo', true)->first();
        if (! $docente || ! $docente->hasRole(User::PERFIL_PROFESSOR)) {
            throw ValidationException::withMessages([
                'user_id' => 'O utilizador seleccionado não é um professor activo.',
            ]);
        }

        $existe = AtribuicaoDocente::query()
            ->where('turma_id', $turma->id)
            ->where('disciplina_id', $dados['disciplina_id'])
            ->where('user_id', $dados['user_id'])
            ->exists();

        if ($existe) {
            throw ValidationException::withMessages([
                'disciplina_id' => 'Esta atribuição já existe (mesmo professor e disciplina nesta turma).',
            ]);
        }

        AtribuicaoDocente::query()->create([
            'turma_id' => $turma->id,
            'disciplina_id' => $dados['disciplina_id'],
            'user_id' => $dados['user_id'],
            'activo' => true,
        ]);

        return redirect()->route('turmas.show', $turma)->with('status', 'Atribuição registada com sucesso.');
    }

    public function destroy(Turma $turma, AtribuicaoDocente $atribuicao): RedirectResponse
    {
        abort_unless($atribuicao->turma_id === $turma->id, 404);
        $atribuicao->delete();

        return redirect()->route('turmas.show', $turma)->with('status', 'Atribuição removida.');
    }
}
