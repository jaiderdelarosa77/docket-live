@extends('admin.layout')

@section('titulo', $despacho->exists ? 'Editar despacho' : 'Nuevo despacho')

@section('admin-contenido')
<h1 class="text-lg font-semibold text-gray-800 mb-4">{{ $despacho->exists ? 'Editar despacho' : 'Nuevo despacho' }}</h1>

<form method="POST"
    action="{{ $despacho->exists ? route('admin.despachos.update', $despacho) : route('admin.despachos.store') }}"
    class="bg-white border border-gray-200 rounded-lg p-5 max-w-lg space-y-4">
    @csrf
    @if ($despacho->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Código</label>
        <input type="text" name="codigo" value="{{ old('codigo', $despacho->codigo) }}" placeholder="Ej. D04"
            class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $despacho->nombre) }}"
            class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div class="flex gap-2">
        <button type="submit" class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-4 py-2">Guardar</button>
        <a href="{{ route('admin.despachos.index') }}" class="text-sm text-gray-600 px-4 py-2">Cancelar</a>
    </div>
</form>
@endsection
