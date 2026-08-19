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
    Schema::create('incidentes', function (Blueprint $table) {
        $table->id();
        $table->string('nivel_importancia');
        $table->text('descripcion');
        $table->enum('estado_actual', ['Pendiente', 'En camino de revisión', 'En proceso', 'Finalizado'])->default('Pendiente');
        $table->foreignId('usuario_id')->constrained('usuarios');
        $table->foreignId('maquina_id')->constrained('maquinas');
        $table->timestamps(); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidentes');
    }
};
