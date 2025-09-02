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
        Schema::create('pagos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('numero_tarjeta', 16);
            $table->string('nombre_titular', 100);
            $table->date('fecha_vencimiento')->nullable(); // tu dump tiene '0000-00-00' en un registro
            $table->string('codigo_seguridad', 3);
            $table->timestamp('fecha_registro')->useCurrent();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
