<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EspecialidadSeeder extends Seeder
{
    use WithoutModelEvents;

    private array $porArea = [
        'Musica' => ['Guitarra', 'Piano', 'Flauta', 'Canto'],
        'Talleres' => ['Dibujo y Pintura', 'Ajedrez', 'Teatro', 'Danzas'],
        'Matematica' => ['Primaria', 'Secundaria', 'Pre-Universitaria'],
        'Idiomas' => ['Ingles', 'Frances'],
    ];

    public function run(): void
    {
        foreach ($this->porArea as $area => $especialidades) {
            $idArea = DB::table('area')->where('nombre', $area)->value('id');

            foreach ($especialidades as $nombre) {
                DB::table('especialidad')->updateOrInsert(
                    ['id_area' => $idArea, 'nombre' => $nombre],
                    ['created_at' => now(), 'updated_at' => now()]
                );
            }
        }
    }
}
