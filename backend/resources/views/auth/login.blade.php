@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<div class="flex justify-center pt-10">
    <div class="w-full max-w-sm">
        <div class="flex flex-col items-center mb-6">
            <span class="flex items-center justify-center w-12 h-12 rounded-xl bg-amber-700 text-amber-50 shadow-sm shadow-amber-900/20 mb-3">
                <svg viewBox="0 0 24 24" fill="none" class="w-6 h-6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/>
                    <path d="M14 3v5h5"/>
                    <path d="M9 13h6M9 16.5h6M9 9.5h2"/>
                </svg>
            </span>
            <h1 class="font-display text-2xl font-semibold text-stone-900">Puntos de Sala</h1>
            <p class="text-sm text-stone-500 mt-0.5">Ingresa con tu cuenta para continuar</p>
        </div>

        <div class="card p-6">
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.intentar') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="correo" class="block mb-1.5 text-sm font-medium text-stone-700">Correo</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="{{ old('correo') }}"
                        autofocus
                        required
                        class="input"
                    >
                </div>

                <div>
                    <label for="password" class="block mb-1.5 text-sm font-medium text-stone-700">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="input"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-md w-full">
                    Ingresar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
