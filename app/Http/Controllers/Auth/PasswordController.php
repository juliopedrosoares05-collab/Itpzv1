<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.change-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.required' => 'Informe a senha actual.',
            'current_password.current_password' => 'A senha actual não está correcta.',
            'password.required' => 'Informe a nova senha.',
            'password.confirmed' => 'A confirmação da nova senha não coincide.',
            'password.min' => 'A nova senha deve ter pelo menos :min caracteres.',
        ]);

        $user = $request->user();

        $user->forceFill([
            'senha' => Hash::make($validated['password']),
            'deve_alterar_senha' => false,
            'senha_alterada_em' => now(),
        ])->save();

        $request->session()->regenerate();

        return redirect()->intended(LoginController::redirectPathFor($user))
            ->with('status', 'Senha actualizada com sucesso.');
    }
}
