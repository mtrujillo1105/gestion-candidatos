<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidato extends Model
{
    use SoftDeletes;

    protected $table = 'candidatos';

    protected $fillable = [
        'codigo',
        'nombres',
        'apellidos',
        'tipo_documento',
        'numero_documento',
        'correo',
        'telefono',
        'telefono2',
        'direccion',
        'linkedin',
        'fecha_nacimiento',
        'url_cv',
        'observaciones',
        'id_especialidad',
        'estado',
    ];

    public function especialidad(): BelongsTo
    {
        return $this->belongsTo(Especialidad::class, 'id_especialidad');
    }

    public function aplicaciones(): HasMany
    {
        return $this->hasMany(TrabajoCandidato::class, 'id_candidato');
    }
}
