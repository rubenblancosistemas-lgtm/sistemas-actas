<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tramite extends Model
{
    protected $fillable = [
        'numero_cite',
        'fecha_emision',
        'fecha_recepcion',
        'destinatario_nombre',
        'destinatario_cargo',
        'destinatario_unidad',
        'vias',
        'referencia',
        'asunto',
        'cuerpo_documento',
        'documentos_solicitados',
        'registro_id',
        'estado',
        'observaciones',
        'user_id',
    ];

    protected $casts = [
        'vias' => 'array',
        'documentos_solicitados' => 'array',
        'fecha_emision' => 'date',
        'fecha_recepcion' => 'date',
    ];

    // Accessor para documentos_solicitados
    public function getDocumentosSolicitadosAttribute($value)
    {
        if (is_null($value)) {
            return [];
        }
        if (is_string($value)) {
            return json_decode($value, true) ?? [];
        }
        return $value ?? [];
    }

    public function registro()
    {
        return $this->belongsTo(Registro::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generarNumeroCite()
    {
    $ultimoTramite = self::latest()->first();
    
    if ($ultimoTramite) {
        // Extraer el número del último CITE
        // Ej: GAMEA/SMGH/DACU/NOT-0017/2026 → extraer "0017"
        preg_match('/-(\d+)\//', $ultimoTramite->numero_cite, $coincidencias);
        
        if (isset($coincidencias[1])) {
            $numero = intval($coincidencias[1]) + 1;
        } else {
            $numero = 1;
        }
    } else {
        $numero = 1;
    }
    
    $anio = date('Y');
    
    return "GAMEA/UAC/NOT-" . str_pad($numero, 4, '0', STR_PAD_LEFT) . "/" . $anio;
    }

    public function adjuntos()
    {
        return $this->hasMany(TramiteAdjunto::class);
    }
    public function vias()
    {
        return $this->hasMany(TramiteVia::class)->orderBy('orden');
    }
    // helper para obtener solo la VIA
    public function getViaAttribute()
    {
        return $this->vias()->where('tipo', 'via');
    }
    // heper para obtener solo el destinatario final
    public function getDestinatarioFinalAttribute()
    {
        return $this->vias()->where('tipo', 'destinatario_final')->first();
    }
    public function rutas()
    {
        return $this->hasMany(TramiteVia::class)->orderBy('orden');
    }

}
