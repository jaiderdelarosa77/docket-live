<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hardening básico de respuesta (Fase 5, MIGRACION.md) — la API no sirve HTML
 * propio ni necesita CSP compleja, pero estas tres cabeceras son bajo
 * riesgo/esfuerzo y evitan sniffing de MIME, clickjacking en un iframe ajeno,
 * y fuga de URLs completas vía Referer en enlaces salientes.
 */
class AgregarCabecerasDeSeguridad
{
    public function handle(Request $request, Closure $next): Response
    {
        $respuesta = $next($request);

        $respuesta->headers->set('X-Content-Type-Options', 'nosniff');
        $respuesta->headers->set('X-Frame-Options', 'DENY');
        $respuesta->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $respuesta;
    }
}
