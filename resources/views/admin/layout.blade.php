@extends('layouts.app')

@section('titulo', 'Administración')

@section('contenido')
<div class="flex flex-col md:flex-row gap-6">
    <nav class="md:w-48 flex-shrink-0">
        <ul class="space-y-1 text-sm">
            <li><a href="{{ route('admin.secciones.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.secciones.*') ? 'bg-gray-100 font-medium text-gray-900' : 'text-gray-600' }}">Secciones</a></li>
            <li><a href="{{ route('admin.despachos.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.despachos.*') ? 'bg-gray-100 font-medium text-gray-900' : 'text-gray-600' }}">Despachos</a></li>
            <li><a href="{{ route('admin.usuarios.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.usuarios.*') ? 'bg-gray-100 font-medium text-gray-900' : 'text-gray-600' }}">Usuarios</a></li>
            <li><a href="{{ route('admin.sesiones.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.sesiones.*') ? 'bg-gray-100 font-medium text-gray-900' : 'text-gray-600' }}">Sesiones</a></li>
            <li><a href="{{ route('admin.bloqueos.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.bloqueos.*') ? 'bg-gray-100 font-medium text-gray-900' : 'text-gray-600' }}">Bloqueos</a></li>
            <li><a href="{{ route('admin.auditoria.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100 {{ request()->routeIs('admin.auditoria.*') ? 'bg-gray-100 font-medium text-gray-900' : 'text-gray-600' }}">Auditoría</a></li>
        </ul>
        <a href="{{ route('inicio') }}" class="block mt-4 px-3 py-2 text-sm text-gray-500 hover:text-gray-700">&larr; Volver a la sesión</a>
    </nav>

    <div class="flex-1 min-w-0">
        @if (session('exito'))
            <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-700 text-sm">{{ session('exito') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-3 rounded bg-red-50 border border-red-200 text-red-700 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('admin-contenido')
    </div>
</div>
@endsection
