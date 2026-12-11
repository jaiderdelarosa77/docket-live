<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protege las rutas api/internal/* que llama el servicio Node de Hocuspocus
 * (onLoadDocument/onStoreDocument) para leer/guardar contenido de un punto.
 * No es una petición de usuario — no pasa por Sanctum, solo valida un
 * secreto compartido fijado por despliegue (ver config/services.php).
 */
class AsegurarSecretoInterno
{
    public function handle(Request $request, Closure $next): Response
    {
        $secreto = config('services.hocuspocus.internal_secret');

        if (! $secreto || ! hash_equals($secreto, (string) $request->header('X-Hocuspocus-Secret'))) {
            abort(401, 'Secreto interno inválido o ausente.');
        }

        return $next($request);
    }
}
