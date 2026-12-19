<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CarolGarciaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Carol_Susan_Garcia_Ramirez.pdf';

        $idAreaIdiomas = DB::table('area')->where('nombre', 'Idiomas')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaIdiomas)
            ->where('nombre', 'Ingles')
            ->value('id');

        $candidato = [
            'codigo' => 'P039',
            'nombres' => 'Carol Susan',
            'apellidos' => 'García Ramírez',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'carolsusangarciaramirez2_h84@indeedemail.com',
            'telefono' => '955687185',
            'telefono2' => null,
            'direccion' => 'Lima, Lima',
            'linkedin' => 'www.linkedin.com/in/carolsgarcia',
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Licenciada en Educación con más de 10 años de experiencia en enseñanza del inglés presencial y online en niveles primaria, secundaria y superior, usando herramientas tecnológicas (Smart Board, ebooks) y plataformas virtuales educativas (Alexia, Blackboard Collaborate, Sieweb, Spark National Geographic).',
                'Experiencia en preparación de exámenes internacionales Cambridge: YLE (Starters, Movers, Flyers), KET, PET. Capacidad para motivar y dirigir personas en equipos; proactiva, creativa con buena relación con alumnos, padres y plana docente; alto grado de empatía; orientada a resultados y mejora continua.',
                'Experiencia actual: Docente inglés nivel superior UCV Centro de Idiomas (septiembre 2025), UCH Centro de Idiomas (marzo 2025), Alcides Carrión (mayo 2023).',
                'Experiencia previa: Instituto Superior San Pablo (junio 2019-diciembre 2019, medicina/enfermería/farmacia); I.E.P Diocesano El Buen Pastor (febrero 2017-junio 2019, primaria, YLE y DCN); I.E.P. Santa Ana de Ingeniería (enero 2014-diciembre 2016, primaria y secundaria); I.E.P. Jean LeBlanc (agosto-diciembre 2013, primaria y secundaria); I.E.P. San Columbano de Abad (marzo-julio 2013, inicial); I.E.P. Isaac Newton (marzo 2011-diciembre 2012, primaria y secundaria); I.E.P. Miguel Arcángel (marzo 2009-diciembre 2010, primaria y secundaria); Instituto Loayza (abril 2020-diciembre 2022); Colegio Bertolt Brecht (Google Drive, Meet, Zoom, Pearson Lab English, Kahoot, Class Dojo, Mentimeter).',
                'Habilidades: Lesson planning, diseño curricular DCN, preparación de exámenes YLE, liderazgo, public speaking, inteligencia emocional, inglés avanzado, Microsoft Office (Word, Excel, PowerPoint), Google Suite (Calendar, Drive, Meet), Zoom, Microsoft Teams, Skype, Adobe Photoshop nivel usuario.',
                'Formación superior: Magister en Educación Superior USIL (2024); Licenciada en Educación (Inglés) UNMSM (2009-2011); Teaching English EDUCACIÓN SECUNDARIA USMP (2007).',
                'Certificaciones: Nivel Educación Secundaria Área Inglés (128 h, 2024); Pedagogical and Disciplinary Knowledge Secondary (2024); Teaching Knowledge Test (240 h, 2016); Richmond Effective Resources Primary (2015); MACMILLAN 5th CLIL Event (2014); ICPNA Empowering Teachers (2013); ICPNA ELT Horizons (2012); Cambridge International Conference (2012); Cambridge Teaching Knowledge Test y múltiples webinars/conferencias Cambridge y otros organismos (2020-2024).',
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
