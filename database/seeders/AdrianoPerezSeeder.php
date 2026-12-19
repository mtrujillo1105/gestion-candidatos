<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdrianoPerezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Adriano_Perez.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P051',
            'nombres' => 'Adriano Fabián',
            'apellidos' => 'Pérez',
            'tipo_documento' => 'DNI',
            'numero_documento' => '70953619',
            'correo' => 'adrianofabian131007@gmail.com',
            'telefono' => '902124778',
            'telefono2' => null,
            'direccion' => 'Comas, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de la Facultad de Arte y Diseño de la PUCP, con formación en dibujo, pintura y escultura y experiencia como profesor ayudante y tallerista de arte contemporáneo para niños, adolescentes y jóvenes.',
                'Experiencia: Tallerista de Arte Contemporáneo y Profesor de Artes - Colegio María del Ángel (julio-agosto 2026); Asesor de proyectos de arte contemporáneo (febrero 2026-actualidad); Tutor privado (enero 2024-actualidad).',
                'Formación: Facultad de Arte y Diseño - Pontificia Universidad Católica del Perú (actualidad); Idiomas PUCP (actualidad).',
                'Habilidades: asesoría y acompañamiento de procesos creativos, exploración de materiales y técnicas plásticas, gestión de equipos, escucha activa, resolución de conflictos, liderazgo académico y capacidad de coordinación. Idiomas: inglés avanzado y español nativo.',
                'Datos personales: DNI 70953619, 19 años, carnet de conducir, disponibilidad para viajar y para cambio de residencia.',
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
