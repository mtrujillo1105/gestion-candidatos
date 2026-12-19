<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FernandoMarquezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Fernando_Marquez_Alegria.docx';
        $idArea = DB::table('area')->where('nombre', 'Matematica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Secundaria')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P083'], [
            'codigo' => 'P083',
            'nombres' => 'Fernando Rafael',
            'apellidos' => 'Marquez Alegria',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'Fernando.marquez.al2@gmail.com',
            'telefono' => '910972413',
            'telefono2' => null,
            'direccion' => 'San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor particular de Matemática, Física y Química para nivel primaria y secundaria. Enfoque en aprendizaje significativo, métodos prácticos y adaptados al ritmo de cada alumno.',
                'Experiencia: Profesor particular independiente (desde ene 2025, Matemática y Física para primaria y secundaria); Profesor de Matemáticas, Física y Química en colegio Brigham Young School (02/03/2026-15/05/2026), dictado de Matemáticas a 6to de primaria y 1ro de secundaria; elaboración de guías académicas y evaluación de progreso.',
                'Formación: Estudiante de Ingeniería Eléctrica - Universidad Nacional Mayor de San Marcos (en curso, desde 2021). Habilidades: comunicación clara y empática, paciencia, manejo de clases presenciales y virtuales.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
