<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Permite al admin restringir el acceso al asistente de IA por usuario.
     * Default true: no cambia el comportamiento actual (abierto a todos) para
     * nadie que ya exista — el admin apaga el acceso puntualmente desde el
     * panel para quien no quiera que lo use todavía.
     */
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->boolean('asistente_habilitado')->default(true)->after('activo');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn('asistente_habilitado');
        });
    }
};
