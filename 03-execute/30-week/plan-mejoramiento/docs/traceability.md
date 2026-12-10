# Matriz de trazabilidad — Costumes

## 1. Propósito

Relacionar la [especificación](spec.md) con el [contrato HTTP](api-contract.md), las [23 tareas](tasks.md), el código y las [evidencias](testing/README.md). Las referencias CP corresponden a comprobaciones previamente registradas; los nombres de pruebas corresponden a archivos de `api/tests/Feature/` o `api/tests/Unit/`. Una referencia parcial no equivale a cobertura completa del requisito.

Todos los endpoints se expresan respecto de `/api/v1`. Las clases de implementación se encuentran en `api/app/`.

## 2. Historias de usuario

| Historia | Tareas | Endpoint(s) | Implementación | Verificación disponible |
|---|---|---|---|---|
| HU-01 Autenticarse | T03 | `POST /auth/login` | `AuthController`, `AuthUseCase`, `OperatorPort`, `DatabaseOperatorAdapter`, `JwtToken`, `AuthenticateOperator` | CP-05, CP-14; `AuthInvalidTest`, `AuthRequiredTest` |
| HU-02 Registrar asesores | T04 | `POST /users` | `OperatorController`, `OperatorUseCase`, `OperatorPort`, `DatabaseOperatorAdapter`, `OperatorRules` | CP-14 (creación y acceso de asesor); `OperatorRulesTest` (reglas de dominio) |
| HU-03 Gestionar trajes | T05, T06, T13 | `GET /categories`, `GET/POST /costumes`, `GET/PUT/DELETE /costumes/{id}`; `GET/PUT/DELETE /costumes/{id}/cover` | `CostumeController`, `CostumeUseCase`, `CostumePort`, `DatabaseCostumeAdapter`, `CostumeRules`, `Reference` | CP-06, CP-14; `CategoryTest`, `CostumeCreateTest`, `CostumeDuplicateTest`, `CostumeUpdateTest`, `CostumeDeleteTest`, `RoleForbiddenTest` (portadas sin prueba específica registrada) |
| HU-04 Buscar trajes | T07 | `GET /costumes` | `CostumeController::index`, `CostumeUseCase`, `DatabaseCostumeAdapter`, `JsonData` | CP-06, CP-15; `CostumeSearchTest`, `PaginateLimitTest` |
| HU-05 Gestionar clientes | T08 | `GET/POST /customers`, `GET /customers/{id}` | `CustomerController`, `CustomerUseCase`, `CustomerPort`, `DatabaseCustomerAdapter` | CP-07; `CustomerCreateTest`, `CustomerDuplicateTest` (registro/duplicados) |
| HU-06 Registrar alquiler | T09–T15 | `POST /rentals` | `RentalController`, `RentalUseCase`, `DatabaseRentalAdapter` | CP-08, CP-10, CP-11; `RentalCreateTest`, `RentalDuplicateLineTest`, `RentalLimitTest`, `RentalDeadlineTest`, `RentalNotAvailableTest`, `RentalOverdueTest` |
| HU-07 Registrar devolución | T16 | `POST /rentals/{rental_id}/items/{item_id}/return` | `ReturnUseCase`, `DatabaseRentalAdapter::returnItem` | CP-09; `RentalReturnTest` |
| HU-08 Consultar y listar alquileres | T15, T17 | `GET /rentals`, `GET /rentals/{id}` | `RentalController`, `Presenters`, `RentalRules::status` | CP-09 (detalle tras devolución); `RentalStatusTest`; `ReportSnapshotTest` (historial en reporte) |
| HU-09 Ver vencidos | T11, T12, T18 | `GET /rentals/overdue` | `RentalController::overdue`, `DatabaseRentalAdapter::create` | CP-10; `RentalOverdueTest` |
| HU-10 Reporte de trajes más solicitados | T15, T19 | `GET /reports/most-rented` | `ReportController`, `ReportUseCase`, `ReportPort`, `DatabaseReportAdapter`, `DateRange` | CP-12; `ReportRangeTest`, `ReportSnapshotTest`, `DateRangeTest` |

## 3. Reglas de negocio

| Regla | Tarea(s) | Control implementado | Verificación |
|---|---|---|---|
| RN-01 Máximo cinco trajes pendientes | T10 | Conteo por cliente dentro de la transacción; `CUSTOMER_LIMIT_EXCEEDED` (422) | `RentalLimitTest`, `RentalSelectionTest` |
| RN-02 Plazo de cuatro días | T11 | `due_at = rented_at + 4 días` en cada línea | CP-08; `RentalDeadlineTest` |
| RN-03 Bloqueo por vencimientos | T12, T18 | Consulta de pendientes vencidos; `CUSTOMER_HAS_OVERDUE` (409) | CP-10; `RentalOverdueTest` |
| RN-04 Disponibilidad entre cero y el total | T06, T13, T14, T16 | Validaciones, transacciones y restricciones CHECK | CP-08, CP-09, CP-11; `CostumeRulesTest`, `CostumeNoNegativeTest`, `RentalNotAvailableTest`, `RentalReturnTest` |
| RN-05 Información congelada | T15 | Copia de nombre, referencia y categoría en `rental_items` | CP-08; `ReportSnapshotTest` (nombre congelado en reporte) |
| RN-06 Historial y baja lógica | T06, T16, T17 | `deleted_at`, claves foráneas restrictivas, `returned_at`, sin rutas de borrado de alquileres | CP-09; `CostumeDeleteTest`, `RentalReturnTest`; revisión de rutas y esquema |
| Convenciones UTC e idioma | T11, T20, T23 | `JsonData::utc`, zona UTC, mensajes de aplicación en español | CP-08, CP-09, CP-14; revisión del manejo de errores |

## 4. Requisitos no funcionales

| RNF | Tarea(s) | Implementación | Evidencia registrada |
|---|---|---|---|
| RNF-01 Rendimiento inferior a 300 ms con 5.000 trajes | T07, T23 | Búsqueda paginada; `tool/benchmark.py` | CP-15: 30 búsquedas, mediana 42,5 ms y máximo 79,9 ms |
| RNF-02 Concurrencia de última unidad | T14, T23 | `DB::transaction`, `lockForUpdate`, CHECK de disponibilidad; `tool/check_concurrency.py` | CP-11: HTTP 201 y 409, disponibilidad final 0 |
| RNF-03 Contraseñas con hash | T03, T04 | `PASSWORD_ARGON2ID` en registro/provisión y `password_verify` en login | Revisión del código; CP-05 y CP-14 comprueban acceso; `AuthInvalidTest` verifica rechazo y no exposición de `password_hash` |
| RNF-04 Errores uniformes y mensajes en español | T03, T20, T23 | `ApiException`, manejador de excepciones y mensajes de negocio | CP-10 y CP-14; `AuthInvalidTest` verifica `code`, `message` y `details`. La traducción integral de todos los detalles de validación no está demostrada por estas pruebas |
| RNF-05 Inicio mediante contenedores | T01, T22 | Compose, PostgreSQL, Dockerfile API y migración | CP-01 y CP-02; los cuatro servicios iniciaron y la BD alcanzó `healthy` |

## 5. Entregables transversales

| Entregable | Tarea | Referencia |
|---|---|---|
| Esquema y cinco categorías | T02, T05 | [Migración](../api/database/migrations/2026_11_10_000001_create_costumes_schema.php), [modelo](data-model.md) |
| Frontend operativo | T20 | [main.jsx](../app/src/main.jsx); CP-01 verifica el servicio, no sustituye una prueba integral de interfaz |
| Página pública | T21 | [index.html](../page/index.html); CP-13 |
| Infraestructura | T22 | [docker-compose.yml](../infra/docker-compose.yml); CP-01, CP-02 |
| Sembrado por API | T22 | [seed.py](../tool/seed.py); CP-04 |
| Pruebas automatizadas | T23 | [Feature](../api/tests/Feature/), [Unit](../api/tests/Unit/); CP-03 registra 30 pruebas y 77 aserciones |
| Pruebas HTTP externas | T14, T23 | [check_concurrency.py](../tool/check_concurrency.py), [benchmark.py](../tool/benchmark.py); CP-11 y CP-15 |

## 6. Congruencia y aspectos por verificar

- HU-03 y HU-10 emplean el actor «asesor» en su redacción original. El contrato HTTP, el ADR-004 y el backend asignan la creación, modificación, baja de trajes y el reporte exclusivamente a `admin`. El rol `advisor` puede consultar el catálogo. Esta diferencia requiere contrastarse con la especificación de referencia antes de declarar que ambos criterios de rol se cumplen. No se alteran las historias originales ni los permisos por medio de esta matriz.
- HU-05 exige registrar y consultar clientes. Las rutas actuales no ofrecen actualización ni eliminación; no se incorpora una operación nueva para resolver una imprecisión documental de T08.
- La suite automatizada original tenía 30 archivos de pruebas (22 Feature y 8 Unit), sin contar la clase base `TestCase.php`. La prueba HTTP de concurrencia y el benchmark se ejecutan por separado. No hay una prueba específica de cada endpoint o de toda la interfaz en las evidencias disponibles; no se atribuyen comprobaciones no realizadas.
- Las devoluciones se conservan en las líneas mediante `returned_at` y el estado del alquiler se calcula. No se declara una tabla independiente de devoluciones.
- Las evidencias históricas respaldan los resultados indicados; no representan una nueva ejecución posterior a la actualización documental.

## 7. Navegación

[Inicio de documentación](README.md) · [Tareas](tasks.md) · [Pruebas y evidencias](testing/README.md) · [Contrato HTTP](api-contract.md).

## Actualización del plan de mejoramiento

La siguiente matriz complementa las referencias originales y relaciona las modificaciones incorporadas con los requisitos existentes.

| Requisito o principio | Tareas relacionadas | Implementación actualizada | Verificación posterior |
|---|---|---|---|
| Convenciones de idioma | T20, T23 | `constitution.md`, `JwtToken.php`, herramientas Python | Revisión de código; ejecución funcional pendiente |
| RNF-04: errores y mensajes en español | T03, T20, T23 | `api/lang/es/validation.php`, `SpanishValidationTest.php` | Cinco métodos de prueba incorporados; ejecución pendiente |
| HU-01: autenticación | T03 | `AuthUseCase`, `OperatorPort`, `DatabaseOperatorAdapter`, `useAuth.js` | Nueva ejecución de pruebas de autenticación pendiente |
| HU-02: registro de asesores | T04 | `OperatorUseCase`, `OperatorPort`, `DatabaseOperatorAdapter` | Nueva ejecución de pruebas de autorización pendiente |
| HU-03 y HU-04: catálogo y búsqueda | T05, T06, T07, T13 | `CostumeUseCase`, `CostumePort`, `DatabaseCostumeAdapter` | Pruebas funcionales pendientes de nueva ejecución |
| HU-05: clientes | T08 | `CustomerUseCase`, `CustomerPort`, `DatabaseCustomerAdapter` | Pruebas funcionales pendientes de nueva ejecución |
| HU-06 a HU-09: alquileres, devoluciones y vencimientos | T09 a T18 | `RentalUseCase`, `ReturnUseCase`, `RentalPort`, `DatabaseRentalAdapter`, `RentalClock` | `RentalClockTest.php` y pruebas existentes; ejecución pendiente |
| HU-10: reportes | T15, T19 | `ReportUseCase`, `ReportPort`, `DatabaseReportAdapter` | Nueva ejecución de pruebas de reportes pendiente |
| RN-02: plazo de cuatro días | T11 | `RentalClock`, `RentalRules`, `DatabaseRentalAdapter` | Verificación del reloj y plazo pendiente |
| RN-03: bloqueo por vencimientos | T12, T18 | `RentalClock`, `DatabaseRentalAdapter`, `RentalController` | Verificación funcional pendiente |
| Modularización del frontend | T20 | `app/src/pages/`, `api/client.js`, `auth/useAuth.js`, `main.jsx` | Compilación y verificación funcional pendientes |
| Sembrado mediante API | T22 | `tool/seed.py`, `RentalClock`, `config/rental.php`, Docker Compose | Verificar 40 trajes, 10 clientes y 15 alquileres, incluidos 3 vencidos |
| Pruebas automatizadas | T23 | Métodos descriptivos en inglés y nuevas pruebas de idioma y reloj | Nueva ejecución completa pendiente |
| RNF-01: rendimiento | T07, T23 | `tool/benchmark.py` | Repetir medición con 5.000 trajes |
| RNF-02: concurrencia | T14, T23 | `tool/check_concurrency.py`, transacciones y bloqueos | Repetir comprobación HTTP 201/409 |
| RNF-05: contenedores | T01, T22 | `infra/docker-compose.yml` | Verificar construcción e inicio de la versión actualizada |

### Alcance de las evidencias

Las evidencias CP-01 a CP-15 corresponden a la versión anterior del sistema.

La suite actualizada incorpora 30 métodos originales, cinco métodos de validación en español y dos métodos del reloj configurable: 37 métodos previstos en total.

Esta cantidad corresponde a la estructura del código, no a un resultado de ejecución.

La incorporación de pruebas automatizadas del frontend queda aplazada. La verificación integral posterior a las modificaciones también permanece pendiente por limitaciones del entorno local de ejecución.

Las discrepancias de roles identificadas en HU-03 y HU-10 deben contrastarse con la especificación de referencia antes de declarar conformidad completa.

No se atribuye aprobación a requisitos que carezcan de evidencia actualizada.
