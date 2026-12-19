<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class YomiraSolierSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Yomira_Scarlet_Solier_Huamani.pdf';

        $idAreaTalleres = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaTalleres)
            ->where('nombre', 'Danzas')
            ->value('id');

        $candidato = [
            'codigo' => 'P044',
            'nombres' => 'Yomira Scarlet',
            'apellidos' => 'Solier Huamani',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'Yoscarlet_98@hotmail.com',
            'telefono' => '904840255',
            'telefono2' => null,
            'direccion' => 'Lima, Perú',
            'linkedin' => null,
            'fecha_nacimiento' => '1998-05-14',
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Profesora de danza folclórica con experiencia en instituciones educativas de Lima Norte y Lima, apasionada por difundir la cultura a través de la danza y con disponibilidad inmediata.',
                'Experiencia: IEP Prisma - Los Olivos e IEP Gardenias de Santa Rosa - SMP (2026-actualidad); I.E. Colegio Santa Elena (2026, fiestas patrias); I.E. Ramiro Prialé Prialé (2025-2026); Baila Perú Baila (2026, marinera y baile moderno); I.E. Las Gardenias de Santa Rosa (2025); William Shakespeare (2025, suplencia); Colegio Pequeños Británicos (2025); I.E. 6050 Juana Alarco de Dammert - Miraflores (2025).',
                'Trayectoria como bailarina: Contigo Perú (2025), Señores Caporales (2023-2025), elenco de danza de la UCV (2020-2023) y Wiñay Llacta Perú (2017-2021).',
                'Formación: Licenciada en Administración de Turismo y Hotelería (2024); Wiñay Llacta Perú (2017-2021); Centro de Formación Artística Brisas del Titicaca (2013-2017).',
                'Habilidades: interpretación y coreografía, conocimiento técnico de la danza, adaptabilidad según estilos de danza, pasión por la danza, paciencia y empatía.',
                'Datos personales: nacida el 14/05/1998, nacionalidad peruana, estado civil soltera, disponibilidad inmediata.',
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
