<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CarlosHuanaySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Carlos_Huanay_Olivos.pdf';
        $idArea = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEsp = DB::table('especialidad')->where('id_area', $idArea)->where('nombre', 'Educación musical')->value('id');

        DB::table('candidatos')->updateOrInsert(['codigo' => 'P066'], [
            'codigo' => 'P066',
            'nombres' => 'Carlos Enrique',
            'apellidos' => 'Huanay Olivos',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'carlosblues131@hotmail.com',
            'telefono' => '975413439',
            'telefono2' => '2390838',
            'direccion' => 'Jr. Santa María cuadra 1 Mz B Block G Lote 2, 1er piso, Urb. Laderas de La Molina, Lima',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Músico, compositor y director de la agrupación de Jazz Fusión TOTEM. Experiencia en enseñanza musical, especialmente con niños; paciente, carismático y con gran empatía con alumnos. También artista plástico y escritor.',
                'Formación: Sociólogo - Bachiller, UNFV (Facultad de Ciencias Sociales); Escuela Nacional Superior Autónoma de Bellas Artes del Perú (Pintura); Inglés Basic 05 (ICPNA); Canto, Impostación y Técnica Vocal - Guitarra (Museo de Arte de Lima).',
                'Trayectoria artística: múltiples exposiciones nacionales e internacionales de pintura (UNMSM, Congreso de la República, Casa de la Literatura Peruana, Museo de la Nación, Colombia, Bolivia, etc.) y publicaciones literarias. Aptitudes para docencia musical (canto, guitarra, técnica vocal) y talleres artísticos.',
            ]),
            'id_especialidad' => $idEsp,
            'estado' => 'registrado',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
