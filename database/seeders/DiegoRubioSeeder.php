<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DiegoRubioSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Diego_Rubio.pdf';
        $idArea = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Educación musical')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P086'], [
            'codigo' => 'P086',
            'nombres' => 'Diego',
            'apellidos' => 'Rubio Pareja',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'diegorubiopareja31@gmail.com',
            'telefono' => '923109399',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de Educación Artística, especialidad Música. Bachiller en Educación, Arte y Cultura (ENSF José María Arguedas, 2017-2021). Enseñanza instrumental a niños, adolescentes y adultos.',
                'Experiencia: Docente de Música en I.E.P. "Pitágoras" Los Olivos (2023-actualidad); Taller de Teoría y Lectura Musical UNMSM (2023); Docente de Guitarra Municipalidad de Los Olivos - Palacio de la Juventud (2023); Centro Social Cultural y Musical "Villa Los Libertadores" (2022); Total Musician (virtual, 2020-2022); I.E. 6053 Sagrado Corazón Chalet (2021); I.E. 2096 Perú Japón (2020).',
                'Competencias: guitarra, melódica, flauta dulce, zampoña, xilófono, cajón, teclado, violín; Sibelius, Audacity, PowerPoint, AprendoMúsica.com. Agrupaciones: Deatres, Alma Mestiza, Selección Criolla, Gavilán de Plata.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
