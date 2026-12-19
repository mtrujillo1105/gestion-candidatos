<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LadyLlanosSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Lady_Karla_Llanos_Romero.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P027',
            'nombres' => 'Lady Karla',
            'apellidos' => 'Llanos Romero',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'ladyllaro29@gmail.com',
            'telefono' => '912089803',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de inglés (Karla Llanos en su CV) con cinco años de experiencia en la enseñanza a niños, adolescentes y adultos. Enfoque dinámico, habilidades interpersonales y capacidad para trabajar en equipo y bajo presión.',
                'Experiencia: profesora particular de inglés básico y pre-intermedio; Co-Teacher en "El Cultural" (programa Children & Juniors); docente en Boston Language Institute (Children, Junior y Teens); I.E.P. San Antonio de Padua (secundaria); Jardín & Guardería Chiquitines; Jardín Mundo Creciendo; I.E.P. Celestin Freinet (inicial y primaria).',
                'Formación: Universidad Nacional de Trujillo (2020-2025); I.E. Liceo Trujillo; I.E.P. Jesús El Maestro.',
                'Habilidades: manejo de plataformas educativas (Wordwall, ClassDojo, Kahoot), Microsoft Excel y planificación de clases. Idiomas: inglés y francés.',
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
