# Auditoría de idioma — Costumes (A05)

## 1. Propósito

Verificar el cumplimiento de las convenciones de idioma establecidas en la constitución del proyecto Costumes, en concordancia con el Informe 7 — Código en español de la evaluación técnica.

La revisión busca mantener una separación clara entre los elementos técnicos escritos en inglés y la información destinada al usuario final en español.

## 2. Alcance

La auditoría comprende los siguientes componentes:

| Componente | Elementos revisados |
|---|---|
| `api/` | Clases, métodos, variables, comentarios, rutas y pruebas automatizadas. |
| `app/` | Componentes React, funciones, variables, comentarios y cliente API. |
| `tool/` | Funciones, clases, comentarios, docstrings y mensajes técnicos. |
| `page/` | Identificadores HTML, referencias de navegación y estilos CSS. |

La documentación Markdown se conserva en español, respetando los nombres originales de los componentes técnicos.

## 3. Convenciones de idioma

| Elemento | Idioma establecido |
|---|---|
| Variables y constantes | Inglés |
| Funciones y métodos | Inglés |
| Clases e interfaces | Inglés |
| Comentarios técnicos | Inglés |
| Nombres de pruebas | Inglés |
| Tablas y columnas | Inglés |
| Rutas de la API | Inglés |
| Identificadores HTML y CSS | Inglés |
| Mensajes técnicos internos | Inglés |
| Textos de la interfaz | Español |
| Mensajes de validación al usuario | Español |
| Mensajes de negocio al usuario | Español |
| Datos de demostración | Español |
| Documentación del proyecto | Español |

## 4. Metodología

La revisión se realizó mediante comandos de Git Bash y búsquedas sobre los archivos versionados del repositorio.

El procedimiento comprendió:

1. Identificación de archivos de código fuente.
2. Inspección de comentarios y docstrings.
3. Búsqueda de posibles identificadores en español.
4. Revisión de mensajes técnicos.
5. Verificación de identificadores de navegación.
6. Revisión de los cambios mediante Git.
7. Comprobación del estado del repositorio.

Las coincidencias se analizaron según su contexto para evitar modificar textos destinados al usuario o identificadores válidos en inglés.

## 5. Correcciones realizadas

### 5.1. Backend

Se estandarizaron los mensajes técnicos internos en inglés y se incorporó documentación sobre los siguientes comportamientos:

- Restricción del reloj configurable en producción.
- Verificación del operador autenticado.
- Protección de los hashes de contraseñas.
- Conservación de información histórica.
- Consistencia de las unidades disponibles.

Se conservaron los mensajes de negocio destinados al usuario en español.

### 5.2. Frontend

Se incorporaron comentarios técnicos en inglés relacionados con:

- Centralización de solicitudes HTTP.
- Envío de formularios con archivos.
- Gestión de la sesión.
- Limpieza de credenciales.
- Solicitudes autenticadas.
- Carga concurrente de recursos.
- Actualización de datos.
- Liberación de recursos de imágenes.

Los textos visibles de las interfaces permanecen en español.

### 5.3. Página pública

Se corrigieron los identificadores técnicos de navegación:

| Identificador anterior | Identificador actualizado |
|---|---|
| `inicio` | `home` |
| `funciones` | `features` |
| `flujo` | `workflow` |
| `beneficios` | `benefits` |

Las referencias de navegación se actualizaron de manera correspondiente, conservando los textos visibles en español.

### 5.4. Herramientas Python

Se revisaron los siguientes archivos:

- `api_client.py`
- `benchmark.py`
- `check_concurrency.py`
- `seed.py`

Los mensajes técnicos y docstrings revisados utilizan el inglés.

Los datos de demostración destinados al usuario conservan el español.

### 5.5. Pruebas automatizadas

Se reemplazaron nombres genéricos como `test_evidence` y `test_business_rule` por identificadores descriptivos en inglés.

También se incorporaron pruebas destinadas a verificar los mensajes de validación en español.

Su ejecución funcional posterior al mejoramiento permanece pendiente.

## 6. Resultados de la auditoría final

Fecha de revisión: 10 de diciembre de 2026.

| Criterio | Resultado observado |
|---|---|
| Comentarios técnicos revisados | En inglés |
| Posibles identificadores en español | Sin coincidencias en la búsqueda realizada |
| Identificadores anteriores de navegación | Sin coincidencias |
| Identificadores actualizados de navegación | En inglés |
| Docstrings de Python revisados | En inglés |
| Mensajes técnicos de Python revisados | En inglés |
| Cambios locales pendientes al finalizar la auditoría | Ninguno |
| Correspondencia entre main y origin/main | Confirmada mediante las referencias locales de Git |

La auditoría final no modificó archivos del código fuente.

## 7. Trazabilidad de las correcciones

| Commit | Descripción |
|---|---|
| `848222c` | Mejoramiento de los nombres de pruebas automatizadas. |
| `d194be1` | Estandarización de identificadores de navegación. |
| `7f5c2ba` | Documentación del comportamiento técnico del backend en inglés. |
| `a268588` | Documentación del comportamiento técnico del frontend en inglés. |

Los cambios se encuentran registrados en el historial del repositorio.

## 8. Limitaciones de la auditoría

La revisión utiliza búsquedas de patrones y una inspección de los resultados obtenidos.

No constituye una reproducción exacta del algoritmo oficial de evaluación del Informe 7.

La ausencia de coincidencias no garantiza la detección de todos los posibles incumplimientos de idioma.

No se establece una nueva calificación ni un porcentaje oficial de cumplimiento sin una nueva evaluación del instructor.

Las pruebas funcionales posteriores a las modificaciones deben verificarse en un entorno de ejecución compatible.

## 9. Conclusión

Las correcciones realizadas fortalecen la consistencia de las convenciones de idioma del proyecto Costumes.

Los elementos técnicos revisados utilizan identificadores y comentarios en inglés, mientras que la información destinada al usuario final permanece en español.

La auditoría contribuye a la trazabilidad de las actividades de mejoramiento y proporciona una referencia documental para futuras revisiones del código.

## 10. Documentación relacionada

- [Constitución del proyecto](constitution.md).
- [Arquitectura del sistema](architecture.md).
- [Arquitectura panorámica](architecture-overview.md).
- [Matriz de trazabilidad](traceability.md).
- [Tareas del proyecto](tasks.md).
- [Pruebas y evidencias](testing/README.md).
