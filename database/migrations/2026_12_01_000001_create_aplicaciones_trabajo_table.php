<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aplicaciones_trabajo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_candidato')->constrained('candidatos')->cascadeOnDelete();
            $table->foreignId('id_trabajo')->constrained('trabajos')->cascadeOnDelete();
            $table->timestamp('fecha_aplicacion')->nullable();
            $table->string('estado')->default('pending');
            $table->text('notas')->nullable();
            $table->timestamps();
            $table->unique(['id_candidato', 'id_trabajo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aplicaciones_trabajo');
    }
};
