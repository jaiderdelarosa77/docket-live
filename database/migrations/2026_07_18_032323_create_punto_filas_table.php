<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('punto_filas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('punto_id')->constrained('puntos')->cascadeOnDelete();
            // Dueño de esta fila específica. Siempre obligatorio: en 'tabla_vigilancias'
            // coincide con el despacho_id del Punto contenedor; en 'tabla_sierju' (Punto
            // contenedor compartido, sin despacho propio) es la única forma de saber
            // quién aportó la fila, para poder validar permisos de edición/eliminación.
            $table->foreignId('despacho_id')->constrained('despachos')->cascadeOnDelete();
            $table->json('datos');
            $table->integer('orden');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('punto_filas');
    }
};
