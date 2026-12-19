<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChristopherPuyenSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Christopher_Puyen_Rivera.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P055',
            'nombres' => 'Christopher Manuel',
            'apellidos' => 'Puyén Rivera',
            'tipo_documento' => 'DNI',
            'numero_documento' => '70365403',
            'correo' => 'christopherspeed7@gmail.com',
            'telefono' => '967852113',
            'telefono2' => null,
            'direccion' => 'Lima, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Artista plástico especializado en dibujo y pintura, egresado de la Escuela Nacional Superior Autónoma de Bellas Artes del Perú, con experiencia docente en inicial, primaria y secundaria, institutos y talleres extracurriculares.',
                'Experiencia: Docente de taller extracurricular de dibujo estilo manga - UPN (abril 2026-actualidad); Docente de Arte - I.E.P. San Patricio del Norte (febrero 2025-actualidad); Docente de Artes Plásticas y Visuales - IDAT (enero 2023-marzo 2026); Profesor de Arte y de Dibujo y Pintura en vacaciones útiles - Condominio La Alameda (2021-2022); expositor artístico en Maravillarte 2023, "El renacer del cóndor" (2021) y "Expo Virtual" de Rankana (2020); ilustrador de las novelas "El Taxista" (Universo de Letras) y "Coriland" (Austin Macauley).',
                'Formación: Pintura - Escuela Nacional Superior Autónoma de Bellas Artes del Perú (2008-2012); Educación Secundaria - IE CPEEI Nuestra Señora de Monserrat (2002-2007); Educación Primaria - C.E.E.P. Tte. Crl. Alfredo Bonifaz (2001).',
                'Habilidades: dibujo técnico, anatomía, pintura, música, edición de video, Adobe Illustrator, Adobe Photoshop, Microsoft PowerPoint y Word. Idiomas: español nativo e inglés básico.',
                'Datos personales: DNI 70365403, 30 años, carnet de conducir, vehículo propio, disponibilidad para viajar y para cambio de residencia.',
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
