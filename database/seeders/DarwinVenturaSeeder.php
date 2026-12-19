<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DarwinVenturaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Darwin_Ventura_Guerra.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P016',
            'nombres' => 'Darwin',
            'apellidos' => 'Ventura Guerra',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'Darwin_892@hotmail.com',
            'telefono' => '947553995',
            'telefono2' => null,
            'direccion' => 'Jr. Los Limoncillos 3859 - Covida, Los Olivos, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Guitarrista profesional y educador con más de 10 años de experiencia comprobada en la enseñanza. Perfil proactivo, con capacidad de interrelación a todo nivel y orientación a resultados; manejo avanzado de ofimática, software y programas musicales.',
                'Formación: Guitarrista Performance en la Escuela Nacional Superior de Folklore "José María Arguedas" (2009). Idiomas: español nativo e inglés intermedio. Edad declarada en el CV: 33 años; estado civil: soltero.',
                'Experiencia docente: profesor de guitarra en APUPAL - Asociación de Propietarios de la Urb. Las Palmeras (2006-2011), Academia de Arte "Pre Art" (2010-2011), Instituto de Formación Artística "IFA" (2011-2012) y Centro del Adulto Mayor "CAM" (2014-2016).',
                'Experiencia en colegios: profesor de guitarra, teclado, flauta y coro en I.E.P. María Inmaculada Concepción (2011) e I.E.P. Santo Domingo de Guzmán (2012-2013); profesor de guitarra, canto, zampoña y melódica en I.E.P. Juan Pablo II (2017-2023); y profesor de guitarra, zampoña y melódica en I.E.P. María Inmaculada Concepción (2019-2023).',
                'Habilidades: capacidad de análisis y solución de problemas, dedicación y altos niveles de calidad musical educativa.',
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
