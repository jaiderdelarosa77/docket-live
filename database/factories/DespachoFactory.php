<?php

namespace Database\Factories;

use App\Models\Despacho;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Despacho>
 */
class DespachoFactory extends Factory
{
    protected $model = Despacho::class;

    public function definition(): array
    {
        return [
            'codigo' => 'D'.$this->faker->unique()->numerify('##'),
            'nombre' => 'Despacho '.$this->faker->unique()->numerify('##').' — '.$this->faker->name(),
            'activo' => true,
        ];
    }

    public function inactivo(): static
    {
        return $this->state(['activo' => false]);
    }
}
