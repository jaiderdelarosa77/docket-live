@extends('admin.layout')

@section('titulo', 'Bloqueos activos')

@section('admin-contenido')
<h1 class="text-lg font-semibold text-gray-800 mb-4">Bloqueos activos</h1>

@if ($puntos->isEmpty())
    <p class="text-sm text-gray-500">No hay ningún bloqueo activo en este momento.</p>
@else
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-3 py-2">Sesión</th>
                    <th class="px-3 py-2">Sección</th>
                    <th class="px-3 py-2">Despacho</th>
                    <th class="px-3 py-2">Bloqueado por</th>
                    <th class="px-3 py-2">Vence</th>
                    <th class="px-3 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($puntos as $punto)
                    <tr class="border-t border-gray-100">
                        <td class="px-3 py-2">{{ $punto->sesion->fecha_sala->toDateString() }}</td>
                        <td class="px-3 py-2">{{ $punto->seccion->codigo }}</td>
                        <td class="px-3 py-2">{{ $punto->despacho->nombre ?? 'Compartido (SIERJU)' }}</td>
                        <td class="px-3 py-2">{{ $punto->bloqueadoPor->nombre ?? '—' }}</td>
                        <td class="px-3 py-2">{{ $punto->bloqueado_hasta->format('H:i:s') }}</td>
                        <td class="px-3 py-2 text-right">
                            <form method="POST" action="{{ route('admin.bloqueos.liberar', $punto) }}"
                                onsubmit="return confirm('¿Liberar este bloqueo?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Liberar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
