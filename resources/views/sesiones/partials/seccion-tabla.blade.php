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

<div id="seccion-{{ $seccion->id }}" class="bg-white border border-gray-200 rounded-lg overflow-hidden scroll-mt-20" data-tabla-contenedor>
    <div class="px-4 py-3 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
        <h2 class="font-semibold text-gray-800">{{ $seccion->codigo }} &mdash; {{ $seccion->titulo }}</h2>
        @if ($miDespachoId && ! $bloqueadoPorOtro)
            <button type="button" data-accion="agregar-fila" data-seccion-id="{{ $seccion->id }}"
                class="text-sm text-blue-600 border border-blue-200 rounded-lg px-3 py-1.5 hover:bg-blue-50">
                + Agregar fila
            </button>
        @endif
    </div>

    <div class="p-4 space-y-6">
        @if ($miDespachoId)
            <p class="text-xs rounded border p-2 mb-2 {{ $bloqueadoPorOtro ? 'text-yellow-700 bg-yellow-50 border-yellow-200' : 'hidden' }}"
                data-mensaje-bloqueo-tabla data-punto-id="{{ optional($contenedorPropio)->id }}" data-estado-bloqueo="{{ $bloqueadoPorOtro ? 'ocupado' : '' }}">
                <span data-texto-bloqueo>{{ $bloqueadoPorOtro ? $contenedorPropio->bloqueadoPor->nombre.' está editando esta tabla ahora mismo.' : '' }}</span>
                <button type="button" data-accion="actualizar-pagina" class="underline font-medium ml-1">{{ $bloqueadoPorOtro ? 'Reintentar' : 'Actualizar' }}</button>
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
                    <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $colores['insignia'] }} mb-2">
                        {{ $usuario->despacho->nombre }} (tú)
                    </span>

                    <p class="text-gray-500 text-sm italic mb-2 {{ $misFilas->isNotEmpty() ? 'hidden' : '' }}" data-mensaje-vacio>
                        Sin puntos para esta sesión.
                    </p>

                    <div class="overflow-x-auto border {{ $colores['borde'] }} rounded-lg {{ $misFilas->isEmpty() ? 'hidden' : '' }}" data-tabla-wrapper>
                        <table class="min-w-full text-sm text-left text-gray-700">
                            @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => false])
                            <tbody data-lista-filas data-seccion-id="{{ $seccion->id }}" data-punto-id="{{ optional($contenedorPropio)->id }}">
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
                    <span class="inline-block text-xs font-medium px-2 py-1 rounded {{ $colores['insignia'] }} mb-2">
                        {{ $despacho->nombre }}
                    </span>
                    <div class="overflow-x-auto border {{ $colores['borde'] }} rounded-lg">
                        <table class="min-w-full text-sm text-left text-gray-700">
                            @include('sesiones.partials._encabezado-tabla', ['config' => $config, 'mostrarDespachoEnFila' => false])
                            <tbody>
                                @foreach ($puntoDelDespacho->filas as $fila)
                                    @include('sesiones.partials._fila-solo-lectura', ['config' => $config, 'fila' => $fila, 'mostrarDespachoEnFila' => false])
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

        @if (! $miDespachoId && $otrosPuntosConFilas->isEmpty())
            <p class="text-gray-500 text-sm italic">Sin puntos para esta sesión.</p>
        @endif
    </div>
</div>
