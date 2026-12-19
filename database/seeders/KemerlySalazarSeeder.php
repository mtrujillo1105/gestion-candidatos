<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KemerlySalazarSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Kemerly_Salazar_Campoverde.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Danzas')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P069'], [
            'codigo' => 'P069',
            'nombres' => 'Kemerly',
            'apellidos' => 'Salazar Campoverde',
            'tipo_documento' => 'DNI',
            'numero_documento' => '72715417',
            'correo' => 'kemy93sc@gmail.com',
            'telefono' => '945730878',
            'telefono2' => null,
            'direccion' => 'San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de danza / arte y cultura, con más de 10 años de experiencia en educación. Egresada del Centro Universitario de Folklore UNMSM; estudios en Escuela Nacional de Folklore José María Arguedas (Educación Secundaria Bilingüe, en curso).',
                'Experiencia: Docente de danza en IEP Santo Domingo El Predicador (2026); IEP Francisca Diez Canseco de Castilla (2025); IEP Amadeo Mozart (2024); Docente de arte y cultura en IEP Roma (2021-2022).',
                'Habilidades: docencia, pedagogía infantil, trabajo con equipos, cumplimiento de normas, manejo de herramientas Google/Microsoft/Siagie. Español nativo.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
