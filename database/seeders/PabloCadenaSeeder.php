<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PabloCadenaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Pablo_Cadena.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        DB::table('especialidad')->updateOrInsert(
            ['id_area' => $idAreaMusica, 'nombre' => 'Composición musical'],
            ['created_at' => now(), 'updated_at' => now()]
        );
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Composición musical')
            ->value('id');

        $candidato = [
            'codigo' => 'P018',
            'nombres' => 'Pablo',
            'apellidos' => 'Cadena',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'pablona1998@hotmail.com',
            'telefono' => '966386543',
            'telefono2' => '+593960715208',
            'direccion' => '1 de octubre 778, San Martín de Porres',
            'linkedin' => 'https://www.facebook.com/CadenaJJJBS21/',
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Maestro de música especializado en composición musical, apasionado por la música, la educación y el arte. Ha trabajado con niños y adultos en distintas instituciones de Ecuador y Perú. Edad declarada en el CV: 28 años.',
                'Formación: composición musical en el Instituto Superior de Música "Luis Ulpiano de la Torre", Ibarra - Ecuador (2021). Idiomas: español nativo e inglés intermedio en CAMBRIA International.',
                'Experiencia: maestro de música en ASOPERDIS, Asociación de Personas con Discapacidad del Cantón Santa Ana de Cotacachi (2019) y en UNORCAC, Unión de Organizaciones Campesinas de Cotacachi (2020-2021 en Ecuador y 2022 en Lima), con actividades musicales, formación de grupos musicales infantiles y trabajo con actividades motrices según la discapacidad.',
                'Experiencia en Lima: maestro de técnica vocal en Escuela de Música "YADAH" (2022), con clases grupales e individuales de canto y teoría musical para niños; maestro de educación primaria en Colegio "San Ignacitos de San Francisco de Asís" (2023) y Colegio "San Agustín de Ingeniería", con tutoría de cuarto grado y docencia unidocente; maestro polidocente en Colegio "Sagrado Corazón de Cayrán" (2023-2025), con talleres de Arte y Música.',
                'Habilidades: maestro de educación primaria, dirección coral infantil, interpretación de piano y orquestación para bandas escolares. Programas: Finale, Wondershare Filmora, Word, PowerPoint, Zoom y Classroom. WhatsApp: +593 960715208.',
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
