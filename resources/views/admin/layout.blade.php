@extends('layouts.app')

@section('titulo', 'Administración')

@section('contenido')
@php
    $enlaces = [
        ['ruta' => 'admin.secciones.*', 'href' => route('admin.secciones.index'), 'etiqueta' => 'Secciones', 'icono' => 'M4 6h16M4 12h16M4 18h7'],
        ['ruta' => 'admin.despachos.*', 'href' => route('admin.despachos.index'), 'etiqueta' => 'Despachos', 'icono' => 'M3 21h18M6 21V7l6-4 6 4v14M9 21v-6h6v6M9 11h.01M15 11h.01M9 8h.01M15 8h.01'],
        ['ruta' => 'admin.usuarios.*', 'href' => route('admin.usuarios.index'), 'etiqueta' => 'Usuarios', 'icono' => 'M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 4h.01M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75'],
        ['ruta' => 'admin.sesiones.*', 'href' => route('admin.sesiones.index'), 'etiqueta' => 'Sesiones', 'icono' => 'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z'],
        ['ruta' => 'admin.bloqueos.*', 'href' => route('admin.bloqueos.index'), 'etiqueta' => 'Bloqueos', 'icono' => 'M12 15v2M6 10V7a6 6 0 1 1 12 0v3M5 10h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9a1 1 0 0 1 1-1Z'],
        ['ruta' => 'admin.auditoria.*', 'href' => route('admin.auditoria.index'), 'etiqueta' => 'Auditoría', 'icono' => 'M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2M9 14l2 2 4-4'],
    ];
@endphp
<div class="mb-6">
    <h1 class="font-display text-2xl font-semibold text-stone-900">Administración</h1>
    <p class="text-sm text-stone-500 mt-0.5">Catálogos, usuarios y control de sesiones de sala.</p>
</div>

<div class="flex flex-col md:flex-row gap-6">
    <nav class="md:w-52 flex-shrink-0">
        <ul class="space-y-1 text-sm">
            @foreach ($enlaces as $enlace)
                <li>
                    <a href="{{ $enlace['href'] }}"
                        class="flex items-center gap-2.5 px-3 py-2 rounded-lg transition-colors
                        {{ request()->routeIs($enlace['ruta']) ? 'bg-stone-900 text-white font-medium' : 'text-stone-600 hover:bg-stone-900/5 hover:text-stone-900' }}">
                        <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4 flex-shrink-0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $enlace['icono'] }}"/></svg>
                        {{ $enlace['etiqueta'] }}
                    </a>
                </li>
            @endforeach
        </ul>
        <a href="{{ route('inicio') }}" class="flex items-center gap-1.5 mt-4 px-3 py-2 text-sm text-stone-400 hover:text-stone-700 transition-colors">
            <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Volver a la sesión
        </a>
    </nav>

    <div class="flex-1 min-w-0">
        @if (session('exito'))
            <div class="mb-4 flex items-center gap-2 p-3 rounded-lg bg-teal-50 border border-teal-200 text-teal-800 text-sm">
                <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4 flex-shrink-0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m20 6-11 11-5-5"/></svg>
                {{ session('exito') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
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
