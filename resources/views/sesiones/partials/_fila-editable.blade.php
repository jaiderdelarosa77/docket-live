@php $colores = auth()->user()->despacho->colorClases(); @endphp
<tr class="border-t border-gray-100 border-l-4 {{ $colores['borde'] }} align-top" data-fila data-fila-id="{{ $fila->id }}">
    @if ($mostrarDespachoEnFila ?? false)
        <td class="px-2 py-1.5 align-top">
            <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $colores['insignia'] }}">
                {{ auth()->user()->despacho->nombre }} (tú)
            </span>
        </td>
    @endif
    @include('sesiones.partials._campos-fila', ['config' => $config, 'fila' => $fila])
    <td class="px-2 py-1.5 align-top whitespace-nowrap">
        <span class="cursor-grab text-gray-400 mr-2" data-grip draggable="true" title="Arrastrar para reordenar">&#10021;</span>
        <span class="text-xs italic mr-1" data-estado-guardado></span>
        <button type="button" data-accion="eliminar-fila" class="text-gray-400 hover:text-red-500" title="Eliminar fila">
            &#128465;
        </button>
    </td>
</tr>
