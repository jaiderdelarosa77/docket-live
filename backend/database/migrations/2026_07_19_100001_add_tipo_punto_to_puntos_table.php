<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('puntos', function (Blueprint $table) {
            // SIERJU deja de ser un contenedor compartido a nivel de Seccion y pasa
            // a ser un tipo de Punto más, dentro de la lista numerada normal de un
            // despacho (ver migración siguiente, que además hace despacho_id
            // obligatorio).
            $table->enum('tipo_punto', ['texto', 'tabla_sierju'])->default('texto')->after('despacho_id');
        });
    }

    public function down(): void
    {
        Schema::table('puntos', function (Blueprint $table) {
            $table->dropColumn('tipo_punto');
        });
    }
};
