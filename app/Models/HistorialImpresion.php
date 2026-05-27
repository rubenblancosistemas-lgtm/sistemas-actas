<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class HistorialImpresion extends Model
{
    use LogsActivity;
    
    protected $table = 'historial_impresiones';
    
    protected $fillable = [
        'registro_id', 'user_id', 'fecha_impresion',
        'categoria', 'codigo_acta', 'hoja_ruta',
        'tipo_documento', 'ejemplares', 'pdf_path', 'descripcion'
    ];
    
    protected $casts = [
        'fecha_impresion' => 'datetime'
    ];
    
    public function registro()
    {
        return $this->belongsTo(Registro::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

