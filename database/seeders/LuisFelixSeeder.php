<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LuisFelixSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Luis_Alvaro_Felix.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        DB::table('especialidad')->updateOrInsert(
            ['id_area' => $idAreaMusica, 'nombre' => 'Composición musical'],
            ['created_at' => now(), 'updated_at' => now()]
        );
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Composición musical')
            ->value('id');

        $candidato = [
            'codigo' => 'P017',
            'nombres' => 'Luis Alvaro',
            'apellidos' => 'Félix',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'luisalvaro.fg@gmail.com',
            'telefono' => '940283685',
            'telefono2' => null,
            'direccion' => 'Av. Cayetano Heredia 757, Jesús María',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Educador musical licenciado en música por la Facultad de Artes Escénicas de la PUCP, con más de 10 años dedicados a la enseñanza musical de niños y adolescentes en colegios y academias, y experiencia en dirección musical de ensambles juveniles.',
                'Experiencia docente: profesor de música en Colegio "Medalla de María" (2025) y Colegio "Nuestra Señora de la Reconciliación" (2023); profesor de talleres de música en Colegio "Althair" (2022-2025); director vocal de talleres y montajes de teatro musical en Escuela "K-Dass" (2024-2025); profesor de piano en Escuela de Música "Anthara" (2021-2022) y profesor de guitarra, piano y canto en Escuela "Perú Músicos" (2019-2022).',
                'Formación: Música - Composición musical en la Pontificia Universidad Católica del Perú (2013-2019); inglés norteamericano en ICPNA (2009-2014); Conferencia Regional Latinoamericana de Educación Musical de ISME (2015); proyecto "Jugando con la música", pedagogía musical para niños pequeños (2018); diplomado virtual en Creación y Dirección Teatral de INATEM (2020).',
                'Habilidades: dominio de canto, piano, guitarra, bajo y percusión; arreglista musical y transcripción de canciones a partituras; control del orden y disciplina en el salón; proactividad, compromiso y capacidad de comprensión y tolerancia.',
                'Redes sociales mencionadas en el CV: Luis Alvaro Compositor, Luisalvaro.composer y Luis Alvaro Félix.',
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
