# Graph Report - docket-live  (2026-08-30)

## Corpus Check
- 13 files · ~55,363 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 1209 nodes · 1855 edges · 126 communities (98 shown, 28 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 33 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Legacy Blade Sala JS Bootstrap
- Fila Broadcast Events
- Cache/Jobs Migrations
- Graphify Skill Docs
- Composer Package Metadata
- Frontend UI Dependencies
- Sesion/Word/Nav Backend Helpers
- Frontend App TS Config
- Hocuspocus Core Dependencies
- Pilot Spec & Word Export Deps
- Fila Events + Punto Model
- Frontend Dev Dependencies
- Composer Scripts
- Backend NPM Dependencies
- shadcn Components Config
- Punto Events + Auth Concern
- Usuario Model + Admin Controller
- Admin/Internal Secret Middleware
- Frontend Node TS Config
- Buscador + Asistente Controller
- Bold/Italic Toolbar Buttons
- Asistente Frontend JS
- Bloqueo Controller + Punto Model
- Base Controller + Word Export
- Despacho/PuntoFila Models
- Database Seeders
- Sesion Nav Concern
- Despacho Model Helpers
- Feature/Collab Tests
- Admin Controllers Bundle
- Word Export Python Script
- Hocuspocus Extensions + Server Context
- Despacho Model + Admin Controller
- Admin Seccion Controller
- Despacho Factory
- Dev Playground Pages
- Sesion/Despacho Authorization Helpers
- API Response TS Types
- Weekly Close Command + Migration
- Migration Plan Sections
- Graphify Exports Reference
- Admin/Active-User Middleware
- Frontend Lint Config
- Laravel Default README
- App Service Provider
- Buscador Fragment Helper
- Graphify Query Reference
- Toolbar Provider Context
- HTML Sanitizer
- DB/Cache/Session Config
- Logging Config
- Sanctum Middleware Stack
- Hocuspocus/Laravel Internal Auth
- Punto Sierju Editable View
- Sesion Tabla Partial View
- Unit Test Example
- Graphify Add/Watch Reference
- Graphify Commit Hook Reference
- Graphify Update Reference
- Collaborative Editor Component
- Sala Seccion Texto Component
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
- Image Toolbar Button
- Badge Component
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
1. `Punto` - 26 edges
2. `Usuario` - 22 edges
3. `Despacho` - 21 edges
4. `Sesion` - 21 edges
5. `react` - 21 edges
6. `PuntoFilaController` - 20 edges
7. `compilerOptions` - 19 edges
8. `Seccion` - 17 edges
9. `compilerOptions` - 15 edges
10. `SesionResource` - 12 edges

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

## Communities (126 total, 28 thin omitted)

### Community 0 - "Legacy Blade Sala JS Bootstrap"
Cohesion: 0.07
Nodes (54): estaEditandoAlgo(), iniciarTiempoRealSiAplica(), confirmarAccion(), crearModal(), inicializarConfirmaciones(), crearEditorPunto(), insertarImagenDesdeArchivo(), subirImagen() (+46 more)

### Community 1 - "Fila Broadcast Events"
Cohesion: 0.07
Nodes (12): FilaEliminada, FilaGuardada, FilasReordenadas, PuntoBloqueado, PuntoEliminado, PuntoGuardado, PuntoLiberado, PuntosReordenados (+4 more)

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

### Community 6 - "Sesion/Word/Nav Backend Helpers"
Cohesion: 0.11
Nodes (18): App\Console\Commands\CerrarSesionSemanal, App\Events\PuntoLiberado, App\Http\Controllers\Concerns\NavegaSesiones, App\Http\Controllers\Controller, App\Models\Sesion, App\Support\SanitizadorHtml, AuditoriaController, BloqueoAdminController (+10 more)

### Community 7 - "Frontend App TS Config"
Cohesion: 0.05
Nodes (38): compilerOptions, allowArbitraryExtensions, allowImportingTsExtensions, erasableSyntaxOnly, jsx, lib, module, moduleDetection (+30 more)

### Community 8 - "Hocuspocus Core Dependencies"
Cohesion: 0.06
Nodes (34): dotenv, happy-dom, dependencies, dotenv, happy-dom, @hocuspocus/server, @hocuspocus/transformer, jsonwebtoken (+26 more)

### Community 9 - "Pilot Spec & Word Export Deps"
Cohesion: 0.10
Nodes (30): Backend robots.txt (allow-all), Laravel Framework README (default boilerplate), beautifulsoup4 (dependency), python-docx (dependency), Sistema de captura de puntos de sala - Spec, Concurrency: heartbeat lock + optimistic version, Despacho (model), Punto (model) (+22 more)

### Community 10 - "Fila Events + Punto Model"
Cohesion: 0.18
Nodes (11): App\Events\FilaEliminada, App\Events\FilaGuardada, App\Events\FilasReordenadas, App\Models\Punto, App\Models\PuntoFila, App\Models\Seccion, Punto, PuntoFilaController (+3 more)

### Community 11 - "Frontend Dev Dependencies"
Cohesion: 0.07
Nodes (28): devDependencies, oxlint, tailwindcss, @tailwindcss/vite, @types/node, @types/react, @types/react-dom, typescript (+20 more)

### Community 12 - "Composer Scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 13 - "Backend NPM Dependencies"
Cohesion: 0.09
Nodes (21): dependencies, flowbite, @tiptap/core, @tiptap/extension-image, @tiptap/extension-table, @tiptap/starter-kit, devDependencies, concurrently (+13 more)

### Community 14 - "shadcn Components Config"
Cohesion: 0.09
Nodes (21): aliases, components, hooks, lib, ui, utils, iconLibrary, menuAccent (+13 more)

### Community 15 - "Punto Events + Auth Concern"
Cohesion: 0.14
Nodes (9): App\Events\PuntoEliminado, App\Events\PuntoGuardado, App\Events\PuntosReordenados, App\Http\Controllers\Concerns\ValidaSesionYDespacho, App\Http\Resources\PuntoResource, Punto, PuntoController, Firebase\JWT\JWT (+1 more)

### Community 16 - "Usuario Model + Admin Controller"
Cohesion: 0.19
Nodes (8): App\Models\Usuario, Usuario, UsuarioController, AutenticacionController, UsuarioResource, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Hash, Illuminate\Validation\ValidationException

### Community 17 - "Admin/Internal Secret Middleware"
Cohesion: 0.19
Nodes (8): AsegurarEsAdmin, AsegurarSecretoInterno, AsegurarUsuarioActivo, PuntoResource, Closure, Illuminate\Http\Request, Illuminate\Http\Resources\Json\JsonResource, Symfony\Component\HttpFoundation\Response

### Community 18 - "Frontend Node TS Config"
Cohesion: 0.10
Nodes (19): compilerOptions, allowImportingTsExtensions, erasableSyntaxOnly, lib, module, moduleDetection, noEmit, noFallthroughCasesInSwitch (+11 more)

### Community 19 - "Buscador + Asistente Controller"
Cohesion: 0.18
Nodes (7): App\Support\Buscador, AsistenteController, BusquedaController, Recuperador, Controller, Illuminate\Support\Collection, Illuminate\Support\Facades\Http

### Community 20 - "Bold/Italic Toolbar Buttons"
Cohesion: 0.11
Nodes (9): BoldToolbar, ItalicToolbar, RedoToolbar, TableToolbar, UndoToolbar, Button(), buttonVariants, FormularioLogin() (+1 more)

### Community 21 - "Asistente Frontend JS"
Cohesion: 0.33
Nodes (15): borrarEstado(), crearCajaPregunta(), crearElemento(), crearFuenteEnlace(), enviarPregunta(), estadoVacio(), formatearTranscurrido(), guardarEstado() (+7 more)

### Community 23 - "Bloqueo Controller + Punto Model"
Cohesion: 0.21
Nodes (3): BloqueoController, Punto, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 24 - "Base Controller + Word Export"
Cohesion: 0.19
Nodes (7): autorizarPermisoEscritura(), Controller, GeneracionWordController, Seccion, Illuminate\Support\Facades\File, Illuminate\Support\Facades\Process, Symfony\Component\HttpFoundation\BinaryFileResponse

### Community 25 - "Despacho/PuntoFila Models"
Cohesion: 0.19
Nodes (4): PuntoFila, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 26 - "Database Seeders"
Cohesion: 0.25
Nodes (8): DatabaseSeeder, DespachoSeeder, SeccionDespachoSeeder, SeccionSeeder, SesionSeeder, UsuarioSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder

### Community 27 - "Sesion Nav Concern"
Cohesion: 0.18
Nodes (5): datosNavegacionSesiones(), sesionAbiertaOFalla(), Sesion, PuntoSalaDemoSeeder, Illuminate\Support\Facades\Broadcast

### Community 29 - "Feature/Collab Tests"
Cohesion: 0.25
Nodes (5): ExampleTest, Punto, PuntoColaboracionTest, Illuminate\Foundation\Testing\RefreshDatabase, Tests\TestCase

### Community 30 - "Admin Controllers Bundle"
Cohesion: 0.15
Nodes (12): App\Http\Controllers\Admin\AuditoriaController, App\Http\Controllers\Admin\BloqueoAdminController, App\Http\Controllers\Admin\SesionAdminController, App\Http\Controllers\AsistenteController, App\Http\Controllers\AutenticacionController, App\Http\Controllers\BloqueoController, App\Http\Controllers\BusquedaController, App\Http\Controllers\GeneracionWordController (+4 more)

### Community 31 - "Word Export Python Script"
Cohesion: 0.32
Nodes (12): agregar_html_a_documento(), agregar_inline(), agregar_seccion_tabla(), agregar_seccion_texto(), agregar_tabla_datos(), agregar_tabla_html(), aplicar_color(), generar_documento() (+4 more)

### Community 32 - "Hocuspocus Extensions + Server Context"
Cohesion: 0.17
Nodes (7): extensions, ContextoColaboracion, INTERNAL_SECRET, JWT_SECRET, PORT, server, TokenColaboracion

### Community 33 - "Despacho Model + Admin Controller"
Cohesion: 0.33
Nodes (4): App\Models\Despacho, DespachoController, DespachoResource, Despacho

### Community 34 - "Admin Seccion Controller"
Cohesion: 0.29
Nodes (3): Seccion, SeccionController, SeccionResource

### Community 35 - "Despacho Factory"
Cohesion: 0.21
Nodes (5): DespachoFactory, static, static, UsuarioFactory, Illuminate\Database\Eloquent\Factories\Factory

### Community 36 - "Dev Playground Pages"
Cohesion: 0.21
Nodes (4): EditorPlayground(), LoginPlayground(), router, SalaPage()

### Community 37 - "Sesion/Despacho Authorization Helpers"
Cohesion: 0.22
Nodes (4): autorizarNoBloqueadoPorOtro(), despachoDelUsuario(), Usuario, Illuminate\Foundation\Auth\User

### Community 39 - "API Response TS Types"
Cohesion: 0.18
Nodes (10): ColumnasTabla, ColumnaTabla, ConfigTabla, Despacho, Navegacion, Punto, PuntoFila, Seccion (+2 more)

### Community 40 - "Weekly Close Command + Migration"
Cohesion: 0.22
Nodes (7): CerrarSesionSemanal, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 41 - "Migration Plan Sections"
Cohesion: 0.20
Nodes (9): 1. Contexto y objetivo, 2. Alcance de esta fase (piloto), 3. Fuera de alcance (explícitamente, para esta fase), 4. Stack técnico, 5. Modelo de datos, 6. Requerimientos funcionales (casos de uso), 7. Requerimientos no funcionales, 8. Qué construir primero (orden sugerido para Claude Code) (+1 more)

### Community 42 - "Graphify Exports Reference"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 44 - "Admin/Active-User Middleware"
Cohesion: 0.25
Nodes (6): App\Http\Middleware\AsegurarEsAdmin, App\Http\Middleware\AsegurarUsuarioActivo, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful

### Community 45 - "Frontend Lint Config"
Cohesion: 0.25
Nodes (7): plugins, rules, react/only-export-components, react/rules-of-hooks, $schema, oxc, warn

### Community 46 - "Laravel Default README"
Cohesion: 0.25
Nodes (7): About Laravel, Agentic Development, Code of Conduct, Contributing, Learning Laravel, License, Security Vulnerabilities

### Community 49 - "Graphify Query Reference"
Cohesion: 0.33
Nodes (5): For /graphify explain, For /graphify path, graphify reference: query, path, explain, Step 0 — Constrained query expansion (REQUIRED before traversal), Step 1 — Traversal

### Community 50 - "Toolbar Provider Context"
Cohesion: 0.33
Nodes (3): ToolbarContext, ToolbarContextProps, ToolbarProviderProps

### Community 51 - "HTML Sanitizer"
Cohesion: 0.60
Nodes (3): SanitizadorHtml, HTMLPurifier, HTMLPurifier_Config

### Community 53 - "Logging Config"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 54 - "Sanctum Middleware Stack"
Cohesion: 0.40
Nodes (4): Illuminate\Cookie\Middleware\EncryptCookies, Illuminate\Foundation\Http\Middleware\ValidateCsrfToken, Laravel\Sanctum\Http\Middleware\AuthenticateSession, Laravel\Sanctum\Sanctum

### Community 55 - "Hocuspocus/Laravel Internal Auth"
Cohesion: 0.60
Nodes (5): HOCUSPOCUS_INTERNAL_SECRET env var, HOCUSPOCUS_JWT_SECRET env var, hocuspocus service, Laravel backend service (external), LARAVEL_INTERNAL_URL env var

### Community 57 - "Punto Sierju Editable View"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 58 - "Sesion Tabla Partial View"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 60 - "Graphify Add/Watch Reference"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 61 - "Graphify Commit Hook Reference"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 62 - "Graphify Update Reference"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 64 - "Sala Seccion Texto Component"
Cohesion: 0.67
Nodes (3): agruparPorDespacho(), SeccionTexto(), SeccionTextoProps

### Community 65 - "Frontend API Fetch Helper"
Cohesion: 1.00
Nodes (3): apiFetch(), asegurarCookieCsrf(), leerCookie()

### Community 66 - "Despacho Colors Helper"
Cohesion: 0.50
Nodes (3): COLOR_DEFECTO, COLORES_POR_CODIGO, ColoresDespacho

## Ambiguous Edges - Review These
- `Frontend Favicon - abstract purple/blue gem mark` → `Institutional Visual Redesign (blue/gray, discards stone/amber)`  [AMBIGUOUS]
  frontend/public/favicon.svg · relation: conceptually_related_to

## Knowledge Gaps
- **302 isolated node(s):** `ContextoColaboracion`, `TokenColaboracion`, `ToolbarContextProps`, `ToolbarProviderProps`, `CollaborativeEditorProps` (+297 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **28 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **What is the exact relationship between `Frontend Favicon - abstract purple/blue gem mark` and `Institutional Visual Redesign (blue/gray, discards stone/amber)`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._
- **Why does `Punto` connect `Bloqueo Controller + Punto Model` to `Fila Broadcast Events`, `Cache/Jobs Migrations`, `Sesion/Despacho Authorization Helpers`, `Base Controller + Word Export`, `Despacho/PuntoFila Models`, `Sesion Nav Concern`, `Despacho Model Helpers`?**
  _High betweenness centrality (0.043) - this node is a cross-community bridge._
- **Why does `Usuario` connect `Sesion/Despacho Authorization Helpers` to `Fila Broadcast Events`, `Despacho Factory`, `Bloqueo Controller + Punto Model`, `Despacho/PuntoFila Models`, `Database Seeders`, `Sesion Nav Concern`, `Despacho Model Helpers`?**
  _High betweenness centrality (0.017) - this node is a cross-community bridge._
- **What connects `ContextoColaboracion`, `TokenColaboracion`, `ToolbarContextProps` to the rest of the system?**
  _302 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Legacy Blade Sala JS Bootstrap` be split into smaller, more focused modules?**
  _Cohesion score 0.07132867132867132 - nodes in this community are weakly interconnected._
- **Should `Fila Broadcast Events` be split into smaller, more focused modules?**
  _Cohesion score 0.06918238993710692 - nodes in this community are weakly interconnected._
- **Should `Cache/Jobs Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.0593990216631726 - nodes in this community are weakly interconnected._