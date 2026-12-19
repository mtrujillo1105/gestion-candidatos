<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MayraFloresSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Mayra_Sthefany_Flores_Crisostomo.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Danzas')
            ->value('id');

        $candidato = [
            'codigo' => 'P042',
            'nombres' => 'Mayra Sthefany',
            'apellidos' => 'Flores Crisóstomo',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'mf4730886@gmail.com',
            'telefono' => '904772103',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de danza y educación física con formación en fisioterapia y rehabilitación, con experiencia en talleres de danza y ed. física en los niveles primaria y secundaria.',
                'Experiencia: Colegio San Agustín de Ingeniería (2018-actualidad, profesora de danza, educación física y talleres de danza); Colegio Winner School (2023, profesora de educación física); Instituto Selene (asistente de caja y venta); Centro Odontológico La Gran Sonrisa (asistente dental); Centro de Terapias Nisi / Casa Hogar Shama (técnica en fisioterapia y rehabilitación); Cevichería Molly (asistente de ventas).',
                'Formación: egresada de Fisioterapia y Rehabilitación - Instituto Daniel Alcides Carrión (2018); Promotora de Danzas Folclóricas - Centro de Capacitación del Folklore San Marcos (2019, tercer módulo); estudiante de Educación Primaria - Universidad César Vallejo (2025, segundo ciclo); inglés 5to ciclo - Lidem Perú (2022); Lengua de Señas básico, intermedio y avanzado - Asociación Cultural para DAR (2018-2019).',
                'Participación artística: Taller de la Asociación Cultural Brisas del Titicaca (2016-2017), comparsa de caporales UNMSM (2016-2018), Compañía Qamwan Perú (2019) y Jallmay Alto Folklore (2020).',
                'Voluntariado: Cáritas del Perú (2020) y Programa de Envejecimiento Activo (2020-2021). Habilidades: trabajo en equipo, dominio de grupo, planificación, responsabilidad, proactividad y trabajo bajo presión.',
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
