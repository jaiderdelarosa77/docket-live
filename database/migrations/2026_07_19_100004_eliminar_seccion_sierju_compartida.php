<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * C.1.2 (tabla_sierju) deja de existir como Seccion: SIERJU pasa a ser un
     * tipo de Punto dentro de C.1. Verificado contra la base real antes de
     * escribir esta migración: la sección no tenía ningún Punto contenedor
     * creado (el flujo antiguo lo creaba de forma perezosa al agregar la
     * primera fila, y eso nunca llegó a pasar), así que no hay filas ni puntos
     * que migrar — solo se retira la fila de catálogo. Por seguridad, igual se
     * aborta si algún ambiente sí llegara a tener puntos ahí.
     */
    public function up(): void
    {
        $seccion = DB::table('secciones')->where('codigo', 'C.1.2')->first();

        if (! $seccion) {
            return;
        }

        $tienePuntos = DB::table('puntos')->where('seccion_id', $seccion->id)->exists();

        if ($tienePuntos) {
            throw new \RuntimeException(
                'La sección C.1.2 todavía tiene puntos guardados en este ambiente; no se puede '
                .'eliminar automáticamente. Revisa manualmente antes de reintentar la migración.'
            );
        }

        DB::table('secciones')->where('id', $seccion->id)->delete();
    }

    public function down(): void
    {
        DB::table('secciones')->updateOrInsert(
            ['codigo' => 'C.1.2'],
            [
                'titulo' => 'Despachos pendientes SIERJU',
                'tipo_contenido' => 'tabla_sierju',
                'orden' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
};
