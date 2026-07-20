@php $porDespacho = $puntos->groupBy('despacho_id'); @endphp

@if ($porDespacho->isEmpty())
    <p class="text-stone-400 italic text-sm">Sin puntos para esta sesión.</p>
@else
    <div class="space-y-8">
        @foreach ($porDespacho as $despachoId => $puntosDelDespacho)
            @php
                $despacho = $puntosDelDespacho->first()->despacho;
                $colores = $despacho->colorClases();
            @endphp
            <div class="border-l-[3px] {{ $colores['borde'] }} pl-5">
                <h3 class="text-xs font-semibold {{ $colores['texto'] }} uppercase tracking-wider mb-3">
                    {{ $despacho->nombre }}
                </h3>
                <div class="space-y-4">
                    @foreach ($puntosDelDespacho as $punto)
                        @if ($punto->tipo_punto === 'tabla_sierju')
                            <div>
                                <span class="text-sm font-semibold {{ $colores['texto'] }}">
                                    {{ $seccion->codigo }}.{{ $punto->numero_orden }} &mdash; SIERJU
                                </span>
                                <div class="overflow-x-auto border border-stone-200 rounded-xl mt-2 bg-white">
                                    <table class="min-w-full text-sm text-left">
                                        @include('sesiones.partials._encabezado-tabla', ['config' => $configSierju, 'mostrarDespachoEnFila' => false])
                                        <tbody class="divide-y divide-stone-100">
                                            @foreach ($punto->filas as $fila)
                                                @include('sesiones.partials._fila-solo-lectura', ['config' => $configSierju, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="flex gap-3">
                                <span class="text-sm font-semibold {{ $colores['texto'] }} flex-shrink-0 mt-0.5 font-display">
                                    {{ $seccion->codigo }}.{{ $punto->numero_orden }}
                                </span>
                                <div class="text-base text-stone-800 leading-relaxed contenido-enriquecido flex-1">
                                    {!! $punto->contenido_html !!}
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif
