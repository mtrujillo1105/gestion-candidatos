<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GeraldCrispinSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Gerald_Andherson_Crispin_Romero.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P035',
            'nombres' => 'Gerald Andherson',
            'apellidos' => 'Crispin Romero',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'gerald@example.com',
            'telefono' => null,
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de inglés con experiencia en educación presencial, especializado en enseñanza comunicativa y manejo de aula para primaria, secundaria y niveles de educación superior.',
                'Experiencia actual (2026): Docente en I.E. Jesús el Gran Maestro (desde abril) y I.E.P. Cosmos Ingenieros School (desde marzo), enseñanza presencial con enfoque en innovación educativa, creatividad y diseño curricular.',
                'Experiencia previa: I.E. San Judas Tadeo de las Acacias (Profesor de inglés, agosto 2024-actualidad); Technology Schools de Paramonga (junio 2024-enero 2026); I.E.P. Alternativo Carmelitas (mayo 2023-marzo 2024); Centro Tecnológico de Emprendimiento del Perú - CENTEP (enero 2025-marzo 2025, inglés vacacional).',
                'Habilidades: Desarrollo de competencias lógicas, comprensión de textos con tiempos verbales complejos, optimización con recursos TIC (proyector), razonamiento estructurado (técnica OREO), especialización en talleres virtuales, producción creativa, diseño curricular, gestión de aula, planificación de clases, diseño de material didáctico, evaluación del aprendizaje, metodologías comunicativas (CLT), enseñanza de gramática y vocabulario, motivación y participación estudiantil, comunicación asertiva, trabajo en equipo, adaptabilidad.',
                'Competencias digitales: Microsoft Office (intermedio), Zoom, Google Meet, Kahoot, Canva.',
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
