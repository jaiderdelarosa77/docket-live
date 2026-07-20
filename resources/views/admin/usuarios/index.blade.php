@extends('admin.layout')

@section('titulo', 'Usuarios')

@section('admin-contenido')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-lg font-semibold text-gray-800">Usuarios</h1>
    <a href="{{ route('admin.usuarios.create') }}" class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-3 py-1.5">+ Nuevo usuario</a>
</div>

<div class="bg-white border border-gray-200 rounded-lg overflow-hidden overflow-x-auto">
    <table class="min-w-full text-sm text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
            <tr>
                <th class="px-3 py-2">Nombre</th>
                <th class="px-3 py-2">Correo</th>
                <th class="px-3 py-2">Rol</th>
                <th class="px-3 py-2">Despacho</th>
                <th class="px-3 py-2">Estado</th>
                <th class="px-3 py-2">Asistente IA</th>
                <th class="px-3 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr class="border-t border-gray-100">
                    <td class="px-3 py-2 font-medium">{{ $usuario->nombre }}</td>
                    <td class="px-3 py-2">{{ $usuario->correo }}</td>
                    <td class="px-3 py-2">{{ $usuario->rol === 'admin' ? 'Administrador' : 'Despacho' }}</td>
                    <td class="px-3 py-2">{{ $usuario->despacho->nombre ?? '—' }}</td>
                    <td class="px-3 py-2">
                        @if ($usuario->activo)
                            <span class="text-xs text-green-700 bg-green-50 border border-green-200 rounded-full px-2 py-0.5">Activo</span>
                        @else
                            <span class="text-xs text-gray-500 bg-gray-100 border border-gray-200 rounded-full px-2 py-0.5">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-3 py-2">
                        @if ($usuario->asistente_habilitado)
                            <span class="text-xs text-green-700 bg-green-50 border border-green-200 rounded-full px-2 py-0.5">Habilitado</span>
                        @else
                            <span class="text-xs text-gray-500 bg-gray-100 border border-gray-200 rounded-full px-2 py-0.5">Deshabilitado</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-right whitespace-nowrap">
                        <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="text-blue-600 hover:underline">Editar</a>
                        @if ($usuario->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.usuarios.alternar-activo', $usuario) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-gray-600 hover:underline ml-2">
                                    {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.usuarios.alternar-asistente', $usuario) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-gray-600 hover:underline ml-2">
                                {{ $usuario->asistente_habilitado ? 'Quitar IA' : 'Dar IA' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
