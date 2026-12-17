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

class TwoFactorController extends Controller
{
    public function show(Request $request, CodigoDoisFactorSender $sender): View|RedirectResponse
    {
        $pendente = $this->pendente($request);

        if (! $pendente) {
            return redirect()->route('login');
        }

        [$user, $codigo] = $pendente;

        $destino = $codigo->destino ?? $sender->descricaoDestino($user);

        return view('auth.two-factor', [
            'destino' => $destino,
            'canal' => $sender->descricaoCanal($destino),
            'expiraEm' => $codigo->expira_em,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'codigo' => ['required', 'string', 'size:6'],
        ], [
            'codigo.required' => 'Informe o código de confirmação.',
            'codigo.size' => 'O código deve ter 6 dígitos.',
        ]);

        $pendente = $this->pendente($request);
        if (! $pendente) {
            return redirect()->route('login')->withErrors([
                'utilizador' => 'A sessão de confirmação expirou. Inicie sessão novamente.',
            ]);
        }

        [$user, $codigo] = $pendente;

        if ($codigo->confirmado()) {
            $this->limparSessao($request);

            return redirect()->route('login');
        }

        if ($codigo->expirado()) {
            return back()->withErrors(['codigo' => 'O código expirou. Peça um novo código.']);
        }

        if ($codigo->tentativas >= 5) {
            return back()->withErrors(['codigo' => 'Excedeu o número de tentativas. Peça um novo código.']);
        }

        if (! Hash::check((string) $request->string('codigo'), $codigo->codigo_hash)) {
            $codigo->increment('tentativas');
            RegistoAcesso::registar($user, '2fa_falha', $request->ip(), $request->userAgent());

            return back()->withErrors(['codigo' => 'O código informado não é válido.']);
        }

        $codigo->forceFill(['confirmado_em' => now()])->save();

        Auth::login($user, (bool) $request->session()->get('2fa:remember', false));
        $request->session()->forget(['2fa:user_id', '2fa:codigo_id', '2fa:remember']);
        $request->session()->regenerate();

        $user->forceFill(['ultimo_acesso_em' => now()])->save();
        RegistoAcesso::registar($user, 'login_sucesso', $request->ip(), $request->userAgent());

        if ($user->mustChangePassword()) {
            return redirect()->route('password.change');
        }

        return redirect()->intended(LoginController::redirectPathFor($user));
    }

    public function resend(Request $request, CodigoDoisFactorSender $sender): RedirectResponse
    {
        $pendente = $this->pendente($request);
        if (! $pendente) {
            return redirect()->route('login');
        }

        [$user, $codigo] = $pendente;

        if ($codigo->reenviado_em && $codigo->reenviado_em->diffInSeconds(now()) < 60) {
            return back()->withErrors(['codigo' => 'Aguarde alguns segundos antes de pedir novo código.']);
        }

        $novoCodigo = (string) random_int(100000, 999999);
        $minutos = (int) config('acessos.dois_factores_validade', 5);

        try {
            $destino = $sender->enviar($user, $novoCodigo, true);
        } catch (\RuntimeException $e) {
            RegistoAcesso::registar($user, '2fa_falha', $request->ip(), $request->userAgent());

            return back()->withErrors(['codigo' => $e->getMessage()]);
        }

        $codigo->forceFill([
            'codigo_hash' => Hash::make($novoCodigo),
            'destino' => $destino,
            'expira_em' => now()->addMinutes($minutos),
            'tentativas' => 0,
            'reenviado_em' => now(),
        ])->save();

        RegistoAcesso::registar($user, '2fa_reenviado', $request->ip(), $request->userAgent());

        return back()->with('status', 'Novo código enviado.');
    }

    /**
     * @return array{0: User, 1: CodigoDoisFactor}|null
     */
    private function pendente(Request $request): ?array
    {
        $userId = $request->session()->get('2fa:user_id');
        $codigoId = $request->session()->get('2fa:codigo_id');

        if (! $userId || ! $codigoId) {
            return null;
        }

        $user = User::query()->find($userId);
        $codigo = CodigoDoisFactor::query()->where('utilizador_id', $userId)->find($codigoId);

        if (! $user || ! $codigo || ! $user->activo) {
            $this->limparSessao($request);

            return null;
        }

        return [$user, $codigo];
    }

    private function limparSessao(Request $request): void
    {
        $request->session()->forget(['2fa:user_id', '2fa:codigo_id', '2fa:remember']);
    }
}
