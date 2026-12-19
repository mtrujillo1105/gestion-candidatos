<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MarcelinoMazaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Marcelino_Maza_Mori.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P080'], [
            'codigo' => 'P080',
            'nombres' => 'Marcelino Daniel',
            'apellidos' => 'Maza Mori',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'marcelinodanielmazamorijp2bw_38h@indeedemail.com',
            'telefono' => '987371618',
            'telefono2' => null,
            'direccion' => 'Puente Piedra, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de inglés (primaria, secundaria, jóvenes y adultos).',
                'Experiencia: Docente de inglés en primaria y secundaria (y religión/gramática) en Colegio Nuestra Señora de La Natividad, SMP (jun 2026-actualidad); Profesor de inglés en American English Institute, Puente Piedra (jul 2024-sep 2026); Profesor en I.E.P. UNIVERSITAS SMP (jun-dic 2024, historia/religión/raz. verbal/inglés); clases particulares (2020-2023); World English Language School Puente Piedra (2019).',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
