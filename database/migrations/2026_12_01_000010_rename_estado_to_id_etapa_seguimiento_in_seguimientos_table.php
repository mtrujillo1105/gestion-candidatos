<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seguimientos', function (Blueprint $table) {
            $table->dropForeign(['estado']);
        });

        Schema::table('seguimientos', function (Blueprint $table) {
            $table->renameColumn('estado', 'id_etapa_seguimiento');
        });

        Schema::table('seguimientos', function (Blueprint $table) {
            $table->foreign('id_etapa_seguimiento', 'seguimientos_id_etapa_seguimiento_foreign')
                ->references('id')
                ->on('etapa_seguimiento')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('seguimientos', function (Blueprint $table) {
            $table->dropForeign(['id_etapa_seguimiento']);
        });

        Schema::table('seguimientos', function (Blueprint $table) {
            $table->renameColumn('id_etapa_seguimiento', 'estado');
        });

        Schema::table('seguimientos', function (Blueprint $table) {
            $table->foreign('estado', 'seguimientos_estado_foreign')
                ->references('id')
                ->on('etapa_seguimiento')
                ->restrictOnDelete();
        });
    }
};
