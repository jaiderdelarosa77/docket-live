@extends('admin.layout')

@section('titulo', 'Bloqueos activos')

@section('admin-contenido')
<h2 class="text-lg font-semibold text-stone-800 mb-4">Bloqueos activos</h2>

@if ($puntos->isEmpty())
    <div class="card p-8 text-center">
        <p class="text-sm text-stone-500">No hay ningún bloqueo activo en este momento.</p>
    </div>
@else
    <div class="card overflow-hidden overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200">
                <tr>
                    <th class="th-cell">Sesión</th>
                    <th class="th-cell">Sección</th>
                    <th class="th-cell">Despacho</th>
                    <th class="th-cell">Bloqueado por</th>
                    <th class="th-cell">Vence</th>
                    <th class="th-cell"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($puntos as $punto)
                    <tr class="hover:bg-stone-50/70 transition-colors">
                        <td class="td-cell">{{ $punto->sesion->fecha_sala->toDateString() }}</td>
                        <td class="td-cell font-medium text-stone-900 font-display">{{ $punto->seccion->codigo }}</td>
                        <td class="td-cell">{{ $punto->despacho->nombre ?? 'Compartido (SIERJU)' }}</td>
                        <td class="td-cell">{{ $punto->bloqueadoPor->nombre ?? '—' }}</td>
                        <td class="td-cell">
                            <span class="badge badge-dot text-amber-800 bg-amber-100">{{ $punto->bloqueado_hasta->format('H:i:s') }}</span>
                        </td>
                        <td class="td-cell text-right">
                            <form method="POST" action="{{ route('admin.bloqueos.liberar', $punto) }}"
                                data-confirmar="¿Liberar este bloqueo? La persona que lo tiene perderá la edición en curso."
                                data-confirmar-texto="Liberar" data-confirmar-peligroso="true">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-700 hover:underline">Liberar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
