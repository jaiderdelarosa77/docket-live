@extends('layouts.app')

@section('titulo', 'Sesión activa')

@section('contenido')

<div class="flex flex-wrap items-center justify-between gap-3 mb-6 bg-white border border-gray-200 rounded-lg px-4 py-3">
    <div>
        <span class="text-xs text-gray-500 uppercase tracking-wide">Despacho</span>
        <p class="font-medium text-gray-800">
            @if (auth()->user()->esAdmin())
                Administrador
            @elseif (auth()->user()->despacho)
                {{ auth()->user()->despacho->nombre }}
            @else
                &mdash;
            @endif
        </p>
    </div>
    <div>
        <span class="text-xs text-gray-500 uppercase tracking-wide">Sesión</span>
        <p class="font-medium text-gray-800">
            @if ($sesion)
                {{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}
                @if ($sesion->estado === 'cerrada')
                    <span class="text-xs font-normal text-gray-500">(cerrada)</span>
                @endif
            @else
                Sin sesión activa
            @endif
        </p>
    </div>
    <div class="flex items-center gap-3">
        @if (! $soloLectura)
            <span class="inline-flex items-center gap-1.5 text-sm text-green-700 bg-green-50 border border-green-200 rounded-full px-3 py-1">
                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                Guardado
            </span>
        @endif
        @if ($sesion)
            <form method="POST" action="{{ route('sesiones.generar-word', $sesion) }}">
                @csrf
                <button type="submit"
                    class="text-sm text-white bg-gray-700 hover:bg-gray-800 rounded-lg px-3 py-1.5">
                    Generar Word de sala
                </button>
            </form>
        @endif
    </div>
</div>

<div class="mb-6">
    @include('partials._navegacion-sesiones', [
        'sesion' => $sesion,
        'sesionAnterior' => $sesionAnterior,
        'sesionSiguiente' => $sesionSiguiente,
        'todasLasSesiones' => $todasLasSesiones,
        'rutaVerSesion' => $rutaVerSesion,
        'variante' => 'claro',
    ])
</div>

@if ($sesion && $sesion->estado === 'abierta')
    {{-- Marcador para resources/js/app.js: conecta Reverb solo si hay una
         sesión abierta (una cerrada ya no recibe más cambios). --}}
    <div data-tiempo-real data-vista="captura" data-sesion-id="{{ $sesion->id }}" class="hidden"></div>
@endif

@if (! $sesion)
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg p-4">
        No hay ninguna sesión abierta actualmente.
    </div>
@else
    @if ($soloLectura)
        <div class="bg-gray-100 border border-gray-300 text-gray-700 rounded-lg p-3 mb-4 text-sm">
            Estás viendo la sesión del {{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }} — cerrada, solo
            lectura. Nadie puede editarla, ni siquiera el despacho dueño del contenido.
        </div>
    @endif

    <div class="space-y-6">
        @foreach ($secciones as $seccion)
            @php $puntosDeLaSeccion = $puntosPorSeccion->get($seccion->id, collect()); @endphp

            @if ($seccion->tipo_contenido === 'texto_enriquecido')
                @include('sesiones.partials.seccion-texto', [
                    'seccion' => $seccion,
                    'puntos' => $puntosDeLaSeccion,
                    'soloLectura' => $soloLectura,
                    'configSierju' => $columnasTabla['tabla_sierju'],
                ])
            @else
                @include('sesiones.partials.seccion-tabla', [
                    'seccion' => $seccion,
                    'puntos' => $puntosDeLaSeccion,
                    'config' => $columnasTabla[$seccion->tipo_contenido],
                    'soloLectura' => $soloLectura,
                ])
            @endif
        @endforeach
    </div>
@endif

@endsection
