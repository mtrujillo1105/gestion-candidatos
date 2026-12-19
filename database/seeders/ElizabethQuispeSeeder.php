<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ElizabethQuispeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Elizabeth_Quispe_Palacios.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Dibujo y Pintura')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P087'], [
            'codigo' => 'P087',
            'nombres' => 'Elizabeth Flor',
            'apellidos' => 'Quispe Palacios',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'elizabethflor.q@gmail.com',
            'telefono' => '976543159',
            'telefono2' => null,
            'direccion' => 'José P. Z. y Monel 1959, Lince, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Artista visual y docente de Arte y Cultura / Artes Plásticas. Bachiller en Artes Plásticas y Visuales, especialidad Pintura (UNABAP, 2015-2022).',
                'Experiencia: Docente de Artes Plásticas en Paradise International College, La Molina (mar 2025-dic 2026); Museo de Arte de Lima (MALI) - Innova Schools (ene-feb 2025); I.E.P. Villanova, San Miguel (feb-dic 2024); MALI (ene-feb 2023); Centro Español del Perú (ene 2019-feb 2024).',
                'Conocimientos: dibujo artístico y anatómico, pintura y técnicas mixtas, acuarela y teoría del color, composición y lenguaje visual, historia y apreciación del arte. Herramientas: Procreate e ilustración digital.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
