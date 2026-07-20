@php
    $colores = auth()->user()->despacho->colorClases();
    $bloqueadoPorOtro = $punto->id && $punto->estaBloqueado() && $punto->bloqueado_por !== auth()->id();
@endphp
<div class="flex items-start gap-2 border-l-4 {{ $bloqueadoPorOtro ? 'border-yellow-400 bg-yellow-50' : $colores['borde'].' '.$colores['fondo'] }} rounded-r-lg p-3"
    data-punto data-punto-id="{{ $punto->id }}" data-version="{{ $punto->version ?? 1 }}"
    @if ($bloqueadoPorOtro) data-bloqueado-por-otro @endif>
    <span class="{{ $bloqueadoPorOtro ? 'text-gray-300' : 'cursor-grab text-gray-400' }} mt-1 select-none"
        @unless ($bloqueadoPorOtro) data-grip draggable="true" title="Arrastrar para reordenar" @endunless>&#10021;</span>
    <div class="flex-1 min-w-0">
        <span class="text-xs font-semibold {{ $colores['texto'] }}" data-etiqueta>{{ $seccion->codigo }}.{{ $punto->numero_orden }}</span>

        <p class="text-xs rounded border px-2 py-1 mt-1 mb-1 {{ $bloqueadoPorOtro ? 'text-yellow-700 bg-yellow-50 border-yellow-200' : 'hidden' }}"
            data-mensaje-bloqueo data-estado-bloqueo="{{ $bloqueadoPorOtro ? 'ocupado' : '' }}">
            <span data-texto-bloqueo>{{ $bloqueadoPorOtro ? $punto->bloqueadoPor->nombre.' está editando esto ahora mismo.' : '' }}</span>
            <button type="button" data-accion="actualizar-pagina" class="underline font-medium ml-1">{{ $bloqueadoPorOtro ? 'Reintentar' : 'Actualizar' }}</button>
        </p>

        @if ($bloqueadoPorOtro)
            <div class="mt-1 text-sm text-gray-800 contenido-enriquecido" data-contenido-solo-lectura>{!! $punto->contenido_html !!}</div>
        @else
            <div class="flex items-center gap-1 my-1 flex-wrap" data-toolbar>
                <button type="button" data-cmd="bold" class="px-2 py-0.5 text-xs font-bold border border-gray-300 rounded hover:bg-gray-100 bg-white">N</button>
                <button type="button" data-cmd="italic" class="px-2 py-0.5 text-xs italic border border-gray-300 rounded hover:bg-gray-100 bg-white">K</button>
                <button type="button" data-cmd="imagen" class="px-2 py-0.5 text-xs border border-gray-300 rounded hover:bg-gray-100 bg-white">Imagen</button>
                <button type="button" data-cmd="tabla" class="px-2 py-0.5 text-xs border border-gray-300 rounded hover:bg-gray-100 bg-white">Tabla</button>
                <input type="file" accept="image/*" class="hidden" data-input-imagen>
                <span class="ml-auto text-xs italic" data-estado-guardado></span>
            </div>
            <div data-editor-contenido>{!! $punto->contenido_html !!}</div>
            <div class="hidden mt-1 text-sm text-gray-800 contenido-enriquecido" data-contenido-solo-lectura></div>
        @endif
    </div>
    @unless ($bloqueadoPorOtro)
        <button type="button" data-accion="eliminar-punto" class="text-gray-400 hover:text-red-500 mt-1" title="Eliminar punto">
            &#128465;
        </button>
    @endunless
</div>
