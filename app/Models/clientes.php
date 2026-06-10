<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class clientes extends Model
{
    /** @use HasFactory<\Database\Factories\ClientesFactory> */
    use HasFactory;
    protected $fillable = [
        "nombre",
        "correo electronico",
        "telefono"
        ];

//    public function direccion(){
//        return $this->belongsTo(direccion_cliente::class);
//    }
    public function clientes(){
        return $this-> hasMany(clientes::class);
    }
}
