<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cargo extends Model
{

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
        'fecha_creacion',
        'fecha_modificaion'
    ];
    
    protected $casts = [
        'activo' => 'boolean',
        'fecha_creacion' => 'datetime',
        'fecha_modificaion' => 'datetime',
    ];
    
}
