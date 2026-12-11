<?php

namespace App\Support;

use App\Models\Punto;
use Illuminate\Support\Facades\DB;

class HistorialPunto
{
    public static function guardar(Punto $punto, string $contenidoHtml, array $autores): Punto
    {
        return DB::transaction(function () use ($punto, $contenidoHtml, $autores) {
            $punto = Punto::query()->lockForUpdate()->findOrFail($punto->id);
            $contenidoHtml = SanitizadorHtml::limpiar($contenidoHtml);

            if ($punto->contenido_html === $contenidoHtml) {
                return $punto;
            }

            $autores = $autores ?: [$punto->actualizado_por];
            $ultimoAutor = (int) end($autores);
            $autores = array_values(array_unique(array_map('intval', $autores)));
            sort($autores);

            if (! $punto->revisiones()->exists()) {
                $punto->revisiones()->create([
                    'version' => $punto->version,
                    'contenido_html' => $punto->contenido_html ?? '<p></p>',
                    'autores' => [$punto->actualizado_por],
                    'es_base' => true,
                    'created_at' => $punto->updated_at,
                    'updated_at' => $punto->updated_at,
                ]);
            }

            $punto->update([
                'contenido_html' => $contenidoHtml,
                'version' => $punto->version + 1,
                'actualizado_por' => $ultimoAutor,
            ]);

            $ultima = $punto->revisiones()->latest('id')->first();
            $esRestauracion = $punto->revisiones()->where('contenido_html', $contenidoHtml)->exists();
            if ($ultima && ! $ultima->es_base && ! $esRestauracion && $ultima->autores === $autores
                && $ultima->created_at->greaterThanOrEqualTo(now()->subSeconds(30))) {
                $ultima->update([
                    'version' => $punto->version,
                    'contenido_html' => $contenidoHtml,
                ]);
            } else {
                $punto->revisiones()->create([
                    'version' => $punto->version,
                    'contenido_html' => $contenidoHtml,
                    'autores' => $autores,
                ]);
            }

            return $punto;
        });
    }
}
