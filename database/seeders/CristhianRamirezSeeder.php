<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CristhianRamirezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Cristhian_Ramirez_Martinez.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P054',
            'nombres' => 'Cristhian Jean',
            'apellidos' => 'Ramírez Martinez',
            'tipo_documento' => 'DNI',
            'numero_documento' => '23981362',
            'correo' => 'c_ramirez_martinez@hotmail.com',
            'telefono' => '997027164',
            'telefono2' => null,
            'direccion' => 'Los Diamantes 575, Balconcillo, La Victoria, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Artista visual con mención en Escultura (Escuela Nacional Autónoma de Bellas Artes del Perú) y ex fraile franciscano con estudios de filosofía y teología; docente de Artes Plásticas con vocación de servicio y experiencia con niños, adolescentes y jóvenes.',
                'Experiencia: I.E.P. Fermín Tangüis - profesor de Taller de Arte (dibujo y pintura) desde 2020 y de DPCC desde 2025; I.E.P. Reina de las Américas - coordinador de Pastoral y profesor de Arte y DPCC (2020-2025); Asociación de Pintores con Boca y con los Pies - profesor de pintura para niños y jóvenes con discapacidad (2014-actualidad); I.E.P. Trilce - profesor de Arte y Religión (2017-2019); I.E.P. Clara Cogorno de Cogorno (2012-2016); I.S.T. Computronic Tech - profesor de dibujo, color, semiótica y fundamentos visuales (2013); I.E.P. Santo Toribio de Mogrovejo (2010-2011); Taller de Arte Africano - Museo de Arte Afroperuano (2010-2012); talleres de verano de la Municipalidad de Villa El Salvador (2006-2010).',
                'Formación: Bachiller en Artes Plásticas - Escuela Nacional Autónoma de Bellas Artes del Perú, mención Escultura (2002-2007); formación religiosa y filosofía - Orden Franciscana (1991-1994); Dibujo y Pintura - Museo de Arte de Lima (1999-2001); Bachillerato Universitario - Escuela de Bellas Artes (2015-2016).',
                'Logros: Secretario General del Centro de Estudiantes de la Escuela Nacional de Bellas Artes (2006-2007) y reconocimiento del Arzobispado del Callao "Maestros que siembran el Evangelio" (2016).',
                'Datos personales: DNI 23981362, 51 años, casado, nacionalidad peruana.',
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
