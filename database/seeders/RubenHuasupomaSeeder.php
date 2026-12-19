<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RubenHuasupomaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Ruben_Javier_Huasupoma_Pasco.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P020',
            'nombres' => 'Rubén Javier',
            'apellidos' => 'Huasupoma Pasco',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'rubenhuasu@gmail.com',
            'telefono' => '969297743',
            'telefono2' => null,
            'direccion' => 'Jirón Pedro Paulet 281, San Martín de Porres',
            'linkedin' => null,
            'fecha_nacimiento' => '1995-06-20',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Productor musical con habilidades en enseñanza de música y amplio conocimiento en técnicas de producción musical. Experiencia en la industria musical como productor y capacidad para transmitir conocimientos a alumnos de todas las edades. Red social: @rubenonthebeats532.',
                'Formación: técnico en Instituto Orson Welles (2013-2016). Habilidades: producción musical, edición de sonido, conocimiento musical y capacidad de motivación.',
                'Experiencia docente: profesor de música en Perú Músicos (2016-2019), con clases particulares y planes de estudio personalizados; profesor de guitarra acústica y eléctrica en Escuela de Música y Artes WAM (2019-2020), con rock, blues, pop y jazz, digitación, acordes, escalas y lectura de partituras; profesor de guitarra en Escuela de Música Backstage (2020), con mantenimiento básico de guitarras y amplificadores.',
                'Experiencia reciente: profesor de música en Tusclasesparticulares / TusClases.pe (2022-actualidad), impartiendo clases de guitarra y teoría musical de forma virtual y presencial; vendedor y atención al cliente en Coolbox (2023-actualidad), con asesoramiento en productos tecnológicos.',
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
