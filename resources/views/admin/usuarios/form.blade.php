@extends('admin.layout')

@section('titulo', $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('admin-contenido')
<h1 class="text-lg font-semibold text-gray-800 mb-4">{{ $usuario->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1>

<form method="POST"
    action="{{ $usuario->exists ? route('admin.usuarios.update', $usuario) : route('admin.usuarios.store') }}"
    class="bg-white border border-gray-200 rounded-lg p-5 max-w-lg space-y-4">
    @csrf
    @if ($usuario->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}"
            class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Correo</label>
        <input type="email" name="correo" value="{{ old('correo', $usuario->correo) }}"
            class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            {{ $usuario->exists ? 'Nueva contraseña (déjalo vacío para no cambiarla)' : 'Contraseña' }}
        </label>
        <input type="password" name="password" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Rol</label>
        <select name="rol" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
            <option value="despacho" @selected(old('rol', $usuario->rol ?: 'despacho') === 'despacho')>Despacho</option>
            <option value="admin" @selected(old('rol', $usuario->rol) === 'admin')>Administrador</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Despacho</label>
        <select name="despacho_id" class="w-full text-sm border border-gray-300 rounded px-3 py-2">
            <option value="">&mdash; (solo para administradores)</option>
            @foreach ($despachos as $despacho)
                <option value="{{ $despacho->id }}" @selected((string) old('despacho_id', $usuario->despacho_id) === (string) $despacho->id)>
                    {{ $despacho->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="asistente_habilitado" value="1" class="rounded border-gray-300"
                @checked(old('asistente_habilitado', $usuario->exists ? $usuario->asistente_habilitado : true))>
            Puede usar el asistente de IA <span class="text-xs text-gray-400">(beta)</span>
        </label>
    </div>

    <div class="flex gap-2">
        <button type="submit" class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-4 py-2">Guardar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="text-sm text-gray-600 px-4 py-2">Cancelar</a>
    </div>
</form>
@endsection
