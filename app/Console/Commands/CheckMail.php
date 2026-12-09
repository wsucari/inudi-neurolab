<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;

class CheckMail extends Command
{
    protected $signature = 'neurolab:mail-check {--connect : Comprueba conexión TLS y autenticación SMTP sin enviar mensajes}';

    protected $description = 'Comprueba el correo sin mostrar credenciales ni enviar mensajes';

    public function handle(): int
    {
        if (config('mail.default') !== 'smtp') {
            $this->error('El transporte activo no es SMTP. Configure MAIL_MAILER=smtp para la entrega real.');

            return self::FAILURE;
        }
        if (! filter_var(config('mail.from.address'), FILTER_VALIDATE_EMAIL)) {
            $this->error('Configure una dirección válida en MAIL_FROM_ADDRESS.');

            return self::FAILURE;
        }
        $transport = null;
        try {
            $transport = Mail::mailer()->getSymfonyTransport();
            if (! $transport instanceof EsmtpTransport) {
                $this->error('No se pudo seleccionar un transporte SMTP directo.');

                return self::FAILURE;
            }
            $this->info('Transporte SMTP y remitente configurados. Credenciales ocultas.');
            $host = parse_url((string) config('app.url'), PHP_URL_HOST);
            if (app()->environment('production') && (
                parse_url((string) config('app.url'), PHP_URL_SCHEME) !== 'https'
                || ! $host || in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true)
            )) {
                $this->error('En producción, APP_URL debe indicar la URL pública HTTPS de NeuroLab.');

                return self::FAILURE;
            }
            if (! $host || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
                $this->warn('APP_URL apunta a un entorno local. En producción debe ser la URL pública HTTPS para generar enlaces utilizables.');
            }
            if (app()->environment('production') && ! $transport->isTlsRequired() && ! $transport->getStream()->isTLS()) {
                $this->error('En producción, SMTP debe exigir TLS. Configure MAIL_REQUIRE_TLS=true o utilice SMTPS.');

                return self::FAILURE;
            }
            if (! $this->option('connect')) {
                $this->line('Use --connect para comprobar la conexión sin enviar un correo.');

                return self::SUCCESS;
            }
            $transport->start();
            // En STARTTLS, isTLS() conserva el valor del esquema inicial. El transporte
            // exige TLS antes de devolver el control cuando require_tls está activo.
            $tls = $transport->isTlsRequired() || $transport->getStream()->isTLS();
            $authenticated = (bool) preg_match('/\] < 235[ -]/', $transport->getStream()->getDebug());
            $transport->stop();
            $this->info($tls ? 'Conexión SMTP con TLS completada.' : 'Conexión SMTP establecida. TLS no exigido por la configuración; revise MAIL_REQUIRE_TLS.');
            if ($authenticated) {
                $this->info('Autenticación SMTP confirmada por el servidor.');
            } else {
                $this->warn('El servidor no confirmó autenticación SMTP en esta conexión.');
            }
            $this->line('No se envió ningún mensaje. Esta comprobación no verifica la recepción en la bandeja de entrada.');

            return self::SUCCESS;
        } catch (\Exception $exception) {
            // Las respuestas SMTP pueden contener credenciales; nunca se imprimen ni se registran aquí.
            $message = strtolower($exception->getMessage());
            $reason = match (true) {
                str_contains($message, 'certificate') => 'No se pudo validar el certificado TLS. Revise las CA de PHP y el certificado del servidor.',
                str_contains($message, 'authenticate') => 'El servidor rechazó la autenticación. Revise MAIL_USERNAME, MAIL_PASSWORD y las políticas del proveedor.',
                str_contains($message, 'tls') => 'No se pudo establecer TLS. Revise el esquema, puerto y soporte STARTTLS del servidor.',
                default => 'No se pudo completar la conexión SMTP. Revise host, puerto, conectividad y credenciales.',
            };
            $this->error($reason);

            return self::FAILURE;
        } finally {
            if ($transport instanceof EsmtpTransport) {
                try {
                    $transport->stop();
                } catch (\Exception $exception) { /* Sin salida con datos del servidor. */
                }
            }
        }
    }
}
