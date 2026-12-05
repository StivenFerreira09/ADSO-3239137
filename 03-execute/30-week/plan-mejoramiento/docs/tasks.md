# Tareas de implementación — Costumes

## 1. Propósito

Las 23 tareas organizan la construcción de Costumes y mantienen su relación con la [especificación](spec.md), el [modelo de datos](data-model.md), el [contrato HTTP](api-contract.md) y la [arquitectura](architecture.md). La siguiente tabla conserva los identificadores originales y relaciona cada tarea con los archivos y comprobaciones disponibles.

## 2. Tareas y trazabilidad de implementación

| ID | Alcance | Implementación identificada | Verificación disponible |
|---|---|---|---|
| T01 | Configurar backend PHP/Laravel | `api/composer.json`, `bootstrap/app.php`, `routes/api.php` | CP-01, CP-02; `HealthTest` |
| T02 | Crear el esquema de categorías, operadores, clientes, trajes, alquileres y líneas; devolución por `returned_at` | `api/database/migrations/2026_11_10_000001_create_costumes_schema.php` | CP-01, CP-07 a CP-09; suite Feature |
| T03 | Implementar autenticación y proteger rutas | `AuthController`, `JwtToken`, `AuthenticateOperator` | CP-05, CP-14; `AuthInvalidTest`, `AuthRequiredTest` |
| T04 | Registrar asesores con hash y autorización administrativa | `OperatorController`, `OperatorRules`, `routes/console.php` | CP-14; `OperatorRulesTest` (reglas de nombre y rol), `RoleForbiddenTest` (restricción de catálogo) |
| T05 | Sembrar y consultar las cinco categorías | Migración, `CostumeController::categories` | CP-04; `CategoryTest` |
| T06 | Registrar, consultar, actualizar y dar de baja trajes | `CostumeController`, `Reference`, `CostumeRules` | CP-06; `CostumeCreateTest`, `CostumeUpdateTest`, `CostumeDeleteTest`, `CostumeDuplicateTest`, `ReferenceTest` |
| T07 | Buscar trajes activos y comprobar rendimiento | `CostumeController::index`, `JsonData`, `tool/benchmark.py` | CP-06, CP-15; `CostumeSearchTest`, `PaginateLimitTest` |
| T08 | Registrar y consultar clientes; validar documento único | `CustomerController` | CP-07; `CustomerCreateTest`, `CustomerDuplicateTest` |
| T09 | Registrar alquileres y líneas (1 a 3 trajes distintos por operación) | `RentalController`, `RentalUseCase`, `DatabaseRentalAdapter` | CP-08; `RentalCreateTest`, `RentalDuplicateLineTest` |
| T10 | Impedir superar cinco trajes sin devolver | `DatabaseRentalAdapter::create`, `RentalRules` | `RentalLimitTest`, `RentalSelectionTest`; CP-03 |
| T11 | Calcular vencimiento cuatro días después, en UTC | `DatabaseRentalAdapter::create`, `RentalRules::dueAt`, `JsonData::utc` | CP-08; `RentalDeadlineTest` |
| T12 | Bloquear nuevos alquileres por vencimientos pendientes | `DatabaseRentalAdapter::create` | CP-10; `RentalOverdueTest` |
| T13 | Mantener disponibilidad entre cero y el total | `CostumeRules`, `DatabaseRentalAdapter`, restricciones CHECK de la migración | CP-08, CP-09, CP-11; `CostumeNoNegativeTest`, `CostumeRulesTest`, `RentalNotAvailableTest` |
| T14 | Proteger la última unidad con transacciones y bloqueos | `DatabaseRentalAdapter::create`, `tool/check_concurrency.py` | CP-11: 201/409; `RentalNotAvailableTest` (agotamiento secuencial, no carrera) |
| T15 | Conservar nombre, referencia y categoría congelados | `rental_items`, `DatabaseRentalAdapter`, `ReportController` | CP-08, CP-12; `ReportSnapshotTest` (nombre congelado en reporte) |
| T16 | Registrar devoluciones por línea y recuperar una unidad sin borrar historial | `ReturnUseCase`, `DatabaseRentalAdapter::returnItem` | CP-09; `RentalReturnTest` |
| T17 | Listar y consultar alquileres, con estado calculado | `RentalController::index/show`, `Presenters`, `RentalRules::status` | CP-09 (consulta posterior); `RentalStatusTest` (estado calculado) |
| T18 | Consultar líneas vencidas no devueltas | `RentalController::overdue` | CP-10; `RentalOverdueTest` |
| T19 | Generar reporte de trajes más solicitados por fechas | `ReportController`, `DateRange` | CP-12; `ReportRangeTest`, `ReportSnapshotTest`, `DateRangeTest` |
| T20 | Implementar interfaz React y consumo de API | `app/src/main.jsx`, `app/src/style.css`, `app/package.json` | CP-01 verifica servicio; revisión de código de interfaz (sin suite UI dedicada registrada) |
| T21 | Presentar Costumes en sitio público estático | `page/index.html`, `page/style.css` | CP-13 |
| T22 | Configurar contenedores, migraciones y sembrado por API | `infra/docker-compose.yml`, `api/Dockerfile`, `tool/seed.py` | CP-01, CP-02, CP-04 |
| T23 | Implementar y ejecutar pruebas automatizadas y comprobación de concurrencia | `api/tests/Feature`, `api/tests/Unit`, `tool/check_concurrency.py`, `tool/benchmark.py` | CP-03, CP-11, CP-15; 30 pruebas PHPUnit y 77 aserciones registradas |

## 3. Referencias de verificación

Los nombres de clases del backend corresponden a `api/app/`. Las clases de pruebas se localizan en [Feature](../api/tests/Feature/) y [Unit](../api/tests/Unit/). Los códigos CP-01 a CP-15 remiten al [registro de pruebas y evidencias](testing/README.md). La [matriz de trazabilidad](traceability.md) vincula estas tareas con las 10 HU, las 6 RN y los 5 RNF.

## 4. Alcance y revisión

El código del repositorio contiene componentes asociados a las 23 tareas. No se afirma cobertura automatizada individual completa: la verificación registrada combina pruebas unitarias, pruebas de API, comprobaciones HTTP y revisión estática de código.

No existe una ruta de actualización de clientes en el contrato ni en las rutas actuales; T08 documenta el registro y la consulta, que corresponden a HU-05.

La comprobación de concurrencia real se ejecuta con el script Python, no con una prueba secuencial de inventario. La discrepancia de roles de HU-03 y HU-10 se señala en la matriz para validación contra los requisitos originales.
