<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TramiteVia extends Model
{
    protected $fillable = [
        'tramite_id',
        'orden',
        'tipo',
        'user_id',
        'nombre_completo',
        'cargo',
        'unidad',
        'estado',
        'observaciones',
        'fecha_recepcion',
        'fecha_firma',
        'firma_hash'
    ];

    protected $casts = [
        'fecha_recepcion' => 'datetime',
        'fecha_firma' => 'datetime',
    ];

    public function tramite(): BelongsTo
    {
        return $this->belongsTo(Tramite::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
