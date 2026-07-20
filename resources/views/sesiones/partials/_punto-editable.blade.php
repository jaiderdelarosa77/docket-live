@php
    $colores = auth()->user()->despacho->colorClases();
    $bloqueadoPorOtro = $punto->id && $punto->estaBloqueado() && $punto->bloqueado_por !== auth()->id();
@endphp
<div class="flex items-start gap-3 border-l-[3px] rounded-r-xl p-3.5 transition-colors {{ $bloqueadoPorOtro ? 'border-amber-400 bg-amber-50/60' : $colores['borde'].' '.$colores['fondo'] }}"
    data-punto data-punto-id="{{ $punto->id }}" data-version="{{ $punto->version ?? 1 }}"
    @if ($bloqueadoPorOtro) data-bloqueado-por-otro @endif>
    <span class="{{ $bloqueadoPorOtro ? 'text-stone-300' : 'cursor-grab text-stone-300 hover:text-stone-500' }} mt-1 select-none"
        @unless ($bloqueadoPorOtro) data-grip draggable="true" title="Arrastrar para reordenar" @endunless>
        <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="18" r="1"/></svg>
    </span>
    <div class="flex-1 min-w-0">
        <span class="text-xs font-semibold {{ $colores['texto'] }} font-display" data-etiqueta>{{ $seccion->codigo }}.{{ $punto->numero_orden }}</span>

        <p class="badge mt-1.5 mb-1.5 {{ $bloqueadoPorOtro ? 'text-amber-800 bg-amber-100' : 'hidden' }}"
            data-mensaje-bloqueo data-estado-bloqueo="{{ $bloqueadoPorOtro ? 'ocupado' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" class="w-3 h-3 flex-shrink-0" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            <span data-texto-bloqueo>{{ $bloqueadoPorOtro ? $punto->bloqueadoPor->nombre.' está editando esto ahora mismo.' : '' }}</span>
            <button type="button" data-accion="actualizar-pagina" class="underline font-semibold ml-1">{{ $bloqueadoPorOtro ? 'Reintentar' : 'Actualizar' }}</button>
        </p>

        @if ($bloqueadoPorOtro)
            <div class="mt-1 text-sm text-stone-800 contenido-enriquecido" data-contenido-solo-lectura>{!! $punto->contenido_html !!}</div>
        @else
            <div class="flex items-center gap-1 my-1.5 flex-wrap" data-toolbar>
                <button type="button" data-cmd="bold" title="Negrita" class="inline-flex items-center justify-center w-7 h-7 text-xs font-bold text-stone-600 border border-stone-300 rounded-md hover:bg-white hover:border-stone-400 bg-white/60 transition-colors">N</button>
                <button type="button" data-cmd="italic" title="Cursiva" class="inline-flex items-center justify-center w-7 h-7 text-xs italic text-stone-600 border border-stone-300 rounded-md hover:bg-white hover:border-stone-400 bg-white/60 transition-colors">K</button>
                <button type="button" data-cmd="imagen" title="Insertar imagen" class="inline-flex items-center justify-center w-7 h-7 text-stone-600 border border-stone-300 rounded-md hover:bg-white hover:border-stone-400 bg-white/60 transition-colors">
                    <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/></svg>
                </button>
                <button type="button" data-cmd="tabla" title="Insertar tabla" class="inline-flex items-center justify-center w-7 h-7 text-stone-600 border border-stone-300 rounded-md hover:bg-white hover:border-stone-400 bg-white/60 transition-colors">
                    <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 3v18"/></svg>
                </button>
                <input type="file" accept="image/*" class="hidden" data-input-imagen>
                <span class="ml-auto text-xs italic text-stone-500" data-estado-guardado></span>
            </div>
            <div data-editor-contenido>{!! $punto->contenido_html !!}</div>
            <div class="hidden mt-1 text-sm text-stone-800 contenido-enriquecido" data-contenido-solo-lectura></div>
        @endif
    </div>
    @unless ($bloqueadoPorOtro)
        <button type="button" data-accion="eliminar-punto" class="text-stone-300 hover:text-red-600 mt-1 transition-colors" title="Eliminar punto">
            <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-.87 13.14A2 2 0 0 1 16.14 21H7.86a2 2 0 0 1-2-1.86L5 6"/></svg>
        </button>
    @endunless
</div>
