<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Mensaje institucional de activación estudiantil.
 */
class StudentActivationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Datos necesarios para personalizar el correo.
     */
    public function __construct(
        public string $studentName,
        public string $activationUrl
    ) {}

    /**
     * Asunto del mensaje.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Activa tu cuenta de INUDI NeuroLab'
        );
    }

    /**
     * Plantilla utilizada para generar el mensaje.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.student-activation'
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
