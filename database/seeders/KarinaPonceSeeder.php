<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KarinaPonceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Karina_Ponce.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P049',
            'nombres' => 'Karina',
            'apellidos' => 'Ponce',
            'tipo_documento' => 'DNI',
            'numero_documento' => '74811458',
            'correo' => 'karinaponce1998@gmail.com',
            'telefono' => '914475148',
            'telefono2' => null,
            'direccion' => 'Lima, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Artista plástica y docente de arte y cultura con experiencia en colegios privados, bilingües y programas de preparación para Bellas Artes; especialista en dibujo, pintura, grabado e historia del arte.',
                'Experiencia: Docente de Artes Plásticas - Berkeley School (septiembre 2025-actualidad); Docente de arte - British International School; Coordinadora académica - Vincent Estudio de Arte (marzo 2025-actualidad); Docente de Artes Plásticas - C.E.P. San José Hermanos Maristas (agosto 2024-actualidad); Docente de Arte y Cultura - I.E. Científico Mi Perú (febrero-mayo 2024); Profesor de Arte - I.E.P. Friederich Gauss; docente de Arte y Cultura de 3.° de primaria a 5.° de secundaria (agosto-diciembre 2022).',
                'Formación: estudios universitarios culminados en la Escuela Nacional Superior Autónoma de Bellas Artes (ENSABAP); estudios técnicos en ICPNA (2019-2023); formación artística complementaria (2013-2017 y 2016-2023).',
                'Habilidades: Microsoft Word, Canva, fotografía creativa, serigrafía, técnicas de pintura, diseño de logotipos, dibujo a mano alzada, dibujo artístico y grabado. Idiomas: inglés avanzado y español nativo.',
                'Datos personales: DNI 74811458, 28 años, carnet de conducir, vehículo propio, disponibilidad para viajar y para cambio de residencia.',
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
