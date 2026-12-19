<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EmmanuelCarneroSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Emmanuel_Carnero_Chuquizuta.pdf';
        $idArea = DB::table('area')->where('nombre', 'Matematica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Pre-Universitaria')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P085'], [
            'codigo' => 'P085',
            'nombres' => 'Emmanuel Alejandro',
            'apellidos' => 'Carnero Chuquizuta',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'alejandroca1903@gmail.com',
            'telefono' => '907054578',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de 7mo ciclo de Ingeniería Mecatrónica (PUCP, 2024-actualidad). Interés en docencia preuniversitaria de matemáticas (aritmética y geometría), modalidad presencial.',
                'Experiencia: Profesor particular para estudiantes de 3ro a 5to de secundaria (2024-actualidad), planes personalizados y seguimiento académico; reforzamiento académico a universitarios de ciclos inferiores (2024-actualidad).',
                'Otros: ayudante de almacén en HPC High Precision Control (2025). Habilidades: Python, C. Idiomas: inglés B2, alemán A1.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
