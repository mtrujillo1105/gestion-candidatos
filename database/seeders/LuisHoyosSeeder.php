<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LuisHoyosSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Luis_Segundo_Hoyos_Vega.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P015',
            'nombres' => 'Luis Segundo',
            'apellidos' => 'Hoyos Vega',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'luishoyosvega@hotmail.com',
            'telefono' => '902191200',
            'telefono2' => null,
            'direccion' => 'La Calera de la Merced 140',
            'linkedin' => null,
            'fecha_nacimiento' => '2000-03-14',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de música y guitarrista clásico, con experiencia como profesor particular. Formación en el Conservatorio Carlos Valderrama de Trujillo (primeros ciclos) y en la Carrera de Música de la UPC (sexto ciclo en curso); cursos de extensión en guitarra clásica y teclado en la Universidad Nacional de Música.',
                'Experiencia musical: profesor de música particular (2025-actualidad), con clases personalizadas de guitarra y desarrollo técnico y expresivo de estudiantes; guitarrista en eventos corporativos (2025-actualidad), con repertorio clásico en recepciones y aniversarios.',
                'Experiencia laboral adicional: asistente administrativo y de atención al cliente en Clean Care, con atención presencial y telefónica en español e inglés, apoyo administrativo y seguimiento de solicitudes; asesor de ventas y atención al público en tienda de decoración (2018-2020), con manejo de caja, stock y facturación.',
                'Habilidades: dominio de guitarra clásica, teoría musical y técnica instrumental, enseñanza personalizada, empatía, escucha activa, liderazgo, atención al cliente y responsabilidad.',
                'Idiomas: español nativo e inglés avanzado (estudios en ICPNA, en curso). Intereses profesionales: ejecución instrumental, creación artística e innovación en proyectos musicales.',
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
