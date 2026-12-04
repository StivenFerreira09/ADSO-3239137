# Modelo de datos — Costumes

## 1. Propósito y fuente

Costumes utiliza PostgreSQL 16. El esquema de negocio se crea mediante la [migración de Laravel](../api/database/migrations/2026_11_10_000001_create_costumes_schema.php) y se administra desde el backend. Este documento describe las seis tablas de negocio efectivamente implementadas; Laravel mantiene además su tabla técnica `migrations`.

## 2. Diccionario de datos

Todos los `id` son UUID y claves primarias. Los campos son obligatorios salvo aquellos marcados como anulables. Las claves foráneas restringen la eliminación del registro referenciado.

### `categories` — Categorías

| Campo | Tipo | Restricción / significado |
|---|---|---|
| `id` | UUID | PK |
| `name` | varchar(120) | Único; nombre de categoría |

La migración siembra `gala`, `folclor`, `teatro`, `infantiles` y `temporada` con identificadores UUID fijos.

### `operators` — Operadores

| Campo | Tipo | Restricción / significado |
|---|---|---|
| `id` | UUID | PK |
| `username` | varchar(120) | Único; credencial de identificación |
| `password_hash` | varchar(512) | Hash Argon2id; nunca se devuelve por API |
| `role` | varchar(40) | `admin` o `advisor` |

El administrador inicial se provisiona desde variables de entorno; la API permite al administrador crear asesores. Los clientes no tienen credenciales.

### `customers` — Clientes

| Campo | Tipo | Restricción / significado |
|---|---|---|
| `id` | UUID | PK |
| `full_name` | varchar(200) | Nombre completo |
| `document_number` | varchar(30) | Único; documento de identificación |

El campo `active_rentals` de la API se calcula contando las líneas pendientes del cliente; no es una columna de esta tabla.

### `costumes` — Trajes

| Campo | Tipo | Restricción / significado |
|---|---|---|
| `id` | UUID | PK |
| `name` | varchar(250) | Nombre |
| `designer` | varchar(200) | Diseñador |
| `reference` | varchar(50) | Referencia única entre trajes activos |
| `category_id` | UUID | FK a `categories.id` |
| `total_units` | integer | Mayor o igual a 1 |
| `available_units` | integer | Entre 0 y `total_units` |
| `cover_key` | varchar(512) | Anulable; clave de imagen almacenada fuera de la BD |
| `deleted_at` | timestamptz | Anulable; fecha de baja lógica |

La referencia se normaliza a mayúsculas y admite de 2 a 50 letras ASCII, números o guiones. Las unidades se representan como cantidades, no como registros individuales. Una baja lógica mantiene el registro y lo excluye del catálogo activo. No se permite retirar un traje con líneas pendientes de devolución.

### `rentals` — Alquileres

| Campo | Tipo | Restricción / significado |
|---|---|---|
| `id` | UUID | PK |
| `customer_id` | UUID | FK a `customers.id` |
| `rented_by_operator_id` | UUID | FK a `operators.id` |
| `rented_at` | timestamptz | Instante del alquiler |

No existe una columna persistente `status`: el estado se calcula a partir de las líneas. Tampoco existe una fecha límite en la cabecera; se registra en cada línea.

### `rental_items` — Líneas de alquiler y devoluciones

| Campo | Tipo | Restricción / significado |
|---|---|---|
| `id` | UUID | PK |
| `rental_id` | UUID | FK a `rentals.id` |
| `costume_id` | UUID | FK a `costumes.id` |
| `costume_name` | varchar(250) | Nombre congelado |
| `reference` | varchar(50) | Referencia congelada |
| `category_name` | varchar(120) | Categoría congelada |
| `due_at` | timestamptz | Fecha límite de devolución |
| `returned_at` | timestamptz | Anulable; instante de devolución |

La combinación (`rental_id`, `costume_id`) es única. Cada línea representa una unidad de un traje; no existe un campo de cantidad. La devolución se registra actualizando `returned_at` de la línea, sin crear una tabla independiente de devoluciones. El modelo tampoco incorpora columnas `created_at` ni `updated_at` en las seis tablas de negocio.

## 3. Relaciones

```mermaid
erDiagram
    categories ||--o{ costumes : clasifica
    customers ||--o{ rentals : realiza
    operators ||--o{ rentals : registra
    rentals ||--|{ rental_items : contiene
    costumes ||--o{ rental_items : corresponde
```

Un alquiler contiene entre una y tres líneas diferentes según el contrato de API. La cardinalidad mínima y máxima de las líneas se valida en el backend. El límite acumulado por cliente es de cinco unidades pendientes de devolución.

## 4. Restricciones e índices

| Restricción o índice | Finalidad |
|---|---|
| `ck_costume_total_positive` | `total_units >= 1` |
| `ck_costume_available_range` | `0 <= available_units <= total_units` |
| `ck_operator_role` | Restringe los roles a `admin` y `advisor` |
| `ux_active_costume_reference` | Índice único parcial por `reference` cuando `deleted_at` es nulo |
| `ix_active_costume_category_name` | Índice parcial por categoría y nombre de trajes activos |
| `ix_open_rental_due` | Índice parcial por `due_at` de líneas sin devolver |
| Índices de `rentals.rented_at` y `rental_items.costume_id` | Apoyo a consultas por fecha y traje |
| Restricción única de `rental_items` | Impide repetir un traje dentro del mismo alquiler |

Además de las claves primarias, existen restricciones únicas en `categories.name`, `operators.username` y `customers.document_number`.

## 5. Reglas de integridad y operaciones

- **RN-01 y RN-03:** el adaptador cuenta las líneas pendientes del cliente y rechaza nuevos alquileres si exceden cinco o si hay vencimientos.
- **RN-02:** `due_at` se calcula como `rented_at` más cuatro días, en UTC.
- **RN-04:** cada alquiler descuenta una unidad por línea y una devolución válida recupera una. La modificación del total conserva las unidades actualmente alquiladas.
- **RN-05:** `costume_name`, `reference` y `category_name` se copian al alquilar; los cambios de catálogo no modifican esos datos históricos.
- **RN-06:** las operaciones y devoluciones se conservan; la baja del traje se realiza mediante `deleted_at`.

El [adaptador de persistencia](../api/app/Adapters/DatabaseRentalAdapter.php) utiliza transacciones y bloqueos de filas (`lockForUpdate`). En la creación bloquea primero el cliente y después los trajes en orden de identificador; valida las existencias antes de insertar el alquiler. En la devolución bloquea el traje y la línea, comprueba que esta no haya sido devuelta y actualiza ambas filas dentro de la misma transacción. Las restricciones de PostgreSQL constituyen una protección adicional.

## 6. Estados y fechas

| Estado calculado | Condición |
|---|---|
| `closed` | Todas las líneas fueron devueltas |
| `overdue` | Hay al menos una línea sin devolver con `due_at` anterior al instante actual |
| `open` | Hay líneas pendientes, ninguna vencida |

Las fechas de negocio utilizan `timestampTz` en la migración. Las respuestas de la API representan los instantes en UTC con formato ISO 8601 terminado en `Z`.

## 7. Verificación

- [Contrato HTTP](api-contract.md): representación de recursos y operaciones.
- [ADR-001](adr/ADR-001.md), [ADR-002](adr/ADR-002.md) y [ADR-003](adr/ADR-003.md): migraciones, concurrencia e historial.
- [Pruebas y evidencias](testing/README.md): CP-07 a CP-12 y CP-15, complementadas por la suite automatizada.
- [Trazabilidad](traceability.md): relación con historias, reglas y requisitos.
