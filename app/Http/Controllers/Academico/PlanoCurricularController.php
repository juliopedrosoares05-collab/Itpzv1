<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use App\Models\Disciplina;
use App\Models\NivelAcademico;
use App\Models\PeriodoAcademico;
use App\Models\PlanoCurricularItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlanoCurricularController extends Controller
{
    public function show(Curso $curso): View
    {
        $curso->load(['niveis' => function ($q) {
            $q->orderBy('ordem')->orderBy('id');
        }]);

        $itens = PlanoCurricularItem::query()
            ->where('curso_id', $curso->id)
            ->with(['nivel', 'disciplina', 'periodoAcademico.anoLectivo'])
            ->orderBy('nivel_academico_id')
            ->orderBy('ordem')
            ->orderBy('id')
            ->get()
            ->groupBy('nivel_academico_id');

        $disciplinas = Disciplina::query()->where('activo', true)->orderBy('nome')->get();
        $niveis = $curso->niveis;
        $periodos = PeriodoAcademico::query()
            ->with('anoLectivo')
            ->where('activo', true)
            ->orderByDesc('ano_lectivo_id')
            ->orderBy('ordem')
            ->get();

        return view('academico.plano-curricular.show', compact('curso', 'itens', 'disciplinas', 'niveis', 'periodos'));
    }

    public function store(Request $request, Curso $curso): RedirectResponse
    {
        $dados = $request->validate([
            'nivel_academico_id' => ['required', 'integer', Rule::exists('niveis_academicos', 'id')->where('curso_id', $curso->id)],
            'disciplina_id' => ['required', 'integer', Rule::exists('disciplinas', 'id')],
            'periodo_academico_id' => ['nullable', 'integer', Rule::exists('periodos_academicos', 'id')],
            'ordem' => ['nullable', 'integer', 'min:1', 'max:50'],
        ], [
            'nivel_academico_id.required' => 'Seleccione o nível/classe.',
            'nivel_academico_id.exists' => 'Nível inválido para este curso.',
            'disciplina_id.required' => 'Seleccione a disciplina.',
            'disciplina_id.exists' => 'Disciplina inválida.',
        ]);

        $existe = PlanoCurricularItem::query()
            ->where('curso_id', $curso->id)
            ->where('nivel_academico_id', $dados['nivel_academico_id'])
            ->where('disciplina_id', $dados['disciplina_id'])
            ->exists();

        if ($existe) {
            return back()->withInput()->withErrors(['disciplina_id' => 'Esta disciplina já está no plano curricular deste nível.']);
        }

        PlanoCurricularItem::query()->create([
            'curso_id' => $curso->id,
            'nivel_academico_id' => $dados['nivel_academico_id'],
            'disciplina_id' => $dados['disciplina_id'],
            'periodo_academico_id' => $dados['periodo_academico_id'] ?? null,
            'ordem' => $dados['ordem'] ?? 1,
            'activo' => true,
        ]);

        return redirect()->route('cursos.plano-curricular.show', $curso)->with('status', 'Disciplina adicionada ao plano curricular.');
    }

    public function update(Request $request, Curso $curso, PlanoCurricularItem $item): RedirectResponse
    {
        abort_unless($item->curso_id === $curso->id, 404);

        $dados = $request->validate([
            'nivel_academico_id' => ['required', 'integer', Rule::exists('niveis_academicos', 'id')->where('curso_id', $curso->id)],
            'periodo_academico_id' => ['nullable', 'integer', Rule::exists('periodos_academicos', 'id')],
            'ordem' => ['nullable', 'integer', 'min:1', 'max:50'],
            'activo' => ['nullable', 'boolean'],
        ]);

        $duplicado = PlanoCurricularItem::query()
            ->where('curso_id', $curso->id)
            ->where('nivel_academico_id', $dados['nivel_academico_id'])
            ->where('disciplina_id', $item->disciplina_id)
            ->where('id', '!=', $item->id)
            ->exists();

        if ($duplicado) {
            return back()->withErrors(['nivel_academico_id' => 'Esta disciplina já existe nesse nível do plano curricular.']);
        }

        $item->update([
            'nivel_academico_id' => $dados['nivel_academico_id'],
            'periodo_academico_id' => $dados['periodo_academico_id'] ?? null,
            'ordem' => $dados['ordem'] ?? 1,
            'activo' => $request->boolean('activo', true),
        ]);

        return redirect()->route('cursos.plano-curricular.show', $curso)->with('status', 'Item do plano curricular actualizado.');
    }

    public function destroy(Curso $curso, PlanoCurricularItem $item): RedirectResponse
    {
        abort_unless($item->curso_id === $curso->id, 404);
        $item->delete();

        return redirect()->route('cursos.plano-curricular.show', $curso)->with('status', 'Item removido do plano curricular.');
    }
}
