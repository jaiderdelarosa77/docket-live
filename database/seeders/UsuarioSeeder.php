<?php

namespace Database\Seeders;

use App\Models\Despacho;
use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    /**
     * Usuarios de prueba para el piloto. Contraseña de todos: "password".
     * Nota: esto es solo para desarrollo; el alta real de usuarios se hace
     * desde el panel de administrador (paso 11).
     */
    public function run(): void
    {
        Usuario::updateOrCreate(
            ['correo' => 'admin@example.com'],
            [
                'nombre' => 'Administrador',
                'password_hash' => 'password',
                'rol' => 'admin',
                'despacho_id' => null,
            ]
        );

        $despachos = Despacho::orderBy('codigo')->get();

        foreach ($despachos as $despacho) {
            Usuario::updateOrCreate(
                ['correo' => strtolower($despacho->codigo).'@example.com'],
                [
                    'nombre' => 'Usuario '.$despacho->codigo,
                    'password_hash' => 'password',
                    'rol' => 'despacho',
                    'despacho_id' => $despacho->id,
                ]
            );
        }

        // Segundo usuario del despacho 01, para poder probar en el navegador (dos
        // pestañas/perfiles) el bloqueo por heartbeat con dos personas reales del
        // mismo despacho editando el mismo punto a la vez (caso de uso 9).
        $despachoD01 = Despacho::where('codigo', 'D01')->first();

        if ($despachoD01) {
            Usuario::updateOrCreate(
                ['correo' => 'd01b@example.com'],
                [
                    'nombre' => 'Usuario D01-B',
                    'password_hash' => 'password',
                    'rol' => 'despacho',
                    'despacho_id' => $despachoD01->id,
                ]
            );
        }
    }
}
