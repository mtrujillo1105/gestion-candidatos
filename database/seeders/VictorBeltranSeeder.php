<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VictorBeltranSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Victor_Alberto_Beltran_Huanuco.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Guitarra')
            ->value('id');

        $candidato = [
            'codigo' => 'P004',
            'nombres' => 'Victor Alberto',
            'apellidos' => 'Beltrán Huánuco',
            'tipo_documento' => 'DNI',
            'numero_documento' => '25795235',
            'correo' => 'victorbeltran2014@gmail.com',
            'telefono' => '913995289',
            'telefono2' => null,
            'direccion' => 'Jr. Túpac Amaru 133, Carmen de la Legua - Callao',
            'linkedin' => null,
            'fecha_nacimiento' => '1975-04-27',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Músico profesional con amplia trayectoria en docencia musical, dirección de coros y orquesta escolar, arreglos, composición, instrumentos andinos y guitarra peruana.',
                'Formación: UNFV (Economía y Mercadotecnia), UNMSM (Administración de negocios internacionales), guitarra peruana con Alejandro Vivanco Guerra y Carlos Hayre, armonía funcional, Escuela de Folklore José María Arguedas, Conservatorio Regional del Norte, dirección de banda, piano y coro polifónico.',
                'Experiencia: UNMSM, Peruarte, dirección musical y arreglos, y colegios de Chorrillos, Monterrico, Surco, Callao, La Molina y Los Olivos (San Lucas, Regina Pacis, Santiago Apóstol, Jordán de Jesús, Humanitas, Martín Lutero, San Marcos, Naciones Unidas y Atenas San Valentín).',
                'Jurado calificador: concursos interfacultades UNMSM 2023 y 2024, concurso de música de la Facultad de Medicina San Fernando 2024, concurso de canto de Educación UNMSM 2025 y concurso de himno del I.P. Gamaniel Blanco Murillo (2025).',
                'Documentos adicionales: RUC 10257952351 y pasaporte 4379584.',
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
