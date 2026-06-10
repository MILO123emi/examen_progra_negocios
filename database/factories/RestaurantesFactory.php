<?php

namespace Database\Factories;

use App\Models\restaurantes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<restaurantes>
 */
class RestaurantesFactory extends Factory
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
            'direccion' => $this->faker->address(),
            'rtn' => $this->faker->text(40),
            "correo electronico" => $this->faker->unique()->safeEmail(),
            "telefono" => $this->faker->phoneNumber(),
        ];
    }
}
