<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class WilliamOriaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/William_Oria_Rodriguez.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P011',
            'nombres' => 'William',
            'apellidos' => 'Oria Rodriguez',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'williamoriarodriguez@gmail.com',
            'telefono' => '977459734',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => 'https://www.linkedin.com/in/williamor23',
            'fecha_nacimiento' => '2000-11-23',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Productor musical, docente de producción musical, cantante y guitarrista. Perfil líder, creativo, emprendedor y con capacidad para trabajar bajo presión y en equipo.',
                'Formación académica: pregrado en Producción y Tecnología Musical en la Pontificia Universidad Católica del Perú (2021-2026) y estudios de Ingeniería Mecatrónica en la misma universidad (2019-2021). Certificaciones en producción de audio, afinación de baterías, mezcla, grabación, diseño gráfico, edición de video e inglés avanzado.',
                'Experiencia laboral: docente de producción musical en PMA Escuela de Música; productor audiovisual en Corporación Omega Life (2025-2026); practicante de producción musical en Escuela de Arte ADAGIO (2025) y de educación musical en I.E. Fe y Alegría 34 (2025); productor y docente en WOR Studio / WOR Studios (2021-actualidad); director del coro Fidelis (2024-actualidad).',
                'Experiencia adicional: percusionista principal y asistente de producción en Bandas PUCP (2022-2024), asistente de sonido en Sinfonía por el Perú (2025) y en la Orquesta de Vientos de Lima (2024), cantante en el Coro Paz en Jesús y docente de matemáticas (2019). Red social profesional: @worstudio.pe.',
                'Habilidades: sonido en vivo, DAW (Reaper, Pro Tools, Ableton Live, Logic), docencia musical, guitarra, bajo, batería, piano, charango y percusión. Idiomas: español e inglés avanzado (FCE - Cambridge).',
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
