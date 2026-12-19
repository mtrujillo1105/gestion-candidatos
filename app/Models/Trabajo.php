<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trabajo extends Model
{
    protected $table = 'trabajos';

    protected $fillable = [
        'codigo',
        'titulo',
        'descripcion',
        'id_area',
        'experiencia_minima',
        'vacantes',
        'fecha_publicacion',
        'fecha_cierre',
        'estado',
        'ubicacion',
        'requisitos',
        'beneficios',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'id_area');
    }

    public function aplicaciones(): HasMany
    {
        return $this->hasMany(TrabajoCandidato::class, 'id_trabajo');
    }
}
