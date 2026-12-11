<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    use HasFactory;

    protected $table = 'usuarios';

    /**
     * Sin esto, Usuario::create() sin pasar "activo" deja el atributo sin
     * hidratar en memoria (Eloquent no relee el default de la columna tras el
     * INSERT) — con el cast booleano, un atributo ausente da null, no true. El
     * usuario queda activo en la BD pero AsegurarUsuarioActivo lo trata como
     * inactivo en esa misma petición (o en actingAs() de un test) y lo
     * desloguea. Coincide con el default de la migración.
     */
    protected $attributes = [
        'activo' => true,
        'asistente_habilitado' => true,
    ];

    protected $fillable = [
        'nombre',
        'correo',
        'password_hash',
        'rol',
        'despacho_id',
        'activo',
        'asistente_habilitado',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'activo' => 'boolean',
            'asistente_habilitado' => 'boolean',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function despacho(): BelongsTo
    {
        return $this->belongsTo(Despacho::class);
    }

    public function puntosCreados(): HasMany
    {
        return $this->hasMany(Punto::class, 'creado_por');
    }

    public function puntosActualizados(): HasMany
    {
        return $this->hasMany(Punto::class, 'actualizado_por');
    }

    public function puntosBloqueados(): HasMany
    {
        return $this->hasMany(Punto::class, 'bloqueado_por');
    }

    public function esAdmin(): bool
    {
        return $this->rol === 'admin';
    }

    public function puedeUsarAsistente(): bool
    {
        return $this->asistente_habilitado;
    }
}
