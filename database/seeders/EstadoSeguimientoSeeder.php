<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadoSeguimientoSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        DB::table('etapa_seguimiento')
            ->where('nombre', 'Sin respuesta')
            ->update(['nombre' => 'No respondio', 'updated_at' => now()]);

        $estados = [
            'Mensaje enviado',
            'No respondio',
            'No interesado',
            'Reunión confirmada',
            'No asistió',
            'No aprobado',
            'Aprobado',
        ];

        foreach ($estados as $estado) {
            DB::table('etapa_seguimiento')->updateOrInsert(
                ['nombre' => $estado],
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
