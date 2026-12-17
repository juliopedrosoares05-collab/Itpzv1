<?php

namespace App\Acessos\Sms;

use Illuminate\Support\Facades\Log;

class LogSmsProvider implements SmsProvider
{
    public function enviar(string $destino, string $mensagem): void
    {
        Log::info('[SMS FAKE] Mensagem enviada.', [
            'destino' => $destino,
            'mensagem' => $mensagem,
        ]);
    }
}
