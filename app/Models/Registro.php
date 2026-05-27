<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Registro extends Model
{
    use LogsActivity;
    
    protected $fillable = ['numero_contrato', 'codigo_identificacion', 'al_contrato', 'objeto_proyecto', 'monto', 'empresa_id', 'tipo_contrato_id'];
    protected $casts = ['monto' => 'decimal:2'];

    public function empresa() { return $this->belongsTo(Empresa::class); }
    public function tipoContrato() { return $this->belongsTo(TipoContrato::class); }
    public function actas() { return $this->hasMany(Acta::class); }
    public function historiales() { return $this->hasMany(HistorialImpresion::class); }
}

