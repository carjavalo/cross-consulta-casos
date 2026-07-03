# Ficha de Caso — Mapeo de campos UI ↔ Base de Datos

Vista: **FeCrCmdDefaultFichaSegOrd** (Ficha de seguimiento)
Plugin que arma el HTML: `ASAP/applications/cross300/web/plugins/function.viewseguimiento.php`
Etiquetas: `ASAP/applications/cross300/config/language/es/es.fichaord.php`

---

## SECCIÓN 1 — Ficha de Caso (cabecera principal)

Origen: `getByIdOrden()` + `getByIdOrdenempresajoin()` + `getByOrdenOrdenempresa()` + `getReqByGrupoInteres()`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Número de Caso | `ordenumeros` | `orden` |
| Fecha de registro | `ordefecregd` | `orden` |
| Fecha de digitación | `ordefecingd` | `orden` |
| Fecha de vencimiento | `ordefecvend` | `orden` |
| Fecha de finalización | `ordefecfinad` | `orden` |
| Fecha de entrega | `ordefecentn` | `orden` |
| Estado actual | `ordeestaacs` | `orden` |
| Estado anterior | `ordeestaans` | `orden` |
| Observaciones | `ordeobservs` | `orden` |
| Proceso | `proccodigos` / `procnombres` | `orden` ↔ `proceso` |
| Tipo de Caso | `tiorcodigos` / `tiornombres` | `ordenempresa` ↔ `tipoorden` |
| Clasificación | `evencodigos` / `evennombres` | `ordenempresa` ↔ `evento` |
| Subclasificación | `causcodigos` / `causnombres` | `ordenempresa` ↔ `causa` |
| Medio recepción | `merenombres` | `ordenempresa` ↔ `mediorecepcion` |
| Prioridad | `priocodigos` / `prionombres` | `ordenempresa` ↔ `prioridad` |
| Localización | `locacodigos` / `locanombres` | `ordenempresa` ↔ `localidad` |
| Area causante | `ordesitiejes` | `ordenempresa` |
| Acudiente/reclamante | `contidentis` (+ nombre del contacto) | `contacto` |
| Cliente | `cliecodigos` / `clienombres` | `cliente` |
| Persona/Entidad denunciada | `infrcodigos` | `infractor` |
| Calificación Prospecto | `oremradicas` | `ordenempresa` |
| Número de Caso asociado (encadena seguimientos) | `oremnumsegs` | `ordenempresa` |
| Grupo de interés | `grincodigos` | `grupointeres` (vía `getReqByGrupoInteres`) |

---

## SECCIÓN 2 — Datos del Paciente (Información Específica)

Origen: `getByIdOrdenempresajoin()` (join con `paciente` / `ipsempresa` / `seguridadsocial`)

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Paciente *(incluye id + nombre + Tel/Cel)* | `paciindentis` (+ nombres, `pacitelefons`, `pacicelulas`) | `paciente` |
| Número de Historia clínica | `pacihisclis` | `paciente` |
| Seguridad social | `sesocodigos` (+ nombre) | `seguridadsocial` |
| Condición del usuario | `couscodigos` (+ nombre) | `condicionusuario` |
| Emp. aseguradora de salud | `ipsecodigos` / `ipscodigos` | `ipsempresa` / `empresa` |
| U.E.S Involucrada | `uesinv` | `ordenempresa` (extendido) |
| Tipo de examen | `tiexcodigos` | `tipoexamen` |
| Valor de procedimiento | `valproc` | `ordenempresa` (extendido) |
| Diagnóstico | `diagnostico` | `ordenempresa` (extendido) |

---

## SECCIÓN 3 — Datos adicionales dinámicos (por proceso)

Origen: `DimensionManager` → tabla temporal materializada por proceso → `getDataFichaAdicional()`

> Son campos **definidos por configuración** (catálogo `proceso/dimensiones`). Cambian según el `proccodigos` del caso. Las etiquetas vienen de la tabla `dimensiondetalle` (`dedinombres`, `dediformatos`). En ELOGIO no aparecen; en PQR de queja típicamente incluyen campos extra de descripción.

---

## SECCIÓN 4 — Anexos del caso

Origen: `Anexos::getByAnexos_fkey($ordenumeros)`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Anexos → Archivos | `anexnombarch` (link a `data/anexos/{ordenumeros}__{anexnombarch}`) | `anexos` |

---

## SECCIÓN 5 — Tarea (por cada tarea/acta del caso)

Origen: `SqlExtended::getActas($ordenumeros)`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Tarea | `tarecodigos` / `tarenombres` | `acta` ↔ `tarea` |
| Estado | `esaccodigos` / `esacnombres` *(o `actaestacts`)* | `acta` ↔ `estadoaccion` |
| Fecha de ingreso | `actafechingn` | `acta` |
| Fecha de inicio | `actafechinin` | `acta` |
| Fecha de vencimiento | `actafechvenn` | `acta` |
| Código de usuario | `usuacodigos` | `acta` ↔ `usuario` |
| Dependencia | `orgacodigos` / `organombres` | `acta` ↔ `organizacion` |
| Número de la tarea (interno) | `actacodigos` | `acta` |

---

## SECCIÓN 6 — Transferencias de la tarea

Origen: `SqlExtended::getTranfertarea($actacodigos)`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Dependencia | `organombres` | `transfertarea` ↔ `organizacion` |
| Fecha de registro | `trtafechan` | `transfertarea` |
| Fecha de ingreso | `trtafecingn` | `transfertarea` |
| Observaciones | `trtaobservas` | `transfertarea` |

---

## SECCIÓN 7 — Atenciones (de cada tarea)

Origen: `SqlExtended::getListActaempresa($actacodigos)`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Número | `acemnumeros` | `actaempresa` |
| Estado | `esaccodigos` / `esacnombres` | `actaempresa` ↔ `estadoaccion` |
| Registro | `acemfeccren` | `actaempresa` |
| Atención (fecha) | `acemfecaten` | `actaempresa` |
| Hora inicial | `acemhorainn` | `actaempresa` |
| Hora final | `acemhorafin` | `actaempresa` |
| Personal | `acemusuars` *(lista: `persidentifs`, `persnombres`, `persapell1s`, `persapell2s`, `persrespons`)* | `actaempresa_personal` ↔ `personal` |
| Observaciones | `acemobservas` | `actaempresa` |
| Expediente | `acemnomexpes` | `actaempresa` |
| Número (expediente) | `acemnumexpes` | `actaempresa` |
| Apertura | `acemaperturs` | `actaempresa` |
| Radicación | `acemradicas` | `actaempresa` |

---

## SECCIÓN 8 — Actividades (de cada atención)

Origen: `SqlExtended::getActiviactaByAcem($acemnumeros)`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Código | `acticodigos` | `actividadacta` ↔ `actividad` |
| Actividad | `actinombres` | `actividad` |

---

## SECCIÓN 9 — Anexos de la atención

Origen: `Archivos::getDescArchivo('atencion', $acemnumeros)`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Anexos de la atención → Archivos | `archnombres` (link descarga por `archcodigon`) | `archivos` |

---

## SECCIÓN 10 — Compromisos (solo en `viewfichaord`, no en `viewseguimiento`)

Origen: `SqlExtended::getAcemcompromiByAcem($acemnumeros)`

| Etiqueta en pantalla | Campo BD | Tabla |
|---|---|---|
| Compromiso | `compcodigos` / `compdescris` | `compromisoacta` ↔ `compromiso` |
| Código | `compcodigo` | `compromiso` |
| Fecha de vencimiento | `accofecrevn` | `accioncompromiso` |
| Estado | `accoactivas` | `accioncompromiso` |

---

## Encadenamiento de seguimientos

Al final del bucle, si `ordenempresa.oremnumsegs` no es nulo, el sistema vuelve a ejecutar todo lo anterior con ese nuevo número de caso. Así se pintan los seguimientos en cadena en la misma ventana.

---

## Tablas necesarias para el proyecto público

Las **9 tablas principales** que debes consultar:

```
orden                  → datos del caso
ordenempresa           → datos extendidos (paciente, clasif, prioridad, etc.)
paciente               → datos del paciente
contacto               → acudiente/reclamante
empresa / ipsempresa   → EPS
anexos                 → archivos del caso
acta                   → tareas
actaempresa            → atenciones
actividad / actividadacta → actividades de cada atención
archivos               → anexos de la atención (opcional)
transfertarea          → transferencias (opcional)
```

Más sus catálogos de lookup: `tipoorden`, `evento`, `causa`, `prioridad`, `localidad`, `mediorecepcion`, `seguridadsocial`, `condicionusuario`, `estadoaccion`, `tarea`, `organizacion`, `proceso`, `grupointeres`.

---

## Campos sensibles que deben ocultarse/enmascararse en la versión pública

- `paciindentis`, `pacihisclis`, `pacitelefons`, `pacicelulas`
- `contidentis`
- `acemusuars` (datos del personal interno)
- `persidentifs`
