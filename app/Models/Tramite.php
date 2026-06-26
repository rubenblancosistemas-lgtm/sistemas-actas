<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache; // ✅ CORREGIDO: estaba "Iluminate"

class Tramite extends Model
{
    // ============================================
    // CONFIGURACIÓN DEL MODELO
    // ============================================
    
    /**
     * Los atributos que son asignables masivamente.
     *
     * @var array<int, string>
     */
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
        'tipo',
        'impreso',
        'fecha_impresion',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos nativos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'vias' => 'array',
        'documentos_solicitados' => 'array',
        'fecha_emision' => 'date',
        'fecha_recepcion' => 'date',
        'fecha_impresion' => 'datetime',
        'impreso' => 'boolean',
    ];

    // ============================================
    // EVENTOS DEL MODELO (BOOT)
    // ============================================
    
    /**
     * Bootstrap del modelo - Eventos automáticos.
     * Limpia el caché de reportes cuando cambia un trámite.
     */
    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('reportes_completos_v2');
        });
        
        static::deleted(function () {
            Cache::forget('reportes_completos_v2');
        });
    }

    // ============================================
    // ACCESSORS Y MUTATORS
    // ============================================
    
    /**
     * Accessor para documentos_solicitados (maneja JSON o array).
     */
    public function getDocumentosSolicitadosAttribute($value): array
    {
        if (is_null($value)) {
            return [];
        }
        
        if (is_array($value)) {
            return $value;
        }
        
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
            
            return [];
        }
        
        return [];
    }

    /**
     * Obtener el destinatario principal (para trámites dirigidos).
     */
    public function getDestinatarioPrincipalAttribute(): ?array
    {
        return [
            'nombre' => $this->destinatario_nombre,
            'cargo' => $this->destinatario_cargo,
            'unidad' => $this->destinatario_unidad,
        ];
    }

    /**
     * Obtener la vista de impresión correspondiente según el tipo.
     */
    public function getVistaImpresionAttribute(): string
    {
        return $this->esDirigido() 
            ? 'tramites.imprimir-dirigido' 
            : 'tramites.imprimir-vias';
    }

    // ============================================
    // RELACIONES
    // ============================================
    
    /**
     * Relación con Registro (Contrato).
     */
    public function registro(): BelongsTo
    {
        return $this->belongsTo(Registro::class);
    }

    /**
     * Relación con User (Usuario que creó el trámite).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con TramiteAdjunto (Archivos adjuntos).
     */
    public function adjuntos(): HasMany
    {
        return $this->hasMany(TramiteAdjunto::class);
    }

    /**
     * Relación con TramiteVia (Hoja de ruta / vías intermedias).
     */
    public function rutas(): HasMany
    {
        return $this->hasMany(TramiteVia::class)->orderBy('orden');
    }

    /**
     * Alias para rutas() (compatibilidad con código antiguo).
     */
    public function vias(): HasMany
    {
        return $this->rutas();
    }

    // ============================================
    // SCOPES (FILTROS REUTILIZABLES)
    // ============================================
    
    /**
     * Scope: Obtener solo las vías intermedias (no destinatario final).
     */
    public function scopeViasIntermedias($query)
    {
        return $query->whereHas('rutas', fn($q) => $q->where('tipo', 'via'));
    }

    /**
     * Scope: Obtener trámites por tipo (vias o dirigido).
     */
    public function scopePorTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope: Obtener trámites impresos.
     */
    public function scopeImpresos($query)
    {
        return $query->where('impreso', true);
    }

    /**
     * Scope: Obtener trámites no impresos.
     */
    public function scopeNoImpresos($query)
    {
        return $query->where('impreso', false);
    }

    // ============================================
    // MÉTODOS ESTÁTICOS
    // ============================================
    
    /**
     * Generar número CITE automático con formato institucional.
     * Ej: GAMEA/UAC/NOT-0001/2026
     */
    public static function generarNumeroCite(): string
    {
        $ultimoTramite = self::latest()->first();
        
        if ($ultimoTramite && preg_match('/-(\d+)\//', $ultimoTramite->numero_cite, $coincidencias)) {
            $numero = intval($coincidencias[1]) + 1;
        } else {
            $numero = 1;
        }
        
        $anio = date('Y');
        $numeroFormateado = str_pad($numero, 4, '0', STR_PAD_LEFT);
        
        return "GAMEA/UAC/NOT-{$numeroFormateado}/{$anio}";
    }

    // ============================================
    // MÉTODOS DE INSTANCIA
    // ============================================
    
    /**
     * Verificar si el trámite tiene vías intermedias.
     */
    public function tieneViasIntermedias(): bool
    {
        return $this->rutas()->where('tipo', 'via')->exists();
    }

    /**
     * Verificar si es un trámite dirigido (sin vías intermedias).
     */
    public function esDirigido(): bool
    {
        return $this->tipo === 'dirigido';
    }

    /**
     * Verificar si es un trámite por vías (hoja de ruta).
     */
    public function esPorVias(): bool
    {
        return $this->tipo === 'vias';
    }
}