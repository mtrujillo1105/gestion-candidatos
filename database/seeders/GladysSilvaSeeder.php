<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GladysSilvaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Gladys_Silva.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Teatro')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P058'], [
            'codigo' => 'P058',
            'nombres' => 'Gladys Stefanie',
            'apellidos' => 'Silva',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'gladysstefanie2018@gmail.com',
            'telefono' => '956258256',
            'telefono2' => null,
            'direccion' => 'Independencia, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Licenciada en Educación Artística con especialidad en Arte Dramático (ENSAD). Bachiller 2021, licenciada 2022. Comunicadora en charlas motivacionales de neuroeducación (clown e improvisación teatral).',
                'Experiencia docente: Actuación nivel inicial y primaria en colegio "Heart of Jesus" (Comas, 2024); Teatro & Clown en Escuela "Tusuy Perú" (2024, 2022); Teatro & Clown y profesora de idiomas en Nido Angelitos de Belén (2023); Arte y Cultura inicial/primaria en colegio "La Católica" (Carabayllo, 2023); Teatro en Nido María Guía Montessori (2021); facilitadora de teatro virtual Instituto "Simón Bolívar" (2020); y otros talleres/colegios (2018-2020).',
                'Especialización: Lengua de Señas Peruanas (ESPED, 2022-2023). Idiomas: inglés avanzado (ICPNA) y portugués básico/intermedio/avanzado (Centro Cultural de la Lengua Portuguesa).',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
