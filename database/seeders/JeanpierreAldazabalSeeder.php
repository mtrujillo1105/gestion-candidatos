<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JeanpierreAldazabalSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jeanpierre_Anthony_Pablo_Aldazabal.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        DB::table('especialidad')->updateOrInsert(
            ['id_area' => $idAreaMusica, 'nombre' => 'Educación musical'],
            ['created_at' => now(), 'updated_at' => now()]
        );
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Educación musical')
            ->value('id');

        $candidato = [
            'codigo' => 'P023',
            'nombres' => 'Jeanpierre Anthony',
            'apellidos' => 'Pablo Aldazabal',
            'tipo_documento' => 'DNI',
            'numero_documento' => '76133065',
            'correo' => 'anthonypabloaldazabal@gmail.com',
            'telefono' => '924932530',
            'telefono2' => null,
            'direccion' => 'Mz. Ñ Lt. 48, Chancas de Andahuaylas',
            'linkedin' => null,
            'fecha_nacimiento' => '2000-09-18',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de arte y música, egresado de la Universidad Nacional de Educación Enrique Guzmán y Valle en la carrera Educación Artística - Música. Nacido en Santa Anita, estado civil soltero. Perfil orientado al servicio, con sentido de responsabilidad y trabajo en equipo.',
                'Formación: primaria y secundaria en la I.E. Daniel Alcides Carrión García; estudios superiores en Educación Artística - Música en la Universidad Nacional de Educación Enrique Guzmán y Valle.',
                'Experiencia: docente de arte y música en I.E.P. Abraham Lincoln, Campoy (UGEL 07), de marzo a julio de 2025, con iniciación musical en niños de inicial y primaria y desarrollo de banda escolar; docente de arte y teatro en I.E.P. Fermín Tanguis, Campoy (UGEL 07), de marzo a junio de 2025, con iniciación teatral y musical en primaria y secundaria.',
                'Credenciales: docente de Arte y Cultura (Música - Teatro), integrante de la Banda Universitaria Enrique Guzmán y Valle, auxiliar de arte y música y docente de banda escolar.',
                'Certificaciones: diploma de reconocimiento del Primer Festival de Artes Musicales de la I.E.P. Abraham Lincoln (60 años de vida institucional) y constancia de trabajo en I.E.P. Abraham Lincoln, UGEL 05 N° 0196-96, nivel inicial y primaria.',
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
