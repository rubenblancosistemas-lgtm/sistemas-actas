<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\LogsActivity;
use Carbon\Carbon;

class Acta extends Model
{
    use LogsActivity;

    /**
     * Campos que pueden ser asignados masivamente
     */
    protected $fillable = [
        'numero_acta',
        'codigo_interno',
        'hoja_ruta',
        'ciudad',
        'hora_entrega',
        'dia_entrega',
        'mes_entrega',
        'anio_entrega',
        'nombre_destinatario',
        'ci_destinatario',
        'registro_id',
    ];

    /**
     * Accessors que siempre se incluyen al serializar
     */
    protected $appends = [
        'fecha_entrega',
        'fecha_entrega_formateada',
        'codigo_acta',
        'tipo_documento',
        'ejemplares',
    ];

    /**
     * Mapeo de meses en español a números
     */
    private const MESES_MAP = [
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

    // ==========================================
    // RELACIONES
    // ==========================================

    /**
     * Relación con documentos del acta
     */
    public function documentos(): HasMany
    {
        return $this->hasMany(ActaDocumento::class)->orderBy('orden');
    }

    /**
     * Relación con el registro/contrato
     */
    public function registro(): BelongsTo
    {
        return $this->belongsTo(Registro::class);
    }

    // ==========================================
    // ACCESSORS
    // ==========================================

    /**
     * Fecha de entrega en formato original (18/JUNIO/2026)
     */
    public function getFechaEntregaAttribute(): ?string
    {
        if (!$this->tieneFechaCompleta()) {
            return null;
        }

        return sprintf(
            '%02d/%s/%04d',
            $this->dia_entrega,
            $this->mes_entrega,
            $this->anio_entrega
        );
    }

    /**
     * Fecha de entrega formateada (18/06/2026) - RECOMENDADO
     */
    public function getFechaEntregaFormateadaAttribute(): ?string
    {
        if (!$this->tieneFechaCompleta()) {
            return null;
        }

        return sprintf(
            '%02d/%02d/%04d',
            $this->dia_entrega,
            $this->getMesNumero(),
            $this->anio_entrega
        );
    }

    /**
     * Obtiene la fecha como instancia Carbon
     */
    public function getFechaCarbonAttribute(): ?Carbon
    {
        if (!$this->tieneFechaCompleta()) {
            return null;
        }

        try {
            $fecha = Carbon::create(
                $this->anio_entrega,
                $this->getMesNumero(),
                $this->dia_entrega
            );

            // Si hay hora, agregarla
            if ($this->hora_entrega) {
                $fecha->setTimeFromTimeString($this->hora_entrega);
            }

            return $fecha;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Fecha y hora completa formateada
     */
    public function getFechaHoraCompletaAttribute(): ?string
    {
        $fecha = $this->fecha_entrega_formateada;
        
        if (!$fecha) {
            return null;
        }

        if ($this->hora_entrega) {
            return sprintf('%s %s', $fecha, $this->hora_entrega);
        }

        return $fecha;
    }

    /**
     * Alias de código_interno
     */
    public function getCodigoActaAttribute(): ?string
    {
        return $this->codigo_interno;
    }

    /**
     * Tipo del primer documento (para compatibilidad)
     * ⚠️ NOTA: Esto carga todos los documentos, úsalo con precaución
     */
    public function getTipoDocumentoAttribute(): ?string
    {
        return $this->documentos->first()->tipo_documento ?? null;
    }

    /**
     * Total de ejemplares de todos los documentos
     */
    public function getEjemplaresAttribute(): int
    {
        return $this->documentos->sum('cantidad_ejemplares');
    }

    // ==========================================
    // MÉTODOS AUXILIARES
    // ==========================================

    /**
     * Verifica si tiene fecha completa
     */
    private function tieneFechaCompleta(): bool
    {
        return $this->dia_entrega 
            && $this->mes_entrega 
            && $this->anio_entrega;
    }

    /**
     * Convierte el nombre del mes a número
     */
    private function getMesNumero(): int
    {
        $mes = strtoupper(trim($this->mes_entrega));
        return self::MESES_MAP[$mes] ?? (int) $this->mes_entrega;
    }

    // ==========================================
    // SCOPES (Consultas reutilizables)
    // ==========================================

    /**
     * Scope para filtrar por registro
     */
    public function scopePorRegistro($query, $registroId)
    {
        return $query->where('registro_id', $registroId);
    }

    /**
     * Scope para ordenar por fecha de entrega
     */
    public function scopeOrdenarPorFecha($query, $direccion = 'desc')
    {
        return $query->orderBy('anio_entrega', $direccion)
                    ->orderByRaw("
                        FIELD(mes_entrega, 
                            'ENERO', 'FEBRERO', 'MARZO', 'ABRIL', 
                            'MAYO', 'JUNIO', 'JULIO', 'AGOSTO', 
                            'SEPTIEMBRE', 'OCTUBRE', 'NOVIEMBRE', 'DICIEMBRE'
                        ) {$direccion}
                    ")
                    ->orderBy('dia_entrega', $direccion);
    }

    /**
     * Scope para actas del año actual
     */
    public function scopeDelAnioActual($query)
    {
        return $query->where('anio_entrega', date('Y'));
    }

    // ==========================================
    // MÉTODOS DE INSTANCIA
    // ==========================================

    /**
     * Verifica si el acta es reciente (últimos 30 días)
     */
    public function esReciente(): bool
    {
        $fecha = $this->fecha_carbon;
        return $fecha && $fecha->diffInDays(now()) <= 30;
    }

    /**
     * Obtiene el nombre del mes en español
     */
    public function getNombreMes(): ?string
    {
        return $this->mes_entrega ? strtoupper($this->mes_entrega) : null;
    }

    /**
     * Formatea la fecha para mostrar en PDF
     */
    public function fechaParaPdf(): string
    {
        if (!$this->tieneFechaCompleta()) {
            return 'Fecha no disponible';
        }

        return sprintf(
            '%d de %s de %d',
            $this->dia_entrega,
            ucfirst(strtolower($this->mes_entrega)),
            $this->anio_entrega
        );
    }
}