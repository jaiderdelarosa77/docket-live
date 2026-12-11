<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Punto;
use App\Models\Seccion;
use App\Models\Sesion;
use App\Models\Usuario;

trait ValidaSesionYDespacho
{
    private function despachoDelUsuario(Usuario $usuario): int
    {
        if (! $usuario->despacho_id) {
            abort(403, 'Tu usuario no tiene un despacho asignado; no puedes crear o editar contenido.');
        }

        return $usuario->despacho_id;
    }

    /**
     * Permiso de escritura gobernado por seccion_despacho: reemplaza el flag
     * contenedor_compartido de antes. Solo aplica a la creación de contenido
     * nuevo (puntos/filas); editar o eliminar algo que ya es tuyo se sigue
     * validando por dueño (autorizarPropiedad*), no por este permiso.
     */
    private function autorizarPermisoEscritura(Seccion $seccion, int $despachoId): void
    {
        if (! $seccion->despachos()->where('despacho_id', $despachoId)->exists()) {
            abort(403, 'Tu despacho no tiene permiso para agregar contenido en "'.$seccion->codigo.'".');
        }
    }

    private function sesionAbiertaOFalla(): Sesion
    {
        $sesion = Sesion::where('estado', 'abierta')->latest('fecha_sala')->first();

        if (! $sesion) {
            abort(422, 'No hay ninguna sesión abierta.');
        }

        return $sesion;
    }

    /**
     * Corta el paso si otro usuario tiene el bloqueo activo (heartbeat) sobre este
     * Punto (o su contenedor, en el caso de filas de tabla). No aplica a quien ya
     * tiene el bloqueo, ni si venció sin heartbeat.
     */
    private function autorizarNoBloqueadoPorOtro(Punto $punto, Usuario $usuario): void
    {
        if ($punto->bloqueado_por && $punto->bloqueado_por !== $usuario->id && $punto->estaBloqueado()) {
            abort(409, ($punto->bloqueadoPor->nombre ?? 'Otro usuario').' está editando esto ahora mismo.');
        }
    }
}
