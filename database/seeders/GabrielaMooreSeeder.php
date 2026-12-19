<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GabrielaMooreSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Gabriela_Alejandra_Moore_Herrera.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Piano')
            ->value('id');

        $candidato = [
            'codigo' => 'P007',
            'nombres' => 'Gabriela Alejandra',
            'apellidos' => 'Moore Herrera',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'galemoore.h@gmail.com',
            'telefono' => '991721380',
            'telefono2' => null,
            'direccion' => 'Ricardo Treneman 158, Chorrillos, Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Música profesional y compositora instrumental, egresada de la carrera de Música de la UPC. Especializada en composición musical, con más de 5 años de experiencia en ejecución de piano y arreglos musicales.',
                'Competencias: composición musical, producción musical, ejecución en piano, arreglos musicales, enseñanza musical y dirección musical. Alto conocimiento en producción musical y tecnología de audio.',
                'Experiencia laboral: pianista y tecladista en la banda de blues fusión Ludopatía (2022 - actualidad), a cargo de arreglos de piano y composición grupal; profesora de piano en Music and Play (2025), enseñanza personalizada a niños de 4 a 10 años y preparación para ensambles; profesora de piano y entrenadora de banda en Warmi Rock Camp (2023-2025), con clases grupales para niñas y adolescentes de 8 a 16 años.',
                'Formación académica: egresada en Música de la Universidad Peruana de Ciencias Aplicadas - especialidad de Composición Estilística (2021-2025), con cursos de Producción Musical y Sound Design; egresada en Psicología de la Universidad Cayetano Heredia (2013-2020), con especialidad en Psicología Clínica y prácticas en DEMUNA.',
                'Idiomas: inglés y español. Referencias: Álvaro Balvín Benavides (+51 922 714 839, PCMSABAL@upc.edu.pe) y Sergio Flores Palomino (+51 999 260 971, sergio.flores@upc.pe).',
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
