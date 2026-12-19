<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidatos', function (Blueprint $table) {
            $table->dropColumn(['area', 'profesion', 'especialidad']);
        });
    }

    public function down(): void
    {
        Schema::table('candidatos', function (Blueprint $table) {
            $table->string('area')->nullable()->after('numero_documento');
            $table->string('profesion')->nullable()->after('linkedin');
            $table->string('especialidad')->nullable()->after('profesion');
        });
    }
};
