@extends('layouts.app')

@section('titulo', 'Buscar')

@section('contenido')

<div class="max-w-2xl mb-6">
    <form method="GET" action="{{ route('busqueda.index') }}" class="flex gap-2">
        <input type="search" name="q" value="{{ $consulta }}" placeholder="Buscar en el contenido de todas las sesiones..."
            class="flex-1 text-sm border border-gray-300 rounded-lg px-3 py-2" autofocus>
        <button type="submit" class="text-sm text-white bg-blue-600 hover:bg-blue-700 rounded-lg px-4 py-2">
            Buscar
        </button>
    </form>
</div>

@if ($consulta === '')
    <p class="text-gray-500 text-sm">Escribe algo para buscar en el texto de los puntos y en las filas de tabla (SIERJU, vigilancias) de todas las sesiones.</p>
@elseif ($demasiadoCorta)
    <p class="text-gray-500 text-sm">Escribe al menos 3 caracteres para buscar.</p>
@elseif ($resultados->isEmpty())
    <p class="text-gray-500 text-sm">Sin resultados para &ldquo;{{ $consulta }}&rdquo;.</p>
@else
    <p class="text-xs text-gray-500 mb-3">{{ $resultados->count() }} resultado(s) para &ldquo;{{ $consulta }}&rdquo;</p>

    <div class="space-y-3 max-w-3xl">
        @foreach ($resultados as $resultado)
            <a href="{{ $resultado['url'] }}"
                class="block bg-white border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
                <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 mb-1.5">
                    <span>{{ $resultado['sesion']->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}</span>
                    <span>&middot;</span>
                    <span class="font-medium text-gray-700">{{ $resultado['seccion']->codigo }} &mdash; {{ $resultado['seccion']->titulo }}</span>
                    @if ($resultado['sesion']->estado === 'cerrada')
                        <span class="text-gray-400">(cerrada)</span>
                    @endif
                </div>
                <p class="text-sm text-gray-800 leading-relaxed">{!! $resultado['fragmento'] !!}</p>
            </a>
        @endforeach
    </div>
@endif

@endsection
