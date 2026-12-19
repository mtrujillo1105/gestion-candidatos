<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DennisGamarraSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Dennis_Gamarra_Bojorquez.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P074'], [
            'codigo' => 'P074',
            'nombres' => 'Dennis Omar',
            'apellidos' => 'Gamarra Bojorquez',
            'tipo_documento' => 'DNI',
            'numero_documento' => '70595014',
            'correo' => 'dennisomar867@gmail.com',
            'telefono' => '918607789',
            'telefono2' => null,
            'direccion' => 'San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '1994-01-14',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés (nivel avanzado). Bachiller en Educación Artística (Escuela Superior de Folklore, 2018-2024).',
                'Formación: ICPNA inglés general (B-I-A, 2009-2012); TESOL Certification (Teachers of English to Speakers of Other Languages); diplomados en Psicología Educativa, Tutoría y orientación educativa, Estrategias para una Educación Inclusiva, Manejo Disciplinario en el Aula, TEA.',
                'Idiomas: Español nativo, inglés avanzado, portugués intermedio, italiano básico.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
