<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JhoswarQuispeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jhoswar_Quispe_Aragon.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P029',
            'nombres' => 'Jhoswar Miguel',
            'apellidos' => 'Quispe Aragón',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'miguelquara02@gmail.com',
            'telefono' => '938727812',
            'telefono2' => null,
            'direccion' => 'Arequipa, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de inglés orientado a clases comunicativas y centradas en el estudiante, con experiencia enseñando diferentes niveles de competencia lingüística a niños, adolescentes y adultos.',
                'Experiencia: Brittany Group, sede Cayma - Arequipa (2026-actualidad), enseñando simultáneamente niveles Básico, Elementary e Intermediate; Instituto Computron (2025), inglés básico a grupos de aproximadamente 20 niños.',
                'Formación: English Language Teaching Program - Instituto Thomas Jefferson (2026-actualidad); English as a Foreign Language - Centro Cultural Peruano Norteamericano (2025-2026); Estudios universitarios en Derecho inconclusos - Universidad Nacional de San Agustín (2021-2022).',
                'Idiomas: español nativo, inglés B2 (certificado TOEFL ITP). Competencias: planificación de clases, creatividad, comunicación clara, paciencia y empatía.',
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
