# Migración a Laravel API + React + shadcn/ui + Yjs/Hocuspocus

> **Cómo usar este documento**: si estás leyendo esto porque el usuario te pidió empezar el trabajo, tienes todo el contexto y las decisiones ya tomadas — no hace falta re-preguntar nada de lo que está aquí resuelto. Empieza por la Fase 0 salvo que el usuario diga lo contrario. Si algo en el repo actual no coincide con lo descrito abajo (código movido, renombrado, etc.), verifica contra el código real antes de asumir que este documento sigue vigente al pie de la letra.

## Contexto del proyecto

`docket-live` es un sistema de gestión de audiencias/sesiones judiciales para la Rama Judicial de Colombia (términos del dominio: "despachos", "secciones", "sesiones", "bloqueos", "auditoría", "puntos" de una sesión). **El software nunca ha salido a producción** — no hay usuarios reales que proteger durante la migración, lo cual simplifica todo el plan (no hace falta correr versiones en paralelo ni validar con usuarios en vivo antes de retirar código viejo).

## Stack actual (a reemplazar)

- **Backend**: Laravel (PHP), monolito clásico.
- **Frontend**: 28 vistas Blade (`resources/views/`: `auth/`, `layouts/`, `partials/`, `busqueda/`, `sesiones/`, `sala/`, `admin/{despachos,bloqueos,sesiones,secciones,auditoria,usuarios}/`) + JS vanilla sin framework, con `fetch()` manual (AJAX) y manipulación directa del DOM.
- **Archivos JS actuales** (`resources/js/`): `http.js` (cabeceras/CSRF, estado de guardado), `filas.js`, `confirmar.js` (modal casero), `app.js`, `bloqueo.js` (locking pesimista), `tiempo-real.js` (WebSocket), `puntos.js`, `generar-word.js` (exportación a Word), `editor-punto.js` (TipTap), `asistente.js`, `sala-presentacion.js`.
- **CSS**: Tailwind + Flowbite (Flowbite casi no se usa realmente — la UI está hecha a mano con utilidades Tailwind, paleta `stone`/`amber` personalizada).
- **Editor**: TipTap (`@tiptap/core` vanilla, sin wrapper de framework) con StarterKit recortado + Image + Table.
- **Tiempo real**: Laravel Reverb (self-hosted, protocolo Pusher, gratis) vía `tiempo-real.js`, canal privado `sesion.{id}`, eventos: `.punto.guardado`, `.punto.eliminado`, `.puntos.reordenados`, `.fila.guardada`, `.fila.eliminada`, `.filas.reordenadas`, `.punto.bloqueado`, `.punto.liberado`.
- **Locking actual**: `bloqueo.js` — pesimista, `POST/DELETE /puntos/{id}/bloqueo`, heartbeat cada 10s, expira a los 30s sin heartbeat. **Problema real reportado por el usuario**: la UX de "espera a que el otro usuario suelte" no se siente pulida para edición colaborativa.

## Decisiones de arquitectura ya tomadas (no re-discutir salvo que el usuario lo pida)

### Backend: se queda Laravel, se convierte en API pura
- No hay ningún mandato institucional que obligue a Java/C#/.NET (investigado: el Plan Estratégico de Transformación Digital 2021-2025 de la Rama Judicial, Acuerdo PCSJA20-11631, no especifica stack técnico).
- Auth vía **Laravel Sanctum en modo SPA** (cookies de sesión, mismo dominio raíz, sin JWT).
- Cada controlador pasa de `return view(...)` a devolver JSON tipado (Laravel API Resources).

### Frontend: React puro (Vite + React Router + TypeScript), NO Next.js, NO Angular
- **Por qué no Next.js**: su ventaja principal (Server Components consultando la DB directo) se pierde si Laravel ya es el dueño de la base de datos — terminarías pagando la complejidad de Next.js sin su beneficio real.
- **Por qué no Angular**: no tiene adaptador oficial de Inertia (irrelevante aquí porque de todas formas se decidió API separada, no Inertia); además el ecosistema de colaboración con TipTap/Yjs está mejor documentado en React.
- **Investigado sobre "gobierno usa Angular"**: es un mito parcial — `seleccioncarrera.ramajudicial.gov.co` sí es Angular (+ backend ASP.NET/IIS), pero `consultaprocesos.ramajudicial.gov.co` (el sistema más conocido) es **Vue.js**, no Angular. No hay convención única dentro de la propia Rama Judicial, así que elegir React por ajuste técnico es válido.

### Colaboración en tiempo real: Yjs + Hocuspocus + TipTap Collaboration
- Reemplaza **por completo** `bloqueo.js` para el contenido de texto — varios usuarios editan el mismo punto simultáneamente (CRDT), sin locks, sin esperar.
- **Hocuspocus** corre como servicio Node aparte (Docker), independiente de Laravel — es la pieza que resuelve el dolor real que motivó todo este proyecto.
- Necesita dos hooks:
  - `onAuthenticate`: valida un token corto emitido por Laravel (con `sesionId` + `userId` + permisos) antes de dejar entrar a un usuario al documento colaborativo.
  - `onStoreDocument`: persiste el contenido resuelto de vuelta a `puntos.contenido_html` en la base de datos compartida — **necesario** porque `generar-word.js` (exportación a Word) lee ese campo; si no se conecta este hook, la exportación queda desactualizada.
- **El lock de filas/orden NO se reemplaza por CRDT** (`.filas.reordenadas`): reordenar no es mergeable carácter a carácter como el texto. Se mantiene como lock corto y simple (puede seguir usando Reverb/Echo solo para esto, o un endpoint más simple).

### UI: shadcn/ui (no Angular Material, no PrimeNG, no MUI)
- TipTap tiene su propia librería oficial **Tiptap UI Components** (`npx @tiptap/cli add <componente>`), y sigue el mismo modelo filosófico que shadcn/ui: CLI que copia código fuente a tu proyecto (no es un paquete npm), estilo neutral sin opiniones visuales fuertes, pensado para que tú lo skinees.
- Ya existen integraciones directas TipTap+shadcn en la comunidad: **Novel** (editor estilo Notion sobre TipTap+shadcn) y **shadcn-tiptap** (toolbars/extensiones para shadcn) — usar como punto de partida del editor en vez de construir el toolbar desde cero.
- Explícitamente descartado: librerías con mucha animación/flourish (Aceternity UI, Magic UI) — no encajan con el tono formal que necesita una herramienta judicial.

### Dirección visual: Institucional / sector público (decisión del usuario, no la paleta stone/amber anterior)
- **La paleta actual del proyecto se descarta por completo** — el usuario decidió explícitamente que el rediseño no tiene que conservar nada del look visual existente.
- Dirección elegida: azul institucional oscuro (~`#1a3d6d`) + escala de grises neutros (slate/gray), tipografía sans-serif estándar de alta legibilidad (tipo Inter), bordes definidos y jerarquía visual marcada — "formal, reconocible como gobierno". Nada de la calidez/tonos tierra del diseño anterior.
- Un segundo color reservado solo para estados (éxito/alerta/error), no decorativo.
- **Objetivo de accesibilidad: NTC 5854** (estándar de accesibilidad web que exige MinTIC a sitios públicos colombianos) — contraste AA mínimo, estados de foco visibles. Radix (base de shadcn) ya trae buena accesibilidad de teclado/ARIA.

### Explícitamente rechazado (no volver a proponer sin que el usuario lo pida)
- Backend en Java/Spring Boot o C#/.NET — sin mandato institucional que lo justifique, sin ahorro de licencias (todo lo elegido es gratis igual), solo tendría sentido si el proyecto pasa a ser propiedad formal del área de TI de la Rama Judicial a futuro.
- Next.js como framework de frontend.
- Angular como framework de frontend.
- Reutilizar la paleta stone/amber o cualquier parte del diseño visual actual.
- Cualquier coreografía de migración con protección de producción (feature flags, coexistencia Blade+React, validación gradual con usuarios reales) — no aplica porque el software nunca ha estado en producción.

## Plan de ejecución por fases

### Fase 0 — Fundamentos
- Monorepo: `backend/` (Laravel actual) + `frontend/` (React nuevo).
- Configurar Sanctum SPA (`sanctum.stateful_domains`, CORS con `supports_credentials: true`).
- Scaffold: Vite + React + React Router + TypeScript + Tailwind.
- `npx shadcn init` con el theme institucional (azul + grises) desde el arranque.

### Fase 1 — Backend a API pura
- Convertir cada controlador a devolver JSON vía API Resources.
- Construir los endpoints que hoy no existen porque Blade renderizaba server-side sin AJAX (sospecha fundada: todo `admin/*`).
- Login/logout vía Sanctum.

### Fase 2 — Colaboración en tiempo real
- Levantar Hocuspocus (Docker), implementar `onAuthenticate` y `onStoreDocument`.
- Construir el editor React con TipTap + extensión Collaboration + Yjs.
- Retirar `bloqueo.js` completo; mantener lock corto solo para reordenar filas.

### Fase 3 — Diseño visual + set de componentes
- Definir la escala completa 50-900 del azul institucional + grises.
- Construir una sola vez, reusar en todas las pantallas: `Button`, `Dialog`, `DataTable`, `Badge`, `DropdownMenu`, `Toast`.
- Base del editor colaborativo desde `shadcn-tiptap` o adaptando `Novel`.
- Verificar contraste AA / NTC 5854 en la paleta elegida.

### Fase 4 — Construcción de pantallas (orden por complejidad, no alfabético)
1. **Vista de sala** primero — valida que React + shadcn + Yjs/Hocuspocus funcionan bien juntos antes de replicar el patrón.
2. Sesiones / Búsqueda.
3. Los 5 CRUD de `admin/*` (despachos, bloqueos, secciones, usuarios, auditoría) — usando el `DataTable` reusable de la Fase 3.
4. Auth (login).

### Fase 5 — Primer lanzamiento a producción
- Es el primer go-live real del proyecto, no un "corte" de un sistema vivo.
- Revisión de seguridad básica + pasada de accesibilidad NTC 5854 antes de publicar.
- Documentar el runbook de despliegue de las tres piezas: Laravel API, Hocuspocus (Node), React (`dist/` estático).

## Estimado

~10-12 semanas para una persona con foco, con las Fases 0-3 corriendo en paralelo donde se pueda.
