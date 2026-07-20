{{-- Celdas de datos de una fila (editable). Espera $config y $fila. --}}
@foreach ($config['columnas'] as $columna)
    <td class="px-2 py-1.5 align-top">
        @if ($columna['tipo'] === 'fecha')
            <input type="date" data-campo="{{ $columna['clave'] }}" value="{{ $fila->datos[$columna['clave']] ?? '' }}"
                class="w-full text-sm border border-gray-300 rounded px-2 py-1">
        @elseif ($columna['tipo'] === 'seleccion')
            <select data-campo="{{ $columna['clave'] }}" class="w-full text-sm border border-gray-300 rounded px-2 py-1">
                <option value="">&mdash;</option>
                @foreach ($columna['opciones'] as $opcion)
                    <option value="{{ $opcion }}" @selected(($fila->datos[$columna['clave']] ?? '') === $opcion)>{{ $opcion }}</option>
                @endforeach
            </select>
        @elseif ($columna['tipo'] === 'texto_largo')
            <textarea data-campo="{{ $columna['clave'] }}" rows="2"
                class="w-full text-sm border border-gray-300 rounded px-2 py-1">{{ $fila->datos[$columna['clave']] ?? '' }}</textarea>
        @else
            <input type="text" data-campo="{{ $columna['clave'] }}" value="{{ $fila->datos[$columna['clave']] ?? '' }}"
                class="w-full text-sm border border-gray-300 rounded px-2 py-1">
        @endif
    </td>
@endforeach
@if (isset($config['campo_decision']))
    @php $campo = $config['campo_decision']; @endphp
    <td class="px-2 py-1.5 align-top">
        <textarea data-campo="{{ $campo['clave'] }}" rows="2"
            class="w-full text-sm border border-gray-300 rounded px-2 py-1">{{ $fila->datos[$campo['clave']] ?? '' }}</textarea>
    </td>
@endif
