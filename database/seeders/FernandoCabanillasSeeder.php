<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FernandoCabanillasSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Fernando_Cabanillas_Guelles.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P012',
            'nombres' => 'Fernando',
            'apellidos' => 'Cabanillas Guelles',
            'tipo_documento' => 'DNI',
            'numero_documento' => '42149296',
            'correo' => 'fer_cg1@hotmail.com',
            'telefono' => '981566680',
            'telefono2' => '947243000',
            'direccion' => 'Sector El Mirador Mz C Lt 1, Año Nuevo, Comas - Lima',
            'linkedin' => 'https://www.facebook.com/FCabanillas.musica',
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de música y músico profesional con más de 20 años de experiencia docente en colegios e instituciones educativas de Lima. Encargado de la plataforma virtual del colegio en su puesto actual.',
                'Experiencia laboral: profesor de música en AEACOP "Unión Los Olivos" (2014-actualidad), AEACOP "Jesús El Sembrador" (2013), IEP "San Pedro Nolasco" (2009-2015) e IEPPJ "Hideyo Noguchi" (2007-2014); asesor del elenco de música de ESAC "Todas las Sangres" (2006-2008). Ganador del Festival Interescolar de Folklore de APJ siete años consecutivos (2007-2014).',
                'Formación: músico profesional en ESFAP Teodoro Valcárcel Caballero (2021-actualidad, ingresó en primer puesto); diplomado "Educación por el Arte" en la Universidad Nacional Mayor de San Marcos (2018); "Musicología y Ritmos Sonoros" en UNE Enrique Guzmán y Valle - La Cantuta (2017); Educación Primaria en ISPP Horacio Urteaga (2009-2013); Educación Artística - Música en ENSF José María Arguedas; y formación técnica en SENATI (2002-2004).',
                'Capacitaciones: Semana de Gestión Pedagógica (Adventist Academy - División Sudamericana), "E-class: usos y beneficios para mi clase" (ACES Educación) y "Educación basada en proyectos" (Politécnico de Colombia).',
                'Aficiones: computadoras, tecnología, artes marciales, dibujo y pintura. Referencias: Dra. Juana Miyashiro Vda. de Kanashiro (directora de IEPPJ "Hideyo Noguchi", 537-3926), Lic. José Rojas Larrea (director de ESACTP "Todas las Sangres", 993-483998) y Lic. Yenni Giovanna Buccallo Rivera (directora de IEP "San Pedro Nolasco", 992-753026).',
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
