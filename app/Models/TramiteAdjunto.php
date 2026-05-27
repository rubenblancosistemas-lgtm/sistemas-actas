<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TramiteAdjunto extends Model
{
    protected $fillable =[
        'tramite_id',
        'nombre_archivo',
        'ruta_archivo',
        'tipo_mime',
        'user_id'
    ];
    
    // Relacion inversa
    public function tramites()
    {
        return $this->belongsTo(Tramite::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
