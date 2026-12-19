<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AndreaCormanSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Andrea_Celeste_Corman_Rosales.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P052',
            'nombres' => 'Andrea Celeste',
            'apellidos' => 'Corman Rosales',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'andreceleste211@gmail.com',
            'telefono' => '948704310',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Tallerista y diseñadora gráfica especializada en ilustración y animación, con experiencia en docencia de dibujo estilo anime y manga para niños y en proyectos creativos de ilustración, motion graphics y diseño.',
                'Experiencia: Ilustradora independiente (2020-actualidad), con fondos para Aurum Studios y la película Cabeza Negra; Diseñadora gráfica independiente (2020-actualidad) en motion graphics, animación 2D, edición y postproducción de video, merchandising, posters y fotografía; Tallerista de Dibujo Anime y Manga (enero-febrero 2024); Profesora de Dibujo Anime y Manga - Clemente Althaus (enero-febrero 2025).',
                'Formación: Arte con mención en Diseño Gráfico - Pontificia Universidad Católica del Perú (2020-actualidad); Programa de Animación Digital - Toulouse Lautrec (2021-2022); Programa de especialización en Diseño Web - CEPS-UNI (2017); Inglés B1 - Idiomas PUCP (2022).',
                'Reconocimientos: Concurso de Cómic "Expresando mis derechos a través del cómic" (2022) y Premio Nacional Suelos Saludables (2019).',
                'Software: Suite Office, Adobe Photoshop, Adobe Illustrator, Adobe InDesign, Adobe After Effects, Adobe Premiere y Blender (niveles básico a intermedio). Idiomas: español nativo e inglés B1.',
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
