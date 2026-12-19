<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PieroRodriguezSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Piero_Rodriguez_Cotrina.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Teatro')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P061'], [
            'codigo' => 'P061',
            'nombres' => 'Piero Raul',
            'apellidos' => 'Rodriguez Cotrina',
            'tipo_documento' => 'DNI',
            'numero_documento' => '74842772',
            'correo' => 'pierorodriguez21@hotmail.com',
            'telefono' => '993140406',
            'telefono2' => null,
            'direccion' => null,
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Actor, productor y docente. Licenciado en Artes Escénicas (ENSAD, especialidad Teatro mención Actuación, 2026). Formación también en Ciencias de la Comunicación (UTP, V ciclo). Inglés básico-intermedio-avanzado (ICPNA).',
                'Experiencia docente: Docente de teatro en Escena Perú (ene 2025-oct 2026); Docente de Arte y Cultura en I.E.P.G.P.E. Tte. Crl. Alfredo Bonifaz Fonseca (mar 2024-dic 2025, nivel primaria); Docente en Tusuni, Taller de Teatro Verano 2023. Asistente de dirección "EnCantaHadas, Leyendas del Bosque" en BNP (2023).',
                'Experiencia artística: actor-productor en Travesía Teatral Producciones (2022-actualidad); actor en Perú Comunica Entertainment / "Inspirando Reflexiones" (2022-2024); montajes "Colisiones", "Ema y una navidad para todos", entre otros. Tesis: autoficción escénica desde el teatro físico. Primer puesto Juegos Florales 2025 UGEL 02 (obra "Mis emociones, mi sombra").',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
