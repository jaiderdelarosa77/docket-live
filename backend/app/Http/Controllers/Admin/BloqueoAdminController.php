<?php

namespace App\Http\Controllers\Admin;

use App\Events\PuntoLiberado;
use App\Http\Controllers\Controller;
use App\Models\Punto;
use Illuminate\Http\JsonResponse;

class BloqueoAdminController extends Controller
{
    public function index(): JsonResponse
    {
        $puntos = Punto::with(['bloqueadoPor', 'seccion', 'despacho', 'sesion'])
            ->whereNotNull('bloqueado_por')
            ->where('bloqueado_hasta', '>', now())
            ->orderBy('bloqueado_hasta')
            ->get()
            ->map(fn (Punto $punto) => [
                'punto_id' => $punto->id,
                'sesion_fecha' => $punto->sesion->fecha_sala->toDateString(),
                'seccion_codigo' => $punto->seccion->codigo,
                'despacho_nombre' => $punto->despacho->nombre ?? 'Compartido (SIERJU)',
                'bloqueado_por_nombre' => $punto->bloqueadoPor->nombre ?? null,
                'bloqueado_hasta' => $punto->bloqueado_hasta,
            ])
            ->values();

        return response()->json(['puntos' => $puntos]);
    }

    public function liberar(Punto $punto): JsonResponse
    {
        $sesionId = $punto->sesion_id;
        $contenidoHtml = $punto->contenido_html;
        $version = $punto->version;

        $punto->update(['bloqueado_por' => null, 'bloqueado_hasta' => null]);
        PuntoLiberado::dispatch($sesionId, $punto->id, $contenidoHtml, $version);

        return response()->json(['message' => 'Bloqueo liberado.']);
    }
}
