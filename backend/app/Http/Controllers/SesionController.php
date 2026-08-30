<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\NavegaSesiones;
use App\Models\Punto;
use App\Models\Seccion;
use App\Models\Sesion;
use Illuminate\View\View;

class SesionController extends Controller
{
    use NavegaSesiones;

    public function activa(): View
    {
        $sesion = Sesion::where('estado', 'abierta')->latest('fecha_sala')->first();

        return $this->renderizar($sesion);
    }

    /**
     * Vista de cualquier sesión (histórica incluida) en modo de solo lectura si
     * ya está cerrada. Reutiliza el mismo layout/partials de la sesión activa:
     * cuando $soloLectura es true, las secciones fuerzan a que nadie tenga
     * "despacho propio" y todo se renderiza por la rama de solo lectura ya
     * existente (ver seccion-texto.blade.php / seccion-tabla.blade.php).
     */
    public function mostrar(Sesion $sesion): View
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

        return view('sesiones.activa', [
            'sesion' => $sesion,
            'secciones' => $secciones,
            'puntosPorSeccion' => $puntosPorSeccion,
            'columnasTabla' => config('secciones_tabla'),
            'soloLectura' => ! $sesion || $sesion->estado === 'cerrada',
            'rutaVerSesion' => fn (Sesion $s) => route('sesiones.mostrar', $s),
            ...$this->datosNavegacionSesiones($sesion),
        ]);
    }
}
