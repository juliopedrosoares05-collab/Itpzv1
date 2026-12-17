<?php

namespace App\Acessos\DoisFactores;

use App\Acessos\Sms\SmsProvider;
use App\Mail\Autenticacao\CodigoVerificacaoMail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Envio do código de verificação do segundo factor.
 *
 * O canal preferencial é o email, enviado pelo SMTP relay do Brevo.
 * Se não houver email ou o envio falhar, usa-se o SMS como contingência.
 */
class CodigoDoisFactorSender
{
    private const CANAL_EMAIL = 'email';

    private const CANAL_CONTACTO = 'contacto';

    private string $canalUtilizado = self::CANAL_CONTACTO;

    public function __construct(private readonly SmsProvider $sms)
    {
    }

    public function usaEmail(User $user): bool
    {
        return (string) config('acessos.dois_factores_canal', self::CANAL_EMAIL) === self::CANAL_EMAIL
            && filled($user->email);
    }

    public function descricaoCanal(?string $destino = null): string
    {
        if ($destino !== null) {
            return str_contains($destino, '@') ? self::CANAL_EMAIL : self::CANAL_CONTACTO;
        }

        return $this->canalUtilizado;
    }

    public function canalUtilizado(): string
    {
        return $this->canalUtilizado;
    }

    /**
     * Envia o código e devolve o destino mascarado para apresentação.
     */
    public function enviar(User $user, string $codigo, bool $reenviando = false): string
    {
        $minutos = (int) config('acessos.dois_factores_validade', 5);

        if ($this->usaEmail($user)) {
            try {
                Mail::mailer((string) config('brevo.mailer', 'brevo'))
                    ->to($user->email)
                    ->send(new CodigoVerificacaoMail($codigo, $minutos, $reenviando));

                $this->canalUtilizado = self::CANAL_EMAIL;

                return $this->mascararEmail((string) $user->email);
            } catch (\Throwable $e) {
                Log::warning('Falha ao enviar código 2FA pelo SMTP do Brevo.', [
                    'utilizador_id' => $user->id,
                    'erro' => $e->getMessage(),
                ]);
            }
        }

        if (filled($user->telefone)) {
            $this->sms->enviar(
                (string) $user->telefone,
                "Código de confirmação (".config('instituto.sigla', 'ITPZ')."): {$codigo}. Válido por {$minutos} minutos."
            );

            $this->canalUtilizado = self::CANAL_CONTACTO;

            return $this->mascararContacto((string) $user->telefone);
        }

        throw new \RuntimeException('Não foi possível enviar o código de confirmação. Contacte a secretaria.');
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
