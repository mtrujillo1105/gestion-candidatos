<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_candidato')->constrained('candidatos')->cascadeOnDelete();
            $table->foreignId('id_usuario')->constrained('users')->cascadeOnDelete();
            $table->string('tipo');
            $table->string('asunto');
            $table->text('descripcion')->nullable();
            $table->dateTime('fecha_programada')->nullable();
            $table->dateTime('fecha_realizada')->nullable();
            $table->string('estado');
            $table->text('resultado')->nullable();
            $table->dateTime('proximo_contacto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seguimientos');
    }
};
