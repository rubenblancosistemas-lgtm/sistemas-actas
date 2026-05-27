<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Acta extends Model
{
    use LogsActivity;

    protected $fillable = [
        'numero_acta', 'codigo_interno', 'hoja_ruta', 'ciudad',
        'hora_entrega', 'dia_entrega', 'mes_entrega', 'anio_entrega',
        'nombre_destinatario', 'ci_destinatario', 'registro_id'
    ];

    protected $appends = ['fecha_entrega', 'codigo_acta', 'tipo_documento', 'ejemplares'];

    public function documentos()
    {
        return $this->hasMany(ActaDocumento::class)->orderBy('orden');
    }

    public function registro()
    {
        return $this->belongsTo(Registro::class);
    }

    public function getFechaEntregaAttribute()
    {
        if (!$this->dia_entrega || !$this->mes_entrega || !$this->anio_entrega) {
            return null;
        }

        return sprintf('%02d/%s/%04d', $this->dia_entrega, $this->mes_entrega, $this->anio_entrega);
    }

    public function getFechaEntregaFormateadaAttribute()
    {
        if (!$this->dia_entrega || !$this->mes_entrega || !$this->anio_entrega) {
            return null;
        }

        return sprintf('%02d/%02d/%04d', $this->dia_entrega, $this->getMesNumero(), $this->anio_entrega);
    }

    protected function getMesNumero()
    {
        $mesMap = [
            'ENERO' => 1,
            'FEBRERO' => 2,
            'MARZO' => 3,
            'ABRIL' => 4,
            'MAYO' => 5,
            'JUNIO' => 6,
            'JULIO' => 7,
            'AGOSTO' => 8,
            'SEPTIEMBRE' => 9,
            'OCTUBRE' => 10,
            'NOVIEMBRE' => 11,
            'DICIEMBRE' => 12,
        ];

        $mes = strtoupper(trim($this->mes_entrega));
        return $mesMap[$mes] ?? intval($this->mes_entrega);
    }

    public function getCodigoActaAttribute()
    {
        return $this->codigo_interno;
    }

    public function getTipoDocumentoAttribute()
    {
        return $this->documentos->first()->tipo_documento ?? null;
    }

    public function getEjemplaresAttribute()
    {
        return $this->documentos->sum('cantidad_ejemplares');
    }
}

// app/Models/ActaDocumento.php
class ActaDocumento extends Model
{
    protected $fillable = [
        'acta_id', 'tipo_documento', 'nombre_documento',
        'numero_documento', 'codigo_adicional', 'cantidad_ejemplares',
        'tipo_copia', 'orden'
    ];
}