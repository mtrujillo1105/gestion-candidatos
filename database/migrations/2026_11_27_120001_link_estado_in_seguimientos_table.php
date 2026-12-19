<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $estados = [
        'Mensaje enviado',
        'Sin respuesta',
        'No interesado',
        'Reunión confirmada',
        'No asistió',
        'No aprobado',
        'Aprobado',
    ];

    public function up(): void
    {
        foreach ($this->estados as $nombre) {
            DB::table('estado_seguimiento')->updateOrInsert(
                ['nombre' => $nombre],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $ids = DB::table('estado_seguimiento')->pluck('id', 'nombre');

        $equivalencias = [
            'programada' => 'Mensaje enviado',
            'realizada' => 'Reunión confirmada',
            'cancelada' => 'No interesado',
        ];

        foreach ($equivalencias as $anterior => $nuevo) {
            DB::table('seguimientos')
                ->where('estado', $anterior)
                ->update(['estado' => $ids[$nuevo]]);
        }

        DB::table('seguimientos')
            ->whereNotIn('estado', $ids->all())
            ->update(['estado' => $ids->first()]);

        Schema::table('seguimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('estado')->change();
            $table->foreign('estado')
                ->references('id')
                ->on('estado_seguimiento')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        $nombres = DB::table('estado_seguimiento')->pluck('nombre', 'id');

        foreach (DB::table('seguimientos')->pluck('estado', 'id') as $id => $estado) {
            if (isset($nombres[$estado])) {
                DB::table('seguimientos')->where('id', $id)->update(['estado' => $nombres[$estado]]);
            }
        }

        Schema::table('seguimientos', function (Blueprint $table) {
            $table->dropForeign(['estado']);
            $table->string('estado')->change();
        });
    }
};
