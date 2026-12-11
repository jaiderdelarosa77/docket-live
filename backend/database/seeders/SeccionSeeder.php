<?php

namespace Database\Seeders;

use App\Models\Despacho;
use App\Models\Seccion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SeccionSeeder extends Seeder
{
    public function run(): void
    {
        $secciones = [
            ['A', 'Verificación del quórum'],
            ['B.1', 'Consideración actas'],
            ['B.2', 'Aprobación actas'],
            ['C.1', 'Comunicaciones'],
            ['D', 'Informes de los magistrados'],
            ['E.1', 'Solicitudes de traslado'],
            ['E.2', 'Permisos de residencia'],
            ['E.3', 'Concursos'],
            ['E.5', 'Calificación de servicios'],
            ['E.7', 'Escalafón'],
            ['E.9', 'Salud ocupacional'],
            ['F.2', 'Sistema integrado de gestión y control de la calidad'],
            ['F.4', 'Gestión sistema penal acusatorio'],
            ['F.5', 'Gestión sistema de responsabilidad penal para adolescentes'],
            ['F.6', 'Gestión Ley 1098 Familia'],
            ['F.7', 'Gestión juzgados administrativos'],
            ['F.8', 'Gestión juzgados civiles'],
            ['F.9', 'Gestión juzgados laborales'],
            ['F.11', 'Descongestión'],
            ['F.12', 'Estadísticas judiciales – SIERJU'],
            ['F.16', 'Vigilancias judiciales', 'tabla_vigilancias'],
            ['F.19', 'Jurisdicciones especiales (indígenas y de paz)'],
            ['G.4', 'Permisos para estudios', 'tabla_permisos_estudio'],
            ['O', 'Otros temas'],
            ['ADIC', 'Puntos Adicionales'],
            ['SEC', 'Informe de Secretaría'],
        ];

        DB::transaction(function () use ($secciones) {
            $despachos = Despacho::pluck('id');

            foreach ($secciones as $posicion => $definicion) {
                [$codigo, $titulo] = $definicion;
                $orden = $posicion + 1;
                $seccion = Seccion::firstOrCreate(['codigo' => $codigo], [
                    'titulo' => $titulo,
                    'tipo_contenido' => $definicion[2] ?? 'texto_enriquecido',
                    'orden' => $orden,
                ]);

                if ($seccion->wasRecentlyCreated) {
                    $seccion->despachos()->attach($despachos);
                } elseif ($seccion->orden !== $orden) {
                    $seccion->update(['orden' => $orden]);
                }
            }
        });
    }
}
