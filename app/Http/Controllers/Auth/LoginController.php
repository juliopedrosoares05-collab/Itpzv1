<?php

namespace App\Http\Controllers\Auth;

use App\Acessos\DoisFactores\CodigoDoisFactorSender;
use App\Http\Controllers\Controller;
use App\Models\CodigoDoisFactor;
use App\Models\RegistoAcesso;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, CodigoDoisFactorSender $sender): RedirectResponse
    {
        $credentials = $request->validate([
            'utilizador' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'utilizador.required' => 'Informe o utilizador.',
            'password.required' => 'Informe a senha.',
        ]);

        $user = User::query()
            ->where('utilizador', $credentials['utilizador'])
            ->first();

        $passwordOk = $user && Hash::check($credentials['password'], $user->senha);

        if (! $user || ! $passwordOk || ! $user->activo) {
            RegistoAcesso::registar(
                $user && $passwordOk ? $user : $user,
                'login_falha',
                $request->ip(),
                $request->userAgent(),
                $credentials['utilizador']
            );

            return back()
                ->withInput($request->only('utilizador'))
                ->withErrors([
                    'utilizador' => 'Utilizador ou senha inválidos.',
                ]);
        }

        if ($user->requerDoisFactores()) {
            $codigo = (string) random_int(100000, 999999);
            $minutos = (int) config('acessos.dois_factores_validade', 5);

            try {
                $destino = $sender->enviar($user, $codigo);
            } catch (\RuntimeException $e) {
                RegistoAcesso::registar($user, '2fa_falha', $request->ip(), $request->userAgent());

                return back()
                    ->withInput($request->only('utilizador'))
                    ->withErrors(['utilizador' => $e->getMessage()]);
            }

            CodigoDoisFactor::query()
                ->where('utilizador_id', $user->id)
                ->whereNull('confirmado_em')
                ->delete();

            $registo = CodigoDoisFactor::query()->create([
                'utilizador_id' => $user->id,
                'codigo_hash' => Hash::make($codigo),
                'destino' => $destino,
                'expira_em' => now()->addMinutes($minutos),
                'tentativas' => 0,
            ]);

            $request->session()->put('2fa:user_id', $user->id);
            $request->session()->put('2fa:codigo_id', $registo->id);
            $request->session()->put('2fa:remember', $request->boolean('remember'));

            RegistoAcesso::registar($user, '2fa_enviado', $request->ip(), $request->userAgent());

            $canal = $sender->canalUtilizado();

            return redirect()->route('two-factor.show')
                ->with('status', "Foi enviado um código de confirmação para o seu {$canal}.");
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $user->forceFill(['ultimo_acesso_em' => now()])->save();
        RegistoAcesso::registar($user, 'login_sucesso', $request->ip(), $request->userAgent());

        if ($user->mustChangePassword()) {
            return redirect()->route('password.change');
        }

        return redirect()->intended($this->redirectPathFor($user));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user) {
            RegistoAcesso::registar($user, 'logout', $request->ip(), $request->userAgent());
        }

        return redirect()->route('login');
    }

    public static function redirectPathFor($user): string
    {
        return route('painel');
    }
}
