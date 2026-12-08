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

  --------------------------------------------------------------------------------
  Ruta relativa a `api/app/`                   Responsabilidad
  -------------------------------------------- -----------------------------------
  `Http/Controllers/`                          Recibir solicitudes, validar datos,
                                               autorizar roles y devolver
                                               respuestas

  `Http/Middleware/AuthenticateOperator.php`   Verificar JWT y operador existente
                                               con el rol correspondiente

  `Application/`                               Casos de uso `RentalUseCase` y
                                               `ReturnUseCase`

  `Domain/`                                    Reglas de alquiler, disponibilidad,
                                               referencia, operador y rango de
                                               fechas

  `Ports/RentalPort.php`                       Contrato de persistencia para
                                               alquiler y devolución

  `Adapters/DatabaseRentalAdapter.php`         Implementación de transacciones,
                                               bloqueos y almacenamiento de
                                               alquileres/devoluciones

  `Providers/AppServiceProvider.php`           Vinculación del puerto con el
                                               adaptador

  `Support/`                                   JWT, paginación, fechas UTC y
                                               representación de recursos

  `Exceptions/ApiException.php`                Excepciones de negocio con código,
                                               mensaje y estado HTTP
  --------------------------------------------------------------------------------

Las rutas se declaran en [api/routes/api.php](../api/routes/api.php); el
formato general de excepciones se configura en
[bootstrap/app.php](../api/bootstrap/app.php). La separación por puerto
y adaptador está aplicada a alquileres y devoluciones. Los controladores
de catálogo, usuarios, clientes y reportes también consultan
directamente mediante el Query Builder de Laravel; no se afirma que
todos los módulos utilicen puertos.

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
