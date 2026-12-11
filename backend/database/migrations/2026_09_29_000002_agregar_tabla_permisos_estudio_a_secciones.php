<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TIPOS_ANTERIORES = ['texto_enriquecido', 'tabla_sierju', 'tabla_vigilancias'];

    public function up(): void
    {
        Schema::table('secciones', function (Blueprint $table) {
            $table->enum('tipo_contenido', [...self::TIPOS_ANTERIORES, 'tabla_permisos_estudio'])->change();
        });
    }

    public function down(): void
    {
        if (DB::table('secciones')->where('tipo_contenido', 'tabla_permisos_estudio')->exists()) {
            throw new RuntimeException('Hay secciones de permisos para estudios que usan este tipo de tabla.');
        }

        Schema::table('secciones', function (Blueprint $table) {
            $table->enum('tipo_contenido', self::TIPOS_ANTERIORES)->change();
        });
    }
};
