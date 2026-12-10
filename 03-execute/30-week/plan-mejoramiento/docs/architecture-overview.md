# Arquitectura panorámica — Costumes (A05)

## 1. Propósito

Este documento proporciona una visión general de la arquitectura de Costumes, un sistema orientado a la gestión del alquiler de trajes y disfraces.

Su finalidad es facilitar la comprensión de los componentes, sus responsabilidades, las reglas de negocio y los mecanismos de comunicación antes de consultar la documentación técnica detallada.

La descripción completa de la arquitectura se encuentra en [architecture.md](architecture.md).

## 2. Contexto del sistema

Costumes cuenta con dos tipos de operadores autenticados:

- Administrador (`admin`): realiza las operaciones autorizadas de administración, incluyendo el registro de asesores.
- Asesor (`advisor`): ejecuta las operaciones permitidas relacionadas con la gestión de alquileres y devoluciones.

El visitante consulta el sitio público estático para conocer el producto, sin necesidad de autenticarse.

La aplicación operativa consume la API REST. El frontend y las herramientas Python no acceden directamente a la base de datos.

## 3. Diagrama general de arquitectura

```mermaid
flowchart TB
    O["Administrador / Asesor"]
    V["Visitante"]
    
    APP["app — React 19 + Vite 6<br/>Puerto 5173"]
    PAGE["page — HTML + CSS + Nginx<br/>Puerto 8081"]
    API["api — PHP 8.3 + Laravel 12<br/>Puerto 8000"]
    DB[("PostgreSQL 16<br/>Puerto interno 5432")]
    COVERS[("Volumen privado de portadas")]
    TOOL["tool — Python 3<br/>Sembrado y verificaciones"]
    INFRA["infra — Docker Compose"]

    O --> APP
    V --> PAGE

    APP -->|"HTTP /api/v1 + JWT"| API
    TOOL -->|"Solicitudes HTTP autenticadas"| API

    API -->|"Consultas y transacciones"| DB
    API -->|"Almacenamiento de imágenes"| COVERS

    INFRA -.-> APP
    INFRA -.-> API
    INFRA -.-> DB
    INFRA -.-> PAGE
```

El sitio público permanece independiente de las operaciones del sistema.

La API centraliza la autenticación, las validaciones, las reglas de negocio y el acceso a los mecanismos de persistencia.

## 4. Organización del repositorio

| Carpeta | Responsabilidad | Mecanismo de verificación |
|---|---|---|
| `docs/` | Especificación, constitución, arquitectura, decisiones técnicas y evidencias. | Revisión documental y trazabilidad de requisitos. |
| `api/` | Autenticación, reglas de negocio, contrato REST y persistencia. | Pruebas unitarias y de integración mediante PHPUnit. |
| `app/` | Interfaz operativa para administradores y asesores. | Verificación funcional de los flujos de usuario. |
| `page/` | Presentación pública del producto. | Inspección visual y navegación. |
| `infra/` | Configuración y ejecución de servicios mediante Docker Compose. | Inicio de contenedores y comprobación de servicios. |
| `tool/` | Sembrado de datos mediante la API y verificaciones técnicas. | Ejecución de scripts Python. |

## 5. Arquitectura interna del backend

El backend utiliza una separación de responsabilidades basada en reglas de dominio, casos de uso, puertos y adaptadores.

La separación mediante puertos y adaptadores se encuentra implementada principalmente en los procesos de alquiler y devolución.

```mermaid
flowchart TB
    HTTP["HTTP request"]
    MW["AuthenticateOperator"]
    CTRL["RentalController"]
    RENT["RentalUseCase"]
    RETURN["ReturnUseCase"]
    PORT["RentalPort"]
    ADAPTER["DatabaseRentalAdapter"]
    PROVIDER["AppServiceProvider"]
    DB[("PostgreSQL")]
    DOMAIN["Domain rules"]

    HTTP --> MW
    MW --> CTRL

    CTRL --> RENT
    CTRL --> RETURN

    RENT --> PORT
    RETURN --> PORT

    ADAPTER -.->|"implements"| PORT
    PROVIDER -.->|"binds"| PORT
    PROVIDER -.->|"resolves"| ADAPTER

    ADAPTER --> DB
    ADAPTER -->|"uses"| DOMAIN
```

### Responsabilidades de las capas

| Componente | Responsabilidad |
|---|---|
| `Http/Controllers/` | Recepción de solicitudes, validación, autorización y respuestas HTTP. |
| `Http/Middleware/` | Verificación de tokens y operadores autenticados. |
| `Application/` | Coordinación de los casos de uso. |
| `Domain/` | Reglas independientes de negocio. |
| `Ports/` | Contratos requeridos por los casos de uso. |
| `Adapters/` | Implementaciones concretas de los mecanismos de persistencia. |
| `Providers/` | Composición e inyección de dependencias. |
| `Support/` | Utilidades, representación de recursos y manejo de JWT. |
| `Exceptions/` | Representación de errores de aplicación. |

El contrato `RentalPort` permite que los casos de uso dependan de una abstracción.

`AppServiceProvider` vincula dicho contrato con `DatabaseRentalAdapter` mediante el contenedor de servicios de Laravel.

Los módulos de catálogo, clientes, operadores y reportes todavía utilizan consultas directas mediante el Query Builder de Laravel desde sus controladores.

La extensión de los principios de separación de responsabilidades a estos módulos constituye una actividad de mejoramiento arquitectónico.

## 6. Flujo principal de alquiler

```mermaid
sequenceDiagram
    actor O as Operador
    participant A as React
    participant C as RentalController
    participant U as RentalUseCase
    participant D as DatabaseRentalAdapter
    participant P as PostgreSQL

    O->>A: Registrar alquiler
    A->>C: POST /api/v1/rentals + JWT
    Note over C: Autenticacion y validacion previa
    C->>U: Ejecutar caso de uso
    U->>D: Crear alquiler mediante RentalPort
    D->>P: Iniciar transaccion y bloquear registros
    D->>P: Consultar cliente y trajes

    alt Operacion valida
        D->>P: Registrar alquiler y lineas
        D->>P: Actualizar unidades disponibles
        D->>P: Confirmar transaccion
        D-->>U: Alquiler registrado
        U-->>C: Resultado
        C-->>A: HTTP 201
        A-->>O: Confirmacion en espanol
    else Incumplimiento de una regla
        D->>P: Revertir transaccion
        D-->>U: Excepcion de negocio
        U-->>C: Propagar excepcion
        C-->>A: HTTP 404, 409 o 422
        A-->>O: Mensaje de error en espanol
    end
```

Durante el registro de un alquiler, el sistema debe comprobar:

1. Que el cliente exista.
2. Que el cliente no tenga trajes vencidos sin devolver.
3. Que no supere el límite de cinco trajes pendientes.
4. Que la operación contenga entre uno y tres trajes diferentes.
5. Que los trajes solicitados existan y estén activos.
6. Que existan unidades disponibles.
7. Que la información histórica quede congelada.
8. Que la fecha límite corresponda a cuatro días después del alquiler.

Las operaciones de persistencia se ejecutan de manera transaccional para evitar registros incompletos e inconsistencias en la disponibilidad.

## 7. Principios esenciales del diseño

### 7.1. Disponibilidad consistente

Las unidades disponibles deben permanecer entre cero y el total de unidades existentes.

Cada alquiler válido descuenta una unidad por línea y cada devolución válida recupera una unidad.

La actualización de la disponibilidad y el registro de la operación deben pertenecer a la misma transacción.

### 7.2. Conservación de la información histórica

Los alquileres y las devoluciones no deben eliminarse.

Cada línea de alquiler conserva el nombre, la referencia y la categoría del traje correspondientes al momento de la operación.

Las modificaciones posteriores del catálogo no deben alterar esta información.

### 7.3. Estados derivados

El estado del alquiler se calcula a partir de las líneas, las fechas límite y las devoluciones registradas.

| Estado | Condición |
|---|---|
| `open` | Existen líneas pendientes sin vencimientos. |
| `overdue` | Existe al menos una línea vencida sin devolver. |
| `closed` | Todas las líneas han sido devueltas. |

El estado no se almacena como una columna redundante en la tabla de alquileres.

### 7.4. Control de concurrencia

Cuando dos operadores intentan alquilar simultáneamente la última unidad disponible de un traje, solamente una operación debe completarse.

El adaptador de persistencia utiliza transacciones y bloqueos de registros mediante `lockForUpdate`.

El comportamiento esperado es:

- Una respuesta HTTP `201`.
- Una respuesta HTTP `409`.
- Cero unidades disponibles al finalizar.
- Ningún registro de disponibilidad negativa.

La verificación se realiza mediante `tool/check_concurrency.py`.

### 7.5. Seguridad

La API protege las operaciones mediante autenticación JWT y controles de autorización según el rol del operador.

Las contraseñas se almacenan mediante hash.

Las credenciales y los secretos deben administrarse mediante variables de entorno.

La base de datos no se expone directamente al frontend.

### 7.6. Integridad de la persistencia

PostgreSQL constituye una barrera adicional de protección mediante claves primarias, claves foráneas, restricciones de unicidad y restricciones de integridad.

El esquema de datos se administra mediante las migraciones de Laravel.

### 7.7. Convenciones de idioma

Los identificadores del código, los comentarios, los nombres de clases, las rutas, las columnas y los mensajes técnicos internos deben utilizar el inglés.

Los mensajes, las etiquetas y los textos destinados al usuario final deben presentarse en español.

La documentación conserva el español como idioma de descripción y mantiene los identificadores técnicos originales en inglés.

## 8. Características del dominio

| Elemento | Equivalencia en Costumes |
|---|---|
| Libro | Traje |
| Socio | Cliente |
| Bibliotecario | Asesor |
| Préstamo | Alquiler |
| Ejemplares | Unidades |

Las principales condiciones que diferencian el dominio son:

- Un cliente puede tener como máximo cinco trajes sin devolver.
- Cada operación admite entre uno y tres trajes diferentes.
- El plazo de alquiler es de cuatro días.
- Los clientes con trajes vencidos no pueden registrar nuevos alquileres.
- El catálogo utiliza baja lógica.
- Los registros históricos deben conservarse.

Las cinco categorías iniciales son Gala, Folclor, Teatro, Infantiles y Temporada.

## 9. Infraestructura y despliegue

Docker Compose administra los servicios necesarios para ejecutar el sistema.

| Servicio | Tecnología | Puerto |
|---|---|---|
| `app` | React 19 y Vite 6 | 5173 |
| `api` | PHP 8.3 y Laravel 12 | 8000 |
| `db` | PostgreSQL 16 | 5432 interno |
| `page` | Nginx | 8081 |

El servicio PostgreSQL utiliza un volumen persistente denominado `database_data`.

La API utiliza un volumen denominado `covers_data` para conservar las imágenes de los trajes.

El inicio del entorno se realiza desde la carpeta `infra/`:

```bash
docker compose up --build
```

Las migraciones de Laravel se ejecutan durante el inicio del contenedor de la API.

La configuración se encuentra en [infra/docker-compose.yml](../infra/docker-compose.yml).

## 10. Herramientas de verificación

| Herramienta | Propósito |
|---|---|
| `tool/api_client.py` | Comunicación HTTP autenticada con la API. |
| `tool/seed.py` | Generación de datos de demostración mediante la API. |
| `tool/check_concurrency.py` | Verificación de solicitudes simultáneas sobre la última unidad disponible. |
| `tool/benchmark.py` | Medición de los tiempos de respuesta de búsqueda. |
| `api/tests/Unit/` | Verificación de las reglas de dominio. |
| `api/tests/Feature/` | Verificación funcional de la API y sus respuestas. |

El cumplimiento del requisito de rendimiento RNF-01 debe demostrarse con 5.000 trajes y tiempos de respuesta inferiores a 300 ms.

Las verificaciones pendientes no deben presentarse como resultados satisfactorios sin evidencias de ejecución.

## 11. Estado arquitectónico y mejoramiento

| Aspecto | Estado |
|---|---|
| Separación entre frontend, backend y persistencia | Implementada. |
| Autenticación JWT | Implementada. |
| Migraciones de Laravel | Implementadas. |
| Puertos y adaptadores para alquileres y devoluciones | Implementados. |
| Transacciones y bloqueos de registros | Implementados. |
| Conservación de información histórica | Implementada. |
| Modularización del frontend | Pendiente de fortalecimiento. |
| Puertos y adaptadores para los demás módulos | Pendiente de fortalecimiento. |
| Pruebas automatizadas del frontend | Pendientes de incorporación. |
| Generación inmediata de tres alquileres vencidos mediante la API | Pendiente de mejoramiento. |
| Verificación de rendimiento con 5.000 trajes | Sujeta a evidencia de ejecución. |

Este estado describe la implementación identificada mediante revisión del código. Los resultados de las verificaciones funcionales se registran por separado.

## 12. Documentación relacionada

- [Índice de documentación](README.md).
- [Constitución del proyecto](constitution.md).
- [Especificación funcional](spec.md).
- [Arquitectura detallada](architecture.md).
- [Modelo de datos](data-model.md).
- [Contrato de la API](api-contract.md).
- [Plan de implementación](plan.md).
- [Tareas del proyecto](tasks.md).
- [Matriz de trazabilidad](traceability.md).
- [Pruebas y evidencias](testing/README.md).
- [Decisiones arquitectónicas](adr/).
