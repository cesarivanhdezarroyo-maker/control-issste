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
    Schema::create('maquinas', function (Blueprint $table) {
        $table->id();
        $table->string('codigo_equipo');
        $table->string('tipo_equipo');
        $table->foreignId('sucursal_id')->constrained('sucursales')->onDelete('cascade');
        $table->string('area_especifica')->nullable();
        $table->text('fallas_recurrentes')->nullable();
        $table->string('estado_operativo');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maquinas');
    }
};
