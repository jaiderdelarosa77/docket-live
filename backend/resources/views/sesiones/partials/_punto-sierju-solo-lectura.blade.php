@php $colores = $despacho->colorClases(); @endphp
<div class="border-l-[3px] {{ $colores['borde'] }} {{ $colores['fondo'] }} rounded-r-xl p-3.5">
    <span class="text-xs font-semibold {{ $colores['texto'] }} font-display">{{ $seccion->codigo }}.{{ $punto->numero_orden }} &mdash; SIERJU</span>

    <div class="overflow-x-auto border border-stone-200 rounded-xl bg-white mt-2">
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
