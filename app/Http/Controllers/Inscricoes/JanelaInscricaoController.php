<?php

namespace App\Http\Controllers\Inscricoes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inscricoes\JanelaInscricaoRequest;
use App\Models\JanelaInscricao;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class JanelaInscricaoController extends Controller
{
    public function index(): View
    {
        $janelas = JanelaInscricao::query()
            ->orderByDesc('ano')
            ->orderByDesc('semestre')
            ->orderByDesc('inicio_em')
            ->paginate(15);

        return view('inscricoes.janelas.index', compact('janelas'));
    }

    public function create(): View
    {
        return view('inscricoes.janelas.create', $this->opcoesForm());
    }

    public function store(JanelaInscricaoRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        $dados['activo'] = $request->boolean('activo', true);

        JanelaInscricao::query()->create($dados);

        return redirect()->route('janelas-inscricao.index')
            ->with('status', 'Janela de inscrição criada com sucesso.');
    }

    public function edit(JanelaInscricao $janela): View
    {
        return view('inscricoes.janelas.edit', [
            'janela' => $janela,
            ...$this->opcoesForm(),
        ]);
    }

    public function update(JanelaInscricaoRequest $request, JanelaInscricao $janela): RedirectResponse
    {
        $dados = $request->validated();
        $dados['activo'] = $request->boolean('activo');

        $janela->update($dados);

        return redirect()->route('janelas-inscricao.index')
            ->with('status', 'Janela de inscrição actualizada com sucesso.');
    }

    public function toggleEstado(JanelaInscricao $janela): RedirectResponse
    {
        $janela->update(['activo' => ! $janela->activo]);

        return back()->with('status', $janela->activo
            ? 'Janela de inscrição activada.'
            : 'Janela de inscrição desactivada.');
    }

    /**
     * @return array<string, mixed>
     */
    private function opcoesForm(): array
    {
        $anoActual = (int) now()->format('Y');
        $anos = range(2026, max($anoActual + 5, 2030));

        return [
            'anos' => $anos,
            'semestres' => [
                1 => '1.º Semestre',
                2 => '2.º Semestre',
            ],
        ];
    }
}
