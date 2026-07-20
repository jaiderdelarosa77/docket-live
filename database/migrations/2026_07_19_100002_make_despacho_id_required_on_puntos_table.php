<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Antes, despacho_id era nullable para representar el Punto-contenedor
     * compartido de tabla_sierju (sin dueño propio). Ese concepto ya no existe:
     * todo Punto pertenece a un despacho, sin excepción.
     */
    public function up(): void
    {
        Schema::table('puntos', function (Blueprint $table) {
            $table->unsignedBigInteger('despacho_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('puntos', function (Blueprint $table) {
            $table->unsignedBigInteger('despacho_id')->nullable()->change();
        });
    }
};
