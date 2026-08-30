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

class SesionController extends Controller
{
    use NavegaSesiones;

    public function activa(): JsonResponse
    {
        $sesion = Sesion::where('estado', 'abierta')->latest('fecha_sala')->first();

        return $this->renderizar($sesion);
    }

    /**
     * Datos de cualquier sesión (histórica incluida) en modo de solo lectura si
     * ya está cerrada. Misma forma que la sesión activa: cuando solo_lectura es
     * true, el frontend fuerza a que nadie tenga "despacho propio" y todo se
     * muestra en modo lectura.
     */
    public function mostrar(Sesion $sesion): JsonResponse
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
            'solo_lectura' => ! $sesion || $sesion->estado === 'cerrada',
            'navegacion' => [
                'sesion_anterior' => $navegacion['sesionAnterior'] ? SesionResource::make($navegacion['sesionAnterior']) : null,
                'sesion_siguiente' => $navegacion['sesionSiguiente'] ? SesionResource::make($navegacion['sesionSiguiente']) : null,
                'todas_las_sesiones' => SesionResource::collection($navegacion['todasLasSesiones']),
            ],
        ]);
    }
}
