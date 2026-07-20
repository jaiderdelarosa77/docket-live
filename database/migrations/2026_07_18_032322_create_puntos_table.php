<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('puntos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_id')->constrained('sesiones')->cascadeOnDelete();
            $table->foreignId('seccion_id')->constrained('secciones')->cascadeOnDelete();
            // Nullable: en secciones de tipo 'tabla_sierju' existe un único Punto
            // contenedor compartido por toda la sección (sin dueño propio); el dueño
            // de cada fila se identifica en punto_filas.despacho_id. En el resto de
            // tipos de contenido, despacho_id sí es obligatorio.
            $table->foreignId('despacho_id')->nullable()->constrained('despachos')->cascadeOnDelete();
            $table->integer('numero_orden');
            $table->text('contenido_html')->nullable();
            $table->integer('version')->default(1);
            $table->foreignId('bloqueado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamp('bloqueado_hasta')->nullable();
            $table->foreignId('creado_por')->constrained('usuarios');
            $table->foreignId('actualizado_por')->constrained('usuarios');
            $table->timestamps();

            // Salvaguarda ante condiciones de carrera al asignar numero_orden (dos
            // altas casi simultáneas del mismo despacho). No aplica de forma útil a
            // tabla_sierju (despacho_id null), pero ahí no genera falsos conflictos
            // porque MySQL no compara NULLs como iguales en índices únicos.
            $table->unique(['sesion_id', 'seccion_id', 'despacho_id', 'numero_orden'], 'puntos_numero_unico');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('puntos');
    }
};
