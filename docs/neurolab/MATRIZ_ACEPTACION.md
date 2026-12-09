# Matriz de aceptacion - INUDI NeuroLab

Registrar fecha, entorno, responsable y evidencia. Las comprobaciones automatizadas indicadas se ejecutaron localmente el 9 de diciembre de 2026 con datos ficticios y SQLite en memoria. Los controles de producción y de validación especializada conservan su estado pendiente.

| ID | Area | Comprobacion | Prioridad | Estado | Evidencia / responsable |
|---|---|---|---|---|---|
| 01 | Autenticacion | Inicio, cierre, cuenta suspendida y pendiente | Critico | Automatizado localmente | EmailVerificationTest, PersistentSessionTest y ModuleWorkflowTest; sesiones cifradas JSON y revocación comprobadas con base de datos de pruebas |
| 02 | Autorizacion | Tres roles; acceso directo a rutas y objetos ajenos denegado | Critico | Automatizado | RouteAccessTest: 84 rutas con invitados y roles ajenos; ModuleWorkflowTest y AssignmentTest: aislamiento de recursos |
| 03 | Matriculas | Importar y aprobar lote ficticio; sin duplicados | Critico | Automatizado | ExcelSecurityTest: XLSX, envío, aprobación y repetición sin duplicar cuenta o matrícula; rechazo de campos ajenos |
| 04 | Activacion | Token expirado, usado y correcto; no exponer token | Critico | Automatizado | AccountMailDeliveryTest: envío simulado, activación única, vencimiento, permisos y fallo SMTP |
| 05 | Biblioteca | Abrir todos los laboratorios publicados del catálogo; comprobar atlas y simulaciones | Alto | Automatizado y comprobado en navegador | 44 laboratorios publicados; pruebas de módulos, RenderTest y revisión de JavaScript; atlas 10/10, 148/148 y 32/32 |
| 06 | Practicas | Asignar, entregar, comprobar intentos y fechas | Alto | Automatizado | AssignmentTest, IntegrityTest y ModuleWorkflowTest |
| 07 | Evaluaciones | Ocho tipos, tiempo servidor, intentos, concurrencia, claves no expuestas | Critico | Automatizado; carga concurrente pendiente | Scripts de preguntas y evaluación, ExamDraftTest y ModuleWorkflowTest; conflictos de versión y comando de vencimiento comprobados |
| 08 | Notas | Puntaje automatico/manual, publicacion unica, consulta propia | Critico | Automatizado | ModuleWorkflowTest y scripts de notas; publicación repetida rechazada y acceso de otro docente denegado |
| 09 | Seguimiento | Casos vacios, intentos repetidos, tasas y notas | Alto | Pendiente | |
| 10 | Investigacion | Consentimiento, retiro, cierre, aislamiento de protocolos | Critico | Automatizado para el flujo | ModuleWorkflowTest: registro, mediciones, exclusión de retirados, cierre y acceso ajeno denegado; aprobación ética real externa |
| 11 | Estadistica | Contrastar calculos, casos completos, empates y casos degenerados | Critico | Pendiente | |
| 12 | Reportes | CSV seguro, impresion, aislamiento por rol | Critico | Automatizado; impresión pendiente | ModuleWorkflowTest, IntegrityTest y scripts CSV: exportación, PDF válido y permisos; revisión visual de impresión pendiente |
| 13 | Auditoria | Registro, filtros, ausencia de secretos, fallo de escritura | Alto | Pendiente | |
| 14 | Interfaz | Movil, teclado, foco, contraste, impresion | Alto | Verificado localmente para pantallas; impresión pendiente | 96 vistas en 320, 768, 1024 y 1440 px, en claro, oscuro y azul: 1.152 combinaciones sin desbordamiento horizontal ni fallos detectados en la medición de contraste; menú por teclado y formularios desplegables comprobados |
| 15 | Respaldo | Restauracion aislada y cotejo de datos | Critico | Pendiente | |
| 16 | Despliegue | TLS, public/, debug off, correo, permisos, secretos | Critico | Pendiente | |
| 17 | Rendimiento | Carga concurrente representativa y errores SQLite | Alto | Pendiente | |
| 18 | Revision cientifica | Expertos, evidencia de validez y limites de simulaciones | Critico | Pendiente | |
| 19 | Evidencias | Rechazar puntajes del cliente, duplicados y asignaciones vencidas; calcular desde respuestas | Crítico | Automatizado | IntegrityTest |
| 20 | Recuperación | Guardar avances, reanudar y entregar borrador al vencimiento; rechazar acceso ajeno | Crítico | Automatizado | ExamDraftTest |
| 21 | Cuentas | Recuperación de contraseña de un solo uso e instituciones por ID | Alto | Automatizado | AccountFlowsTest |
| 22 | Contenidos | Responsable y fuentes por versión; impedir aprobación sin declaración | Alto | Automatizado para el flujo | ScientificReviewTest; revisión especializada real pendiente |
| 23 | Renderizado | Recursos compilados y renderizado de todos los laboratorios publicados | Alto | Automatizado | RenderTest |
| 24 | Correo | Verificar correo sin aprobar cuentas, reenvíos limitados, recuperación y plantillas | Crítico | Automatizado; SMTP comprobado localmente | EmailVerificationTest; conexión TLS y autenticación confirmadas sin enviar mensajes; recepción real pendiente |
| 25 | Enlaces de cuenta | Usar APP_URL en todos los entornos, firma válida y rechazo de host manipulado | Crítico | Automatizado | AccountMailDeliveryTest; dominio administrado mediante .env |
| 26 | Dependencias | Auditar instalación y archivos lock, incluidas dependencias de desarrollo | Crítico | Comprobado localmente y configurado en CI | Composer: cero avisos y cero abandonados; npm: cero vulnerabilidades conocidas |
| 27 | Excel | Rechazar fórmulas, macros, entidades, referencias externas y archivos manipulados | Crítico | Automatizado | ExcelSecurityTest y SafeXlsx; límites de ZIP/XML, filas, columnas y tamaño |
| 28 | Solicitudes | CSRF, cuotas independientes, persistencia, host y cabeceras | Crítico | Automatizado | HttpSecurityTest y PersistentSessionTest; respuestas 429 con Retry-After y CSP específica conservada |
| 29 | Revocación | Invalidar sesiones, recordar acceso y recuperación al deshabilitar cuentas | Crítico | Automatizado | ModuleWorkflowTest: cuatro estados no activos de docente y suspensión estudiantil |
| 30 | Laravel 13 | Regresión funcional, compilación y caché de rutas | Alto | Comprobado localmente | 104 pruebas / 1.148 aserciones, 65 scripts, 99 renders / 96 vistas en navegador, 102 rutas cacheadas y diagnóstico 348/348 |
