# Graph Report - docket-live  (2026-08-30)

## Corpus Check
- 14 files · ~59,634 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1275 nodes · 1933 edges · 133 communities (101 shown, 32 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 41 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Legacy Blade Sala JS Bootstrap
- Fila Broadcast Events
- Cache/Jobs Migrations
- Graphify Skill Docs
- Composer Package Metadata
- Frontend UI Dependencies
- Frontend App TS Config
- Hocuspocus Core Dependencies
- Fila Events + Punto Model
- Pilot Spec & Word Export Deps
- Frontend Dev Dependencies
- Composer Scripts
- Weekly Close + Sanitizer + Base Controller
- Sesion Nav + Buscador + Busqueda Controller
- Backend NPM Dependencies
- shadcn Components Config
- Bold/Image Toolbar Buttons
- Recuperador Resources + Asistente Controller
- Admin/Active-User Middleware
- Database Seeders
- Dev Playground Pages
- Frontend Node TS Config
- Usuario Model + Admin Controller
- Punto Events + Auth Concern
- Asistente Frontend JS
- Despacho Model + Admin Controller
- Feature Auth Tests
- Weekly Close Command + Migration
- Admin Seccion Controller
- Sesion/Despacho Authorization Helpers
- Despacho Model Helpers
- API Response TS Types
- Admin Controllers Bundle
- Despacho/PuntoFila Models
- Word Export Python Script
- Hocuspocus Extensions + Server Context
- Sesion Nav Concern
- Punto Model
- Despacho Factory
- Migration Plan Sections
- Word Export Controller
- Graphify Exports Reference
- Fila Editable Component
- Frontend Lint Config
- Bloqueo Fila Hook
- Laravel Default README
- Confirm Dialog Component
- App Service Provider
- Buscador Fragment Helper
- Graphify Query Reference
- Seccion Texto Editable Component
- Toolbar Provider Context
- Reordenable Drag Drop Hook
- HTML Sanitizer
- Logging Config
- Sanctum Middleware Stack
- Hocuspocus/Laravel Internal Auth
- Punto Sierju Editable Component
- Seccion Tabla Editable Component
- Punto Sierju Editable View
- Sesion Tabla Partial View
- Unit Test Example
- Graphify Add/Watch Reference
- Graphify Commit Hook Reference
- Graphify Update Reference
- Collaborative Editor Component
- Sala Seccion Texto Component
- Punto Texto Editable Component
- Frontend API Fetch Helper
- Despacho Colors Helper
- Sala Mostrar View
- Sala Tabla Partial
- Sala Texto Partial
- Punto Sierju Solo-Lectura View
- Base Test Case
- Graphify GitHub/Merge Reference
- Graphify Transcribe Reference
- Sala Seccion Tabla Component
- Sesion Navegacion Component
- Badge Component
- Button Component
- DataTable Wrapper
- Toggle Component
- Editor Extensions Config
- Frontend Root TS Config
- App Layout View
- Sesiones Activa View
- Project Graphify Rule (.claude)
- Root Graphify Rule (CLAUDE.md)
- Graphify Extraction Spec
- Legacy Redirect Response Type
- Legacy Blade View Type

## God Nodes (most connected - your core abstractions)
1. `react` - 32 edges
2. `Punto` - 26 edges
3. `Usuario` - 22 edges
4. `Sesion` - 21 edges
5. `Despacho` - 21 edges
6. `PuntoFilaController` - 20 edges
7. `compilerOptions` - 19 edges
8. `Seccion` - 17 edges
9. `compilerOptions` - 15 edges
10. `PuntoController` - 12 edges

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

## Communities (133 total, 32 thin omitted)

### Community 0 - "Legacy Blade Sala JS Bootstrap"
Cohesion: 0.07
Nodes (54): estaEditandoAlgo(), iniciarTiempoRealSiAplica(), confirmarAccion(), crearModal(), inicializarConfirmaciones(), crearEditorPunto(), insertarImagenDesdeArchivo(), subirImagen() (+46 more)

### Community 1 - "Fila Broadcast Events"
Cohesion: 0.06
Nodes (14): FilaEliminada, FilaGuardada, FilasReordenadas, PuntoBloqueado, PuntoEliminado, PuntoGuardado, PuntoLiberado, PuntosReordenados (+6 more)

### Community 2 - "Cache/Jobs Migrations"
Cohesion: 0.06
Nodes (5): up(), up(), Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 3 - "Graphify Skill Docs"
Cohesion: 0.06
Nodes (45): graphify Skill Activation Rule, graphify Project Rule (docket-live CLAUDE.md), graphify add & --watch Reference, graphify Extra Exports & Benchmark Reference, graphify Extraction Subagent Prompt Spec, graphify GitHub Clone & Cross-repo Merge Reference, graphify Commit Hook & CLAUDE.md Integration Reference, graphify Query/Path/Explain Reference (+37 more)

### Community 4 - "Composer Package Metadata"
Cohesion: 0.04
Nodes (44): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+36 more)

### Community 5 - "Frontend UI Dependencies"
Cohesion: 0.04
Nodes (45): class-variance-authority, clsx, @fontsource-variable/inter, dependencies, class-variance-authority, clsx, @fontsource-variable/inter, @hocuspocus/provider (+37 more)

### Community 6 - "Frontend App TS Config"
Cohesion: 0.05
Nodes (38): compilerOptions, allowArbitraryExtensions, allowImportingTsExtensions, erasableSyntaxOnly, jsx, lib, module, moduleDetection (+30 more)

### Community 7 - "Hocuspocus Core Dependencies"
Cohesion: 0.06
Nodes (34): dotenv, happy-dom, dependencies, dotenv, happy-dom, @hocuspocus/server, @hocuspocus/transformer, jsonwebtoken (+26 more)

### Community 8 - "Fila Events + Punto Model"
Cohesion: 0.16
Nodes (11): App\Events\FilaEliminada, App\Events\FilaGuardada, App\Events\FilasReordenadas, App\Models\Punto, App\Models\PuntoFila, App\Models\Seccion, Punto, PuntoFilaController (+3 more)

### Community 9 - "Pilot Spec & Word Export Deps"
Cohesion: 0.10
Nodes (30): Backend robots.txt (allow-all), Laravel Framework README (default boilerplate), beautifulsoup4 (dependency), python-docx (dependency), Sistema de captura de puntos de sala - Spec, Concurrency: heartbeat lock + optimistic version, Despacho (model), Punto (model) (+22 more)

### Community 10 - "Frontend Dev Dependencies"
Cohesion: 0.07
Nodes (28): devDependencies, oxlint, tailwindcss, @tailwindcss/vite, @types/node, @types/react, @types/react-dom, typescript (+20 more)

### Community 11 - "Composer Scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 12 - "Weekly Close + Sanitizer + Base Controller"
Cohesion: 0.12
Nodes (11): App\Console\Commands\CerrarSesionSemanal, App\Events\PuntoLiberado, App\Http\Controllers\Controller, App\Support\SanitizadorHtml, AuditoriaController, BloqueoAdminController, Punto, Sesion (+3 more)

### Community 13 - "Sesion Nav + Buscador + Busqueda Controller"
Cohesion: 0.16
Nodes (10): App\Http\Controllers\Concerns\NavegaSesiones, App\Models\Sesion, App\Support\Buscador, BusquedaController, Sesion, SalaController, Sesion, SesionController (+2 more)

### Community 14 - "Backend NPM Dependencies"
Cohesion: 0.09
Nodes (21): dependencies, flowbite, @tiptap/core, @tiptap/extension-image, @tiptap/extension-table, @tiptap/starter-kit, devDependencies, concurrently (+13 more)

### Community 15 - "shadcn Components Config"
Cohesion: 0.09
Nodes (21): aliases, components, hooks, lib, ui, utils, iconLibrary, menuAccent (+13 more)

### Community 16 - "Bold/Image Toolbar Buttons"
Cohesion: 0.10
Nodes (10): BoldToolbar, ImageToolbar, subirImagen(), ItalicToolbar, RedoToolbar, TableToolbar, UndoToolbar, FormularioLogin() (+2 more)

### Community 17 - "Recuperador Resources + Asistente Controller"
Cohesion: 0.14
Nodes (8): App\Http\Resources\SeccionResource, App\Http\Resources\SesionResource, AsistenteController, Recuperador, Illuminate\Support\Collection, Illuminate\Support\Facades\Http, Illuminate\Support\Str, Pdo\Mysql

### Community 18 - "Admin/Active-User Middleware"
Cohesion: 0.14
Nodes (12): App\Http\Middleware\AsegurarEsAdmin, App\Http\Middleware\AsegurarUsuarioActivo, AsegurarEsAdmin, AsegurarSecretoInterno, AsegurarUsuarioActivo, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions (+4 more)

### Community 19 - "Database Seeders"
Cohesion: 0.16
Nodes (8): DatabaseSeeder, DespachoSeeder, SeccionDespachoSeeder, SeccionSeeder, SesionSeeder, UsuarioSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder

### Community 20 - "Dev Playground Pages"
Cohesion: 0.13
Nodes (8): EditorPlayground(), LoginPlayground(), router, BusquedaPage(), buscar(), enviar(), SalaPage(), SesionesPage()

### Community 21 - "Frontend Node TS Config"
Cohesion: 0.10
Nodes (19): compilerOptions, allowImportingTsExtensions, erasableSyntaxOnly, lib, module, moduleDetection, noEmit, noFallthroughCasesInSwitch (+11 more)

### Community 22 - "Usuario Model + Admin Controller"
Cohesion: 0.26
Nodes (8): App\Models\Usuario, Usuario, UsuarioController, AutenticacionController, UsuarioResource, Illuminate\Http\JsonResponse, Illuminate\Support\Facades\Hash, Illuminate\Validation\ValidationException

### Community 23 - "Punto Events + Auth Concern"
Cohesion: 0.19
Nodes (8): App\Events\PuntoEliminado, App\Events\PuntoGuardado, App\Events\PuntosReordenados, App\Http\Controllers\Concerns\ValidaSesionYDespacho, App\Http\Resources\PuntoResource, Punto, PuntoController, Firebase\JWT\JWT

### Community 24 - "Asistente Frontend JS"
Cohesion: 0.33
Nodes (15): borrarEstado(), crearCajaPregunta(), crearElemento(), crearFuenteEnlace(), enviarPregunta(), estadoVacio(), formatearTranscurrido(), guardarEstado() (+7 more)

### Community 26 - "Despacho Model + Admin Controller"
Cohesion: 0.30
Nodes (5): App\Models\Despacho, DespachoController, DespachoResource, Despacho, Illuminate\Http\Request

### Community 27 - "Feature Auth Tests"
Cohesion: 0.23
Nodes (5): ExampleTest, Punto, PuntoColaboracionTest, Illuminate\Foundation\Testing\RefreshDatabase, Tests\TestCase

### Community 28 - "Weekly Close Command + Migration"
Cohesion: 0.15
Nodes (8): CerrarSesionSemanal, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\DB, Illuminate\Support\Facades\Schedule

### Community 29 - "Admin Seccion Controller"
Cohesion: 0.24
Nodes (4): Seccion, SeccionController, SeccionResource, Illuminate\Http\Resources\Json\JsonResource

### Community 30 - "Sesion/Despacho Authorization Helpers"
Cohesion: 0.16
Nodes (6): autorizarNoBloqueadoPorOtro(), autorizarPermisoEscritura(), despachoDelUsuario(), sesionAbiertaOFalla(), Usuario, Illuminate\Foundation\Auth\User

### Community 32 - "API Response TS Types"
Cohesion: 0.14
Nodes (13): ColumnasTabla, ColumnaTabla, ConfigTabla, Despacho, Navegacion, Punto, PuntoFila, RespuestaBusqueda (+5 more)

### Community 33 - "Admin Controllers Bundle"
Cohesion: 0.15
Nodes (12): App\Http\Controllers\Admin\AuditoriaController, App\Http\Controllers\Admin\BloqueoAdminController, App\Http\Controllers\Admin\SesionAdminController, App\Http\Controllers\AsistenteController, App\Http\Controllers\AutenticacionController, App\Http\Controllers\BloqueoController, App\Http\Controllers\BusquedaController, App\Http\Controllers\GeneracionWordController (+4 more)

### Community 34 - "Despacho/PuntoFila Models"
Cohesion: 0.22
Nodes (4): PuntoFila, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 35 - "Word Export Python Script"
Cohesion: 0.32
Nodes (12): agregar_html_a_documento(), agregar_inline(), agregar_seccion_tabla(), agregar_seccion_texto(), agregar_tabla_datos(), agregar_tabla_html(), aplicar_color(), generar_documento() (+4 more)

### Community 36 - "Hocuspocus Extensions + Server Context"
Cohesion: 0.17
Nodes (7): extensions, ContextoColaboracion, INTERNAL_SECRET, JWT_SECRET, PORT, server, TokenColaboracion

### Community 37 - "Sesion Nav Concern"
Cohesion: 0.21
Nodes (4): datosNavegacionSesiones(), Sesion, PuntoSalaDemoSeeder, Illuminate\Support\Facades\Broadcast

### Community 39 - "Despacho Factory"
Cohesion: 0.21
Nodes (5): DespachoFactory, static, static, UsuarioFactory, Illuminate\Database\Eloquent\Factories\Factory

### Community 41 - "Migration Plan Sections"
Cohesion: 0.20
Nodes (9): 1. Contexto y objetivo, 2. Alcance de esta fase (piloto), 3. Fuera de alcance (explícitamente, para esta fase), 4. Stack técnico, 5. Modelo de datos, 6. Requerimientos funcionales (casos de uso), 7. Requerimientos no funcionales, 8. Qué construir primero (orden sugerido para Claude Code) (+1 more)

### Community 42 - "Word Export Controller"
Cohesion: 0.39
Nodes (5): GeneracionWordController, Seccion, Illuminate\Support\Facades\File, Illuminate\Support\Facades\Process, Symfony\Component\HttpFoundation\BinaryFileResponse

### Community 43 - "Graphify Exports Reference"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 44 - "Fila Editable Component"
Cohesion: 0.25
Nodes (6): CampoFilaProps, EstadoGuardado, FilaEditable(), actualizarCampo(), guardar(), FilaEditableProps

### Community 46 - "Frontend Lint Config"
Cohesion: 0.25
Nodes (7): plugins, rules, react/only-export-components, react/rules-of-hooks, $schema, oxc, warn

### Community 47 - "Bloqueo Fila Hook"
Cohesion: 0.46
Nodes (7): useBloqueoFila(), detenerHeartbeat(), encolar(), liberar(), manejarDesenfoque(), manejarFoco(), tomar()

### Community 48 - "Laravel Default README"
Cohesion: 0.25
Nodes (7): About Laravel, Agentic Development, Code of Conduct, Contributing, Learning Laravel, License, Security Vulnerabilities

### Community 49 - "Confirm Dialog Component"
Cohesion: 0.29
Nodes (4): ConfirmContext, ConfirmFn, ConfirmProvider(), OpcionesConfirmacion

### Community 52 - "Graphify Query Reference"
Cohesion: 0.33
Nodes (5): For /graphify explain, For /graphify path, graphify reference: query, path, explain, Step 0 — Constrained query expansion (REQUIRED before traversal), Step 1 — Traversal

### Community 53 - "Seccion Texto Editable Component"
Cohesion: 0.40
Nodes (3): agruparAjenos(), SeccionTextoEditable(), SeccionTextoEditableProps

### Community 54 - "Toolbar Provider Context"
Cohesion: 0.33
Nodes (3): ToolbarContext, ToolbarContextProps, ToolbarProviderProps

### Community 56 - "HTML Sanitizer"
Cohesion: 0.60
Nodes (3): SanitizadorHtml, HTMLPurifier, HTMLPurifier_Config

### Community 57 - "Logging Config"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 58 - "Sanctum Middleware Stack"
Cohesion: 0.40
Nodes (4): Illuminate\Cookie\Middleware\EncryptCookies, Illuminate\Foundation\Http\Middleware\ValidateCsrfToken, Laravel\Sanctum\Http\Middleware\AuthenticateSession, Laravel\Sanctum\Sanctum

### Community 59 - "Hocuspocus/Laravel Internal Auth"
Cohesion: 0.60
Nodes (5): HOCUSPOCUS_INTERNAL_SECRET env var, HOCUSPOCUS_JWT_SECRET env var, hocuspocus service, Laravel backend service (external), LARAVEL_INTERNAL_URL env var

### Community 63 - "Punto Sierju Editable View"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 64 - "Sesion Tabla Partial View"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 66 - "Graphify Add/Watch Reference"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 67 - "Graphify Commit Hook Reference"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 68 - "Graphify Update Reference"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 70 - "Sala Seccion Texto Component"
Cohesion: 0.67
Nodes (3): agruparPorDespacho(), SeccionTexto(), SeccionTextoProps

### Community 72 - "Frontend API Fetch Helper"
Cohesion: 1.00
Nodes (3): apiFetch(), asegurarCookieCsrf(), leerCookie()

### Community 73 - "Despacho Colors Helper"
Cohesion: 0.50
Nodes (3): COLOR_DEFECTO, COLORES_POR_CODIGO, ColoresDespacho

## Ambiguous Edges - Review These
- `Frontend Favicon - abstract purple/blue gem mark` → `Institutional Visual Redesign (blue/gray, discards stone/amber)`  [AMBIGUOUS]
  frontend/public/favicon.svg · relation: conceptually_related_to

## Knowledge Gaps
- **316 isolated node(s):** `ContextoColaboracion`, `TokenColaboracion`, `ToolbarContextProps`, `ToolbarProviderProps`, `CollaborativeEditorProps` (+311 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **32 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **What is the exact relationship between `Frontend Favicon - abstract purple/blue gem mark` and `Institutional Visual Redesign (blue/gray, discards stone/amber)`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._
- **Why does `Punto` connect `Punto Model` to `Fila Broadcast Events`, `Despacho/PuntoFila Models`, `Cache/Jobs Migrations`, `Sesion Nav Concern`, `Word Export Controller`, `Sesion/Despacho Authorization Helpers`, `Despacho Model Helpers`?**
  _High betweenness centrality (0.040) - this node is a cross-community bridge._
- **Why does `Usuario` connect `Sesion/Despacho Authorization Helpers` to `Fila Broadcast Events`, `Despacho/PuntoFila Models`, `Sesion Nav Concern`, `Despacho Factory`, `Database Seeders`, `Despacho Model Helpers`?**
  _High betweenness centrality (0.016) - this node is a cross-community bridge._
- **What connects `ContextoColaboracion`, `TokenColaboracion`, `ToolbarContextProps` to the rest of the system?**
  _316 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Legacy Blade Sala JS Bootstrap` be split into smaller, more focused modules?**
  _Cohesion score 0.07132867132867132 - nodes in this community are weakly interconnected._
- **Should `Fila Broadcast Events` be split into smaller, more focused modules?**
  _Cohesion score 0.06253652834599649 - nodes in this community are weakly interconnected._
- **Should `Cache/Jobs Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.0593990216631726 - nodes in this community are weakly interconnected._