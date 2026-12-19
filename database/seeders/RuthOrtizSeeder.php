<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RuthOrtizSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Ruth_Ortiz_Almerco.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P025',
            'nombres' => 'Ruth Daniela',
            'apellidos' => 'Ortiz Almerco',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'ruthoa2903@gmail.com',
            'telefono' => '918070548',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => 'https://www.linkedin.com/in/ruth-ortiz-1ab321210/',
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de inglés con certificación de estudios avanzados y experiencia en enseñanza a diferentes públicos (niños, jóvenes y adultos), combinando competencias pedagógicas con tecnología, diseño digital y traducción.',
                'Experiencia: profesora titular de inglés en el Programa de Ayuda Social Lima Norte, Instituto Cultural American English y sesiones de Speaking en Británico; tutora de inglés 1-1 independiente y preparación de exámenes Cambridge.',
                'Formación: Inglés Avanzado en la Asociación Cultural Peruano-Británica (Británico, 2022-2025); British Council (Teaching English in primary / Teaching English through literature, 2025); ELT Active Learning en Británico (2026); Teaching English Academic Writing en Online Professional English Network (2025).',
                'Habilidades: Microsoft Office (Word, Excel, PowerPoint), Google Workspace, Canva y Google Classroom. Idiomas: inglés avanzado, italiano y francés básico conversacional.',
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
