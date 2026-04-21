<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('habitacion_particular', function (Blueprint $table) {
            $table->id();

            $table->foreignId('habitacion_id')
                  ->constrained('habitaciones')
                  ->onDelete('cascade');

            $table->foreignId('particular_id')
                  ->constrained('particulares')
                  ->onDelete('cascade');

            $table->date('fecha_ini');
            $table->date('fecha_fin');

            $table->timestamps();
        });
    }

    /**
     * Revierte la migración (borra la tabla).
     */
    public function down(): void
    {
        Schema::dropIfExists('habitacion_particular');
    }
};