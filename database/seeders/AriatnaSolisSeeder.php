<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AriatnaSolisSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Ariatna_Solis_Miranda.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P038',
            'nombres' => 'Ariatna Angelica',
            'apellidos' => 'Solis Miranda',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'ariatna.solis14@gmail.com',
            'telefono' => '921799832',
            'telefono2' => null,
            'direccion' => 'San Luis, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesional de la enseñanza del inglés con Bachiller en Educación (UNMSM) y certificación Cambridge FCE, respaldada por sólida formación pedagógica.',
                'Certificaciones e idiomas: TESOL/TEFL Certificate, FCE Cambridge Certificate, inglés C1 – Avanzado (dominio profesional).',
                'Experiencia actual: Docente de inglés UCV Centro de Idiomas Lima Norte (octubre 2026-actualidad, nivel pregrado y posgrado); Auxiliar de inglés ICPNA Surco (julio 2022-actualidad, programa YSP con estudiantes 4-15 años).',
                'Experiencia previa docente: Inglés nivel primaria Ludwig von Mises School Villa El Salvador (2025, 3º-6º grado); Tutora de aula primaria Miguel Ángel Buonarroti School La Victoria (2022, 2º grado); Tutora de aula primaria La Merced de Breña School Breña (2021, 3º-4º grado).',
                'Prácticas preprofesionales: IE 3092 Kumamoto I Puente Piedra (2021-22), IE San Martín de Porres Comas (2020), IE Juana Infantes Vera Cercado de Lima (2019), IE San Juan Macías San Luis (2019), IE 4010 Hnos. Rafael Samuel y Emilio Moisés Gómez Paquiyauri Oquendo-Callao (2018).',
                'Habilidades: Inglés avanzado (certificado), enseñanza del inglés EFL/ESL, planificación de clases, MS Office avanzado, uso de tecnologías educativas (Google Classroom, Zoom), comunicación efectiva y habilidades interpersonales.',
                'Formación complementaria: Desarrollo Integral de la Primera Infancia (96 h, 2024), Inclusión Educativa en el Aula (64 h, 2024), Planificación y Evaluación de Experiencias Híbridas UGEL Paita (2022), Didáctica de Competencia Digital Docente UNCP (2022), Programa Tecnologías Educativas Monterrey & Teclabs (2020).',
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
