<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Despacho;
use App\Models\Seccion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeccionController extends Controller
{
    private const TIPOS = ['texto_enriquecido', 'tabla_vigilancias'];

    public function index(): View
    {
        return view('admin.secciones.index', [
            'secciones' => Seccion::with('despachos')->orderBy('orden')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.secciones.form', [
            'seccion' => new Seccion(),
            'tipos' => self::TIPOS,
            'despachos' => Despacho::orderBy('codigo')->get(),
            'despachosAsignados' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarDatos($request);
        $despachosAsignados = $this->validarDespachos($request);

        $seccion = Seccion::create($datos);
        $seccion->despachos()->sync($despachosAsignados);

        return redirect()->route('admin.secciones.index')->with('exito', 'Sección creada.');
    }

    public function edit(Seccion $seccion): View
    {
        return view('admin.secciones.form', [
            'seccion' => $seccion,
            'tipos' => self::TIPOS,
            'despachos' => Despacho::orderBy('codigo')->get(),
            'despachosAsignados' => $seccion->despachos->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Seccion $seccion): RedirectResponse
    {
        $datos = $this->validarDatos($request, $seccion);
        $despachosAsignados = $this->validarDespachos($request);

        $seccion->update($datos);
        $seccion->despachos()->sync($despachosAsignados);

        return redirect()->route('admin.secciones.index')->with('exito', 'Sección actualizada.');
    }

    public function destroy(Seccion $seccion): RedirectResponse
    {
        if ($seccion->puntos()->exists()) {
            return redirect()->route('admin.secciones.index')
                ->with('error', 'No se puede eliminar "'.$seccion->codigo.'": ya tiene puntos guardados. Desactívala en su lugar o pide ayuda técnica si de verdad hace falta borrarla.');
        }

        $seccion->delete();

        return redirect()->route('admin.secciones.index')->with('exito', 'Sección eliminada.');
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
