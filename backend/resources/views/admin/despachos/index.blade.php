@extends('admin.layout')

@section('titulo', 'Despachos')

@section('admin-contenido')
<div class="flex items-center justify-between mb-4">
    <h2 class="text-lg font-semibold text-stone-800">Despachos</h2>
    <a href="{{ route('admin.despachos.create') }}" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nuevo despacho
    </a>
</div>

<div class="card overflow-hidden overflow-x-auto">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-stone-50 border-b border-stone-200">
            <tr>
                <th class="th-cell">Código</th>
                <th class="th-cell">Nombre</th>
                <th class="th-cell">Estado</th>
                <th class="th-cell"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach ($despachos as $despacho)
                <tr class="hover:bg-stone-50/70 transition-colors">
                    <td class="td-cell font-medium text-stone-900 font-display">{{ $despacho->codigo }}</td>
                    <td class="td-cell">{{ $despacho->nombre }}</td>
                    <td class="td-cell">
                        @if ($despacho->activo)
                            <span class="badge badge-dot text-teal-700 bg-teal-50">Activo</span>
                        @else
                            <span class="badge badge-dot text-stone-500 bg-stone-100">Inactivo</span>
                        @endif
                    </td>
                    <td class="td-cell text-right whitespace-nowrap">
                        <a href="{{ route('admin.despachos.edit', $despacho) }}" class="text-amber-700 hover:text-amber-800 font-medium hover:underline">Editar</a>
                        <form method="POST" action="{{ route('admin.despachos.alternar-activo', $despacho) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-stone-500 hover:text-stone-700 hover:underline ml-3">
                                {{ $despacho->activo ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
