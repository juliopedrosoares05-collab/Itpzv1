<?php

namespace App\Mail\Estudantes;

use App\Models\Estudante;
use App\Models\PreRegistoEstudante;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConfirmacaoPreRegistoMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PreRegistoEstudante $preRegisto,
        public ?Estudante $estudante = null,
        public ?string $senhaTemporaria = null,
        public bool $reenviando = false,
    ) {
    }

    public function envelope(): Envelope
    {
        $assunto = $this->reenviando
            ? 'ITPZ - Dados de acesso do estudante'
            : 'ITPZ - Confirmação de inscrição';

        return new Envelope(
            subject: $assunto,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.estudantes.confirmacao-pre-registo',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
