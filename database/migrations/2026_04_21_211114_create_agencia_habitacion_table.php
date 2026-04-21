<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración para la tabla de reservas de agencias.
     */
    public function up(): void
    {
        Schema::create('agencia_habitacion', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agencia_id')
                  ->constrained('agencias')
                  ->onDelete('cascade');

            $table->foreignId('habitacion_id')
                  ->constrained('habitaciones')
                  ->onDelete('cascade');

            $table->date('fecha_ini');
            $table->date('fecha_fin');

            $table->timestamps();
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('agencia_habitacion');
    }
};