@php $colores = $fila->despacho->colorClases(); @endphp
<tr class="border-t border-stone-100 border-l-[3px] {{ $colores['borde'] }}">
    @if ($mostrarDespachoEnFila ?? false)
        <td class="td-cell">
            <span class="badge {{ $colores['insignia'] }}">
                {{ $fila->despacho->nombre }}
            </span>
        </td>
    @endif
    @foreach ($config['columnas'] as $columna)
        <td class="td-cell {{ in_array($columna['clave'], ['radicado', 'no_proceso']) ? 'font-mono tabular-nums whitespace-nowrap' : '' }}">{{ $fila->datos[$columna['clave']] ?? '' }}</td>
    @endforeach
    @if (isset($config['campo_decision']))
        <td class="td-cell">{{ $fila->datos[$config['campo_decision']['clave']] ?? '' }}</td>
    @endif
    <td class="td-cell"></td>
</tr>
