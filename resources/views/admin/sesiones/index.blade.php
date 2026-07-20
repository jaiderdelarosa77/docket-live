@extends('admin.layout')

@section('titulo', 'Sesiones')

@section('admin-contenido')
<h1 class="text-lg font-semibold text-gray-800 mb-4">Sesiones (activas e históricas)</h1>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden overflow-x-auto">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr>
                <th class="px-3 py-2">Fecha</th>
                <th class="px-3 py-2">Estado</th>
                <th class="px-3 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($sesiones as $sesion)
                <tr class="border-t border-gray-100">
                    <td class="px-3 py-2">{{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}</td>
                    <td class="px-3 py-2">
                        @if ($sesion->estado === 'abierta')
                            <span class="text-xs text-green-700 bg-green-50 border border-green-200 rounded-full px-2 py-0.5">Abierta</span>
                        @else
                            <span class="text-xs text-gray-500 bg-gray-100 border border-gray-200 rounded-full px-2 py-0.5">Cerrada</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-right whitespace-nowrap">
                        <a href="{{ route('sesiones.mostrar', $sesion) }}" class="text-blue-600 hover:underline">Ver</a>
                        @if ($sesion->estado === 'abierta')
                            <form method="POST" action="{{ route('admin.sesiones.cerrar', $sesion) }}" class="inline"
                                onsubmit="return confirm('¿Forzar el cierre de esta sesión y abrir la siguiente?');">
                                @csrf
                                <button type="submit" class="text-red-600 hover:underline ml-2">Forzar cierre</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.sesiones.reabrir', $sesion) }}" class="inline"
                                onsubmit="return confirm('¿Reabrir esta sesión? Se cerrará la que esté abierta en este momento, si hay una.');">
                                @csrf
                                <button type="submit" class="text-blue-600 hover:underline ml-2">Reabrir</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
