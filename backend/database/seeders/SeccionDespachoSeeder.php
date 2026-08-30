<?php

namespace Database\Seeders;

use App\Models\Despacho;
use App\Models\Seccion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SeccionDespachoSeeder extends Seeder
{
    /**
     * Asigna los 3 despachos a todas las secciones existentes. Antes de esta
     * tabla, cualquier despacho podía escribir en cualquier sección sin
     * restricción — este seed solo formaliza ese permiso que ya existía de
     * forma implícita, para no bloquear a nadie el día que se active el gate.
     * El admin puede luego ajustar esto desde el panel (admin.secciones).
     */
    public function run(): void
    {
        $despachoIds = Despacho::pluck('id');

        Seccion::all()->each(function (Seccion $seccion) use ($despachoIds) {
            $seccion->despachos()->syncWithoutDetaching($despachoIds);
        });
    }
}
