<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Despacho extends Model
{
    use HasFactory;

    protected $table = 'despachos';

    // Mismo motivo que en Usuario::$attributes: sin esto, crear un Despacho sin
    // pasar "activo" lo deja sin hidratar en memoria (null, no true) aunque la
    // BD sí le ponga el default.
    protected $attributes = [
        'activo' => true,
    ];

    protected $fillable = [
        'nombre',
        'codigo',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class);
    }

    public function puntos(): HasMany
    {
        return $this->hasMany(Punto::class);
    }

    public function puntoFilas(): HasMany
    {
        return $this->hasMany(PuntoFila::class);
    }

    public function secciones(): BelongsToMany
    {
        return $this->belongsToMany(Seccion::class, 'seccion_despacho');
    }

    /**
     * Color distintivo por despacho, para continuidad visual con el documento Word
     * actual (verde Presidencia, azul Mejía, naranja Castañeda).
     */
    public function colorClases(): array
    {
        return match ($this->codigo) {
            'D01' => ['borde' => 'border-blue-500', 'fondo' => 'bg-blue-50', 'texto' => 'text-blue-700', 'insignia' => 'bg-blue-100 text-blue-800'],
            'D02' => ['borde' => 'border-green-500', 'fondo' => 'bg-green-50', 'texto' => 'text-green-700', 'insignia' => 'bg-green-100 text-green-800'],
            'D03' => ['borde' => 'border-orange-500', 'fondo' => 'bg-orange-50', 'texto' => 'text-orange-700', 'insignia' => 'bg-orange-100 text-orange-800'],
            default => ['borde' => 'border-gray-300', 'fondo' => 'bg-gray-50', 'texto' => 'text-gray-700', 'insignia' => 'bg-gray-100 text-gray-800'],
        };
    }

    /**
     * Mismo color distintivo, como nombre simple (no clases Tailwind) — lo usa
     * el script Python de generación de Word (scripts/generar_word.py).
     */
    public function colorPalabra(): string
    {
        return match ($this->codigo) {
            'D01' => 'azul',
            'D02' => 'verde',
            'D03' => 'naranja',
            default => 'gris',
        };
    }
}
