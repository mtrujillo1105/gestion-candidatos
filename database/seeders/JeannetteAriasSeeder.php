<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JeannetteAriasSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jeannette_Arias_Vilcapoma.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Teatro')
            ->value('id');

        $candidato = [
            'codigo' => 'P056',
            'nombres' => 'Jeannette',
            'apellidos' => 'Arias Vilcapoma',
            'tipo_documento' => 'DNI',
            'numero_documento' => '40077540',
            'correo' => 'jeannettearias98@gmail.com',
            'telefono' => '910980522',
            'telefono2' => null,
            'direccion' => 'Av. Casanave 490, El Carmen, Comas, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '1979-01-24',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Psicóloga con conocimientos en las áreas clínica y de la educación. Licenciada en Psicología (UNFV, 2009) y Bachiller en Psicología (UNFV, 2005). Maestría en Prevención e Intervención Psicológica en Niños y Adolescentes (UNIFE, 2024). Colegiada en el Colegio de Psicólogos del Perú (matrícula N° 14644).',
                'Experiencia docente y educativa: Docente de Oratoria y Liderazgo en Instituto Superior DANNET (2026); Psicóloga Educativa-Familia en I.E. 3066 Señor de los Milagros (2024-actualidad); Psicóloga educativa/clínica/familia en I.E.P. Montecarlo (2023); I.E. San Jerónimo (2021-2022); I.E. Juan Pablo Vizcardo y Guzmán (2020); I.E.P. Los Cayetanitos (2018, 2016); I.E.P. Pamer (2017); I.E.P. Ingeniería (2014-2015); I.E.P. Germancito (2013); I.E. Bethan Breéz (2012), entre otros.',
                'Experiencia clínica: Clínica Médica Zegarra (2011) y Policlínico San Agustín (2010-2011), atención psicológica, terapia y orientación individual, de pareja y familia.',
                'Formación complementaria: Tutoría y Convivencia Escolar (2020), Psicología del Niño y Adolescente (2023), Especialidad en Salud Mental y Derecho de Familia (2024). Inglés básico e intermedio (ICPNA). Publicación: novela "La hermana María" (2019).',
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
