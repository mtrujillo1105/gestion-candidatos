<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trabajos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->foreignId('id_area')->nullable()->constrained('area')->nullOnDelete();
            $table->foreignId('id_especialidad')->nullable()->constrained('especialidad')->nullOnDelete();
            $table->string('tipo_empleo')->default('full_time');
            $table->string('experiencia_minima')->nullable();
            $table->unsignedInteger('salario_minimo')->nullable();
            $table->unsignedInteger('salario_maximo')->nullable();
            $table->unsignedInteger('vacantes')->default(1);
            $table->unsignedInteger('postulantes')->default(0);
            $table->date('fecha_publicacion')->nullable();
            $table->date('fecha_cierre')->nullable();
            $table->string('estado')->default('draft');
            $table->string('ubicacion')->nullable();
            $table->text('requisitos')->nullable();
            $table->text('beneficios')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trabajos');
    }
};
