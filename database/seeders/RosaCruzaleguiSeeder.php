<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class RosaCruzaleguiSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Rosa_Cruzalegui.pdf';
        $idArea = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Ingles')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P075'], [
            'codigo' => 'P075',
            'nombres' => 'Hilda Rosa',
            'apellidos' => 'Cruzalegui',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'hildarosacruzalegui@gmail.com',
            'telefono' => '917985092',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de inglés (English Teacher & Tutor). Nivel de inglés B2. Clases presenciales y virtuales para niños y jóvenes.',
                'Experiencia: Profesora de Inglés en Colegio Privado Manuel Ascencio Segura, Los Olivos (actualidad, primaria y secundaria, única docente del área); Profesora de Inglés en Superprof (freelance, actualidad).',
                'Formación: Universidad César Vallejo (UCV) - Traducción e Interpretación, VIII ciclo (en curso). Certificación Cambridge en proceso. Español nativo.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
