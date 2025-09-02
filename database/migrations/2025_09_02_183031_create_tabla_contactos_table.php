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
        Schema::create('tabla_contactos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 50);
            $table->string('email', 50);
            $table->text('mensaje');
            $table->timestamp('fecha_creacion')->useCurrent();
        });        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabla_contactos');
    }
};
