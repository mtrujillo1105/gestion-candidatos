<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BetzyMunguiaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Betzy_Munguia_Figueroa.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P053',
            'nombres' => 'Betzy Alheli',
            'apellidos' => 'Munguia Figueroa',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'alhelimunguia629@gmail.com',
            'telefono' => '943511302',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Egresada de Educación Artística - Artes Plásticas (Universidad Enrique Guzmán y Valle, 2021-2026), docente de Arte y Cultura con experiencia en prácticas preprofesionales en instituciones educativas.',
                'Experiencia: Prácticas preprofesionales - IE 1255 Walter Peñaloza Ramella (2025); Docente de Arte y Cultura en prácticas - IE Sagrado Corazón de Jesús, Huarochirí (2024); Docente de Arte y Cultura en prácticas - IE Manuel González Prada, Ate (2024).',
                'Competencias docentes: planificación de sesiones de aprendizaje, elaboración de recursos didácticos, gestión del aula, trabajo colaborativo, comunicación asertiva, resolución de problemas y liderazgo.',
                'Perfil: interesada en promover la creatividad, la expresión artística y la sensibilidad estética de los estudiantes mediante experiencias prácticas y estrategias pedagógicas vinculadas a las artes; responsable, organizada, creativa y comprometida con el aprendizaje.',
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
