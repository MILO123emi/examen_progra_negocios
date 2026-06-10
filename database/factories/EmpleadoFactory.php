<?php

namespace Database\Factories;

use App\Models\empleado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<empleado>
 */
class EmpleadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'nombre' => $this->faker->name(),
            "dni" => $this -> faker -> text(25),
            "telefono" => $this -> faker -> phoneNumber()
        ];
    }
}
