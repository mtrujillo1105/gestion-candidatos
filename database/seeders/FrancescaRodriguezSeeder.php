<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FrancescaRodriguezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Francesca_Rodriguez_Contreras.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P036',
            'nombres' => 'Francesca Alexandra',
            'apellidos' => 'Rodriguez Contreras',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'frans751a@gmail.com',
            'telefono' => '969018418',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Persona responsable, con actitud positiva ante dificultades, dispuesta a trabajar en equipo y adquirir nuevos conocimientos. Capacidad pedagógica en inglés y experiencia en traducción e interpretación.',
                'Experiencia: Enseñanza de inglés, francés e italiano de manera particular a adultos y niños de 6 a 13 años.',
                'Formación: Traducción e Interpretación - Universidad Ricardo Palma; Metodología de enseñanza de inglés para nivel inicial y primaria - Instituto PESTALOZZI; Gastronomía y gestión de restaurantes - Universidad San Ignacio de Loyola; Diseño de modas - Instituto Art Nouveau.',
                'Competencias: pedagogía en idiomas (inglés, francés, italiano), traducción e interpretación, diseño y educación. Idiomas: inglés, francés e italiano (fluidez conversacional/trabajo).',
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
