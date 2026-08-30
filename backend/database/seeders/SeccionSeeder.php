<?php

namespace Database\Seeders;

use App\Models\Seccion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeccionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $secciones = [
            [
                'codigo' => 'C.1',
                'titulo' => 'Comunicaciones',
                'tipo_contenido' => 'texto_enriquecido',
                'orden' => 1,
            ],
            [
                'codigo' => 'E.1',
                'titulo' => 'Solicitudes de traslado',
                'tipo_contenido' => 'texto_enriquecido',
                'orden' => 2,
            ],
            [
                'codigo' => 'F.16',
                'titulo' => 'Vigilancias judiciales',
                'tipo_contenido' => 'tabla_vigilancias',
                'orden' => 3,
            ],
            [
                'codigo' => 'ADIC',
                'titulo' => 'Puntos Adicionales',
                'tipo_contenido' => 'texto_enriquecido',
                'orden' => 4,
            ],
        ];

        foreach ($secciones as $seccion) {
            Seccion::updateOrCreate(
                ['codigo' => $seccion['codigo']],
                $seccion
            );
        }
    }
}
