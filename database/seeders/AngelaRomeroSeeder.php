<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AngelaRomeroSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Angela_Romero_Orbegozo.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P076'], [
            'codigo' => 'P076',
            'nombres' => 'Angela',
            'apellidos' => 'Romero Orbegozo',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'angie_romero.or3@hotmail.com',
            'telefono' => '944202359',
            'telefono2' => null,
            'direccion' => 'San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés con más de 6 años de experiencia en enseñanza en instituciones educativas y de manera independiente. Metodología comunicativa orientada al estudiante (speaking, listening, reading, writing).',
                'Experiencia: Docente de Inglés en ICPNA (2017-2023, cursos regulares básico/intermedio/avanzado y preparación TOEFL).',
                'Perfil: responsable, organizada, paciente, con capacidad de adaptar clases según necesidades y objetivos académicos.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
