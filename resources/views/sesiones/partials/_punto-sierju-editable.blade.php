@php
    $colores = auth()->user()->despacho->colorClases();
    $bloqueadoPorOtro = $punto->id && $punto->estaBloqueado() && $punto->bloqueado_por !== auth()->id();
    $filas = $punto->filas ?? collect();
@endphp
<div class="border-l-4 {{ $bloqueadoPorOtro ? 'border-yellow-400 bg-yellow-50' : $colores['borde'].' '.$colores['fondo'] }} rounded-r-lg p-3"
    data-punto data-punto-id="{{ $punto->id }}" data-tipo-punto="tabla_sierju" data-tabla-contenedor
    @if ($bloqueadoPorOtro) data-bloqueado-por-otro @endif>
    <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-semibold {{ $colores['texto'] }}" data-etiqueta>{{ $seccion->codigo }}.{{ $punto->numero_orden }} &mdash; SIERJU</span>
        <div class="flex items-center gap-2">
            @unless ($bloqueadoPorOtro)
                <span class="cursor-grab text-gray-400" data-grip draggable="true" title="Arrastrar para reordenar">&#10021;</span>
                <button type="button" data-accion="eliminar-punto" class="text-gray-400 hover:text-red-500" title="Eliminar punto">&#128465;</button>
            @endunless
        </div>
    </div>

    <p class="text-xs rounded border px-2 py-1 mb-2 {{ $bloqueadoPorOtro ? 'text-yellow-700 bg-yellow-50 border-yellow-200' : 'hidden' }}"
        data-mensaje-bloqueo-tabla data-punto-id="{{ $punto->id }}" data-estado-bloqueo="{{ $bloqueadoPorOtro ? 'ocupado' : '' }}">
        <span data-texto-bloqueo>{{ $bloqueadoPorOtro ? $punto->bloqueadoPor->nombre.' está editando esto ahora mismo.' : '' }}</span>
        <button type="button" data-accion="actualizar-pagina" class="underline font-medium ml-1">{{ $bloqueadoPorOtro ? 'Reintentar' : 'Actualizar' }}</button>
    </p>

    @unless ($bloqueadoPorOtro)
        <div class="flex justify-end mb-2">
            <button type="button" data-accion="agregar-fila" data-punto-id="{{ $punto->id }}"
                class="text-xs text-blue-600 border border-blue-200 rounded px-2 py-1 hover:bg-blue-50 bg-white">
                + Agregar fila
            </button>
        </div>
    @endunless

    <p class="text-gray-500 text-sm italic mb-2 {{ $filas->isNotEmpty() ? 'hidden' : '' }}" data-mensaje-vacio>
        Sin filas todavía.
    </p>

    <div class="overflow-x-auto border border-gray-200 rounded-lg bg-white {{ $filas->isEmpty() ? 'hidden' : '' }}" data-tabla-wrapper>
        <table class="min-w-full text-sm text-left text-gray-700">
            @include('sesiones.partials._encabezado-tabla', ['config' => $configSierju, 'mostrarDespachoEnFila' => false])
            <tbody data-lista-filas data-punto-id="{{ $punto->id }}">
                @foreach ($filas as $fila)
                    @if (! $bloqueadoPorOtro)
                        @include('sesiones.partials._fila-editable', ['config' => $configSierju, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                    @else
                        @include('sesiones.partials._fila-solo-lectura', ['config' => $configSierju, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>

    @unless ($bloqueadoPorOtro)
        <template data-plantilla-fila>
            <table><tbody>
                @php $filaPlantilla = (object) ['id' => '', 'datos' => []]; @endphp
                @include('sesiones.partials._fila-editable', ['config' => $configSierju, 'fila' => $filaPlantilla, 'mostrarDespachoEnFila' => false])
            </tbody></table>
        </template>
    @endunless
</div>
