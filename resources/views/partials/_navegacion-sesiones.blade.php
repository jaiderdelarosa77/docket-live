{{--
    Barra de navegación histórica: flechas anterior/siguiente + selector de
    fecha. Compartida entre la vista de captura y la de sala.

    Espera: $sesion (nullable), $sesionAnterior, $sesionSiguiente,
    $todasLasSesiones, $rutaVerSesion (Closure(Sesion): string),
    $variante ('claro' u 'oscuro', para el header oscuro de sala).
--}}
@php
    $oscuro = ($variante ?? 'claro') === 'oscuro';
    $claseBoton = $oscuro
        ? 'bg-white/10 hover:bg-white/20 text-white'
        : 'border border-gray-300 text-gray-700 hover:bg-gray-50 bg-white';
    $claseInerte = $oscuro ? 'text-white/30' : 'text-gray-300';
@endphp

@if ($todasLasSesiones->isNotEmpty())
    <div class="flex flex-wrap items-center gap-2 text-sm">
        @if ($sesionAnterior)
            <a href="{{ $rutaVerSesion($sesionAnterior) }}" class="{{ $claseBoton }} rounded-lg px-3 py-1.5 transition">
                &larr; Sesión anterior
            </a>
        @else
            <span class="{{ $claseInerte }} rounded-lg px-3 py-1.5 select-none" aria-disabled="true">
                &larr; Sesión anterior
            </span>
        @endif

        <select data-accion="ir-a-sesion"
            class="{{ $oscuro ? 'bg-white/10 text-white border-white/20' : 'bg-white text-gray-700 border-gray-300' }} text-sm rounded-lg px-2 py-1.5 border">
            @foreach ($todasLasSesiones as $s)
                <option value="{{ $rutaVerSesion($s) }}" @selected($sesion && $s->id === $sesion->id)>
                    {{ $s->fecha_sala->translatedFormat('d/m/Y') }}{{ $s->estado === 'abierta' ? ' (activa)' : '' }}
                </option>
            @endforeach
        </select>

        @if ($sesionSiguiente)
            <a href="{{ $rutaVerSesion($sesionSiguiente) }}" class="{{ $claseBoton }} rounded-lg px-3 py-1.5 transition">
                Sesión siguiente &rarr;
            </a>
        @else
            <span class="{{ $claseInerte }} rounded-lg px-3 py-1.5 select-none" aria-disabled="true">
                Sesión siguiente &rarr;
            </span>
        @endif
    </div>
@endif
