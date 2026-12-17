<?php

namespace App\Http\Controllers\Academico;

use App\Http\Controllers\Controller;
use App\Models\AnoLectivo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnoLectivoController extends Controller
{
    public function index(): View
    {
        $anos = AnoLectivo::query()
            ->withCount('periodos')
            ->orderByDesc('nome')
            ->paginate(15);

        return view('academico.anos-lectivos.index', compact('anos'));
    }

    public function create(): View
    {
        return view('academico.anos-lectivos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);

        DB::transaction(function () use ($dados) {
            if (! empty($dados['actual'])) {
                AnoLectivo::query()->where('actual', true)->update(['actual' => false]);
            }
            AnoLectivo::query()->create($dados);
        });

        return redirect()->route('anos-lectivos.index')->with('status', 'Ano lectivo criado com sucesso.');
    }

    public function show(AnoLectivo $anoLectivo): View
    {
        $anoLectivo->load('periodos');

        return view('academico.anos-lectivos.show', compact('anoLectivo'));
    }

    public function edit(AnoLectivo $anoLectivo): View
    {
        return view('academico.anos-lectivos.edit', compact('anoLectivo'));
    }

    public function update(Request $request, AnoLectivo $anoLectivo): RedirectResponse
    {
        $dados = $this->validar($request, $anoLectivo);

        DB::transaction(function () use ($dados, $anoLectivo) {
            if (! empty($dados['actual'])) {
                AnoLectivo::query()->where('id', '!=', $anoLectivo->id)->where('actual', true)->update(['actual' => false]);
            }
            $anoLectivo->update($dados);
        });

        return redirect()->route('anos-lectivos.show', $anoLectivo)->with('status', 'Ano lectivo actualizado com sucesso.');
    }

    public function definirActual(AnoLectivo $anoLectivo): RedirectResponse
    {
        DB::transaction(function () use ($anoLectivo) {
            AnoLectivo::query()->where('actual', true)->update(['actual' => false]);
            $anoLectivo->update(['actual' => true, 'activo' => true]);
        });

        return back()->with('status', 'Ano lectivo definido como actual.');
    }

    public function toggleActivo(AnoLectivo $anoLectivo): RedirectResponse
    {
        $novo = ! $anoLectivo->activo;
        $anoLectivo->update([
            'activo' => $novo,
            'actual' => $novo ? $anoLectivo->actual : false,
        ]);

        return back()->with('status', $novo ? 'Ano lectivo activado.' : 'Ano lectivo desactivado.');
    }

    private function validar(Request $request, ?AnoLectivo $anoLectivo = null): array
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:20', Rule::unique('anos_lectivos', 'nome')->ignore($anoLectivo?->id)],
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'actual' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ], [
            'nome.required' => 'Indique o nome/ano lectivo.',
            'nome.unique' => 'Este ano lectivo já existe.',
            'data_fim.after_or_equal' => 'A data de fim deve ser igual ou posterior à data de início.',
        ]);

        $dados['actual'] = $request->boolean('actual');
        $dados['activo'] = $request->boolean('activo', true);

        return $dados;
    }
}
