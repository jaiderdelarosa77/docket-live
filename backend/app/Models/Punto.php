<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Punto extends Model
{
    use HasFactory;

    protected $table = 'puntos';

    protected $fillable = [
        'sesion_id',
        'seccion_id',
        'despacho_id',
        'tipo_punto',
        'numero_orden',
        'contenido_html',
        'version',
        'bloqueado_por',
        'bloqueado_hasta',
        'creado_por',
        'actualizado_por',
    ];

    protected function casts(): array
    {
        return [
            'bloqueado_hasta' => 'datetime',
        ];
    }

    /**
     * Mantiene contenido_texto (espejo en texto plano, indexado con FULLTEXT
     * para el buscador) sincronizado con contenido_html en cada guardado, sin
     * depender de que cada controlador que lo toque se acuerde de hacerlo.
     */
    protected static function booted(): void
    {
        static::saving(function (self $punto) {
            if ($punto->isDirty('contenido_html')) {
                $punto->contenido_texto = $punto->contenido_html
                    ? html_entity_decode(strip_tags($punto->contenido_html), ENT_QUOTES, 'UTF-8')
                    : null;
            }
        });
    }

    public function sesion(): BelongsTo
    {
        return $this->belongsTo(Sesion::class);
    }

    public function seccion(): BelongsTo
    {
        return $this->belongsTo(Seccion::class);
    }

    public function despacho(): BelongsTo
    {
        return $this->belongsTo(Despacho::class);
    }

    public function bloqueadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'bloqueado_por');
    }

    public function creadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'creado_por');
    }

    public function actualizadoPor(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'actualizado_por');
    }

    public function filas(): HasMany
    {
        return $this->hasMany(PuntoFila::class);
    }

    public function revisiones(): HasMany
    {
        return $this->hasMany(PuntoRevision::class);
    }

    public function estaBloqueado(): bool
    {
        return $this->bloqueado_por !== null
            && $this->bloqueado_hasta !== null
            && $this->bloqueado_hasta->isFuture();
    }
}
