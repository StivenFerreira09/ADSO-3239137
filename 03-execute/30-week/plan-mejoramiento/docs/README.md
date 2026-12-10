# Documentación — Costumes

## 1. Descripción general

Esta carpeta reúne la documentación técnica y funcional de Costumes, una aplicación para la gestión de trajes, clientes, alquileres y devoluciones.

El proyecto está desarrollado con las siguientes tecnologías:

| Componente | Tecnología |
|---|---|
| Frontend | React 19 + Vite 6 |
| Backend | PHP 8.3 + Laravel 12 |
| Base de datos | PostgreSQL 16 |
| Infraestructura | Docker Compose |
| Página pública | HTML, CSS y Nginx |
| Autenticación | JWT |

## 2. Documentación disponible

Los documentos se encuentran organizados de acuerdo con su propósito:

| Documento | Descripción |
|---|---|
| [constitution.md](constitution.md) | Principios obligatorios, reglas de negocio, arquitectura, seguridad y convenciones del proyecto. |
| [spec.md](spec.md) | Especificación funcional, historias de usuario y requisitos del sistema. |
| [data-model.md](data-model.md) | Modelo de datos, entidades, relaciones y restricciones de la base de datos. |
| [tasks.md](tasks.md) | Relación de las tareas de implementación y sus verificaciones. |
| [traceability.md](traceability.md) | Matriz que relaciona requisitos, tareas, implementación y pruebas. |
| [architecture.md](architecture.md) | Organización de los componentes y estructura arquitectónica del sistema. |
| [architecture-overview.md](architecture-overview.md) | Visión panorámica del sistema y diagramas de sus componentes. |
| [api-contract.md](api-contract.md) | Endpoints, métodos HTTP, parámetros, respuestas y códigos de error. |
| [plan.md](plan.md) | Plan de mejoramiento y actividades relacionadas con el desarrollo. |
| [testing/README.md](testing/README.md) | Registro de pruebas ejecutadas y evidencias obtenidas. |

## 3. Orden recomendado de consulta

Para comprender el proyecto de manera organizada, se recomienda seguir este orden:

1. **Especificación:** conocer las funcionalidades y los requisitos que debe cumplir Costumes.
2. **Modelo de datos:** comprender cómo se organiza y relaciona la información.
3. **Arquitectura:** identificar los componentes y la comunicación entre ellos.
4. **Contrato HTTP:** conocer cómo se comunica el frontend con el backend.
5. **Tareas:** revisar cómo se organizó la implementación.
6. **Trazabilidad:** identificar la relación entre los requisitos y sus verificaciones.
7. **Pruebas:** consultar los resultados y las evidencias registradas.
8. **Plan:** revisar las actividades y acciones de mejoramiento.

## 4. Documentación complementaria

Además de los documentos de esta carpeta, el repositorio contiene información específica de cada componente:

| Ubicación | Contenido |
|---|---|
| [api/](../api/) | Código fuente del backend, rutas, migraciones y pruebas automatizadas. |
| [app/](../app/) | Aplicación frontend desarrollada con React y Vite. |
| [infra/README.md](../infra/README.md) | Configuración y ejecución de los servicios mediante Docker Compose. |
| [tool/README.md](../tool/README.md) | Herramientas de sembrado de datos, concurrencia y rendimiento. |
| [page/](../page/) | Página pública estática del producto. |

## 5. Consideraciones

- La documentación describe la implementación y los requisitos del proyecto.
- Los resultados de pruebas corresponden a las ejecuciones registradas en sus respectivas evidencias.
- Los documentos deben mantenerse alineados con los cambios realizados en el código.
- Las funcionalidades, rutas y reglas de negocio deben corresponder a la implementación existente.
- Las diferencias o aspectos pendientes de verificación se identifican expresamente, sin asumir que están resueltos.

## 6. Mantenimiento

Cuando se modifique una funcionalidad, una ruta de la API, el modelo de datos o la infraestructura, se debe revisar el documento relacionado y actualizarlo para conservar la coherencia entre el código y la documentación.

## 7. Actualización del plan de mejoramiento

El proyecto incorpora mejoras en las convenciones de idioma, la organización modular del frontend, la separación de responsabilidades del backend y los mecanismos de verificación.

La constitución establece los principios que orientan estas modificaciones.

Las evidencias originales se conservan como antecedentes de ejecución. Las comprobaciones posteriores a la reorganización del código permanecen pendientes hasta disponer de resultados reales.

Consultar la matriz de trazabilidad para identificar las mejoras y su estado de verificación.
