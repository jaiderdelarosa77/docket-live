<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Necesario para que la navegación histórica (sesión anterior/siguiente)
     * resuelva la fila adyacente con un lookup indexado en vez de escanear
     * toda la tabla.
     */
    public function up(): void
    {
        Schema::table('sesiones', function (Blueprint $table) {
            $table->index('fecha_sala');
        });
    }

    public function down(): void
    {
        Schema::table('sesiones', function (Blueprint $table) {
            $table->dropIndex(['fecha_sala']);
        });
    }
};
