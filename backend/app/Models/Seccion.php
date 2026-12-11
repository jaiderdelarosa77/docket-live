<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seccion extends Model
{
    use HasFactory;

    public const TIPOS_TABLA = ['tabla_vigilancias', 'tabla_permisos_estudio'];

    protected $table = 'secciones';

    protected $fillable = [
        'codigo',
        'titulo',
        'tipo_contenido',
        'orden',
    ];

    public function puntos(): HasMany
    {
        return $this->hasMany(Punto::class);
    }

    /**
     * Despachos con permiso de agregar/editar puntos en esta sección. Más de
     * uno asignado = sección compartida (ej. Puntos Adicionales); exactamente
     * uno = exclusiva de ese despacho (ej. F.16 por despacho).
     */
    public function despachos(): BelongsToMany
    {
        return $this->belongsToMany(Despacho::class, 'seccion_despacho');
    }
}
