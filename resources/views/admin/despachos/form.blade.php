@extends('admin.layout')

@section('titulo', $despacho->exists ? 'Editar despacho' : 'Nuevo despacho')

@section('admin-contenido')
<h2 class="text-lg font-semibold text-stone-800 mb-4">{{ $despacho->exists ? 'Editar despacho' : 'Nuevo despacho' }}</h2>

<form method="POST"
    action="{{ $despacho->exists ? route('admin.despachos.update', $despacho) : route('admin.despachos.store') }}"
    class="card p-6 max-w-lg space-y-4">
    @csrf
    @if ($despacho->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Código</label>
        <input type="text" name="codigo" value="{{ old('codigo', $despacho->codigo) }}" placeholder="Ej. D04" class="input">
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $despacho->nombre) }}" class="input">
    </div>

    <div class="flex gap-2 pt-1">
        <button type="submit" class="btn btn-primary btn-md">Guardar</button>
        <a href="{{ route('admin.despachos.index') }}" class="btn btn-ghost btn-md">Cancelar</a>
    </div>
</form>
@endsection
