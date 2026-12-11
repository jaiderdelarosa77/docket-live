<?php

namespace App\Http\Controllers\Api\Internal;

use App\Http\Controllers\Controller;
use App\Models\Punto;
use App\Support\HistorialPunto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Llamado solo por el servicio Node de Hocuspocus (protegido por
 * AsegurarSecretoInterno, no por Sanctum) — no es de cara al usuario.
 * onLoadDocument lee el contenido actual para poblar el Y.Doc la primera vez
 * que abre un punto; onStoreDocument lo persiste de vuelta cada vez que hay
 * cambios (ver hocuspocus/src/server.ts).
 */
class PuntoColaboracionController extends Controller
{
    public function mostrarContenido(Punto $punto): JsonResponse
    {
        return response()->json([
            'contenido_html' => $punto->contenido_html,
        ]);
    }

    public function guardarContenido(Request $request, Punto $punto): JsonResponse
    {
        $datos = $request->validate([
            'contenido_html' => ['required', 'string'],
            'usuario_id' => ['nullable', 'integer', 'exists:usuarios,id'],
            'usuario_ids' => ['sometimes', 'array', 'max:20'],
            'usuario_ids.*' => ['integer', 'exists:usuarios,id'],
        ]);

        $autores = $datos['usuario_ids'] ?? [$datos['usuario_id'] ?? $punto->actualizado_por];
        $punto = HistorialPunto::guardar($punto, $datos['contenido_html'], $autores);

        return response()->json(['version' => $punto->version]);
    }
}
