<?php

namespace Database\Seeders;

use App\Models\clientes;
use App\Models\direccion_cliente;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DireccionClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        direccion_cliente::factory()->count(50)->create();
    }
}
