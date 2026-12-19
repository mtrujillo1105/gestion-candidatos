<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RubiCulquiSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Rubi_Culqui_Perez.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P032',
            'nombres' => 'Rubi Gardenia',
            'apellidos' => 'Culqui Pérez',
            'tipo_documento' => 'DNI',
            'numero_documento' => '74144478',
            'correo' => 'rubiculquiperez62@gmail.com',
            'telefono' => '994863994',
            'telefono2' => '940537544',
            'direccion' => 'San Martín de Porres, Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Instructora de inglés con más de 10 años de experiencia en colegios, institutos de idiomas y educación superior, especializada en metodología EFL, enseñanza comunicativa, planificación de clases y manejo de aula para niños, adolescentes y adultos.',
                'Experiencia: SENATI (2026-actualidad), Columbia Commercial Aviation School (2026-actualidad, inglés para aviación y tripulación de cabina), Británico (2026-actualidad), Innova Schools (2024), UK Vivential Institute (2021-2022), World English Institute / American English Institute (2019-2025), Interpretia Perú (2019-2021, intérprete y traductora) y docencia en I.E.P. Virgen de Guadalupe, Gonzales Vigil, Santa Rosa, San Francisco de Borja y Thales de Mileto; tutora y traductora freelance desde 2017.',
                'Formación: Bachiller en Traducción e Interpretación - Universidad César Vallejo (2022); estudios de Educación Primaria - Universidad Tecnológica del Perú (2025); Learning Program Design and Management - UPC; Advanced English & FCE Preparation - Británico (2013-2016); Methodology for EFL Teachers - ICPNA (2016-2017); ELTeach Professional Knowledge for ELT - National Geographic Learning (2017).',
                'Certificaciones e idiomas: Cambridge CAE C1 (Advanced), Cambridge FCE, inglés C1 y alemán B1. Habilidades: metodología EFL, diseño curricular, preparación de exámenes Cambridge, evaluación, herramientas digitales y Microsoft Office.',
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
