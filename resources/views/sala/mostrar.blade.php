<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Vista de sala — Puntos de Sala</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-900">
    <header class="sticky top-0 z-10 bg-gray-900 text-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-semibold text-lg leading-tight">Puntos de Sala</p>
                @if ($sesion)
                    <p class="text-sm text-gray-300 leading-tight">
                        {{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}
                        @if ($sesion->estado === 'cerrada')
                            <span class="text-xs">(cerrada)</span>
                        @endif
                    </p>
                @endif
            </div>

            @if ($sesion)
                <nav class="flex flex-wrap gap-2" aria-label="Saltar a sección">
                    @foreach ($secciones as $seccion)
                        <a href="#seccion-{{ $seccion->id }}"
                            class="text-xs bg-white/10 hover:bg-white/20 rounded-full px-3 py-1 transition">
                            {{ $seccion->codigo }}
                        </a>
                    @endforeach
                </nav>
            @endif

            <div class="flex items-center gap-3">
                @if ($sesion)
                    <form method="POST" action="{{ route('sesiones.generar-word', $sesion) }}">
                        @csrf
                        <button type="submit"
                            class="text-sm bg-white text-gray-900 hover:bg-gray-100 rounded-lg px-3 py-1.5 font-medium">
                            Generar Word de sala
                        </button>
                    </form>
                @endif
                <a href="{{ route('inicio') }}" class="text-sm text-gray-300 hover:text-white">Volver a captura</a>
            </div>
        </div>

        <div class="max-w-5xl mx-auto px-4 pb-3">
            @include('partials._navegacion-sesiones', [
                'sesion' => $sesion,
                'sesionAnterior' => $sesionAnterior,
                'sesionSiguiente' => $sesionSiguiente,
                'todasLasSesiones' => $todasLasSesiones,
                'rutaVerSesion' => $rutaVerSesion,
                'variante' => 'oscuro',
            ])
        </div>
    </header>

    @if ($sesion && $sesion->estado === 'abierta')
        {{-- Igual que en la vista de captura: no tiene sentido conectar a Reverb
             para una sesión cerrada, que ya no recibe cambios. --}}
        <div data-tiempo-real data-vista="sala" data-sesion-id="{{ $sesion->id }}" class="hidden"></div>
    @endif

    <main class="max-w-5xl mx-auto px-4 py-8 space-y-12">
        @if (! $sesion)
            <p class="text-gray-500">No hay ninguna sesión abierta actualmente.</p>
        @else
            @if ($sesion->estado === 'cerrada')
                <div class="bg-gray-100 border border-gray-300 text-gray-700 rounded-lg p-3 mb-4 text-sm">
                    Estás viendo la sesión del {{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }} — cerrada,
                    solo lectura.
                </div>
            @endif
            @foreach ($secciones as $seccion)
                @php $contenido = $puntosPorSeccion->get($seccion->id, collect()); @endphp
                <section id="seccion-{{ $seccion->id }}" class="scroll-mt-20">
                    <h2 class="text-2xl font-bold text-gray-900 border-b border-gray-200 pb-2 mb-4">
                        {{ $seccion->codigo }} &mdash; {{ $seccion->titulo }}
                    </h2>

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
