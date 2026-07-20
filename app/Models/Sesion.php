<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sesion extends Model
{
    use HasFactory;

    protected $table = 'sesiones';

    protected $fillable = [
        'fecha_sala',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_sala' => 'date',
        ];
    }

    public function puntos(): HasMany
    {
        return $this->hasMany(Punto::class);
    }

    public function estaAbierta(): bool
    {
        return $this->estado === 'abierta';
    }
}
