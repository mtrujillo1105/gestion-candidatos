<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class JoelRamosSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Joel_Alberto_Ramos_Rojas.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P005',
            'nombres' => 'Joel Alberto',
            'apellidos' => 'Ramos Rojas',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'jramos.quena@gmail.com',
            'telefono' => '931691646',
            'telefono2' => null,
            'direccion' => 'Lima - Perú',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de música y músico instrumentista con experiencia en educación básica regular (primaria y secundaria) y en el ámbito artístico-musical. Especializado en instrumentos andinos y populares.',
                'Formación académica: Facultad de Arquitectura, Urbanismo y Arte - Universidad Nacional de Ingeniería (2015); Programa de Artista Profesional con mención en Música - Universidad Nacional de Folklore "José María Arguedas" (2018).',
                'Experiencia laboral: docente de música en Avantgard College - Lima Sur (2024-2025); docente de taller de iniciación musical en Juventud Científica (2026-actualidad); profesor de taller de música en Colegio Virgen de la Asunción (2023) y Local Comunal Miguel Grau (2021-2022); músico de vientos andinos en QALLAY - Orquesta con Instrumentos de Uso Popular (2022-2025) y en la Escuela Nacional Superior de Folklore José María Arguedas (2022); docente de razonamiento matemático y física en Colegio Pitágoras (2026-actualidad) y Academia Sinapsis (2026), además de asesoría particular de matemáticas (2018-2024).',
                'Cursos y talleres: seminario "Hacia la Música Académica" - Instituto Goethe Lima (2019) y Taller de Cerámica - Escuela Nacional Superior de Folklore (2019).',
                'Habilidades: quena, zampoña, guitarra, teclado, flauta dulce y cajón; manejo de grupo; planificación de sesiones de aprendizaje; trabajo en equipo y comunicación efectiva.',
                'Referencias: Margot Córdova Tarazona y Luis Jauregui. Disponibilidad inmediata.',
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
