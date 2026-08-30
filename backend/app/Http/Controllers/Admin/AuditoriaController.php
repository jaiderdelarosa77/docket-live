<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SesionResource;
use App\Models\Punto;
use App\Models\Sesion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $sesiones = Sesion::orderByDesc('fecha_sala')->get();

        $sesionId = $request->integer('sesion_id')
            ?: optional(Sesion::where('estado', 'abierta')->latest('fecha_sala')->first())->id;

        $puntos = Punto::with(['seccion', 'despacho', 'creadoPor', 'actualizadoPor'])
            ->when($sesionId, fn ($query) => $query->where('sesion_id', $sesionId))
            ->orderBy('seccion_id')
            ->orderBy('despacho_id')
            ->orderBy('numero_orden')
            ->get()
            ->map(fn (Punto $punto) => [
                'punto_id' => $punto->id,
                'seccion_codigo' => $punto->seccion->codigo,
                'despacho_nombre' => $punto->despacho->nombre ?? 'Compartido',
                'numero_orden' => $punto->numero_orden,
                'creado_por_nombre' => $punto->creadoPor->nombre ?? null,
                'creado_en' => $punto->created_at,
                'actualizado_por_nombre' => $punto->actualizadoPor->nombre ?? null,
                'actualizado_en' => $punto->updated_at,
            ])
            ->values();

        return response()->json([
            'sesiones' => SesionResource::collection($sesiones),
            'sesion_id' => $sesionId,
            'puntos' => $puntos,
        ]);
    }
}
