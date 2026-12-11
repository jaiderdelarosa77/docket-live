<?php

namespace App\Http\Controllers;

use App\Models\Punto;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PuntoRevisionController extends Controller
{
    public function index(Request $request, Punto $punto): JsonResponse
    {
        $usuario = $request->user();
        if (! $usuario->esAdmin() && $punto->despacho_id !== $usuario->despacho_id) {
            abort(403);
        }

        if ($punto->tipo_punto !== 'texto') {
            abort(422, 'Este punto no tiene historial de texto.');
        }

        $revisiones = $punto->revisiones()->latest('id')->limit(100)->get();
        if ($revisiones->isEmpty()) {
            return response()->json(['revisiones' => [[
                'id' => 0,
                'version' => $punto->version,
                'contenido_html' => $punto->contenido_html ?? '<p></p>',
                'autores' => [$punto->actualizadoPor->nombre],
                'creado_en' => $punto->updated_at,
            ]]]);
        }

        $usuarios = Usuario::whereIn('id', $revisiones->pluck('autores')->flatten()->unique())
            ->pluck('nombre', 'id');

        return response()->json(['revisiones' => $revisiones->map(fn ($revision) => [
            'id' => $revision->id,
            'version' => $revision->version,
            'contenido_html' => $revision->contenido_html,
            'autores' => collect($revision->autores)->map(fn ($id) => $usuarios[$id] ?? 'Usuario eliminado')->values(),
            'creado_en' => $revision->updated_at,
        ])]);
    }
}
