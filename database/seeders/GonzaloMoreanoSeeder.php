<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GonzaloMoreanoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Gonzalo_Moreano_Vargas.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P037',
            'nombres' => 'Gonzalo Miguel',
            'apellidos' => 'Moreano Vargas',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'gmvtranslang@hotmail.com',
            'telefono' => '960361749',
            'telefono2' => null,
            'direccion' => 'Av. Defensores de Lima 487, San Juan de Miraflores, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Traductor e Intérprete / Estudiante de Educación en Idiomas. Proactivo con comunicación efectiva y capacidad para trabajar en equipo.',
                'Formación: Universidad Peruana de Ciencias Aplicadas - Traducción e Interpretación (2021); Cibertec - Bachiller técnico en Traducción e Interpretación (marzo 2022-diciembre 2024); Universidad Ricardo Palma - Programa de Metodología en la Enseñanza del Idioma; Universidad Peruana de Ciencias Aplicadas - Programa de Educación en Idiomas (2024-presente).',
                'Habilidades: Proactivo, comunicación efectiva, trabajo en equipo, habilidades blandas, manejo básico de Trados (herramienta de traducción asistida por máquina).',
                'Idiomas: inglés (fluidez); francés (fluidez); español (nativo). Dirección: Av. Defensores de Lima 487, San Juan de Miraflores, Lima.',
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
