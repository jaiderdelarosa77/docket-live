@php $colores = $fila->despacho->colorClases(); @endphp
<tr class="border-t border-gray-100 border-l-4 {{ $colores['borde'] }}">
    @if ($mostrarDespachoEnFila ?? false)
        <td class="px-2 py-1.5 align-top">
            <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $colores['insignia'] }}">
                {{ $fila->despacho->nombre }}
            </span>
        </td>
    @endif
    @foreach ($config['columnas'] as $columna)
        <td class="px-2 py-1.5 align-top text-sm text-gray-700">{{ $fila->datos[$columna['clave']] ?? '' }}</td>
    @endforeach
    @if (isset($config['campo_decision']))
        <td class="px-2 py-1.5 align-top text-sm text-gray-700">{{ $fila->datos[$config['campo_decision']['clave']] ?? '' }}</td>
    @endif
    <td class="px-2 py-1.5"></td>
</tr>
