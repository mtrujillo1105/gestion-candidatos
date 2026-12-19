<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MaritzaVaniniSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Maritza_Vanini_Yrupailla.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P031',
            'nombres' => 'Maritza Rosa',
            'apellidos' => 'Vanini Yrupailla',
            'tipo_documento' => 'DNI',
            'numero_documento' => '25672540',
            'correo' => 'mvaniniy@gmail.com',
            'telefono' => '932347213',
            'telefono2' => '014700404',
            'direccion' => 'Av. Salaverry s/n, Condominio Residencial Salaverry, Block 6 dpto. 201, Jesús María, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '1964-07-07',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de inglés egresada de la Asociación Cultural Peruano Británica, con experiencia en enseñanza presencial y remota a alumnos de todas las edades.',
                'Experiencia: Centro de Idiomas Berlitz (2026-actualidad, General English presencial y remoto), Instituto Cultural Peruano Norteamericano - ICPNA (2021-actualidad), Asociación Cultural Peruano Británica (2020), Professional Language Services - PLS (2019-2020, Business English) y clases privadas de inglés desde 2018.',
                'Formación: Bachiller en Ciencias de la Comunicación, especialidad Medios Audiovisuales - Universidad de Lima (1988); cursos de Marketing, Word, Excel, Final Cut, Avid Media Composer y Dirección de Arte.',
                'Idiomas: inglés con FCE Certificate, TOEFL ITP, ECPE (Michigan Language Assessment) y cursos de metodología ELT; italiano nivel intermedio. Más de 30 años de experiencia en realización de promociones y marketing en Stereo 33, Global TV, Latina Televisión y TV Perú.',
            ]),
            'id_especialidad' => $idEspecialidad,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        DB::table('candidatos')->updateOrInsert(
            ['codigo' => $candidato['codigo']],
            $candidato
        );
    }
}
