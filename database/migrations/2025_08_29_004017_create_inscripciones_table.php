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
        Schema::create('inscripciones', function (Blueprint $table) {
            $table->id('id_inscripcion');
            $table->foreignId('id_usuaria')->constrained('usuarias', 'id_usuaria')->onDelete('cascade');
            $table->foreignId('id_taller')->constrained('talleres', 'id_taller')->onDelete('cascade');
            $table->enum('estado', ['Inscrita', 'Finalizado', 'Cancelada'])->default('Inscrita');
            $table->integer('calificacion')->nullable(); // 1-5
            $table->boolean('asistencia')->nullable(); // true = Sí, false = No
            $table->text('comentarios')->nullable();
            $table->timestamps();
            
            // Índice único para evitar inscripciones duplicadas
            $table->unique(['id_usuaria', 'id_taller']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
