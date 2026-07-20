@php $colores = auth()->user()->despacho->colorClases(); @endphp
<tr class="border-t border-stone-100 border-l-[3px] {{ $colores['borde'] }} align-top transition-colors hover:bg-stone-50/70" data-fila data-fila-id="{{ $fila->id }}">
    @if ($mostrarDespachoEnFila ?? false)
        <td class="td-cell">
            <span class="badge {{ $colores['insignia'] }}">
                {{ auth()->user()->despacho->nombre }} (tú)
            </span>
        </td>
    @endif
    @include('sesiones.partials._campos-fila', ['config' => $config, 'fila' => $fila])
    <td class="td-cell whitespace-nowrap">
        <div class="flex items-center gap-2.5">
            <span class="cursor-grab text-stone-300 hover:text-stone-500" data-grip draggable="true" title="Arrastrar para reordenar">
                <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="6" r="1"/><circle cx="9" cy="12" r="1"/><circle cx="9" cy="18" r="1"/><circle cx="15" cy="6" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="18" r="1"/></svg>
            </span>
            <span class="text-xs italic" data-estado-guardado></span>
            <button type="button" data-accion="eliminar-fila" class="text-stone-300 hover:text-red-600 transition-colors" title="Eliminar fila">
                <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0-.87 13.14A2 2 0 0 1 16.14 21H7.86a2 2 0 0 1-2-1.86L5 6"/></svg>
            </button>
        </div>
    </td>
</tr>
