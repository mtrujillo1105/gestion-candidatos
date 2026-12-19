<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HenrriQuinoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Henrri_Quino_Huerta.pdf';
        $idArea = DB::table('area')->where('nombre', 'Matematica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Secundaria')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P067'], [
            'codigo' => 'P067',
            'nombres' => 'Henrri Wilmer',
            'apellidos' => 'Quino Huerta',
            'tipo_documento' => 'DNI',
            'numero_documento' => '73638903',
            'correo' => 'henrriquino98@gmail.com',
            'telefono' => '922668197',
            'telefono2' => null,
            'direccion' => 'San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de Matemática (Aritmética, Geometría y Álgebra) para nivel primaria y secundaria.',
                'Experiencia: Docente de Geometría nivel secundaria en I.E. Colegio Europeo del Perú (mar 2025-actualidad); Docente de Aritmética y Geometría nivel secundaria en I.E. Colegio Europeo del Perú (mar-dic 2024); Polidocencia 5to-6to primaria y Geometría/Álgebra secundaria en IEP La Recoleta de los Olivos (mar-dic 2023).',
                'Formación: Universidad Nacional Mayor de San Marcos (universitario culminado, 2017-2022); Maestría en IMCA-UNI (en curso, desde 2025). Inglés intermedio.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
