<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ManuelUrbinaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Manuel_Urbina_Calvo.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P002',
            'nombres' => 'Manuel Angel',
            'apellidos' => 'Urbina Calvo',
            'tipo_documento' => 'DNI',
            'numero_documento' => '41745796',
            'correo' => 'manuelurbinacalvo@gmail.com',
            'telefono' => '931582489',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente Bachiller en Educación Artística, Arte y Cultura (registrado en SUNEDU), especialidad Música. Actualmente cursa la Maestría en Educación en la Universidad César Vallejo (2026).',
                'Más de 20 años de experiencia como productor musical, compositor, arreglista, director de ensamble y de coro, artista profesional y docente; difunde la música peruana en vertientes tradicional, rock británico, experimental, electrónica y fusión.',
                'Ganador de la 7ma edición del Premio Ibermúsicas de creación de canción 2020 como director musical de Wayanay; distinciones del Instituto Nacional de Cultura, llave de la ciudad de Huancayo y reconocimiento del Congreso de la República (2016).',
                'Experiencia docente: Universidad Nacional Superior de Folklore José María Arguedas, Innova Schools (2020-2026), I.E. N° 5001 Luisa de Sabogal, UNMSM, Escuela Nacional Superior de Folklore y colegios de Lima y Callao.',
                'Trayectoria artística: Wayanay, Ethnic Experiment Project, The Voiders, Boa Boa, Ensamble del Ande, Los Jaukas y Estudiantina Amancaes.',
                'Herramientas: PC y Mac, Google Classroom, Kahoot, Quizizz, Mentimeter, Wordwall, MS Office, Adobe Photoshop/Premier/Illustrator/After Effects, Pure Data y Finale. Inglés: escritura y conversación.',
                'Referencias profesionales: Cateryn Grace Mendoza Rivera, Luis Fernando Prudencio y Omar Ponce Valdivia.',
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
