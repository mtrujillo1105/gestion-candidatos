<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FernandoTrejoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Fernando_Trejo_Robles.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Danzas')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P070'], [
            'codigo' => 'P070',
            'nombres' => 'Fernando Gabriel',
            'apellidos' => 'Trejo Robles',
            'tipo_documento' => 'DNI',
            'numero_documento' => '70416595',
            'correo' => 'fernandotrejorobles21@gmail.com',
            'telefono' => '991459640',
            'telefono2' => null,
            'direccion' => 'Jirón Lima 336, Comas, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de Arte y Cultura / Danzas folklóricas. Bachiller en Educación Artística, especialidad Folklore mención Danza (Escuela Nacional Superior de Folklore José María Arguedas, egresado 2025-II).',
                'Experiencia: Docente de Arte y Cultura en I.E. Melitón Carbajal, I.E. Mercedes Cabello de Carbonera y Escuela de Aplicación Monterrico (desde 2021). Dirección y preparación coreográfica de elencos y comparsas (Identidad Perú y La Marina); encargado de elenco de danza I.E. Pública "Luis Carranza" Ayacucho (2023-2025).',
                'Capacitación: Taller de especialización en marinera limeña "La jarana se baila así" (UNF José María Arguedas, 2025). Fortalezas: montaje escénico, zapateo, coordinación rítmica, identidad cultural y trabajo con grupos numerosos.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
