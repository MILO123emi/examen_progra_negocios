<?php

namespace Database\Factories;

use App\Models\clientes;
use App\Models\empleado;
use App\Models\pedidos;
use App\Models\restaurantes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<pedidos>
 */
class PedidosFactory extends Factory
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
            "costo por envio" => $this->faker->randomFloat(5),
            "costo total" => $this->faker->randomFloat(5),
            "metodo_de_pago" => $this -> faker -> text(50),
            "estado_pedido" => $this -> faker ->randomElement(["En proceso", "Entregado", "Cancelado"]),
            "cliente_id" => clientes::factory(),
            "restaurante_id" => restaurantes::factory(),
            "empleado_id" => empleado::factory(),

        ];
    }
}
