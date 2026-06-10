<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table-> float("costo por envio");
            $table-> float("costo total");
            $table-> string("metodo_de_pago");
            $table-> enum("estado_pedido", ["En proceso", "Entregado", "Cancelado"]);
            $table-> foreignId("cliente_id")->references("id")->on("clientes");
            $table-> foreignId("restaurante_id")->references("id")->on("restaurantes");
            $table-> foreignId("empleado_id")->references("id")->on("empleados");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
