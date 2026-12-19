<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $porArea = [
        'Musica' => ['Guitarra', 'Piano', 'Flauta', 'Canto'],
        'Talleres' => ['Dibujo y Pintura', 'Ajedrez', 'Marinera', 'Danzas'],
        'Matematica' => ['Primaria', 'Secundaria', 'Pre-Universitaria'],
        'Idiomas' => ['Ingles', 'Frances'],
    ];

    public function up(): void
    {
        foreach (array_keys($this->porArea) as $area) {
            DB::table('area')->updateOrInsert(
                ['nombre' => $area],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        foreach ($this->porArea as $area => $especialidades) {
            $idArea = DB::table('area')->where('nombre', $area)->value('id');

            foreach ($especialidades as $nombre) {
                DB::table('especialidad')->updateOrInsert(
                    ['id_area' => $idArea, 'nombre' => $nombre],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }

        Schema::table('candidatos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_especialidad')->nullable()->after('especialidad');
            $table->foreign('id_especialidad')
                ->references('id')
                ->on('especialidad')
                ->restrictOnDelete();
        });

        $areas = DB::table('area')->get();
        $especialidades = DB::table('especialidad')->get();

        foreach (DB::table('candidatos')->get() as $candidato) {
            $areaActual = mb_strtolower($candidato->area ?? '');
            $texto = mb_strtolower($candidato->especialidad ?? '');

            $area = $areas->first(fn ($item) => mb_strtolower($item->nombre) === $areaActual);
            $opciones = $area ? $especialidades->where('id_area', $area->id) : $especialidades;

            $coincidencia = $texto === ''
                ? null
                : $opciones->first(fn ($item) => str_contains($texto, mb_strtolower($item->nombre)));

            $especialidad = $coincidencia ?: $opciones->first();

            if ($especialidad) {
                DB::table('candidatos')->where('id', $candidato->id)
                    ->update(['id_especialidad' => $especialidad->id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('candidatos', function (Blueprint $table) {
            $table->dropForeign(['id_especialidad']);
            $table->dropColumn('id_especialidad');
        });
    }
};
