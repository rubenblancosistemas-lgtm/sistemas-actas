@extends('layouts.app')

@section('contenido')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">
                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                Nueva Acta de Entrega
            </h3>
            <p class="text-muted mb-0">Registro de entrega de documentación</p>
        </div>
        <a href="{{ route('registros.show', $registro) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Volver al Contrato
        </a>
        <a href="{{ route('registros.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i> Volver al Registro de Contratos
        </a>
    </div>

    <form action="{{ route('actas.store', $registro) }}" method="POST">
        @csrf
        
        <div class="row">
            <!-- Columna Izquierda - Datos del Acta -->
            <div class="col-lg-8">
                
                <!-- 📋 Datos Principales del Acta -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Datos del Acta</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-bold">N° de Acta *</label>
                                <input type="text" name="numero_acta" class="form-control @error('numero_acta') is-invalid @enderror" 
                                       placeholder="001" value="{{ old('numero_acta') }}" required>
                                @error('numero_acta')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-8 mb-3">
                                <label class="form-label fw-bold">Código Interno *</label>
                                <input type="text" name="codigo_interno" class="form-control @error('codigo_interno') is-invalid @enderror" 
                                       placeholder="UAC/AL/Nº 001/GAMEA-71514-2025" value="{{ old('codigo_interno') }}" required>
                                @error('codigo_interno')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Hoja de Ruta *</label>
                                <input type="text" name="hoja_ruta" class="form-control @error('hoja_ruta') is-invalid @enderror" 
                                       placeholder="GAMEA-71514-2025" value="{{ old('hoja_ruta') }}" required>
                                @error('hoja_ruta')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Ciudad *</label>
                                <input type="text" name="ciudad" class="form-control @error('ciudad') is-invalid @enderror" 
                                       value="{{ old('ciudad', 'El Alto') }}" required>
                                @error('ciudad')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <h6 class="fw-bold mb-3">Fecha y Hora de Entrega</h6>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Hora *</label>
                                <input type="time" name="hora_entrega" class="form-control @error('hora_entrega') is-invalid @enderror" 
                                       value="{{ old('hora_entrega') }}" required>
                                @error('hora_entrega')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Día *</label>
                                <input type="number" name="dia_entrega" class="form-control @error('dia_entrega') is-invalid @enderror" 
                                       placeholder="14" min="1" max="31" value="{{ old('dia_entrega') }}" required>
                                @error('dia_entrega')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Mes *</label>
                                <select name="mes_entrega" class="form-select @error('mes_entrega') is-invalid @enderror" required>
                                    <option value="">Seleccione</option>
                                    <option value="ENERO" {{ old('mes_entrega') == 'ENERO' ? 'selected' : '' }}>Enero</option>
                                    <option value="FEBRERO" {{ old('mes_entrega') == 'FEBRERO' ? 'selected' : '' }}>Febrero</option>
                                    <option value="MARZO" {{ old('mes_entrega') == 'MARZO' ? 'selected' : '' }}>Marzo</option>
                                    <option value="ABRIL" {{ old('mes_entrega') == 'ABRIL' ? 'selected' : '' }}>Abril</option>
                                    <option value="MAYO" {{ old('mes_entrega') == 'MAYO' ? 'selected' : '' }}>Mayo</option>
                                    <option value="JUNIO" {{ old('mes_entrega') == 'JUNIO' ? 'selected' : '' }}>Junio</option>
                                    <option value="JULIO" {{ old('mes_entrega') == 'JULIO' ? 'selected' : '' }}>Julio</option>
                                    <option value="AGOSTO" {{ old('mes_entrega') == 'AGOSTO' ? 'selected' : '' }}>Agosto</option>
                                    <option value="SEPTIEMBRE" {{ old('mes_entrega') == 'SEPTIEMBRE' ? 'selected' : '' }}>Septiembre</option>
                                    <option value="OCTUBRE" {{ old('mes_entrega') == 'OCTUBRE' ? 'selected' : '' }}>Octubre</option>
                                    <option value="NOVIEMBRE" {{ old('mes_entrega') == 'NOVIEMBRE' ? 'selected' : '' }}>Noviembre</option>
                                    <option value="DICIEMBRE" {{ old('mes_entrega') == 'DICIEMBRE' ? 'selected' : '' }}>Diciembre</option>
                                </select>
                                @error('mes_entrega')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label fw-bold">Año *</label>
                                <input type="number" name="anio_entrega" class="form-control @error('anio_entrega') is-invalid @enderror" 
                                       placeholder="2025" min="2020" max="2030" value="{{ old('anio_entrega', date('Y')) }}" required>
                                @error('anio_entrega')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 📄 Documentos Entregados -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="bi bi-files me-2"></i>Documentos Entregados</h6>
                        <button type="button" class="btn btn-sm btn-light" onclick="agregarDocumento()">
                            <i class="bi bi-plus-lg me-1"></i>Agregar Documento
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="documentos-container">
                            @if(old('documentos'))
                                @foreach(old('documentos') as $index => $doc)
                                    @include('actas.documento_field', ['index' => $index, 'doc' => $doc])
                                @endforeach
                            @else
                                <div class="documento-item card mb-3 border">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Documento #<span class="doc-number">1</span></h6>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="eliminarDocumento(this)">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Tipo de Documento *</label>
                                                <select name="documentos[0][tipo_documento]" class="form-select" required>
                                                    <option value="">Seleccione</option>
                                                    <option value="CONTRATO ADMINISTRATIVO" selected>Contrato Administrativo</option>
                                                    <option value="CONTRATO MODIFICATORIO">Contrato Modificatorio</option>
                                                    <option value="RESOLUCION">Resolución</option>
                                                    <option value="INFORME">Informe</option>
                                                    <option value="EXPEDIENTE">Expediente</option>
                                                    <option value="LEY MUNICIPAL">Ley Municipal</option>
                                                    <option value="MEMORANDUM">Memorándum</option>
                                                    <option value="NOTA">Nota</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Nombre del Documento *</label>
                                                <input type="text" name="documentos[0][nombre_documento]" class="form-control" 
                                                       value="DE OBRA" required>
                                            </div>
                                            
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Número de Documento *</label>
                                                <input type="text" name="documentos[0][numero_documento]" class="form-control" 
                                                       value="{{ $registro->numero_contrato }}" required>
                                            </div>
                                            
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Código Adicional</label>
                                                <input type="text" name="documentos[0][codigo_adicional]" class="form-control" 
                                                       value="{{ $registro->codigo_identificacion }}">
                                            </div>
                                            
                                            <div class="col-md-2 mb-3">
                                                <label class="form-label">Cant. Ejemplares *</label>
                                                <input type="number" name="documentos[0][cantidad_ejemplares]" class="form-control" 
                                                       min="1" value="1" required>
                                            </div>
                                            
                                            <div class="col-md-2 mb-3">
                                                <label class="form-label">Tipo de Copia *</label>
                                                <select name="documentos[0][tipo_copia]" class="form-select" required>
                                                    <option value="Fotostática legalizada" selected>Fotostática legalizada</option>
                                                    <option value="Copia simple">Copia simple</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <!-- Columna Derecha - Destinatario -->
            <div class="col-lg-4">
                
                <!-- 👤 Datos del Destinatario -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-warning">
                        <h6 class="mb-0"><i class="bi bi-person me-2"></i>Destinatario</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nombre Completo *</label>
                            <input type="text" name="nombre_destinatario" class="form-control @error('nombre_destinatario') is-invalid @enderror" 
                                   placeholder="JUAN CARLOS MAMANI FLORES" value="{{ old('nombre_destinatario') }}" required>
                            @error('nombre_destinatario')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="text-muted">Se convertirá a mayúsculas automáticamente</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">C.I. (Carnet de Identidad) *</label>
                            <input type="text" name="ci_destinatario" class="form-control @error('ci_destinatario') is-invalid @enderror" 
                                   placeholder="1234567" value="{{ old('ci_destinatario') }}" required>
                            @error('ci_destinatario')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <!-- ℹ️ Información del Contrato -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="bi bi-file-earmark me-2"></i>Contrato Asociado</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2"><strong>N° Contrato:</strong> {{ $registro->numero_contrato }}</p>
                        <p class="mb-2"><strong>Código:</strong> {{ $registro->codigo_identificacion }}</p>
                        <p class="mb-2"><strong>Empresa:</strong> {{ Str::limit($registro->empresa->nombre, 50) }}</p>
                        <p class="mb-0"><strong>Monto:</strong> Bs. {{ number_format($registro->monto, 2) }}</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('registros.show', $registro) }}" class="btn btn-outline-secondary">
                <i class="bi bi-x-circle me-2"></i>Cancelar
            </a>
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-check-circle me-2"></i>Registrar Acta de Entrega
            </button>
        </div>
    </form>
</div>

<!-- Partial para campos de documento -->
@push('scripts')
<script>
let documentoIndex = {{ old('documentos') ? count(old('documentos')) : 1 }};

function agregarDocumento() {
    const container = document.getElementById('documentos-container');
    const index = documentoIndex++;
    
    const html = `
        <div class="documento-item card mb-3 border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Documento #<span class="doc-number">${index + 1}</span></h6>
                    <button type="button" class="btn btn-sm btn-danger" onclick="eliminarDocumento(this)">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tipo de Documento *</label>
                        <select name="documentos[${index}][tipo_documento]" class="form-select" required>
                            <option value="">Seleccione</option>
                            <option value="CONTRATO ADMINISTRATIVO">Contrato Administrativo</option>
                            <option value="CONTRATO MODIFICATORIO">Contrato Modificatorio</option>
                            <option value="RESOLUCION">Resolución</option>
                            <option value="INFORME">Informe</option>
                            <option value="EXPEDIENTE">Expediente</option>
                            <option value="LEY MUNICIPAL">Ley Municipal</option>
                            <option value="MEMORANDUM">Memorándum</option>
                            <option value="NOTA">Nota</option>
                        </select>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nombre del Documento *</label>
                        <input type="text" name="documentos[${index}][nombre_documento]" class="form-control" 
                               placeholder="Ej: DE OBRA" required>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Número de Documento *</label>
                        <input type="text" name="documentos[${index}][numero_documento]" class="form-control" 
                               placeholder="Ej: 555/25" required>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Código Adicional</label>
                        <input type="text" name="documentos[${index}][codigo_adicional]" class="form-control" 
                               placeholder="Ej: ANPE/SADM-8/O/065/25">
                    </div>
                    
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Cant. Ejemplares *</label>
                        <input type="number" name="documentos[${index}][cantidad_ejemplares]" class="form-control" 
                               min="1" value="1" required>
                    </div>
                    
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Tipo de Copia *</label>
                        <select name="documentos[${index}][tipo_copia]" class="form-select" required>
                            <option value="Fotostática legalizada">Fotostática legalizada</option>
                            <option value="Copia simple">Copia simple</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
}

function eliminarDocumento(button) {
    const items = document.querySelectorAll('.documento-item');
    if (items.length > 1) {
        button.closest('.documento-item').remove();
        actualizarNumeros();
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Mínimo un documento',
            text: 'Debe haber al menos un documento en el acta',
            confirmButtonColor: '#ffc107'
        });
    }
}

function actualizarNumeros() {
    const items = document.querySelectorAll('.documento-item');
    items.forEach((item, index) => {
        item.querySelector('.doc-number').textContent = index + 1;
    });
}
</script>
@endpush
@endsection