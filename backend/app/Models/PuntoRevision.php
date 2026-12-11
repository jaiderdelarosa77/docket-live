<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PuntoRevision extends Model
{
    protected $table = 'punto_revisiones';

    protected $fillable = ['version', 'contenido_html', 'autores', 'es_base', 'created_at', 'updated_at'];

    protected function casts(): array
    {
        return [
            'autores' => 'array',
            'es_base' => 'boolean',
        ];
    }

    public function punto(): BelongsTo
    {
        return $this->belongsTo(Punto::class);
    }
}
