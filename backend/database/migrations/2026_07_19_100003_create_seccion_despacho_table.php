<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Permiso de escritura: qué despachos pueden agregar/editar puntos en una
     * sección. Reemplaza el flag contenedor_compartido de
     * config/secciones_tabla.php — una sección se comporta como "compartida" si
     * tiene más de un despacho asignado, y "exclusiva" si tiene solo uno. No
     * cambia cómo se agrupan o renderizan los puntos, solo quién puede escribir.
     */
    public function up(): void
    {
        Schema::create('seccion_despacho', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seccion_id')->constrained('secciones')->cascadeOnDelete();
            $table->foreignId('despacho_id')->constrained('despachos')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['seccion_id', 'despacho_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seccion_despacho');
    }
};
