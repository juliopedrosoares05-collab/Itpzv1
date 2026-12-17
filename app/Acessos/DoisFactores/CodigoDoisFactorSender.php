<?php

namespace App\Acessos\DoisFactores;

use App\Acessos\Sms\SmsProvider;
use App\Mail\Autenticacao\CodigoVerificacaoMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

/**
 * Envio do código de verificação do segundo factor.
 *
 * Na primeira fase o canal preferencial é o email; se não houver email
 * registado, usa-se o SMS como contingência.
 */
class CodigoDoisFactorSender
{
    private const CANAL_EMAIL = 'email';

    public function __construct(private readonly SmsProvider $sms)
    {
    }

    public function usaEmail(User $user): bool
    {
        return (string) config('acessos.dois_factores_canal', self::CANAL_EMAIL) === self::CANAL_EMAIL
            && filled($user->email);
    }

    public function descricaoCanal(User $user): string
    {
        return $this->usaEmail($user) ? 'email' : 'contacto';
    }

    /**
     * Envia o código e devolve o destino mascarado para apresentação.
     */
    public function enviar(User $user, string $codigo, bool $reenviando = false): string
    {
        $minutos = (int) config('acessos.dois_factores_validade', 5);

        if ($this->usaEmail($user)) {
            Mail::to($user->email)->send(new CodigoVerificacaoMail($codigo, $minutos, $reenviando));

            return $this->mascararEmail((string) $user->email);
        }

        if (filled($user->telefone)) {
            $this->sms->enviar(
                (string) $user->telefone,
                "Código de confirmação (".config('instituto.sigla', 'ITPZ')."): {$codigo}. Válido por {$minutos} minutos."
            );

            return $this->mascararContacto((string) $user->telefone);
        }

        return 'contacto registado';
    }

    public function descricaoDestino(User $user): string
    {
        if ($this->usaEmail($user)) {
            return $this->mascararEmail((string) $user->email);
        }

        if (filled($user->telefone)) {
            return $this->mascararContacto((string) $user->telefone);
        }

        return 'contacto registado';
    }

    private function mascararEmail(string $email): string
    {
        [$utilizador, $dominio] = array_pad(explode('@', $email, 2), 2, '');

        $inicio = mb_substr($utilizador, 0, 1);
        $fim = mb_substr($utilizador, -1);
        $visivel = $inicio === $fim ? $inicio : $inicio.'***'.$fim;

        return mb_substr($visivel.'@'.$dominio, 0, 30);
    }

    private function mascararContacto(string $contacto): string
    {
        $limpo = preg_replace('/\D+/', '', $contacto) ?: $contacto;
        $fim = substr($limpo, -2);

        return str_repeat('*', max(strlen($limpo) - 2, 0)).$fim;
    }
}
