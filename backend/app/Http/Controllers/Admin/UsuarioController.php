<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'usuarios' => UsuarioResource::collection(Usuario::with('despacho')->orderBy('nombre')->get()),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $datos = $this->validarDatos($request);

        $usuario = Usuario::create([
            'nombre' => $datos['nombre'],
            'correo' => $datos['correo'],
            'password_hash' => $datos['password'],
            'rol' => $datos['rol'],
            'despacho_id' => $datos['despacho_id'] ?? null,
            'asistente_habilitado' => $request->boolean('asistente_habilitado'),
        ]);

        return response()->json(['usuario' => UsuarioResource::make($usuario)], 201);
    }

    public function update(Request $request, Usuario $usuario): JsonResponse
    {
        $datos = $this->validarDatos($request, $usuario);

        $usuario->nombre = $datos['nombre'];
        $usuario->correo = $datos['correo'];
        $usuario->rol = $datos['rol'];
        $usuario->despacho_id = $datos['despacho_id'] ?? null;
        // asistente_habilitado ya no se toca aquí: duplicaba el botón "Dar IA /
        // Quitar IA" — alternarAsistente() es la única vía para un usuario existente.

        if (! empty($datos['password'])) {
            $usuario->password_hash = $datos['password'];
        }

        $usuario->save();

        return response()->json(['usuario' => UsuarioResource::make($usuario)]);
    }

    public function alternarActivo(Request $request, Usuario $usuario): JsonResponse
    {
        if ($usuario->id === $request->user()->id) {
            abort(422, 'No puedes desactivar tu propio usuario.');
        }

        $usuario->update(['activo' => ! $usuario->activo]);

        return response()->json(['usuario' => UsuarioResource::make($usuario)]);
    }

    public function alternarAsistente(Usuario $usuario): JsonResponse
    {
        $usuario->update(['asistente_habilitado' => ! $usuario->asistente_habilitado]);

        return response()->json(['usuario' => UsuarioResource::make($usuario)]);
    }

    private function validarDatos(Request $request, ?Usuario $usuario = null): array
    {
        $reglaPassword = $usuario ? ['nullable', 'string', 'min:6'] : ['required', 'string', 'min:6'];

        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'email', 'max:255', 'unique:usuarios,correo,'.optional($usuario)->id],
            'password' => $reglaPassword,
            'rol' => ['required', 'in:despacho,admin'],
            'despacho_id' => ['nullable', 'exists:despachos,id', 'required_if:rol,despacho'],
        ], [
            'despacho_id.required_if' => 'Un usuario de rol "despacho" debe tener un despacho asignado.',
        ]);
    }
}
