<?php

namespace Database\Seeders;

use App\Models\Despacho;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DespachoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $despachos = [
            ['codigo' => 'D01', 'nombre' => 'Despacho 01 — Consejero Andrés Mejía'],
            ['codigo' => 'D02', 'nombre' => 'Despacho 02 — Presidencia, José Eudoro Narváez'],
            ['codigo' => 'D03', 'nombre' => 'Despacho 03 — Consejera Diana Alexandra Castañeda'],
        ];

        foreach ($despachos as $despacho) {
            Despacho::updateOrCreate(
                ['codigo' => $despacho['codigo']],
                ['nombre' => $despacho['nombre']]
            );
        }
    }
}
