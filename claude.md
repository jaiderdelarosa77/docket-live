# Sistema de captura de puntos de sala — Consejo Seccional de la Judicatura de Bogotá

## 1. Contexto y objetivo

Actualmente, cada semana los despachos del Consejo Seccional de la Judicatura de Bogotá
diligencian sus "puntos de sala" en un único documento Word compartido en Teams. Este
documento no es lineal (su estructura depende de secciones fijas con contenido variable
por despacho) y ha presentado pérdida recurrente de información: personal nuevo, no
familiarizado con archivos compartidos, borra accidentalmente contenido de otros
despachos al seleccionar de más (agravado por tablas muy grandes pegadas en el
documento e internet inestable).

Se probó restringir la edición por zonas dentro del propio Word (permisos por usuario
mediante IRM/Information Rights Management). Funciona, pero es frágil de configurar,
deshabilita el autoguardado, y genera conflictos de versión frecuentes cuando varias
personas editan a la vez.

**Objetivo:** reemplazar el documento Word compartido por una aplicación web propia de
captura, donde cada despacho edita únicamente su contenido, con concurrencia manejada a
nivel de campo individual (no de documento completo), y que genere automáticamente el
Word final de sala a partir de lo capturado.

## 2. Alcance de esta fase (piloto)

**Construir solo estas 4 secciones representativas**, no las 51 secciones del documento
real. El objetivo del piloto es validar la arquitectura (tipos de contenido, concurrencia,
ciclo semanal) antes de replicar el resto.

| Sección | Título | Tipo de contenido |
|---|---|---|
| C.1 | Comunicaciones | Texto enriquecido, puntos variables |
| C.1.2 | Despachos pendientes SIERJU | Tabla pequeña de columnas fijas, filas dinámicas |
| E.1 | Solicitudes de traslado | Texto enriquecido, puntos variables (incluye caso de sección vacía) |
| F.16 | Vigilancias judiciales | Tabla de registros repetitivos, filas dinámicas (volumen alto) |

**Despachos del piloto:**
- Despacho 01 — Consejero Andrés Mejía
- Despacho 02 — Presidencia, José Eudoro Narváez
- Despacho 03 — Consejera Diana Alexandra Castañeda

## 3. Fuera de alcance (explícitamente, para esta fase)

- Las 47 secciones restantes del documento real.
- Integración real con la tabla de usuarios del sistema de gestión existente (para el
  piloto, usar una tabla de usuarios propia y simple; dejar el punto de integración
  identificado pero no implementado).
- Notificaciones por correo o Teams.
- Roles de aprobación/firma antes de generar el Word final.
- Diseño visual definitivo (Bootstrap por defecto es suficiente para el piloto).

## 4. Stack técnico

- **Backend:** Laravel (PHP), gratuito, sin costo de licencia.
- **Base de datos:** MariaDB.
- **Frontend:** Tailwind CSS + Flowbite (componentes) + JavaScript nativo (Fetch API
  para AJAX). *(Cambio de decisión respecto a la versión original de este documento,
  que mencionaba Bootstrap: se optó por Tailwind + Flowbite porque de todas formas se
  usa Vite en el proyecto por TipTap, así que el argumento de "evitar Node" ya no
  aplicaba, y Flowbite da componentes ya armados con mejor resultado estético.)*
- **Editor de texto enriquecido:** TipTap (soporta negrita, cursiva, imágenes pegadas y
  tablas dentro del contenido).
- **Generación del Word final:** proceso auxiliar en Python con `python-docx`, invocado
  desde Laravel (`exec`/`shell_exec` o cola de trabajos) cuando se solicita generar el
  documento de sala.
- **Tiempo real:** Laravel Reverb (servidor de WebSockets oficial de Laravel, gratuito y
  de código abierto) para difundir cambios en vivo a todos los usuarios conectados a una
  misma sesión — sin necesidad de un framework de frontend (React/Vue); el JavaScript
  nativo (Laravel Echo + pusher-js, que hablan el protocolo de Reverb) escucha los
  eventos y actualiza el DOM correspondiente.

  Implementado con alcance deliberadamente acotado para el piloto: los bloqueos y
  liberaciones (caso de uso 9) sí se reflejan en vivo sobre el DOM (es seguro, nunca
  sobrescriben texto). Los guardados/eliminaciones/reordenamientos de puntos y filas
  de OTROS despachos, en cambio, solo disparan un aviso ("hay cambios nuevos —
  Actualizar") en el formulario de captura en vez de tocar el DOM automáticamente,
  para no arriesgarse a borrar texto sin guardar que el usuario esté escribiendo en
  otro punto de la misma sección. La vista de sala (100% solo lectura) sí se
  autorrecarga sola al detectar cualquier cambio, que es donde más valor tiene
  ("pensada para proyectarse... durante la reunión").

  Nota operativa para el despliegue: `php artisan reverb:start` debe correr como
  proceso persistente en el servidor (igual que el `schedule:run` del ciclo semanal),
  vía un supervisor de procesos (Supervisor en Linux, NSSM o Tarea Programada en modo
  "run whether user is logged in" en Windows) — no arranca solo con `php artisan serve`.
- **Autenticación:** sesiones nativas de Laravel (Sanctum) sobre una tabla de usuarios
  simple para el piloto; diseñar pensando en que más adelante se pueda validar contra la
  tabla de usuarios del sistema de gestión existente (PHP, hash con sal).
- **Administración de base de datos:** phpMyAdmin, como herramienta de inspección y
  mantenimiento directo de las tablas de MariaDB durante el desarrollo y para tareas
  puntuales (revisar datos, liberar un bloqueo atascado a mano). No sustituye al panel
  de administrador de la aplicación (sección 6, caso de uso 12), que valida reglas de
  negocio; phpMyAdmin es de uso técnico, no operativo diario.

## 5. Modelo de datos

```
Sesion
  - id
  - fecha_sala (date)
  - estado (enum: 'abierta', 'cerrada')
  - timestamps

Despacho
  - id
  - nombre
  - codigo

Seccion   -- catálogo fijo, no cambia semana a semana
  - id
  - codigo         (ej. "C.1", "E.1", "F.16")
  - titulo         (ej. "GESTIÓN JUZGADOS CIVILES")
  - tipo_contenido (enum: 'texto_enriquecido', 'tabla_sierju', 'tabla_vigilancias')
  - orden

Punto     -- unidad variable dentro de una sección, para una sesión y un despacho
  - id
  - sesion_id (FK)
  - seccion_id (FK)
  - despacho_id (FK)
  - numero_orden      (genera C.1.1, C.1.2... dentro de esa sección/despacho/sesión —
                       CONFIRMADO: la numeración se reinicia por despacho, es decir,
                       dos despachos distintos pueden mostrar ambos "C.1.1" en la misma
                       sección; se distinguen visualmente por el color de despacho)
  - contenido_html (text, nullable -- solo si tipo_contenido = texto_enriquecido)
  - version (integer)              -- control de concurrencia optimista
  - bloqueado_por (FK usuarios, nullable)
  - bloqueado_hasta (timestamp, nullable)
  - creado_por, actualizado_por (FK usuarios)
  - timestamps

PuntoFila  -- filas dinámicas para puntos de tipo tabla (vigilancias, SIERJU)
  - id
  - punto_id (FK)
  - despacho_id (FK, obligatorio)  -- dueño real de la fila; ver nota abajo
  - datos (json)   -- columnas variables según seccion.tipo_contenido
  - orden

  CONFIRMADO — el patrón de contenedor difiere según la sección de tipo tabla:

  - F.16 (tabla_vigilancias): un Punto contenedor POR DESPACHO por sesión/sección
    (despacho_id obligatorio en Punto), del cual cuelgan sus PuntoFila. Volumen alto,
    aislamiento total entre despachos.

  - C.1.2 (tabla_sierju): la tabla es COMPARTIDA entre los tres despachos — en el
    documento real es una sola tabla con una columna "Despachos" que identifica al
    dueño de cada fila, no tres tablas separadas. Por eso existe un ÚNICO Punto
    contenedor por sesión para TODA la sección (despacho_id NULL en ese Punto), y cada
    PuntoFila trae su propio despacho_id para saber quién la aportó y poder validar
    permisos de edición/eliminación por fila (un despacho no puede tocar la fila de
    otro).

  El bloqueo optimista (version, bloqueado_por) opera a nivel del Punto contenedor
  completo. Implicación para C.1.2: como el contenedor es compartido, un bloqueo
  activo ahí afecta a los tres despachos a la vez (no solo a quien edita), a
  diferencia de F.16 donde el bloqueo es por despacho. Aceptado como tradeoff dado
  el volumen bajo esperado en SIERJU.

  Columnas JSON reales de `datos` (verificadas contra el documento Word original):

  tipo_contenido = 'tabla_sierju' (C.1.2):
    - nombre_despacho   (texto largo)
    - cargo_creado      (texto)
    - despachos         (texto corto, ej. "01- Dra. NMA")

  tipo_contenido = 'tabla_vigilancias' (F.16), dos bloques por registro:
    Datos del proceso:
      - radicado            (texto corto)
      - fecha_radicado      (fecha)
      - oficiosa_de_parte   (selección: "Oficiosa" / "De parte")
      - no_proceso          (texto corto)
      - juzgado_vigilado    (texto largo)
    Decisión (campo separado, se muestra después de los datos del proceso):
      - decision            (texto largo, incluye numerales tipo "PRIMERO:... SEGUNDO:...")
    Pendiente/fuera de alcance del piloto: el documento original trae una imagen
    adjunta por vigilancia antes de la tabla de datos; no se incluye en el piloto
    (posible campo futuro `imagen_url`).

Usuario (tabla propia y simple para el piloto)
  - id
  - nombre
  - correo
  - password_hash
  - rol (enum: 'despacho', 'admin')
  - despacho_id (FK, nullable si es rol transversal o admin)
```

## 6. Requerimientos funcionales (casos de uso)

1. **Login:** el usuario ingresa con correo/contraseña y accede solo a los despachos que
   tiene asignados.
2. **Ver sesión activa:** al entrar, el usuario ve la sesión `abierta` actual, con las 4
   secciones del piloto.
3. **Agregar punto en sección de texto enriquecido (C.1, E.1):** el usuario da clic en
   "Agregar punto", escribe con negrita/cursiva/imágenes/tablas usando TipTap, y guarda.
   El número de punto (C.1.1, C.1.2...) se asigna automáticamente.
4. **Eliminar punto:** el usuario elimina un punto propio; los números restantes se
   recalculan sin huecos.
5. **Reordenar puntos (arrastrar y soltar):** el usuario puede arrastrar un punto a otra
   posición dentro de su misma sección; al soltar, se actualiza `numero_orden` de todos
   los puntos afectados en una sola llamada AJAX, y la numeración visible (C.1.1, C.1.2...)
   se recalcula según el nuevo orden. Aplica también a las filas de tabla (`PuntoFila`).
6. **Sección sin puntos:** si una sección no tiene ningún punto para esa sesión, se
   muestra "Sin puntos para esta sesión" en vez de dejarla vacía sin explicación.
7. **Agregar fila en sección de tabla (C.1.2, F.16):** el usuario da clic en "Agregar
   fila", completa los campos de esa fila (columnas según el tipo de tabla) y guarda.
8. **Eliminar fila:** el usuario elimina una fila propia de una tabla.
9. **Edición concurrente del mismo punto:**
   - Al abrir un punto para editar, el sistema marca `bloqueado_por` +
     `bloqueado_hasta` (ahora + 30s), refrescado por heartbeat AJAX cada pocos segundos.
   - Si otro usuario intenta editar el mismo punto mientras está bloqueado, ve un aviso
     ("Fulano está editando este punto ahora mismo") y el campo queda de solo lectura.
   - Si el bloqueo vence sin heartbeat (usuario cerró el navegador), el punto se libera
     automáticamente.
   - Al guardar, si la `version` enviada no coincide con la actual en base de datos
     (alguien más guardó antes), el sistema rechaza el guardado con conflicto y muestra
     ambas versiones para que el usuario decida, en vez de sobrescribir.
10. **Ciclo semanal automático:**
   - Un comando programado de Laravel (`schedule`) corre una vez por semana: marca la
     sesión actual como `cerrada` y crea la sesión siguiente en estado `abierta`.
   - Las sesiones `cerradas` son navegables en modo solo lectura (histórico); el backend
     rechaza cualquier intento de escritura sobre una sesión cerrada, no solo la interfaz.
11. **Generar Word de sala:** un botón dispara la generación del documento Word final a
    partir del contenido de la sesión activa (o cualquier sesión histórica), respetando
    el formato enriquecido, tablas e imágenes.
12. **Panel de administrador** (solo usuarios con `rol = 'admin'`):
    - CRUD del catálogo de secciones (título, tipo de contenido, orden).
    - CRUD de despachos y usuarios (alta, edición, desactivación, asignación de rol).
    - Ver todas las sesiones (activas e históricas) en un listado único.
    - Forzar el cierre de la sesión activa o reabrir una sesión cerrada por error,
      fuera del ciclo automático programado.
    - Liberar manualmente el bloqueo de un punto (`bloqueado_por` /
      `bloqueado_hasta`) si quedó atascado.
    - Ver historial/auditoría de quién creó o modificó cada punto y cuándo
      (`creado_por`, `actualizado_por`, timestamps ya existentes en el modelo).
13. **Vista de sala (modo presentación, solo lectura):** pantalla separada del
    formulario de captura, pensada para proyectarse o compartirse en pantalla durante
    la reunión semanal por Teams de los tres magistrados. Muestra el contenido ya
    escrito de la sesión activa con buen formato de lectura (sin botones de agregar/
    eliminar/editar), navegación directa por sección (menú de saltos a C.1, E.1,
    F.16...), y mantiene el color distintivo por despacho que ya usa el documento Word
    actual (verde Presidencia, azul Mejía, naranja Castañeda) para dar continuidad
    visual. Incluye acceso al botón de "Generar Word de sala" para quien lo necesite
    después de la reunión.
14. **Actualizaciones en tiempo real (tipo Google Drive):** cuando un usuario guarda un
    punto o una fila, todos los demás usuarios viendo esa misma sesión (incluida la
    vista de sala) ven el cambio reflejado sin recargar la página, vía Laravel Reverb
    (WebSockets). Aplica también para reflejar en vivo cuándo un punto queda bloqueado
    o liberado (ver caso de uso 9).

## 7. Requerimientos no funcionales

- **Concurrencia:** bloqueo suave por punto (no por documento completo) + control de
  versión optimista como respaldo. Ver caso de uso 8.
- **Historial:** las sesiones cerradas son inmutables; se conservan indefinidamente para
  consulta.
- **Sin costo de licencia:** todas las tecnologías usadas deben ser gratuitas (Laravel,
  MariaDB, Bootstrap, TipTap, Python, python-docx cumplen esto).
- **Infraestructura:** debe poder desplegarse en el servidor Windows local existente o en
  el servidor Azure existente de la entidad (sin dependencias exóticas de hosting).
- **Seguridad de acceso:** cada despacho solo puede editar sus propios puntos y filas;
  el backend valida pertenencia en cada operación, no solo la interfaz.

## 8. Qué construir primero (orden sugerido para Claude Code)

1. Proyecto Laravel base + conexión a MariaDB.
2. Migraciones y modelos (sección 5).
3. Seeder con las 4 secciones piloto y los 3 despachos.
4. Login simple contra la tabla `Usuario` propia.
5. Vista de sesión activa con las 4 secciones (usar el layout ya validado en los mockups
   de esta conversación: tarjetas por sección, puntos numerados automáticamente).
6. CRUD de puntos (texto enriquecido) vía AJAX, con TipTap integrado.
7. CRUD de filas de tabla (SIERJU y vigilancias) vía AJAX.
8. Mecanismo de bloqueo por heartbeat + control de versión optimista.
9. Comando programado de ciclo semanal (cerrar sesión actual, abrir la siguiente).
10. Script Python auxiliar de generación de Word + endpoint Laravel que lo invoca.
11. Panel de administrador (rutas protegidas por `rol = 'admin'`): CRUD de secciones,
    despachos y usuarios; listado de sesiones; forzar cierre/reapertura de sesión;
    liberar bloqueos; vista de auditoría.
12. Vista de sala (modo presentación, solo lectura): pantalla separada del formulario
    de captura, con navegación por sección y color distintivo por despacho.
13. Integrar Laravel Reverb para difundir cambios en tiempo real (guardados de puntos/
    filas, bloqueos y liberaciones) a los usuarios conectados a la misma sesión,
    incluida la vista de sala.
