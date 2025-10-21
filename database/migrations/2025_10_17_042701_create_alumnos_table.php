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
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo');
            $table->string('nombre');
            $table->string('correo')->unique(); // <-- Sospechoso #1, ¿falta el ; aquí?
            $table->date('fecha_nacimiento');   // <-- Sospechoso #2, ¿falta el ; aquí?
            $table->string('sexo');             // <-- Sospechoso #3, ¿falta el ; aquí?
            $table->string('carrera');          // <-- Línea 20, casi seguro que aquí falta el ;
            $table->timestamps();               // <-- Esta es la línea 21
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
