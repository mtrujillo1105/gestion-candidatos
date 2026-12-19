<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JoaoSotoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Joao_Soto_Laureano.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P001',
            'nombres' => 'Joao',
            'apellidos' => 'Soto Laureano',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'sotojeanfranco@gmail.com',
            'telefono' => '958461820',
            'telefono2' => '970473364',
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Músico educador con experiencia en los principales escenarios de Lima. En la actualidad mantiene un elevado grado de actividad dentro de la industria cultural.',
                'Herramientas: Meta Business, software de audio, software de video, edición de fotografía y Office.',
                'Experiencia laboral: músico independiente (2017 - actualidad) en la Asociación Cultural Brisas del Titicaca, La Candelaria de Barranco, eventos y shows privados; bajista para artistas independientes. Docente de música en I.E.P. San Antonio de Jesús (2022), I.E.P. Avantgard (2024) e I.E.P. Isacc Newton de Jesús María (2025): planes educativos para primaria y secundaria, conceptos musicales teóricos y prácticos, dirección de elencos y proyectos culturales.',
                'Formación académica: Carrera de Música, mención de performance en la Universidad San Ignacio de Loyola (2018 - actualidad); Orquestando - MINEDU (2012 - 2018), integrante del elenco principal de coro; Sinfonía por el Perú - Juan Diego Florez (2015 - 2023), integrante del elenco principal de coro.',
                'Portafolio: joaosoto.carrd.co · Instagram: @joaosot19',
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
