<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JhonSulcaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jhon_Anderson_Sulca_Quichca.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P008',
            'nombres' => 'Jhon Anderson',
            'apellidos' => 'Sulca Quichca',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'Jhon.ander.s1007@gmail.com',
            'telefono' => '916398347',
            'telefono2' => null,
            'direccion' => 'Lima - Perú',
            'linkedin' => 'https://jhonanders1007.wixsite.com/jhon-anderson',
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Músico y guitarrista egresado de la carrera de Música, con más de 10 años de experiencia en ejecución e interpretación de guitarra, docencia musical personalizada, sesiones de estudio e interpretaciones en vivo.',
                'Experiencia laboral: profesor de guitarra en Escuela LMS (Lima Music Studio, 2022 - actualidad), con clases particulares de técnica, teoría musical, repertorio e improvisación adaptadas a cada estudiante; guitarrista de apoyo en presentaciones y conciertos de la escuela (2026 - actualidad).',
                'Formación académica: egresado de la carrera de Música de la Universidad San Ignacio de Loyola (2020-2026). Cursos de improvisación con Andrés Prado y de guitarra clásica con Abel Velásquez.',
                'Actividades: guitarrista en Bleach Sinfónico - Teatro Mario Vargas Llosa (2026), Festicomic (2025) y Concierto de Música Popular Contemporánea del Teatro Municipal de Lima (2023). Instagram: @jhon.andrsn.',
                'Conocimientos: DAWs (Protools, Ableton, Reaper), notación musical (Musescore, Guitar Pro, Sibelius), edición en Adobe (Photoshop, Premiere, Illustrator, After Effects) y Excel. Idiomas: inglés (intermedio) y español (nativo).',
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
