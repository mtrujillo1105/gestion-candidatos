<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seguimientos', function (Blueprint $table) {
            $table->foreignId('id_trabajo_candidatos')
                ->nullable()
                ->after('id_candidato')
                ->constrained('trabajo_candidatos')
                ->nullOnDelete();
        });

        DB::statement('
            UPDATE seguimientos AS s
            INNER JOIN (
                SELECT id_candidato, MIN(id) AS id_trabajo_candidatos
                FROM trabajo_candidatos
                GROUP BY id_candidato
            ) AS tc ON tc.id_candidato = s.id_candidato
            SET s.id_trabajo_candidatos = tc.id_trabajo_candidatos
        ');
    }

    public function down(): void
    {
        Schema::table('seguimientos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_trabajo_candidatos');
        });
    }
};
