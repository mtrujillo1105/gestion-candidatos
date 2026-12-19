<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AlvaroChalaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Alvaro_Chala_Estrada.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Teatro')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P060'], [
            'codigo' => 'P060',
            'nombres' => 'Álvaro Jesús',
            'apellidos' => 'Chala Estrada',
            'tipo_documento' => 'DNI',
            'numero_documento' => '72914142',
            'correo' => 'alvarochalae@gmail.com',
            'telefono' => '980751836',
            'telefono2' => null,
            'direccion' => 'Av. Amancaes 547, Independencia, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '1995-12-24',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Actor profesional egresado de la Escuela Nacional Superior de Arte Dramático (especialidad Actuación) y profesor de artes escénicas con 10 años de experiencia. Docente de teatro y clown en Teatro Universitario de San Marcos (2015-2022), Escuela de Arte Corriente Alterna e Innova School (2023-actualidad).',
                'Trabajo social/artístico: ONG Cambiando Vidas Perú, proyecto "Libertad entre muros" (2017-2021) en centros juveniles de Lima, Arequipa, Piura y Cusco; coordinador del proyecto (2020-2021). Profesor de teatro y clown en ONG AEDUCARNOS (Conchucos, Ancash, 2017).',
                'Gestión cultural y dirección: asistente de gestión cultural CCSM-TUSM (2015-2016); director de obras (Defectos, X-NO, Dos para el camino, Los hombres mueren y no son felices). Reconocimientos: director joven seleccionado FESTIVAL INTERNACIONAL DE TEATRO UNIVERSITARIO PUCE 2019 (Ecuador); VI FETUCH 2019; mérito destacado FESTIVAL INTERNACIONAL DE TEATRO UNSA 2019 (Arequipa). Inglés básico-intermedio.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
