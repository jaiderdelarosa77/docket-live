<?php

namespace App\Http\Controllers\Admin;

use App\Events\PuntoLiberado;
use App\Http\Controllers\Controller;
use App\Models\Punto;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BloqueoAdminController extends Controller
{
    public function index(): View
    {
        $puntos = Punto::with(['bloqueadoPor', 'seccion', 'despacho', 'sesion'])
            ->whereNotNull('bloqueado_por')
            ->where('bloqueado_hasta', '>', now())
            ->orderBy('bloqueado_hasta')
            ->get();

        return view('admin.bloqueos.index', ['puntos' => $puntos]);
    }

    public function liberar(Punto $punto): RedirectResponse
    {
        $sesionId = $punto->sesion_id;
        $contenidoHtml = $punto->contenido_html;
        $version = $punto->version;

        $punto->update(['bloqueado_por' => null, 'bloqueado_hasta' => null]);
        PuntoLiberado::dispatch($sesionId, $punto->id, $contenidoHtml, $version);

        return redirect()->route('admin.bloqueos.index')->with('exito', 'Bloqueo liberado.');
    }
}
