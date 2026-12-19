<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MarcoFeijooSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Marco_Renato_Feijoo_Ciudad.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P013',
            'nombres' => 'Marco Renato',
            'apellidos' => 'Feijóo Ciudad',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'mrfeijoociudad@gmail.com',
            'telefono' => '991704246',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => 'https://www.instagram.com/marco.r.feijoo.ciudad/',
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Guitarrista, compositor y docente de música andina contemporánea. Bachiller en Arte y Cultura - Música (2023), con experiencia en enseñanza escolar y superior, ensambles profesionales, composición y arreglos musicales.',
                'Experiencia docente: docente de guitarra andina en la Escuela Nacional Superior de Folklore José María Arguedas (2025-actualidad); docente de música en Innova Schools (2013-2018), Colegio CRECER (2023-2024) y profesor de banda en Colegio Micaela Bastidas (2024); tallerista de música y violonchelo y director coral en CAFED / Gobierno Regional del Callao (2019-2022); docente de guitarra y bajo en Ministerio de Cultura - Orquesta en el Barrio (2023).',
                'Experiencia artística: guitarrista, arreglista y compositor del Ensamble de Instrumentos Tradicionales del Perú (2019), con presentaciones en el Gran Teatro Nacional; guitarrista del Conjunto Nacional de Folklore (2013-2015), Qhapaq Ñan Tukapakukuna (2020) y DanSa - Danzas y Sabores del Perú (2025-2026).',
                'Composiciones: "Pueblo, Árbol Madre", "Relatos a luz de vela", obras para ensamble andino y arreglo del tema "Combi" de Lucho Quequezana.',
                'Habilidades: guitarra, bajo eléctrico, instrumentos andinos, composición y arreglos, producción musical con Cubase. Masterclass de guitarra (2020) y Registro Nacional de Trabajadores de la Cultura.',
                'Redes sociales: Instagram @marco.r.feijoo.ciudad, TikTok @marena3fc, YouTube @marcor.feijoociudad2516 y Facebook marco.feijoociudad.',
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
