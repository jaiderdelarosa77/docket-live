<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\DespachoResource;
use App\Models\Despacho;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DespachoController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'despachos' => DespachoResource::collection(Despacho::orderBy('codigo')->get()),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validarDatos($request);

        $despacho = Despacho::create($datos);

        return response()->json(['despacho' => DespachoResource::make($despacho)], 201);
    }

    public function update(Request $request, Despacho $despacho): JsonResponse
    {
        $datos = $this->validarDatos($request, $despacho);

        $despacho->update($datos);

        return response()->json(['despacho' => DespachoResource::make($despacho)]);
    }

    public function alternarActivo(Despacho $despacho): JsonResponse
    {
        $despacho->update(['activo' => ! $despacho->activo]);

        return response()->json(['despacho' => DespachoResource::make($despacho)]);
    }

    private function validarDatos(Request $request, ?Despacho $despacho = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'codigo' => ['required', 'string', 'max:20', 'unique:despachos,codigo,'.optional($despacho)->id],
        ]);
    }
}
