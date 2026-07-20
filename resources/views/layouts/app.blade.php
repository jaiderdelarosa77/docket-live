<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Puntos de Sala')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    @auth
        <header class="sticky top-0 z-20 bg-stone-50/85 backdrop-blur-md border-b border-stone-200">
            <div class="max-w-6xl mx-auto px-4">
                <div class="flex items-center justify-between h-16 gap-4">
                    <a href="{{ route('inicio') }}" class="flex items-center gap-2.5 flex-shrink-0 group">
                        <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-amber-700 text-amber-50 shadow-sm shadow-amber-900/20 transition-transform group-hover:-rotate-3">
                            <svg viewBox="0 0 24 24" fill="none" class="w-4.5 h-4.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/>
                                <path d="M14 3v5h5"/>
                                <path d="M9 13h6M9 16.5h6M9 9.5h2"/>
                            </svg>
                        </span>
                        <span class="font-display font-semibold text-lg text-stone-900 leading-none">Puntos de Sala</span>
                    </a>

                    <form method="GET" action="{{ route('busqueda.index') }}" class="flex-1 max-w-sm hidden sm:block">
                        <div class="relative">
                            <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-stone-400" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="7"/>
                                <path d="m21 21-4.3-4.3"/>
                            </svg>
                            <input type="search" name="q" value="{{ request('q') }}" placeholder="Buscar en todas las sesiones…"
                                class="w-full text-sm bg-white text-stone-800 placeholder-stone-400 border border-stone-300 rounded-full pl-9 pr-3 py-1.5 transition-colors focus:outline-none focus:border-amber-600 focus:ring-2 focus:ring-amber-600/15">
                        </div>
                    </form>

                    <nav class="flex items-center gap-1 flex-shrink-0">
                        <a href="{{ route('sala.mostrar') }}"
                            class="hidden md:inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium bg-stone-900/5 text-stone-600 hover:bg-stone-900/10 hover:text-stone-900 transition-colors">
                            Vista de sala
                        </a>
                        @if (auth()->user()->esAdmin())
                            <a href="{{ route('admin.secciones.index') }}"
                                class="hidden md:inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium transition-colors
                                {{ request()->routeIs('admin.*') ? 'bg-stone-900 text-white' : 'bg-stone-900/5 text-stone-600 hover:bg-stone-900/10 hover:text-stone-900' }}">
                                Administración
                            </a>
                        @endif

                        <div class="hidden lg:flex items-center gap-2 ml-2 pl-3 border-l border-stone-200">
                            <span class="w-7 h-7 rounded-full bg-stone-200 text-stone-600 text-xs font-semibold flex items-center justify-center flex-shrink-0">
                                {{ Str::of(auth()->user()->nombre)->substr(0, 1)->upper() }}
                            </span>
                            <span class="text-sm text-stone-600 leading-tight">
                                <span class="block font-medium text-stone-800">{{ auth()->user()->nombre }}</span>
                                @if (auth()->user()->despacho)
                                    <span class="block text-xs text-stone-400">{{ auth()->user()->despacho->nombre }}</span>
                                @endif
                            </span>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="ml-1">
                            @csrf
                            <button type="submit" class="btn btn-ghost btn-sm" title="Cerrar sesión">
                                <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <path d="M16 17l5-5-5-5"/>
                                    <path d="M21 12H9"/>
                                </svg>
                                <span class="hidden sm:inline">Salir</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </div>
        </header>
    @endauth

    <div class="max-w-6xl mx-auto px-4 py-8">
        @yield('contenido')
    </div>

    @auth
        @if (auth()->user()->puedeUsarAsistente())
            @include('partials._asistente-flotante')
        @endif
    @endauth
</body>
</html>
