<?php

namespace Database\Seeders;

use App\Models\restaurantes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        restaurantes::factory()->count(50)->create();
    }
}
