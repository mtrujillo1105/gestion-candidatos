<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AndyRamosSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Andy_Elvis_Ramos_Maque.pdf';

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
            'codigo' => 'P022',
            'nombres' => 'Andy Elvis',
            'apellidos' => 'Ramos Maque',
            'tipo_documento' => 'DNI',
            'numero_documento' => '72737912',
            'correo' => 'andyelvis1994@gmail.com',
            'telefono' => '906716434',
            'telefono2' => null,
            'direccion' => 'Jr. Darío Valdizán 169, San Martín de Porres, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '1994-03-28',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Músico con objetivo profesional enfocado en la interpretación, creación, producción y/o enseñanza musical. Licenciado en Composición con formación avanzada en violoncello y experiencia como docente, arreglista, copista y coordinador musical.',
                'Formación: licenciatura en Composición en la Universidad Nacional de Música (2020-2025); Interpretación Instrumental en Violoncello, nivel superior (2016-2017) y post escolar (2013-2015), en el Conservatorio Nacional de Música; curso de Dirección de Orquesta "Igor Markevitch".',
                'Experiencia 2024-2025: profesor de música en Academia "Acorde" (piano, coro, violín, violoncello, guitarra, charango, guitarra eléctrica y bajo eléctrico); arreglista y compositor por encargo; copista, arreglista, coordinador musical e intérprete de charango y cello en CIMA 2025 (Córdoba, Argentina); compositor por encargo para dúo de chelos en el festival SINAPSIS, con estreno en el Teatro Segura.',
                'Experiencia 2013-2023: docente en Academia "Acorde" y Estudio Musical "Do-Re-Mi" de Puno; instructor de música en I.E. "San Pío X" (Los Olivos) e I.E. "Jedima" (Puente Piedra); director de la Estudiantina Unificada en el Concurso de Pandillas Puneñas (2020); chelista invitado en cuartetos y orquesta sinfónica del Conservatorio Regional "Luis Duncker Lavalle" (2021); violoncellista en la Orquesta Sinfónica y Barroca del Conservatorio Nacional de Música (2013-2016) y en la Orquesta Sinfónica Juvenil "Orquestando".',
                'Participación en espacios de formación y difusión: Festival SINAPSIS VII, Escultura Sonora con Dr. Jaime Oliver, taller de composición contemporánea con instrumentos autóctonos, clases maestras de Vincent Trollet en Festival "Experimenta", Bienales de Violoncello (2013 y 2015) y Encuentro de Orquestas Sinfónicas del Altiplano (2017). Software musical: Finale, Sibelius, Pure Data y Cubase.',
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
