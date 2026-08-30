{{-- Celdas de datos de una fila (editable). Espera $config y $fila. --}}
@foreach ($config['columnas'] as $columna)
    @php $esCodigo = in_array($columna['clave'], ['radicado', 'no_proceso']); @endphp
    <td class="td-cell">
        @if ($columna['tipo'] === 'fecha')
            <input type="date" data-campo="{{ $columna['clave'] }}" value="{{ $fila->datos[$columna['clave']] ?? '' }}"
                class="input px-2 py-1.5">
        @elseif ($columna['tipo'] === 'seleccion')
            <select data-campo="{{ $columna['clave'] }}" class="input px-2 py-1.5">
                <option value="">&mdash;</option>
                @foreach ($columna['opciones'] as $opcion)
                    <option value="{{ $opcion }}" @selected(($fila->datos[$columna['clave']] ?? '') === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>
        @elseif ($columna['tipo'] === 'texto_largo')
            <textarea data-campo="{{ $columna['clave'] }}" rows="2"
                class="input px-2 py-1.5">{{ $fila->datos[$columna['clave']] ?? '' }}</textarea>
        @else
            <input type="text" data-campo="{{ $columna['clave'] }}" value="{{ $fila->datos[$columna['clave']] ?? '' }}"
                class="input px-2 py-1.5 {{ $esCodigo ? 'font-mono' : '' }}">
        @endif
    </td>
@endforeach
@if (isset($config['campo_decision']))
    @php $campo = $config['campo_decision']; @endphp
    <td class="td-cell">
        <textarea data-campo="{{ $campo['clave'] }}" rows="2"
            class="input px-2 py-1.5">{{ $fila->datos[$campo['clave']] ?? '' }}</textarea>
    </td>
@endif
