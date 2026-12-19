<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GreciaRojasSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Grecia_Rojas_Huiper.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Teatro')
            ->value('id');

        $candidato = [
            'codigo' => 'P057',
            'nombres' => 'Grecia Sophia',
            'apellidos' => 'Rojas Huiper',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'greciarojashuiper@gmail.com',
            'telefono' => '931972943',
            'telefono2' => null,
            'direccion' => 'Lima (disponibilidad de traslado)',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de teatro, oratoria y expresión artística. Actriz egresada de la Escuela Nacional Superior de Arte Dramático (ENSAD), Maestranda en Estudios Avanzados de Teatro (UNIR) y Bachiller en Actuación, con más de 2 años de experiencia docente en talleres de teatro, expresión oral y artes escénicas para niños, adolescentes y jóvenes.',
                'Experiencia pedagógica: Docente del Taller de Teatro en el Centro Cultural de la UNFV (ago-oct 2026); Facilitadora Educativa en Asociación de Artistas Aficionados - Proyecto "MejorArte" (feb 2024-mar 2025), sesiones para niños de 4 a 11 años (expresión oral, coordinación corporal, escucha activa).',
                'Experiencia en gestión cultural y comunicación: Asociación de Artistas Aficionados (2021-2026), redes sociales, comunicación, gestión interna y matrículas digitales.',
                'Formación: Maestría en Estudios Avanzados de Teatro - UNIR (en curso); Bachiller en Actuación, Especialidad Teatro - ENSAD (2020-2025). Trayectoria actoral relevante en montajes teatrales (Bodas de Sangre, La Casa de Bernarda Alba, Nosotras que los queremos tanto) y proyectos de danza contemporánea.',
            ]),
            'id_especialidad' => $idEspecialidad,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::table('candidatos')->updateOrInsert(
            ['codigo' => $candidato['codigo']],
            $candidato
        );
    }
}
