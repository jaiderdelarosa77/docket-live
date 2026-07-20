@extends('admin.layout')

@section('titulo', $seccion->exists ? 'Editar sección' : 'Nueva sección')

@section('admin-contenido')
<h1 class="text-lg font-semibold text-gray-800 mb-4">{{ $seccion->exists ? 'Editar sección' : 'Nueva sección' }}</h1>

<form method="POST"
    action="{{ $seccion->exists ? route('admin.secciones.update', $seccion) : route('admin.secciones.store') }}"
    class="bg-white border border-gray-200 rounded-lg p-5 max-w-lg space-y-4">
    @csrf
    @if ($seccion->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Código</label>
        <input type="text" name="codigo" value="{{ old('codigo', $seccion->codigo) }}" placeholder="Ej. C.1"
            class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Título</label>
        <input type="text" name="titulo" value="{{ old('titulo', $seccion->titulo) }}"
            class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de contenido</label>
        <select name="tipo_contenido" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo_contenido', $seccion->tipo_contenido) === $tipo)>{{ $tipo }}</option>
            @endforeach
        </select>
        @if ($seccion->exists && $seccion->puntos()->exists())
            <p class="text-xs text-yellow-700 mt-1">
                Esta sección ya tiene puntos guardados; cambiar el tipo de contenido puede hacer que dejen de
                mostrarse correctamente.
            </p>
        @endif
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Orden</label>
        <input type="number" name="orden" value="{{ old('orden', $seccion->orden) }}"
            class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Despachos con permiso de escribir aquí</label>
        <p class="text-xs text-gray-500 mb-2">
            Más de uno asignado = sección compartida (cualquiera puede agregar puntos). Exactamente uno = exclusiva de ese despacho.
        </p>
        <div class="space-y-1">
            @foreach ($despachos as $despacho)
                @php $seleccionado = in_array($despacho->id, old('despachos', $despachosAsignados), true); @endphp
                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="despachos[]" value="{{ $despacho->id }}" @checked($seleccionado)
                        class="rounded border-gray-300">
                    {{ $despacho->nombre }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-4 py-2">Guardar</button>
        <a href="{{ route('admin.secciones.index') }}" class="text-sm text-gray-600 px-4 py-2">Cancelar</a>
    </div>
</form>
@endsection
