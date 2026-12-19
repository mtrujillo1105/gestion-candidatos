<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SegundoCruzSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Segundo_Cruz_Cabrales_Cornejo.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        DB::table('especialidad')->updateOrInsert(
            ['id_area' => $idAreaMusica, 'nombre' => 'Saxofón'],
            ['created_at' => now(), 'updated_at' => now()]
        );
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Saxofón')
            ->value('id');

        $candidato = [
            'codigo' => 'P019',
            'nombres' => 'Segundo Cruz',
            'apellidos' => 'Cabrales Cornejo',
            'tipo_documento' => 'DNI',
            'numero_documento' => '74036731',
            'correo' => 'segundocabralessaxperu@gmail.com',
            'telefono' => '915224083',
            'telefono2' => '933597567',
            'direccion' => 'Urb. Rosedal de Naranjal Mz. C Lote 06, San Martín de Porres',
            'linkedin' => null,
            'fecha_nacimiento' => '1997-08-05',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de música y saxofonista, con formación en composición y docencia. Dispuesto a aportar sus habilidades y experiencia en institutos, escuelas y centros culturales de música. RUC: 10740367311. Estado civil: soltero.',
                'Formación: primaria en I.E. Carlos Cueto Fernandini N° 3087 (2007-2012) y secundaria en France la Sorbona (2013-2016); preparación en composición, saxofón y docencia en la Universidad Nacional de Folklore José María Arguedas.',
                'Cursos y diplomados: X Curso Internacional de Saxofón (2020), Diplomado en Perú Sax (2020), Teoría de la Música en Pro Bandas (2021), Técnica y Fenomenología de la Música (2021), Congreso Internacional de Directores de Banda en Costa Rica (2021), edición de partituras en Sibelius (2021), Festival de Arreglos Musicales (2021), análisis de la Quinta Sinfonía de Beethoven (2021), Diplomado en Dirección Musical de Banda Tradicional Peruana (2021), concursos para bandas (2023), IV Encuentro Latinoamericano de Profesores de Música y Directores de Banda (2024) y Pedagogía para Banda de Música del Ministerio de Cultura (2024).',
                'Experiencia musical: percusión y saxofón alto en La Voz de Celendín (2008-2019), Bolognesi de Chiquian (2013-2019), Show Melodía de Lahuaytambo (2016-2019), Banda Orquesta Virgen de la Luz / Ciudad de Eten (2023-actualidad), Banda Orquesta Señor Misericordia de Pucalá (2019-2025) y Banda Orquesta Señor de Cautivo de Pucalá (2022-2025); también percusión en Armonía Motupana y Virgen de Fátima.',
                'Experiencia docente: profesor de música en OMAPED - Subgerencia de Servicios Sociales de San Martín de Porres (2023-2025). Manejo de Finale, Sibelius, MuseScore, Dorico, Make Music, Word, PowerPoint y Excel. Referencias disponibles en el CV. Disponibilidad inmediata.',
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
