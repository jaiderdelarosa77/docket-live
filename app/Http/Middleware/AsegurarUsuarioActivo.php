<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Si un administrador desactiva a un usuario que ya tenía sesión abierta, esta
 * revisión hace que la desactivación tome efecto de inmediato en la siguiente
 * petición, en vez de esperar a que la sesión expire sola.
 */
class AsegurarUsuarioActivo
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        if ($usuario && ! $usuario->activo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['correo' => 'Tu usuario fue desactivado.']);
        }

        return $next($request);
    }
}
