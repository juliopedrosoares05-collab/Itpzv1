<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\TipoEmolumento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TipoEmolumentoController extends Controller
{
    public function index(): View
    {
        $tipos = TipoEmolumento::query()->orderBy('nome')->paginate(20);
        return view('financeiro.tipos-emolumento.index', compact('tipos'));
    }

    public function create(): View
    {
        return view('financeiro.tipos-emolumento.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);
        TipoEmolumento::query()->create($dados);
        return redirect()->route('financeiro.tipos-emolumento.index')->with('status', 'Tipo de emolumento criado com sucesso.');
    }

    public function edit(TipoEmolumento $tipos_emolumento): View
    {
        return view('financeiro.tipos-emolumento.edit', ['tipo' => $tipos_emolumento]);
    }

    public function update(Request $request, TipoEmolumento $tipos_emolumento): RedirectResponse
    {
        $dados = $this->validar($request, $tipos_emolumento->id);
        $tipos_emolumento->update($dados);
        return redirect()->route('financeiro.tipos-emolumento.index')->with('status', 'Tipo de emolumento actualizado com sucesso.');
    }

    private function validar(Request $request, ?int $ignorarId = null): array
    {
        $dados = $request->validate([
            'codigo' => ['required', 'string', 'max:30', Rule::unique('tipos_emolumento', 'codigo')->ignore($ignorarId)],
            'nome' => ['required', 'string', 'max:120'],
            'descricao' => ['nullable', 'string', 'max:255'],
            'permite_auto_servico_aluno' => ['nullable', 'boolean'],
            'activo' => ['nullable', 'boolean'],
        ]);
        $dados['codigo'] = strtoupper(trim($dados['codigo']));
        $dados['permite_auto_servico_aluno'] = $request->boolean('permite_auto_servico_aluno');
        $dados['activo'] = $request->boolean('activo');
        return $dados;
    }
}
