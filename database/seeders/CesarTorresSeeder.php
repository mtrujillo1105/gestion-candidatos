<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CesarTorresSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Andree_Torres_Vargas.pdf';
        $idArea = DB::table('area')->where('nombre', 'Talleres')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Teatro')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P064'], [
            'codigo' => 'P064',
            'nombres' => 'Cesar Andree',
            'apellidos' => 'Torres Vargas',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'andree.torres.edu@gmail.com',
            'telefono' => '950596139',
            'telefono2' => null,
            'direccion' => 'Ca. José C. Mariátegui 111, Urb. Aeropuerto, Callao',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Docente de Arte y Cultura. Licenciado en Educación Artística con especialidad en Arte Dramático (ENSAD, 2020-2024, tercio superior). Actor con 10 años de experiencia en teatro y canto para teatro musical.',
                'Experiencia docente: Docente de Arte y Cultura en colegio "El Nazareno" (2026, secundaria) y "San Cristóbal" (2025, primaria); Taller de Teatro Musical Kids Real Club de Lima (2025); Docente de Artes Escénicas Colegio Rijchay Ayllu Wayna (2025); Taller de Marinera Norteña en MALI (Veranearte 2024); Docente de Arte y Cultura en colegio "Nuestra Señora de Monserrat" (2024, prácticas ENSAD); Taller de Teatro para educadores UPCH (2024); Taller de Clown/teatro/impro en CIAM-CLAYS Municipalidad de Magdalena del Mar (2024); Docente Clown y Juegos Teatrales Real Club de Lima (2023-2024); Docente Arte y Cultura I.E. Andrés Bello 0014 (2023).',
                'Formación adicional: Escuela de Música en 4 40 (canto y teatro musical, 2023-2025); miembro UNIMA PERÚ (2024-2025); capacitación docente ENSF José María Arguedas (240 h, 2025). Idiomas: portugués avanzado, inglés básico, español.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
