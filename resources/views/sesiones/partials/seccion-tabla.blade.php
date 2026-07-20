@php
    $usuario = auth()->user();
    $miDespachoId = ($soloLectura ?? false) ? null : $usuario->despacho_id;

    $contenedorPropio = $miDespachoId ? $puntos->firstWhere('despacho_id', $miDespachoId) : null;

    // El bloqueo por heartbeat no aplica en modo solo lectura (sesión cerrada):
    // nadie puede escribir ahí de todas formas, así que mostrar "fulano está
    // editando esto" sería una banner sin sentido.
    $bloqueadoPorOtro = ! ($soloLectura ?? false)
        && $contenedorPropio
        && $contenedorPropio->estaBloqueado()
        && $contenedorPropio->bloqueado_por !== auth()->id();
@endphp

<div id="seccion-{{ $seccion->id }}" class="card overflow-hidden scroll-mt-24" data-tabla-contenedor>
    <div class="px-5 py-3.5 border-b border-stone-200 bg-stone-50/60 flex items-center justify-between gap-2.5">
        <div class="flex items-baseline gap-2.5">
            <span class="font-display text-xs font-semibold text-amber-700 tracking-wide">{{ $seccion->codigo }}</span>
            <h2 class="font-semibold text-stone-800">{{ $seccion->titulo }}</h2>
        </div>
        @if ($miDespachoId && ! $bloqueadoPorOtro)
            <button type="button" data-accion="agregar-fila" data-seccion-id="{{ $seccion->id }}" class="btn-add">
                <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                Agregar fila
            </button>
        @endif
    </div>

    <div class="p-5 space-y-8">
        @if ($miDespachoId)
            <p class="badge {{ $bloqueadoPorOtro ? 'text-amber-800 bg-amber-100' : 'hidden' }} mb-2"
                data-mensaje-bloqueo-tabla data-punto-id="{{ optional($contenedorPropio)->id }}" data-estado-bloqueo="{{ $bloqueadoPorOtro ? 'ocupado' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" class="w-3 h-3 flex-shrink-0" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                <span data-texto-bloqueo>{{ $bloqueadoPorOtro ? $contenedorPropio->bloqueadoPor->nombre.' está editando esta tabla ahora mismo.' : '' }}</span>
                <button type="button" data-accion="actualizar-pagina" class="underline font-semibold ml-1">{{ $bloqueadoPorOtro ? 'Reintentar' : 'Actualizar' }}</button>
            </p>
        @endif

        {{-- Vigilancias: un contenedor (Punto) por despacho. Mi bloque es editable;
             los de los demás despachos se muestran de solo lectura. --}}
        @php
                $misFilas = $contenedorPropio->filas ?? collect();
                $otrosPuntosConFilas = $puntos
                    ->reject(fn ($p) => $miDespachoId && $p->despacho_id === $miDespachoId)
                    ->filter(fn ($p) => $p->filas->isNotEmpty());
            @endphp

            @if ($miDespachoId)
                @php $colores = $usuario->despacho->colorClases(); @endphp
                <div data-tabla-contenedor>
                    <span class="badge {{ $colores['insignia'] }} mb-2.5">
                        {{ $usuario->despacho->nombre }} (tú)
                    </span>

                    <p class="text-stone-400 text-sm italic mb-2.5 {{ $misFilas->isNotEmpty() ? 'hidden' : '' }}" data-mensaje-vacio>
                        Sin puntos para esta sesión.
                    </p>

                    <div class="overflow-x-auto border {{ $colores['borde'] }} rounded-xl bg-white {{ $misFilas->isEmpty() ? 'hidden' : '' }}" data-tabla-wrapper>
                        <table class="min-w-full text-sm text-left">
                            @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => false])
                            <tbody data-lista-filas data-seccion-id="{{ $seccion->id }}" data-punto-id="{{ optional($contenedorPropio)->id }}" class="divide-y divide-stone-100">
                                @foreach ($misFilas as $fila)
                                    @if (! $bloqueadoPorOtro)
                                        @include('sesiones.partials._fila-editable', ['config' => $config, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                                    @else
                                        @include('sesiones.partials._fila-solo-lectura', ['config' => $config, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if (! $bloqueadoPorOtro)
                        <template data-plantilla-fila>
                            <table><tbody>
                                @php $filaPlantilla = (object) ['id' => '', 'datos' => []]; @endphp
                                @include('sesiones.partials._fila-editable', ['config' => $config, 'fila' => $filaPlantilla, 'mostrarDespachoEnFila' => false])
                            </tbody></table>
                        </template>
                    @endif
                </div>
            @endif

            @foreach ($otrosPuntosConFilas as $puntoDelDespacho)
                @php
                    $despacho = $puntoDelDespacho->despacho;
                    $colores = $despacho->colorClases();
                @endphp
                <div>
                    <span class="badge {{ $colores['insignia'] }} mb-2.5">
                        {{ $despacho->nombre }}
                    </span>
                    <div class="overflow-x-auto border {{ $colores['borde'] }} rounded-xl bg-white">
                        <table class="min-w-full text-sm text-left">
                            @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => false])
                            <tbody class="divide-y divide-stone-100">
                                @foreach ($puntoDelDespacho->filas as $fila)
                                    @include('sesiones.partials._fila-solo-lectura', ['config' => $config, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

        @if (! $miDespachoId && $otrosPuntosConFilas->isEmpty())
            <p class="text-stone-400 text-sm italic">Sin puntos para esta sesión.</p>
        @endif
    </div>
</div>
