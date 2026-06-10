<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pedidos extends Model
{
    /** @use HasFactory<\Database\Factories\PedidosFactory> */
    use HasFactory;
    protected $fillable = [
      "costo por envio",
      "costo total",
      "metodo_de_pago",
      "estado_pedido"
    ];

    public function clientes(){
        return $this-> belongsTo(clientes::class);
    }

    public function restaurantes(){
        return $this-> belongsTo(restaurantes::class);
    }

    public function empleados(){
        return $this-> belongsTo(empleado::class);
    }

}
