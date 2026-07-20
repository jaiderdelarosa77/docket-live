@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<div class="flex justify-center">
    <div class="w-full max-w-sm mt-12">
        <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
            <h1 class="text-xl font-semibold text-center text-gray-800 mb-6">Puntos de Sala</h1>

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
                    <label for="correo" class="block mb-1 text-sm font-medium text-gray-700">Correo</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="{{ old('correo') }}"
                        autofocus
                        required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    >
                </div>

                <div>
                    <label for="password" class="block mb-1 text-sm font-medium text-gray-700">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                    >
                </div>

                <button type="submit"
                    class="w-full text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                    Ingresar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
