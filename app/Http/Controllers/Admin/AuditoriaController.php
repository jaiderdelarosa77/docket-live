<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Punto;
use App\Models\Sesion;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditoriaController extends Controller
{
    public function index(Request $request): View
    {
        $sesiones = Sesion::orderByDesc('fecha_sala')->get();

        $sesionId = $request->integer('sesion_id')
            ?: optional(Sesion::where('estado', 'abierta')->latest('fecha_sala')->first())->id;

        $puntos = Punto::with(['seccion', 'despacho', 'creadoPor', 'actualizadoPor'])
            ->when($sesionId, fn ($query) => $query->where('sesion_id', $sesionId))
            ->orderBy('seccion_id')
            ->orderBy('despacho_id')
            ->orderBy('numero_orden')
            ->get();

        return view('admin.auditoria.index', [
            'sesiones' => $sesiones,
            'sesionId' => $sesionId,
            'puntos' => $puntos,
        ]);
    }
}
