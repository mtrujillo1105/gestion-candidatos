<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trabajos', function (Blueprint $table) {
            $table->dropColumn(['salario_minimo', 'salario_maximo']);
        });
    }

    public function down(): void
    {
        Schema::table('trabajos', function (Blueprint $table) {
            $table->unsignedInteger('salario_minimo')->nullable()->after('experiencia_minima');
            $table->unsignedInteger('salario_maximo')->nullable()->after('salario_minimo');
        });
    }
};
