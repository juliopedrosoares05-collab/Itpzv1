<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\AnoLectivo;
use App\Models\Curso;
use App\Models\TabelaPreco;
use App\Models\TipoEmolumento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TabelaPrecoController extends Controller
{
    public function index(): View
    {
        $precos = TabelaPreco::query()->with(['tipoEmolumento', 'curso', 'anoLectivo'])->orderByDesc('id')->paginate(20);
        return view('financeiro.tabelas-precos.index', compact('precos'));
    }

    public function create(): View
    {
        return view('financeiro.tabelas-precos.create', $this->opcoes());
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);
        TabelaPreco::query()->create($dados);
        return redirect()->route('financeiro.tabelas-precos.index')->with('status', 'Preço registado com sucesso.');
    }

    public function edit(TabelaPreco $tabelas_preco): View
    {
        return view('financeiro.tabelas-precos.edit', array_merge(['preco' => $tabelas_preco], $this->opcoes()));
    }

    public function update(Request $request, TabelaPreco $tabelas_preco): RedirectResponse
    {
        $dados = $this->validar($request);
        $tabelas_preco->update($dados);
        return redirect()->route('financeiro.tabelas-precos.index')->with('status', 'Preço actualizado com sucesso.');
    }

    private function opcoes(): array
    {
        return [
            'tipos' => TipoEmolumento::query()->where('activo', true)->orderBy('nome')->get(),
            'cursos' => Curso::query()->where('activo', true)->orderBy('nome')->get(),
            'anos' => AnoLectivo::query()->where('activo', true)->orderByDesc('nome')->get(),
        ];
    }

    private function validar(Request $request): array
    {
        $dados = $request->validate([
            'tipo_emolumento_id' => ['required', 'integer', Rule::exists('tipos_emolumento', 'id')],
            'curso_id' => ['nullable', 'integer', Rule::exists('cursos', 'id')],
            'ano_lectivo_id' => ['nullable', 'integer', Rule::exists('anos_lectivos', 'id')],
            'valor_mzn' => ['required', 'numeric', 'min:0.01'],
            'activo' => ['nullable', 'boolean'],
        ]);
        $dados['valor_centavos'] = (int) round(((float) $dados['valor_mzn']) * 100);
        $dados['activo'] = $request->boolean('activo');
        unset($dados['valor_mzn']);
        return $dados;
    }
}
