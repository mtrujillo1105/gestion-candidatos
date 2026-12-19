<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PamelaTorresSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Pamela_Torres_Torres.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Danzas')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P068'], [
            'codigo' => 'P068',
            'nombres' => 'Pamela Alejandra',
            'apellidos' => 'Torres Torres',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'pamelaalejandra2709@gmail.com',
            'telefono' => '929562314',
            'telefono2' => null,
            'direccion' => 'San Juan de Lurigancho, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Instructora de danzas peruanas (afroperuanas, marinera norteña y andinas) y docente de Arte y Cultura. También técnica en diseño gráfico y edición de video/audio.',
                'Experiencia docente: I.E.P. Santa Isabel (Surco, 2024-actualidad, arte y cultura primaria/secundaria y tutoría); Winner School Huachipa (2021-2023); Colegio Virgen de Chapi Santa Anita (2014-2021); Colegio Jean Leblanc SJL (2018-2019); Instituto Superior SENATI (2023-2024, gimnasia rítmica y baile moderno); entre otros colegios en SJL/Jesús María/Surco.',
                'Formación: Centro Folklórico del Magisterio "Alejandro Vivanco Guerra" (marinera norteña y danzas afroperuanas); Centro Universitario del Folklore UNMSM (promotora de danzas folklóricas, 2018-actualidad); I.S.P. Víctor Andrés Belaúnde (educación primaria y educación física, 2022-2023).',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
