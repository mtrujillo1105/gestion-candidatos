<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrabajoCandidato extends Model
{
    protected $table = 'trabajo_candidatos';

    protected $fillable = [
        'id_trabajo',
        'id_candidato',
        'id_responsable',
        'fecha_postulacion',
        'etapa_actual',
        'estado',
        'observaciones',
    ];

    public function trabajo(): BelongsTo
    {
        return $this->belongsTo(Trabajo::class, 'id_trabajo');
    }

    public function candidato(): BelongsTo
    {
        return $this->belongsTo(Candidato::class, 'id_candidato');
    }

    public function responsable(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_responsable');
    }

    public function seguimientos()
    {
        return $this->hasMany(Seguimiento::class, 'id_trabajo_candidatos');
    }
}
