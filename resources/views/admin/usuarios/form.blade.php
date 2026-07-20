@extends('admin.layout')

@section('titulo', $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')

@section('admin-contenido')
<h2 class="text-lg font-semibold text-stone-800 mb-4">{{ $usuario->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h2>

<form method="POST"
    action="{{ $usuario->exists ? route('admin.usuarios.update', $usuario) : route('admin.usuarios.store') }}"
    class="card p-6 max-w-lg space-y-4">
    @csrf
    @if ($usuario->exists) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Nombre</label>
        <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}" class="input">
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Correo</label>
        <input type="email" name="correo" value="{{ old('correo', $usuario->correo) }}" class="input">
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">
            {{ $usuario->exists ? 'Nueva contraseña (déjalo vacío para no cambiarla)' : 'Contraseña' }}
        </label>
        <input type="password" name="password" class="input">
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Rol</label>
        <select name="rol" class="input">
            <option value="despacho" @selected(old('rol', $usuario->rol ?: 'despacho') === 'despacho')>Despacho</option>
            <option value="admin" @selected(old('rol', $usuario->rol) === 'admin')>Administrador</option>
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium text-stone-700 mb-1.5">Despacho</label>
        <select name="despacho_id" class="input">
            <option value="">&mdash; (solo para administradores)</option>
            @foreach ($despachos as $despacho)
                <option value="{{ $despacho->id }}" @selected((string) old('despacho_id', $usuario->despacho_id) === (string) $despacho->id)>
                    {{ $despacho->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    @unless ($usuario->exists)
        {{-- Solo aplica al crear: para un usuario existente esto ya se controla
             desde el botón "Dar IA / Quitar IA" de la tabla (evita tener dos
             controles distintos para el mismo campo — ver alternarAsistente()). --}}
        <div>
            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="asistente_habilitado" value="1" class="rounded border-stone-300 text-amber-700 focus:ring-amber-600/40"
                    @checked(old('asistente_habilitado', true))>
                Puede usar el asistente de IA <span class="text-xs text-stone-400">(beta)</span>
            </label>
        </div>
    @endunless

    <div class="flex gap-2 pt-1">
        <button type="submit" class="btn btn-primary btn-md">Guardar</button>
        <a href="{{ route('admin.usuarios.index') }}" class="btn btn-ghost btn-md">Cancelar</a>
    </div>
</form>
@endsection
