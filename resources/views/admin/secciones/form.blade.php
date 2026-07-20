@extends('admin.layout')

@section('titulo', $seccion->exists ? 'Editar sección' : 'Nueva sección')

@section('admin-contenido')
<h2 class="text-lg font-semibold text-stone-800 mb-4">{{ $seccion->exists ? 'Editar sección' : 'Nueva sección' }}</h2>

<form method="POST"
    action="{{ $seccion->exists ? route('admin.secciones.update', $seccion) : route('admin.secciones.store') }}"
    class="card p-6 max-w-lg space-y-4">
    @csrf
    @if ($seccion->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Código</label>
        <input type="text" name="codigo" value="{{ old('codigo', $seccion->codigo) }}" placeholder="Ej. C.1" class="input">
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Título</label>
        <input type="text" name="titulo" value="{{ old('titulo', $seccion->titulo) }}" class="input">
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Tipo de contenido</label>
        <select name="tipo_contenido" class="input">
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo_contenido', $seccion->tipo_contenido) === $tipo)>{{ $tipo }}</option>
            @endforeach
        </select>
        @if ($seccion->exists && $seccion->puntos()->exists())
            <p class="flex items-start gap-1.5 text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-2.5 py-2 mt-2">
                <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5 flex-shrink-0 mt-0.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
                Esta sección ya tiene puntos guardados; cambiar el tipo de contenido puede hacer que dejen de
                mostrarse correctamente.
            </p>
        @endif
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Orden</label>
        <input type="number" name="orden" value="{{ old('orden', $seccion->orden) }}" class="input">
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Despachos con permiso de escribir aquí</label>
        <p class="text-xs text-stone-500 mb-2">
            Más de uno asignado = sección compartida (cualquiera puede agregar puntos). Exactamente uno = exclusiva de ese despacho.
        </p>
        <div class="space-y-1.5">
            @foreach ($despachos as $despacho)
                @php $seleccionado = in_array($despacho->id, old('despachos', $despachosAsignados), true); @endphp
                <label class="flex items-center gap-2 text-sm text-stone-700">
                    <input type="checkbox" name="despachos[]" value="{{ $despacho->id }}" @checked($seleccionado)
                        class="rounded border-stone-300 text-amber-700 focus:ring-amber-600/40">
                    {{ $despacho->nombre }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="flex gap-2 pt-1">
        <button type="submit" class="btn btn-primary btn-md">Guardar</button>
        <a href="{{ route('admin.secciones.index') }}" class="btn btn-ghost btn-md">Cancelar</a>
    </div>
</form>
@endsection
