@php $contenedorCompartido = $config['contenedor_compartido'] ?? false; @endphp

@if ($contenedorCompartido)
    @php $filas = optional($puntos->first())->filas ?? collect(); @endphp
    @if ($filas->isEmpty())
        <p class="text-gray-400 italic">Sin puntos para esta sesión.</p>
    @else
        <div class="overflow-x-auto border border-gray-200 rounded-lg">
            <table class="min-w-full text-sm text-left text-gray-700">
                @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => true])
                <tbody>
                    @foreach ($filas as $fila)
                        @include('sesiones.partials._fila-solo-lectura', ['config' => $config, 'fila' => $fila, 'mostrarDespachoEnFila' => true])
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@else
    @php $puntosConFilas = $puntos->filter(fn ($p) => $p->filas->isNotEmpty()); @endphp
    @if ($puntosConFilas->isEmpty())
        <p class="text-gray-400 italic">Sin puntos para esta sesión.</p>
    @else
        <div class="space-y-6">
            @foreach ($puntosConFilas as $puntoDelDespacho)
                @php
                    $despacho = $puntoDelDespacho->despacho;
                    $colores = $despacho->colorClases();
                @endphp
                <div class="border-l-4 {{ $colores['borde'] }} pl-4">
                    <h3 class="text-sm font-semibold {{ $colores['texto'] }} uppercase tracking-wide mb-2">
                        {{ $despacho->nombre }}
                    </h3>
                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="min-w-full text-sm text-left text-gray-700">
                            @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => false])
                            <tbody>
                                @foreach ($puntoDelDespacho->filas as $fila)
                                    @include('sesiones.partials._fila-solo-lectura', ['config' => $config, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endif
