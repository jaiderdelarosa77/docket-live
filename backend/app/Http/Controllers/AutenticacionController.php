<?php

namespace App\Http\Controllers;

use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AutenticacionController extends Controller
{
    public function iniciarSesion(Request $request): JsonResponse
    {
        $credenciales = $request->validate([
            'correo' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'correo.required' => 'El correo es obligatorio.',
            'correo.email' => 'Ingresa un correo válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $usuario = Usuario::where('correo', $credenciales['correo'])->first();

        if (! $usuario || ! Hash::check($credenciales['password'], $usuario->password_hash)) {
            throw ValidationException::withMessages([
                'correo' => 'Correo o contraseña incorrectos.',
            ]);
        }

        if (! $usuario->activo) {
            throw ValidationException::withMessages([
                'correo' => 'Tu usuario está desactivado. Contacta al administrador.',
            ]);
        }

        Auth::login($usuario);
        $request->session()->regenerate();

        return response()->json(['usuario' => UsuarioResource::make($usuario)]);
    }

    public function cerrarSesion(Request $request): JsonResponse
    {
        // Guard explícito: bajo auth:sanctum el guard por defecto cambia a
        // 'sanctum' (RequestGuard, sin logout()) — Auth::logout() sin guard
        // revienta con "Method ...RequestGuard::logout does not exist.".
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Sesión cerrada.']);
    }

    public function usuarioActual(Request $request): JsonResponse
    {
        return response()->json(['usuario' => UsuarioResource::make($request->user())]);
    }
}
