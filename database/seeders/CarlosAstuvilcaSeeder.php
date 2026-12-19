<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CarlosAstuvilcaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Carlos_Astuvilca_Masias.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Ajedrez')
            ->value('id');

        $candidato = [
            'codigo' => 'P046',
            'nombres' => 'Carlos Edward',
            'apellidos' => 'Astuvilca Masías',
            'tipo_documento' => 'DNI',
            'numero_documento' => '10623867',
            'correo' => 'pichocho3723@gmail.com',
            'telefono' => '916021999',
            'telefono2' => null,
            'direccion' => 'Av. Perú 2860',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Entrenador Nacional de Ajedrez con amplia trayectoria en la identificación y formación de talentos orientados al alto rendimiento, con experiencia en instituciones educativas, clubes y federaciones.',
                'Experiencia: Docente de Ajedrez - C.E.P. La Inmaculada Concepción (marzo 2025-actualidad); Entrenador de Ajedrez - I.E.P. Rebaza Acosta de Los Jazmines (marzo 2019-actualidad); Entrenador de Ajedrez - I.E.P. Nuestra Señora de la Merced (julio-diciembre 2025); Profesor de Ajedrez - Centro Metropolitano de Ajedrez (julio 2024-actualidad); Docente de Ajedrez - Federación Deportiva Peruana de Ajedrez (enero 2021-diciembre 2024); Entrenador de Ajedrez - Municipalidad de Lima (julio 2021-2024); Profesor de Ajedrez - I.E.P. Javier Pérez de Cuéllar (marzo 2015-diciembre 2019); Docente del ciclo de verano de ajedrez - Legado F.D.P.A. (enero-febrero 2023).',
                'Formación: Licenciatura en Pedagogía - Universidad UTEL (junio 2025-actualidad); Entrenador Nacional de Alto Nivel - Federación Deportiva Peruana de Ajedrez (julio 2024); Egresado en Administración - María Araoz Pinto (2010); curso técnico en Computación e Informática (96 horas); curso Swiss Manager - FIDE.',
                'Logros: condujo a su alumno al título de Campeón Nacional Sub-7 Impar (7 de junio de 2025); 3er lugar en el Campeonato Panamericano y posiciones destacadas en competencias de alto nivel.',
                'Enfoque: preparación técnica, táctica y estratégica integrada con el fortalecimiento de habilidades cognitivas y socioemocionales. Habilidades: profesionalismo, responsabilidad, comunicación efectiva y gestión de sílabos y programas de entrenamiento.',
                'Datos personales: DNI 10623867, RUC 10106238672, 48 años, estado civil casado.',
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
