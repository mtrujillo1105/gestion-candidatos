<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('especialidad', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_area')->constrained('area')->restrictOnDelete();
            $table->string('nombre');
            $table->timestamps();
            $table->unique(['id_area', 'nombre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('especialidad');
    }
};
