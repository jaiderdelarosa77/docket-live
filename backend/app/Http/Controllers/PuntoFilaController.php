<?php

namespace App\Http\Controllers;

use App\Events\FilaEliminada;
use App\Events\FilaGuardada;
use App\Events\FilasReordenadas;
use App\Http\Controllers\Concerns\ValidaSesionYDespacho;
use App\Models\Punto;
use App\Models\PuntoFila;
use App\Models\Seccion;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PuntoFilaController extends Controller
{
    use ValidaSesionYDespacho;

    /**
     * Filas de vigilancias judiciales (F.16): un Punto contenedor por
     * despacho dentro de la misma Seccion, creado de forma perezosa aquí. No
     * confundir con storeParaPunto(), que es para puntos SIERJU dentro de
     * secciones de texto — F.16 sigue exactamente igual que antes, solo que
     * ahora pasa por el permiso de seccion_despacho.
     */
    public function store(Request $request, Seccion $seccion): JsonResponse
    {
        $this->validarTipoTabla($seccion);

        $usuario = $request->user();
        $despachoId = $this->despachoDelUsuario($usuario);
        $this->autorizarPermisoEscritura($seccion, $despachoId);
        $sesion = $this->sesionAbiertaOFalla();
        $configuracion = $this->configuracionDeSeccion($seccion);

        $fila = DB::transaction(function () use ($sesion, $seccion, $despachoId, $usuario, $configuracion) {
            $contenedor = $this->obtenerOCrearContenedorVigilancias($sesion, $seccion, $despachoId, $usuario);
            $this->autorizarNoBloqueadoPorOtro($contenedor, $usuario);

            $siguienteOrden = PuntoFila::where('punto_id', $contenedor->id)->lockForUpdate()->max('orden');

            $datosVacios = $this->clavesConfiguradas($configuracion)
                ->mapWithKeys(fn ($clave) => [$clave => ''])
                ->all();

            return PuntoFila::create([
                'punto_id' => $contenedor->id,
                'despacho_id' => $despachoId,
                'datos' => $datosVacios,
                'orden' => ($siguienteOrden ?? 0) + 1,
            ]);
        });

        $filaSerializada = $this->serializar($fila);
        broadcast(new FilaGuardada($sesion->id, $seccion->id, $filaSerializada, true))->toOthers();

        return response()->json(['fila' => $filaSerializada], 201);
    }

    public function reordenar(Request $request, Seccion $seccion): JsonResponse
    {
        $this->validarTipoTabla($seccion);

        $datos = $request->validate([
            'orden' => ['required', 'array', 'min:1'],
            'orden.*' => ['integer', 'distinct'],
        ]);

        $usuario = $request->user();
        $despachoId = $this->despachoDelUsuario($usuario);
        $this->autorizarPermisoEscritura($seccion, $despachoId);
        $sesion = $this->sesionAbiertaOFalla();

        $contenedor = Punto::where('sesion_id', $sesion->id)
            ->where('seccion_id', $seccion->id)
            ->where('despacho_id', $despachoId)
            ->first();

        if (! $contenedor) {
            abort(422, 'No hay filas para reordenar.');
        }

        $filasSerializadas = $this->reordenarFilasDelContenedor($contenedor, $datos['orden']);

        broadcast(new FilasReordenadas($sesion->id, $seccion->id, $contenedor->id, $filasSerializadas->all()))->toOthers();

        return response()->json(['filas' => $filasSerializadas]);
    }

    /**
     * Agregar fila a un punto SIERJU (tipo_punto = tabla_sierju) ya existente
     * dentro de una sección de texto (C.1). A diferencia de vigilancias, aquí
     * no hay "contenedor perezoso": el Punto ya lo creó PuntoController::store
     * como cualquier otro punto de la lista — esta acción solo le agrega filas.
     */
    public function storeParaPunto(Request $request, Punto $punto): JsonResponse
    {
        $this->validarTipoSierju($punto);

        $usuario = $request->user();
        $this->autorizarPropiedadPunto($punto, $usuario);
        $this->autorizarSesionAbierta($punto);
        $this->autorizarNoBloqueadoPorOtro($punto, $usuario);

        $configuracion = $this->configuracionDePunto($punto);

        $fila = DB::transaction(function () use ($punto, $configuracion) {
            $siguienteOrden = PuntoFila::where('punto_id', $punto->id)->lockForUpdate()->max('orden');

            $datosVacios = $this->clavesConfiguradas($configuracion)
                ->mapWithKeys(fn ($clave) => [$clave => ''])
                ->all();

            return PuntoFila::create([
                'punto_id' => $punto->id,
                'despacho_id' => $punto->despacho_id,
                'datos' => $datosVacios,
                'orden' => ($siguienteOrden ?? 0) + 1,
            ]);
        });

        $filaSerializada = $this->serializar($fila);
        broadcast(new FilaGuardada($punto->sesion_id, $punto->seccion_id, $filaSerializada, true))->toOthers();

        return response()->json(['fila' => $filaSerializada], 201);
    }

    public function reordenarParaPunto(Request $request, Punto $punto): JsonResponse
    {
        $this->validarTipoSierju($punto);

        $datos = $request->validate([
            'orden' => ['required', 'array', 'min:1'],
            'orden.*' => ['integer', 'distinct'],
        ]);

        $usuario = $request->user();
        $this->autorizarPropiedadPunto($punto, $usuario);
        $this->autorizarSesionAbierta($punto);
        $this->autorizarNoBloqueadoPorOtro($punto, $usuario);

        $filasSerializadas = $this->reordenarFilasDelContenedor($punto, $datos['orden']);

        broadcast(new FilasReordenadas($punto->sesion_id, $punto->seccion_id, $punto->id, $filasSerializadas->all()))->toOthers();

        return response()->json(['filas' => $filasSerializadas]);
    }

    public function update(Request $request, PuntoFila $fila): JsonResponse
    {
        $configuracion = $this->configuracionDePunto($fila->punto);
        $usuario = $request->user();

        $this->autorizarPropiedadFila($fila, $usuario);
        $this->autorizarSesionAbierta($fila->punto);
        $this->autorizarNoBloqueadoPorOtro($fila->punto, $usuario);

        $datos = $this->validarDatos($request, $configuracion);

        $fila->update(['datos' => $datos]);

        $filaSerializada = $this->serializar($fila);
        broadcast(new FilaGuardada($fila->punto->sesion_id, $fila->punto->seccion_id, $filaSerializada, false))->toOthers();

        return response()->json(['fila' => $filaSerializada]);
    }

    public function destroy(Request $request, PuntoFila $fila): JsonResponse
    {
        $usuario = $request->user();
        $this->autorizarPropiedadFila($fila, $usuario);
        $this->autorizarSesionAbierta($fila->punto);
        $this->autorizarNoBloqueadoPorOtro($fila->punto, $usuario);

        $puntoId = $fila->punto_id;
        $filaId = $fila->id;
        $sesionId = $fila->punto->sesion_id;
        $seccionId = $fila->punto->seccion_id;

        $restantes = DB::transaction(function () use ($fila, $puntoId) {
            $fila->delete();

            $restantes = PuntoFila::where('punto_id', $puntoId)
                ->orderBy('orden')
                ->lockForUpdate()
                ->get();

            foreach ($restantes as $indice => $f) {
                $f->orden = $indice + 1;
                $f->save();
            }

            return $restantes;
        });

        broadcast(new FilaEliminada($sesionId, $seccionId, $puntoId, $filaId))->toOthers();

        return response()->json([
            'filas' => $restantes->map(fn ($f) => $this->serializar($f))->values(),
        ]);
    }

    private function reordenarFilasDelContenedor(Punto $contenedor, array $ordenSolicitado): Collection
    {
        $filas = PuntoFila::where('punto_id', $contenedor->id)->get()->keyBy('id');
        $idsSolicitados = collect($ordenSolicitado);

        if ($filas->count() !== $idsSolicitados->count() || $filas->keys()->diff($idsSolicitados)->isNotEmpty()) {
            abort(422, 'La lista de orden no coincide con las filas existentes.');
        }

        DB::transaction(function () use ($idsSolicitados, $filas) {
            // Dos fases, igual que en PuntoController::reordenar: una permutación
            // no monótona puede pedir un "orden" que todavía tiene otra fila sin
            // actualizar, chocando con la restricción única.
            foreach ($filas as $fila) {
                $fila->orden = -$fila->id;
                $fila->save();
            }

            foreach ($idsSolicitados->values() as $indice => $filaId) {
                $filas[$filaId]->orden = $indice + 1;
                $filas[$filaId]->save();
            }
        });

        return $filas->sortBy('orden')->values()->map(fn ($f) => $this->serializar($f));
    }

    private function obtenerOCrearContenedorVigilancias(
        \App\Models\Sesion $sesion,
        Seccion $seccion,
        int $despachoId,
        Usuario $usuario
    ): Punto {
        return Cache::lock("contenedor-tabla-{$sesion->id}-{$seccion->id}-{$despachoId}", 5)
            ->block(3, function () use ($sesion, $seccion, $despachoId, $usuario) {
                $atributosBusqueda = [
                    'sesion_id' => $sesion->id,
                    'seccion_id' => $seccion->id,
                    'despacho_id' => $despachoId,
                ];

                $contenedor = Punto::where($atributosBusqueda)->first();

                if ($contenedor) {
                    return $contenedor;
                }

                return Punto::create($atributosBusqueda + [
                    'numero_orden' => 1,
                    'version' => 1,
                    'creado_por' => $usuario->id,
                    'actualizado_por' => $usuario->id,
                ]);
            });
    }

    private function clavesConfiguradas(array $configuracion): Collection
    {
        $claves = collect($configuracion['columnas'])->pluck('clave');

        if (isset($configuracion['campo_decision'])) {
            $claves->push($configuracion['campo_decision']['clave']);
        }

        return $claves;
    }

    private function validarDatos(Request $request, array $configuracion): array
    {
        $columnas = collect($configuracion['columnas']);
        if (isset($configuracion['campo_decision'])) {
            $columnas = $columnas->push($configuracion['campo_decision']);
        }

        $reglas = ['datos' => ['required', 'array']];

        foreach ($columnas as $columna) {
            $clave = $columna['clave'];
            $reglas["datos.$clave"] = match ($columna['tipo']) {
                'fecha' => ['nullable', 'date'],
                'seleccion' => ['nullable', 'in:'.implode(',', $columna['opciones'])],
                'texto_largo' => ['nullable', 'string', 'max:5000'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        $validado = $request->validate($reglas);

        // Solo se guardan las claves conocidas de la configuración, y se les quita
        // cualquier etiqueta HTML (son campos de texto plano, no enriquecido).
        return $columnas->pluck('clave')->mapWithKeys(function ($clave) use ($validado) {
            $valor = $validado['datos'][$clave] ?? '';

            return [$clave => is_string($valor) ? trim(strip_tags($valor)) : $valor];
        })->all();
    }

    private function validarTipoTabla(Seccion $seccion): void
    {
        if ($seccion->tipo_contenido !== 'tabla_vigilancias') {
            abort(422, 'Esta sección no admite filas de tabla.');
        }
    }

    private function validarTipoSierju(Punto $punto): void
    {
        if ($punto->tipo_punto !== 'tabla_sierju') {
            abort(422, 'Este punto no admite filas de tabla.');
        }
    }

    private function configuracionDeSeccion(Seccion $seccion): array
    {
        return config('secciones_tabla.'.$seccion->tipo_contenido);
    }

    private function configuracionDePunto(Punto $punto): array
    {
        $clave = $punto->tipo_punto === 'tabla_sierju' ? 'tabla_sierju' : $punto->seccion->tipo_contenido;

        return config('secciones_tabla.'.$clave);
    }

    private function autorizarPropiedadFila(PuntoFila $fila, Usuario $usuario): void
    {
        if ($fila->despacho_id !== $usuario->despacho_id) {
            abort(403, 'No puedes modificar una fila de otro despacho.');
        }
    }

    private function autorizarPropiedadPunto(Punto $punto, Usuario $usuario): void
    {
        if ($punto->despacho_id !== $usuario->despacho_id) {
            abort(403, 'No puedes modificar un punto de otro despacho.');
        }
    }

    private function autorizarSesionAbierta(Punto $contenedor): void
    {
        if ($contenedor->sesion->estado !== 'abierta') {
            abort(403, 'Esta sesión ya está cerrada; no se puede modificar.');
        }
    }

    private function serializar(PuntoFila $fila): array
    {
        return [
            'id' => $fila->id,
            'punto_id' => $fila->punto_id,
            'despacho_id' => $fila->despacho_id,
            'orden' => $fila->orden,
            'datos' => $fila->datos,
        ];
    }
}
