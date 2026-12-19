<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DavidCheroSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/David_Chero.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P034',
            'nombres' => 'David',
            'apellidos' => 'Chero',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'cherodavid21@gmail.com',
            'telefono' => '922454128',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de inglés (English Teacher - EFL Educator) con formación especializada en metodología EFL para la enseñanza a niños, adolescentes y adultos.',
                'Experiencia: Instituto British House Zona Este (2026-presente, freelance turno noche, inglés para jóvenes y adultos presencial); International Bilingual Certification Program (2025-presente); Academia Interlingua (2024-2025); Academia de Idiomas Interamericana (2023-2024).',
                'Formación: Diplomado en International Bilingual Certification Program (2025-2026); Diplomado en Inglés EFL para Niños y Adolescentes - Interamericana (2024-2025); Educación universitaria incompleta en Contabilidad Pública (Universidad de Pacífico, 2019-2020).',
                'Certificaciones e idiomas: TOEFL B2 (certificado internacional 2022), inglés B2 (fluidez, gramática, lectura, escritura). Habilidades: planificación de lecciones, diseño de material didáctico interactivo, herramientas tecnológicas e informática educativa, técnicas interactivas, adaptación dinámica de contenidos.',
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
