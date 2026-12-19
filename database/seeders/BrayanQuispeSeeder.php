<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BrayanQuispeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Brayan_Quispe_Alejos.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Danzas')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P071'], [
            'codigo' => 'P071',
            'nombres' => 'Brayan Alonso Jesus',
            'apellidos' => 'Quispe Alejos',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'alonso.q.alejos@gmail.com',
            'telefono' => '943797865',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de folklore mención danza / arte y cultura. Estudiante VII ciclo - Universidad Nacional de Folklore José María Arguedas. Pasión por difusión de cultura peruana y formación de identidad cultural en estudiantes.',
                'Experiencia: Docente de Arte y Cultura I.E.P. Albert Einstein (2026); Auxiliar de secundaria I.E.P. Santa Elena (2026); Profesor de danza I.E. 2026 y I.E. Los Jazmines de Naranjal (2025); Tutor académico Academia AULA 20 (2025); Jurado de danzas folklóricas (UNI - CAM Pablo Bermúdez, 2025); dirección de grupo de danzas folklóricas Wiñay Manta Perú y trabajos docentes en varias I.E. (2012-2023).',
                'Formación complementaria: Capacitación y Actualización Docente Arte y Cultura (UNE La Cantuta); Diplomado en Tutoría y orientación educativa (CESAP San Marcos); Auxiliar en Educación Secundaria (Asesoría Educativa San Carlos); Psicología Educativa (FOCUS, 2025); capacitaciones en danzas contemporáneas PUCP y trata de personas/MIMP.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
