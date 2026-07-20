@extends('layouts.app')

@section('titulo', 'Buscar')

@section('contenido')

<h1 class="font-display text-2xl font-semibold text-stone-900 mb-5">Buscar en las sesiones</h1>

<div class="max-w-2xl mb-8">
    <form method="GET" action="{{ route('busqueda.index') }}" class="flex gap-2">
        <input type="search" name="q" value="{{ $consulta }}" placeholder="Buscar en el contenido de todas las sesiones…"
            class="input flex-1" autofocus>
        <button type="submit" class="btn btn-primary btn-md">
            <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            Buscar
        </button>
    </form>
</div>

@if ($consulta === '')
    <p class="text-stone-500 text-sm">Escribe algo para buscar en el texto de los puntos y en las filas de tabla (SIERJU, vigilancias) de todas las sesiones.</p>
@elseif ($demasiadoCorta)
    <p class="text-stone-500 text-sm">Escribe al menos 3 caracteres para buscar.</p>
@elseif ($resultados->isEmpty())
    <p class="text-stone-500 text-sm">Sin resultados para &ldquo;{{ $consulta }}&rdquo;.</p>
@else
    <p class="text-xs text-stone-500 mb-3">{{ $resultados->count() }} resultado(s) para &ldquo;{{ $consulta }}&rdquo;</p>

    <div class="space-y-3 max-w-3xl">
        @foreach ($resultados as $resultado)
            <a href="{{ $resultado['url'] }}"
                class="block card p-4 hover:border-amber-300 hover:shadow-md transition-all">
                <div class="flex flex-wrap items-center gap-2 text-xs text-stone-500 mb-1.5">
                    <span>{{ $resultado['sesion']->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}</span>
                    <span>&middot;</span>
                    <span class="font-medium text-stone-700">{{ $resultado['seccion']->codigo }} &mdash; {{ $resultado['seccion']->titulo }}</span>
                    @if ($resultado['sesion']->estado === 'cerrada')
                        <span class="text-stone-400">(cerrada)</span>
                    @endif
                </div>
                <p class="text-sm text-stone-800 leading-relaxed">{!! $resultado['fragmento'] !!}</p>
            </a>
        @endforeach
    </div>
@endif

@endsection
