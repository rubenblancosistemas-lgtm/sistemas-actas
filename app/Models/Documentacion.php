<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Documentacion extends Model
{
    use HasFactory;

    protected $table = 'documentacion';

    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo',
        'rol_requerido',
        'categoria',
        'archivo_path',
        'video_url',
        'thumbnail_path',
        'archivos_extra',
        'orden',
        'activo',
        'vistas',
    ];

    protected $casts = [
        'activo'          => 'boolean',
        'vistas'          => 'integer',
        'orden'           => 'integer',
        'archivos_extra'  => 'array',
    ];

    /* ══════════════════════════════════════════════
     |  SCOPES
     ══════════════════════════════════════════════ */

    /** Solo documentos marcados como activos */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Filtra por rol: devuelve los de rol 'all' más los del rol exacto.
     * Si el usuario es admin, ve todo.
     */
    public function scopeParaRol($query, string $rol)
    {
        if ($rol === 'admin') {
            return $query; // admin ve todo
        }

        return $query->where(function ($q) use ($rol) {
            $q->whereNull('rol_requerido')
              ->orWhere('rol_requerido', 'all')
              ->orWhere('rol_requerido', $rol);
        });
    }

    /** Filtra por tipo */
    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /** Filtra por categoría */
    public function scopeCategoria($query, string $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /* ══════════════════════════════════════════════
     |  MÉTODOS
     ══════════════════════════════════════════════ */

    /** Incrementa el contador de vistas de forma segura */
    public function incrementarVista(): void
    {
        $this->increment('vistas');
    }

    /* ══════════════════════════════════════════════
     |  ACCESSORS
     ══════════════════════════════════════════════ */

    /** URL pública del thumbnail (o null si no existe) */
    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path
            ? Storage::url($this->thumbnail_path)
            : null;
    }

    /** URL pública del archivo principal (PDF, Word…) */
    public function getArchivoUrlAttribute(): ?string
    {
        return $this->archivo_path
            ? Storage::url($this->archivo_path)
            : null;
    }

    /** Nombre legible del tipo */
    public function getTipoLabelAttribute(): string
    {
        return [
            'manual'   => 'Manual',
            'video'    => 'Video',
            'tutorial' => 'Tutorial',
            'faq'      => 'FAQ',
            'imagen'   => 'Imagen',
        ][$this->tipo] ?? ucfirst($this->tipo);
    }

    /** Nombre legible de la categoría */
    public function getCategoriaLabelAttribute(): string
    {
        return [
            'contratos' => 'Contratos',
            'tramites'  => 'Trámites',
            'actas'     => 'Actas de Entrega',
            'reportes'  => 'Reportes',
            'usuarios'  => 'Gestión de Usuarios',
            'general'   => 'General',
        ][$this->categoria] ?? ucfirst($this->categoria);
    }
}