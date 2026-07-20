@php $colores = $despacho->colorClases(); @endphp
<div class="border-l-4 {{ $colores['borde'] }} {{ $colores['fondo'] }} rounded-r-lg p-3">
    <span class="text-xs font-semibold {{ $colores['texto'] }}">{{ $seccion->codigo }}.{{ $punto->numero_orden }} &mdash; SIERJU</span>

    <div class="overflow-x-auto border border-gray-200 rounded-lg bg-white mt-1">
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
