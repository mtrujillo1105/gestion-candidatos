<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AnitaGomezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Anita_Gomez_Arias.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Teatro')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P059'], [
            'codigo' => 'P059',
            'nombres' => 'Anita Geraldine',
            'apellidos' => 'Gomez Arias',
            'tipo_documento' => 'DNI',
            'numero_documento' => '78373236',
            'correo' => 'anitageraldineg@gmail.com',
            'telefono' => '943440145',
            'telefono2' => null,
            'direccion' => 'Lima, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de teatro, Licenciada en Formación Artística (Arte Dramático) por la Escuela Nacional Superior de Arte Dramático (ENSAD). 28 años.',
                'Experiencia: Docente de teatro en I.E.P. San José Marello (feb-ago 2025); Asistente en coordinación y producción de eventos artístico-culturales en BAFOSUR PERÚ E.I.R.L. (ene 2025-actualidad); Docente de teatro y clown en Museo de Arte de Lima - MALI (ene-mar 2024); Docente de Artes Integradas en I.E. N° 120 Manuel Robles Alarcón (2023); Asistente del área de educación en Museo Nacional de Arqueología, Antropología e Historia del Perú (oct-dic 2023); Asistente de talleres artísticos en Grupo Cultural YUYACHKANY (mar-ago 2023).',
                'Habilidades: planificación curricular de Arte y Cultura, gestión del tiempo, trabajo en equipo, liderazgo, redacción, redes sociales, diseño gráfico, expresión corporal, coaching. Inglés intermedio; español nativo.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
