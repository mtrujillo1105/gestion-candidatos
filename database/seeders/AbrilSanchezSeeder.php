<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AbrilSanchezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Abril_Isamar_Sanchez_Gonzalez.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        DB::table('especialidad')->updateOrInsert(
            ['id_area' => $idAreaMusica, 'nombre' => 'Violoncello'],
            ['created_at' => now(), 'updated_at' => now()]
        );
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Violoncello')
            ->value('id');

        $candidato = [
            'codigo' => 'P014',
            'nombres' => 'Abril Isamar',
            'apellidos' => 'Sánchez González',
            'tipo_documento' => 'DNI',
            'numero_documento' => '81668860',
            'correo' => 'abrilsanchezg48@mail.com',
            'telefono' => '937334353',
            'telefono2' => null,
            'direccion' => 'Av. Venezuela 5197, Condominio Alto San Miguel, Torre Fresias Dpto. 201, San Miguel',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de la carrera de música con mención en interpretación de violoncello en la Universidad Nacional de Música (2022-actualidad). Certificada en la mención de Violoncello, Sección de Estudios Preparatorios (2022-2023) y egresada del Programa Post Escolar de Violonchelo (2024). Secundaria culminada en I.E. Francisco Bolognesi de Cervantes (2021).',
                'Experiencia docente: profesora de violoncello en Escuela de Música Cadenza (2024-actualidad) y profesora de teoría y lectura musical en Academia Tutti Huasi (2023-actualidad), a niños de 9 a 16 años.',
                'Experiencia orquestal: prácticas en Sinfonía por el Perú (2020-2024), integrante de la fila de violoncello del Elenco Central Orquestal Juvenil; participación como músico intérprete y profesora de violoncello en el proyecto orquestal TUTTI HUASI de la Municipalidad de San Martín de Porres (2023).',
                'Experiencia adicional: asistente administrativo en C&K Consultores Laborales (2021-2022) y atención al cliente en El Buen Sabor de Norkys (2024), con manejo de caja registradora. Certificado de participación en la XXXIX ESAN International Week (2019).',
                'Habilidades: liderazgo, comunicación asertiva, resolución de problemas, trabajo en equipo, responsabilidad y organización. Perfil proactivo, creativo y con capacidad de adaptación.',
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
