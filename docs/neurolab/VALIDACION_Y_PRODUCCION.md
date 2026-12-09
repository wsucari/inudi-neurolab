# INUDI NeuroLab | Modulo 32

## Alcance
Paquete de verificacion para Laravel 13 y SQLite. No instala rutas, no modifica la base de datos ni .env. El diagnostico arranca Laravel y limita su propia conexion SQLite a consultas. No es una auditoria de seguridad ni una certificacion cientifica. Ejecutar con datos ficticios antes de cualquier piloto.

## Secuencia local
Desde C:/proyectos/inudi-neurolab:

1. `php tools/neurolab/diagnostico.php local` (codigo 1 si falta un requisito).
2. `php artisan migrate:status` (comprobar migraciones pendientes; no usar migrate:fresh).
3. `php artisan view:cache` (compila vistas, no verifica su renderizado).
4. `php tools/neurolab/test.php` (scripts de módulos; PHPUnit se ejecuta con `composer test`).
5. `composer audit` y `npm audit` (requieren red; revisar hallazgos antes de actualizar dependencias; no ejecutar audit fix --force sin evaluar cambios).
6. `npm run build` si hace falta regenerar recursos; revisar advertencias y probar atlas.
7. Realizar pruebas funcionales con cuentas ficticias y registrar resultados en la matriz incluida.

Para ejecutar PHPUnit use exclusivamente un entorno de pruebas aislado con base SQLite de memoria o un archivo de prueba independiente. Verifique phpunit.xml, .env.testing y la configuracion efectiva antes de ejecutar `php artisan test --filter=Neurolab`. RefreshDatabase puede borrar datos de una base mal configurada. No ejecutar estas pruebas contra la base de trabajo.

## Respaldo y restauracion
Detener servidor web, workers, IDE con conexiones abiertas y cualquier otro proceso SQLite. Confirmar la ruta real del archivo (el script asume database/database.sqlite). Preparar una carpeta externa al proyecto con permisos restringidos y cifrado de disco. Ejecutar `powershell -NoProfile -File tools/neurolab/respaldo.ps1 -Destino C:/RespaldoPrivado/NeuroLab -ProcesosDetenidos`. El script copia SQLite y archivos auxiliares existentes y compara SHA-256. No cifra ni garantiza consistencia si hay escritores activos. No incluye .env, codigo ni otros archivos; conservar por separado codigo versionado, archivos necesarios y secretos bajo custodia segura.

Para probar restauracion, copiar los archivos del respaldo a una carpeta de prueba vacia (mantener nombres y archivos auxiliares juntos), configurar una instalacion aislada apuntando a esa copia, limpiar cache de configuracion solo en esa instalacion, y ejecutar diagnostico local. Comparar conteos de tablas y probar inicio de sesion y lecturas. No sustituir la base original hasta aprobar la recuperacion y contar con otro respaldo. Conservar APP_KEY de manera segura para datos cifrados; no publicar ni regenerar indiscriminadamente.

## Preparacion de produccion (no aplicar al entorno HTTP local)
- Servidor mantenido, PHP compatible con composer.lock, TLS valido, raiz web exclusivamente public/, permisos minimos y escritura solo donde Laravel lo requiera (storage, bootstrap/cache, base SQLite y su directorio). SQLite fuera del directorio publico; evaluar concurrencia y copias coherentes.
- Configurar APP_ENV=production, APP_DEBUG=false, APP_URL=https://dominio-real, SESSION_SECURE_COOKIE=true, SESSION_HTTP_ONLY=true, SESSION_ENCRYPT=true, SESSION_SAME_SITE=lax. No almacenar secretos en Git. Revisar proxies confiables y configuracion de servidor.
- Correo real y pruebas de activacion; no usar MAIL_MAILER=log con estudiantes reales. Revisar y proteger logs antiguos. Rotar secretos expuestos mediante procedimiento controlado.
- Desplegar dependencias desde lockfiles (composer install --no-dev --optimize-autoloader, npm ci y npm run build), primero en staging. Respaldar, revisar migraciones y aplicar migraciones pendientes de forma controlada. Ejecutar caches de Laravel y comprobar rutas. No usar artisan serve como servidor de produccion.
- `php tools/neurolab/diagnostico.php produccion` en staging/produccion. Los controles de configuracion no verifican TLS real ni el servicio de correo.
- Revisar permisos por objeto, CSRF, sesiones, rate limits, concurrencia, bitacora, retencion y eliminacion, restauracion, pruebas de carga y seguridad independiente. Separar datos de investigacion de calificaciones. Documentar autorizacion institucional y consentimiento.
- Validacion por especialistas de modelos neurocientificos, instrumentos y estadistica frente a software de referencia. Las simulaciones no son herramientas clinicas. Sin validacion no atribuir eficacia educativa ni validez diagnostica.

## Criterio de liberacion
Todos los controles criticos de la matriz deben aprobarse con evidencia y responsable. Los resultados de pruebas unitarias no equivalen a validacion de integracion. Si hay fallos de autorizacion, integridad, privacidad, calculo o recuperacion, no habilitar datos reales. Este paquete no aprueba ni ejecuta un despliegue.

## Integridad y recuperación

Las evidencias nuevas reciben respuestas y una versión de cuestionario; el servidor calcula la puntuación y firma el registro. Las evidencias anteriores se identifican como autodeclaradas y no adquieren retroactivamente validación del puntaje. El PDF y la consulta de integridad no son certificados de identidad o participación supervisada.

Los exámenes guardan avances en el servidor con control de versión. Al vencer el plazo se entrega únicamente el último avance recibido a tiempo. Ejecute el planificador de Laravel (`php artisan schedule:run` cada minuto) para finalizar intentos aunque el navegador se cierre. También se finalizan al volver a consultarlos. `php artisan neurolab:finalize-exams` permite ejecutar ese proceso manualmente. Si falla la conexión, la interfaz conserva las respuestas en la página e indica los cambios pendientes.

La recuperación de contraseña usa enlaces temporales de un solo uso. En producción configure el transporte de correo y compruebe la recepción con una cuenta controlada. `MAIL_MAILER=log` es solo para desarrollo: no entrega mensajes al destinatario y sus logs deben protegerse.

La verificación se envía al registrar un docente y puede reenviarse desde `/verificar-correo`. Las cuentas activas sin correo confirmado deben completar este paso antes de acceder a los módulos, incluidos administradores y docentes históricos. El enlace está firmado, vence a los 60 minutos (`EMAIL_VERIFICATION_EXPIRE`) y deja de ser válido si cambia el correo. Confirmar el correo no aprueba docentes ni activa estudiantes pendientes: estos conservan su activación institucional de 48 horas. La recuperación de contraseña tampoco confirma el correo. Los reenvíos están limitados por cuenta y por solicitante, y los formularios públicos no revelan si existe una cuenta.

Las plantillas de verificación, recuperación y activación comparten una tarjeta adaptable a móvil, con botón principal, vigencia y enlace alternativo. Se generan en español, sin recursos externos. La recuperación invalida las sesiones y el token de recordar acceso; el token de recuperación se consume una sola vez.

En todos los entornos, los tres tipos de enlace se generan con el origen configurado en `APP_URL`, con su esquema, puerto y subdirectorio si corresponde; no toman el dominio del encabezado Host de una solicitud. No hay un dominio fijo en el código. El generador de enlaces de cuenta no modifica las URL del resto de la aplicación. En desarrollo incluya también el puerto en `APP_URL` si el servidor lo requiere. Si falla SMTP al enviar una activación desde Administración, se informa el fallo y la cuenta permanece pendiente; se puede volver a enviar. Cada reenvío de activación sustituye el enlace anterior.

Después de actualizar `.env`, ejecute `php artisan config:clear` en desarrollo o regenere `php artisan config:cache` en producción. `php artisan neurolab:mail-check --connect` verifica conexión TLS y autenticación SMTP sin enviar mensajes ni mostrar credenciales. Una conexión correcta no acredita la recepción en bandeja: compruébela con una cuenta controlada durante la puesta en producción. Configure `APP_URL` con la URL pública HTTPS para que los enlaces funcionen desde el correo. SMTP exige TLS por defecto (`MAIL_REQUIRE_TLS=true`) y limita la espera a 15 segundos (`MAIL_TIMEOUT`).

Las instituciones de los docentes se vinculan por ID. Revise en Administración los docentes históricos cuya institución no coincidía con el catálogo; el administrador puede asignar la institución correcta.

## Revisión científica

Administración → Revisión científica conserva responsable, formación pertinente, fuentes y alcance por versión de contenido. Un cambio de versión vuelve a mostrar el estado pendiente. Registrar una declaración no sustituye una revisión real por especialistas; el sistema no marca automáticamente contenidos como validados.

## Seguridad y actualización a Laravel 13

La actualización usa PHP 8.3 o superior, Laravel 13, Tinker 3, PHPUnit 12, Vite 8 y Laravel Vite Plugin 3. Node requiere 22.12 o superior. Instale desde ambos archivos lock; no copie un `vendor` o `node_modules` de la versión anterior. Referencias: [migración de Laravel 13](https://laravel.com/docs/13.x/upgrade) y [migración de Vite 8](https://vite.dev/guide/migration).

Las sesiones se serializan como JSON y la caché deshabilita la deserialización de objetos PHP. Al actualizar, los usuarios con sesiones anteriores deben iniciar sesión nuevamente. No se regenera `APP_KEY`. En producción, el dominio permitido se obtiene de `APP_URL`, sin incluir subdominios automáticamente. Las cookies usan HTTPS por defecto, salvo una configuración explícita en `.env`. Las respuestas HTTPS de producción incluyen HSTS. Se mantienen las comprobaciones CSRF de Laravel 13 y se agregan cabeceras contra interpretación incorrecta de contenido, marcos y objetos incrustados; las páginas privadas y de cuenta no deben almacenarse en caché. La política CSP actual restringe objetos, marcos, URL base y destino de formularios; no impone una lista de scripts.

Los límites se registran en `app/Services/Security/RequestLimits.php` y usan la caché del servidor. En producción use `database` o Redis compartido entre instancias, nunca `array`. Configure solo los proxies de confianza reales si la aplicación está detrás de un balanceador; no confíe indiscriminadamente en `X-Forwarded-For`.

| Operación | Límite por minuto |
| --- | --- |
| Navegación general | 120 por IP anónima; 360 por usuario |
| Escrituras generales | 30 por IP anónima; 240 por usuario |
| Inicio de sesión | 5 por identificador e IP; 30 por identificador entre IP; 60 por IP, sujeto al límite general |
| Registro, recuperación y reenvío de verificación | 5 por IP por operación; los correos también tienen límite por destinatario |
| Reenvío administrativo de activación | 10 por administrador; 1 por destinatario |
| Importación de estudiantes, vista previa y confirmación de preguntas | 6 por usuario, con cupos separados |
| Guardado de examen | 120 por usuario, separado de iniciar o entregar examen (10) |
| Evidencias formativas | 30 por usuario |
| PDF, CSV y plantillas XLSX | 10 por usuario, compartido entre descargas |

Al exceder un límite se devuelve `429` con `Retry-After`. Las claves almacenan un hash del identificador y distinguen cada operación; recuperar una contraseña no agota el cupo de verificación de correo. Las reglas de autorización por rol, propietario y estado siguen aplicándose.

Las importaciones solo aceptan XLSX de hasta 2 MB. `SafeXlsx` comprueba el ZIP y el XML antes de usar PhpSpreadsheet: máximo 500 partes, 20 MB descomprimidos en total, 10 MB por parte y límites de profundidad, nodos, hojas y celdas. Se rechazan fórmulas en cualquier hoja, macros, objetos, entidades XML/DTD, referencias externas a datos, rutas anómalas y archivos cifrados. Los hipervínculos habituales HTTP/HTTPS/mailto no se consultan y se eliminan de las celdas cargadas. Se conservan como texto los documentos con ceros iniciales. Estudiantes admite 500 registros y cuatro columnas; preguntas, 200 y siete columnas, con una segunda hoja de guía. La aprobación de estudiantes vuelve a validar los datos y asigna únicamente campos de identidad, sin aceptar roles desde el libro o el lote almacenado. Las preguntas se validan de nuevo al confirmar; la vista previa vence a los 15 minutos y limita el tamaño de los datos de sesión.

Ejecute `composer audit --locked`, `composer audit` y `npm run audit:security` después de instalar. Estas auditorías consultan avisos conocidos, incluidas las dependencias de desarrollo; deben repetirse porque pueden publicarse avisos nuevos. El flujo de CI bloquea los avisos conocidos y los paquetes PHP abandonados, además de compilar y ejecutar las pruebas aisladas. No se añaden exclusiones de avisos para obtener un resultado limpio.

Verificación local del 9 de diciembre de 2026: Laravel 13.46.0, Tinker 3.2.0, PHPUnit 12.5.48, Vite 8.4.2 y Laravel Vite Plugin 3.2.1. Composer auditó tanto los paquetes instalados como el archivo lock: cero avisos y cero paquetes abandonados. npm audit informó cero vulnerabilidades en todas las dependencias. Pasaron 65 scripts de módulos y 87 pruebas PHPUnit con 730 aserciones, incluidas 32 pruebas nuevas de seguridad HTTP y Excel. El diagnóstico local superó 348 controles sin fallos ni avisos. Se renderizaron 99 páginas con datos ficticios sin errores; los tres atlas se comprobaron en navegador con los recursos compilados: 10/10 grupos, 148/148 parcelas y 32/32 etiquetas profundas, sin errores JavaScript registrados. Las pruebas utilizaron SQLite en memoria y transporte de correo simulado.

## Segunda revisión de seguridad y módulos

La segunda revisión local del 9 de diciembre de 2026 corrigió la revocación de acceso al deshabilitar docentes: ahora elimina sus sesiones y el token de recordar acceso en la misma transacción que cambia el estado. Tanto docentes como estudiantes pierden también los enlaces de recuperación pendientes. Las pruebas cubren las cuatro transiciones de docente a un estado no activo y la suspensión estudiantil. La revisión no modifica el proceso de matrícula o activación de estudiantes.

Se deshabilitó `serve` en el disco privado: ningún módulo utiliza sus URL temporales y ya no se registran sus rutas automáticas GET/PUT. Las cabeceras generales conservan cualquier CSP específica que una respuesta haya definido; las respuestas de validación de registro e inicio de sesión también reciben `no-store`.

La regresión final pasó 65 scripts independientes y 104 pruebas PHPUnit con 1.148 aserciones. `PersistentSessionTest` comprueba acceso entre solicitudes con sesiones reales en la tabla de pruebas, cifrado y JSON, conservación de errores y texto escapado, cierre de sesión, rechazo de sesiones PHP antiguas y límites persistidos en caché de base de datos. `RouteAccessTest` comprueba las 84 rutas restringidas por rol con invitados y roles ajenos. `ModuleWorkflowTest` recorre catálogo, aula, práctica, preguntas, evaluación, guardado, entrega, revisión manual, publicación única y reportes; también protocolo de investigación, mediciones, estadísticas, exportación, retiro, cierre y aislamiento entre docentes. La importación Excel se comprueba desde el archivo hasta la aprobación y matrícula, incluida una segunda importación sin duplicados. Se validó además la descarga de PDF por su propietario y el comando de finalización automática, que no vuelve a procesar intentos cerrados.

Se renderizaron 99 casos HTML y se abrieron sus 96 vistas distintas en navegador con las cabeceras reales de la aplicación y recursos compilados. Incluyen los 44 laboratorios publicados. No se observaron errores JavaScript, imágenes fallidas ni mensajes de error de carga; los atlas completaron 10/10 grupos, 148/148 parcelas y 32/32 etiquetas profundas. `route:cache` y la lectura de sus 102 rutas pasaron usando un archivo de caché aislado, eliminado al terminar. El diagnóstico local mantuvo 348 controles correctos. Composer volvió a informar cero avisos y cero paquetes abandonados en instalación y lock; npm informó cero vulnerabilidades conocidas, incluidas las dependencias de desarrollo. SMTP confirmó TLS y autenticación sin enviar mensajes.

Estos resultados corresponden al código y al entorno local. La matriz conserva pendientes las comprobaciones del servidor de producción, restauración, carga concurrente representativa y validación especializada. Al desplegar, excluya `public/hot` para utilizar exclusivamente el build de producción; conserve la clave existente y configure `APP_URL`, HTTPS, cookies, caché persistente y proxies según el servidor real.

## Comprobación de interfaz

Verifique 320, 390, 768 y 1024 px en los tres temas. Confirme que no hay desplazamiento horizontal de página, que los encabezados y formularios mantienen márgenes laterales, que las tablas se desplazan dentro de su contenedor y que la paginación es legible. Pruebe el atlas avanzado (10 grupos), precisión (148 parcelas) y estructuras profundas (32 etiquetas). Complete una autoevaluación, compruebe el PDF y recargue un examen después del aviso de avance guardado para comprobar su recuperación.

Revisión visual local del 9 de diciembre de 2026: se renderizaron las rutas con sus controladores reales, datos ficticios y SQLite en memoria. Se comprobaron 96 vistas distintas en navegador a 320, 768, 1024 y 1440 px, en los tres temas (1.152 combinaciones). La medición de texto y controles visibles no detectó desbordamientos horizontales ni contrastes inferiores a los umbrales usados (4,5:1 para texto normal; 3:1 para texto grande). Se revisaron además capturas de portada, registro, aulas y revisión científica, la selección de respuestas, el menú desplegable y su cierre con Escape. La prueba recorre los estados principales preparados; no sustituye la revisión de cada estado dinámico ni las pruebas de impresión.

Se unificaron los márgenes exteriores también para visitantes, el espacio interior de tarjetas y la separación entre secciones. El registro y los formularios largos de gestión usan dos columnas a partir de 680 px y una en móvil; los textos extensos y las acciones conservan ancho completo. Se corrigieron colores fijos en botones de cabecera, estados de estudiantes, métricas del catálogo, indicadores de Sinapsis y Visión, distintivos 3D y leyendas de sueño. Los recursos modificados incluyen versión en su URL para renovar la caché del navegador. Los temas cambian texto y superficies conjuntamente, sin una transición que mezcle temporalmente sus paletas.
