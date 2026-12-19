<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrabajoCandidatosSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $idTrabajo = DB::table('trabajos')->where('codigo', 'T001')->value('id');

        if (! $idTrabajo) {
            return;
        }

        $idResponsable = DB::table('users')->orderBy('id')->value('id');

        foreach (DB::table('candidatos')->whereNull('deleted_at')->orderBy('id')->get() as $candidato) {
            DB::table('trabajo_candidatos')->updateOrInsert(
                [
                    'id_trabajo' => $idTrabajo,
                    'id_candidato' => $candidato->id,
                ],
                [
                    'id_responsable' => $idResponsable,
                    'fecha_postulacion' => $candidato->created_at ? substr((string) $candidato->created_at, 0, 10) : null,
                    'estado' => 'active',
                    'observaciones' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
