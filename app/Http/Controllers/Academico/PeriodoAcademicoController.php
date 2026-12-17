<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\AnoLectivo;
use App\Models\PeriodoAcademico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeriodoAcademicoController extends Controller
{
    public function store(Request $request, AnoLectivo $anoLectivo): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:60', Rule::unique('periodos_academicos', 'nome')->where('ano_lectivo_id', $anoLectivo->id)],
            'ordem' => ['nullable', 'integer', 'min:1', 'max:20'],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ], [
            'nome.required' => 'Indique o nome do período.',
            'nome.unique' => 'Este período já existe neste ano lectivo.',
            'data_fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ]);

        $dados['ano_lectivo_id'] = $anoLectivo->id;
        $dados['ordem'] = $dados['ordem'] ?? 1;
        $dados['activo'] = true;

        PeriodoAcademico::query()->create($dados);

        return redirect()->route('anos-lectivos.show', $anoLectivo)->with('status', 'Período criado com sucesso.');
    }

    public function update(Request $request, AnoLectivo $anoLectivo, PeriodoAcademico $periodo): RedirectResponse
    {
        abort_unless($periodo->ano_lectivo_id === $anoLectivo->id, 404);

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:60', Rule::unique('periodos_academicos', 'nome')->where('ano_lectivo_id', $anoLectivo->id)->ignore($periodo->id)],
            'ordem' => ['nullable', 'integer', 'min:1', 'max:20'],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'nome.required' => 'Indique o nome do período.',
            'nome.unique' => 'Este período já existe neste ano lectivo.',
            'data_fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ]);

        $dados['ordem'] = $dados['ordem'] ?? 1;
        $dados['activo'] = $request->boolean('activo', true);
        $periodo->update($dados);

        return redirect()->route('anos-lectivos.show', $anoLectivo)->with('status', 'Período actualizado com sucesso.');
    }

    public function destroy(AnoLectivo $anoLectivo, PeriodoAcademico $periodo): RedirectResponse
    {
        abort_unless($periodo->ano_lectivo_id === $anoLectivo->id, 404);
        $periodo->delete();

        return redirect()->route('anos-lectivos.show', $anoLectivo)->with('status', 'Período removido.');
    }
}
