<?php
// app/Models/TipoContrato.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoContrato extends Model
{
    protected $table = 'tipos_contrato';
    
    protected $fillable = [
        'nombre',
    ];

    /**
     * Relación con Registros/Contratos
     */
    public function registros(): HasMany
    {
        return $this->hasMany(Registro::class, 'tipo_contrato_id');
    }

    /**
     * Scope para ordenar por nombre
     */
    public function scopeOrdenados($query)
    {
        return $query->orderBy('nombre');
    }
    
}