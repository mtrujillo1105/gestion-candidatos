<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdrianPaibaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Adrian_Paiba_Castillo.pdf';
        $idArea = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Saxofón')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P072'], [
            'codigo' => 'P072',
            'nombres' => 'Adrian Abel',
            'apellidos' => 'Paiba Castillo',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'adrianpaiba98@gmail.com',
            'telefono' => '960970556',
            'telefono2' => null,
            'direccion' => 'Av. Alameda 1265, Callao (Condominio Villanova 2)',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Bachiller en Interpretación Musical, especialidad Saxofón (Universidad Nacional de Música, 2016-2020). Interés en dirección y pedagogía musical.',
                'Experiencia: Asistente de dirección Banda Sinfónica PUCP (2019-2020); Profesor de saxofón en Perú Músicos (2017-2020); Director musical de Bandas PUCP (2022-actualidad, 3 elencos de música académica y popular); Profesor de música/tallerista de saxofón en Colegio Hipólito Unanue (2024-actualidad) y Proyecto Sinfonía a la Chalaca CAFED Callao (2024-actualidad).',
                'Logros: 1er puesto concurso de saxofón CISAX 2018 y 2020 (UNM); 1er puesto concurso nacional juvenil de saxofón clásico AQPSax Festival 2019; mención honorífica por alto rendimiento académico UNM (2019); líder de fila Banda de las Américas (2021). Francés A2.4 (Alianza Francesa).',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
