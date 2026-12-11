<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('punto_revisiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('punto_id')->constrained('puntos')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->longText('contenido_html');
            $table->json('autores');
            $table->boolean('es_base')->default(false);
            $table->timestamps();

            $table->index(['punto_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('punto_revisiones');
    }
};
