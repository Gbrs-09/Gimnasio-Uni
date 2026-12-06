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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // Nombre de la clase (ej. Danza, Spinning, Pilates)
            $table->text('description')->nullable();         // Descripción corta de lo que trata la rutina o disciplina
            $table->integer('duration_minutes')->default(60); // Duración estimada en minutos (ej. 45, 60, 90)
            $table->integer('capacity')->nullable();         // Cupo máximo de personas por sesión (opcional)
            $table->string('intensity')->nullable();        // Nivel de intensidad (ej. Bajo, Medio, Alto)
            $table->boolean('is_active')->default(true);     // Para mostrar u ocultar la clase en la app
            $table->timestamps();                            // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};