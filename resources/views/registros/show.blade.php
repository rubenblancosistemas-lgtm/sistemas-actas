@extends('layouts.app')

@section('contenido')
@php
    // 🔍 VALIDACIÓN: Verificar que $registro exista
    if (!isset($registro) || !$registro) {
        abort(404, 'Registro no encontrado. Verifica la URL o el controlador.');
    }
@endphp

<div class="row">
    <div class="col-md-8">
        <!-- 📋 Datos del Contrato -->
        <div class="card"><div class="card-body">
            <p><strong>Contrato:</strong> {{ $registro->numero_contrato }}</p>
            <p><strong>Código:</strong> {{ $registro->codigo_identificacion }}</p>
            <p><strong>Tipo:</strong> {{ $registro->tipoContrato->nombre }}</p>
            <p><strong>Empresa:</strong> {{ $registro->empresa->nombre }}</p>
            <p><strong>Objeto:</strong> {{ $registro->objeto_proyecto ?? 'N/A' }}</p>
            <p><strong>Monto:</strong> Bs. {{ number_format($registro->monto, 2) }}</p>
            <p><strong>Al Contrato:</strong> {{ $registro->al_contrato ?? 'N/A' }}</p>
            
            <!-- 🔍 DEBUG: Mostrar ID para verificar -->
            <p class="text-muted small mt-2">
                <i class="bi bi-info-circle"></i> 
                ID del registro: <strong>{{ $registro->id }}</strong>
            </p>
        </div></div>
        
        <!-- 📜 Lista de Actas -->
        <div class="card mt-3">
            <div class="card-header bg-secondary text-white">📜 Actas de Entrega</div>
            <div class="card-body">
             
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Hoja Ruta</th>
                            <th>Fecha</th>
                            <th>Documento</th>
                            <th>Ej.</th>
                            <th>PDF</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registro->actas as $a)
                        <tr>
                            <td>{{ $a->codigo_acta }}</td>
                            <td>{{ $a->hoja_ruta }}</td>
                            <td>{{ $a->fecha_entrega_formateada ?? $a->fecha_entrega }}</td>
                            <td>{{ $a->tipo_documento }}</td>
                            <td>{{ $a->ejemplares }}</td>
                            <td>
                                <a href="{{ route('actas.imprimir', $a) }}" target="_blank" class="btn btn-sm btn-outline-dark">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                        @empty 
                        <tr><td colspan="6" class="text-center">Sin actas registradas</td></tr> 
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- ➕ Formulario: Nueva Acta -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-plus-circle me-2"></i>➕ Nueva Acta
            </div>
            <div class="card-body">
                <form action="{{ route('actas.store', $registro) }}" method="POST">
                    @csrf

                    <!-- ✅ Campo oculto con ID del contrato para respaldo -->
                    <input type="hidden" name="registro_id" value="{{ $registro->id }}">

                    @if(!$registro)
                    <div class="alert alert-danger">ERROR: Registro no encontrado</div>
                    @endif
                    
                    <div class="row g-3">
                        <!-- Fila 1: Código Acta y Hoja Ruta -->
                        <div class="col-12">
                            <label class="form-label fw-bold small">Código Acta <span class="text-danger">*</span></label>
                            <input type="text" name="codigo_acta" class="form-control form-control-sm" 
                                placeholder="Ej: UAC/AL/Nº 001/GAMEA-71514-2025" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Hoja Ruta <span class="text-danger">*</span></label>
                            <input type="text" name="hoja_ruta" class="form-control form-control-sm" 
                                placeholder="Ej: GAMEA-71514-2025" required>
                        </div>

                        <!-- Fila 2: Fecha y Hora -->
                        <div class="col-6">
                            <label class="form-label fw-bold small">Fecha Entrega <span class="text-danger">*</span></label>
                            <input type="date" name="fecha_entrega" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Hora Entrega <span class="text-danger">*</span></label>
                            <input type="time" name="hora_entrega" class="form-control form-control-sm" required>
                        </div>

                        <!-- Fila 3: Documento -->
                        <div class="col-12">
                            <label class="form-label fw-bold small">Tipo Documento <span class="text-danger">*</span></label>
                            <input type="text" name="tipo_documento" class="form-control form-control-sm" 
                                placeholder="Ej: CONTRATO ADMINISTRATIVO DE OBRA" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Nº Documento <span class="text-danger">*</span></label>
                            <input type="text" name="numero_documento" class="form-control form-control-sm" 
                                placeholder="Ej: N°535/23" required>
                        </div>

                        <!-- Fila 4: Ejemplares y Receptor -->
                        <div class="col-4">
                            <label class="form-label fw-bold small">Ejemplares <span class="text-danger">*</span></label>
                            <input type="number" name="ejemplares" class="form-control form-control-sm" min="1" value="1" required>
                        </div>
                        <div class="col-8">
                            <label class="form-label fw-bold small">Nombre Receptor</label>
                            <input type="text" name="nombre_receptor" class="form-control form-control-sm" placeholder="Nombre completo">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">C.I. Receptor</label>
                            <input type="text" name="ci_receptor" class="form-control form-control-sm" placeholder="Cédula de identidad">
                        </div>

                        <!-- Fila 5: Nota Legal -->
                        <div class="col-12">
                            <label class="form-label fw-bold small">Nota Legal <small class="text-muted">(Opcional)</small></label>
                            <textarea name="nota_legal" class="form-control form-control-sm" rows="2" 
                                placeholder="Ej: Se entrega en cumplimiento del artículo 24 de la CPE..."></textarea>
                        </div>

                        <!-- Botón Guardar -->
                        <div class="col-12 mt-3">
                            <button type="submit" class="btn btn-success w-100 fw-bold btn-sm">
                                <i class="bi bi-save me-1"></i> Guardar Acta
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 🔍 Script para debug en consola -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('🔍 DEBUG - Registro ID:', '{{ $registro->id }}');
    console.log('🔍 DEBUG - URL actual:', window.location.href);
});
</script>
@endsection