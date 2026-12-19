<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrabajoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $filas = [
            ['Se busca Profesor de Musica', 1, '1+ years', '2025-02-01', '2025-03-30', 'active'],
        ];

        foreach ($filas as $indice => $fila) {
            [$titulo, $idArea, $experiencia, $publicacion, $cierre, $estado] = $fila;

            DB::table('trabajos')->updateOrInsert(
                ['codigo' => sprintf('T%03d', $indice + 1)],
                [
                    'titulo' => $titulo,
                    'descripcion' => "{$titulo} con {$experiencia} de experiencia para incorporarse al equipo.",
                    'id_area' => $idArea,
                    'experiencia_minima' => $experiencia,
                    'vacantes' => 2,
                    'fecha_publicacion' => $publicacion,
                    'fecha_cierre' => $cierre,
                    'estado' => $estado,
                    'ubicacion' => 'Lima, Perú',
                    'requisitos' => "Experiencia mínima de {$experiencia}.",
                    'beneficios' => 'Flexibilidad horaria y capacitación continua.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
