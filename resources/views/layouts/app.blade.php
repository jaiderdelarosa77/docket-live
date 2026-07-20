<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Puntos de Sala')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">
    @auth
        <nav class="bg-gray-800 border-b border-gray-700">
            <div class="max-w-6xl mx-auto px-4">
                <div class="flex items-center justify-between h-14 gap-4">
                    <a href="{{ route('inicio') }}" class="text-white font-semibold flex-shrink-0">Puntos de Sala</a>

                    <form method="GET" action="{{ route('busqueda.index') }}" class="flex-1 max-w-sm">
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar en todas las sesiones..."
                            class="w-full text-sm bg-gray-700 text-white placeholder-gray-400 border border-gray-600 rounded-lg px-3 py-1.5 focus:outline-none focus:border-gray-400">
                    </form>

                    <div class="flex items-center gap-4 flex-shrink-0">
                        <a href="{{ route('sala.mostrar') }}" class="text-gray-300 hover:text-white text-sm">
                            Vista de sala
                        </a>
                        @if (auth()->user()->esAdmin())
                            <a href="{{ route('admin.secciones.index') }}"
                                class="text-gray-300 hover:text-white text-sm {{ request()->routeIs('admin.*') ? 'text-white font-medium' : '' }}">
                                Administración
                            </a>
                        @endif
                        <span class="text-gray-300 text-sm">
                            {{ auth()->user()->nombre }}
                            @if (auth()->user()->despacho)
                                &mdash; {{ auth()->user()->despacho->nombre }}
                            @endif
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="text-gray-300 hover:text-white text-sm border border-gray-600 hover:border-gray-400 rounded-lg px-3 py-1.5 transition">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endauth

    <div class="max-w-6xl mx-auto px-4 py-6">
        @yield('contenido')
    </div>

    @auth
        @if (auth()->user()->puedeUsarAsistente())
            @include('partials._asistente-flotante')
        @endif
    @endauth
</body>
</html>
