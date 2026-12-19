<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ThaliaMuguerzaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Thalia_Muguerza_Diaz.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P077'], [
            'codigo' => 'P077',
            'nombres' => 'Thalía Milagros',
            'apellidos' => 'Muguerza Díaz',
            'tipo_documento' => 'DNI',
            'numero_documento' => '72226723',
            'correo' => 'thalitammd@gmail.com',
            'telefono' => '992410818',
            'telefono2' => null,
            'direccion' => 'Calle 6 Mz C Lote 18 Urb. Palmas Reales, Los Olivos, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés. Bachiller en Educación: Especialidad Inglés (UNFV, 2015-2020). Estudios de inglés en ICPNA (básico, intermedio y avanzado, 2010-2014).',
                'Certificaciones/cursos: Cambridge B2 First Certificate (mar 2025); Technology, Artificial Intelligence and Digital Materials in ELT (UNMSM-Británico, 2026); Principles of Testing and Assessment (Británico, 2021); Using Technology in the Classroom (Británico, 2021); Methodology for English Teachers (ICPNA, 2013-2014).',
                'Experiencia: refuerzo en inglés para primaria (jul-dic 2025); refuerzo académico en exámenes finales para secundaria (2023-2024); clases particulares y virtuales a alumnos de primaria y secundaria.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
