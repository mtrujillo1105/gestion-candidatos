<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LarissaGalindoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Larissa_Galindo_Castro.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P030',
            'nombres' => 'Larissa',
            'apellidos' => 'Galindo Castro',
            'tipo_documento' => 'DNI',
            'numero_documento' => '10012821',
            'correo' => 'nellagalindo.ng@gmail.com',
            'telefono' => '947271126',
            'telefono2' => '6516956',
            'direccion' => 'Arturo Suárez 655 Zn "B", San Juan de Miraflores, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés con amplia trayectoria en colegios e institutos, en niveles inicial, primaria y secundaria, así como en enseñanza a niños, adolescentes y adultos.',
                'Experiencia: Centro de Idiomas Club EMP (2024-actualidad), C.E.P. Leonard Euler (2025), Innova Schools (2022-2024), Colegio Prolog (2022), Colegio Angelus (2021), Instituto de Inglés American English (2020), I.E.P. Pedro Ruiz Gallo (2016-2019), I.E.P. Sagrado Corazón de La Molina (2015), I.E.P. Gastón María (2013), I.E.P. Santo Domingo de Chorrillos (2010-2012), entre otras instituciones.',
                'Formación: Cenfotur (Counter Profesional); Instituto de Idiomas Virgen de las Mercedes; Británico (inglés intermedio y avanzado, gramática y conversación avanzada, preparación FCE); PET International Exam; Curso FCE en International House (2020); Curso TKT CORE (2021); Diplomado en Metodología de la Enseñanza del Inglés - CEGICAP-CESAP (1200 horas, 2021); Didáctica de la Enseñanza del Inglés - Magisterio (2022).',
                'Certificación REC de la Pontificia Universidad Católica del Perú y diversos seminarios de metodología (Oxford, Richmond, Macmillan, Universidad de Piura).',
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
