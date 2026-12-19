<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EvelynHuertasSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Evelyn_Huertas_Nieto.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P033',
            'nombres' => 'Evelyn',
            'apellidos' => 'Huertas Nieto',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'evelyn.huertasn@gmail.com',
            'telefono' => '974017520',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de Traducción e Interpretación en UPC con interés en el aprendizaje de idiomas. Se destaca por responsabilidad, compromiso y habilidades organizativas.',
                'Formación: Carrera de Traducción e Interpretación en UPC (2023-presente); Taller de Liderazgo (2023); Taller de Relaciones Interpersonales (2023); conocimiento básico de francés; Certificación de Yale (B2 English) desde 2024.',
                'Educación previa: Colegio María Auxiliadora - Breña (2012-2022, primaria y secundaria); participante de la banda del colegio (Maxband); certificación de Yale.',
                'Habilidades: Microsoft Office, búsqueda de información, comunicación efectiva, trabajo colaborativo. Idiomas: inglés B2, español nativo, francés básico conversacional.',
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
