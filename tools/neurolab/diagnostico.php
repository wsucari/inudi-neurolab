<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| INUDI NEUROLAB - MODULO 32
| SISTEMA DE DIAGNOSTICO INTEGRAL
|--------------------------------------------------------------------------
|
| Comprueba los requisitos tecnicos, archivos, rutas,
| middleware, configuraciones e integridad de SQLite.
|
| El diagnostico no modifica registros institucionales
| ni muestra contrasenas, claves o datos personales.
|
*/

// ==========================================================
// 01. CONFIGURACION GENERAL
// ==========================================================

$root = dirname(__DIR__, 2);

$manifestPath = __DIR__.'/manifest.json';

$mode = $argv[1] ?? 'local';

$errors = 0;
$warnings = 0;
$ok = 0;


// ==========================================================
// 02. FUNCIONES DEL DIAGNOSTICO
// ==========================================================

/**
 * Registra el resultado de una comprobacion.
 */
function check(
    bool $pass,
    string $label,
    bool $warning = false
): void {
    global $errors, $warnings, $ok;

    if ($pass) {

        ++$ok;

        echo "[OK] $label\n";

    } elseif ($warning) {

        ++$warnings;

        echo "[AVISO] $label\n";

    } else {

        ++$errors;

        echo "[FALLO] $label\n";

    }
}


/**
 * Presenta los resultados consolidados.
 */
function finish(): never
{
    global $errors, $warnings, $ok;

    $total = $ok + $errors + $warnings;

    $percentage = $total > 0
        ? ($ok / $total) * 100
        : 0;

    echo "\n";
    echo "==================================================\n";
    echo "RESULTADO DEL DIAGNOSTICO - INUDI NEUROLAB\n";
    echo "==================================================\n";

    echo "Correctos: $ok | Fallos: $errors | Avisos: $warnings\n";

    echo "Total de comprobaciones: $total\n";

    echo "Porcentaje satisfactorio: "
        .number_format($percentage, 2)
        ."%\n";

    if ($errors === 0 && $warnings === 0) {

        echo "[RESULTADO] Todas las comprobaciones superadas.\n";

    } elseif ($errors === 0) {

        echo "[RESULTADO] Sin fallos. Revisar los avisos.\n";

    } else {

        echo "[RESULTADO] Existen componentes por corregir.\n";

    }

    echo "\n";

    echo "No equivale a una certificacion de seguridad ";
    echo "ni validez cientifica.\n";

    exit($errors > 0 ? 1 : 0);
}


// ==========================================================
// 03. VALIDACION DEL MODO DE EJECUCION
// ==========================================================

if (!in_array(
    $mode,
    ['local', 'produccion', 'archivos'],
    true
)) {

    fwrite(STDERR, "Modo de diagnostico invalido.\n");

    fwrite(
        STDERR,
        "Modos disponibles: local, produccion, archivos.\n"
    );

    exit(2);

}


// ==========================================================
// 04. CARGA DEL MANIFIESTO DE COMPONENTES
// ==========================================================

try {

    if (!is_file($manifestPath) || !is_readable($manifestPath)) {

        check(false, 'Manifiesto de componentes disponible');

        finish();

    }

    $manifestContent = file_get_contents($manifestPath);

    if ($manifestContent === false) {

        check(false, 'Lectura del manifiesto');

        finish();

    }

    $manifest = json_decode(
        $manifestContent,
        true,
        512,
        JSON_THROW_ON_ERROR
    );

    if (!is_array($manifest)) {

        check(false, 'Estructura del manifiesto');

        finish();

    }

    $requiredSections = [
        'route_files',
        'assets',
        'tests',
        'routes',
        'tables',
    ];

    foreach ($requiredSections as $section) {

        if (
            !isset($manifest[$section]) ||
            !is_array($manifest[$section]) ||
            !array_is_list($manifest[$section])
        ) {

            check(
                false,
                'Seccion valida del manifiesto: '.$section
            );

            finish();

        }

        foreach ($manifest[$section] as $item) {

            if (!is_string($item) || trim($item) === '') {

                check(
                    false,
                    'Contenido valido del manifiesto: '.$section
                );

                finish();

            }

        }

    }

} catch (Throwable $e) {

    check(false, 'No se pudo cargar el manifiesto JSON');

    finish();

}


// ==========================================================
// 05. VERIFICACION DEL ENTORNO PHP
// ==========================================================

check(
    PHP_VERSION_ID >= 80200,
    'PHP >= 8.2'
);

$extensions = [
    'pdo_sqlite',
    'mbstring',
    'zip',
    'dom',
    'fileinfo',
    'gd',
    'openssl',
];

foreach ($extensions as $ext) {

    check(
        extension_loaded($ext),
        'Extension '.$ext
    );

}


// ==========================================================
// 06. VERIFICACION DE ARCHIVOS DEL SISTEMA
// ==========================================================

$requiredFiles = array_merge(

    $manifest['route_files'],

    $manifest['assets'],

    $manifest['tests'],

    [
        'artisan',
        'vendor/autoload.php',
        'bootstrap/app.php',
        'resources/views/layouts/app.blade.php',
    ]

);

foreach ($requiredFiles as $file) {

    check(
        is_file($root.'/'.$file),
        'Archivo '.$file
    );

}


// ==========================================================
// 07. FINALIZACION DEL MODO ARCHIVOS
// ==========================================================

if ($mode === 'archivos') {

    finish();

}


// ==========================================================
// 08. VERIFICACION DE ARCHIVOS ESENCIALES
// ==========================================================

if (
    !is_file($root.'/vendor/autoload.php') ||
    !is_file($root.'/bootstrap/app.php')
) {

    finish();

}


// ==========================================================
// 09. INICIALIZACION DE LARAVEL
// ==========================================================

try {

    if (!chdir($root)) {

        check(false, 'Acceso al directorio del proyecto');

        finish();

    }

    require $root.'/vendor/autoload.php';

    $app = require $root.'/bootstrap/app.php';


    /*
    |--------------------------------------------------------------------------
    | Inicializacion del kernel de consola
    |--------------------------------------------------------------------------
    |
    | Carga las configuraciones, proveedores de servicios
    | y rutas necesarias para el diagnostico.
    |
    */

    $consoleKernel = $app->make(
        \Illuminate\Contracts\Console\Kernel::class
    );

    $consoleKernel->bootstrap();


    /*
    |--------------------------------------------------------------------------
    | CORRECCION: inicializacion del kernel HTTP
    |--------------------------------------------------------------------------
    |
    | Laravel 12 configura los grupos de middleware al
    | resolver el kernel HTTP.
    |
    | El kernel de consola, por si solo, puede no registrar
    | el grupo web en el enrutador.
    |
    | Esta inicializacion evita falsos negativos durante
    | la comprobacion del middleware NeurolabAudit.
    |
    | No se ejecuta ninguna solicitud HTTP.
    |
    */

    $httpKernel = $app->make(
        \Illuminate\Contracts\Http\Kernel::class
    );


    // ======================================================
    // 10. VERIFICACION DE RUTAS
    // ======================================================

    $router = $app->make('router');

    foreach ($manifest['routes'] as $name) {

        check(
            $router->getRoutes()->hasNamedRoute($name),
            'Ruta '.$name
        );

    }


    // ======================================================
    // 11. VERIFICACION DEL MIDDLEWARE DE AUDITORIA
    // ======================================================

    $middlewareGroups = $router->getMiddlewareGroups();

    $web = $middlewareGroups['web'] ?? [];

    $auditMiddleware =
        \App\Http\Middleware\NeurolabAudit::class;


    /*
    | Comprueba la existencia de la clase y su registro
    | efectivo dentro del grupo web.
    */

    $auditExists = class_exists($auditMiddleware);

    $auditRegistered = in_array(
        $auditMiddleware,
        $web,
        true
    );

    check(
        $auditExists && $auditRegistered,
        'Middleware de auditoria en grupo web'
    );


    /*
    | Comprueba que el middleware no este duplicado.
    */

    $auditCount = count(

        array_filter(

            $web,

            static fn ($middleware): bool =>
                $middleware === $auditMiddleware

        )

    );

    check(
        $auditCount === 1,
        'Middleware de auditoria registrado una vez'
    );


    /*
    | Informacion adicional en caso de errores.
    */

    if (!$auditExists) {

        echo "[INFO] No se encontro la clase NeurolabAudit.\n";

    } elseif ($auditCount === 0) {

        echo "[INFO] Revisar el registro en bootstrap/app.php.\n";

    } elseif ($auditCount > 1) {

        echo "[INFO] El middleware presenta registros duplicados.\n";

    }


    // ======================================================
    // 12. CONFIGURACIONES DE LA APLICACION
    // ======================================================

    $cfg = $app->make('config');

    check(
        trim((string) $cfg->get('app.key')) !== '',
        'Clave de aplicacion configurada (valor oculto)'
    );

    check(
        $cfg->get('app.timezone') === 'America/Lima',
        'Zona horaria America/Lima',
        true
    );

    check(
        $cfg->get('session.http_only') === true,
        'Cookie HttpOnly'
    );

    check(
        $cfg->get('session.encrypt') === true,
        'Sesion cifrada',
        $mode !== 'produccion'
    );


    // ======================================================
    // 13. VERIFICACION DE LA BASE DE DATOS
    // ======================================================

    $db = $app->make('db')->connection();

    $isSqlite = $db->getDriverName() === 'sqlite';

    check(
        $isSqlite,
        'Conexion SQLite'
    );

    if ($isSqlite) {

        $pdo = $db->getPdo();


        /*
        |--------------------------------------------------------------------------
        | Proteccion de la conexion
        |--------------------------------------------------------------------------
        |
        | Impide escrituras mediante esta conexion durante
        | las comprobaciones de integridad.
        |
        */

        $pdo->exec('PRAGMA query_only = ON');


        // Verificacion de claves foraneas.

        check(

            (int) $pdo
                ->query('PRAGMA foreign_keys')
                ->fetchColumn() === 1,

            'Claves foraneas habilitadas'

        );


        // Recuperacion exclusiva de nombres de tablas.

        $tables = $pdo->query(

            "SELECT name
             FROM sqlite_master
             WHERE type = 'table'"

        )->fetchAll(PDO::FETCH_COLUMN);


        // Verificacion de las tablas institucionales.

        foreach ($manifest['tables'] as $table) {

            check(

                in_array($table, $tables, true),

                'Tabla '.$table

            );

        }


        // Verificacion rapida de integridad estructural.

        $integrity = $pdo
            ->query('PRAGMA quick_check')
            ->fetchAll(PDO::FETCH_COLUMN);

        check(

            $integrity === ['ok'],

            'Integridad SQLite (quick_check)'

        );


        // Verificacion de integridad referencial.

        $foreignKeyCheck = $pdo
            ->query('PRAGMA foreign_key_check')
            ->fetch();

        check(

            $foreignKeyCheck === false,

            'Integridad referencial SQLite'

        );

    }


    // ======================================================
    // 14. VERIFICACIONES DEL ENTORNO DE PRODUCCION
    // ======================================================

    if ($mode === 'produccion') {

        check(

            $app->environment('production'),

            'APP_ENV production'

        );

        check(

            $cfg->get('app.debug') === false,

            'APP_DEBUG deshabilitado'

        );

        check(

            parse_url(
                (string) $cfg->get('app.url'),
                PHP_URL_SCHEME
            ) === 'https',

            'APP_URL HTTPS'

        );

        check(

            $cfg->get('session.secure') === true,

            'Cookie Secure'

        );

        $mailTransport = $cfg->get('mail.default');

        check(

            is_string($mailTransport) &&
            trim($mailTransport) !== '' &&
            !in_array(
                $mailTransport,
                ['log', 'array', 'null'],
                true
            ) &&
            is_array(
                $cfg->get('mail.mailers.'.$mailTransport)
            ),

            'Transporte de correo configurado y no simulado'

        );

        echo "\n";

        echo "[MANUAL] Verificar HTTPS real, raiz public, ";
        echo "permisos, secretos, correo, respaldos ";
        echo "y autorizacion.\n";

    } else {

        echo "[INFO] Modo local: no se exige HTTPS ";
        echo "ni APP_DEBUG=false.\n";

    }

} catch (Throwable $e) {

    /*
    |--------------------------------------------------------------------------
    | Tratamiento seguro de excepciones
    |--------------------------------------------------------------------------
    |
    | No se imprime el mensaje completo porque podria
    | contener rutas privadas, consultas SQL, credenciales
    | o informacion institucional sensible.
    |
    */

    check(

        false,

        'No se pudo completar el arranque o consulta '

        .'(detalle omitido por seguridad)'

    );

}


// ==========================================================
// 15. RESULTADO FINAL
// ==========================================================

finish();
