<?php

namespace App\Notifications;

use App\Services\Auth\AccountUrls;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

class VerifyEmailNotification extends VerifyEmail
{
    protected function verificationUrl($notifiable)
    {
        return AccountUrls::verification($notifiable);
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Confirme su correo en INUDI NeuroLab')
            ->greeting('Confirme su correo electrónico')
            ->line('Para utilizar su cuenta, confirme que tiene acceso a este correo.')
            ->action('Confirmar mi correo', $this->verificationUrl($notifiable))
            ->line('La confirmación del correo no sustituye la aprobación del administrador ni la activación de una cuenta estudiantil.')
            ->line('Si no solicitó una cuenta, ignore este mensaje.')
            ->salutation('Equipo de INUDI NeuroLab')
            ->view('emails.account-action', [
                'eyebrow' => 'VERIFICACIÓN DE CORREO',
                'previewText' => 'Confirme su correo para completar el registro en INUDI NeuroLab.',
                'expiryLabel' => 'Vigente durante '.config('auth.verification.expire', 60).' minutos',
                'expiryText' => 'Si el enlace vence, puede solicitar uno nuevo desde la pantalla de confirmación.',
            ]);
    }
}
