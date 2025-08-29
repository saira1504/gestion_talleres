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
        Schema::create('talleres', function (Blueprint $table) {
            $table->id('id_taller');
            $table->string('titulo');
            $table->text('descripcion');
            $table->enum('modalidad', ['Virtual', 'Presencial']);
            $table->string('categoria'); // Finanzas, Marketing, Programación, etc.
            $table->dateTime('fecha_hora');
            $table->integer('cupos_disponibles');
            $table->text('material_apoyo')->nullable(); // URLs o descripción del material
            $table->string('imagen')->nullable(); // URL de la imagen del taller
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('talleres');
    }
};
