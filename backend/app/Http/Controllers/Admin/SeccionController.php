<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SeccionResource;
use App\Models\Seccion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeccionController extends Controller
{
    private const TIPOS = ['texto_enriquecido', ...Seccion::TIPOS_TABLA];

    public function index(): JsonResponse
    {
        return response()->json([
            'secciones' => SeccionResource::collection(Seccion::with('despachos')->orderBy('orden')->get()),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validarDatos($request);
        $despachosAsignados = $this->validarDespachos($request);

        $seccion = Seccion::create($datos);
        $seccion->despachos()->sync($despachosAsignados);

        return response()->json(['seccion' => SeccionResource::make($seccion->load('despachos'))], 201);
    }

    public function update(Request $request, Seccion $seccion): JsonResponse
    {
        $datos = $this->validarDatos($request, $seccion);
        $despachosAsignados = $this->validarDespachos($request);

        $seccion->update($datos);
        $seccion->despachos()->sync($despachosAsignados);

        return response()->json(['seccion' => SeccionResource::make($seccion->load('despachos'))]);
    }

    public function destroy(Seccion $seccion): JsonResponse
    {
        if ($seccion->puntos()->exists()) {
            abort(422, 'No se puede eliminar "'.$seccion->codigo.'": ya tiene puntos guardados. Desactívala en su lugar o pide ayuda técnica si de verdad hace falta borrarla.');
        }

        $seccion->delete();

        return response()->json(['message' => 'Sección eliminada.']);
    }

    private function validarDatos(Request $request, ?Seccion $seccion = null): array
    {
        return $request->validate([
            'codigo' => ['required', 'string', 'max:20', 'unique:secciones,codigo,'.optional($seccion)->id],
            'titulo' => ['required', 'string', 'max:255'],
            'tipo_contenido' => ['required', 'in:'.implode(',', self::TIPOS)],
            'orden' => ['required', 'integer', 'min:1'],
        ]);
    }

    /**
     * Despachos con permiso de escribir en esta sección (tabla seccion_despacho).
     * Más de uno asignado = sección compartida; exactamente uno = exclusiva.
     */
    private function validarDespachos(Request $request): array
    {
        return $request->validate([
            'despachos' => ['nullable', 'array'],
            'despachos.*' => ['integer', 'exists:despachos,id'],
        ])['despachos'] ?? [];
    }
}
