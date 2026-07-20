@php
    $colores = auth()->user()->despacho->colorClases();
    $bloqueadoPorOtro = $punto->id && $punto->estaBloqueado() && $punto->bloqueado_por !== auth()->id();
    $filas = $punto->filas ?? collect();
@endphp
<div class="border-l-[3px] rounded-r-xl p-3.5 transition-colors {{ $bloqueadoPorOtro ? 'border-amber-400 bg-amber-50/60' : $colores['borde'].' '.$colores['fondo'] }}"
    data-punto data-punto-id="{{ $punto->id }}" data-tipo-punto="tabla_sierju" data-tabla-contenedor
    @if ($bloqueadoPorOtro) data-bloqueado-por-otro @endif>
    <div class="flex items-center justify-between mb-2.5">
        <span class="text-xs font-semibold {{ $colores['texto'] }} font-display" data-etiqueta>{{ $seccion->codigo }}.{{ $punto->numero_orden }} &mdash; SIERJU</span>
        <div class="flex items-center gap-3">
            @unless ($bloqueadoPorOtro)
                <span class="cursor-grab text-stone-300 hover:text-stone-500" data-grip draggable="true" title="Arrastrar para reordenar">
                    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="18" r="1"/></svg>
                </span>
                <button type="button" data-accion="eliminar-punto" class="text-stone-300 hover:text-red-600 transition-colors" title="Eliminar punto">
                    <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-.87 13.14A2 2 0 0 1 16.14 21H7.86a2 2 0 0 1-2-1.86L5 6"/></svg>
                </button>
            @endunless
        </div>
    </div>

    <p class="badge mb-2.5 {{ $bloqueadoPorOtro ? 'text-amber-800 bg-amber-100' : 'hidden' }}"
        data-mensaje-bloqueo-tabla data-punto-id="{{ $punto->id }}" data-estado-bloqueo="{{ $bloqueadoPorOtro ? 'ocupado' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" class="w-3 h-3 flex-shrink-0" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        <span data-texto-bloqueo>{{ $bloqueadoPorOtro ? $punto->bloqueadoPor->nombre.' está editando esto ahora mismo.' : '' }}</span>
        <button type="button" data-accion="actualizar-pagina" class="underline font-semibold ml-1">{{ $bloqueadoPorOtro ? 'Reintentar' : 'Actualizar' }}</button>
    </p>

    @unless ($bloqueadoPorOtro)
        <div class="flex justify-end mb-2.5">
            <button type="button" data-accion="agregar-fila" data-punto-id="{{ $punto->id }}" class="btn-add">
                <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                Agregar fila
            </button>
        </div>
    @endunless

    <p class="text-stone-400 italic text-sm mb-2 {{ $filas->isNotEmpty() ? 'hidden' : '' }}" data-mensaje-vacio>
        Sin filas todavía.
    </p>

    <div class="overflow-x-auto border border-stone-200 rounded-xl bg-white {{ $filas->isEmpty() ? 'hidden' : '' }}" data-tabla-wrapper>
        <table class="min-w-full text-sm text-left">
            @include('sesiones.partials._encabezado-tabla', ['config' => $configSierju, 'mostrarDespachoEnFila' => false])
            <tbody data-lista-filas data-punto-id="{{ $punto->id }}" class="divide-y divide-stone-100">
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
