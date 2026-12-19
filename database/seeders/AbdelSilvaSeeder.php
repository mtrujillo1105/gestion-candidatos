<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AbdelSilvaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Abdel_Omar_Silva.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Ajedrez')
            ->value('id');

        $candidato = [
            'codigo' => 'P047',
            'nombres' => 'Abdel Omar',
            'apellidos' => 'Silva',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'abdelsilva260@gmail.com',
            'telefono' => '913430512',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => 'https://linkedin.com/in/abdel-silva-343a71190',
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Estudiante de 8.° ciclo de Ingeniería de Gestión Empresarial (UPC) con enfoque analítico y visión estratégica del negocio, e instructor de ajedrez de alto rendimiento para niños de 6 a 12 años.',
                'Experiencia: Instructor & Mentor de Ajedrez - Academia El Gambito Perfecto, virtual (marzo 2026-actualidad), diseñando programas de ajedrez de ataque, dinamismo táctico y preparación mental para torneos escolares; Analista de Calidad - Claro (GEA) (enero-julio 2026); Administrador de Tienda - Minimarket Dasha (enero-octubre 2025).',
                'Formación: Ingeniería de Gestión Empresarial - Universidad Peruana de Ciencias Aplicadas (UPC).',
                'Competencias técnicas: marketing digital (Google Analytics, SEMrush); ERP (SAP, Odoo, Oracle NetSuite); programación (Java, Python); análisis de datos (SQL, Power BI, Excel avanzado); CRM (Salesforce, HubSpot, AICC).',
                'Idiomas: español nativo e inglés intermedio. Habilidades: innovación y planeamiento estratégico, liderazgo y resolución de problemas, estrategia disruptiva y gestión del caos, liderazgo adaptativo y desarrollo de equipos, análisis de riesgos e innovación comercial.',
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
