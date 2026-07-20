@extends('admin.layout')

@section('titulo', 'Despachos')

@section('admin-contenido')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-lg font-semibold text-gray-800">Despachos</h1>
    <a href="{{ route('admin.despachos.create') }}" class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-3 py-1.5">+ Nuevo despacho</a>
</div>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden overflow-x-auto">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr>
                <th class="px-3 py-2">Código</th>
                <th class="px-3 py-2">Nombre</th>
                <th class="px-3 py-2">Estado</th>
                <th class="px-3 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($despachos as $despacho)
                <tr class="border-t border-gray-100">
                    <td class="px-3 py-2 font-medium">{{ $despacho->codigo }}</td>
                    <td class="px-3 py-2">{{ $despacho->nombre }}</td>
                    <td class="px-3 py-2">
                        @if ($despacho->activo)
                            <span class="text-xs text-green-700 bg-green-50 border border-green-200 rounded-full px-2 py-0.5">Activo</span>
                        @else
                            <span class="text-xs text-gray-500 bg-gray-100 border border-gray-200 rounded-full px-2 py-0.5">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-right whitespace-nowrap">
                        <a href="{{ route('admin.despachos.edit', $despacho) }}" class="text-blue-600 hover:underline">Editar</a>
                        <form method="POST" action="{{ route('admin.despachos.alternar-activo', $despacho) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-gray-600 hover:underline ml-2">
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
