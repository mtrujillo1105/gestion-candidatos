<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LuzMariaCastilloSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Luz_Maria_Castillo_Diaz.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Danzas')
            ->value('id');

        $candidato = [
            'codigo' => 'P041',
            'nombres' => 'Luz María',
            'apellidos' => 'Castillo Díaz',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'Lucecitadanza@gmail.com',
            'telefono' => '992584080',
            'telefono2' => null,
            'direccion' => 'José Álvarez Calderón 113 dpto. 504',
            'linkedin' => null,
            'fecha_nacimiento' => '1976-08-25',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de danzas y teatro con más de 25 años de experiencia en educación inicial, primaria y secundaria, incluyendo trabajo con niños con habilidades diferentes, y con experiencia en dirección y producción artística.',
                'Experiencia: Colegio Peruano Chino Juan XXIII (2000-2016, profesora de teatro y producción de eventos artísticos); Universidad San Martín de Porres (2011-actualidad, profesora de danzas en las carreras de Obstetricia y Enfermería); Colegio Cristo Rey - Pueblo Libre (2008-actualidad, coordinadora de actividades y profesora de danzas y teatro).',
                'Formación: Licenciada en Enfermería - Universidad Nacional Mayor de San Marcos (1994-1999); Profesora de Arte, especialidad Folklore mención Danza - Escuela Nacional Superior de Folklore José María Arguedas (2000-2004); Magíster en Gestión e Innovación Educativa - EUCIM (2022-2023).',
                'Habilidades: liderazgo, creación de textos, coreografías y dramatizaciones, dirección y producción artística, potenciación de habilidades comunicativas, sociales y creativas, y educación a niños con habilidades diferentes.',
                'Datos personales: nacida el 25/08/1976 en Huacho, Perú.',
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
