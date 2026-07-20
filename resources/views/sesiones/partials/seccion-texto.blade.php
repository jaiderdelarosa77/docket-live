@php
    $usuario = auth()->user();
    $miDespachoId = ($soloLectura ?? false) ? null : $usuario->despacho_id;
    $puntosPropios = $miDespachoId ? $puntos->where('despacho_id', $miDespachoId)->values() : collect();
    $puntosAjenos = $puntos
        ->reject(fn ($p) => $miDespachoId && $p->despacho_id === $miDespachoId)
        ->groupBy('despacho_id');
@endphp

<div id="seccion-{{ $seccion->id }}" class="bg-white border border-gray-200 rounded-lg overflow-hidden scroll-mt-20">
    <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
        <h2 class="font-semibold text-gray-800">{{ $seccion->codigo }} &mdash; {{ $seccion->titulo }}</h2>
    </div>

    <div class="p-4 space-y-4">
        @if ($miDespachoId)
            @php $colores = $usuario->despacho->colorClases(); @endphp
            <div data-bloque-seccion data-seccion-id="{{ $seccion->id }}">
                <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $colores['insignia'] }} mb-2">
                    {{ $usuario->despacho->nombre }} (tú)
                </span>

                <div class="space-y-2" data-lista-puntos>
                    @foreach ($puntosPropios as $punto)
                        @if ($punto->tipo_punto === 'tabla_sierju')
                            @include('sesiones.partials._punto-sierju-editable', ['seccion' => $seccion, 'punto' => $punto, 'configSierju' => $configSierju])
                        @else
                            @include('sesiones.partials._punto-editable', ['seccion' => $seccion, 'punto' => $punto])
                        @endif
                    @endforeach
                </div>

                <p class="text-gray-500 text-sm italic my-2 {{ $puntosPropios->isNotEmpty() ? 'hidden' : '' }}" data-mensaje-vacio>
                    Sin puntos para esta sesión.
                </p>

                <button type="button" data-accion="agregar-punto" data-seccion-id="{{ $seccion->id }}"
                    class="text-sm text-blue-600 border border-blue-200 rounded-lg px-3 py-1.5 hover:bg-blue-50">
                    + Agregar punto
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
                <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $colores['insignia'] }} mb-2">
                    {{ $despacho->nombre }}
                </span>
                <div class="space-y-2">
                    @foreach ($puntosDelDespacho as $punto)
                        @if ($punto->tipo_punto === 'tabla_sierju')
                            @include('sesiones.partials._punto-sierju-solo-lectura', ['seccion' => $seccion, 'punto' => $punto, 'despacho' => $despacho, 'configSierju' => $configSierju])
                        @else
                            <div class="flex items-start gap-2 border-l-4 {{ $colores['borde'] }} {{ $colores['fondo'] }} rounded-r-lg p-3">
                                <span class="text-gray-300 mt-1 select-none">&#10021;</span>
                                <div class="flex-1 min-w-0">
                                    <span class="text-xs font-semibold {{ $colores['texto'] }}">{{ $seccion->codigo }}.{{ $punto->numero_orden }}</span>
                                    <div class="mt-1 text-sm text-gray-800 contenido-enriquecido">{!! $punto->contenido_html !!}</div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @empty
            @if (! $miDespachoId)
                <p class="text-gray-500 text-sm italic">Sin puntos para esta sesión.</p>
            @endif
        @endforelse
    </div>
</div>
