<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trabajos', function (Blueprint $table) {
            $table->dropForeign(['id_especialidad']);
            $table->dropColumn('id_especialidad');
        });
    }

    public function down(): void
    {
        Schema::table('trabajos', function (Blueprint $table) {
            $table->foreignId('id_especialidad')
                ->nullable()
                ->after('id_area')
                ->constrained('especialidad')
                ->nullOnDelete();
        });
    }
};
