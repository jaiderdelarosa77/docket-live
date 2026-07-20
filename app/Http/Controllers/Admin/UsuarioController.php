<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Despacho;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        return view('admin.usuarios.index', [
            'usuarios' => Usuario::with('despacho')->orderBy('nombre')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.usuarios.form', [
            'usuario' => new Usuario(),
            'despachos' => Despacho::orderBy('codigo')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarDatos($request);

        Usuario::create([
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'password_hash' => $datos['password'],
            'rol' => $datos['rol'],
            'despacho_id' => $datos['despacho_id'] ?? null,
            'asistente_habilitado' => $request->boolean('asistente_habilitado'),
        ]);

        return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario creado.');
    }

    public function edit(Usuario $usuario): View
    {
        return view('admin.usuarios.form', [
            'usuario' => $usuario,
            'despachos' => Despacho::orderBy('codigo')->get(),
        ]);
    }

    public function update(Request $request, Usuario $usuario): RedirectResponse
    {
        $datos = $this->validarDatos($request, $usuario);

        $usuario->nombre = $datos['nombre'];
        $usuario->correo = $datos['correo'];
        $usuario->rol = $datos['rol'];
        $usuario->despacho_id = $datos['despacho_id'] ?? null;
        // asistente_habilitado ya no se toca aquí: el formulario de edición dejó
        // de mandarlo (ver admin/usuarios/form.blade.php) porque duplicaba el
        // botón "Dar IA / Quitar IA" de la tabla — ahora ese botón (alternarAsistente())
        // es la única vía para un usuario existente.

        if (! empty($datos['password'])) {
            $usuario->password_hash = $datos['password'];
        }

        $usuario->save();

        return redirect()->route('admin.usuarios.index')->with('exito', 'Usuario actualizado.');
    }

    public function alternarActivo(Request $request, Usuario $usuario): RedirectResponse
    {
        if ($usuario->id === $request->user()->id) {
            return redirect()->route('admin.usuarios.index')->with('error', 'No puedes desactivar tu propio usuario.');
        }

        $usuario->update(['activo' => ! $usuario->activo]);

        $mensaje = $usuario->activo ? 'Usuario activado.' : 'Usuario desactivado.';

        return redirect()->route('admin.usuarios.index')->with('exito', $mensaje);
    }

    public function alternarAsistente(Usuario $usuario): RedirectResponse
    {
        $usuario->update(['asistente_habilitado' => ! $usuario->asistente_habilitado]);

        $mensaje = $usuario->asistente_habilitado
            ? 'Asistente de IA habilitado para este usuario.'
            : 'Asistente de IA deshabilitado para este usuario.';

        return redirect()->route('admin.usuarios.index')->with('exito', $mensaje);
    }

    private function validarDatos(Request $request, ?Usuario $usuario = null): array
    {
        $reglaPassword = $usuario ? ['nullable', 'string', 'min:6'] : ['required', 'string', 'min:6'];

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', 'unique:usuarios,correo,'.optional($usuario)->id],
            'password' => $reglaPassword,
            'rol' => ['required', 'in:despacho,admin'],
            'despacho_id' => ['nullable', 'exists:despachos,id', 'required_if:rol,despacho'],
        ], [
            'despacho_id.required_if' => 'Un usuario de rol "despacho" debe tener un despacho asignado.',
        ]);

        return $datos;
    }
}
