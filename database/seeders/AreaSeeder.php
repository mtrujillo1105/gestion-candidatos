<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (['Musica', 'Talleres', 'Matematica', 'Idiomas'] as $nombre) {
            DB::table('area')->updateOrInsert(
                ['nombre' => $nombre],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
