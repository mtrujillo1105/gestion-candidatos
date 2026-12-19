<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CristinaLozanoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Cristina_Lozano_Gago.pdf';
        $idArea = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Educación musical')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P065'], [
            'codigo' => 'P065',
            'nombres' => 'Cristina Agnes',
            'apellidos' => 'Lozano Gago',
            'tipo_documento' => 'DNI',
            'numero_documento' => '74200616',
            'correo' => 'criztina1901@gmail.com',
            'telefono' => '992559763',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de Educación Musical / Especialista en guitarra, piano e iniciación musical. Educadora musical e intérprete de la Universidad Nacional de Música (ex-Conservatorio Nacional), especialidad Guitarra Clásica, con más de 7 años de experiencia en enseñanza grupal e individual para niños, adolescentes y adultos.',
                'Experiencia: Docente de Música y Difusión Cultural (práctica independiente, presencial/virtual, 2020-actualidad); Docente de Guitarra, Piano Básico y Lenguaje Musical en Escuela de Música "Essence Music" (ene 2026-actualidad); Escuela "Recordart Music" San Borja (2023-2025); Escuela "Nabucco" Miraflores (2023-2024); Escuela "Total Musician" (2020-2021).',
                'Formación: Universidad Nacional de Música (Interpretación Musical - Guitarra Clásica, 2022-2026); British House Council inglés A2 (2025-2026); Taller "Introducción a la Investigación de la Interpretación Musical" (UdelaR Uruguay, 2020). Herramientas: Sibelius, Finale, Cubase, plataformas virtuales de enseñanza musical.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
