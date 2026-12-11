<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PuntoFila extends Model
{
    use HasFactory;

    protected $table = 'punto_filas';

    protected $fillable = [
        'punto_id',
        'despacho_id',
        'datos',
        'orden',
    ];

    protected function casts(): array
    {
        return [
            'datos' => 'array',
        ];
    }

    /**
     * Mantiene datos_texto (espejo en texto plano de todo el JSON de datos,
     * indexado con FULLTEXT para el buscador) sincronizado en cada guardado.
     */
    protected static function booted(): void
    {
        static::saving(function (self $fila) {
            if ($fila->isDirty('datos')) {
                $fila->datos_texto = collect($fila->datos)
                    ->map(fn ($valor) => is_string($valor) ? $valor : (string) $valor)
                    ->implode(' ');
            }
        });
    }

    public function punto(): BelongsTo
    {
        return $this->belongsTo(Punto::class);
    }

    public function despacho(): BelongsTo
    {
        return $this->belongsTo(Despacho::class);
    }
}
