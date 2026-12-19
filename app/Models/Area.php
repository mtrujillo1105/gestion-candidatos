<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    protected $table = 'area';

    protected $fillable = ['nombre'];

    public function especialidades(): HasMany
    {
        return $this->hasMany(Especialidad::class, 'id_area');
    }

    public function trabajos(): HasMany
    {
        return $this->hasMany(Trabajo::class, 'id_area');
    }
}
