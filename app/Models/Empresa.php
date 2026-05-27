<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Empresa extends Model
{
    use LogsActivity;
    
    protected $fillable = ['nombre'];
    public function registros() { return $this->hasMany(Registro::class); }
}
