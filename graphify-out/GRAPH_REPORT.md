# Graph Report - docket-live  (2026-08-30)

## Corpus Check
- 223 files · ~64,610 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1321 nodes · 2103 edges · 134 communities (106 shown, 28 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 46 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `e31c62d6`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- filas.js
- PuntoController.php
- Illuminate\Database\Migrations\Migration
- What You Must Do When Invoked
- composer.json
- dependencies
- compilerOptions
- dependencies
- Punto
- Punto (model)
- devDependencies
- scripts
- Illuminate\Http\JsonResponse
- Sesion
- devDependencies
- components.json
- react
- Recuperador
- bootstrap/app.php
- Despacho
- main.tsx
- compilerOptions
- Usuario
- PuntoController
- asistente.js
- Illuminate\Http\Request
- Runbook de despliegue — Puntos de Sala
- CerrarSesionSemanal.php
- SeccionController
- compilerOptions
- AdminSeccionesPage
- api-types.ts
- GeneracionWordController.php
- AdminUsuariosPage
- generar_word.py
- server.ts
- AdminDespachosPage
- AdminSesionesPage
- Illuminate\Support\Str
- Sistema de captura de puntos de sala — Consejo Seccional de la Judicatura de Bogotá
- AdminAuditoriaPage
- graphify reference: extra exports and benchmark
- FilaEditable.tsx
- plugins
- useBloqueoFila
- require
- ConfirmDialog.tsx
- AppServiceProvider
- Buscador
- graphify reference: query, path, explain
- SeccionTextoEditable.tsx
- toolbar-provider.tsx
- useReordenableDragDrop
- CollaborativeEditor.tsx
- logging.php
- sanctum.php
- hocuspocus service
- PuntoSierju.tsx
- SeccionTablaEditable.tsx
- _punto-sierju-editable.blade.php
- sesiones/partials/seccion-tabla.blade.php
- ExampleTest
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- require-dev
- SeccionTexto.tsx
- PuntoTexto.tsx
- api.ts
- despacho-colors.ts
- mostrar.blade.php
- sala/partials/seccion-tabla.blade.php
- sala/partials/seccion-texto.blade.php
- _punto-sierju-solo-lectura.blade.php
- setup
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- SeccionTabla.tsx
- SesionNavegacion.tsx
- config
- BloqueoController.php
- data-table.tsx
- psr-4
- collaborative-editor.ts
- frontend/tsconfig.json
- app.blade.php
- activa.blade.php
- .claude/CLAUDE.md
- graphify
- extraction-spec.md
- _fila-editable.blade.php
- sesiones/partials/seccion-texto.blade.php
- post-create-project-cmd
- extra
- badge.tsx

## God Nodes (most connected - your core abstractions)
1. `Punto` - 60 edges
2. `Usuario` - 44 edges
3. `Sesion` - 41 edges
4. `Seccion` - 38 edges
5. `react` - 37 edges
6. `Despacho` - 27 edges
7. `Controller` - 24 edges
8. `PuntoFilaController` - 21 edges
9. `PuntoFila` - 20 edges
10. `compilerOptions` - 19 edges

## Surprising Connections (you probably didn't know these)
- `generar-word.js (legacy Word export trigger)` --semantically_similar_to--> `Word generation (python-docx auxiliary script)`  [INFERRED] [semantically similar]
  MIGRACION.md → claude.md
- `Yjs + TipTap Collaboration (CRDT co-editing)` --semantically_similar_to--> `TipTap rich-text editor (pilot spec)`  [INFERRED] [semantically similar]
  MIGRACION.md → claude.md
- `Frontend Favicon - abstract purple/blue gem mark` --conceptually_related_to--> `Institutional Visual Redesign (blue/gray, discards stone/amber)`  [AMBIGUOUS]
  frontend/public/favicon.svg → MIGRACION.md
- `graphify Project Rule (docket-live CLAUDE.md)` --semantically_similar_to--> `graphify Query/Path/Explain Reference`  [INFERRED] [semantically similar]
  CLAUDE.md → .claude/skills/graphify/references/query.md
- `graphify Project Rule (docket-live CLAUDE.md)` --semantically_similar_to--> `graphify Incremental Update (--update) & --cluster-only Reference`  [INFERRED] [semantically similar]
  CLAUDE.md → .claude/skills/graphify/references/update.md

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **graphify Skill + Its Modular Reference Docs** — claude_skills_graphify_skill_graphify_skill, claude_skills_graphify_references_add_watch_add_watch_reference, claude_skills_graphify_references_exports_exports_reference, claude_skills_graphify_references_extraction_spec_extraction_spec_reference, claude_skills_graphify_references_github_and_merge_github_merge_reference, claude_skills_graphify_references_hooks_hooks_reference, claude_skills_graphify_references_query_query_reference, claude_skills_graphify_references_transcribe_transcribe_reference, claude_skills_graphify_references_update_update_reference [EXTRACTED 1.00]
- **New Collaborative Editing Stack (React + shadcn/ui + Yjs/Hocuspocus)** — migracion_migration_plan_react_frontend_decision, migracion_migration_plan_shadcn_ui_decision, migracion_migration_plan_yjs_tiptap_collaboration, migracion_migration_plan_hocuspocus [EXTRACTED 1.00]
- **Sistema de Captura Relational Data Model** — claude_md_sistema_captura_spec_sesion, claude_md_sistema_captura_spec_punto, claude_md_sistema_captura_spec_puntofila, claude_md_sistema_captura_spec_seccion, claude_md_sistema_captura_spec_despacho, claude_md_sistema_captura_spec_usuario [EXTRACTED 1.00]

## Communities (134 total, 28 thin omitted)

### Community 0 - "filas.js"
Cohesion: 0.07
Nodes (54): estaEditandoAlgo(), iniciarTiempoRealSiAplica(), confirmarAccion(), crearModal(), inicializarConfirmaciones(), crearEditorPunto(), insertarImagenDesdeArchivo(), subirImagen() (+46 more)

### Community 1 - "PuntoController.php"
Cohesion: 0.06
Nodes (18): FilaEliminada, FilaGuardada, FilasReordenadas, PuntoBloqueado, PuntoEliminado, PuntoGuardado, PuntoLiberado, PuntosReordenados (+10 more)

### Community 2 - "Illuminate\Database\Migrations\Migration"
Cohesion: 0.06
Nodes (5): up(), up(), Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 3 - "What You Must Do When Invoked"
Cohesion: 0.06
Nodes (45): graphify Skill Activation Rule, graphify Project Rule (docket-live CLAUDE.md), graphify add & --watch Reference, graphify Extra Exports & Benchmark Reference, graphify Extraction Subagent Prompt Spec, graphify GitHub Clone & Cross-repo Merge Reference, graphify Commit Hook & CLAUDE.md Integration Reference, graphify Query/Path/Explain Reference (+37 more)

### Community 4 - "composer.json"
Cohesion: 0.14
Nodes (13): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+5 more)

### Community 5 - "dependencies"
Cohesion: 0.04
Nodes (45): class-variance-authority, clsx, @fontsource-variable/inter, dependencies, class-variance-authority, clsx, @fontsource-variable/inter, @hocuspocus/provider (+37 more)

### Community 6 - "compilerOptions"
Cohesion: 0.08
Nodes (24): compilerOptions, allowArbitraryExtensions, allowImportingTsExtensions, erasableSyntaxOnly, jsx, lib, module, moduleDetection (+16 more)

### Community 7 - "dependencies"
Cohesion: 0.05
Nodes (40): dotenv, happy-dom, dependencies, dotenv, happy-dom, @hocuspocus/server, @hocuspocus/transformer, jsonwebtoken (+32 more)

### Community 8 - "Punto"
Cohesion: 0.15
Nodes (6): PuntoFilaController, Punto, PuntoFila, Seccion, PuntoSalaDemoSeeder, Illuminate\Support\Facades\Cache

### Community 9 - "Punto (model)"
Cohesion: 0.07
Nodes (37): Backend robots.txt (allow-all), Laravel Framework README (default boilerplate), beautifulsoup4 (dependency), python-docx (dependency), Sistema de captura de puntos de sala - Spec, Concurrency: heartbeat lock + optimistic version, Despacho (model), Punto (model) (+29 more)

### Community 10 - "devDependencies"
Cohesion: 0.07
Nodes (28): devDependencies, oxlint, tailwindcss, @tailwindcss/vite, @types/node, @types/react, @types/react-dom, typescript (+20 more)

### Community 11 - "scripts"
Cohesion: 0.14
Nodes (14): scripts, dev, post-autoload-dump, post-update-cmd, pre-package-uninstall, test, Composer\\Config::disableProcessTimeout, Illuminate\\Foundation\\ComposerScripts::postAutoloadDump (+6 more)

### Community 12 - "Illuminate\Http\JsonResponse"
Cohesion: 0.13
Nodes (9): AuditoriaController, BloqueoAdminController, DespachoController, PuntoColaboracionController, AutenticacionController, BusquedaController, Controller, Illuminate\Http\JsonResponse (+1 more)

### Community 13 - "Sesion"
Cohesion: 0.15
Nodes (9): App\Http\Controllers\Concerns\NavegaSesiones, SesionAdminController, datosNavegacionSesiones(), SalaController, SesionController, SeccionResource, SesionResource, Sesion (+1 more)

### Community 14 - "devDependencies"
Cohesion: 0.06
Nodes (32): dependencies, flowbite, @tiptap/core, @tiptap/extension-image, @tiptap/extension-table, @tiptap/starter-kit, devDependencies, concurrently (+24 more)

### Community 15 - "components.json"
Cohesion: 0.09
Nodes (21): aliases, components, hooks, lib, ui, utils, iconLibrary, menuAccent (+13 more)

### Community 16 - "react"
Cohesion: 0.09
Nodes (13): BoldToolbar, ImageToolbar, subirImagen(), ItalicToolbar, RedoToolbar, TableToolbar, UndoToolbar, Button() (+5 more)

### Community 17 - "Recuperador"
Cohesion: 0.28
Nodes (4): AsistenteController, Recuperador, Illuminate\Support\Collection, Illuminate\Support\Facades\Http

### Community 18 - "bootstrap/app.php"
Cohesion: 0.16
Nodes (11): AgregarCabecerasDeSeguridad, AsegurarEsAdmin, AsegurarSecretoInterno, AsegurarUsuarioActivo, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware (+3 more)

### Community 19 - "Despacho"
Cohesion: 0.05
Nodes (19): Despacho, DespachoFactory, static, static, UsuarioFactory, DatabaseSeeder, DespachoSeeder, SeccionDespachoSeeder (+11 more)

### Community 20 - "main.tsx"
Cohesion: 0.09
Nodes (15): AdminLayout(), ENLACES, AppShell(), ENLACES, RequireAuth(), router, AdminBloqueosPage(), cargar() (+7 more)

### Community 21 - "compilerOptions"
Cohesion: 0.10
Nodes (19): compilerOptions, allowImportingTsExtensions, erasableSyntaxOnly, lib, module, moduleDetection, noEmit, noFallthroughCasesInSwitch (+11 more)

### Community 22 - "Usuario"
Cohesion: 0.08
Nodes (15): UsuarioController, autorizarNoBloqueadoPorOtro(), autorizarPermisoEscritura(), despachoDelUsuario(), sesionAbiertaOFalla(), UsuarioResource, Usuario, ExampleTest (+7 more)

### Community 24 - "asistente.js"
Cohesion: 0.33
Nodes (15): borrarEstado(), crearCajaPregunta(), crearElemento(), crearFuenteEnlace(), enviarPregunta(), estadoVacio(), formatearTranscurrido(), guardarEstado() (+7 more)

### Community 26 - "Illuminate\Http\Request"
Cohesion: 0.27
Nodes (4): DespachoResource, PuntoFilaResource, Illuminate\Http\Request, Illuminate\Http\Resources\Json\JsonResource

### Community 27 - "Runbook de despliegue — Puntos de Sala"
Cohesion: 0.17
Nodes (11): Accesibilidad (NTC 5854) — qué se hizo en esta fase, Arquitectura, Arranque, Backend (`backend/.env`, plantilla en `backend/.env.example`), Checklist pre-despliegue, Frontend (`frontend/.env`, build-time — Vite las incrusta en el bundle), Go-live checklist (depende del entorno real — no se puede cerrar desde este repo), Hocuspocus (`hocuspocus/.env` o variables de entorno del contenedor) (+3 more)

### Community 28 - "CerrarSesionSemanal.php"
Cohesion: 0.15
Nodes (8): CerrarSesionSemanal, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Schedule

### Community 30 - "compilerOptions"
Cohesion: 0.12
Nodes (15): compilerOptions, declaration, esModuleInterop, lib, module, moduleResolution, outDir, resolveJsonModule (+7 more)

### Community 31 - "AdminSeccionesPage"
Cohesion: 0.22
Nodes (7): AdminSeccionesPage(), cargar(), eliminar(), guardar(), FORM_VACIO, FormularioSeccion, TIPOS

### Community 32 - "api-types.ts"
Cohesion: 0.12
Nodes (15): AuditoriaPunto, BloqueoAdmin, ColumnasTabla, ColumnaTabla, ConfigTabla, Despacho, Navegacion, Punto (+7 more)

### Community 33 - "GeneracionWordController.php"
Cohesion: 0.36
Nodes (4): GeneracionWordController, Illuminate\Support\Facades\File, Illuminate\Support\Facades\Process, Symfony\Component\HttpFoundation\BinaryFileResponse

### Community 34 - "AdminUsuariosPage"
Cohesion: 0.27
Nodes (7): AdminUsuariosPage(), alternarActivo(), alternarAsistente(), cargar(), guardar(), FORM_VACIO, FormularioUsuario

### Community 35 - "generar_word.py"
Cohesion: 0.32
Nodes (12): agregar_html_a_documento(), agregar_inline(), agregar_seccion_tabla(), agregar_seccion_texto(), agregar_tabla_datos(), agregar_tabla_html(), aplicar_color(), generar_documento() (+4 more)

### Community 36 - "server.ts"
Cohesion: 0.17
Nodes (7): extensions, ContextoColaboracion, INTERNAL_SECRET, JWT_SECRET, PORT, server, TokenColaboracion

### Community 37 - "AdminDespachosPage"
Cohesion: 0.38
Nodes (4): AdminDespachosPage(), alternarActivo(), cargar(), guardar()

### Community 38 - "AdminSesionesPage"
Cohesion: 0.60
Nodes (5): AdminSesionesPage(), cargar(), cerrar(), formatearFecha(), reabrir()

### Community 41 - "Sistema de captura de puntos de sala — Consejo Seccional de la Judicatura de Bogotá"
Cohesion: 0.20
Nodes (9): 1. Contexto y objetivo, 2. Alcance de esta fase (piloto), 3. Fuera de alcance (explícitamente, para esta fase), 4. Stack técnico, 5. Modelo de datos, 6. Requerimientos funcionales (casos de uso), 7. Requerimientos no funcionales, 8. Qué construir primero (orden sugerido para Claude Code) (+1 more)

### Community 42 - "AdminAuditoriaPage"
Cohesion: 0.60
Nodes (4): AdminAuditoriaPage(), cambiarSesion(), cargar(), formatearFechaHora()

### Community 43 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 44 - "FilaEditable.tsx"
Cohesion: 0.25
Nodes (6): CampoFilaProps, EstadoGuardado, FilaEditable(), actualizarCampo(), guardar(), FilaEditableProps

### Community 46 - "plugins"
Cohesion: 0.22
Nodes (8): plugins, rules, react/only-export-components, react/rules-of-hooks, $schema, oxc, typescript, warn

### Community 47 - "useBloqueoFila"
Cohesion: 0.46
Nodes (7): useBloqueoFila(), detenerHeartbeat(), encolar(), liberar(), manejarDesenfoque(), manejarFoco(), tomar()

### Community 48 - "require"
Cohesion: 0.25
Nodes (8): require, ezyang/htmlpurifier, firebase/php-jwt, laravel/framework, laravel/reverb, laravel/sanctum, laravel/tinker, php

### Community 49 - "ConfirmDialog.tsx"
Cohesion: 0.29
Nodes (4): ConfirmContext, ConfirmFn, ConfirmProvider(), OpcionesConfirmacion

### Community 52 - "graphify reference: query, path, explain"
Cohesion: 0.33
Nodes (5): For /graphify explain, For /graphify path, graphify reference: query, path, explain, Step 0 — Constrained query expansion (REQUIRED before traversal), Step 1 — Traversal

### Community 53 - "SeccionTextoEditable.tsx"
Cohesion: 0.40
Nodes (3): agruparAjenos(), SeccionTextoEditable(), SeccionTextoEditableProps

### Community 54 - "toolbar-provider.tsx"
Cohesion: 0.33
Nodes (3): ToolbarContext, ToolbarContextProps, ToolbarProviderProps

### Community 57 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 58 - "sanctum.php"
Cohesion: 0.40
Nodes (4): Illuminate\Cookie\Middleware\EncryptCookies, Illuminate\Foundation\Http\Middleware\ValidateCsrfToken, Laravel\Sanctum\Http\Middleware\AuthenticateSession, Laravel\Sanctum\Sanctum

### Community 59 - "hocuspocus service"
Cohesion: 0.60
Nodes (5): HOCUSPOCUS_INTERNAL_SECRET env var, HOCUSPOCUS_JWT_SECRET env var, hocuspocus service, Laravel backend service (external), LARAVEL_INTERNAL_URL env var

### Community 63 - "_punto-sierju-editable.blade.php"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 64 - "sesiones/partials/seccion-tabla.blade.php"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 66 - "graphify reference: add a URL and watch a folder"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 67 - "graphify reference: commit hook and native CLAUDE.md integration"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 68 - "graphify reference: incremental update and cluster-only"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 69 - "require-dev"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 70 - "SeccionTexto.tsx"
Cohesion: 0.67
Nodes (3): agruparPorDespacho(), SeccionTexto(), SeccionTextoProps

### Community 72 - "api.ts"
Cohesion: 0.70
Nodes (3): apiFetch(), asegurarCookieCsrf(), leerCookie()

### Community 73 - "despacho-colors.ts"
Cohesion: 0.50
Nodes (3): COLOR_DEFECTO, COLORES_POR_CODIGO, coloresDespacho

### Community 74 - "mostrar.blade.php"
Cohesion: 0.40
Nodes (4): partials._asistente-flotante, partials._navegacion-sesiones, sala.partials.seccion-tabla, sala.partials.seccion-texto

### Community 78 - "setup"
Cohesion: 0.25
Nodes (8): post-root-package-install, setup, composer install, npm install --ignore-scripts, npm run build, @php artisan key:generate, @php artisan migrate --force, @php -r \"file_exists('.env') || copy('.env.example', '.env');\

### Community 83 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 86 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 90 - "activa.blade.php"
Cohesion: 0.50
Nodes (3): partials._navegacion-sesiones, sesiones.partials.seccion-tabla, sesiones.partials.seccion-texto

### Community 127 - "sesiones/partials/seccion-texto.blade.php"
Cohesion: 0.50
Nodes (3): sesiones.partials._punto-editable, sesiones.partials._punto-sierju-editable, sesiones.partials._punto-sierju-solo-lectura

### Community 131 - "post-create-project-cmd"
Cohesion: 0.50
Nodes (4): post-create-project-cmd, @php artisan key:generate --ansi, @php artisan migrate --graceful --ansi, @php -r \"file_exists('database/database.sqlite') || touch('database/database.sqlite');\

### Community 132 - "extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

## Ambiguous Edges - Review These
- `Frontend Favicon - abstract purple/blue gem mark` → `Institutional Visual Redesign (blue/gray, discards stone/amber)`  [AMBIGUOUS]
  frontend/public/favicon.svg · relation: conceptually_related_to

## Knowledge Gaps
- **345 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+340 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **28 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **What is the exact relationship between `Frontend Favicon - abstract purple/blue gem mark` and `Institutional Visual Redesign (blue/gray, discards stone/amber)`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._
- **Why does `Punto` connect `Punto` to `GeneracionWordController.php`, `PuntoController.php`, `Illuminate\Database\Migrations\Migration`, `Illuminate\Http\JsonResponse`, `Sesion`, `Recuperador`, `Despacho`, `BloqueoController.php`, `Usuario`, `PuntoController`?**
  _High betweenness centrality (0.028) - this node is a cross-community bridge._
- **Why does `react` connect `react` to `badge.tsx`, `main.tsx`, `dropdown-menu.tsx`, `AdminSeccionesPage`, `AdminUsuariosPage`, `AdminDespachosPage`, `AdminSesionesPage`, `dialog.tsx`, `AdminAuditoriaPage`, `FilaEditable.tsx`, `table.tsx`, `plugins`, `useBloqueoFila`, `ConfirmDialog.tsx`, `SeccionTextoEditable.tsx`, `toolbar-provider.tsx`, `useReordenableDragDrop`, `CollaborativeEditor.tsx`, `PuntoSierju.tsx`, `SeccionTablaEditable.tsx`, `tooltip.tsx`, `PuntoTexto.tsx`?**
  _High betweenness centrality (0.022) - this node is a cross-community bridge._
- **Why does `Sesion` connect `Sesion` to `GeneracionWordController.php`, `Punto`, `Illuminate\Http\JsonResponse`, `Despacho`, `Usuario`, `CerrarSesionSemanal.php`?**
  _High betweenness centrality (0.012) - this node is a cross-community bridge._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _345 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `filas.js` be split into smaller, more focused modules?**
  _Cohesion score 0.07319347319347319 - nodes in this community are weakly interconnected._
- **Should `PuntoController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.059562841530054644 - nodes in this community are weakly interconnected._