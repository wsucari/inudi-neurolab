# INUDI NeuroLab

Aplicación Laravel 13 para laboratorios educativos de neurociencias, prácticas, evaluaciones, seguimiento académico e investigación.

## Requisitos

PHP 8.3 o superior compatible con `composer.lock`, Composer, Node.js 22.12 o superior y extensiones PHP `pdo_sqlite`, `mbstring`, `zip`, `dom`, `xmlreader`, `fileinfo`, `gd` y `openssl`. El catálogo utiliza modelos e imágenes incluidos en `public/neurolab`; no deben omitirse al desplegar.

## Instalación local

1. Ejecute `composer install` y copie `.env.example` a `.env` si todavía no existe.
2. Configure la base de datos y el correo de desarrollo. `composer run setup` instala dependencias, conserva una clave de aplicación existente, crea SQLite solo si falta, aplica migraciones y compila los recursos.
3. Cree la cuenta inicial con `php artisan neurolab:create-admin`.
4. Inicie `composer run dev`, o ejecute `php artisan serve` después de `npm run build`.

La compilación es obligatoria para los visores 3D: `public/build/manifest.json` debe existir. El CSS y la paginación comunes funcionan sin depender de las utilidades Tailwind.

No regenere `APP_KEY` en una instalación con datos: protege sesiones y firmas de evidencias. Respalde la base de datos antes de aplicar migraciones a una instalación existente.

## Comprobaciones

- `npm run build`: compilación de recursos.
- `composer test`: scripts independientes de los módulos y pruebas PHPUnit.
- `php tools/neurolab/diagnostico.php local`: recursos, rutas e integridad de la instalación.
- `composer validate --no-check-publish`: consistencia de Composer.
- `composer audit --locked` y `npm run audit:security`: avisos conocidos en todas las dependencias, incluidas las de desarrollo. CI falla si hay avisos o paquetes PHP abandonados.
- `composer check-platform-reqs`: requisitos reales de PHP y extensiones.

PHPUnit fuerza SQLite en memoria y rechaza una base distinta antes de ejecutar pruebas de base de datos. Las pruebas de seguridad cubren importaciones XLSX manipuladas, límites de solicitudes, CSRF y entradas malformadas. El flujo de CI compila, audita dependencias y ejecuta las pruebas.

## Operación

- Las nuevas evidencias formativas se calculan en el servidor a partir de respuestas versionadas. Los registros históricos autodeclarados se identifican expresamente.
- Los exámenes guardan avances en el servidor y permiten reanudar. Configure `php artisan schedule:run` cada minuto para entregar automáticamente el último avance guardado de los intentos vencidos, incluso si se cerró el navegador.
- El administrador vincula a los docentes con instituciones del catálogo. Los estudiantes pueden consultar sus aulas y actividades matriculadas.
- Los atlas avanzado, de precisión y de estructuras profundas están disponibles para asignaciones académicas.
- La verificación de correo es obligatoria antes de acceder a los módulos. El registro docente envía el enlace y `/verificar-correo` permite reenviarlo. Confirmar el correo no sustituye la aprobación administrativa ni la activación estudiantil.
- Verificación, recuperación de contraseña y activación estudiantil requieren un transporte de correo funcional y comparten plantillas tipo tarjeta adaptadas a móvil. El transporte `log` no entrega correos y es exclusivo de desarrollo.
- Los enlaces de correo usan siempre `APP_URL`, incluido su puerto o subdirectorio, sin un dominio fijo en el código. Configure el valor correspondiente en `.env`; en producción utilice la URL pública HTTPS y `APP_ENV=production`.
- En producción se acepta únicamente el dominio de `APP_URL`; las cookies de sesión son seguras por defecto y las respuestas HTTPS incluyen HSTS. Si existe un proxy inverso, configure sus direcciones de confianza explícitamente en el despliegue.
- Las sesiones usan JSON y la caché impide deserializar objetos PHP. Las sesiones anteriores a esta actualización requieren volver a iniciar sesión.
- Deshabilitar una cuenta revoca sus sesiones, su token de recordar acceso y sus enlaces de recuperación pendientes. El disco privado no publica rutas de carga o descarga automáticas.
- `php artisan neurolab:mail-check --connect` comprueba TLS y autenticación SMTP sin enviar mensajes ni mostrar credenciales.
- Administración → Revisión científica registra responsable, fuentes, alcance y versión del contenido. Los materiales siguen pendientes hasta que se documente una revisión real por especialistas; no son herramientas diagnósticas.

## Despliegue y validación

Consulte [validación y producción](docs/neurolab/VALIDACION_Y_PRODUCCION.md) y la [matriz de aceptación](docs/neurolab/MATRIZ_ACEPTACION.md). Configure HTTPS, raíz web `public/`, `APP_DEBUG=false`, cookies seguras y correo real en producción. Conserve los archivos compilados del build y los modelos anatómicos. La documentación describe las comprobaciones; no constituye una aprobación de despliegue ni validación científica automática.
