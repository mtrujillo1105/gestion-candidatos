<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LuisSacoVertizSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Luis_Saco_Vertiz_Monge.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Teatro')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P063'], [
            'codigo' => 'P063',
            'nombres' => 'Luis Enrique',
            'apellidos' => 'Saco Vertiz Monge',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'enrique.sacovertiz@gmail.com',
            'telefono' => '953971170',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => '1970-05-18',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesor de Artes Escénicas / Actor dramático / Facilitador. 23 años de experiencia como profesor de artes escénicas (oratoria, teatro, mimo, cuentacuentos, títeres, clown y dramaturgia) y más de 12 años como facilitador ontológico. Natural de Arequipa.',
                'Experiencia docente: Profesor de Arte y EPT en I.E.P. New Hope (2025); Profesor de Educación Artística y Religión en I.E.P. Santo Domingo Savio SJL (2023-2024); Profesor de Teatro en I.E.P. A. B. Humboldt (2022); Clases de Oratoria, Teatro y Clown en Dimensión 3.0 (2019-2024); Taller de Teatro Vacaciones Útiles Virtual FEBAN (2020-2022); Profesor de Teatro, Títeres y Liderazgo en I.E.P. Reina de las Américas (2013-2017); talleres particulares de desarrollo personal e inteligencia emocional (2001-actualidad).',
                'Formación: Pedagogía (UTEL, 2023-actualidad); Arte Dramático (Club de Teatro de Lima, 2001-2003). Capacitación: Coaching Ontológico (Axon Training), Coaching Educativo (Latam Coaching), PNL, inteligencia emocional, pedagogía teatral y producción teatral.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
