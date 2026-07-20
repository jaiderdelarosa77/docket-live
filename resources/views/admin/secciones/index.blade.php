@extends('admin.layout')

@section('titulo', 'Secciones')

@section('admin-contenido')
<div class="flex items-center justify-between mb-4">
    <h2 class="text-lg font-semibold text-stone-800">Catálogo de secciones</h2>
    <a href="{{ route('admin.secciones.create') }}" class="btn btn-primary btn-sm">
        <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Nueva sección
    </a>
</div>

<div class="card overflow-hidden overflow-x-auto">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-stone-50 border-b border-stone-200">
            <tr>
                <th class="th-cell">Orden</th>
                <th class="th-cell">Código</th>
                <th class="th-cell">Título</th>
                <th class="th-cell">Tipo de contenido</th>
                <th class="th-cell">Despachos</th>
                <th class="th-cell"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach ($secciones as $seccion)
                <tr class="hover:bg-stone-50/70 transition-colors">
                    <td class="td-cell">{{ $seccion->orden }}</td>
                    <td class="td-cell font-medium text-stone-900 font-display">{{ $seccion->codigo }}</td>
                    <td class="td-cell">{{ $seccion->titulo }}</td>
                    <td class="td-cell">{{ $seccion->tipo_contenido }}</td>
                    <td class="td-cell text-xs text-stone-500">
                        {{ $seccion->despachos->pluck('codigo')->implode(', ') ?: '— (nadie puede escribir aquí)' }}
                    </td>
                    <td class="td-cell text-right whitespace-nowrap">
                        <a href="{{ route('admin.secciones.edit', $seccion) }}" class="text-amber-700 hover:text-amber-800 font-medium hover:underline">Editar</a>
                        <form method="POST" action="{{ route('admin.secciones.destroy', $seccion) }}" class="inline"
                            data-confirmar="¿Eliminar esta sección? Solo funciona si no tiene puntos guardados."
                            data-confirmar-texto="Eliminar" data-confirmar-peligroso="true">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700 hover:underline ml-3">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
