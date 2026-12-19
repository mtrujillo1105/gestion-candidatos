<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MarioSimpeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Mario_Simpe_Caballero.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P079'], [
            'codigo' => 'P079',
            'nombres' => 'Mario Abel',
            'apellidos' => 'Simpe Caballero',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'simpecaballero1234@gmail.com',
            'telefono' => '980970041',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés - nivel secundaria. Formación avanzada en ICPNA y capacitación en Metodología de Enseñanza (MET). TOEFL ITP (510 - 2023).',
                'Experiencia: Docente de Inglés - Nivel Secundaria en Colegio Leoncio Prado, San Gabriel Alto, Villa María del Triunfo (2023-2025). Planificación alineada al Currículo Nacional, enfoque comunicativo, evaluación formativa/sumativa por competencias.',
                'Habilidades: speaking, listening, reading, writing; estrategias participativas, materiales didácticos propios, pensamiento crítico.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
