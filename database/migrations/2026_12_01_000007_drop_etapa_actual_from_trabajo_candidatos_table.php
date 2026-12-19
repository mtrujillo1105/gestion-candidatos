<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trabajo_candidatos', function (Blueprint $table) {
            $table->dropColumn('etapa_actual');
        });
    }

    public function down(): void
    {
        Schema::table('trabajo_candidatos', function (Blueprint $table) {
            $table->string('etapa_actual')->nullable()->after('fecha_postulacion');
        });
    }
};
