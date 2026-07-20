@extends('layouts.app')

@section('titulo', 'Sesión activa')

@section('contenido')

<div class="flex flex-wrap items-center justify-between gap-4 mb-6 card px-5 py-4">
    <div>
        <span class="text-[11px] text-stone-400 uppercase tracking-wider font-medium">Despacho</span>
        <p class="font-medium text-stone-800">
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
        <span class="text-[11px] text-stone-400 uppercase tracking-wider font-medium">Sesión</span>
        <p class="font-medium text-stone-800">
            @if ($sesion)
                {{ $sesion->fecha_sala->translatedFormat('d \d\e F \d\e Y') }}
                @if ($sesion->estado === 'cerrada')
                    <span class="text-xs font-normal text-stone-400">(cerrada)</span>
                @endif
            @else
                Sin sesión activa
            @endif
        </p>
    </div>
    <div class="flex items-center gap-3">
        @if (! $soloLectura)
            {{-- Resume el peor estado de guardado entre todos los puntos/filas de
                 abajo — lo mantiene al día resources/js/http.js::actualizarIndicadorGlobal(). --}}
            <span class="badge badge-dot text-teal-700 bg-teal-50" data-estado-guardado-global>
                Guardado
            </span>
        @endif
        @if ($sesion)
            <form method="POST" action="{{ route('sesiones.generar-word', $sesion) }}" data-accion="generar-word">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm">
                    <svg viewBox="0 0 24 24" fill="none" class="w-3.5 h-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v13m0 0-4-4m4 4 4-4M4 20h16"/></svg>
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
    <div class="card border-amber-200 bg-amber-50/60 p-5 text-sm">
        <p class="text-amber-900 font-medium">No hay ninguna sesión abierta actualmente.</p>
        @if (auth()->user()->esAdmin())
            <p class="text-amber-800 mt-1.5">
                Puedes reabrir la última sesión cerrada desde
                <a href="{{ route('admin.sesiones.index') }}" class="underline font-medium hover:text-amber-900">Administración &rarr; Sesiones</a>,
                o esperar al ciclo semanal automático.
            </p>
        @else
            <p class="text-amber-800 mt-1.5">Contacta a un administrador para que abra una nueva sesión.</p>
        @endif
    </div>
@else
    @if ($soloLectura)
        <div class="flex items-center gap-2.5 bg-stone-100 border border-stone-200 text-stone-600 rounded-xl px-4 py-3 text-sm mb-5">
            <svg viewBox="0 0 24 24" fill="none" class="w-4 h-4 flex-shrink-0" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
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
