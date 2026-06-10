<?php

namespace Database\Factories;

use App\Models\clientes;
use App\Models\direccion_cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

class direccion_clienteFactory extends Factory
{
    protected $model = direccion_cliente::class;

    public function definition(): array
    {
        return [
            "direccion" => $this->faker->address(),
            "cliente_id" => clientes::factory(),
        ];
    }
}
