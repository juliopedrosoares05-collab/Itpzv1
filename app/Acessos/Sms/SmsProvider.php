<?php

namespace App\Acessos\Sms;

interface SmsProvider
{
    public function enviar(string $destino, string $mensagem): void;
}
