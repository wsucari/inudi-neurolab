<?php

namespace App\Notifications;

use App\Services\Auth\AccountUrls;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class ResetPasswordNotification extends ResetPassword
{
    public function toMail($notifiable): MailMessage
    {
        $url = AccountUrls::resetPassword($notifiable, $this->token);

        return (new MailMessage)->subject('Recuperar acceso a INUDI NeuroLab')
            ->greeting('Recuperación de contraseña')
            ->line('Recibimos una solicitud para recuperar el acceso a su cuenta.')
            ->action('Establecer una nueva contraseña', $url)
            ->line('Si no realizó esta solicitud, puede ignorar este mensaje.')
            ->salutation('Equipo de INUDI NeuroLab')
            ->view('emails.account-action', [
                'eyebrow' => 'RECUPERACIÓN DE ACCESO',
                'previewText' => 'Establezca una nueva contraseña para su cuenta de INUDI NeuroLab.',
                'expiryLabel' => 'Un solo uso · '.config('auth.passwords.users.expire').' minutos',
                'expiryText' => 'Al actualizar la contraseña se cerrarán las sesiones anteriores de su cuenta.',
            ]);
    }
}
