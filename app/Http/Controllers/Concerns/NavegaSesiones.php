<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Sesion;

trait NavegaSesiones
{
    /**
     * Datos para la barra de navegación histórica (flechas anterior/siguiente
     * + selector de fecha), compartidos entre la vista de captura y la de
     * sala. Anterior/siguiente se resuelven con un lookup indexado por
     * fecha_sala (ver migración de índice), no cargando ni ordenando toda la
     * tabla en memoria.
     */
    private function datosNavegacionSesiones(?Sesion $sesion): array
    {
        return [
            'sesionAnterior' => $sesion
                ? Sesion::where('fecha_sala', '<', $sesion->fecha_sala)->orderByDesc('fecha_sala')->first()
                : null,
            'sesionSiguiente' => $sesion
                ? Sesion::where('fecha_sala', '>', $sesion->fecha_sala)->orderBy('fecha_sala')->first()
                : null,
            'todasLasSesiones' => Sesion::orderByDesc('fecha_sala')->get(['id', 'fecha_sala', 'estado']),
        ];
    }
}
