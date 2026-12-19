<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaolaGuerreroSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Paola_Guerrero_Garcia.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P024',
            'nombres' => 'Paola',
            'apellidos' => 'Guerrero García',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'salmaamor38@gmail.com',
            'telefono' => '993750217',
            'telefono2' => null,
            'direccion' => 'Callao, Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de Inglés y Asistente Administrativa con formación técnica en Contabilidad y amplia experiencia en la enseñanza del idioma inglés en colegios e institutos.',
                'Nivel de inglés C1 Avanzado (Instituto Británico). Herramientas: Microsoft Word, Excel y PowerPoint; Google Workspace, Google Classroom, Canva, Zoom y Microsoft Teams.',
                'Experiencia docente: Instituto American English, Instituto SISE, Instituto Lidem Perú, IEP Santo Domingo El Predicador, IEP Francisco de Zela, IEP Thales de Mileto y CEP Alfredo Rebaza Acosta.',
                'Experiencia administrativa: Asistente Contable y Administrativa en Luz de Pista y Laboratorios Yermedic SAC; practicante en Estudio Contable RM Empresarial.',
                'Formación académica: Técnica en Contabilidad - Instituto de Educación Superior Tecnológico Público María Araoz Pinto (2002); Diplomado en Didáctica de la enseñanza del Inglés como lengua extranjera - Magisterio Escuela de Educación (2023); Diplomado en trastorno del aprendizaje - Magisterio Escuela de Educación (2023).',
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
