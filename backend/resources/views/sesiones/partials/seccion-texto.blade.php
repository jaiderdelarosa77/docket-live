@php
    $usuario = auth()->user();
    $miDespachoId = ($soloLectura ?? false) ? null : $usuario->despacho_id;
    $puntosPropios = $miDespachoId ? $puntos->where('despacho_id', $miDespachoId)->values() : collect();
    $puntosAjenos = $puntos
        ->reject(fn ($p) => $miDespachoId && $p->despacho_id === $miDespachoId)
        ->groupBy('despacho_id');
@endphp

<div id="seccion-{{ $seccion->id }}" class="card overflow-hidden scroll-mt-24">
    <div class="px-5 py-3.5 border-b border-stone-200 bg-stone-50/60 flex items-baseline gap-2.5">
        <span class="font-display text-xs font-semibold text-amber-700 tracking-wide">{{ $seccion->codigo }}</span>
        <h2 class="font-semibold text-stone-800">{{ $seccion->titulo }}</h2>
    </div>

    <div class="p-5 space-y-5">
        @if ($miDespachoId)
            @php $colores = $usuario->despacho->colorClases(); @endphp
            <div data-bloque-seccion data-seccion-id="{{ $seccion->id }}">
                <span class="badge {{ $colores['insignia'] }} mb-2.5">
                    {{ $usuario->despacho->nombre }} (tú)
                </span>

                <div class="space-y-2.5" data-lista-puntos>
                    @foreach ($puntosPropios as $punto)
                        @if ($punto->tipo_punto === 'tabla_sierju')
                            @include('sesiones.partials._punto-sierju-editable', ['seccion' => $seccion, 'punto' => $punto, 'configSierju' => $configSierju])
                        @else
                            @include('sesiones.partials._punto-editable', ['seccion' => $seccion, 'punto' => $punto])
                        @endif
                    @endforeach
                </div>

                <p class="text-stone-400 text-sm italic my-2.5 {{ $puntosPropios->isNotEmpty() ? 'hidden' : '' }}" data-mensaje-vacio>
                    Sin puntos para esta sesión.
                </p>

                <button type="button" data-accion="agregar-punto" data-seccion-id="{{ $seccion->id }}" class="btn-add">
                    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                    Agregar punto
                </button>

                <template data-plantilla-punto>
                    @php $puntoPlantilla = (object) ['id' => '', 'numero_orden' => '', 'contenido_html' => '', 'version' => 1]; @endphp
                    @include('sesiones.partials._punto-editable', ['seccion' => $seccion, 'punto' => $puntoPlantilla])
                </template>
            </div>
        @endif

        @forelse ($puntosAjenos as $despachoId => $puntosDelDespacho)
            @php
                $despacho = $puntosDelDespacho->first()->despacho;
                $colores = $despacho->colorClases();
            @endphp
            <div>
                <span class="badge {{ $colores['insignia'] }} mb-2.5">
                    {{ $despacho->nombre }}
                </span>
                <div class="space-y-2.5">
                    @foreach ($puntosDelDespacho as $punto)
                        @if ($punto->tipo_punto === 'tabla_sierju')
                            @include('sesiones.partials._punto-sierju-solo-lectura', ['seccion' => $seccion, 'punto' => $punto, 'despacho' => $despacho, 'configSierju' => $configSierju])
                        @else
                            <div class="flex items-start gap-2.5 border-l-[3px] {{ $colores['borde'] }} {{ $colores['fondo'] }} rounded-r-xl p-3.5">
                                <span class="{{ $colores['texto'] }} mt-2.5 select-none opacity-40">
                                    <svg viewBox="0 0 8 8" class="w-1.5 h-1.5" fill="currentColor"><circle cx="4" cy="4" r="4"/></svg>
                                </span>
                                <div class="flex-1 min-w-0">
                                    <span class="text-xs font-semibold {{ $colores['texto'] }} font-display">{{ $seccion->codigo }}.{{ $punto->numero_orden }}</span>
                                    <div class="mt-1 text-sm text-stone-800 contenido-enriquecido">{!! $punto->contenido_html !!}</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @empty
            @if (! $miDespachoId)
                <p class="text-stone-400 text-sm italic">Sin puntos para esta sesión.</p>
            @endif
        @endforelse
    </div>
</div>
