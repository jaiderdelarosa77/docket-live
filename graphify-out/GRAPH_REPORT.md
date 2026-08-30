# Graph Report - docket-live  (2026-08-29)

## Corpus Check
- 25 files · ~51,192 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 980 nodes · 1710 edges · 106 communities (86 shown, 20 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 34 edges (avg confidence: 0.83)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Vanilla JS Sala Frontend
- Cache/Jobs Migrations
- Fila Broadcast Events
- Graphify Skill Docs
- Frontend UI Dependencies
- Frontend Lint Config
- Fila Events + Punto Model
- Pilot Spec & Word Export Deps
- Sesion Nav + Weekly Close Command
- Frontend App TS Config
- Despacho Model + Admin Controller
- Backend NPM Dependencies
- shadcn Components Config
- Punto Events + Sesion/Despacho Auth
- Database Seeders
- Frontend Node TS Config
- Bloqueo/Word API Controllers
- Usuario Model + Admin Controller
- Asistente Controller Backend
- Admin Middleware
- Asistente Frontend JS
- Bloqueo Controller + Punto Model
- Despacho/PuntoFila Models
- Despacho Model Helpers
- Sesion/Despacho Auth Helpers
- Word Export Python Script
- Sesion Nav Concern
- Despacho Factory
- Base Controller + Word Export
- Weekly Session Close Command
- Migration Plan Sections
- Composer Package Metadata
- Composer Scripts
- Graphify Exports Reference
- Composer Dev Dependencies
- Laravel Default README
- Composer Plugin Allowlist
- Composer Core Requirements
- Sala Presentation Mode JS
- Admin Seccion Controller
- App Service Provider
- Buscador Fragment Helper
- Feature Auth Tests
- Graphify Query Reference
- HTML Sanitizer
- PSR-4 Autoload Config
- Logging Config
- Sanctum Middleware Stack
- Punto Sierju Editable View
- Sesion Tabla Partial View
- Unit Test Example
- Graphify Add/Watch Reference
- Graphify Commit Hook Reference
- Graphify Update Reference
- PSR-4 Dev Autoload
- Composer Laravel Extra
- Sala Mostrar View
- Sala Tabla Partial
- Sala Texto Partial
- Punto Sierju Solo-Lectura View
- Base Test Case
- Graphify GitHub/Merge Reference
- Graphify Transcribe Reference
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
3. `Sesion` - 21 edges
4. `Despacho` - 21 edges
5. `PuntoFilaController` - 21 edges
6. `compilerOptions` - 19 edges
7. `Seccion` - 17 edges
8. `compilerOptions` - 15 edges
9. `cabecerasJson()` - 14 edges
10. `montarEditorEnCard()` - 14 edges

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

## Communities (106 total, 20 thin omitted)

### Community 0 - "Vanilla JS Sala Frontend"
Cohesion: 0.06
Nodes (84): estaEditandoAlgo(), iniciarTiempoRealSiAplica(), detenerHeartbeat(), iniciarHeartbeat(), intervalosActivos, liberarBloqueo(), tomarBloqueo(), confirmarAccion() (+76 more)

### Community 1 - "Cache/Jobs Migrations"
Cohesion: 0.06
Nodes (5): up(), up(), Illuminate\Database\Migrations\Migration, Illuminate\Database\Schema\Blueprint, Illuminate\Support\Facades\Schema

### Community 2 - "Fila Broadcast Events"
Cohesion: 0.07
Nodes (12): FilaEliminada, FilaGuardada, FilasReordenadas, PuntoBloqueado, PuntoEliminado, PuntoGuardado, PuntoLiberado, PuntosReordenados (+4 more)

### Community 3 - "Graphify Skill Docs"
Cohesion: 0.06
Nodes (45): graphify Skill Activation Rule, graphify Project Rule (docket-live CLAUDE.md), graphify add & --watch Reference, graphify Extra Exports & Benchmark Reference, graphify Extraction Subagent Prompt Spec, graphify GitHub Clone & Cross-repo Merge Reference, graphify Commit Hook & CLAUDE.md Integration Reference, graphify Query/Path/Explain Reference (+37 more)

### Community 4 - "Frontend UI Dependencies"
Cohesion: 0.06
Nodes (32): class-variance-authority, clsx, @fontsource-variable/inter, dependencies, class-variance-authority, clsx, @fontsource-variable/inter, lucide-react (+24 more)

### Community 5 - "Frontend Lint Config"
Cohesion: 0.07
Nodes (28): plugins, rules, react/only-export-components, react/rules-of-hooks, $schema, devDependencies, oxlint, tailwindcss (+20 more)

### Community 6 - "Fila Events + Punto Model"
Cohesion: 0.16
Nodes (11): App\Events\FilaEliminada, App\Events\FilaGuardada, App\Events\FilasReordenadas, App\Models\Punto, App\Models\PuntoFila, App\Models\Seccion, Punto, PuntoFilaController (+3 more)

### Community 7 - "Pilot Spec & Word Export Deps"
Cohesion: 0.10
Nodes (30): Backend robots.txt (allow-all), Laravel Framework README (default boilerplate), beautifulsoup4 (dependency), python-docx (dependency), Sistema de captura de puntos de sala - Spec, Concurrency: heartbeat lock + optimistic version, Despacho (model), Punto (model) (+22 more)

### Community 8 - "Sesion Nav + Weekly Close Command"
Cohesion: 0.16
Nodes (13): App\Console\Commands\CerrarSesionSemanal, App\Http\Controllers\Concerns\NavegaSesiones, App\Models\Sesion, Seccion, Sesion, SesionAdminController, Sesion, SalaController (+5 more)

### Community 9 - "Frontend App TS Config"
Cohesion: 0.08
Nodes (24): compilerOptions, allowArbitraryExtensions, allowImportingTsExtensions, erasableSyntaxOnly, jsx, lib, module, moduleDetection (+16 more)

### Community 10 - "Despacho Model + Admin Controller"
Cohesion: 0.17
Nodes (6): App\Models\Despacho, DespachoController, DespachoResource, Despacho, Illuminate\Http\Request, Illuminate\Http\Resources\Json\JsonResource

### Community 11 - "Backend NPM Dependencies"
Cohesion: 0.09
Nodes (21): dependencies, flowbite, @tiptap/core, @tiptap/extension-image, @tiptap/extension-table, @tiptap/starter-kit, devDependencies, concurrently (+13 more)

### Community 12 - "shadcn Components Config"
Cohesion: 0.09
Nodes (21): aliases, components, hooks, lib, ui, utils, iconLibrary, menuAccent (+13 more)

### Community 13 - "Punto Events + Sesion/Despacho Auth"
Cohesion: 0.16
Nodes (9): App\Events\PuntoEliminado, App\Events\PuntoGuardado, App\Events\PuntosReordenados, App\Http\Controllers\Concerns\ValidaSesionYDespacho, App\Support\SanitizadorHtml, Punto, PuntoController, PuntoResource (+1 more)

### Community 14 - "Database Seeders"
Cohesion: 0.16
Nodes (8): DatabaseSeeder, DespachoSeeder, SeccionDespachoSeeder, SeccionSeeder, SesionSeeder, UsuarioSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder

### Community 15 - "Frontend Node TS Config"
Cohesion: 0.10
Nodes (19): compilerOptions, allowImportingTsExtensions, erasableSyntaxOnly, lib, module, moduleDetection, noEmit, noFallthroughCasesInSwitch (+11 more)

### Community 16 - "Bloqueo/Word API Controllers"
Cohesion: 0.13
Nodes (10): App\Events\PuntoLiberado, App\Http\Controllers\BloqueoController, App\Http\Controllers\Controller, App\Http\Controllers\GeneracionWordController, App\Support\Buscador, AuditoriaController, BloqueoAdminController, Punto (+2 more)

### Community 17 - "Usuario Model + Admin Controller"
Cohesion: 0.26
Nodes (8): App\Models\Usuario, Usuario, UsuarioController, AutenticacionController, UsuarioResource, Illuminate\Http\JsonResponse, Illuminate\Support\Facades\Hash, Illuminate\Validation\ValidationException

### Community 18 - "Asistente Controller Backend"
Cohesion: 0.16
Nodes (6): AsistenteController, Recuperador, Illuminate\Support\Collection, Illuminate\Support\Facades\Http, Illuminate\Support\Str, Pdo\Mysql

### Community 19 - "Admin Middleware"
Cohesion: 0.17
Nodes (10): App\Http\Middleware\AsegurarEsAdmin, AsegurarEsAdmin, AsegurarUsuarioActivo, Closure, Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Support\Facades\Auth (+2 more)

### Community 20 - "Asistente Frontend JS"
Cohesion: 0.33
Nodes (15): borrarEstado(), crearCajaPregunta(), crearElemento(), crearFuenteEnlace(), enviarPregunta(), estadoVacio(), formatearTranscurrido(), guardarEstado() (+7 more)

### Community 21 - "Bloqueo Controller + Punto Model"
Cohesion: 0.21
Nodes (3): BloqueoController, Punto, Illuminate\Database\Eloquent\Relations\BelongsTo

### Community 22 - "Despacho/PuntoFila Models"
Cohesion: 0.21
Nodes (4): PuntoFila, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 24 - "Sesion/Despacho Auth Helpers"
Cohesion: 0.18
Nodes (6): autorizarNoBloqueadoPorOtro(), autorizarPermisoEscritura(), despachoDelUsuario(), sesionAbiertaOFalla(), Usuario, Illuminate\Foundation\Auth\User

### Community 25 - "Word Export Python Script"
Cohesion: 0.32
Nodes (12): agregar_html_a_documento(), agregar_inline(), agregar_seccion_tabla(), agregar_seccion_texto(), agregar_tabla_datos(), agregar_tabla_html(), aplicar_color(), generar_documento() (+4 more)

### Community 26 - "Sesion Nav Concern"
Cohesion: 0.21
Nodes (4): datosNavegacionSesiones(), Sesion, PuntoSalaDemoSeeder, Illuminate\Support\Facades\Broadcast

### Community 27 - "Despacho Factory"
Cohesion: 0.21
Nodes (5): DespachoFactory, static, static, UsuarioFactory, Illuminate\Database\Eloquent\Factories\Factory

### Community 28 - "Base Controller + Word Export"
Cohesion: 0.29
Nodes (6): Controller, GeneracionWordController, Seccion, Illuminate\Support\Facades\File, Illuminate\Support\Facades\Process, Symfony\Component\HttpFoundation\BinaryFileResponse

### Community 29 - "Weekly Session Close Command"
Cohesion: 0.22
Nodes (7): CerrarSesionSemanal, Illuminate\Console\Attributes\Description, Illuminate\Console\Attributes\Signature, Illuminate\Console\Command, Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 30 - "Migration Plan Sections"
Cohesion: 0.20
Nodes (9): 1. Contexto y objetivo, 2. Alcance de esta fase (piloto), 3. Fuera de alcance (explícitamente, para esta fase), 4. Stack técnico, 5. Modelo de datos, 6. Requerimientos funcionales (casos de uso), 7. Requerimientos no funcionales, 8. Qué construir primero (orden sugerido para Claude Code) (+1 more)

### Community 31 - "Composer Package Metadata"
Cohesion: 0.22
Nodes (8): description, keywords, license, minimum-stability, name, prefer-stable, $schema, type

### Community 32 - "Composer Scripts"
Cohesion: 0.22
Nodes (9): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+1 more)

### Community 33 - "Graphify Exports Reference"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 34 - "Composer Dev Dependencies"
Cohesion: 0.25
Nodes (8): require-dev, fakerphp/faker, laravel/pail, laravel/pao, laravel/pint, mockery/mockery, nunomaduro/collision, phpunit/phpunit

### Community 35 - "Laravel Default README"
Cohesion: 0.25
Nodes (7): About Laravel, Agentic Development, Code of Conduct, Contributing, Learning Laravel, License, Security Vulnerabilities

### Community 36 - "Composer Plugin Allowlist"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 37 - "Composer Core Requirements"
Cohesion: 0.29
Nodes (7): require, ezyang/htmlpurifier, laravel/framework, laravel/reverb, laravel/sanctum, laravel/tinker, php

### Community 38 - "Sala Presentation Mode JS"
Cohesion: 0.43
Nodes (4): actualizarPill(), inicializarPresentacion(), ir(), render()

### Community 42 - "Feature Auth Tests"
Cohesion: 0.47
Nodes (3): ExampleTest, Illuminate\Foundation\Testing\RefreshDatabase, Tests\TestCase

### Community 43 - "Graphify Query Reference"
Cohesion: 0.33
Nodes (5): For /graphify explain, For /graphify path, graphify reference: query, path, explain, Step 0 — Constrained query expansion (REQUIRED before traversal), Step 1 — Traversal

### Community 44 - "HTML Sanitizer"
Cohesion: 0.60
Nodes (3): SanitizadorHtml, HTMLPurifier, HTMLPurifier_Config

### Community 45 - "PSR-4 Autoload Config"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 46 - "Logging Config"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 47 - "Sanctum Middleware Stack"
Cohesion: 0.40
Nodes (4): Illuminate\Cookie\Middleware\EncryptCookies, Illuminate\Foundation\Http\Middleware\ValidateCsrfToken, Laravel\Sanctum\Http\Middleware\AuthenticateSession, Laravel\Sanctum\Sanctum

### Community 48 - "Punto Sierju Editable View"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 49 - "Sesion Tabla Partial View"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 51 - "Graphify Add/Watch Reference"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 52 - "Graphify Commit Hook Reference"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 53 - "Graphify Update Reference"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 54 - "PSR-4 Dev Autoload"
Cohesion: 0.67
Nodes (3): autoload-dev, psr-4, Tests\\

### Community 55 - "Composer Laravel Extra"
Cohesion: 0.67
Nodes (3): extra, laravel, dont-discover

## Ambiguous Edges - Review These
- `Frontend Favicon - abstract purple/blue gem mark` → `Institutional Visual Redesign (blue/gray, discards stone/amber)`  [AMBIGUOUS]
  frontend/public/favicon.svg · relation: conceptually_related_to

## Knowledge Gaps
- **217 isolated node(s):** `intervalosActivos`, `CLASES_LIBERADO`, `CLASES_OCUPADO`, `ESTADOS_ESTILO`, `ESTILOS_GLOBAL` (+212 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **20 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **What is the exact relationship between `Frontend Favicon - abstract purple/blue gem mark` and `Institutional Visual Redesign (blue/gray, discards stone/amber)`?**
  _Edge tagged AMBIGUOUS (relation: conceptually_related_to) - confidence is low._
- **Why does `Punto` connect `Bloqueo Controller + Punto Model` to `Cache/Jobs Migrations`, `Despacho Model + Admin Controller`, `Despacho/PuntoFila Models`, `Despacho Model Helpers`, `Sesion/Despacho Auth Helpers`, `Sesion Nav Concern`, `Base Controller + Word Export`?**
  _High betweenness centrality (0.056) - this node is a cross-community bridge._
- **Why does `Usuario` connect `Sesion/Despacho Auth Helpers` to `Despacho Model + Admin Controller`, `Database Seeders`, `Bloqueo Controller + Punto Model`, `Despacho/PuntoFila Models`, `Despacho Model Helpers`, `Sesion Nav Concern`, `Despacho Factory`?**
  _High betweenness centrality (0.025) - this node is a cross-community bridge._
- **Why does `PuntoBloqueado` connect `Fila Broadcast Events` to `Despacho Model + Admin Controller`, `Bloqueo Controller + Punto Model`?**
  _High betweenness centrality (0.019) - this node is a cross-community bridge._
- **What connects `intervalosActivos`, `CLASES_LIBERADO`, `CLASES_OCUPADO` to the rest of the system?**
  _217 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Vanilla JS Sala Frontend` be split into smaller, more focused modules?**
  _Cohesion score 0.06405856783344772 - nodes in this community are weakly interconnected._
- **Should `Cache/Jobs Migrations` be split into smaller, more focused modules?**
  _Cohesion score 0.0593990216631726 - nodes in this community are weakly interconnected._