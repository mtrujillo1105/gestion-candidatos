<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HansBermudezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Hans_Bermudez_Ascencio.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Danzas')
            ->value('id');

        $candidato = [
            'codigo' => 'P040',
            'nombres' => 'Hans',
            'apellidos' => 'Bermúdez Ascencio',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'hans_geminis@hotmail.com',
            'telefono' => '957285872',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de danzas folclóricas con más de 20 años de experiencia en instituciones educativas públicas y privadas de Lima y Callao, en los niveles inicial, primaria y secundaria, además de institutos, universidades y agrupaciones folclóricas.',
                'Formación: Pre-grado en Arte mención Danza - Escuela Nacional Superior de Folklore José María Arguedas (2019-2021, 2024-actualidad); Pre-grado en Profesor de Arte especialidad Danza - Escuela Superior de Formación Artística Theodoro Valcárcel Caballero (2014-2016); estudios de Administración de Empresas - Universidad Católica Sedes Sapientiae (2009-2012); egresado técnico en Administración de Empresas - I.S.T. El Buen Pastor (2005-2008).',
                'Experiencia: Colegio Jean Piaget - Comas (2024-2025, Arte y Cultura); Grupo Educativo Star Talent Perú School (2025); Municipalidad de Los Olivos y CEPART Carabayllo (2025, talleres de danza peruana); Colegio Santísimo Corazón de Jesús - Puente Piedra (2023-2024); Colegio Matemático Pascual Saco (2013-2017, 2019-2020 y 2024); Colegio San Marcelo (2012-2013); Colegio San Miguel Arcángel (2008-2010), entre otros.',
                'Trayectoria artística: jurado de danza en diversas instituciones educativas (2013-2023), director artístico de la Asociación de Residentes Centro Cultural Apurímac (2009-2010) y socio de la misma asociación. Certificaciones anuales en actualización de danzas folclóricas (2005-2025).',
                'Habilidades: Word y Excel básico, inglés básico. Disponibilidad inmediata.',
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
