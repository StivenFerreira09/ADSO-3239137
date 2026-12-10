# Arquitectura --- Costumes

## 1. Propósito

Costumes separa la interfaz, la API, la persistencia, el sitio público y
las herramientas. La API Laravel concentra las validaciones y las
operaciones de negocio; el frontend no accede directamente a PostgreSQL.

## 2. Componentes y tecnologías

  -----------------------------------------------------------------------
  Componente              Tecnología              Responsabilidad
  ----------------------- ----------------------- -----------------------
  `app/`                  React 19, Vite 6        Interfaz operativa,
                                                  autenticación,
                                                  catálogo, clientes,
                                                  alquileres,
                                                  devoluciones, consultas
                                                  y reportes según rol

  `api/`                  PHP 8.3, Laravel 12     API REST, seguridad,
                                                  validaciones y
                                                  persistencia

  `db`                    PostgreSQL 16           Datos, relaciones,
                                                  restricciones y
                                                  transacciones

  `page/`                 HTML, CSS, Nginx        Sitio público estático
                                                  de presentación

  `infra/`                Docker Compose          Inicio y configuración
                                                  de servicios y
                                                  volúmenes

  `tool/`                 Python 3                Cliente HTTP, sembrado
                                                  por API, concurrencia y
                                                  rendimiento

  `docs/`                 Markdown                Especificación,
                                                  decisiones,
                                                  planificación,
                                                  trazabilidad y
                                                  evidencias
  -----------------------------------------------------------------------

Versiones principales declaradas en
[composer.json](../api/composer.json),
[package.json](../app/package.json) y
[docker-compose.yml](../infra/docker-compose.yml).

## 3. Diagrama de componentes

El siguiente esquema utiliza texto y líneas para evitar problemas de
visualización de diagramas Mermaid:

``` text
                         +----------------------+
                         |       OPERADOR       |
                         +----------+-----------+
                                    |
                                    v
                         +----------------------+
                         |  FRONTEND REACT/VITE |
                         |      Puerto 5173     |
                         +----------+-----------+
                                    |
                              HTTP + JWT
                                    |
                                    v
+----------------------+  +----------------------+  +----------------------+
| HERRAMIENTAS PYTHON  |->|      API LARAVEL     |->|     POSTGRESQL       |
| Cliente, sembrado,   |  |     Puerto 8000      |  |     Puerto 5432      |
| concurrencia y       |  +----------+-----------+  +----------------------+
| rendimiento         |             |
+----------------------+             v
                           +----------------------+
                           | VOLUMEN DE PORTADAS  |
                           +----------------------+

                         +----------------------+
                         |      VISITANTE       |
                         +----------+-----------+
                                    |
                                    v
                         +----------------------+
                         |   PÁGINA PÚBLICA     |
                         |    Nginx: 8081       |
                         +----------------------+
```

El visitante consulta el sitio público; las herramientas y la aplicación
consumen `/api/v1`. La página pública no necesita acceder a PostgreSQL.

## 4. Organización interna del backend

La arquitectura separa las responsabilidades mediante controladores, casos de uso, reglas de dominio, puertos y adaptadores.

| Componente | Responsabilidad |
|---|---|
| `Http/Controllers/` | Solicitudes HTTP, validaciones, permisos y respuestas. |
| `Http/Middleware/` | Protección de rutas y autenticación de operadores. |
| `Application/` | Coordinación de casos de uso. |
| `Domain/` | Reglas de negocio independientes de infraestructura. |
| `Ports/` | Contratos de persistencia. |
| `Adapters/` | Implementaciones de acceso a PostgreSQL y almacenamiento. |
| `Providers/` | Composición e inyección de dependencias. |
| `Support/` | JWT, reloj configurable, paginación y representación de recursos. |
| `Exceptions/` | Manejo estructurado de errores. |

### Puertos y adaptadores por módulo

| Módulo | Caso de uso | Puerto | Adaptador |
|---|---|---|---|
| Trajes | `CostumeUseCase` | `CostumePort` | `DatabaseCostumeAdapter` |
| Clientes | `CustomerUseCase` | `CustomerPort` | `DatabaseCustomerAdapter` |
| Operadores | `OperatorUseCase`, `AuthUseCase` | `OperatorPort` | `DatabaseOperatorAdapter` |
| Alquileres y devoluciones | `RentalUseCase`, `ReturnUseCase` | `RentalPort` | `DatabaseRentalAdapter` |
| Reportes | `ReportUseCase` | `ReportPort` | `DatabaseReportAdapter` |

Las vinculaciones se centralizan en `AppServiceProvider.php`. Esta organización fortalece la separación de responsabilidades y la inversión de dependencias. Su cumplimiento integral debe comprobarse mediante revisión y pruebas.

Las rutas se declaran en `api/routes/api.php` y el manejo de excepciones en `api/bootstrap/app.php`.

## 5. Flujo de registro de alquiler

El siguiente esquema representa el proceso de registro de un alquiler:

``` text
+----------+       +----------------+       +------------------+
| OPERADOR |       |   API LARAVEL  |       |  RENTAL USE CASE |
+----+-----+       +-------+--------+       +--------+---------+
     |                     |                         |
     | Solicita alquiler   |                         |
     +-------------------->|                         |
     |                     | Verifica JWT y solicitud|
     |                     +------------------------>|
     |                     |                         |
     |                     |                         v
     |                     |                +-------------------+
     |                     |                | ADAPTADOR DE       |
     |                     |                | PERSISTENCIA       |
     |                     |                +---------+---------+
     |                     |                          |
     |                     |                          | Inicia transacción
     |                     |                          | y bloquea registros
     |                     |                          v
     |                     |                +-------------------+
     |                     |                |    POSTGRESQL     |
     |                     |                +---------+---------+
     |                     |                          |
     |                     |                          | Verifica vencimientos,
     |                     |                          | límite y existencias
     |                     |                          |
     |                     |        +-----------------+-----------------+
     |                     |        |                                   |
     |                     |        v                                   v
     |                     |  OPERACIÓN VÁLIDA                  OPERACIÓN NO VÁLIDA
     |                     |        |                                   |
     |                     |        v                                   v
     |                     | Guarda alquiler y líneas             Revierte transacción
     |                     | Actualiza disponibilidad             Devuelve error
     |                     |        |                                   |
     |                     |<-------+                                   |
     |                     |                                            |
     |<--------------------+ HTTP 201                                   |
     |      o respuesta de error HTTP                                  |
```

El alquiler acepta de una a tres líneas distintas. El límite acumulado
es de cinco trajes sin devolver por cliente; cualquier línea vencida
bloquea un nuevo alquiler. Cada línea tiene una fecha límite de cuatro
días y conserva nombre, referencia y categoría originales. Si dos
solicitudes compiten por la última unidad, el bloqueo y la comprobación
de disponibilidad permiten una respuesta `201` y otra `409` (ADR-002).
El adaptador ejecuta la transacción con hasta tres intentos ante
conflictos de concurrencia que Laravel considere reintentables.

## 6. Devolución, historial y persistencia

`ReturnUseCase` invoca el adaptador para registrar una devolución por
línea. El adaptador valida la relación alquiler/línea, bloquea el traje
y la línea, evita una segunda devolución y actualiza `returned_at` y
disponibilidad de forma atómica. `Presenters::rental` calcula `open`,
`overdue` o `closed`; no existe columna persistente de estado ni tabla
independiente de devoluciones.

El [modelo de datos](data-model.md) detalla las seis tablas. PostgreSQL
protege los límites de disponibilidad; `deleted_at` permite baja lógica
del catálogo. La información histórica se conserva en `rental_items`.
Las portadas se almacenan en el volumen `covers_data` y la BD guarda
`cover_key`. El volumen `database_data` conserva los datos de
PostgreSQL.

## 7. Autenticación y autorización

-   `POST /auth/login` y `GET /health` son públicos; el resto requiere
    `Authorization: Bearer <token>`.
-   JWT firmado con HS256 y vigencia de 28.800 segundos; la firma,
    expiración y rol se verifican en el backend.
-   Contraseñas protegidas mediante Argon2id. El administrador inicial
    se provisiona desde el entorno; un administrador crea asesores por
    API.
-   `admin` administra el catálogo, las portadas, los asesores y el
    reporte; `admin` y `advisor` pueden consultar catálogo y categorías,
    gestionar el registro/consulta de clientes y realizar alquileres y
    devoluciones.
-   La API centraliza el formato `code`, `message`, `details`; los
    mensajes destinados al usuario deben estar en español.

Ver [contrato HTTP](api-contract.md), [ADR-004](adr/ADR-004.md) y la
nota de roles de la [matriz de trazabilidad](traceability.md).

## 8. Despliegue y comunicación

  --------------------------------------------------------------------------------
  Servicio Compose        Acceso local                     Inicio y dependencia
  ----------------------- -------------------------------- -----------------------
  `db`                    `db:5432` dentro de la red       PostgreSQL con
                          Compose                          comprobación de salud;
                                                           sin publicación de
                                                           puerto al host

  `api`                   `http://localhost:8000/api/v1`   Espera BD saludable,
                                                           ejecuta migraciones y
                                                           provisiona
                                                           administrador

  `app`                   `http://localhost:5173`          Depende de `api`; usa
                                                           `VITE_API_URL`

  `page`                  `http://localhost:8081`          Nginx sirve archivos
                                                           estáticos
  --------------------------------------------------------------------------------

La configuración se encuentra en `infra/docker-compose.yml`. Desde
`infra/`, con `.env` local preparado a partir de `.env.example`, se
inicia el sistema con `docker compose up --build`. No se publican
contraseñas ni secretos.

## 9. Herramientas y verificación

`tool/api_client.py` proporciona comunicación HTTP; `seed.py` registra
datos por API; `check_concurrency.py` prueba dos solicitudes
simultáneas; `benchmark.py` mide 30 búsquedas con el catálogo preparado
de 5.000 trajes. Las cinco categorías son creadas por la migración y
verificadas por el sembrador.

Las pruebas automatizadas viven en `api/tests/Unit` y
`api/tests/Feature`. Consultar [pruebas y
resultados](testing/README.md), [tareas](tasks.md) y
[trazabilidad](traceability.md). Identificadores técnicos en inglés,
mensajes para el usuario en español y fechas en UTC.

## 10. Arquitectura del frontend

La aplicación React organiza sus responsabilidades en módulos independientes.

| Archivo o carpeta | Responsabilidad |
|---|---|
| `app/src/main.jsx` | Coordinación de páginas, navegación y estados. |
| `app/src/api/client.js` | Solicitudes HTTP, autenticación remota y descarga de imágenes. |
| `app/src/auth/useAuth.js` | Administración de la sesión, token y rol. |
| `app/src/pages/LoginPage.jsx` | Inicio de sesión. |
| `app/src/pages/CostumesPage.jsx` | Gestión del catálogo. |
| `app/src/pages/CustomersPage.jsx` | Gestión de clientes. |
| `app/src/pages/RentalsPage.jsx` | Alquileres y devoluciones. |
| `app/src/pages/OverduePage.jsx` | Consulta de vencimientos. |
| `app/src/pages/ReportsPage.jsx` | Reportes. |
| `app/src/pages/OperatorsPage.jsx` | Registro de asesores. |
| `app/src/style.css` | Presentación visual. |

## 11. Reloj configurable

`RentalClock` centraliza la fecha utilizada por las operaciones de alquiler.

Su configuración se administra mediante `RENTAL_CLOCK_OFFSET_DAYS`, con valor predeterminado de cero.

El desplazamiento temporal está restringido a los entornos local y testing. En producción se utiliza la fecha real del sistema.

La herramienta de sembrado utiliza este mecanismo para reproducir vencimientos sin modificar directamente la base de datos.

El plazo de cuatro días, la zona UTC y la vigencia de los JWT se conservan como requisitos del sistema.

## 12. Estado de verificación

La descripción arquitectónica corresponde a las modificaciones incorporadas durante el plan de mejoramiento.

La compilación del frontend, las pruebas de integración, la concurrencia, el rendimiento y el sembrado actualizado requieren una nueva ejecución para confirmar su funcionamiento.

Consultar [architecture-overview.md](architecture-overview.md) y [traceability.md](traceability.md).
