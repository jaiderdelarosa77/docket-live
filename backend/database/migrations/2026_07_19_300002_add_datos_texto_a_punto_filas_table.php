<?php

use App\Models\PuntoFila;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Espejo en texto plano de datos (JSON), para indexar con FULLTEXT: MySQL
     * no indexa el contenido de una columna JSON como documento. Se concatenan
     * todos los valores del JSON sin importar qué columnas configure
     * config/secciones_tabla.php (SIERJU, vigilancias, o lo que se agregue
     * después) — así "cualquier campo" queda cubierto sin acoplar el esquema a
     * esa configuración. Mantenida por PuntoFila::booted(); aquí solo se
     * rellena lo que ya existía.
     */
    public function up(): void
    {
        Schema::table('punto_filas', function (Blueprint $table) {
            $table->text('datos_texto')->nullable()->after('datos');
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            Schema::table('punto_filas', function (Blueprint $table) {
                $table->fullText('datos_texto');
            });
        }

        PuntoFila::select('id', 'datos')->chunkById(200, function ($filas) {
            foreach ($filas as $fila) {
                PuntoFila::where('id', $fila->id)->update([
                    'datos_texto' => collect($fila->datos)
                        ->map(fn ($valor) => is_string($valor) ? $valor : (string) $valor)
                        ->implode(' '),
                ]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('punto_filas', function (Blueprint $table) {
            if (Schema::getConnection()->getDriverName() === 'mysql') {
                $table->dropFullText(['datos_texto']);
            }
            $table->dropColumn('datos_texto');
        });
    }
};
