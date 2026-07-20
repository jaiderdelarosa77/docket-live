<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Despacho;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DespachoController extends Controller
{
    public function index(): View
    {
        return view('admin.despachos.index', [
            'despachos' => Despacho::orderBy('codigo')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.despachos.form', [
            'despacho' => new Despacho(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarDatos($request);

        Despacho::create($datos);

        return redirect()->route('admin.despachos.index')->with('exito', 'Despacho creado.');
    }

    public function edit(Despacho $despacho): View
    {
        return view('admin.despachos.form', ['despacho' => $despacho]);
    }

    public function update(Request $request, Despacho $despacho): RedirectResponse
    {
        $datos = $this->validarDatos($request, $despacho);

        $despacho->update($datos);

        return redirect()->route('admin.despachos.index')->with('exito', 'Despacho actualizado.');
    }

    public function alternarActivo(Despacho $despacho): RedirectResponse
    {
        $despacho->update(['activo' => ! $despacho->activo]);

        $mensaje = $despacho->activo ? 'Despacho activado.' : 'Despacho desactivado.';

        return redirect()->route('admin.despachos.index')->with('exito', $mensaje);
    }

    private function validarDatos(Request $request, ?Despacho $despacho = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'codigo' => ['required', 'string', 'max:20', 'unique:despachos,codigo,'.optional($despacho)->id],
        ]);
    }
}
