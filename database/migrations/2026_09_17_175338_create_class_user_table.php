<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_user', function (Blueprint $table) {
            $table->id();
            
            // Claves foráneas (Foreign Keys)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes')->onDelete('cascade');

            // Entrada y salida
            $table->dateTime('day_input');
            $table->dateTime('day_output')->nullable();

            
            // Campos opcionales para la reserva
            $table->dateTime('reservation_date')->nullable(); // Fecha/hora programada de la clase
            $table->enum('status', ['confirmed', 'attended', 'cancelled'])->default('confirmed');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_user');
    }
};