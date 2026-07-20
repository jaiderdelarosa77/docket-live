@extends('admin.layout')

@section('titulo', 'Auditoría')

@section('admin-contenido')
<h1 class="text-lg font-semibold text-gray-800 mb-4">Auditoría de puntos</h1>

<form method="GET" action="{{ route('admin.auditoria.index') }}" class="mb-4">
    <label class="text-sm text-gray-600 mr-2">Sesión:</label>
    <select name="sesion_id" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded px-2 py-1">
        @foreach ($sesiones as $sesion)
            <option value="{{ $sesion->id }}" @selected($sesion->id === $sesionId)>
                {{ $sesion->fecha_sala->toDateString() }} ({{ $sesion->estado === 'abierta' ? 'abierta' : 'cerrada' }})
            </option>
        @endforeach
    </select>
</form>

@if ($puntos->isEmpty())
    <p class="text-sm text-gray-500">No hay puntos para esta sesión.</p>
@else
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                <tr>
                    <th class="px-3 py-2">Sección</th>
                    <th class="px-3 py-2">Despacho</th>
                    <th class="px-3 py-2">#</th>
                    <th class="px-3 py-2">Creado por</th>
                    <th class="px-3 py-2">Creado</th>
                    <th class="px-3 py-2">Actualizado por</th>
                    <th class="px-3 py-2">Actualizado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($puntos as $punto)
                    <tr class="border-t border-gray-100">
                        <td class="px-3 py-2">{{ $punto->seccion->codigo }}</td>
                        <td class="px-3 py-2">{{ $punto->despacho->nombre ?? 'Compartido' }}</td>
                        <td class="px-3 py-2">{{ $punto->numero_orden }}</td>
                        <td class="px-3 py-2">{{ $punto->creadoPor->nombre ?? '—' }}</td>
                        <td class="px-3 py-2">{{ $punto->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2">{{ $punto->actualizadoPor->nombre ?? '—' }}</td>
                        <td class="px-3 py-2">{{ $punto->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
