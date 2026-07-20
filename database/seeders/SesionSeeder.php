<?php

namespace Database\Seeders;

use App\Models\Sesion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SesionSeeder extends Seeder
{
    /**
     * Garantiza que exista una sesión "abierta" para poder trabajar antes de que
     * el comando programado del ciclo semanal (paso 9) exista.
     */
    public function run(): void
    {
        if (! Sesion::where('estado', 'abierta')->exists()) {
            Sesion::create([
                'fecha_sala' => now()->toDateString(),
                'estado' => 'abierta',
            ]);
        }
    }
}
