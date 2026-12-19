<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidatos', function (Blueprint $table) {
            $table->string('codigo')->nullable()->after('id');
            $table->date('fecha_postulacion')->nullable()->after('codigo');
            $table->string('telefono2')->nullable()->after('telefono');
            $table->string('area')->nullable()->after('telefono2');
            $table->date('fecha_nacimiento')->nullable()->after('especialidad');
        });
    }

    public function down(): void
    {
        Schema::table('candidatos', function (Blueprint $table) {
            $table->dropColumn([
                'codigo',
                'fecha_postulacion',
                'telefono2',
                'area',
                'fecha_nacimiento',
            ]);
        });
    }
};
