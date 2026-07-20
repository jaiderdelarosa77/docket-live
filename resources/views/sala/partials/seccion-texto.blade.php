@php $porDespacho = $puntos->groupBy('despacho_id'); @endphp

@if ($porDespacho->isEmpty())
    <p class="text-gray-400 italic">Sin puntos para esta sesión.</p>
@else
    <div class="space-y-6">
        @foreach ($porDespacho as $despachoId => $puntosDelDespacho)
            @php
                $despacho = $puntosDelDespacho->first()->despacho;
                $colores = $despacho->colorClases();
            @endphp
            <div class="border-l-4 {{ $colores['borde'] }} pl-4">
                <h3 class="text-sm font-semibold {{ $colores['texto'] }} uppercase tracking-wide mb-2">
                    {{ $despacho->nombre }}
                </h3>
                <div class="space-y-3">
                    @foreach ($puntosDelDespacho as $punto)
                        @if ($punto->tipo_punto === 'tabla_sierju')
                            <div>
                                <span class="text-sm font-semibold {{ $colores['texto'] }}">
                                    {{ $seccion->codigo }}.{{ $punto->numero_orden }} &mdash; SIERJU
                                </span>
                                <div class="overflow-x-auto border border-gray-200 rounded-lg mt-1">
                                    <table class="min-w-full text-sm text-left text-gray-700">
                                        @include('sesiones.partials._encabezado-tabla', ['config' => $configSierju, 'mostrarDespachoEnFila' => false])
                                        <tbody>
                                            @foreach ($punto->filas as $fila)
                                                @include('sesiones.partials._fila-solo-lectura', ['config' => $configSierju, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @else
                            <div class="flex gap-3">
                                <span class="text-sm font-semibold {{ $colores['texto'] }} flex-shrink-0 mt-0.5">
                                    {{ $seccion->codigo }}.{{ $punto->numero_orden }}
                                </span>
                                <div class="text-base text-gray-800 leading-relaxed contenido-enriquecido flex-1">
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
