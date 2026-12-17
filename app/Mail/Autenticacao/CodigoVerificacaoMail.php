<?php

namespace App\Mail\Autenticacao;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodigoVerificacaoMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public string $codigo,
        public int $minutosValidade = 5,
        public bool $reenviando = false,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                (string) config('brevo.from.address'),
                (string) config('brevo.from.name'),
            ),
            subject: $this->reenviando
                ? 'ITPZ - Novo código de confirmação'
                : 'ITPZ - Código de confirmação de acesso',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.autenticacao.codigo-verificacao',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
