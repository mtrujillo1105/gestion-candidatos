<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LuisSanchezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Luis_Sanchez_Melendez.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Teatro')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P062'], [
            'codigo' => 'P062',
            'nombres' => 'Luis',
            'apellidos' => 'Sanchez Melendez',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'sanchez.3300@hotmail.com',
            'telefono' => '944828855',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente en Educación Artística. Licenciado en Educación Artística por la Universidad Nacional de Educación Enrique Guzmán y Valle.',
                'Experiencia: I.E.P. Virgo Potens (2022) - Dibujo, Manualidades, Teatro y Oratoria (primaria y secundaria); I.E.P. Aurelio Miroquesada (2023-2025) - Arte y Educación Física en primaria y secundaria, teatro/dibujo/pintura/oratoria, auxiliar educativo; talleres vacacionales 2024/2025 de Teatro, Dibujo, Pintura y Oratoria.',
                'Formación complementaria: Clown (PerúClown, 2025); Participación Protagónica Adolescente (PerúEduca/MINEDU, 2025); Educación Inclusiva para atender la Diversidad (PerúEduca/MINEDU, 2025); Taller de Oratoria - Cámara Latinoamericana de Oradores (2025).',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
