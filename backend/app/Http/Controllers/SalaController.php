<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NavegaSesiones;
use App\Http\Resources\PuntoResource;
use App\Http\Resources\SeccionResource;
use App\Http\Resources\SesionResource;
use App\Models\Punto;
use App\Models\Seccion;
use App\Models\Sesion;
use Illuminate\Http\JsonResponse;

class SalaController extends Controller
{
    use NavegaSesiones;

    /**
     * Datos de sala en modo presentación (solo lectura), pensados para
     * proyectar durante la reunión semanal — pantalla separada del
     * formulario de captura.
     */
    public function mostrar(): JsonResponse
    {
        $sesion = Sesion::where('estado', 'abierta')->latest('fecha_sala')->first();

        return $this->renderizar($sesion);
    }

    /**
     * Misma información de sala pero para una sesión histórica específica.
     */
    public function mostrarSesion(Sesion $sesion): JsonResponse
    {
        return $this->renderizar($sesion);
    }

    private function renderizar(?Sesion $sesion): JsonResponse
    {
        $secciones = Seccion::orderBy('orden')->get();

        $puntosPorSeccion = $sesion
            ? Punto::with(['despacho', 'seccion', 'filas' => fn ($query) => $query->orderBy('orden'), 'filas.despacho'])
                ->where('sesion_id', $sesion->id)
                ->orderBy('despacho_id')
                ->orderBy('numero_orden')
                ->get()
                ->groupBy('seccion_id')
            : collect();

        $navegacion = $this->datosNavegacionSesiones($sesion);

        return response()->json([
            'sesion' => $sesion ? SesionResource::make($sesion) : null,
            'secciones' => SeccionResource::collection($secciones),
            'puntos_por_seccion' => $puntosPorSeccion->map(fn ($puntos) => PuntoResource::collection($puntos)),
            'columnas_tabla' => config('secciones_tabla'),
            'navegacion' => [
                'sesion_anterior' => $navegacion['sesionAnterior'] ? SesionResource::make($navegacion['sesionAnterior']) : null,
                'sesion_siguiente' => $navegacion['sesionSiguiente'] ? SesionResource::make($navegacion['sesionSiguiente']) : null,
                'todas_las_sesiones' => SesionResource::collection($navegacion['todasLasSesiones']),
            ],
        ]);
    }
}
