<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RocioObregonSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Rocio_Obregon_Cordero.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P078'], [
            'codigo' => 'P078',
            'nombres' => 'Rocío María',
            'apellidos' => 'Obregón Cordero',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'rociooc1@gmail.com',
            'telefono' => '941104648',
            'telefono2' => null,
            'direccion' => 'Los Olivos, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de inglés / traductora (español-inglés) con experiencia en enseñanza a adultos, jóvenes, niños y adolescentes. Conocimientos de TIC como soporte para la enseñanza.',
                'Experiencia: The Business Year - Traductora (español-inglés) y redactora (may-jul 2017); experiencia docente en inglés (según CV).',
                'Habilidades: trabajo en equipo, empatía, paciencia, creatividad, uso de herramientas informáticas.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
