<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CarlosPachecoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Carlos_Andres_Pacheco_Gonzales.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        DB::table('especialidad')->updateOrInsert(
            ['id_area' => $idAreaMusica, 'nombre' => 'Batería'],
            ['created_at' => now(), 'updated_at' => now()]
        );
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Batería')
            ->value('id');

        $candidato = [
            'codigo' => 'P009',
            'nombres' => 'Carlos Andrés',
            'apellidos' => 'Pacheco Gonzáles',
            'tipo_documento' => 'DNI',
            'numero_documento' => '48056565',
            'correo' => 'U20191b372@upc.edu.pe',
            'telefono' => '993512412',
            'telefono2' => '4377280',
            'direccion' => 'Calle Bartolome Ruiz 236, Ate - Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '1993-01-07',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Egresado de la Facultad de Artes Contemporáneas - Música de la Universidad Peruana de Ciencias Aplicadas, especialidad de Ejecución de Batería Acústica. RUC: 10480565652.',
                'Experiencia en enseñanza musical de instrumentos de percusión para niños, adolescentes y adultos, en clases grupales y personalizadas, incluyendo experiencia con niños con autismo. Profesor de batería en Music & Play - Escuela de Música (2025), preparando alumnos de 5 a 17 años para conciertos.',
                'Baterista del Elenco de Música Peruana de la UPC (2024-2025). Experiencia laboral adicional como asesor telefónico (Claro Ecuador), intérprete médico telefónico (Elite Language Services, 2022) y distintos puestos en resorts de EE.UU. (2015-2017).',
                'Formación: UPC - Carrera de Música (especialidad en batería); PUCP - Facultad de Artes Escénicas; Universidad Cayetano Heredia. Idiomas: inglés nativo con TOEFL 96, francés B1 (Alianza Francesa) y cursos básicos de chino.',
                'Habilidades: batería, piano y violín; teoría y lectura musical; DAW para producción musical; Microsoft Office. Trabajo en equipo, liderazgo y resolución de problemas.',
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
