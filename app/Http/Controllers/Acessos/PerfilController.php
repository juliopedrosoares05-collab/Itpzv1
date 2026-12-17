<?php

namespace App\Http\Controllers\Acessos;

use App\Http\Controllers\Controller;
use App\Http\Requests\Acessos\AtualizarPerfilRequest;
use App\Models\RegistoAcesso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PerfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('acessos.perfil.edit', [
            'utilizador' => $request->user(),
        ]);
    }

    public function update(AtualizarPerfilRequest $request): RedirectResponse
    {
        $user = $request->user();
        $anterior = [
            'nome' => (string) $user->nome,
            'email' => Str::lower(trim((string) $user->email)),
            'telefone' => (string) $user->telefone,
        ];
        $email = $request->validated('email');

        $user->fill([
            'nome' => $request->validated('nome'),
            'email' => $email ? Str::lower(trim($email)) : null,
            'telefone' => $request->validated('telefone') ?: null,
        ])->save();

        $alterado = $anterior['nome'] !== (string) $user->nome
            || $anterior['email'] !== Str::lower(trim((string) $user->email))
            || $anterior['telefone'] !== (string) $user->telefone;

        if ($alterado) {
            RegistoAcesso::registar($user, RegistoAcesso::ACAO_PERFIL_ALTERADO, $request->ip(), $request->userAgent());
        }

        return redirect()->route('perfil.edit')
            ->with('status', 'Perfil actualizado com sucesso.');
    }
}
