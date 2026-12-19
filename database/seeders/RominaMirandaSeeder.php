<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RominaMirandaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Romina_Antuane_Miranda_Rios.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Danzas')
            ->value('id');

        $candidato = [
            'codigo' => 'P043',
            'nombres' => 'Romina Antuane',
            'apellidos' => 'Miranda Rios',
            'tipo_documento' => 'DNI',
            'numero_documento' => '74215891',
            'correo' => 'romina26a@hotmail.com',
            'telefono' => '986243209',
            'telefono2' => null,
            'direccion' => 'José Bartoli 107, Urb. Pacífico, San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de Arte y Cultura mención Danza, con 9 años de experiencia en aula y dictando talleres de arte y danza para niños y adolescentes, incluyendo poblaciones vulnerables. Formación en danza folclórica, urbana, moderna y contemporánea.',
                'Experiencia: Trilce Colegios - Sede Tomás Valle (2023-2025, danzas folclóricas y arte); IEP Santa Mónica College (2023, suplente de danzas folclóricas); Pamer Colegios - Sede Razzuri Barranco (2023); IEP Milagros de Dios (2019-2021, arte y cultura, teatro y danza); IEP San Juan Bautista (2017-2022, danzas folclóricas y arte); Consorcio Educativo School Sagrado Corazón - Naciones Unidas (2015-2016, danza y teatro improvisación).',
                'Formación: Programa de Formación Integral en Danza, Arte y Desarrollo Personal - Asociación Cultural D1 (2013-2016); Teatro Integral e Improvisación Teatral - Museo de Arte de Lima (2013-2018); Escuela de Baile D1 (2010-2016); danza contemporánea en EBAC; folklore, marinera norteña y caporales en Asociación Cultural Musoq Wiñay.',
                'Habilidades: danza folclórica, urbana, moderna y contemporánea; artes plásticas (dibujo, pintura, escultura y proyectos con material reciclable); manejo de grupo en los tres niveles educativos y altas habilidades comunicativas.',
                'Voluntariado: staff de profesores del Proyecto Milagros (2016-2023) y talleres de verano en Escuela D1 y Colegio San Juan Bautista.',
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
