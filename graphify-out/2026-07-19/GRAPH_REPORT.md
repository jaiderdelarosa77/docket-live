# Graph Report - ProyectoSecretaria  (2026-07-19)

## Corpus Check
- 143 files · ~44,263 words
- Verdict: corpus is large enough that graph structure adds value.

## Summary
- 723 nodes · 1343 edges · 93 communities (78 shown, 15 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 34 edges (avg confidence: 0.74)
- Token cost: 0 input · 0 output

## Community Hubs (Navigation)
- Illuminate\Http\Request
- puntos.js
- Punto
- Illuminate\Broadcasting\InteractsWithSockets
- composer.json
- devDependencies
- scripts
- What You Must Do When Invoked
- Illuminate\Database\Seeder
- generar_word.py
- Sistema de captura de puntos de sala — Consejo Seccional de la Judicatura de Bogotá
- AsegurarUsuarioActivo.php
- graphify reference: extra exports and benchmark
- README.md
- ExampleTest
- AppServiceProvider
- graphify reference: query, path, explain
- graphify reference: add a URL and watch a folder
- graphify reference: commit hook and native CLAUDE.md integration
- graphify reference: incremental update and cluster-only
- ExampleTest
- seccion-tabla.blade.php
- graphify reference: GitHub clone and cross-repo merge
- graphify reference: transcribe video and audio
- mostrar.blade.php
- seccion-tabla.blade.php
- activa.blade.php
- CLAUDE.md
- graphify
- extraction-spec.md
- _fila-editable.blade.php
- seccion-texto.blade.php
- app.blade.php
- seccion-texto.blade.php
- Buscador
- Illuminate\Database\Eloquent\Relations\HasMany
- Controller
- _punto-sierju-editable.blade.php
- _punto-sierju-solo-lectura.blade.php
- Seccion
- UsuarioFactory
- Controller
- Illuminate\Http\RedirectResponse
- Illuminate\View\View
- Usuario.php
- 2026_07_19_300001_add_contenido_texto_a_puntos_table.php

## God Nodes (most connected - your core abstractions)
1. `Punto` - 48 edges
2. `Despacho` - 34 edges
3. `Usuario` - 34 edges
4. `Seccion` - 33 edges
5. `Sesion` - 31 edges
6. `Controller` - 22 edges
7. `PuntoFilaController` - 21 edges
8. `PuntoFila` - 21 edges
9. `cabecerasJson()` - 14 edges
10. `montarEditorEnCard()` - 14 edges

## Surprising Connections (you probably didn't know these)
- `up()` --calls--> `Punto`  [INFERRED]
  database/migrations/2026_07_19_300001_add_contenido_texto_a_puntos_table.php → app/Models/Punto.php
- `up()` --calls--> `PuntoFila`  [EXTRACTED]
  database/migrations/2026_07_19_300002_add_datos_texto_a_punto_filas_table.php → app/Models/PuntoFila.php
- `DespachoController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/DespachoController.php → app/Http/Controllers/Controller.php
- `SeccionController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/SeccionController.php → app/Http/Controllers/Controller.php
- `SesionAdminController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/Admin/SesionAdminController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (93 total, 15 thin omitted)

### Community 0 - "Illuminate\Http\Request"
Cohesion: 0.39
Nodes (4): AsegurarEsAdmin, AsegurarUsuarioActivo, Closure, Symfony\Component\HttpFoundation\Response

### Community 1 - "puntos.js"
Cohesion: 0.07
Nodes (76): estaEditandoAlgo(), iniciarTiempoRealSiAplica(), detenerHeartbeat(), iniciarHeartbeat(), intervalosActivos, liberarBloqueo(), tomarBloqueo(), crearEditorPunto() (+68 more)

### Community 2 - "Punto"
Cohesion: 0.08
Nodes (14): BloqueoController, autorizarNoBloqueadoPorOtro(), despachoDelUsuario(), PuntoController, PuntoFilaController, Punto, PuntoFila, Usuario (+6 more)

### Community 3 - "Illuminate\Broadcasting\InteractsWithSockets"
Cohesion: 0.07
Nodes (11): FilaEliminada, FilaGuardada, FilasReordenadas, PuntoBloqueado, PuntoEliminado, PuntoGuardado, PuntoLiberado, PuntosReordenados (+3 more)

### Community 4 - "composer.json"
Cohesion: 0.05
Nodes (42): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+34 more)

### Community 5 - "devDependencies"
Cohesion: 0.06
Nodes (32): concurrently, flowbite, laravel-echo, laravel-vite-plugin, dependencies, flowbite, @tiptap/core, @tiptap/extension-image (+24 more)

### Community 6 - "scripts"
Cohesion: 0.08
Nodes (26): scripts, dev, post-autoload-dump, post-create-project-cmd, post-root-package-install, post-update-cmd, pre-package-uninstall, setup (+18 more)

### Community 7 - "What You Must Do When Invoked"
Cohesion: 0.08
Nodes (24): For /graphify add and --watch, For /graphify query, For the commit hook and native CLAUDE.md integration, For --update and --cluster-only, /graphify, Honesty Rules, Interpreter guard for subcommands, Part A - Structural extraction for code files (+16 more)

### Community 8 - "Illuminate\Database\Seeder"
Cohesion: 0.14
Nodes (9): DatabaseSeeder, DespachoSeeder, PuntoSalaDemoSeeder, SeccionDespachoSeeder, SeccionSeeder, SesionSeeder, UsuarioSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents (+1 more)

### Community 9 - "generar_word.py"
Cohesion: 0.32
Nodes (12): agregar_html_a_documento(), agregar_inline(), agregar_seccion_tabla(), agregar_seccion_texto(), agregar_tabla_datos(), agregar_tabla_html(), aplicar_color(), generar_documento() (+4 more)

### Community 10 - "Sistema de captura de puntos de sala — Consejo Seccional de la Judicatura de Bogotá"
Cohesion: 0.20
Nodes (9): 1. Contexto y objetivo, 2. Alcance de esta fase (piloto), 3. Fuera de alcance (explícitamente, para esta fase), 4. Stack técnico, 5. Modelo de datos, 6. Requerimientos funcionales (casos de uso), 7. Requerimientos no funcionales, 8. Qué construir primero (orden sugerido para Claude Code) (+1 more)

### Community 11 - "AsegurarUsuarioActivo.php"
Cohesion: 0.37
Nodes (13): borrarEstado(), crearCajaPregunta(), crearElemento(), crearFuenteEnlace(), enviarPregunta(), estadoVacio(), guardarEstado(), inicializarAsistenteFlotante() (+5 more)

### Community 12 - "graphify reference: extra exports and benchmark"
Cohesion: 0.22
Nodes (8): graphify reference: extra exports and benchmark, Step 6b - Wiki (only if --wiki flag), Step 7 - Neo4j export (only if --neo4j or --neo4j-push flag), Step 7a - FalkorDB export (only if --falkordb or --falkordb-push flag), Step 7b - SVG export (only if --svg flag), Step 7c - GraphML export (only if --graphml flag), Step 7d - MCP server (only if --mcp flag), Step 8 - Token reduction benchmark (only if total_words > 5000)

### Community 13 - "README.md"
Cohesion: 0.25
Nodes (7): About Laravel, Agentic Development, Code of Conduct, Contributing, Learning Laravel, License, Security Vulnerabilities

### Community 14 - "ExampleTest"
Cohesion: 0.32
Nodes (4): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, ExampleTest, TestCase

### Community 16 - "graphify reference: query, path, explain"
Cohesion: 0.33
Nodes (5): For /graphify explain, For /graphify path, graphify reference: query, path, explain, Step 0 — Constrained query expansion (REQUIRED before traversal), Step 1 — Traversal

### Community 18 - "graphify reference: add a URL and watch a folder"
Cohesion: 0.50
Nodes (3): For /graphify add, For --watch, graphify reference: add a URL and watch a folder

### Community 19 - "graphify reference: commit hook and native CLAUDE.md integration"
Cohesion: 0.50
Nodes (3): For git commit hook, For native CLAUDE.md integration, graphify reference: commit hook and native CLAUDE.md integration

### Community 20 - "graphify reference: incremental update and cluster-only"
Cohesion: 0.50
Nodes (3): For --cluster-only, For --update (incremental re-extraction), graphify reference: incremental update and cluster-only

### Community 22 - "seccion-tabla.blade.php"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 34 - "mostrar.blade.php"
Cohesion: 0.40
Nodes (4): partials._asistente-flotante, partials._navegacion-sesiones, sala.partials.seccion-tabla, sala.partials.seccion-texto

### Community 36 - "activa.blade.php"
Cohesion: 0.50
Nodes (3): partials._navegacion-sesiones, sesiones.partials.seccion-tabla, sesiones.partials.seccion-texto

### Community 41 - "seccion-texto.blade.php"
Cohesion: 0.50
Nodes (3): sesiones.partials._punto-editable, sesiones.partials._punto-sierju-editable, sesiones.partials._punto-sierju-solo-lectura

### Community 74 - "Buscador"
Cohesion: 0.14
Nodes (5): AsistenteController, BusquedaController, Buscador, Recuperador, Illuminate\Support\Collection

### Community 76 - "Illuminate\Database\Eloquent\Relations\HasMany"
Cohesion: 0.16
Nodes (7): datosNavegacionSesiones(), sesionAbiertaOFalla(), SesionController, Sesion, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Database\Eloquent\Model, Illuminate\Database\Eloquent\Relations\BelongsToMany

### Community 78 - "_punto-sierju-editable.blade.php"
Cohesion: 0.50
Nodes (3): sesiones.partials._encabezado-tabla, sesiones.partials._fila-editable, sesiones.partials._fila-solo-lectura

### Community 84 - "Seccion"
Cohesion: 0.24
Nodes (5): SeccionController, autorizarPermisoEscritura(), GeneracionWordController, Seccion, Symfony\Component\HttpFoundation\BinaryFileResponse

### Community 85 - "UsuarioFactory"
Cohesion: 0.21
Nodes (5): DespachoFactory, static, static, UsuarioFactory, Illuminate\Database\Eloquent\Factories\Factory

### Community 86 - "Controller"
Cohesion: 0.17
Nodes (5): CerrarSesionSemanal, AuditoriaController, BloqueoAdminController, Controller, Illuminate\Console\Command

### Community 89 - "Illuminate\Http\RedirectResponse"
Cohesion: 0.23
Nodes (3): SesionAdminController, UsuarioController, Illuminate\Http\RedirectResponse

### Community 90 - "Illuminate\View\View"
Cohesion: 0.36
Nodes (3): DespachoController, SalaController, Illuminate\View\View

## Knowledge Gaps
- **152 isolated node(s):** `$schema`, `name`, `type`, `description`, `laravel` (+147 more)
  These have ≤1 connection - possible missing edges or undocumented components.
- **15 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `Punto` connect `Punto` to `Illuminate\Broadcasting\InteractsWithSockets`, `Illuminate\Database\Seeder`, `Buscador`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Controller`, `Seccion`, `Controller`, `Illuminate\View\View`, `2026_07_19_300001_add_contenido_texto_a_puntos_table.php`?**
  _High betweenness centrality (0.029) - this node is a cross-community bridge._
- **Why does `Despacho` connect `Controller` to `Illuminate\Database\Seeder`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Seccion`, `UsuarioFactory`, `Controller`, `Illuminate\Http\RedirectResponse`, `Illuminate\View\View`?**
  _High betweenness centrality (0.026) - this node is a cross-community bridge._
- **Why does `Usuario` connect `Punto` to `Illuminate\Database\Seeder`, `Illuminate\Database\Eloquent\Relations\HasMany`, `Controller`, `ExampleTest`, `Controller`, `Illuminate\Http\RedirectResponse`, `Usuario.php`?**
  _High betweenness centrality (0.025) - this node is a cross-community bridge._
- **Are the 8 inferred relationships involving `Punto` (e.g. with `.index()` and `.construirSeccionTabla()`) actually correct?**
  _`Punto` has 8 INFERRED edges - model-reasoned connections that need verification._
- **Are the 4 inferred relationships involving `Usuario` (e.g. with `.iniciarSesion()` and `.run()`) actually correct?**
  _`Usuario` has 4 INFERRED edges - model-reasoned connections that need verification._
- **Are the 5 inferred relationships involving `Seccion` (e.g. with `.renderizar()` and `.renderizar()`) actually correct?**
  _`Seccion` has 5 INFERRED edges - model-reasoned connections that need verification._
- **What connects `$schema`, `name`, `type` to the rest of the system?**
  _152 weakly-connected nodes found - possible documentation gaps or missing edges._