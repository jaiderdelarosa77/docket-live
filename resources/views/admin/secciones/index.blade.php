@extends('admin.layout')

@section('titulo', 'Secciones')

@section('admin-contenido')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-lg font-semibold text-gray-800">Catálogo de secciones</h1>
    <a href="{{ route('admin.secciones.create') }}" class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-3 py-1.5">+ Nueva sección</a>
</div>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden overflow-x-auto">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr>
                <th class="px-3 py-2">Orden</th>
                <th class="px-3 py-2">Código</th>
                <th class="px-3 py-2">Título</th>
                <th class="px-3 py-2">Tipo de contenido</th>
                <th class="px-3 py-2">Despachos</th>
                <th class="px-3 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($secciones as $seccion)
                <tr class="border-t border-gray-100">
                    <td class="px-3 py-2">{{ $seccion->orden }}</td>
                    <td class="px-3 py-2 font-medium">{{ $seccion->codigo }}</td>
                    <td class="px-3 py-2">{{ $seccion->titulo }}</td>
                    <td class="px-3 py-2">{{ $seccion->tipo_contenido }}</td>
                    <td class="px-3 py-2 text-xs text-gray-600">
                        {{ $seccion->despachos->pluck('codigo')->implode(', ') ?: '— (nadie puede escribir aquí)' }}
                    </td>
                    <td class="px-3 py-2 text-right whitespace-nowrap">
                        <a href="{{ route('admin.secciones.edit', $seccion) }}" class="text-blue-600 hover:underline">Editar</a>
                        <form method="POST" action="{{ route('admin.secciones.destroy', $seccion) }}" class="inline"
                            onsubmit="return confirm('¿Eliminar esta sección? Solo funciona si no tiene puntos guardados.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline ml-2">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
