@extends('adminlte::page')

@section('title', 'Registrar Nuevo Trámite')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --card-shadow: 0 10px 40px rgba(0,0,0,0.08);
        --border-radius-lg: 16px;
        --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .page-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1.5rem 0;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .main-container {
        display: grid;
        grid-template-columns: 1fr 550px;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .form-panel {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--card-shadow);
        overflow: hidden;
    }

    .form-panel .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.25rem;
        font-weight: 700;
        color: #1e293b;
    }

    .form-panel .card-body { padding: 2rem; }

    .preview-panel {
        position: sticky;
        top: 20px;
        height: calc(100vh - 150px);
        display: flex;
        flex-direction: column;
    }

    .preview-container {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--card-shadow);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .preview-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .preview-title { font-weight: 700; display: flex; align-items: center; gap: 0.5rem; }
    .preview-controls { display: flex; gap: 0.5rem; }
    .preview-zoom {
        background: rgba(255,255,255,0.2); border: none; color: white;
        width: 32px; height: 32px; border-radius: 6px; cursor: pointer; transition: all 0.2s;
    }
    .preview-zoom:hover { background: rgba(255,255,255,0.3); }

    .preview-scroll-area {
        flex: 1; overflow-y: auto; padding: 1rem; background: #f1f5f9;
    }
    .preview-scroll-area::-webkit-scrollbar { width: 8px; }
    .preview-scroll-area::-webkit-scrollbar-track { background: #e2e8f0; }
    .preview-scroll-area::-webkit-scrollbar-thumb { background: #667eea; border-radius: 4px; }

    .page-indicator {
        text-align: center; padding: 0.5rem; background: #fef3c7;
        font-size: 0.85rem; font-weight: 600; color: #92400e; border-bottom: 1px solid #fbbf24;
    }

    .document-preview {
        width: 100%; margin: 0 auto; transform-origin: top center; transition: transform 0.2s;
    }

    /* TAMAÑOS DE HOJA DINÁMICOS */
    /* TAMAÑOS DE HOJA DINÁMICOS - CON AJUSTES DE POSICIÓN */
.page-a4 {
    width: 210mm;
    min-height: 297mm;
    background: white;
    padding: 5mm 20mm 5mm 20mm; /* ✅ Superior: 5mm, Inferior: 5mm */
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    font-family: 'Times New Roman', Times, serif;
    font-size: 11pt;
    line-height: 1.5;
    transition: all 0.3s ease;
}

.page-carta {
    width: 215.9mm;
    min-height: 279.4mm;
    background: white;
    padding: 5mm 20mm 5mm 20mm; /* ✅ Superior: 5mm, Inferior: 5mm */
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    font-family: 'Times New Roman', Times, serif;
    font-size: 11pt;
    line-height: 1.5;
    transition: all 0.3s ease;
}

.page-oficio {
    width: 215.9mm;
    min-height: 355.6mm;
    background: white;
    padding: 5mm 20mm 5mm 20mm; /* ✅ Superior: 5mm, Inferior: 5mm */
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    font-family: 'Times New Roman', Times, serif;
    font-size: 11pt;
    line-height: 1.5;
    transition: all 0.3s ease;
}

/* ✅ ENCABEZADO - POSICIÓN SUPERIOR */
.doc-header-img {
    width: 100%;
    height: 100%;
    object-fit: conver;
    margin-bottom: 0.2rem;
    display: block;
}

/* PIE DE PÁGINA - POSICIÓN INFERIOR */
.doc-footer-img {
    width: 100%;
    height: auto;
    max-height: 50px;
    object-fit: contain;
    margin-top: 2.5rem; /* Más espacio arriba para bajarlo */
    display: block;
}

/* Espaciador adicional antes del footer (opcional) */
.footer-spacer {
    height: 60px;
}

    .doc-meta { text-align: right; margin: 1rem 0; font-size: 10pt; }
    .doc-recipients { margin: 1rem 0; }
    .doc-recipient-row { margin-bottom: 0.75rem; display: flex; }
    .doc-recipient-label { width: 40px; font-weight: bold; flex-shrink: 0; }
    .doc-recipient-info { flex: 1; line-height: 1.4; }
    
    /* REFERENCIA ALINEADA A LA DERECHA */
    .doc-reference {
        text-align: right;
        font-weight: bold;
        text-decoration: underline;
        margin: 1rem 0;
    }

    .doc-body { text-align: justify; margin: 1rem 0; }
    .doc-body p { margin-bottom: 0.8rem; text-indent: 2em; }
    .doc-body p:first-of-type { text-indent: 0; }

    .wizard-steps { display: flex; justify-content: space-between; margin-bottom: 1.5rem; padding: 0 1rem; }
    .step { display: flex; flex-direction: column; align-items: center; position: relative; }
    .step-number {
        width: 36px; height: 36px; border-radius: 50%; background: #e2e8f0; color: #64748b;
        display: flex; align-items: center; justify-content: center; font-weight: 700;
        margin-bottom: 0.3rem; border: 3px solid white; transition: var(--transition-smooth);
    }
    .step.active .step-number { background: var(--primary-gradient); color: white; transform: scale(1.1); }
    .step-label { font-size: 0.8rem; color: #64748b; font-weight: 600; }

    .form-label { font-weight: 600; color: #475569; margin-bottom: 0.4rem; font-size: 0.9rem; display: flex; align-items: center; gap: 0.3rem; }
    .form-control, .form-select { border-radius: 8px; border: 2px solid #e2e8f0; padding: 0.6rem 0.8rem; transition: var(--transition-smooth); }
    .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); }

    .via-item {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 2px dashed #0ea5e9; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;
    }
    .via-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; font-weight: 600; color: #0369a1; }

    .btn-gradient {
        background: var(--primary-gradient); border: none; color: white; padding: 0.6rem 1.5rem;
        border-radius: 8px; font-weight: 600; transition: var(--transition-smooth);
    }
    .btn-gradient:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); color: white; }
    .btn-success-gradient {
        background: var(--success-gradient); border: none; color: white; padding: 0.75rem 2rem;
        border-radius: 8px; font-weight: 600;
    }
    .btn-success-gradient:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(17, 153, 142, 0.4); color: white; }

    .page-size-selector {
        background: white;
        border-radius: 8px;
        padding: 0.5rem 1rem;
        margin: 0.5rem;
        border: 2px solid #e2e8f0;
        font-weight: 600;
        color: #475569;
    }

    @media (max-width: 1200px) {
        .main-container { grid-template-columns: 1fr; }
        .preview-panel { position: static; height: auto; }
        .page-a4, .page-carta, .page-oficio { width: 100%; padding: 15mm; }
    }
    @media print {
        .form-panel, .wizard-steps, .preview-controls { display: none !important; }
        .main-container { display: block; }
        .preview-scroll-area { overflow: visible; }
        .page-a4, .page-carta, .page-oficio { box-shadow: none; margin: 0; }
    }
</style>
@stop

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1"><i class="bi bi-file-earmark-plus me-3"></i>Registrar Nuevo Trámite</h2>
                <p class="mb-0 opacity-75">Complete el formulario para crear un nuevo trámite documental</p>
            </div>
            <a href="{{ route('tramites.index') }}" class="btn btn-light btn-lg">
                <i class="bi bi-arrow-left me-2"></i>Volver al Listado
            </a>
        </div>
    </div>
</div>

<div class="container-fluid pb-5">
    <!-- Wizard Steps -->
    <div class="wizard-steps">
        <div class="step active" data-step="1">
            <div class="step-number">1</div>
            <div class="step-label">Datos Generales</div>
        </div>
        <div class="step" data-step="2">
            <div class="step-number">2</div>
            <div class="step-label">Hoja de Ruta</div>
        </div>
        <div class="step" data-step="3">
            <div class="step-number">3</div>
            <div class="step-label">Contenido</div>
        </div>
        <div class="step" data-step="4">
            <div class="step-number">4</div>
            <div class="step-label">Documentos</div>
        </div>
    </div>

    <div class="main-container">
        
        <!-- PANEL IZQUIERDO: Formulario -->
        <div class="form-panel">
            <div class="card-header">
                <i class="bi bi-pencil-square me-2"></i>
                Formulario de Registro
            </div>
            <div class="card-body">
                <form action="{{ route('tramites.store') }}" method="POST" enctype="multipart/form-data" id="formTramite" novalidate>
                    @csrf
                    
                    <!-- PASO 1: Datos Generales -->
                    <div class="form-step active" data-step="1">
                        <h5 class="mb-3">
                            <i class="bi bi-info-circle me-2 text-primary"></i>
                            Datos Generales del Trámite
                        </h5>
                        
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-hash"></i> Número CITE *
                                </label>
                                <input type="text" name="numero_cite" id="numero_cite" 
                                       class="form-control" 
                                       value="{{ old('numero_cite', $numeroCite) }}" readonly>
                                <small class="text-muted">Número de identificación único</small>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-calendar3"></i> Fecha de Emisión *
                                </label>
                                <input type="date" name="fecha_emision" id="fecha_emision" 
                                       class="form-control" 
                                       value="{{ old('fecha_emision', date('Y-m-d')) }}">
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label">
                                    <i class="bi bi-link-45deg"></i> Atención CITE (Ref.)
                                </label>
                                <input type="text" name="referencia" id="referencia" 
                                       class="form-control" 
                                       value="{{ old('referencia') }}" 
                                       placeholder="Ej: SADM-3/LQM/032/2026">
                                <small class="text-muted">CITE de la nota anterior</small>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-gradient" onclick="nextStep(2)">
                                Siguiente <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PASO 2: Hoja de Ruta -->
                    <div class="form-step" data-step="2" style="display: none;">
                        <h5 class="mb-3">
                            <i class="bi bi-diagram-3 me-2 text-info"></i>
                            Hoja de Ruta
                        </h5>
                        
                        <!-- Destinatario Final -->
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-person-check"></i> Destinatario Final (A:) *
                            </label>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <input type="text" name="vias[final][nombre]" id="preview_destinatario" 
                                           class="form-control" placeholder="Nombre completo">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <select name="vias[final][cargo]" id="preview_cargo" class="form-select">
                                        <option value="">Seleccione cargo...</option>
                                        @if(isset($cargos) && $cargos->count() > 0)
                                            @foreach($cargos as $cargo)
                                                <option value="{{ strtoupper($cargo->nombre) }}">
                                                    {{ strtoupper($cargo->nombre) }}
                                                </option>
                                            @endforeach
                                        @else
                                            <option value="ALCALDE(SA)">ALCALDE(SA)</option>
                                            <option value="DIRECTOR(A)">DIRECTOR(A)</option>
                                            <option value="JEFE DE UNIDAD">JEFE DE UNIDAD</option>
                                            <option value="RESPONSABLE DE UNIDAD">RESPONSABLE DE UNIDAD</option>
                                            <option value="TÉCNICO(A)">TÉCNICO(A)</option>
                                            <option value="ANALISTA">ANALISTA</option>
                                            <option value="ADMINISTRATIVO(A)">ADMINISTRATIVO(A)</option>
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <select name="vias[final][unidad]" id="preview_unidad" class="form-select">
                                        <option value="">Seleccione unidad...</option>
                                        <optgroup label="SECRETARÍAS MUNICIPALES">
                                            <option value="SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS">SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</option>
                                            <option value="SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA">SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA</option>
                                            <option value="SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL">SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL</option>
                                            <option value="SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO">SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO</option>
                                            <option value="SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL">SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL</option>
                                        </optgroup>
                                        <optgroup label="DIRECCIONES">
                                            <option value="DIRECCIÓN DE CONTRATACIONES">DIRECCIÓN DE CONTRATACIONES</option>
                                            <option value="DIRECCIÓN ADMINISTRATIVA">DIRECCIÓN ADMINISTRATIVA</option>
                                            <option value="DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL">DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL</option>
                                            <option value="DIRECCIÓN DEL TESORO MUNICIPAL">DIRECCIÓN DEL TESORO MUNICIPAL</option>
                                            <option value="DIRECCIÓN DE TALENTO HUMANO">DIRECCIÓN DE TALENTO HUMANO</option>
                                            <option value="DIRECCIÓN DE ATENCIÓN CIUDADANA">DIRECCIÓN DE ATENCIÓN CIUDADANA</option>
                                            <option value="UNIDAD DE ARCHIVO CENTRAL">UNIDAD DE ARCHIVO CENTRAL</option>
                                        </optgroup>
                                        <optgroup label="SUB ALCALDÍAS">
                                            <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 1">SUB ALCALDÍA DISTRITO MUNICIPAL 1</option>
                                            <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 2">SUB ALCALDÍA DISTRITO MUNICIPAL 2</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- VÍAS Intermedias -->
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label mb-0">
                                    <i class="bi bi-arrow-right-circle"></i> VÍAS Intermedias
                                </label>
                                <button type="button" class="btn btn-sm btn-info text-white" onclick="agregarVia()">
                                    <i class="bi bi-plus-circle me-1"></i>Agregar VÍA
                                </button>
                            </div>
                            <div id="contenedor-vias">
                                <!-- Las VÍAS se agregan dinámicamente -->
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(1)">
                                <i class="bi bi-arrow-left me-2"></i>Anterior
                            </button>
                            <button type="button" class="btn btn-gradient" onclick="nextStep(3)">
                                Siguiente <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PASO 3: Contenido -->
                    <div class="form-step" data-step="3" style="display: none;">
                        <h5 class="mb-3">
                            <i class="bi bi-card-text me-2 text-success"></i>
                            Contenido del Documento
                        </h5>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-subject"></i> Asunto *
                            </label>
                            <input type="text" name="asunto" id="asunto" 
                                   class="form-control" 
                                   placeholder="Descripción breve del trámite">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-text-paragraph"></i> Cuerpo del Documento *
                            </label>
                            <textarea name="cuerpo_documento" id="cuerpo_documento" 
                                      class="form-control summernote" rows="10"></textarea>
                            <small class="text-muted">Use el editor para agregar tablas, negritas, listas, etc.</small>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(2)">
                                <i class="bi bi-arrow-left me-2"></i>Anterior
                            </button>
                            <button type="button" class="btn btn-gradient" onclick="nextStep(4)">
                                Siguiente <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- PASO 4: Documentos -->
                    <div class="form-step" data-step="4" style="display: none;">
                        <h5 class="mb-3">
                            <i class="bi bi-paperclip me-2 text-warning"></i>
                            Documentos Solicitados
                        </h5>
                        
                        <div id="documentos-container">
                            <div class="documento-item mb-2">
                                <div class="input-group">
                                    <input type="text" name="documentos_solicitados[]" class="form-control" 
                                           placeholder="Descripción del documento requerido" required>
                                    <button type="button" class="btn btn-outline-danger" onclick="eliminarDocumento(this)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="agregarDocumento()">
                            <i class="bi bi-plus-circle me-1"></i>Agregar Documento
                        </button>

                        <div class="mb-4 mt-4">
                            <label class="form-label">
                                <i class="bi bi-file-earmark-contract"></i> Contrato Relacionado (Opcional)
                            </label>
                            <select name="registro_id" class="form-select">
                                <option value="">Seleccione un contrato...</option>
                                @foreach($registros as $registro)
                                    <option value="{{ $registro->id }}">{{ $registro->numero_contrato }} - {{ $registro->empresa }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary" onclick="prevStep(3)">
                                <i class="bi bi-arrow-left me-2"></i>Anterior
                            </button>
                            <button type="submit" class="btn btn-success-gradient">
                                <i class="bi bi-check-circle me-2"></i>Registrar Trámite
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- PANEL DERECHO: Vista Previa -->
        <div class="preview-panel">
            <div class="preview-container">
                <div class="preview-header">
                    <div class="preview-title">
                        <i class="bi bi-eye"></i>
                        Vista Previa en Vivo
                    </div>
                    <div class="preview-controls">
                        <button class="preview-zoom" onclick="zoomPreview(-10)" title="Alejar">
                            <i class="bi bi-zoom-out"></i>
                        </button>
                        <button class="preview-zoom" onclick="resetZoom()" title="Reset">
                            <i class="bi bi-fullscreen"></i>
                        </button>
                        <button class="preview-zoom" onclick="zoomPreview(10)" title="Acercar">
                            <i class="bi bi-zoom-in"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Selector de Tamaño de Hoja -->
                <div class="d-flex justify-content-between align-items-center p-2 bg-light border-bottom">
                    <label class="mb-0 fw-bold ms-2">
                        <i class="bi bi-file-earmark-text me-1"></i> Tamaño de Hoja:
                    </label>
                    <select id="pageSizeSelector" class="page-size-selector" onchange="changePageSize()">
                        <option value="carta" selected>📄 Carta (8.5" x 11")</option>
                        <option value="oficio">📄 Oficio (8.5" x 14")</option>
                        <option value="a4">📄 A4 (210mm x 297mm)</option>
                    </select>
                </div>
                
                <!-- Indicador de Páginas -->
                <div class="page-indicator" id="pageIndicator">
                    📄 Página 1 de 1
                </div>
                
                <!-- Documento Preview -->
                <div class="preview-scroll-area">
                    <div class="document-preview" id="documentPreviewContainer">
                        <div class="page-carta" id="pageA4">
                            
                            <!-- ENCABEZADO CON IMAGEN -->
                            <img src="/imagenes/ENCABEZADO_ARIBA.png" 
                                 class="doc-header-img" 
                                 alt="Encabezado Oficial GAMEA">
                            
                            <!-- Meta -->
                            <div class="doc-meta">
                                <div>El Alto, <span id="preview_fecha">{{ now()->isoFormat('DD [de] MMMM [de] YYYY') }}</span></div>
                                <div><strong>CITE: <span id="preview_cite">{{ $numeroCite }}</span></strong></div>
                            </div>
                            
                            <!-- Destinatario -->
                            <div class="doc-recipients">
                                <div class="doc-recipient-row">
                                    <div class="doc-recipient-label">A:</div>
                                    <div class="doc-recipient-info">
                                        <strong id="preview_destinatario_nombre">ABG. ADRIAN MORALES</strong><br>
                                        <span id="preview_destinatario_cargo">JEFE A</span><br>
                                        <strong id="preview_destinatario_unidad">SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</strong><br>
                                        GOBIERNO AUNTONOMO MUNICIPAL DE EL ALTO
                                    </div>
                                </div>
                                
                                <!-- VÍAS Intermedias Preview -->
                                <div id="preview-vias-container">
                                    <!-- Se llena dinámicamente -->
                                </div>
                            </div>
                            
                            <!-- REFERENCIA ALINEADA A LA DERECHA -->
                            <div class="doc-reference" id="preview_ref_block" style="display: none;">
                                REF.: EN ATENCIÓN A NOTA CON CITE: <span id="preview_referencia"></span>
                            </div>
                            
                            <!-- Cuerpo -->
                            <div class="doc-body">
                                <p><strong>De mi mayor consideración:</strong></p>
                                <div id="preview_cuerpo">
                                    <p>El contenido del documento aparecerá aquí en tiempo real mientras lo escribe en el formulario...</p>
                                </div>
                                <p>Sin otro particular, me despido de usted atentamente.</p>
                            </div>
                            
                            <!-- Espacio para sello -->
                            <div style="height: 120px;"></div>
                            
                            <!-- PIE DE PÁGINA CON IMAGEN -->
                            <img src="/imagenes/ENCABEZADO_BAJA.png" 
                                 class="doc-footer-img" 
                                 alt="Pie de página Oficial GAMEA">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script>
let currentStep = 1;
let currentZoom = 75;
let viaCount = 0;

$(document).ready(function() {
    $('.summernote').summernote({
        height: 300,
        lang: 'es-ES',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'hr']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onChange: function(contents, $editable) {
                updatePreview();
            }
        }
    });
    
    updatePreview();
    setTimeout(() => agregarVia(), 500);
});

function nextStep(step) {
    if (validateStep(currentStep)) {
        document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = 'none';
        document.querySelector(`.step[data-step="${currentStep}"] .step-number`).classList.remove('active');
        
        currentStep = step;
        document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = 'block';
        document.querySelector(`.step[data-step="${currentStep}"] .step-number`).classList.add('active');
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

function prevStep(step) {
    document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = 'none';
    document.querySelector(`.step[data-step="${currentStep}"] .step-number`).classList.remove('active');
    
    currentStep = step;
    document.querySelector(`.form-step[data-step="${currentStep}"]`).style.display = 'block';
    document.querySelector(`.step[data-step="${currentStep}"] .step-number`).classList.add('active');
}

function validateStep(step) {
    if (step === 1) {
        const numeroCite = document.getElementById('numero_cite').value.trim();
        const fechaEmision = document.getElementById('fecha_emision').value;
        
        if (!numeroCite) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El número CITE es obligatorio', confirmButtonColor: '#667eea' });
            return false;
        }
        
        if (!fechaEmision) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'La fecha de emisión es obligatoria', confirmButtonColor: '#667eea' });
            return false;
        }
    }
    
    if (step === 2) {
        const nombreFinal = document.getElementById('preview_destinatario').value.trim();
        const cargoFinal = document.getElementById('preview_cargo').value;
        const unidadFinal = document.getElementById('preview_unidad').value;
        
        if (!nombreFinal) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El nombre del destinatario final es obligatorio', confirmButtonColor: '#667eea' });
            return false;
        }
        
        if (!cargoFinal) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El cargo del destinatario final es obligatorio', confirmButtonColor: '#667eea' });
            return false;
        }
        
        if (!unidadFinal) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'La unidad del destinatario final es obligatoria', confirmButtonColor: '#667eea' });
            return false;
        }
        
        const vias = document.querySelectorAll('.via-item');
        for (let via of vias) {
            const nombre = via.querySelector('input[name*="[nombre]"]')?.value.trim();
            const cargo = via.querySelector('select[name*="[cargo]"]')?.value;
            const unidad = via.querySelector('select[name*="[unidad]"]')?.value;
            
            if (!nombre || !cargo || !unidad) {
                Swal.fire({ icon: 'error', title: 'VÍA Incompleta', text: 'Todas las VÍAS deben tener nombre, cargo y unidad completos', confirmButtonColor: '#667eea' });
                return false;
            }
        }
    }
    
    if (step === 3) {
        const asunto = document.getElementById('asunto').value.trim();
        const cuerpoDocumento = $('.summernote').summernote('code');
        
        if (!asunto) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El asunto es obligatorio', confirmButtonColor: '#667eea' });
            return false;
        }
        
        if (!cuerpoDocumento || cuerpoDocumento === '<p><br></p>' || cuerpoDocumento.trim().length < 10) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El cuerpo del documento es obligatorio y debe tener al menos 10 caracteres', confirmButtonColor: '#667eea' });
            return false;
        }
    }
    
    if (step === 4) {
        const documentos = document.querySelectorAll('input[name="documentos_solicitados[]"]');
        let tieneDocumento = false;
        
        documentos.forEach(doc => { if (doc.value.trim()) tieneDocumento = true; });
        
        if (!tieneDocumento) {
            Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'Debe agregar al menos un documento solicitado', confirmButtonColor: '#667eea' });
            return false;
        }
    }
    
    return true;
}

function updatePreview() {
    const fechaInput = document.getElementById('fecha_emision').value;
    if (fechaInput) {
        const fecha = new Date(fechaInput);
        const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('preview_fecha').textContent = fecha.toLocaleDateString('es-BO', opciones);
    }
    
    const cite = document.getElementById('numero_cite').value;
    if (cite) {
        document.getElementById('preview_cite').textContent = cite;
    }
    
    const nombre = document.getElementById('preview_destinatario').value;
    const cargo = document.getElementById('preview_cargo').value;
    const unidad = document.getElementById('preview_unidad').value;
    
    if (nombre) document.getElementById('preview_destinatario_nombre').textContent = nombre;
    if (cargo) document.getElementById('preview_destinatario_cargo').textContent = cargo;
    if (unidad) document.getElementById('preview_destinatario_unidad').textContent = unidad;
    
    const referencia = document.getElementById('referencia').value;
    if (referencia) {
        document.getElementById('preview_referencia').textContent = referencia;
        document.getElementById('preview_ref_block').style.display = 'block';
    } else {
        document.getElementById('preview_ref_block').style.display = 'none';
    }
    
    const cuerpoContent = $('.summernote').summernote('code');
    if (cuerpoContent && cuerpoContent !== '<p><br></p>') {
        document.getElementById('preview_cuerpo').innerHTML = cuerpoContent;
    }
    
    updateViasPreview();
    calcularPaginas();
}

function updateViasPreview() {
    const container = document.getElementById('preview-vias-container');
    container.innerHTML = '';
    
    const vias = document.querySelectorAll('.via-item');
    vias.forEach((via) => {
        const nombre = via.querySelector('input[name*="[nombre]"]')?.value || '';
        const cargo = via.querySelector('select[name*="[cargo]"]')?.value || '';
        const unidad = via.querySelector('select[name*="[unidad]"]')?.value || '';
        
        if (nombre || cargo || unidad) {
            const viaHTML = `
                <div class="doc-recipient-row">
                    <div class="doc-recipient-label">VÍA:</div>
                    <div class="doc-recipient-info">
                        <strong>${nombre}</strong><br>
                        ${cargo}<br>
                        ${unidad}<br>
                        GOBIERNO AUTONOMO MUNICIPAL DE EL ALTO
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', viaHTML);
        }
    });
}

function calcularPaginas() {
    const page = document.querySelector('#pageA4');
    const contentHeight = page.scrollHeight;
    
    let pageHeight = 297 * 3.78;
    const pageSize = document.getElementById('pageSizeSelector').value;
    
    if (pageSize === 'carta') {
        pageHeight = 279.4 * 3.78;
    } else if (pageSize === 'oficio') {
        pageHeight = 355.6 * 3.78;
    } else if (pageSize === 'a4') {
        pageHeight = 297 * 3.78;
    }
    
    const numPaginas = Math.ceil(contentHeight / pageHeight);
    const indicator = document.getElementById('pageIndicator');
    
    if (numPaginas > 1) {
        indicator.textContent = `📄 Página 1 de ${numPaginas} (Documento extenso)`;
        indicator.classList.add('warning');
    } else {
        indicator.textContent = '📄 Página 1 de 1';
        indicator.classList.remove('warning');
    }
}

function changePageSize() {
    const pageSize = document.getElementById('pageSizeSelector').value;
    const page = document.getElementById('pageA4');
    
    page.classList.remove('page-a4', 'page-carta', 'page-oficio');
    
    if (pageSize === 'carta') {
        page.classList.add('page-carta');
    } else if (pageSize === 'oficio') {
        page.classList.add('page-oficio');
    } else {
        page.classList.add('page-a4');
    }
    
    setTimeout(() => {
        calcularPaginas();
    }, 100);
}

function zoomPreview(delta) {
    currentZoom += delta;
    if (currentZoom < 50) currentZoom = 50;
    if (currentZoom > 100) currentZoom = 100;
    
    const page = document.querySelector('#pageA4');
    page.style.transform = `scale(${currentZoom / 100})`;
}

function resetZoom() {
    currentZoom = 75;
    zoomPreview(0);
}

function agregarVia() {
    viaCount++;
    const container = document.getElementById('contenedor-vias');
    
    const viaHTML = `
    <div class="via-item" id="via-${viaCount}">
        <div class="via-header">
            <span><i class="bi bi-arrow-right-circle me-2"></i>VÍA ${viaCount}</span>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarVia(${viaCount})">
                <i class="bi bi-trash"></i> Eliminar
            </button>
        </div>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label small">Nombre Completo *</label>
                <input type="text" name="vias[${viaCount}][nombre]" class="form-control form-control-sm" placeholder="Ej: Abg. Freddy Morales">
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label small">Cargo *</label>
                <select name="vias[${viaCount}][cargo]" class="form-select form-select-sm">
                    <option value="">Seleccione cargo...</option>
                    <option value="ALCALDE(SA)">ALCALDE(SA)</option>
                    <option value="DIRECTOR(A)">DIRECTOR(A)</option>
                    <option value="JEFE DE UNIDAD">JEFE DE UNIDAD</option>
                    <option value="RESPONSABLE DE UNIDAD">RESPONSABLE DE UNIDAD</option>
                    <option value="TÉCNICO(A)">TÉCNICO(A)</option>
                    <option value="ANALISTA">ANALISTA</option>
                    <option value="ADMINISTRATIVO(A)">ADMINISTRATIVO(A)</option>
                    <option value="DIRECTOR">DIRECTOR</option>
                    <option value="JEFE">JEFE</option>
                    <option value="RESPONSABLE">RESPONSABLE</option>
                    <option value="TÉCNICO">TÉCNICO</option>
                    <option value="ANALISTA">ANALISTA</option>
                    <option value="ADMINISTRATIVO">ADMINISTRATIVO</option>
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label small">Unidad *</label>
                <select name="vias[${viaCount}][unidad]" class="form-select form-select-sm">
                    <option value="">Seleccione unidad...</option>
                    <optgroup label="SECRETARÍAS MUNICIPALES">
                        <option value="SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS">SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</option>
                        <option value="SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA">SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA</option>
                        <option value="SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL">SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL</option>
                        <option value="SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO">SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO</option>
                        <option value="SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL">SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL</option>
                    </optgroup>
                    <optgroup label="DIRECCIONES">
                        <option value="DIRECCIÓN DE CONTRATACIONES">DIRECCIÓN DE CONTRATACIONES</option>
                        <option value="DIRECCIÓN ADMINISTRATIVA">DIRECCIÓN ADMINISTRATIVA</option>
                        <option value="DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL">DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL</option>
                        <option value="DIRECCIÓN DEL TESORO MUNICIPAL">DIRECCIÓN DEL TESORO MUNICIPAL</option>
                        <option value="DIRECCIÓN DE TALENTO HUMANO">DIRECCIÓN DE TALENTO HUMANO</option>
                        <option value="DIRECCIÓN DE ATENCIÓN CIUDADANA">DIRECCIÓN DE ATENCIÓN CIUDADANA</option>
                        <option value="UNIDAD DE ARCHIVO CENTRAL">UNIDAD DE ARCHIVO CENTRAL</option>
                    </optgroup>
                    <optgroup label="SUB ALCALDÍAS">
                        <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 1">SUB ALCALDÍA DISTRITO MUNICIPAL 1</option>
                        <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 2">SUB ALCALDÍA DISTRITO MUNICIPAL 2</option>
                    </optgroup>
                </select>
            </div>
            <div class="col-md-1 mb-2 d-flex align-items-end">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="vias[${viaCount}][requiere_firma]" value="1">
                    <label class="form-check-label small">¿Firma?</label>
                </div>
            </div>
        </div>
    </div>`;
    
    container.insertAdjacentHTML('beforeend', viaHTML);
    
    const viaElement = document.getElementById(`via-${viaCount}`);
    viaElement.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', updatePreview);
        input.addEventListener('change', updatePreview);
    });
}

function eliminarVia(id) {
    Swal.fire({
        title: '¿Eliminar VÍA?',
        text: '¿Está seguro de eliminar esta VÍA?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(`via-${id}`).remove();
            updatePreview();
            Swal.fire({
                icon: 'success',
                title: 'VÍA Eliminada',
                text: 'La VÍA ha sido eliminada correctamente',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
}

function agregarDocumento() {
    const container = document.getElementById('documentos-container');
    const div = document.createElement('div');
    div.className = 'documento-item mb-2';
    div.innerHTML = `
        <div class="input-group">
            <input type="text" name="documentos_solicitados[]" class="form-control" 
                   placeholder="Descripción del documento requerido" required>
            <button type="button" class="btn btn-outline-danger" onclick="eliminarDocumento(this)">
                <i class="bi bi-trash"></i>
            </button>
        </div>
    `;
    container.appendChild(div);
}

function eliminarDocumento(button) {
    const items = document.querySelectorAll('.documento-item');
    if (items.length > 1) {
        button.closest('.documento-item').remove();
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe haber al menos un documento solicitado',
            confirmButtonColor: '#f59e0b'
        });
    }
}

document.getElementById('formTramite').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!validateStep(1) || !validateStep(2) || !validateStep(3) || !validateStep(4)) {
        return;
    }
    
    Swal.fire({
        title: '¿Confirmar registro del trámite?',
        html: `
            <div class="text-start">
                <p><strong>CITE:</strong> ${document.getElementById('numero_cite').value}</p>
                <p><strong>Destinatario:</strong> ${document.getElementById('preview_destinatario').value}</p>
                <p><strong>VÍAs:</strong> ${document.querySelectorAll('.via-item').length}</p>
                <p><strong>Documentos:</strong> ${document.querySelectorAll('input[name="documentos_solicitados[]"]').length}</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-check-circle me-1"></i>Sí, registrar trámite',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Registrando trámite...',
                text: 'Por favor espere un momento',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            this.submit();
        }
    });
});
</script>
@stop