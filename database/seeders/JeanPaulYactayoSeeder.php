<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JeanPaulYactayoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jean_Paul_Yactayo_Santa_Cruz.pdf';
        $idArea = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Educación musical')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P073'], [
            'codigo' => 'P073',
            'nombres' => 'Jean Paul',
            'apellidos' => 'Yactayo Santa Cruz',
            'tipo_documento' => 'DNI',
            'numero_documento' => '44598483',
            'correo' => 'jeanpaulsantacruz23@gmail.com',
            'telefono' => '961818845',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de música, educador y director musical con más de 15 años de experiencia (inicial, primaria, secundaria y superior). Especializado en guitarra, bajo y percusión; formación y dirección de agrupaciones musicales escolares e institucionales.',
                'Experiencia: Docente y Director Musical del Conjunto de Folklore de San Fernando - COFSAF (UNMSM, 2016-actualidad); Profesor de Educación Artística en Colegio Parroquial Nuestra Señora de la Paz (2007-2016); profesor de música en I.E. Nuestra Señora de Cocharcas y I.E. Bertrand Russell.',
                'Formación: Educación Artística - Universidad de Folklore José María Arguedas (2012-2025, egresado/bachiller en trámite); Diseño Publicitario (IS Metropolitano); Alta Cocina. Productor musical (JP Producciones Musicales). Reconocimientos: 7 veces ganador Festival Interfacultades UNMSM con COFSAF; premios Concurso de Música Nueva Acrópolis.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
