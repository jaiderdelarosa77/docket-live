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
        ? 'bg-white/10 hover:bg-white/15 text-stone-100 border border-white/10'
        : 'bg-white border border-stone-300 text-stone-700 hover:bg-stone-50 hover:border-stone-400';
    $claseInerte = $oscuro ? 'text-white/25' : 'text-stone-300';
@endphp

@if ($todasLasSesiones->isNotEmpty())
    <div class="flex flex-wrap items-center gap-2 text-sm">
        @if ($sesionAnterior)
            <a href="{{ $rutaVerSesion($sesionAnterior) }}"
                class="{{ $claseBoton }} inline-flex items-center gap-1 rounded-full px-3 py-1.5 font-medium transition-colors">
                <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                Sesión anterior
            </a>
        @else
            <span class="{{ $claseInerte }} inline-flex items-center gap-1 rounded-full px-3 py-1.5 select-none" aria-disabled="true">
                <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                Sesión anterior
            </span>
        @endif

        <select data-accion="ir-a-sesion"
            class="{{ $oscuro ? 'bg-white/10 text-stone-100 border-white/10' : 'bg-white text-stone-700 border-stone-300' }} text-sm rounded-full pl-3 pr-7 py-1.5 border transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500/40">
            @foreach ($todasLasSesiones as $s)
                <option class="text-stone-800" value="{{ $rutaVerSesion($s) }}" @selected($sesion && $s->id === $sesion->id)>
                    {{ $s->fecha_sala->translatedFormat('d/m/Y') }}{{ $s->estado === 'abierta' ? ' · activa' : '' }}
                </option>
            @endforeach
        </select>

        @if ($sesionSiguiente)
            <a href="{{ $rutaVerSesion($sesionSiguiente) }}"
                class="{{ $claseBoton }} inline-flex items-center gap-1 rounded-full px-3 py-1.5 font-medium transition-colors">
                Sesión siguiente
                <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </a>
        @else
            <span class="{{ $claseInerte }} inline-flex items-center gap-1 rounded-full px-3 py-1.5 select-none" aria-disabled="true">
                Sesión siguiente
                <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </span>
        @endif
    </div>
@endif
