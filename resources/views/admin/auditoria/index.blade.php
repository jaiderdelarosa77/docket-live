@extends('admin.layout')

@section('titulo', 'Auditoría')

@section('admin-contenido')
<h2 class="text-lg font-semibold text-stone-800 mb-4">Auditoría de puntos</h2>

<form method="GET" action="{{ route('admin.auditoria.index') }}" class="mb-4 flex items-center gap-2">
    <label class="text-sm text-stone-600">Sesión:</label>
    <select name="sesion_id" onchange="this.form.submit()" class="input max-w-xs">
        @foreach ($sesiones as $sesion)
            <option value="{{ $sesion->id }}" @selected($sesion->id === $sesionId)>
                {{ $sesion->fecha_sala->toDateString() }} ({{ $sesion->estado === 'abierta' ? 'abierta' : 'cerrada' }})
            </option>
        @endforeach
    </select>
</form>

@if ($puntos->isEmpty())
    <div class="card p-8 text-center">
        <p class="text-sm text-stone-500">No hay puntos para esta sesión.</p>
    </div>
@else
    <div class="card overflow-hidden overflow-x-auto">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-stone-50 border-b border-stone-200">
                <tr>
                    <th class="th-cell">Sección</th>
                    <th class="th-cell">Despacho</th>
                    <th class="th-cell">#</th>
                    <th class="th-cell">Creado por</th>
                    <th class="th-cell">Creado</th>
                    <th class="th-cell">Actualizado por</th>
                    <th class="th-cell">Actualizado</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @foreach ($puntos as $punto)
                    <tr class="hover:bg-stone-50/70 transition-colors">
                        <td class="td-cell font-medium text-stone-900 font-display">{{ $punto->seccion->codigo }}</td>
                        <td class="td-cell">{{ $punto->despacho->nombre ?? 'Compartido' }}</td>
                        <td class="td-cell">{{ $punto->numero_orden }}</td>
                        <td class="td-cell">{{ $punto->creadoPor->nombre ?? '—' }}</td>
                        <td class="td-cell text-stone-500">{{ $punto->created_at->format('d/m/Y H:i') }}</td>
                        <td class="td-cell">{{ $punto->actualizadoPor->nombre ?? '—' }}</td>
                        <td class="td-cell text-stone-500">{{ $punto->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
