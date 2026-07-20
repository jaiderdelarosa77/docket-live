<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vista de sala — Puntos de Sala</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-stone-50 text-stone-900">
    <header class="sticky top-0 z-10 bg-stone-900 text-stone-100 shadow-lg shadow-stone-900/10">
        <div class="max-w-5xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-amber-600/90 text-amber-50 flex-shrink-0">
                    <svg viewBox="0 0 24 24" fill="none" class="w-5 h-5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/>
                        <path d="M14 3v5h5"/>
                        <path d="M9 13h6M9 16.5h6M9 9.5h2"/>
                    </svg>
                </span>
                <div>
                    <p class="font-display font-semibold text-lg leading-tight">Vista de sala</p>
                    @if ($sesion)
                        <p class="text-sm text-stone-400 leading-tight">
                            {{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}
                            @if ($sesion->estado === 'cerrada')
                                <span class="text-xs text-stone-500">· cerrada</span>
                            @endif
                        </p>
                    @endif
                </div>
            </div>

            @if ($sesion)
                <nav class="flex flex-wrap gap-1.5" aria-label="Saltar a sección">
                    @foreach ($secciones as $seccion)
                        <a href="#seccion-{{ $seccion->id }}" data-pill-seccion data-seccion-id="{{ $seccion->id }}"
                            class="text-xs font-medium bg-white/8 hover:bg-white/15 text-stone-200 rounded-full px-3 py-1.5 transition-colors">
                            {{ $seccion->codigo }}
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="flex items-center gap-2">
                @if ($sesion)
                    <form method="POST" action="{{ route('sesiones.generar-word', $sesion) }}" data-accion="generar-word">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">
                            <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v13m0 0-4-4m4 4 4-4M4 20h16"/></svg>
                            Generar Word
                        </button>
                    </form>
                @endif
                <a href="{{ route('inicio') }}" class="btn-sm inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 bg-white/8 text-stone-300 hover:bg-white/15 hover:text-white text-sm font-medium transition-colors">
                    Volver a captura
                </a>
            </div>
        </div>

        <div class="max-w-5xl mx-auto px-4 pb-3.5">
            @include('partials._navegacion-sesiones', [
                'sesion' => $sesion,
                'sesionAnterior' => $sesionAnterior,
                'sesionSiguiente' => $sesionSiguiente,
                'todasLasSesiones' => $todasLasSesiones,
                'rutaVerSesion' => $rutaVerSesion,
                'variante' => 'oscuro',
            ])
        </div>

        @if ($sesion && $secciones->isNotEmpty())
            {{-- Modo presentación: una sección a la vez (ver resources/js/sala-presentacion.js)
                 en vez de scroll infinito — pensado para leer en voz alta durante la sesión,
                 proyectando esta pantalla. "Ver todo" es el escape hatch para quien prefiera
                 el scroll continuo de siempre (o para buscar con Ctrl+F). --}}
            <div class="max-w-5xl mx-auto px-4 pb-3.5 flex items-center gap-3 border-t border-white/10 pt-3" data-barra-navegacion-secciones>
                <button type="button" data-accion="seccion-anterior" class="btn btn-sm bg-white/10 hover:bg-white/15 text-stone-100 disabled:opacity-30">
                    <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    Sección anterior
                </button>
                <button type="button" data-accion="seccion-siguiente" class="btn btn-sm bg-white/10 hover:bg-white/15 text-stone-100 disabled:opacity-30">
                    Sección siguiente
                    <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </button>
                <span class="text-xs text-stone-400" data-contador-seccion></span>
                <div class="ml-auto flex items-center gap-3">
                    <button type="button" data-accion="alternar-vista" class="text-xs font-medium text-stone-300 hover:text-white underline decoration-stone-500 underline-offset-2 transition-colors">
                        Ver todo
                    </button>
                    <button type="button" data-accion="ocultar-header" class="text-stone-400 hover:text-white p-1.5 -m-1.5 rounded-lg hover:bg-white/10 transition-colors" title="Ocultar esta barra">
                        <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                    </button>
                </div>
            </div>
        @endif
    </header>

    @if ($sesion && $secciones->isNotEmpty())
        {{-- Reemplaza al header completo cuando está oculto (ver "ocultar-header" arriba):
             solo lo esencial para seguir controlando la presentación sin recuperar toda
             la barra — anterior/siguiente ya también funcionan con las flechas del teclado,
             que no dependen de que esto sea visible. --}}
        <div data-controles-flotantes class="hidden fixed bottom-5 left-5 z-30 flex items-center gap-0.5 bg-stone-900/95 backdrop-blur text-stone-100 rounded-full pl-1 pr-1 py-1 shadow-lg shadow-stone-900/30 border border-white/10">
            <button type="button" data-accion="seccion-anterior-flotante" class="p-2 rounded-full hover:bg-white/10 disabled:opacity-30 transition-colors" title="Sección anterior">
                <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <span class="text-xs font-medium px-1 min-w-[2.25rem] text-center" data-seccion-actual-flotante></span>
            <button type="button" data-accion="seccion-siguiente-flotante" class="p-2 rounded-full hover:bg-white/10 disabled:opacity-30 transition-colors" title="Sección siguiente">
                <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
            <span class="w-px h-4 bg-white/15 mx-0.5"></span>
            <button type="button" data-accion="mostrar-header" class="p-2 rounded-full hover:bg-white/10 transition-colors" title="Mostrar barra de navegación">
                <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
            </button>
        </div>
    @endif

    @if ($sesion && $sesion->estado === 'abierta')
        {{-- Igual que en la vista de captura: no tiene sentido conectar a Reverb
             para una sesión cerrada, que ya no recibe cambios. --}}
        <div data-tiempo-real data-vista="sala" data-sesion-id="{{ $sesion->id }}" class="hidden"></div>
    @endif

    <main class="max-w-5xl mx-auto px-4 py-10 space-y-14" data-presentacion>
        @if (! $sesion)
            <div class="card p-8 text-center">
                <p class="text-stone-600 font-medium">No hay ninguna sesión abierta actualmente.</p>
                @if (auth()->user()->esAdmin())
                    <p class="text-stone-500 text-sm mt-2">
                        Puedes reabrir la última sesión cerrada desde
                        <a href="{{ route('admin.sesiones.index') }}" class="text-amber-700 hover:text-amber-800 underline font-medium">Administración &rarr; Sesiones</a>.
                    </p>
                @else
                    <p class="text-stone-500 text-sm mt-2">Contacta a un administrador para que abra una nueva sesión.</p>
                @endif
            </div>
        @else
            @if ($sesion->estado === 'cerrada')
                <div class="flex items-center gap-2.5 bg-stone-100 border border-stone-200 text-stone-600 rounded-xl px-4 py-3 text-sm">
                    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4 flex-shrink-0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    Estás viendo la sesión del {{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }} — cerrada,
                    solo lectura.
                </div>
            @endif
            @foreach ($secciones as $seccion)
                @php $contenido = $puntosPorSeccion->get($seccion->id, collect()); @endphp
                <section id="seccion-{{ $seccion->id }}" data-panel-seccion data-seccion-id="{{ $seccion->id }}" class="scroll-mt-24">
                    <div class="flex items-baseline gap-3 border-b border-stone-200 pb-3 mb-6">
                        <span class="font-display text-sm font-semibold text-amber-700 tracking-wide">{{ $seccion->codigo }}</span>
                        <h2 class="font-display text-2xl font-semibold text-stone-900">
                            {{ $seccion->titulo }}
                        </h2>
                    </div>

                    @if ($seccion->tipo_contenido === 'texto_enriquecido')
                        @include('sala.partials.seccion-texto', [
                            'seccion' => $seccion,
                            'puntos' => $contenido,
                            'configSierju' => $columnasTabla['tabla_sierju'],
                        ])
                    @else
                        @include('sala.partials.seccion-tabla', [
                            'seccion' => $seccion,
                            'puntos' => $contenido,
                            'config' => $columnasTabla[$seccion->tipo_contenido],
                        ])
                    @endif
                </section>
            @endforeach
        @endif
    </main>

    @if (auth()->user()->puedeUsarAsistente())
        @include('partials._asistente-flotante')
    @endif
</body>
</html>
