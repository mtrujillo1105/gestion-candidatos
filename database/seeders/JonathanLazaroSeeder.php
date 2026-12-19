<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JonathanLazaroSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jonathan_Daniel_Lazaro_Ramirez.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P026',
            'nombres' => 'Jonathan Daniel',
            'apellidos' => 'Lázaro Ramirez',
            'tipo_documento' => 'DNI',
            'numero_documento' => '48250793',
            'correo' => 'jonathandaniellazaroramir6_2h5@indeedemail.com',
            'telefono' => '910991672',
            'telefono2' => null,
            'direccion' => 'Lima, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés con amplia experiencia en los niveles básico, intermedio y avanzado en centros de idiomas, en modalidad presencial y virtual. También cuenta con experiencia en traducción, post-edición y revisión de textos técnico-científicos.',
                'Experiencia: Centro de Idiomas de la Universidad del Pacífico (2025-actualidad), Instituto de Emprendedores USIL (2024-2026), Certus (2024-2025), WeTALK - UPC (2023-2025), Centros de Idiomas de la Universidad de Ciencias y Humanidades y de la USMP (2019-2023), Asociación Cultural Peruano Británica (2020-2022), Instituto Cultural Peruano Norteamericano (2018-2019), Escuela Internacional de Gerencia (2017-2018) y Langrow Traducciones e Interpretaciones (2016-2017).',
                'Formación: Maestría en la Universidad Peruana Cayetano Heredia (2025-actualidad); Bachiller en traducción e interpretación inglés-francés, Universidad Ricardo Palma (2012-2017); First Certificate in English (B1), Cambridge University.',
                'Herramientas: Microsoft Office, Zoom, Blackboard, Canvas, Moodle y SDL Trados Studio. DNI: 48250793.',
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
