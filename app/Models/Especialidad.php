<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Especialidad extends Model
{
    protected $table = 'especialidad';

    protected $fillable = ['id_area', 'nombre'];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'id_area');
    }
}
