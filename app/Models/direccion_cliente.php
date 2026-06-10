<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class direccion_cliente extends Model
{
    /** @use HasFactory<\Database\Factories\DireccionClienteFactory> */

    use HasFactory;
    protected $fillable = [
        "direccion"
        ];

    public function clientes(){
        return $this -> belongsTo(clientes::class);
    }
}
