# INUDI NeuroLab | Modulo 32

## Alcance
Paquete de verificacion para Laravel 12 y SQLite. No instala rutas, no modifica la base de datos ni .env. El diagnostico arranca Laravel y limita su propia conexion SQLite a consultas. No es una auditoria de seguridad ni una certificacion cientifica. Ejecutar con datos ficticios antes de cualquier piloto.

## Secuencia local
Desde C:/proyectos/inudi-neurolab:

1. `php tools/neurolab/diagnostico.php local` (codigo 1 si falta un requisito).
2. `php artisan migrate:status` (comprobar migraciones pendientes; no usar migrate:fresh).
3. `php artisan view:cache` (compila vistas, no verifica su renderizado).
4. `powershell -NoProfile -File tools/neurolab/pruebas.ps1` (21 scripts independientes, sin PHPUnit).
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
