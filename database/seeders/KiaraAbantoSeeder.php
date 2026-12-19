<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KiaraAbantoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Kiara_Ayala_Abanto.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Dibujo y Pintura')
            ->value('id');

        $candidato = [
            'codigo' => 'P048',
            'nombres' => 'Kiara Alexandra',
            'apellidos' => 'Ayala Abanto',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'kiaraayala1303@gmail.com',
            'telefono' => '992437724',
            'telefono2' => null,
            'direccion' => 'Comas, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => '2005-02-03',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de Educación Primaria (Universidad César Vallejo, 2025-actualidad, 4.° ciclo) con formación en Estimulación Temprana y Diseño Gráfico, y experiencia impartiendo clases de dibujo a niños.',
                'Experiencia: Profesora de dibujo independiente (enero-diciembre 2025); Vendedora retail - C.C. Polvos Rosados (diciembre 2022-marzo 2023); Multifuncional - Rock N Papas (junio 2023-enero 2024); Multifuncional - Selectos Ibéricos (enero-marzo 2025).',
                'Formación: Educación Primaria - Universidad César Vallejo (2025-actualidad); Estimulación Temprana - Instituto IPSE (culminado); Diseño Gráfico - Instituto San Ignacio de Loyola (2023-2025).',
                'Competencias: comunicación efectiva, planificación y organización, paciencia y empatía, trabajo en equipo, creatividad e iniciativa, responsabilidad y adaptabilidad; desarrollo de actividades lúdicas y creativas, elaboración de materiales didácticos, estimulación temprana y acompañamiento en el aprendizaje infantil.',
                'Idiomas y herramientas: inglés básico; Canva (diseño de materiales educativos y recursos visuales) y Google Drive. Nacida el 03/02/2005, residente en Comas, Lima.',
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
