@php $contenedorCompartido = $config['contenedor_compartido'] ?? false; @endphp

@if ($contenedorCompartido)
    @php $filas = optional($puntos->first())->filas ?? collect(); @endphp
    @if ($filas->isEmpty())
        <p class="text-stone-400 italic text-sm">Sin puntos para esta sesión.</p>
    @else
        <div class="overflow-x-auto border border-stone-200 rounded-xl bg-white">
            <table class="min-w-full text-sm text-left">
                @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => true])
                <tbody class="divide-y divide-stone-100">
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
        <p class="text-stone-400 italic text-sm">Sin puntos para esta sesión.</p>
    @else
        <div class="space-y-8">
            @foreach ($puntosConFilas as $puntoDelDespacho)
                @php
                    $despacho = $puntoDelDespacho->despacho;
                    $colores = $despacho->colorClases();
                @endphp
                <div class="border-l-[3px] {{ $colores['borde'] }} pl-5">
                    <h3 class="text-xs font-semibold {{ $colores['texto'] }} uppercase tracking-wider mb-3">
                        {{ $despacho->nombre }}
                    </h3>
                    <div class="overflow-x-auto border border-stone-200 rounded-xl bg-white">
                        <table class="min-w-full text-sm text-left">
                            @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => false])
                            <tbody class="divide-y divide-stone-100">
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
