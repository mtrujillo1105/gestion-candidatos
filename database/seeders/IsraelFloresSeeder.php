<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IsraelFloresSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Israel_Flores_Fritas.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P050',
            'nombres' => 'Israel Nikos',
            'apellidos' => 'Flores Fritas',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'israelfloresfritas@gmail.com',
            'telefono' => '985866673',
            'telefono2' => null,
            'direccion' => 'Los Olivos, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '1989-09-13',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de arte especializado en dibujo y pintura, con experiencia en educación básica regular, educación especial y trabajo con personas con habilidades diferentes.',
                'Experiencia: Profesor de arte - IEP Santa Rosa de las Américas, Los Olivos (enero-febrero 2015); Profesor de arte - Centro de Educación Especial Fantasías Educativas (agosto 2018-diciembre 2019); Profesor de Arte y Cultura - CEBA San Antonio (febrero-diciembre 2020 y marzo 2021-actualidad); taller propio de réplicas de pinturas al óleo y acrílico y clases particulares (2026-actualidad); Profesor de Historia del Arte - Taller de Arte Musart; Profesor de Artes Plásticas - Colegio Liceo Santo Domingo.',
                'Formación: Bachiller en Artes Plásticas y Visuales - Pintura, Escuela Nacional Autónoma de Bellas Artes del Perú - UNABAP (2015); Operador de Microcomputadoras - Business Comp (2005-2007); Diseño y Gestión de Marcas - Zegel (2024-2025); Lengua de Señas - Sise (2025).',
                'Formación adicional: Taller de Introducción al Psicoanálisis (UNMSM, 2014), Seminario de Arte Popular Peruano (UNMSM, 2014) y Taller de Conceptos e Interpretaciones Artísticas (UNMSM, 2014). Exposiciones de arte contemporáneo (2014-2017), incluyendo la Embajada del Perú en la India.',
                'Competencias informáticas: Microsoft Office, Google Drive, Google Meet y Zoom, Canva, Adobe Illustrator y Adobe Photoshop.',
                'Datos personales: nacido el 13/09/1989 en Lima, residente en Los Olivos.',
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
