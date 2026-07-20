<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NavegaSesiones;
use App\Models\Punto;
use App\Models\Seccion;
use App\Models\Sesion;
use Illuminate\View\View;

class SalaController extends Controller
{
    use NavegaSesiones;

    /**
     * Vista de sala en modo presentación (solo lectura), pensada para
     * proyectar durante la reunión semanal — pantalla separada del
     * formulario de captura.
     */
    public function mostrar(): View
    {
        $sesion = Sesion::where('estado', 'abierta')->latest('fecha_sala')->first();

        return $this->renderizar($sesion);
    }

    /**
     * Misma vista de sala pero para una sesión histórica específica — usa los
     * mismos partials, así que la navegación por ancla de sección funciona
     * igual que en la sesión activa.
     */
    public function mostrarSesion(Sesion $sesion): View
    {
        return $this->renderizar($sesion);
    }

    private function renderizar(?Sesion $sesion): View
    {
        $secciones = Seccion::orderBy('orden')->get();

        $puntosPorSeccion = $sesion
            ? Punto::with(['despacho', 'filas' => fn ($query) => $query->orderBy('orden'), 'filas.despacho'])
                ->where('sesion_id', $sesion->id)
                ->orderBy('despacho_id')
                ->orderBy('numero_orden')
                ->get()
                ->groupBy('seccion_id')
            : collect();

        return view('sala.mostrar', [
            'sesion' => $sesion,
            'secciones' => $secciones,
            'puntosPorSeccion' => $puntosPorSeccion,
            'columnasTabla' => config('secciones_tabla'),
            'rutaVerSesion' => fn (Sesion $s) => route('sala.mostrar-sesion', $s),
            ...$this->datosNavegacionSesiones($sesion),
        ]);
    }
}
