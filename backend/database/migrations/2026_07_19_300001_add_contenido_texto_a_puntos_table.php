<?php

use App\Models\Punto;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Espejo en texto plano de contenido_html, para indexar con FULLTEXT
     * (MySQL no puede indexar HTML de forma útil: los tags contaminarían
     * tanto las coincidencias como los fragmentos resaltados). Se mantiene
     * sincronizada automáticamente por Punto::booted() en cada guardado; aquí
     * solo se rellena para las filas que ya existían antes de esta migración.
     */
    public function up(): void
    {
        Schema::table('puntos', function (Blueprint $table) {
            $table->text('contenido_texto')->nullable()->after('contenido_html');
        });

        // FULLTEXT es específico de MySQL/MariaDB — sqlite (usado en el
        // entorno de pruebas) no lo soporta y no tiene sentido buscar ahí de
        // todas formas. La columna se crea en cualquier driver; el índice
        // solo en el que de verdad lo soporta.
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            Schema::table('puntos', function (Blueprint $table) {
                $table->fullText('contenido_texto');
            });
        }

        Punto::whereNotNull('contenido_html')->select('id', 'contenido_html')->chunkById(200, function ($puntos) {
            foreach ($puntos as $punto) {
                Punto::where('id', $punto->id)->update([
                    'contenido_texto' => html_entity_decode(strip_tags($punto->contenido_html), ENT_QUOTES, 'UTF-8'),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('puntos', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() === 'mysql') {
                $table->dropFullText(['contenido_texto']);
            }
            $table->dropColumn('contenido_texto');
        });
    }
};
