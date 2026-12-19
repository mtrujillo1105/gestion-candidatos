<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CamilaNunezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Camila_Nunez_Garcia.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Dibujo y Pintura')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P084'], [
            'codigo' => 'P084',
            'nombres' => 'Camila Jimena',
            'apellidos' => 'Núñez García',
            'tipo_documento' => 'DNI',
            'numero_documento' => '72398094',
            'correo' => 'cami.anime04@gmail.com',
            'telefono' => '935821603',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de Educación Artística (UNABAP - Universidad Nacional Autónoma de Bellas Artes del Perú), 3er ciclo (desde 04/2025). Interés en experiencias laborales en el área artística/educativa.',
                'Experiencia: Auxiliar de Educación Inicial en Colegio COPRODELI San Miguel (oct-dic 2022), apoyo al docente y asistencia a alumnos de inicial.',
                'Conocimientos: marketing, diseño gráfico, dibujo técnico, Canva. Inglés intermedio en curso (ICPNA). Tercio superior (Colegio Bartolome Herrera).',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
