<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BrunoFloresSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Bruno_Flores.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Canto')
            ->value('id');

        $candidato = [
            'codigo' => 'P021',
            'nombres' => 'Bruno',
            'apellidos' => 'Flores',
            'tipo_documento' => 'DNI',
            'numero_documento' => '45134667',
            'correo' => 'brunoflores3@gmail.com',
            'telefono' => '963759274',
            'telefono2' => null,
            'direccion' => 'Callao / La Perla',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de música y canto, con más de 10 años de experiencia en iniciación musical, canto y coral. Cuenta con referencias laborales de la ONG Sinfonía por el Perú de Juan Diego Flórez. Edad declarada en el CV: 38 años.',
                'Experiencia: profesor de música y canto en Sinfonía por el Perú (agosto 2022 - enero 2023), a cargo de iniciación musical, canto y coral, desarrollo de la discriminación auditiva y fortalecimiento de valores en los niños.',
                'Formación: estudios universitarios culminados en Universidad de Guadalajara, Jalisco (2019-2022), según el CV.',
                'Habilidades: respetuosidad, atracción de talento, canto, capacitación, docencia, organización, Microsoft Office, planillas y ventas. Idiomas: español nativo e inglés básico.',
                'Otros datos: carnet de conducir, vehículo propio, disponibilidad para viajar y para cambio de residencia. Se declara sin empleo actual.',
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
