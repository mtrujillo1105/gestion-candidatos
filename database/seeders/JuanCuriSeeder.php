<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JuanCuriSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Juan_Carlos_Curi_Quinto.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Batería')
            ->value('id');

        $candidato = [
            'codigo' => 'P010',
            'nombres' => 'Juan Carlos',
            'apellidos' => 'Curi Quinto',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'musicajuan19@gmail.com',
            'telefono' => '918801007',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de Arte y Cultura y comunicador bilingüe, con experiencia en la organización y dictado de talleres y aprendizajes de educación básica regular bajo el enfoque por competencias.',
                'Formación académica: Bachiller en Educación, Arte y Cultura - Escuela Nacional Superior de Folklore José María Arguedas (2019-2023); Bachiller en Comunicación Social - Universidad Nacional Mayor de San Marcos (2011-2017); inglés avanzado en Instituto Cultural Peruano Británico (2011-2015).',
                'Experiencia docente: docente de música en I.E. Santa Cecilia de la Calera, Surquillo (2024-actualidad), fundador y director del ensamble de cajones; docente de arte y cultura y del taller de batería en I.E. Sagrado Corazón, Chorrillos (2022-2023); docente en Cuna-Jardín San Francisco (2023) e I.E. Perú-Japón (2022).',
                'Experiencia musical: percusionista y quenista en el Centro Cultural Folklórico de la UNI (2019-actualidad); percusionista en la Banda Sinfónica PUCP (2022) y en el recital con Steven Mead; presidente y fundador del Grupo Juvenil "Víctor Humareda" (2014-actualidad); facilitador de talleres en el Hospital Cayetano Heredia (2013-2017).',
                'Idiomas: castellano nativo, inglés avanzado y quechua básico. Habilidades: liderazgo, creatividad y planificación. Participación en Juegos Panamericanos Lima 2019 y Santiago 2023.',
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
