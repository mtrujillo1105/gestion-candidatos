<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LesliArenasSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Lesli_Arenas_Huacause.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P082'], [
            'codigo' => 'P082',
            'nombres' => 'Lesli Pierina',
            'apellidos' => 'Arenas Huacause',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'lesliarenas1998@gmail.com',
            'telefono' => '974339475',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés con experiencia en enseñanza a niños y adolescentes. Metodologías dinámicas y centradas en el estudiante.',
                'Formación: Universidad César Vallejo - Educación (en curso); PUCP Diplomatura Methodological Principles for TEFL to Children and Teenagers; ICPNA (inglés).',
                'Experiencia: Profesora de Inglés (Inicial) en Colegio Fermín Tanguis SJM (2022-2023); Profesora de Inglés (primaria) en Colegio San Lucas (2024-2025); Profesora de Inglés en English Ball (2025).',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
