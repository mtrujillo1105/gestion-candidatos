<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LuciaBugarinSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Lucia_Ramos_Bugarin.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P081'], [
            'codigo' => 'P081',
            'nombres' => 'Lucia Melissa',
            'apellidos' => 'Ramos Bugarin',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'lucia_melissa@hotmail.com',
            'telefono' => null,
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesional en traducción e interpretación / educación en idiomas. Experiencia en enseñanza de idiomas y aseguramiento de calidad para moderación de contenidos.',
                'Formación: Traducción e Interpretación - Universidad César Vallejo (2019-2025); Computer Studies - CIS César Vallejo University (2018-2019).',
                'Experiencia: Content Moderator - Unitary (2026). Correo alternativo: luubugarin1@gmail.com. Perfil orientado a comunicación, análisis y trabajo en equipo.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
