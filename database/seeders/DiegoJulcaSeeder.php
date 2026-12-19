<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DiegoJulcaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $rutaCv = 'cvs/Jaques_Diego_Julca_Espinosa.pdf';

        $idAreaMusica = DB::table('area')->where('nombre', 'Musica')->value('id');
        $idEspecialidad = DB::table('especialidad')
            ->where('id_area', $idAreaMusica)
            ->where('nombre', 'Piano')
            ->value('id');

        $candidato = [
            'codigo' => 'P006',
            'nombres' => 'Jaques Diego',
            'apellidos' => 'Julca Espinosa',
            'tipo_documento' => '',
            'numero_documento' => null,
            'correo' => 'jaques.julca@pucp.edu.pe',
            'telefono' => '991574636',
            'telefono2' => null,
            'direccion' => 'Jr. Los diamantes 369, La Victoria',
            'linkedin' => null,
            'fecha_nacimiento' => null,
            'url_cv' => Storage::disk('public')->exists($rutaCv) ? $rutaCv : null,
            'observaciones' => implode("\n", [
                'Perfil: persona responsable, con ganas de emprender nuevos retos profesionales y compromiso con el cumplimiento de los procesos en los tiempos acordados.',
                'Formación académica: Pontificia Universidad Católica del Perú - estudios de pregrado en la especialidad de piano popular (2016-2025); cursos de Trámite Documentario y Digitalización de Archivos (UNC) y Calidad en la Atención al Cliente (CENFOTUR), además de Administración de Negocios en IPAE.',
                'Experiencia laboral: profesor de piano en clases particulares presenciales y virtuales (2022-2025); encargado logístico de LATIN PERÚ BIG BAND PUCP (2022-2024); cantante en Orquesta Salsa PUCP y en el Coro de Madrigalistas PUCP; profesor en el proyecto de voluntariado de la Municipalidad de Surco; docente de música en Operación Sonrisa (2024), Colegios La Católica (2024) y Colegio Parroquial Santa Matilde (2025), donde también asumió la dirección del coro.',
                'Información adicional: inglés (intermedio) y Microsoft Office (intermedio). Correo alternativo: jaquesdje@gmaill.com.',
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
