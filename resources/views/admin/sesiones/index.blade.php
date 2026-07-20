@extends('admin.layout')

@section('titulo', 'Sesiones')

@section('admin-contenido')
<h2 class="text-lg font-semibold text-stone-800 mb-4">Sesiones (activas e históricas)</h2>

<div class="card overflow-hidden overflow-x-auto">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-stone-50 border-b border-stone-200">
            <tr>
                <th class="th-cell">Fecha</th>
                <th class="th-cell">Estado</th>
                <th class="th-cell"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach ($sesiones as $sesion)
                <tr class="hover:bg-stone-50/70 transition-colors">
                    <td class="td-cell font-medium text-stone-900">{{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}</td>
                    <td class="td-cell">
                        @if ($sesion->estado === 'abierta')
                            <span class="badge badge-dot text-teal-700 bg-teal-50">Abierta</span>
                        @else
                            <span class="badge badge-dot text-stone-500 bg-stone-100">Cerrada</span>
                        @endif
                    </td>
                    <td class="td-cell text-right whitespace-nowrap">
                        <a href="{{ route('sesiones.mostrar', $sesion) }}" class="text-amber-700 hover:text-amber-800 font-medium hover:underline">Ver</a>
                        @if ($sesion->estado === 'abierta')
                            <form method="POST" action="{{ route('admin.sesiones.cerrar', $sesion) }}" class="inline"
                                data-confirmar="¿Forzar el cierre de esta sesión y abrir la siguiente?"
                                data-confirmar-texto="Forzar cierre" data-confirmar-peligroso="true">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-700 hover:underline ml-3">Forzar cierre</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.sesiones.reabrir', $sesion) }}" class="inline"
                                data-confirmar="¿Reabrir esta sesión? Se cerrará la que esté abierta en este momento, si hay una."
                                data-confirmar-texto="Reabrir">
                                @csrf
                                <button type="submit" class="text-amber-700 hover:text-amber-800 hover:underline ml-3">Reabrir</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
