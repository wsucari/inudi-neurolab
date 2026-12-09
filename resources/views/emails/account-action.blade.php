<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>{{ $subject }}</title>
    <style>
        @media only screen and (max-width:600px) {
            .email-outer { padding:24px 12px !important; }
            .email-content { padding:28px 24px !important; }
            .email-brand { padding:24px !important; }
            .email-heading { font-size:27px !important; }
            .email-button { display:block !important; text-align:center !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#f0f4f8;color:#334155;font-family:Arial,Helvetica,sans-serif;line-height:1.65;-webkit-text-size-adjust:100%">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent">{{ $previewText ?? $subject }}</div>
    <table role="presentation" style="width:100%;border-collapse:collapse;background:#f0f4f8">
        <tr><td class="email-outer" style="padding:48px 20px">
            <table role="presentation" style="width:100%;max-width:580px;margin:0 auto;border-spacing:0;background:#ffffff;border:1px solid #e2e8f0;border-radius:20px;overflow:hidden;box-shadow:0 12px 40px rgba(15,23,42,0.07)">
                <tr><td style="height:5px;background:#14b8a6;border-radius:20px 20px 0 0;font-size:0;line-height:0">&nbsp;</td></tr>
                <tr><td class="email-brand" style="padding:28px 40px;border-bottom:1px solid #edf2f7">
                    <table role="presentation" style="border-collapse:collapse"><tr>
                        <td style="width:42px;vertical-align:middle"><div style="width:42px;height:42px;line-height:42px;background:#0f2340;border-radius:12px;color:#5eead4;text-align:center;font-size:23px;font-weight:bold">N</div></td>
                        <td style="padding-left:13px;line-height:1.4"><div style="font-size:20px;letter-spacing:-0.5px;color:#0f2340">INUDI <strong>NeuroLab</strong></div><div style="font-size:11px;color:#64748b">Laboratorio universitario de neuroeducación</div></td>
                    </tr></table>
                </td></tr>
                <tr><td class="email-content" style="padding:36px 40px 32px">
                    <p style="margin:0 0 20px"><span style="display:inline-block;background:#e9f9f5;border:1px solid #c8eee3;border-radius:20px;padding:5px 12px;color:#0f766e;font-size:10px;font-weight:bold;letter-spacing:1px">{{ $eyebrow ?? 'SU CUENTA' }}</span></p>
                    <h1 class="email-heading" style="margin:0 0 20px;color:#0f2340;font-size:30px;line-height:1.2;font-weight:700;letter-spacing:-0.7px">{{ $greeting }}</h1>
                    @foreach($introLines as $line)<p style="margin:0 0 16px;font-size:15px">{{ $line }}</p>@endforeach
                    <p style="margin:28px 0"><a class="email-button" href="{{ $actionUrl }}" style="display:inline-block;padding:14px 24px;background:#0f766e;border:1px solid #0f766e;border-radius:10px;color:#ffffff;text-decoration:none;font-size:15px;font-weight:bold;line-height:1.5;mso-padding-alt:14px 24px">{{ $actionText }}</a></p>
                    <table role="presentation" style="width:100%;border-collapse:separate;border-spacing:0;margin:0 0 24px;background:#f7f9fc;border:1px solid #e2e8f0;border-radius:12px"><tr><td style="padding:14px 16px;font-size:13px;color:#475569"><strong style="color:#0f2340">{{ $expiryLabel ?? 'Enlace temporal' }}</strong><br>{{ $expiryText ?? 'Utilice este enlace únicamente para gestionar su cuenta.' }}</td></tr></table>
                    @foreach($outroLines as $line)<p style="margin:0 0 16px;color:#64748b;font-size:13px">{{ $line }}</p>@endforeach
                    <p style="margin:24px 0 0;font-size:14px;font-weight:bold;color:#0f2340">{{ $salutation }}</p>
                </td></tr>
                <tr><td class="email-content" style="padding:24px 40px;background:#f8fafc;border-top:1px solid #e2e8f0;border-radius:0 0 20px 20px">
                    <p style="margin:0 0 10px;font-size:12px;color:#64748b">Si el botón no funciona, copie y pegue este enlace en su navegador:</p>
                    <p style="margin:0;font-size:11px;line-height:1.6;overflow-wrap:anywhere;word-break:break-all"><a href="{{ $actionUrl }}" style="color:#0f766e;text-decoration:underline">{{ $actionUrl }}</a></p>
                </td></tr>
            </table>
            <table role="presentation" style="width:100%;max-width:580px;margin:0 auto;border-collapse:collapse"><tr><td style="padding:24px 12px 0;text-align:center;font-size:11px;line-height:1.8;color:#64748b"><strong style="color:#475569">INUDI Perú · {{ date('Y') }}</strong><br>Aprendizaje y ciencia, conectados.<br>Por su seguridad, no comparta este enlace.</td></tr></table>
        </td></tr>
    </table>
</body>
</html>
