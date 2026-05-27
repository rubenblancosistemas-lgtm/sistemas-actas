<?php

namespace App\Models;

// 1. Importar el Trait de Spatie (OBLIGATORIO)
use Spatie\Permission\Traits\HasRoles;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\LogsActivity;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, LogsActivity; // 2. Agregar HasRoles aquí

    protected $fillable = [
        'name',
        'email',
        'password',
        'cargo',
        'unidad',
        'estado'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // 3. ELIMINAR TODAS ESTAS FUNCIONES MANUALES:
    // public function roles() ... ❌ BORRADO
    // public function hasRole() ... ❌ BORRADO
    // public function assignRole() ... ❌ BORRADO
    // El Trait HasRoles ya las incluye automáticamente y usa la tabla correcta.
}
