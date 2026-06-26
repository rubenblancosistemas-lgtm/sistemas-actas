<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Documentacion extends Model
{
    use HasFactory;

    /* ══════════════════════════════════════════════
     |  PROPIEDADES
     ══════════════════════════════════════════════ */

    protected $table = 'documentacion';

    protected $fillable = [
        'activo',
        'archivos_extra',
        'archivo_path',
        'categoria',
        'descripcion',
        'orden',
        'rol_requerido',
        'thumbnail_path',
        'tipo',
        'titulo',
        'video_url',
        'vistas',
    ];

    protected $casts = [
        'activo'         => 'boolean',
        'archivos_extra' => 'array',
        'orden'          => 'integer',
        'vistas'         => 'integer',
    ];

    /* ══════════════════════════════════════════════
     |  ACCESSORS
     ══════════════════════════════════════════════ */

    /** URL pública del archivo principal (PDF, Word…) */
    public function getArchivoUrlAttribute(): ?string
    {
        return $this->archivo_path
            ? Storage::url($this->archivo_path)
            : null;
    }

    /** Nombre legible de la categoría */
    public function getCategoriaLabelAttribute(): string
    {
        return [
            'actas'     => 'Actas de Entrega',
            'contratos' => 'Contratos',
            'general'   => 'General',
            'reportes'  => 'Reportes',
            'tramites'  => 'Trámites',
            'usuarios'  => 'Gestión de Usuarios',
        ][$this->categoria] ?? ucfirst($this->categoria);
    }

    /** URL pública del thumbnail (o null si no existe) */
    public function getThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_path
            ? Storage::url($this->thumbnail_path)
            : null;
    }

    /** Nombre legible del tipo */
    public function getTipoLabelAttribute(): string
    {
        return [
            'faq'      => 'FAQ',
            'imagen'   => 'Imagen',
            'manual'   => 'Manual',
            'tutorial' => 'Tutorial',
            'video'    => 'Video',
        ][$this->tipo] ?? ucfirst($this->tipo);
    }

    /* ══════════════════════════════════════════════
     |  SCOPES
     ══════════════════════════════════════════════ */

    /** Solo documentos marcados como activos */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /** Filtra por categoría */
    public function scopeCategoria($query, string $categoria)
    {
        return $query->where('categoria', $categoria);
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

    /* ══════════════════════════════════════════════
     |  MÉTODOS
     ══════════════════════════════════════════════ */

    /** Incrementa el contador de vistas de forma segura */
    public function incrementarVista(): void
    {
        $this->increment('vistas');
    }
}