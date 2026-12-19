<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('estado_seguimiento') && ! Schema::hasTable('etapa_seguimiento')) {
            Schema::rename('estado_seguimiento', 'etapa_seguimiento');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('etapa_seguimiento') && ! Schema::hasTable('estado_seguimiento')) {
            Schema::rename('etapa_seguimiento', 'estado_seguimiento');
        }
    }
};
