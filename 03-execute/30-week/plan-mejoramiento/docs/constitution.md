# Constitución — Costumes (A05)

## Propósito

Este documento establece los principios que deben respetarse durante el desarrollo del sistema `costumes`, correspondiente al plan de mejoramiento A05.

El proyecto está orientado a la gestión del alquiler de trajes y disfraces y debe mantenerse dentro del alcance definido en su especificación.

Los principios establecidos en esta constitución son obligatorios para la implementación, el mantenimiento y la evolución del sistema.

Su cumplimiento debe comprobarse mediante la revisión del código fuente, las pruebas automatizadas, las restricciones de la base de datos y las evidencias documentadas.

La existencia de un principio no implica que su cumplimiento esté demostrado. Las verificaciones pendientes deben identificarse expresamente en la documentación.

## Artículo I — Dominio del proyecto

El sistema pertenece al dominio de alquiler de trajes y disfraces (`costumes`).

Las equivalencias principales del dominio son:

- Libro → Traje.
- Socio → Cliente.
- Bibliotecario → Asesor.
- Préstamo → Alquiler.
- Ejemplares → Unidades.

Los trajes se identifican por referencia y sus ejemplares se administran como unidades.

Las cinco categorías que deben estar sembradas son:

1. Gala.
2. Folclor.
3. Teatro.
4. Infantiles.
5. Temporada.

**Verificación:** revisión de la migración de Laravel y ejecución de `CategoryTest.php`.

## Artículo II — Límite de alquiler

Un cliente puede tener como máximo cinco (5) trajes sin devolver.

El sistema no debe permitir una operación que supere este límite.

**Verificación:** `RentalLimitTest.php` y las reglas implementadas en `RentalRules.php`.

## Artículo III — Plazo del alquiler

El plazo establecido para los alquileres es de cuatro (4) días.

**Verificación:** `RentalDeadlineTest.php` y el cálculo de la fecha límite mediante `RentalRules::dueAt()`.

## Artículo IV — Alquileres vencidos

Un cliente que tenga alquileres vencidos no puede recibir nuevos trajes hasta realizar la devolución correspondiente.

**Verificación:** `RentalOverdueTest.php` y las validaciones realizadas durante el registro del alquiler.

## Artículo V — Disponibilidad de unidades

La cantidad de unidades disponibles debe mantenerse siempre entre cero (0) y el total de unidades existentes.

La disponibilidad no puede ser negativa ni superar el total.

La aplicación y la base de datos deben proteger esta regla de integridad.

**Verificación:** `CostumeNoNegativeTest.php`, `CostumeRulesTest.php`, `RentalNotAvailableTest.php` y la restricción `ck_costume_available_range`.

## Artículo VI — Información de las operaciones

La información congelada en la línea de una operación debe conservarse y no debe modificarse posteriormente por cambios realizados en el catálogo.

Cada línea de alquiler debe conservar el nombre del traje, la referencia y la categoría correspondientes al momento de la operación.

Los reportes deben utilizar esta información histórica.

**Verificación:** `ReportSnapshotTest.php` y los campos `costume_name`, `reference` y `category_name` de `rental_items`.

## Artículo VII — Conservación de operaciones

Los alquileres y las devoluciones no se eliminan.

El catálogo utiliza baja lógica en lugar de eliminación física.

La devolución se registra mediante el campo `returned_at` de la línea de alquiler, conservando la información histórica.

**Verificación:** `CostumeDeleteTest.php`, `RentalReturnTest.php` y revisión de las operaciones de persistencia.

## Artículo VIII — Fechas y convenciones de idioma

Las fechas y horas del sistema deben manejarse en UTC.

El código fuente, los identificadores, las variables, las funciones, los métodos, las clases, los comentarios, los nombres de archivos de código, las tablas y columnas de la base de datos, las rutas de la API y los mensajes técnicos internos deben utilizar el idioma inglés.

Los textos de la interfaz, las etiquetas, los mensajes de confirmación, los mensajes de error y las validaciones destinadas al usuario final deben presentarse en español.

La documentación del proyecto se mantiene en español, conservando en inglés los identificadores y términos técnicos correspondientes a la implementación.

**Verificación:** revisión del código fuente, de los comentarios, de los esquemas de base de datos, de las rutas de la API y de los mensajes presentados en la interfaz. Las pruebas automatizadas deben comprobar que los mensajes destinados al usuario se presentan en español.

## Artículo IX — Concurrencia

Si dos operadores intentan entregar al mismo tiempo la última unidad disponible de un traje, solamente una de las operaciones puede realizarse.

La operación exitosa debe recibir una respuesta HTTP `201` y la otra operación debe recibir una respuesta HTTP `409`.

Las operaciones que modifican la disponibilidad deben protegerse mediante transacciones y los mecanismos de bloqueo necesarios.

**Verificación:** ejecución de `tool/check_concurrency.py`, revisión de `DatabaseRentalAdapter.php` y consulta de las unidades disponibles después de las solicitudes simultáneas.

## Artículo X — Reporte

El sistema debe permitir obtener un reporte de los trajes más solicitados.

El reporte debe construirse a partir de las operaciones de alquiler y conservar la información histórica de los trajes.

**Verificación:** `ReportRangeTest.php`, `ReportSnapshotTest.php` y el contrato del endpoint `GET /reports/most-rented`.

## Artículo XI — Tecnologías

El producto debe utilizar:

- React 19 y Vite 6 para el frontend.
- PHP 8.3 con Laravel 12 para el backend.
- PostgreSQL 16 para la persistencia.
- Docker Compose para la ejecución de los servicios.
- Python 3 para las herramientas de sembrado y verificación.
- HTML, CSS y Nginx para el sitio público estático.

Los servicios deben poder iniciarse mediante un solo comando.

Los datos de demostración deben registrarse mediante la API, sin utilizar inserciones SQL directas para el sembrado.

**Verificación:** revisión de `composer.json`, `package.json`, `docker-compose.yml` y ejecución de `docker compose up --build`.

## Artículo XII — Alcance de la especificación

La implementación debe mantenerse dentro de lo establecido en la especificación del proyecto.

No deben incorporarse funciones que estén fuera del `spec`.

La documentación, las tareas, las pruebas y la implementación deben conservar congruencia con la especificación definida para `costumes`.

**Verificación:** revisión de [spec.md](spec.md), [tasks.md](tasks.md) y [traceability.md](traceability.md).

## Artículo XIII — Independencia del dominio

La capa de dominio, ubicada en `api/app/Domain/`, debe contener las reglas de negocio independientes de la infraestructura.

Las clases del dominio no deben depender de Laravel, PostgreSQL, controladores HTTP ni mecanismos concretos de persistencia.

Las reglas de negocio deben poder comprobarse utilizando PHP y pruebas unitarias sin necesidad de ejecutar un servidor web o una base de datos.

Las clases existentes del dominio incluyen:

- `CostumeRules`.
- `RentalRules`.
- `Reference`.
- `DateRange`.
- `OperatorRules`.

**Verificación:** pruebas de `api/tests/Unit/` y revisión de las dependencias del dominio.

Actualmente, `ArchitectureTest.php` verifica parcialmente este principio sobre `RentalRules.php`. La comprobación automatizada de todas las clases del dominio debe fortalecerse.

## Artículo XIV — Puertos y adaptadores

Los casos de uso deben expresar sus necesidades de persistencia mediante contratos independientes de los mecanismos concretos de almacenamiento.

Los controladores deben concentrarse en recibir solicitudes, validar entradas, verificar permisos y generar respuestas HTTP.

La lógica de aplicación debe delegarse a los casos de uso, mientras que la infraestructura debe encargarse del acceso a la base de datos y los mecanismos externos.

La estructura arquitectónica del backend comprende:

| Componente | Responsabilidad |
|---|---|
| `Http/Controllers/` | Entrada HTTP y generación de respuestas. |
| `Application/` | Coordinación de casos de uso. |
| `Domain/` | Reglas de negocio. |
| `Ports/` | Contratos de comunicación con la infraestructura. |
| `Adapters/` | Implementaciones concretas de los contratos. |
| `Providers/` | Composición e inyección de dependencias. |
| `Support/` | Utilidades y representación de recursos. |

Actualmente, `RentalUseCase` y `ReturnUseCase` utilizan `RentalPort`, implementado por `DatabaseRentalAdapter`.

La separación mediante puertos y adaptadores debe extenderse progresivamente a los demás módulos que todavía realizan consultas directas desde los controladores.

**Verificación:** revisión de las dependencias entre capas y de los componentes descritos en [architecture.md](architecture.md).

## Artículo XV — Composición e inyección de dependencias

Los casos de uso deben recibir sus dependencias mediante contratos, evitando depender directamente de implementaciones concretas de infraestructura.

La asociación entre un puerto y su adaptador debe centralizarse en `api/app/Providers/AppServiceProvider.php`.

El contrato `RentalPort` se vincula con `DatabaseRentalAdapter` mediante el contenedor de servicios de Laravel.

Los nuevos puertos y adaptadores deben seguir este mecanismo de composición.

**Verificación:** revisión de `AppServiceProvider.php`, los constructores de los casos de uso y las vinculaciones registradas en el contenedor de servicios.

## Artículo XVI — Principios SOLID

La implementación debe respetar los principios SOLID para favorecer el mantenimiento, la extensión y la verificación del sistema.

| Principio | Aplicación | Verificación |
|---|---|---|
| SRP — Responsabilidad única | Cada clase debe tener una responsabilidad definida. | Revisar que los casos de uso y controladores no acumulen responsabilidades ajenas. |
| OCP — Abierto/cerrado | Los mecanismos de infraestructura deben poder sustituirse sin modificar innecesariamente las reglas de negocio. | Revisar la independencia entre contratos e implementaciones. |
| LSP — Sustitución de Liskov | Las implementaciones de un puerto deben conservar el comportamiento definido por su contrato. | Comprobar las expectativas de los contratos mediante pruebas. |
| ISP — Segregación de interfaces | Los puertos deben declarar únicamente las operaciones necesarias para sus consumidores. | Revisar que no existan dependencias hacia métodos innecesarios. |
| DIP — Inversión de dependencias | Los casos de uso deben depender de abstracciones y no de mecanismos concretos de persistencia. | Revisar los puertos y la inyección de dependencias. |

La aplicación de estos principios debe verificarse sobre el código implementado.

Las mejoras arquitectónicas pendientes no deben presentarse como funcionalidades terminadas.

## Artículo XVII — Propiedad del esquema de datos

El esquema de la base de datos debe administrarse mediante las migraciones de Laravel ubicadas en `api/database/migrations/`.

Las migraciones son responsables de definir:

- Tablas y columnas.
- Claves primarias y foráneas.
- Restricciones de integridad.
- Índices.
- Categorías iniciales del sistema.

Docker Compose debe proporcionar el motor PostgreSQL y los servicios necesarios para ejecutar el producto.

No deben existir definiciones alternativas del esquema que generen inconsistencias con las migraciones.

Cuando exista una diferencia entre la documentación y el esquema implementado, debe corregirse la inconsistencia y actualizarse la documentación correspondiente.

**Verificación:** revisión de `api/database/migrations/`, `infra/docker-compose.yml`, [data-model.md](data-model.md) y [ADR-001](adr/ADR-001.md).

## Artículo XVIII — Integridad de la persistencia

Las reglas de integridad que puedan expresarse mediante restricciones de PostgreSQL deben protegerse también en la base de datos.

La persistencia debe garantizar, como mínimo:

- Existencia de claves primarias y foráneas.
- Unicidad de los documentos de los clientes.
- Unicidad de los nombres de usuario.
- Unicidad de las referencias de los trajes activos.
- Cantidad total de unidades mayor o igual a uno.
- Disponibilidad entre cero y el total de unidades.
- Roles válidos para los operadores.
- Ausencia de trajes repetidos dentro de un mismo alquiler.

Las reglas que involucren varias operaciones o registros deben protegerse mediante la lógica de negocio y las transacciones correspondientes.

**Verificación:** revisión de las migraciones, restricciones `CHECK`, restricciones `UNIQUE`, índices, claves foráneas y pruebas de integración.

## Artículo XIX — Estados derivados

El estado de un alquiler debe calcularse a partir de sus líneas, las fechas límite y las devoluciones registradas.

Los estados definidos son:

- `open`: alquiler con líneas pendientes y sin vencimientos.
- `overdue`: alquiler con al menos una línea vencida sin devolver.
- `closed`: alquiler con todas sus líneas devueltas.

El estado no debe almacenarse de forma redundante en una columna independiente.

La cantidad de trajes pendientes de devolución de un cliente también debe calcularse a partir de las operaciones registradas.

**Verificación:** `RentalStatusTest.php`, `RentalRules::status()`, revisión de `Presenters.php` y del esquema descrito en [data-model.md](data-model.md).

## Artículo XX — Seguridad y protección de secretos

Las contraseñas deben almacenarse mediante hash seguro y nunca en texto plano.

La autenticación debe realizarse mediante tokens JWT cuya firma y expiración sean verificadas por el backend.

Las operaciones protegidas deben comprobar los permisos correspondientes a los roles `admin` y `advisor`.

Las credenciales, contraseñas, claves de aplicación y secretos JWT deben administrarse mediante variables de entorno.

No deben almacenarse secretos reales en el repositorio, incluirse en registros de ejecución ni exponerse en las respuestas de la API.

Los archivos `.env.example` deben contener únicamente ejemplos de configuración, sin credenciales reales.

Los errores HTTP deben conservar una estructura uniforme mediante los campos `code`, `message` y `details`, evitando exponer información interna sensible.

**Verificación:** `AuthInvalidTest.php`, `AuthRequiredTest.php`, `RoleForbiddenTest.php`, revisión de `JwtToken.php`, configuración de excepciones, archivos `.gitignore` y respuestas de autenticación.

Las comprobaciones automatizadas específicas de exposición de secretos y contraseñas deberán ampliarse cuando corresponda.

## Artículo XXI — Verificación y evidencia

Una funcionalidad no debe considerarse completamente verificada únicamente porque su código haya sido implementado.

Cada requisito debe contar con un mecanismo de comprobación apropiado:

- Pruebas unitarias para las reglas de negocio.
- Pruebas de integración para la API y la persistencia.
- Pruebas de concurrencia para las operaciones simultáneas.
- Pruebas de rendimiento para la búsqueda del catálogo.
- Verificación funcional de la interfaz.
- Evidencias de ejecución y resultados.
- Trazabilidad entre requisitos, tareas e implementación.

El requisito de rendimiento debe comprobarse con un catálogo de 5.000 trajes y tiempos de respuesta inferiores a 300 ms, conforme a la especificación.

Los resultados deben corresponder a ejecuciones reales. Las verificaciones no realizadas deben mantenerse identificadas como pendientes.

**Verificación:** revisión de [tasks.md](tasks.md), [traceability.md](traceability.md), [testing/README.md](testing/README.md) y ejecución de las herramientas de comprobación correspondientes.
