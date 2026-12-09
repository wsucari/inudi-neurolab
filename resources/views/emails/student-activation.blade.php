<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Activación de cuenta - INUDI NeuroLab</title>
</head>

<body style="background:#eef2f7;padding:30px;font-family:Arial,sans-serif;">

    <div style="max-width:600px;margin:auto;background:white;border-radius:12px;overflow:hidden;">

        <header style="background:#07111f;color:white;padding:30px;">
            <h1 style="margin:0;">
                INUDI <span style="color:#2dd4bf;">NeuroLab</span>
            </h1>

            <p>Laboratorio universitario de neuroeducación</p>
        </header>

        <main style="padding:30px;color:#1f2937;">

            <h2>Bienvenido(a), {{ $studentName }}</h2>

            <p>
                Su cuenta estudiantil ha sido registrada en
                INUDI NeuroLab.
            </p>

            <p>
                Para acceder a los laboratorios, simulaciones
                y actividades académicas, establezca su contraseña.
            </p>

            <p style="margin:30px 0;">
                <a href="{{ $activationUrl }}"
                   style="background:#0d9488;color:white;padding:15px 25px;text-decoration:none;border-radius:7px;">
                    Activar mi cuenta
                </a>
            </p>

            <p>
                Este enlace tiene una vigencia de 48 horas
                y solo puede utilizarse una vez.
            </p>

            <p>
                Si no reconoce este registro, ignore el mensaje
                y comuníquese con la administración.
            </p>

        </main>

        <footer style="background:#07111f;color:#cbd5e1;padding:20px;text-align:center;">
            INUDI Perú &copy; {{ date('Y') }}
        </footer>

    </div>

</body>
</html>
