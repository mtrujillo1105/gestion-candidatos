<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seguimiento extends Model
{
    protected $table = 'seguimientos';

    protected $fillable = [
        'id_trabajo_candidatos',
        'id_usuario',
        'tipo',
        'asunto',
        'descripcion',
        'fecha_programada',
        'fecha_realizada',
        'id_etapa_seguimiento',
        'resultado',
        'proximo_contacto',
    ];

    public function trabajoCandidato(): BelongsTo
    {
        return $this->belongsTo(TrabajoCandidato::class, 'id_trabajo_candidatos');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function estadoSeguimiento(): BelongsTo
    {
        return $this->belongsTo(EstadoSeguimiento::class, 'id_etapa_seguimiento', 'id');
    }
}
