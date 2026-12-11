<?php

namespace App\Http\Controllers;

use App\Events\PuntoBloqueado;
use App\Events\PuntoLiberado;
use App\Http\Controllers\Concerns\ValidaSesionYDespacho;
use App\Models\Punto;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BloqueoController extends Controller
{
    use ValidaSesionYDespacho;

    /**
     * Toma (o refresca, si ya lo tenía) el bloqueo de 30s sobre un Punto — sea un
     * punto de texto o el contenedor completo de una tabla. Se llama al enfocar el
     * editor/campo, y luego cada pocos segundos como heartbeat mientras se sigue
     * editando.
     */
    public function tomar(Request $request, Punto $punto): JsonResponse
    {
        $usuario = $request->user();
        $this->autorizarAcceso($punto, $usuario);

        if ($punto->bloqueado_por && $punto->bloqueado_por !== $usuario->id && $punto->estaBloqueado()) {
            return response()->json([
                'message' => "{$punto->bloqueadoPor->nombre} está editando esto ahora mismo.",
                'bloqueado_por_nombre' => $punto->bloqueadoPor->nombre,
                'bloqueado_hasta' => $punto->bloqueado_hasta,
            ], 409);
        }

        // Solo se difunde cuando el bloqueo cambia de dueño (primera vez que se
        // toma); los heartbeats de refresco del mismo usuario no generan ruido en
        // el canal cada pocos segundos.
        $esNuevo = $punto->bloqueado_por !== $usuario->id;

        $punto->update([
            'bloqueado_por' => $usuario->id,
            'bloqueado_hasta' => now()->addSeconds(30),
        ]);

        if ($esNuevo) {
            broadcast(new PuntoBloqueado(
                $punto->sesion_id,
                $punto->id,
                $usuario->id,
                $usuario->nombre,
                $punto->bloqueado_hasta->toIso8601String(),
            ))->toOthers();
        }

        // El contenido/versión actuales van en la misma respuesta: quien toma el
        // bloqueo no puede depender de haber recibido a tiempo el evento de
        // WebSocket de la liberación anterior (puede perderse en una reconexión).
        // Sin esto, alguien podía quedar editando sobre una base desactualizada y
        // chocar con un conflicto de versión en su propio primer guardado, pese a
        // tener el bloqueo en exclusiva.
        return response()->json([
            'bloqueado_hasta' => $punto->bloqueado_hasta,
            'contenido_html' => $punto->contenido_html,
            'version' => $punto->version,
            'filas' => $punto->filas()->orderBy('orden')->get()->map(fn ($fila) => [
                'id' => $fila->id,
                'despacho_id' => $fila->despacho_id,
                'datos' => $fila->datos,
            ])->all(),
        ]);
    }

    /**
     * Libera el bloqueo. Solo quien lo tiene puede liberarlo desde aquí; liberar el
     * de otro usuario (atascado) es tarea del panel de administrador (paso 11).
     */
    public function liberar(Request $request, Punto $punto): JsonResponse
    {
        $usuario = $request->user();

        if ($punto->bloqueado_por === $usuario->id) {
            $punto->update(['bloqueado_por' => null, 'bloqueado_hasta' => null]);
            broadcast(new PuntoLiberado(
                $punto->sesion_id,
                $punto->id,
                $punto->contenido_html,
                $punto->version,
            ))->toOthers();
        }

        return response()->json(['ok' => true]);
    }

    private function autorizarAcceso(Punto $punto, Usuario $usuario): void
    {
        if ($punto->despacho_id !== null) {
            if ($punto->despacho_id !== $usuario->despacho_id) {
                abort(403, 'No puedes editar contenido de otro despacho.');
            }

            return;
        }

        // Contenedor compartido (ej. tabla SIERJU): cualquier usuario con despacho puede tomarlo.
        if (! $usuario->despacho_id) {
            abort(403, 'Tu usuario no tiene un despacho asignado; no puedes editar contenido.');
        }
    }
}
