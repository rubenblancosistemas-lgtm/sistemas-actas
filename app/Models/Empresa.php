<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    protected $fillable = [
        'nombre',
    ];

    /**
     * Relación con registros/contratos
     */
    public function registros()
    {
        return $this->hasMany(Registro::class, 'empresa_id');
        // Si tu modelo se llama Contrato, usa:
        // return $this->hasMany(Contrato::class, 'empresa_id');
    }

    /**
     * Accessor para obtener el nombre en mayúsculas
     */
    public function getNombreCompletoAttribute()
    {
        return strtoupper($this->nombre);
    }
}