<?php

/**
 * ============================================================
 * INUDI NEUROLAB
 * Laboratorio universitario virtual de neuroeducación
 * ============================================================
 *
 * Archivo: config/app.php
 * Framework: Laravel 12
 * Organización: INUDI Perú
 *
 * Descripción:
 * Configuración general de la aplicación, identidad institucional,
 * entorno de ejecución, localización, seguridad, cifrado y
 * mantenimiento del sistema.
 *
 * Las variables configurables se obtienen del archivo .env.
 * ============================================================
 */

return [

    /*
    |--------------------------------------------------------------------------
    | 01. Nombre de la aplicación
    |--------------------------------------------------------------------------
    |
    | Define el nombre oficial del software.
    |
    | Se utiliza en las interfaces, notificaciones, correos
    | electrónicos y otros componentes del sistema que necesitan
    | identificar el nombre de la aplicación.
    |
    | Variable de entorno: APP_NAME
    |
    */

    'name' => env('APP_NAME', 'INUDI NeuroLab'),

    /*
    |--------------------------------------------------------------------------
    | 02. Entorno de ejecución
    |--------------------------------------------------------------------------
    |
    | Determina el entorno en el que se ejecuta INUDI NeuroLab.
    |
    | Entornos habituales:
    |
    | local      : Desarrollo y pruebas locales.
    | testing    : Ejecución de pruebas automatizadas.
    | staging    : Validación previa a la publicación.
    | production : Sistema publicado para usuarios reales.
    |
    | Variable de entorno: APP_ENV
    |
    | Por seguridad, el valor predeterminado es production.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | 03. Modo de depuración
    |--------------------------------------------------------------------------
    |
    | Controla la visualización de información detallada cuando
    | se produce un error dentro de la aplicación.
    |
    | true  : Muestra información técnica para el desarrollador.
    | false : Muestra mensajes de error generales.
    |
    | Durante el desarrollo local puede permanecer habilitado.
    | En producción debe estar deshabilitado para evitar exponer
    | información confidencial del sistema.
    |
    | Variable de entorno: APP_DEBUG
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | 04. Dirección URL de la aplicación
    |--------------------------------------------------------------------------
    |
    | Define la dirección principal de INUDI NeuroLab.
    |
    | Laravel utiliza esta dirección, especialmente desde Artisan
    | y procesos sin una solicitud HTTP activa, para generar:
    |
    | - Enlaces de activación de cuentas.
    | - Enlaces de recuperación de contraseñas.
    | - Direcciones de recursos.
    | - Notificaciones y enlaces de acceso.
    |
    | Desarrollo local:
    | http://127.0.0.1:8000
    |
    | Producción:
    | Deberá utilizarse el dominio oficial mediante HTTPS.
    |
    | Variable de entorno: APP_URL
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | 05. Zona horaria de la aplicación
    |--------------------------------------------------------------------------
    |
    | Define la zona horaria predeterminada utilizada por PHP
    | y los componentes de Laravel.
    |
    | INUDI NeuroLab utilizará inicialmente la zona horaria
    | correspondiente al territorio peruano:
    |
    | America/Lima (UTC-05:00)
    |
    | Esta configuración se utilizará en:
    |
    | - Registro de usuarios.
    | - Aprobación de matrículas.
    | - Periodos académicos.
    | - Programación de actividades.
    | - Inicio y finalización de evaluaciones.
    | - Activación de cuentas.
    | - Registros de auditoría.
    | - Generación de informes.
    |
    | Variable de entorno: APP_TIMEZONE
    |
    */

    'timezone' => env('APP_TIMEZONE', 'America/Lima'),

    /*
    |--------------------------------------------------------------------------
    | 06. Idioma y localización
    |--------------------------------------------------------------------------
    |
    | Define el idioma principal utilizado por la aplicación.
    |
    | INUDI NeuroLab se desarrollará inicialmente en español,
    | con posibilidad de incorporar otros idiomas en el futuro.
    |
    | es : Español.
    | en : Inglés.
    | pt : Portugués.
    | fr : Francés.
    |
    | Los mensajes traducidos deberán existir en los archivos
    | de idioma correspondientes.
    |
    | Variable de entorno: APP_LOCALE
    |
    */

    'locale' => env('APP_LOCALE', 'es'),

    /*
    |--------------------------------------------------------------------------
    | 07. Idioma alternativo
    |--------------------------------------------------------------------------
    |
    | Define el idioma que utilizará Laravel cuando no encuentre
    | una traducción disponible en el idioma principal.
    |
    | Se mantiene el inglés como alternativa por compatibilidad
    | con los mensajes originales del framework.
    |
    | Variable de entorno: APP_FALLBACK_LOCALE
    |
    */

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | 08. Localización de datos ficticios
    |--------------------------------------------------------------------------
    |
    | Define la configuración regional de Faker, biblioteca
    | utilizada para generar datos ficticios durante el desarrollo
    | y la ejecución de pruebas automatizadas.
    |
    | Permitirá generar datos de prueba, tales como:
    |
    | - Nombres y apellidos.
    | - Direcciones.
    | - Correos electrónicos.
    | - Números telefónicos.
    | - Registros de usuarios.
    |
    | es_PE corresponde a la configuración regional peruana.
    | Los datos disponibles dependen de los proveedores de Faker.
    |
    | Variable de entorno: APP_FAKER_LOCALE
    |
    */

    'faker_locale' => env('APP_FAKER_LOCALE', 'es_PE'),

    /*
    |--------------------------------------------------------------------------
    | 09. Algoritmo de cifrado
    |--------------------------------------------------------------------------
    |
    | Define el algoritmo utilizado por los servicios de cifrado
    | de Laravel.
    |
    | AES-256-CBC utiliza una clave de 256 bits y Laravel incorpora
    | mecanismos de autenticación para proteger los datos cifrados.
    |
    | Se utiliza, entre otros casos, para proteger:
    |
    | - Cookies cifradas.
    | - Contenido de sesiones cifradas.
    | - Información procesada mediante los servicios Crypt.
    | - Otros valores confidenciales cifrados por la aplicación.
    |
    | No debe confundirse el cifrado con el hashing de contraseñas.
    | Las contraseñas se protegen mediante algoritmos de hashing.
    |
    */

    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | 10. Clave de seguridad de la aplicación
    |--------------------------------------------------------------------------
    |
    | Clave principal utilizada por los servicios de cifrado
    | y otros mecanismos de seguridad de Laravel.
    |
    | La clave debe obtenerse exclusivamente desde el archivo .env.
    |
    | IMPORTANTE:
    |
    | - No publicar esta clave.
    | - No compartirla con terceros.
    | - No incorporarla directamente al código fuente.
    | - No modificarla sin evaluar los datos cifrados existentes.
    |
    | Laravel permite generar una nueva clave mediante:
    |
    | php artisan key:generate
    |
    | Este comando no debe ejecutarse indiscriminadamente
    | en una aplicación que ya contiene información cifrada.
    |
    | Variable de entorno: APP_KEY
    |
    */

    'key' => env('APP_KEY'),

    /*
    |--------------------------------------------------------------------------
    | 11. Claves de cifrado anteriores
    |--------------------------------------------------------------------------
    |
    | Permite conservar temporalmente claves anteriores durante
    | un procedimiento controlado de rotación de claves.
    |
    | Laravel utiliza estas claves para intentar descifrar
    | información generada antes de una rotación.
    |
    | Las claves se especifican en el archivo .env, separadas
    | mediante comas.
    |
    | Las claves comprometidas no deben conservarse de forma
    | indefinida, pues representan un riesgo de seguridad.
    |
    | Variable de entorno: APP_PREVIOUS_KEYS
    |
    */

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | 12. Modo de mantenimiento
    |--------------------------------------------------------------------------
    |
    | Permite suspender temporalmente el acceso a INUDI NeuroLab
    | durante procedimientos de actualización o mantenimiento.
    |
    | Puede utilizarse durante:
    |
    | - Actualizaciones del software.
    | - Migraciones de base de datos.
    | - Instalación de nuevos módulos.
    | - Corrección de errores críticos.
    | - Mantenimiento de infraestructura.
    |
    | Controladores admitidos:
    |
    | file  : Utiliza un archivo local.
    | cache : Utiliza un sistema de caché compartido.
    |
    | Activar el modo de mantenimiento:
    |
    | php artisan down
    |
    | Desactivar el modo de mantenimiento:
    |
    | php artisan up
    |
    | Durante el desarrollo local utilizaremos file.
    |
    */

    'maintenance' => [

        // Controlador del modo de mantenimiento.
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),

        // Almacenamiento utilizado cuando el controlador es cache.
        'store' => env('APP_MAINTENANCE_STORE', 'database'),

    ],

];

/**
 * ============================================================
 * FIN DE LA CONFIGURACIÓN GENERAL
 * INUDI NEUROLAB - INUDI PERÚ
 * ============================================================
 */
