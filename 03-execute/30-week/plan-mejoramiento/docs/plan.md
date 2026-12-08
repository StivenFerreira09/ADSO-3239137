# Plan de implementación --- Costumes

## 1. Objetivo

Desarrollar y validar Costumes, un sistema de alquiler de trajes y
disfraces, manteniendo la implementación dentro del alcance de la
especificación.

## 2. Componentes del proyecto

El proyecto se organiza en seis componentes:

-   `docs/`: documentación y especificación.
-   `api/`: backend en PHP con Laravel.
-   `app/`: frontend en React.
-   `page/`: sitio público estático para presentar el producto.
-   `infra/`: contenedores y base de datos.
-   `tool/`: sembrador de datos mediante la API.

## 3. Fases de implementación

### Fase 1 --- Documentación

Construir la especificación del proyecto mediante:

-   `constitution.md`
-   `spec.md`
-   `plan.md`
-   `architecture.md`
-   `data-model.md`
-   `api-contract.md`
-   `tasks.md`
-   Al menos tres ADR.

### Fase 2 --- Backend

Desarrollar el backend utilizando PHP con Laravel e implementar las
operaciones necesarias para cumplir las historias de usuario, reglas de
negocio y contrato de la API.

### Fase 3 --- Frontend

Desarrollar el frontend en React e integrarlo con la API.

Los mensajes presentados al usuario deben estar en español y los
identificadores del código deben estar en inglés.

### Fase 4 --- Sitio público

Construir un sitio público estático que presente el producto Costumes.

### Fase 5 --- Infraestructura

Configurar los contenedores y la base de datos para que el proyecto
pueda levantarse con un solo comando.

### Fase 6 --- Sembrado de datos

Implementar el sembrador de datos mediante la API.

La migración de Laravel crea las cinco categorías iniciales; el
sembrador verifica su existencia y carga trajes, clientes y alquileres
mediante la API. Las categorías son:

1.  Gala.
2.  Folclor.
3.  Teatro.
4.  Infantiles.
5.  Temporada.

### Fase 7 --- Pruebas

Implementar las pruebas automatizadas correspondientes a las tareas y
reglas del sistema.

El proyecto debe contar con al menos 15 archivos de pruebas
automatizadas.

También debe comprobarse el escenario de concurrencia en el que dos
operadores intentan entregar simultáneamente la última unidad
disponible.

### Fase 8 --- Verificación

Antes de la entrega se debe comprobar:

-   Congruencia entre especificación e implementación.
-   Cumplimiento de las reglas de negocio.
-   Funcionamiento de los endpoints.
-   Funcionamiento del frontend.
-   Funcionamiento del sitio público.
-   Inicio de los contenedores con un solo comando.
-   Sembrado de datos mediante la API.
-   Ejecución de las pruebas automatizadas.
-   Ausencia de funciones fuera del `spec`.

## 4. Correspondencia entre fases y tareas

  ---------------------------------------------------------------------------------
  Fase                    Tareas relacionadas     Entregables o verificación
  ----------------------- ----------------------- ---------------------------------
  Documentación           Transversal a T01--T23  [Índice documental](README.md),
                                                  [especificación](spec.md) y
                                                  [decisiones ADR](adr/)

  Backend                 T01--T19                API, migración, reglas y
                                                  operaciones

  Frontend                T20                     `app/` y consumo de API

  Sitio público           T21                     `page/`; CP-13

  Infraestructura         T22                     `infra/`, `api/Dockerfile`; CP-01
                                                  y CP-02

  Sembrado                T22                     `tool/seed.py`; CP-04

  Pruebas                 T23 y verificaciones de Suite PHPUnit y herramientas;
                          T01--T22                CP-03, CP-11 y CP-15

  Verificación            Transversal a T01--T23  [Tareas](tasks.md),
                                                  [trazabilidad](traceability.md) y
                                                  [evidencias](testing/README.md)
  ---------------------------------------------------------------------------------

## 5. Criterios de cierre y alcance

La revisión de producto debe considerar las 10 historias de usuario, las
6 reglas de negocio, los 5 requisitos no funcionales y las convenciones
de UTC e idioma; las 23 tareas; el contrato de API; y al menos 15
archivos de pruebas automatizadas. La documentación describe el producto
y debe mantenerse congruente con el código. Los resultados registrados
están en `testing/README.md`; no se declaran nuevas pruebas ni se
incorporan funcionalidades adicionales por modificar estos documentos.
Las diferencias de roles identificadas entre la especificación y la
autorización real se consignan en `traceability.md` para su revisión.
