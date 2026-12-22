<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlejandroCruzSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Alejandro_Cruz_Fernandez.pdf';

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P088'], [
            'codigo' => 'P088',
            'nombres' => 'Alejandro Alain',
            'apellidos' => 'Cruz Fernández',
            'tipo_documento' => 'DNI',
            'numero_documento' => '62022808',
            'correo' => 'alejandrocf142008@gmail.com',
            'telefono' => '906736315',
            'telefono2' => null,
            'direccion' => 'Calle 12 Mz. O Lt. 23 Asoc. Coopip, San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '2008-12-14',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Perfil de atención al cliente / apoyo operativo (no perfil docente).',
                'Experiencia: Encargado de baños en Pollería Fuego y Sazón (08/2026-12/2026) y Veterinaria Paraíso-Pet Shop (11/2024-06/2026); ayudante de mantenimiento y pintura (trabajo independiente, 2026).',
                'Formación: Estudiante de Administración y Negocios Internacionales - Universidad Norbert Wiener (2026-II). Secundaria: Colegio y academia Talentus School (2021-2025).',
            ]),
            'id_especialidad' => null,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
