<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IsaisBerroteranSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Isais_Berroteran_Alejos.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P028',
            'nombres' => 'Isais Sherezara',
            'apellidos' => 'Berroteran Alejos',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'berroteranalejos@gmail.com',
            'telefono' => '907056185',
            'telefono2' => null,
            'direccion' => 'Av. Túpac Amaru 5560, Comas, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés en formación con disponibilidad inmediata, puntualidad, responsabilidad y trabajo en equipo.',
                'Prácticas docentes: I.E. Miguel Grau (2024), I.E. Edelmira del Pando (2025), I.E. Colegio Mariscal Andrés Avelino Cáceres (2025) e I.E. José Marello (2026), con preparación de sesiones, apoyo al docente conductor, revisión de tareas y talleres de inglés para la comunidad.',
                'Formación: Universidad Nacional de Educación Enrique Guzmán y Valle (2021-2026, Educación); ICPNA (2023-2024, Inglés); Británico (2025-actualidad).',
                'Idiomas: inglés B2 y francés A1. Dirección: Av. Túpac Amaru 5560, Comas, Lima.',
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
