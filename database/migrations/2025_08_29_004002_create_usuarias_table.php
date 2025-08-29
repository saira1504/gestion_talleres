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
        Schema::create('usuarias', function (Blueprint $table) {
            $table->id('id_usuaria');
            $table->string('tipo_identificacion');
            $table->string('numero_identificacion')->unique();
            $table->string('nombre_completo');
            $table->string('correo')->unique();
            $table->string('celular');
            $table->text('intereses')->nullable(); // JSON o texto separado por comas
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarias');
    }
};
