<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('estado_seguimiento')
            ->where('nombre', 'Sin respuesta')
            ->update(['nombre' => 'No respondio', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('estado_seguimiento')
            ->where('nombre', 'No respondio')
            ->update(['nombre' => 'Sin respuesta', 'updated_at' => now()]);
    }
};
