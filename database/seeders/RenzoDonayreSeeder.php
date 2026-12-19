<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RenzoDonayreSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Renzo_Donayre_Astete.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P003',
            'nombres' => 'Renzo',
            'apellidos' => 'Donayre Astete',
            'tipo_documento' => 'DNI',
            'numero_documento' => '73508616',
            'correo' => 'Rnzo.artist@gmail.com',
            'telefono' => '955573225',
            'telefono2' => null,
            'direccion' => 'Calle los zafiros #126 Urb. San Eulogio (4to piso) - Comas',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesional disciplinado, puntual y resiliente; arreglista, compositor y productor musical autodidacta, con experiencia docente dirigida a niños y jóvenes.',
                'Licenciado en Música por la Universidad Peruana de Ciencias Aplicadas (UPC), 14 de enero de 2026. Diploma UPC28264_T, resolución rectoral 010-26.',
                'Experiencia: asistente de dirección y arreglista musical en la Organización Filarmónica Infantil e Infanto-Juvenil (2021-2022) y en la Orquesta Filarmónica Infantil de Surco (2023-2024): logística y técnica de ensayos y conciertos, arreglos orquestales (polka, rock, balada, festejo) y apoyo docente.',
                'Habilidades: Sibelius, MuseScore, creación de arreglos en distintos estilos, enseñanza a niños y adolescentes y herramientas Office. Idiomas: castellano nativo e inglés nivel intermedio.',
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
