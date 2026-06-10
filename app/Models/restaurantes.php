<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class restaurantes extends Model
{
    /** @use HasFactory<\Database\Factories\RestaurantesFactory> */
    use HasFactory;

    protected $fillable = [
        "nombre",
        "direccion",
        "rtn",
        "correo electronico",
        "telefono",
        ];

    public function restaurantes(){
        return $this-> hasMany(restaurantes::class);
    }
}
