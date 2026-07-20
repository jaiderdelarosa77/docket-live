<?php

namespace Database\Factories;

use App\Models\Despacho;
use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Usuario>
 */
class UsuarioFactory extends Factory
{
    protected $model = Usuario::class;

    public function definition(): array
    {
        return [
            'nombre' => $this->faker->name(),
            'correo' => $this->faker->unique()->safeEmail(),
            'password_hash' => 'password',
            'rol' => 'despacho',
            'despacho_id' => Despacho::factory(),
            'activo' => true,
        ];
    }

    public function admin(): static
    {
        return $this->state([
            'rol' => 'admin',
            'despacho_id' => null,
        ]);
    }

    public function inactivo(): static
    {
        return $this->state(['activo' => false]);
    }
}
