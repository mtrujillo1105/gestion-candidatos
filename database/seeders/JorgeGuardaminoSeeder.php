<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JorgeGuardaminoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jorge_Guardamino_Cuadrado.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Educación musical')
            ->value('id');

        $candidato = [
            'codigo' => 'P045',
            'nombres' => 'Jorge Armando',
            'apellidos' => 'Guardamino Cuadrado',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'j.g17@outlook.com',
            'telefono' => '982761605',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de música, productor musical y licenciado en Música por la Universidad Peruana de Ciencias Aplicadas (UPC), con más de 10 años de experiencia en el ámbito musical y artístico y experiencia en docencia musical en academias, instituciones educativas y programas de formación juvenil.',
                'Experiencia: Profesor de Música - Academia Allegretto (2024-2026, guitarra, piano, bajo, ukelele, voz y teoría musical); Profesor de Música - Colegio El Redentor (2017, diseño de sílabos y clases para primaria y secundaria); Coordinador de Ensamble Musical - ACyM Salamanca (2019-actualidad); Instructor de Taller de Sonido en Vivo (2018).',
                'Formación: Licenciatura en Música - UPC (diciembre 2025); Bachiller en Producción Musical - UPC (julio 2022); Sonido en Vivo - Orson Welles; inglés nivel C1 y francés nivel A1.',
                'Conocimientos musicales: guitarra, piano/teclado, bajo, ukelele, charango y voz; teoría musical, armonía, composición, arreglos, interpretación y dirección de ensambles; grabación, edición, mezcla y producción de pistas; Logic Pro X, Pro Tools y Sibelius.',
                'Competencias: planificación curricular y diseño de sílabos, enseñanza musical adaptada a diferentes edades y niveles, organización de presentaciones artísticas, comunicación efectiva, creatividad, liderazgo y trabajo en equipo. Voluntariado como líder de jóvenes en ACyM Salamanca (2018-2022).',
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
