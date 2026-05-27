<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActaDocumento extends Model
{
    use HasFactory;

    /**
     * La tabla asociada al modelo.
     *
     * @var string
     */
    protected $table = 'acta_documentos';

    /**
     * Los atributos que son asignables masivamente.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'acta_id',
        'tipo_documento',
        'nombre_documento',
        'numero_documento',
        'codigo_adicional',
        'cantidad_ejemplares',
        'tipo_copia',
        'orden',
    ];

    /**
     * Los atributos que deberían ser convertidos a tipos nativos.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cantidad_ejemplares' => 'integer',
            'orden' => 'integer',
        ];
    }

    /**
     * Obtener el acta a la que pertenece este documento.
     */
    public function acta(): BelongsTo
    {
        return $this->belongsTo(Acta::class);
    }

    /**
     * Scope para ordenar documentos por su orden de aparición.
     */
    public function scopeOrdenados($query)
    {
        return $query->orderBy('orden');
    }

    /**
     * Obtener el texto formateado para mostrar en el PDF.
     * Ej: "CONTRATO ADMINISTRATIVO DE OBRA Nº 555/25 (2 ejemplares)"
     */
    public function getDescripcionCompletaAttribute(): string
    {
        $ejemplar = $this->cantidad_ejemplares == 1 ? 'ejemplar' : 'ejemplares';
        
        return sprintf(
            '%s %s (%d %s)',
            strtoupper($this->tipo_documento),
            $this->nombre_documento,
            $this->cantidad_ejemplares,
            $ejemplar
        );
    }

    /**
     * Verificar si tiene código adicional.
     */
    public function tieneCodigoAdicional(): bool
    {
        return !empty($this->codigo_adicional);
    }

    /**
     * Verificar si es copia simple (para el texto del PDF).
     */
    public function esCopiaSimple(): bool
    {
        return strtolower($this->tipo_copia) === 'copia simple';
    }

    /**
     * Verificar si es fotostática legalizada (para el texto del PDF).
     */
    public function esFotostaticaLegalizada(): bool
    {
        return strtolower($this->tipo_copia) === 'fotostática legalizada';
    }
}