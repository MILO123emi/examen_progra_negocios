<?php

namespace Database\Factories;

use App\Models\clientes;
use App\Models\direccion_cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<clientes>
 */
class ClientesFactory extends Factory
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
            'correo electronico' => $this->faker->unique()->safeEmail(),
            'telefono' => $this->faker->phoneNumber(),
//            'direccion_id' => direccion_cliente::factory(),
        ];


    }
}
