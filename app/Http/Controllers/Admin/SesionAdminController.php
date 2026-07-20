<?php

namespace App\Http\Controllers\Admin;

use App\Console\Commands\CerrarSesionSemanal;
use App\Http\Controllers\Controller;
use App\Models\Sesion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SesionAdminController extends Controller
{
    public function index(): View
    {
        return view('admin.sesiones.index', [
            'sesiones' => Sesion::orderByDesc('fecha_sala')->get(),
        ]);
    }

    /**
     * Fuerza el mismo ciclo que corre automáticamente los lunes: cierra la
     * sesión abierta actual y abre la siguiente. Se reutiliza el comando para
     * no duplicar la lógica (numeración de fecha, transacción, etc.).
     */
    public function cerrar(Sesion $sesion): RedirectResponse
    {
        if ($sesion->estado !== 'abierta') {
            return redirect()->route('admin.sesiones.index')->with('error', 'Esa sesión ya está cerrada.');
        }

        Artisan::call(CerrarSesionSemanal::class);

        return redirect()->route('admin.sesiones.index')->with('exito', 'Sesión cerrada y la siguiente quedó abierta.');
    }

    /**
     * Reabre una sesión cerrada por error. Si había otra sesión abierta en ese
     * momento, se cierra primero — el sistema asume que solo hay una sesión
     * abierta a la vez en todas partes (SesionController, validaciones de
     * escritura, etc.).
     */
    public function reabrir(Sesion $sesion): RedirectResponse
    {
        if ($sesion->estado !== 'cerrada') {
            return redirect()->route('admin.sesiones.index')->with('error', 'Esa sesión ya está abierta.');
        }

        DB::transaction(function () use ($sesion) {
            Sesion::where('estado', 'abierta')
                ->where('id', '!=', $sesion->id)
                ->update(['estado' => 'cerrada']);

            $sesion->update(['estado' => 'abierta']);
        });

        return redirect()->route('admin.sesiones.index')->with('exito', 'Sesión reabierta.');
    }
}
