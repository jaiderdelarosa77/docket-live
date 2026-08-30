<?php

namespace App\Http\Controllers;

use App\Events\PuntoEliminado;
use App\Events\PuntoGuardado;
use App\Events\PuntosReordenados;
use App\Http\Controllers\Concerns\ValidaSesionYDespacho;
use App\Http\Resources\PuntoResource;
use App\Models\Punto;
use App\Models\Seccion;
use App\Models\Usuario;
use App\Support\SanitizadorHtml;
use Firebase\JWT\JWT;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class PuntoController extends Controller
{
    use ValidaSesionYDespacho;

    /**
     * Los 4 métodos de este controlador ya hicieron commit (fuera de
     * DB::transaction) antes de llegar aquí — si el broadcast falla (ej.
     * Reverb caído), el punto ya quedó guardado en la BD. Antes esto tumbaba
     * la petición con un 500 pese a que la operación sí tuvo éxito, y el
     * cliente podía reintentar y duplicar el punto. Se registra el fallo y se
     * deja que la respuesta 2xx ya ganada siga su curso; el usuario solo
     * pierde la notificación en vivo a otros despachos, no su dato.
     */
    private function difundir(callable $emitirEvento): void
    {
        try {
            $emitirEvento();
        } catch (Throwable $excepcion) {
            Log::warning('No se pudo difundir el evento de punto en tiempo real.', [
                'excepcion' => $excepcion->getMessage(),
            ]);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'seccion_id' => ['required', 'integer', 'exists:secciones,id'],
            'tipo_punto' => ['nullable', 'in:texto,tabla_sierju'],
            'contenido_html' => ['nullable', 'string'],
        ]);

        $usuario = $request->user();
        $despachoId = $this->despachoDelUsuario($usuario);
        $seccion = Seccion::findOrFail($datos['seccion_id']);
        $tipoPunto = $datos['tipo_punto'] ?? 'texto';

        if ($seccion->tipo_contenido !== 'texto_enriquecido') {
            abort(422, 'Esta sección no admite puntos de texto enriquecido.');
        }

        $this->autorizarPermisoEscritura($seccion, $despachoId);

        $sesion = $this->sesionAbiertaOFalla();

        $punto = DB::transaction(function () use ($sesion, $seccion, $despachoId, $usuario, $datos, $tipoPunto) {
            $siguienteNumero = Punto::where('sesion_id', $sesion->id)
                ->where('seccion_id', $seccion->id)
                ->where('despacho_id', $despachoId)
                ->lockForUpdate()
                ->max('numero_orden');

            return Punto::create([
                'sesion_id' => $sesion->id,
                'seccion_id' => $seccion->id,
                'despacho_id' => $despachoId,
                'tipo_punto' => $tipoPunto,
                'numero_orden' => ($siguienteNumero ?? 0) + 1,
                'contenido_html' => $tipoPunto === 'texto'
                    ? SanitizadorHtml::limpiar($datos['contenido_html'] ?? '<p></p>')
                    : null,
                'version' => 1,
                'creado_por' => $usuario->id,
                'actualizado_por' => $usuario->id,
            ]);
        });

        $punto->setRelation('seccion', $seccion);
        $puntoSerializado = PuntoResource::make($punto)->resolve();
        $this->difundir(fn () => broadcast(new PuntoGuardado($sesion->id, $puntoSerializado, true))->toOthers());

        return response()->json([
            'punto' => $puntoSerializado,
        ], 201);
    }

    public function update(Request $request, Punto $punto): JsonResponse
    {
        $datos = $request->validate([
            'contenido_html' => ['required', 'string'],
            'version' => ['required', 'integer'],
        ]);

        $usuario = $request->user();
        $this->autorizarPropiedad($punto, $usuario);
        $this->autorizarSesionAbierta($punto);
        $this->autorizarNoBloqueadoPorOtro($punto, $usuario);

        if ($punto->tipo_punto !== 'texto') {
            abort(422, 'Este punto es de tabla; sus datos se editan por fila, no como texto.');
        }

        if ($datos['version'] !== $punto->version) {
            return response()->json([
                'conflicto' => true,
                'message' => 'Alguien más guardó este punto antes que tú.',
                'punto_servidor' => PuntoResource::make($punto),
            ], 409);
        }

        $punto->update([
            'contenido_html' => SanitizadorHtml::limpiar($datos['contenido_html']),
            'version' => $punto->version + 1,
            'actualizado_por' => $usuario->id,
        ]);

        $puntoSerializado = PuntoResource::make($punto)->resolve();
        $this->difundir(fn () => broadcast(new PuntoGuardado($punto->sesion_id, $puntoSerializado, false))->toOthers());

        return response()->json([
            'punto' => $puntoSerializado,
        ]);
    }

    public function destroy(Request $request, Punto $punto): JsonResponse
    {
        $usuario = $request->user();
        $this->autorizarPropiedad($punto, $usuario);
        $this->autorizarSesionAbierta($punto);
        $this->autorizarNoBloqueadoPorOtro($punto, $usuario);

        $seccion = $punto->seccion;
        $sesionId = $punto->sesion_id;
        $seccionId = $punto->seccion_id;
        $despachoId = $punto->despacho_id;

        $restantes = DB::transaction(function () use ($punto, $sesionId, $seccionId, $despachoId) {
            $punto->delete();

            $restantes = Punto::with(['filas' => fn ($query) => $query->orderBy('orden')])
                ->where('sesion_id', $sesionId)
                ->where('seccion_id', $seccionId)
                ->where('despacho_id', $despachoId)
                ->orderBy('numero_orden')
                ->lockForUpdate()
                ->get();

            foreach ($restantes as $indice => $p) {
                $p->numero_orden = $indice + 1;
                $p->save();
            }

            return $restantes;
        });

        $restantes->each(fn ($p) => $p->setRelation('seccion', $seccion));
        $puntosSerializados = PuntoResource::collection($restantes)->resolve();

        $this->difundir(fn () => broadcast(new PuntoEliminado($sesionId, $seccionId, $despachoId, $punto->id, $puntosSerializados))->toOthers());

        return response()->json([
            'puntos' => $puntosSerializados,
        ]);
    }

    public function reordenar(Request $request): JsonResponse
    {
        $datos = $request->validate([
            'seccion_id' => ['required', 'integer', 'exists:secciones,id'],
            'orden' => ['required', 'array', 'min:1'],
            'orden.*' => ['integer', 'distinct'],
        ]);

        $usuario = $request->user();
        $despachoId = $this->despachoDelUsuario($usuario);
        $seccion = Seccion::findOrFail($datos['seccion_id']);
        $sesion = $this->sesionAbiertaOFalla();

        $puntos = Punto::where('sesion_id', $sesion->id)
            ->where('seccion_id', $seccion->id)
            ->where('despacho_id', $despachoId)
            ->get()
            ->keyBy('id');

        $idsSolicitados = collect($datos['orden']);

        if ($puntos->count() !== $idsSolicitados->count() || $puntos->keys()->diff($idsSolicitados)->isNotEmpty()) {
            abort(422, 'La lista de orden no coincide con los puntos existentes de tu despacho en esta sección.');
        }

        DB::transaction(function () use ($idsSolicitados, $puntos) {
            // Reasignar en dos fases: una permutación no monótona (ej. invertir el
            // orden) puede pedir un numero_orden que todavía tiene otra fila sin
            // actualizar, chocando con la restricción única. Los valores negativos
            // (basados en el id, que es único) no colisionan entre sí ni con ningún
            // numero_orden real (siempre >= 1).
            foreach ($puntos as $punto) {
                $punto->numero_orden = -$punto->id;
                $punto->save();
            }

            foreach ($idsSolicitados->values() as $indice => $puntoId) {
                $puntos[$puntoId]->numero_orden = $indice + 1;
                $puntos[$puntoId]->save();
            }
        });

        $puntosOrdenados = $puntos->sortBy('numero_orden')->values();
        $puntosOrdenados->each(fn ($p) => $p->setRelation('seccion', $seccion));
        $puntosSerializados = PuntoResource::collection($puntosOrdenados)->resolve();

        $this->difundir(fn () => broadcast(new PuntosReordenados($sesion->id, $seccion->id, $despachoId, $puntosSerializados))->toOthers());

        return response()->json([
            'puntos' => $puntosSerializados,
        ]);
    }

    public function subirImagen(Request $request): JsonResponse
    {
        $request->validate([
            'imagen' => ['required', 'image', 'max:5120', 'mimes:jpg,jpeg,png,gif,webp'],
        ]);

        $this->despachoDelUsuario($request->user());

        $ruta = $request->file('imagen')->store('puntos-imagenes', 'public');

        // URL relativa a propósito (no Storage::url(), que depende de APP_URL): así
        // funciona sin importar el host/puerto real desde el que se accede a la app.
        return response()->json([
            'url' => '/storage/'.$ruta,
        ]);
    }

    /**
     * Token corto (JWT, secreto compartido) que valida onAuthenticate en el
     * servicio Node de Hocuspocus antes de dejar entrar a este usuario al
     * documento colaborativo del punto — reemplaza el lock pesimista de
     * bloqueo.js para contenido de texto (Fase 2 de MIGRACION.md). La misma
     * regla de dueño que exigía el guardado manual (autorizarPropiedad) sigue
     * aplicando: solo el despacho dueño del punto puede editar su texto.
     */
    public function tokenColaboracion(Request $request, Punto $punto): JsonResponse
    {
        $usuario = $request->user();
        $this->autorizarPropiedad($punto, $usuario);
        $this->autorizarSesionAbierta($punto);

        if ($punto->tipo_punto !== 'texto') {
            abort(422, 'Este punto no admite edición colaborativa de texto.');
        }

        $ttl = (int) config('services.hocuspocus.jwt_ttl');

        $token = JWT::encode([
            'usuario_id' => $usuario->id,
            'punto_id' => $punto->id,
            'iat' => now()->timestamp,
            'exp' => now()->addSeconds($ttl)->timestamp,
        ], config('services.hocuspocus.jwt_secret'), 'HS256');

        return response()->json(['token' => $token]);
    }

    private function autorizarPropiedad(Punto $punto, Usuario $usuario): void
    {
        if ($punto->despacho_id !== $usuario->despacho_id) {
            abort(403, 'No puedes modificar un punto de otro despacho.');
        }
    }

    private function autorizarSesionAbierta(Punto $punto): void
    {
        if ($punto->sesion->estado !== 'abierta') {
            abort(403, 'Esta sesión ya está cerrada; no se puede modificar.');
        }
    }
}
