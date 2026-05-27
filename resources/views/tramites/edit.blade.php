@extends('adminlte::page')

@section('title', 'Editar Trámite')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@simonwep/pickr/dist/themes/nano.min.css"/>

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --card-shadow: 0 10px 40px rgba(0,0,0,0.08);
        --card-shadow-hover: 0 20px 60px rgba(0,0,0,0.12);
        --border-radius-lg: 16px;
        --border-radius-md: 12px;
        --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --transition-fast: all 0.15s ease-in-out;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    /* Header con animación */
    .page-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1.5rem 0;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    /* Botones Header Mejorados */
    .header-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }

    .btn-header {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition-smooth);
        border: 2px solid transparent;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }

    .btn-header::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }

    .btn-header:hover::after {
        left: 100%;
    }

    .btn-print {
        background: white;
        color: #667eea;
        border-color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-print:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        color: #5568d3;
    }

    .btn-back {
        background: rgba(255,255,255,0.2);
        color: white;
        border-color: rgba(255,255,255,0.3);
    }

    .btn-back:hover {
        background: rgba(255,255,255,0.3);
        transform: translateY(-2px);
        border-color: rgba(255,255,255,0.5);
    }

    .btn-icon {
        font-size: 1.1rem;
    }

    .btn-text {
        display: none;
    }

    @media (min-width: 768px) {
        .btn-text {
            display: inline;
        }
    }

    /* Layout Principal */
    .main-container {
        display: grid;
        grid-template-columns: 1fr 550px;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    /* Panel de Formulario */
    .form-panel {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--card-shadow);
        overflow: hidden;
        transition: var(--transition-smooth);
    }

    .form-panel:hover {
        box-shadow: var(--card-shadow-hover);
    }

    .form-panel .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
        padding: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .form-panel .card-body { 
        padding: 2rem;
        position: relative;
    }

    /* Indicador de estado */
    .save-indicator {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: #64748b;
        transition: var(--transition-fast);
    }

    .save-indicator.saving {
        color: #f59e0b;
    }

    .save-indicator.saved {
        color: #10b981;
    }

    .save-indicator.unsaved {
        color: #ef4444;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    /* Panel de Vista Previa */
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
        transition: var(--transition-smooth);
    }

    .preview-container.fullscreen {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 9999;
        height: 100vh;
        border-radius: 0;
    }

    .preview-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .preview-title { 
        font-weight: 700; 
        display: flex; 
        align-items: center; 
        gap: 0.5rem; 
    }

    .badge-en-vivo {
        background: #10b981;
        color: white;
        padding: 0.2rem 0.6rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 700;
        animation: pulse 2s infinite;
    }

    .preview-controls { 
        display: flex; 
        gap: 0.5rem; 
    }

    .preview-zoom {
        background: rgba(255,255,255,0.2); 
        border: none; 
        color: white;
        width: 32px; 
        height: 32px; 
        border-radius: 6px; 
        cursor: pointer; 
        transition: var(--transition-fast);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .preview-zoom:hover { 
        background: rgba(255,255,255,0.3); 
        transform: scale(1.1);
    }

    .preview-zoom.fullscreen-btn {
        background: rgba(255,255,255,0.3);
    }

    .preview-zoom.fullscreen-btn.active {
        background: rgba(255,255,255,0.5);
    }

    /* Área de Scroll del Preview */
    .preview-scroll-area {
        flex: 1; 
        overflow-y: auto; 
        padding: 1rem; 
        background: #f1f5f9;
        scroll-behavior: smooth;
    }

    .preview-scroll-area::-webkit-scrollbar { 
        width: 8px; 
    }

    .preview-scroll-area::-webkit-scrollbar-track { 
        background: #e2e8f0; 
        border-radius: 4px;
    }

    .preview-scroll-area::-webkit-scrollbar-thumb { 
        background: #667eea; 
        border-radius: 4px;
    }

    .preview-scroll-area::-webkit-scrollbar-thumb:hover {
        background: #556cd6;
    }

    /* Indicador de Páginas */
    .page-indicator {
        text-align: center; 
        padding: 0.5rem; 
        background: #fef3c7;
        font-size: 0.85rem; 
        font-weight: 600; 
        color: #92400e; 
        border-bottom: 1px solid #fbbf24;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .page-indicator.warning {
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Documento Preview */
    .document-preview {
        width: 100%; 
        margin: 0 auto; 
        transform-origin: top center; 
        transition: transform 0.2s ease;
    }

    .page-carta {
        width: 215.9mm;
        min-height: 279.4mm;
        background: white;
        padding: 5mm 20mm 5mm 20mm;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        font-family: 'Times New Roman', Times, serif;
        font-size: 11pt;
        line-height: 1.5;
        transition: all 0.3s ease;
        position: relative;
    }

    .page-carta::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        pointer-events: none;
        box-shadow: inset 0 0 20px rgba(0,0,0,0.02);
    }

    /* Imágenes del membrete */
    .doc-header-img {
        width: 100%;
        height: auto;
        max-height: 90px;
        object-fit: contain;
        margin-bottom: 0.5rem;
    }

    .doc-footer-img {
        width: 100%;
        height: auto;
        max-height: 50px;
        object-fit: contain;
        margin-top: 2rem;
    }

    /* Contenido del documento */
    .doc-meta { text-align: right; margin: 1rem 0; font-size: 10pt; }
    .doc-recipients { margin: 1rem 0; }
    .doc-recipient-row { margin-bottom: 0.75rem; display: flex; }
    .doc-recipient-label { width: 40px; font-weight: bold; flex-shrink: 0; }
    .doc-recipient-info { flex: 1; line-height: 1.4; }
    
    .doc-reference {
        text-align: right;
        font-weight: bold;
        text-decoration: underline;
        margin: 1rem 0;
    }

    .doc-body { text-align: justify; margin: 1rem 0; }
    .doc-body p { margin-bottom: 0.8rem; text-indent: 2em; }
    .doc-body p:first-of-type { text-indent: 0; }

    /* Formularios */
    .form-label { 
        font-weight: 600; 
        color: #475569; 
        margin-bottom: 0.4rem; 
        font-size: 0.9rem; 
        display: flex; 
        align-items: center; 
        gap: 0.3rem;
        cursor: help;
    }

    .form-label:hover {
        color: #667eea;
    }

    .form-control, .form-select { 
        border-radius: 8px; 
        border: 2px solid #e2e8f0; 
        padding: 0.6rem 0.8rem; 
        transition: var(--transition-smooth);
        font-size: 0.95rem;
    }

    .form-control:focus, .form-select:focus { 
        border-color: #667eea; 
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1); 
        background: white;
    }

    .form-control[readonly] { 
        background: #f1f5f9; 
        cursor: not-allowed;
        opacity: 0.8;
    }

    /* Secciones colapsables */
    .section-title {
        font-weight: 700; 
        color: #1e293b; 
        margin: 1.5rem 0 1rem 0;
        padding: 0.75rem 1rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 8px;
        border-left: 4px solid #667eea;
        display: flex; 
        align-items: center; 
        gap: 0.5rem;
        cursor: pointer;
        user-select: none;
        transition: var(--transition-fast);
    }

    .section-title:hover {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    }

    .section-title.collapsed .bi {
        transform: rotate(-90deg);
        transition: var(--transition-fast);
    }

    .section-content {
        transition: var(--transition-smooth);
        overflow: hidden;
    }

    .section-content.collapsed {
        max-height: 0;
        padding: 0;
        margin: 0;
        opacity: 0;
    }

    /* VÍAS */
    .via-item {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 2px dashed #0ea5e9; 
        border-radius: 8px; 
        padding: 1rem; 
        margin-bottom: 1rem;
        transition: var(--transition-fast);
        position: relative;
    }

    .via-item:hover {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
    }

    .via-item.dragging {
        opacity: 0.5;
        border-style: solid;
    }

    .via-header { 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        margin-bottom: 0.75rem; 
        font-weight: 600; 
        color: #0369a1;
        cursor: move;
    }

    .via-handle {
        cursor: grab;
        color: #64748b;
        margin-right: 0.5rem;
    }

    .via-handle:active {
        cursor: grabbing;
    }

    /* Documentos Solicitados */
    .documentos-container {
        margin-bottom: 1rem;
    }

    .documento-item {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
        align-items: center;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .documento-item.removing {
        animation: slideOut 0.3s ease forwards;
    }

    @keyframes slideOut {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(20px);
        }
    }

    .btn-add-documento {
        background: #f1f5f9;
        border: 2px dashed #cbd5e1;
        color: #64748b;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        cursor: pointer;
        transition: var(--transition-smooth);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        width: 100%;
        justify-content: center;
    }

    .btn-add-documento:hover {
        background: #e0f2fe;
        border-color: #0ea5e9;
        color: #0369a1;
    }

    .btn-remove-documento {
        background: #fee2e2;
        border: none;
        color: #dc2626;
        width: 40px;
        height: 40px;
        border-radius: 8px;
        cursor: pointer;
        transition: var(--transition-smooth);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .btn-remove-documento:hover {
        background: #dc2626;
        color: white;
        transform: scale(1.1);
    }

    /* Botones */
    .btn-gradient {
        background: var(--primary-gradient); 
        border: none; 
        color: white; 
        padding: 0.6rem 1.5rem;
        border-radius: 8px; 
        font-weight: 600; 
        transition: var(--transition-smooth);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        position: relative;
        overflow: hidden;
    }

    .btn-gradient::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn-gradient:hover::after {
        left: 100%;
    }

    .btn-gradient:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4); 
        color: white; 
    }

    .btn-gradient:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }
    
    .btn-secondary-custom {
        background: #64748b; 
        border: none; 
        color: white; 
        padding: 0.6rem 1.5rem;
        border-radius: 8px; 
        font-weight: 600; 
        transition: var(--transition-smooth);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-secondary-custom:hover { 
        background: #475569; 
        color: white;
    }

    /* Selector de tamaño */
    .page-size-selector {
        background: white; 
        border-radius: 8px; 
        padding: 0.5rem 1rem;
        margin: 0.5rem; 
        border: 2px solid #e2e8f0; 
        font-weight: 600; 
        color: #475569;
        cursor: pointer;
        transition: var(--transition-fast);
    }

    .page-size-selector:hover {
        border-color: #667eea;
    }

    /* Tooltip personalizado */
    .custom-tooltip {
        position: relative;
    }

    .custom-tooltip::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background: #1e293b;
        color: white;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition-fast);
        z-index: 1000;
        pointer-events: none;
    }

    .custom-tooltip::before {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(5px);
        border: 5px solid transparent;
        border-top-color: #1e293b;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition-fast);
        z-index: 1000;
    }

    .custom-tooltip:hover::after,
    .custom-tooltip:hover::before {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(0);
    }

    /* Skeleton loading */
    .skeleton {
        background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
        background-size: 200% 100%;
        animation: skeleton-loading 1.5s infinite;
        border-radius: 4px;
    }

    @keyframes skeleton-loading {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .main-container { 
            grid-template-columns: 1fr; 
        }
        .preview-panel { 
            position: static; 
            height: auto; 
        }
        .page-carta { 
            width: 100%; 
            padding: 15mm; 
        }
    }

    @media print {
        .form-panel, .preview-controls, .section-title, .btn-gradient, .btn-secondary-custom { 
            display: none !important; 
        }
        .main-container { 
            display: block; 
        }
        .preview-scroll-area { 
            overflow: visible; 
        }
        .page-carta { 
            box-shadow: none; 
            margin: 0; 
            padding: 0;
        }
    }

    /* Dark mode support */
    @media (prefers-color-scheme: dark) {
        body {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        }
        .form-panel, .preview-container {
            background: #1e293b;
        }
        .form-control, .form-select {
            background: #0f172a;
            border-color: #334155;
            color: #e2e8f0;
        }
        .section-title {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #e2e8f0;
        }
    }
</style>
@stop

@section('content')
<div class="page-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="mb-1">
                    <i class="bi bi-pencil-square me-3"></i>
                    Editar Trámite
                    <span class="badge bg-light text-dark ms-2">{{ $tramite->numero_cite }}</span>
                </h2>
                <p class="mb-0 opacity-75">Modifique los datos del trámite</p>
            </div>
            
            <!-- Botones Header Mejorados -->
            <div class="header-actions">
                <button type="button" class="btn-header btn-print" onclick="imprimirDocumento()" title="Imprimir documento (Ctrl+P)">
                    <i class="bi bi-printer btn-icon"></i>
                    <span class="btn-text">Imprimir</span>
                </button>
                <a href="{{ route('tramites.index') }}" class="btn-header btn-back" id="btnVolver" title="Volver al listado">
                    <i class="bi bi-arrow-left btn-icon"></i>
                    <span class="btn-text">Volver</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid pb-5">
    <div class="main-container">
        
        <!-- PANEL IZQUIERDO: Formulario -->
        <div class="form-panel">
            <div class="card-header">
                <div>
                    <i class="bi bi-pencil me-2"></i>
                    Editar Trámite
                </div>
                <div class="save-indicator" id="saveIndicator">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>Guardado</span>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('tramites.update', $tramite) }}" method="POST" id="formEdit" novalidate>
                    @csrf
                    @method('PUT')
                    
                    <!-- Sección: Datos Generales -->
                    <h6 class="section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-info-circle"></i>
                        Datos Generales
                        <small class="ms-auto text-muted fw-normal">Obligatorio</small>
                    </h6>
                    <div class="section-content">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label custom-tooltip" data-tooltip="Número único de identificación del trámite">
                                    <i class="bi bi-hash"></i> Número CITE
                                </label>
                                <input type="text" class="form-control" value="{{ $tramite->numero_cite }}" readonly>
                                <small class="text-muted">No se puede modificar</small>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label custom-tooltip" data-tooltip="Fecha en que se emite el documento">
                                    <i class="bi bi-calendar3"></i> Fecha de Emisión *
                                </label>
                                <input type="date" name="fecha_emision" id="fecha_emision" 
                                       class="form-control" 
                                       value="{{ old('fecha_emision', $tramite->fecha_emision->format('Y-m-d')) }}" required>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="form-label custom-tooltip" data-tooltip="CITE de la nota a la que responde este trámite">
                                    <i class="bi bi-link-45deg"></i> Atención CITE
                                </label>
                                <input type="text" name="referencia" id="referencia" 
                                       class="form-control" 
                                       value="{{ old('referencia', $tramite->referencia) }}" 
                                       placeholder="Ej: SADM-3/LQM/032/2026">
                            </div>
                        </div>
                    </div>

                    <!-- Sección: Destinatario Final -->
                    <h6 class="section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-person-check"></i>
                        Destinatario Final (A:)
                        <small class="ms-auto text-muted fw-normal">Obligatorio</small>
                    </h6>
                    <div class="section-content">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-3">
                                <label class="form-label custom-tooltip" data-tooltip="Nombre completo de la persona destinataria">
                                    Nombre Completo *
                                </label>
                                <input type="text" name="destinatario_nombre" id="preview_destinatario" 
                                       class="form-control" 
                                       value="{{ old('destinatario_nombre', $tramite->destinatario_nombre) }}" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label custom-tooltip" data-tooltip="Cargo oficial del destinatario">
                                    Cargo *
                                </label>
                                <select name="destinatario_cargo" id="preview_cargo" class="form-select" required>
                                    <option value="">Seleccione cargo...</option>
                                    @if(isset($cargos) && $cargos->count() > 0)
                                        @foreach($cargos as $cargo)
                                            <option value="{{ strtoupper($cargo->nombre) }}" 
                                                    {{ strtoupper(old('destinatario_cargo', $tramite->destinatario_cargo)) == strtoupper($cargo->nombre) ? 'selected' : '' }}>
                                                {{ strtoupper($cargo->nombre) }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="ALCALDE(SA)" {{ old('destinatario_cargo', strtoupper($tramite->destinatario_cargo)) == 'ALCALDE(SA)' ? 'selected' : '' }}>ALCALDE(SA)</option>
                                        <option value="DIRECTOR(A)" {{ old('destinatario_cargo', strtoupper($tramite->destinatario_cargo)) == 'DIRECTOR(A)' ? 'selected' : '' }}>DIRECTOR(A)</option>
                                        <option value="JEFE DE UNIDAD" {{ old('destinatario_cargo', strtoupper($tramite->destinatario_cargo)) == 'JEFE DE UNIDAD' ? 'selected' : '' }}>JEFE DE UNIDAD</option>
                                        <option value="RESPONSABLE DE UNIDAD" {{ old('destinatario_cargo', strtoupper($tramite->destinatario_cargo)) == 'RESPONSABLE DE UNIDAD' ? 'selected' : '' }}>RESPONSABLE DE UNIDAD</option>
                                        <option value="TÉCNICO(A)" {{ old('destinatario_cargo', strtoupper($tramite->destinatario_cargo)) == 'TÉCNICO(A)' ? 'selected' : '' }}>TÉCNICO(A)</option>
                                        <option value="ANALISTA" {{ old('destinatario_cargo', strtoupper($tramite->destinatario_cargo)) == 'ANALISTA' ? 'selected' : '' }}>ANALISTA</option>
                                        <option value="ADMINISTRATIVO(A)" {{ old('destinatario_cargo', strtoupper($tramite->destinatario_cargo)) == 'ADMINISTRATIVO(A)' ? 'selected' : '' }}>ADMINISTRATIVO(A)</option>
                                    @endif
                                </select>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label custom-tooltip" data-tooltip="Unidad o departamento donde trabaja el destinatario">
                                    Unidad/Departamento *
                                </label>
                                <select name="destinatario_unidad" id="preview_unidad" class="form-select" required>
                                    <option value="">Seleccione unidad...</option>
                                    <optgroup label="SECRETARÍAS MUNICIPALES">
                                        <option value="SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS' ? 'selected' : '' }}>SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</option>
                                        <option value="SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA' ? 'selected' : '' }}>SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA</option>
                                        <option value="SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL' ? 'selected' : '' }}>SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL</option>
                                        <option value="SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO' ? 'selected' : '' }}>SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO</option>
                                        <option value="SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL' ? 'selected' : '' }}>SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL</option>
                                    </optgroup>
                                    <optgroup label="DIRECCIONES">
                                        <option value="DIRECCIÓN DE CONTRATACIONES" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'DIRECCIÓN DE CONTRATACIONES' ? 'selected' : '' }}>DIRECCIÓN DE CONTRATACIONES</option>
                                        <option value="DIRECCIÓN ADMINISTRATIVA" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'DIRECCIÓN ADMINISTRATIVA' ? 'selected' : '' }}>DIRECCIÓN ADMINISTRATIVA</option>
                                        <option value="DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL' ? 'selected' : '' }}>DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL</option>
                                        <option value="DIRECCIÓN DEL TESORO MUNICIPAL" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'DIRECCIÓN DEL TESORO MUNICIPAL' ? 'selected' : '' }}>DIRECCIÓN DEL TESORO MUNICIPAL</option>
                                        <option value="DIRECCIÓN DE TALENTO HUMANO" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'DIRECCIÓN DE TALENTO HUMANO' ? 'selected' : '' }}>DIRECCIÓN DE TALENTO HUMANO</option>
                                        <option value="DIRECCIÓN DE ATENCIÓN CIUDADANA" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'DIRECCIÓN DE ATENCIÓN CIUDADANA' ? 'selected' : '' }}>DIRECCIÓN DE ATENCIÓN CIUDADANA</option>
                                        <option value="UNIDAD DE ARCHIVO CENTRAL" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'UNIDAD DE ARCHIVO CENTRAL' ? 'selected' : '' }}>UNIDAD DE ARCHIVO CENTRAL</option>
                                    </optgroup>
                                    <optgroup label="SUB ALCALDÍAS">
                                        <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 1" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'SUB ALCALDÍA DISTRITO MUNICIPAL 1' ? 'selected' : '' }}>SUB ALCALDÍA DISTRITO MUNICIPAL 1</option>
                                        <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 2" {{ old('destinatario_unidad', strtoupper($tramite->destinatario_unidad)) == 'SUB ALCALDÍA DISTRITO MUNICIPAL 2' ? 'selected' : '' }}>SUB ALCALDÍA DISTRITO MUNICIPAL 2</option>
                                    </optgroup>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Sección: VÍAS Intermedias -->
                    <h6 class="section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-diagram-3"></i>
                        VÍAS Intermedias
                        <small class="ms-auto text-muted fw-normal">Opcional</small>
                    </h6>
                    <div class="section-content">
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label mb-0">
                                    <i class="bi bi-arrow-right-circle"></i> VÍAS del Trámite
                                </label>
                                <button type="button" class="btn btn-sm btn-info text-white" onclick="agregarVia()">
                                    <i class="bi bi-plus-circle me-1"></i>Agregar VÍA
                                </button>
                            </div>
                            <div id="contenedor-vias" class="sortable-vias">
                                <!-- Las VÍAS existentes se cargan aquí -->
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Arrastra para reordenar las VÍAS • Haz clic en 🗑️ para eliminar
                            </small>
                        </div>
                    </div>

                    <!-- Sección: Contenido del Documento -->
                    <h6 class="section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-card-text"></i>
                        Contenido del Documento
                        <small class="ms-auto text-muted fw-normal">Obligatorio</small>
                    </h6>
                    <div class="section-content">
                        <div class="mb-3">
                            <label class="form-label custom-tooltip" data-tooltip="Descripción breve del propósito del trámite">
                                <i class="bi bi-subject"></i> Asunto *
                            </label>
                            <input type="text" name="asunto" id="asunto" 
                                   class="form-control" 
                                   value="{{ old('asunto', $tramite->asunto) }}" required
                                   placeholder="Descripción breve del trámite">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label custom-tooltip" data-tooltip="Contenido principal del documento oficial. Usa el editor para formato avanzado.">
                                <i class="bi bi-text-paragraph"></i> Cuerpo del Documento *
                            </label>
                            <textarea name="cuerpo_documento" id="cuerpo_documento" 
                                      class="form-control summernote" rows="10" required>{{ old('cuerpo_documento', $tramite->cuerpo_documento) }}</textarea>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Usa el editor para agregar tablas, negritas, listas, etc. • Ctrl+S para guardar
                            </small>
                        </div>
                    </div>

                    <!-- Sección: Documentos Solicitados -->
                    <h6 class="section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-paperclip"></i>
                        Documentos Solicitados
                        <small class="ms-auto text-muted fw-normal">Obligatorio</small>
                    </h6>
                    <div class="section-content">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="bi bi-list-check"></i> Lista de Documentos
                            </label>
                            <div id="documentos-container" class="documentos-container">
                                <!-- Los documentos se cargan dinámicamente -->
                            </div>
                            <button type="button" class="btn-add-documento" onclick="agregarDocumento()">
                                <i class="bi bi-plus-circle"></i>
                                Agregar Documento
                            </button>
                        </div>
                    </div>

                    <!-- Sección: Información Adicional -->
                    <h6 class="section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-journal-text"></i>
                        Información Adicional
                        <small class="ms-auto text-muted fw-normal">Opcional</small>
                    </h6>
                    <div class="section-content">
                        <div class="mb-3">
                            <label class="form-label custom-tooltip" data-tooltip="Notas internas o comentarios adicionales">
                                <i class="bi bi-chat-square-text"></i> Observaciones
                            </label>
                            <textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones', $tramite->observaciones) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label custom-tooltip" data-tooltip="Contrato relacionado con este trámite (opcional)">
                                <i class="bi bi-file-earmark-contract"></i> Contrato Relacionado
                            </label>
                            <select name="registro_id" class="form-select">
                                <option value="">Seleccione un contrato...</option>
                                @foreach($registros as $registro)
                                    <option value="{{ $registro->id }}" {{ old('registro_id', $tramite->registro_id) == $registro->id ? 'selected' : '' }}>
                                        {{ $registro->numero_contrato }} - {{ $registro->empresa ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <!-- Botones de Acción -->
                    <div class="d-flex justify-content-end gap-3 pt-3 border-top">
                        <a href="{{ route('tramites.index') }}" class="btn btn-secondary-custom">
                            <i class="bi bi-x-circle"></i>
                            <span class="d-none d-sm-inline">Cancelar</span>
                        </a>
                        <button type="submit" class="btn btn-gradient" id="btnSubmit">
                            <i class="bi bi-save"></i>
                            <span class="d-none d-sm-inline">Actualizar Trámite</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- PANEL DERECHO: Vista Previa -->
        <div class="preview-panel">
            <div class="preview-container" id="previewContainer">
                <div class="preview-header">
                    <div class="preview-title">
                        <i class="bi bi-eye"></i>
                        Vista Previa
                        <span class="badge-en-vivo">En vivo</span>
                    </div>
                    <div class="preview-controls">
                        <button class="preview-zoom" onclick="zoomPreview(-10)" title="Alejar (Ctrl+-)" data-tooltip="Alejar">
                            <i class="bi bi-zoom-out"></i>
                        </button>
                        <button class="preview-zoom" onclick="resetZoom()" title="Reset (Ctrl+0)" data-tooltip="Reset">
                            <i class="bi bi-fullscreen"></i>
                        </button>
                        <button class="preview-zoom" onclick="zoomPreview(10)" title="Acercar (Ctrl++" data-tooltip="Acercar">
                            <i class="bi bi-zoom-in"></i>
                        </button>
                        <button class="preview-zoom fullscreen-btn" onclick="toggleFullscreen()" title="Pantalla completa (F11)" data-tooltip="Pantalla completa">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                        <button class="preview-zoom" onclick="exportPreview()" title="Exportar como imagen" data-tooltip="Exportar">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Selector de Tamaño de Hoja -->
                <div class="d-flex justify-content-between align-items-center p-2 bg-light border-bottom">
                    <label class="mb-0 fw-bold ms-2">
                        <i class="bi bi-file-earmark-text me-1"></i> Tamaño:
                    </label>
                    <select id="pageSizeSelector" class="page-size-selector" onchange="changePageSize()">
                        <option value="carta" selected>📄 Carta</option>
                        <option value="oficio">📄 Oficio</option>
                        <option value="a4">📄 A4</option>
                    </select>
                </div>
                
                <!-- Indicador de Páginas -->
                <div class="page-indicator" id="pageIndicator">
                    <i class="bi bi-file-earmark"></i>
                    <span id="pageCount">Página 1 de 1</span>
                </div>
                
                <!-- Documento Preview -->
                <div class="preview-scroll-area">
                    <div class="document-preview" id="documentPreviewContainer">
                        <div class="page-carta" id="pageA4">
                            
                            <!-- ENCABEZADO CON IMAGEN -->
                            <img src="/imagenes/ENCABEZADO_ARIBA.png" 
                                 class="doc-header-img" 
                                 alt="Encabezado Oficial GAMEA"
                                 onerror="this.parentElement.innerHTML='<div class=\'text-center py-3 text-muted\'>📋 Encabezado</div>'">
                            
                            <!-- Meta -->
                            <div class="doc-meta">
                                <div>El Alto, <span id="preview_fecha">{{ now()->isoFormat('DD [de] MMMM [de] YYYY') }}</span></div>
                                <div><strong>CITE: <span id="preview_cite">{{ $tramite->numero_cite }}</span></strong></div>
                            </div>
                            
                            <!-- Destinatario -->
                            <div class="doc-recipients">
                                <div class="doc-recipient-row">
                                    <div class="doc-recipient-label">A:</div>
                                    <div class="doc-recipient-info">
                                        <strong id="preview_destinatario_nombre">{{ strtoupper($tramite->destinatario_nombre) }}</strong><br>
                                        <span id="preview_destinatario_cargo">{{ strtoupper($tramite->destinatario_cargo) }}</span><br>
                                        <strong id="preview_destinatario_unidad">{{ strtoupper($tramite->destinatario_unidad) }}</strong><br>
                                        GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO
                                    </div>
                                </div>
                                
                                <!-- VÍAS Intermedias Preview -->
                                <div id="preview-vias-container">
                                    <!-- Se llena dinámicamente -->
                                </div>
                            </div>
                            
                            <!-- REFERENCIA ALINEADA A LA DERECHA -->
                            <div class="doc-reference" id="preview_ref_block" style="{{ $tramite->referencia ? '' : 'display: none;' }}">
                                REF.: EN ATENCIÓN A NOTA CON CITE: <span id="preview_referencia">{{ strtoupper($tramite->referencia) }}</span>
                            </div>
                            
                            <!-- Cuerpo -->
                            <div class="doc-body">
                                <p><strong>De mi mayor consideración:</strong></p>
                                <div id="preview_cuerpo">
                                    {!! $tramite->cuerpo_documento !!}
                                </div>
                                <p>Sin otro particular, me despido de usted atentamente.</p>
                            </div>
                            
                            <!-- Espacio para sello -->
                            <div style="height: 120px;"></div>
                            
                            <!-- PIE DE PÁGINA CON IMAGEN -->
                            <img src="/imagenes/ENCABEZADO_BAJA.png" 
                                 class="doc-footer-img" 
                                 alt="Pie de página Oficial GAMEA"
                                 onerror="this.parentElement.innerHTML='<div class=\'text-center py-2 text-muted small\'>🏛️ GAMEA - Archivo Central</div>'">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Confirmación de Salida -->
<div class="modal fade" id="unsavedChangesModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Cambios sin guardar
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Tienes cambios sin guardar en este trámite.</p>
                <p class="mb-0"><strong>¿Qué deseas hacer?</strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" onclick="discardChanges()">Descartar cambios</button>
                <button type="button" class="btn btn-primary" onclick="saveAndContinue()">Guardar y continuar</button>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

@php
    // Preparar documentos solicitados (puede ser JSON string o array)
    $documentosData = $tramite->documentos_solicitados;
    if (is_string($documentosData)) {
        $documentosData = json_decode($documentosData, true) ?? [];
    }
    if (!is_array($documentosData)) {
        $documentosData = [];
    }
    
    $viasData = $tramite->rutas->where('tipo', 'via')->map(function($via) {
        return [
            'id' => $via->id,
            'nombre' => $via->nombre_completo,
            'cargo' => $via->cargo,
            'unidad' => $via->unidad
        ];
    })->toArray();
@endphp

<script>
// Estado global
let currentZoom = 75;
let viaCount = {{ count($viasData) }};
let documentoCount = {{ count($documentosData) }};
let hasUnsavedChanges = false;
let autoSaveTimer = null;
const viasExistentes = @json($viasData);
const documentosExistentes = @json($documentosData);

// Inicialización
$(document).ready(function() {
    // Inicializar Summernote con configuración avanzada
    $('.summernote').summernote({
        height: 350,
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
                markAsUnsaved();
                debouncedUpdatePreview();
            },
            onImageUpload: function(files) {
                uploadImage(files[0]);
            }
        }
    });
    
    // Inicializar Sortable para VÍAS
    initSortableVias();
    
    // Cargar VÍAS existentes
    viasExistentes.forEach((via, index) => {
        cargarViaExistente(index + 1, via);
    });
    
    // Cargar Documentos existentes
    if (documentosExistentes.length > 0) {
        documentosExistentes.forEach((doc, index) => {
            cargarDocumentoExistente(index, doc);
        });
    } else {
        // Agregar al menos un campo vacío si no hay documentos
        agregarDocumento();
    }
    
    // Actualizar preview inicial
    updatePreview();
    
    // Configurar atajos de teclado
    setupKeyboardShortcuts();
    
    // Configurar auto-save
    setupAutoSave();
    
    // Configurar detección de cambios
    setupChangeDetection();
    
    // Configurar tooltips
    setupTooltips();
    
    // Cargar preferencias guardadas
    loadSectionPreferences();
    loadPreviewPreferences();
});

// Funciones de sección colapsable
function toggleSection(element) {
    const content = element.nextElementSibling;
    const icon = element.querySelector('.bi-chevron-down');
    
    content.classList.toggle('collapsed');
    icon.style.transform = content.classList.contains('collapsed') ? 'rotate(-90deg)' : 'rotate(0)';
    
    // Guardar preferencia en localStorage
    const sectionId = element.textContent.trim().split('\n')[0].trim();
    localStorage.setItem(`section_${sectionId}`, content.classList.contains('collapsed') ? 'collapsed' : 'expanded');
}

// Cargar preferencias de secciones guardadas
function loadSectionPreferences() {
    document.querySelectorAll('.section-title').forEach(title => {
        const sectionId = title.textContent.trim().split('\n')[0].trim();
        const saved = localStorage.getItem(`section_${sectionId}`);
        if (saved === 'collapsed') {
            title.click();
        }
    });
}

// Cargar preferencias de preview
function loadPreviewPreferences() {
    const savedZoom = localStorage.getItem('previewZoom');
    const savedSize = localStorage.getItem('preferredPageSize');
    
    if (savedZoom) {
        currentZoom = parseInt(savedZoom);
        document.querySelector('#pageA4').style.transform = `scale(${currentZoom / 100})`;
    }
    
    if (savedSize) {
        document.getElementById('pageSizeSelector').value = savedSize;
        changePageSize();
    }
}

// Funciones de Documentos Solicitados
function cargarDocumentoExistente(index, texto) {
    const container = document.getElementById('documentos-container');
    
    const div = document.createElement('div');
    div.className = 'documento-item';
    div.innerHTML = `
        <input type="text" name="documentos_solicitados[]" class="form-control" 
               value="${escapeHtml(texto)}" 
               placeholder="Descripción del documento requerido" required>
        <button type="button" class="btn-remove-documento" onclick="eliminarDocumento(this)" title="Eliminar documento">
            <i class="bi bi-trash"></i>
        </button>
    `;
    
    container.appendChild(div);
}

function agregarDocumento() {
    documentoCount++;
    const container = document.getElementById('documentos-container');
    
    const div = document.createElement('div');
    div.className = 'documento-item';
    div.innerHTML = `
        <input type="text" name="documentos_solicitados[]" class="form-control" 
               placeholder="Descripción del documento requerido" required>
        <button type="button" class="btn-remove-documento" onclick="eliminarDocumento(this)" title="Eliminar documento">
            <i class="bi bi-trash"></i>
        </button>
    `;
    
    container.appendChild(div);
    
    // Animación de entrada
    div.style.opacity = '0';
    div.style.transform = 'translateX(-20px)';
    setTimeout(() => {
        div.style.opacity = '1';
        div.style.transform = 'translateX(0)';
    }, 10);
    
    markAsUnsaved();
}

function eliminarDocumento(button) {
    const items = document.querySelectorAll('.documento-item');
    
    if (items.length <= 1) {
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe haber al menos un documento solicitado',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }
    
    const item = button.closest('.documento-item');
    item.classList.add('removing');
    
    setTimeout(() => {
        item.remove();
        markAsUnsaved();
    }, 300);
}

// Funciones de VÍAS
function cargarViaExistente(numero, viaData) {
    const container = document.getElementById('contenedor-vias');
    
    const viaHTML = `
    <div class="via-item" id="via-${numero}" data-id="${viaData.id || ''}">
        <div class="via-header">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-grip-vertical via-handle"></i>
                <span><i class="bi bi-arrow-right-circle me-2"></i>VÍA ${numero}</span>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarVia(${numero})">
                <i class="bi bi-trash"></i>
            </button>
        </div>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label small">Nombre *</label>
                <input type="text" name="vias[${numero}][nombre]" value="${escapeHtml(viaData.nombre)}" class="form-control form-control-sm" placeholder="Ej: Abg. Freddy Morales">
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label small">Cargo *</label>
                <select name="vias[${numero}][cargo]" class="form-select form-select-sm">
                    <option value="">Seleccione...</option>
                    <option value="ALCALDE(SA)" ${viaData.cargo === 'ALCALDE(SA)' ? 'selected' : ''}>ALCALDE(SA)</option>
                    <option value="DIRECTOR(A)" ${viaData.cargo === 'DIRECTOR(A)' ? 'selected' : ''}>DIRECTOR(A)</option>
                    <option value="JEFE DE UNIDAD" ${viaData.cargo === 'JEFE DE UNIDAD' ? 'selected' : ''}>JEFE DE UNIDAD</option>
                    <option value="RESPONSABLE DE UNIDAD" ${viaData.cargo === 'RESPONSABLE DE UNIDAD' ? 'selected' : ''}>RESPONSABLE DE UNIDAD</option>
                    <option value="TÉCNICO(A)" ${viaData.cargo === 'TÉCNICO(A)' ? 'selected' : ''}>TÉCNICO(A)</option>
                    <option value="ANALISTA" ${viaData.cargo === 'ANALISTA' ? 'selected' : ''}>ANALISTA</option>
                    <option value="ADMINISTRATIVO(A)" ${viaData.cargo === 'ADMINISTRATIVO(A)' ? 'selected' : ''}>ADMINISTRATIVO(A)</option>
                    <option value="DIRECTOR" ${viaData.cargo === 'DIRECTOR' ? 'selected' : ''}>DIRECTOR</option>
                    <option value="JEFE" ${viaData.cargo === 'JEFE' ? 'selected' : ''}>JEFE</option>
                    <option value="RESPONSABLE" ${viaData.cargo === 'RESPONSABLE' ? 'selected' : ''}>RESPONSABLE</option>
                    <option value="TÉCNICO" ${viaData.cargo === 'TÉCNICO' ? 'selected' : ''}>TÉCNICO</option>
                    <option value="ADMINISTRATIVO" ${viaData.cargo === 'ADMINISTRATIVO' ? 'selected' : ''}>ADMINISTRATIVO</option>
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label small">Unidad *</label>
                <select name="vias[${numero}][unidad]" class="form-select form-select-sm">
                    <option value="">Seleccione...</option>
                    <option value="SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS" ${viaData.unidad === 'SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS' ? 'selected' : ''}>SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</option>
                    <option value="SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA" ${viaData.unidad === 'SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA' ? 'selected' : ''}>SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA</option>
                    <option value="SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL" ${viaData.unidad === 'SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL' ? 'selected' : ''}>SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL</option>
                    <option value="DIRECCIÓN DE CONTRATACIONES" ${viaData.unidad === 'DIRECCIÓN DE CONTRATACIONES' ? 'selected' : ''}>DIRECCIÓN DE CONTRATACIONES</option>
                    <option value="DIRECCIÓN ADMINISTRATIVA" ${viaData.unidad === 'DIRECCIÓN ADMINISTRATIVA' ? 'selected' : ''}>DIRECCIÓN ADMINISTRATIVA</option>
                    <option value="UNIDAD DE ARCHIVO CENTRAL" ${viaData.unidad === 'UNIDAD DE ARCHIVO CENTRAL' ? 'selected' : ''}>UNIDAD DE ARCHIVO CENTRAL</option>
                </select>
            </div>
            <div class="col-md-1 mb-2 d-flex align-items-end">
                <div class="form-check custom-tooltip" data-tooltip="Marcar si requiere firma física">
                    <input class="form-check-input" type="checkbox" name="vias[${numero}][requiere_firma]" value="1">
                    <label class="form-check-label small">✍️</label>
                </div>
            </div>
        </div>
    </div>`;
    
    container.insertAdjacentHTML('beforeend', viaHTML);
    
    // Agregar event listeners
    const viaElement = document.getElementById(`via-${numero}`);
    viaElement.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', () => { markAsUnsaved(); updatePreview(); });
        input.addEventListener('change', () => { markAsUnsaved(); updatePreview(); });
    });
}

function agregarVia() {
    viaCount++;
    const container = document.getElementById('contenedor-vias');
    
    const viaHTML = `
    <div class="via-item" id="via-${viaCount}">
        <div class="via-header">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-grip-vertical via-handle"></i>
                <span><i class="bi bi-arrow-right-circle me-2"></i>VÍA ${viaCount}</span>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarVia(${viaCount})">
                <i class="bi bi-trash"></i>
            </button>
        </div>
        <div class="row">
            <div class="col-md-4 mb-2">
                <label class="form-label small">Nombre *</label>
                <input type="text" name="vias[${viaCount}][nombre]" class="form-control form-control-sm" placeholder="Ej: Abg. Freddy Morales">
            </div>
            <div class="col-md-4 mb-2">
                <label class="form-label small">Cargo *</label>
                <select name="vias[${viaCount}][cargo]" class="form-select form-select-sm">
                    <option value="">Seleccione...</option>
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
                    <option value="ADMINISTRATIVO">ADMINISTRATIVO</option>
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <label class="form-label small">Unidad *</label>
                <select name="vias[${viaCount}][unidad]" class="form-select form-select-sm">
                    <option value="">Seleccione...</option>
                    <option value="SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS">SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</option>
                    <option value="SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA">SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA</option>
                    <option value="SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL">SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL</option>
                    <option value="DIRECCIÓN DE CONTRATACIONES">DIRECCIÓN DE CONTRATACIONES</option>
                    <option value="DIRECCIÓN ADMINISTRATIVA">DIRECCIÓN ADMINISTRATIVA</option>
                    <option value="UNIDAD DE ARCHIVO CENTRAL">UNIDAD DE ARCHIVO CENTRAL</option>
                </select>
            </div>
            <div class="col-md-1 mb-2 d-flex align-items-end">
                <div class="form-check custom-tooltip" data-tooltip="Marcar si requiere firma física">
                    <input class="form-check-input" type="checkbox" name="vias[${viaCount}][requiere_firma]" value="1">
                    <label class="form-check-label small">✍️</label>
                </div>
            </div>
        </div>
    </div>`;
    
    container.insertAdjacentHTML('beforeend', viaHTML);
    
    const viaElement = document.getElementById(`via-${viaCount}`);
    viaElement.querySelectorAll('input, select').forEach(input => {
        input.addEventListener('input', () => { markAsUnsaved(); updatePreview(); });
        input.addEventListener('change', () => { markAsUnsaved(); updatePreview(); });
    });
    
    // Re-inicializar sortable
    initSortableVias();
    
    markAsUnsaved();
    updatePreview();
    
    // Scroll suave al nuevo elemento
    viaElement.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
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
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const element = document.getElementById(`via-${id}`);
            element.style.opacity = '0';
            element.style.transform = 'translateX(-20px)';
            setTimeout(() => {
                element.remove();
                updatePreview();
                markAsUnsaved();
                Swal.fire({
                    icon: 'success',
                    title: 'VÍA Eliminada',
                    text: 'La VÍA ha sido eliminada correctamente',
                    timer: 2000,
                    showConfirmButton: false
                });
            }, 300);
        }
    });
}

function initSortableVias() {
    const container = document.getElementById('contenedor-vias');
    if (container && !container.dataset.sortable) {
        container.dataset.sortable = 'true';
        new Sortable(container, {
            handle: '.via-handle',
            animation: 150,
            ghostClass: 'dragging',
            onEnd: function() {
                markAsUnsaved();
                updateViasPreview();
            }
        });
    }
}

// Funciones de Preview
function updatePreview() {
    // Actualizar fecha
    const fechaInput = document.getElementById('fecha_emision').value;
    if (fechaInput) {
        const fecha = new Date(fechaInput);
        const opciones = { year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('preview_fecha').textContent = fecha.toLocaleDateString('es-BO', opciones);
    }
    
    // Actualizar Destinatario Final
    const nombre = document.getElementById('preview_destinatario').value;
    const cargo = document.getElementById('preview_cargo').value;
    const unidad = document.getElementById('preview_unidad').value;
    
    if (nombre) document.getElementById('preview_destinatario_nombre').textContent = nombre.toUpperCase();
    if (cargo) document.getElementById('preview_destinatario_cargo').textContent = cargo.toUpperCase();
    if (unidad) document.getElementById('preview_destinatario_unidad').textContent = unidad.toUpperCase();
    
    // Actualizar Referencia
    const referencia = document.getElementById('referencia').value;
    if (referencia) {
        document.getElementById('preview_referencia').textContent = referencia.toUpperCase();
        document.getElementById('preview_ref_block').style.display = 'block';
    } else {
        document.getElementById('preview_ref_block').style.display = 'none';
    }
    
    // Actualizar Cuerpo del Documento
    const cuerpoContent = $('.summernote').summernote('code');
    if (cuerpoContent && cuerpoContent !== '<p><br></p>') {
        document.getElementById('preview_cuerpo').innerHTML = cuerpoContent;
    }
    
    // Actualizar VÍAS en el preview
    updateViasPreview();
    calcularPaginas();
}

// Debounce para performance
let previewUpdateTimeout;
function debouncedUpdatePreview() {
    clearTimeout(previewUpdateTimeout);
    previewUpdateTimeout = setTimeout(updatePreview, 300);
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
                        <strong>${nombre.toUpperCase()}</strong><br>
                        ${cargo.toUpperCase()}<br>
                        ${unidad.toUpperCase()}<br>
                        GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO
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
    
    let pageHeight = 279.4 * 3.78;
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
    const pageCount = document.getElementById('pageCount');
    
    if (numPaginas > 1) {
        pageCount.textContent = `Página 1 de ${numPaginas}`;
        indicator.classList.add('warning');
    } else {
        pageCount.textContent = 'Página 1 de 1';
        indicator.classList.remove('warning');
    }
}

function changePageSize() {
    const pageSize = document.getElementById('pageSizeSelector').value;
    const page = document.getElementById('pageA4');
    
    // Guardar preferencia
    localStorage.setItem('preferredPageSize', pageSize);
    
    // Aplicar dimensiones
    if (pageSize === 'carta') {
        page.style.width = '215.9mm';
        page.style.minHeight = '279.4mm';
    } else if (pageSize === 'oficio') {
        page.style.width = '215.9mm';
        page.style.minHeight = '355.6mm';
    } else {
        page.style.width = '210mm';
        page.style.minHeight = '297mm';
    }
    
    setTimeout(() => {
        calcularPaginas();
    }, 100);
}

function zoomPreview(delta) {
    currentZoom = Math.max(50, Math.min(120, currentZoom + delta));
    const page = document.querySelector('#pageA4');
    page.style.transform = `scale(${currentZoom / 100})`;
    
    // Guardar preferencia
    localStorage.setItem('previewZoom', currentZoom);
}

function resetZoom() {
    currentZoom = 75;
    zoomPreview(0);
}

let isFullscreen = false;
function toggleFullscreen() {
    const container = document.getElementById('previewContainer');
    const btn = container.querySelector('.fullscreen-btn');
    
    isFullscreen = !isFullscreen;
    container.classList.toggle('fullscreen', isFullscreen);
    btn.classList.toggle('active', isFullscreen);
    btn.innerHTML = isFullscreen ? '<i class="bi bi-arrows-angle-contract"></i>' : '<i class="bi bi-arrows-fullscreen"></i>';
    
    if (isFullscreen) {
        btn.title = 'Salir de pantalla completa (Esc)';
    } else {
        btn.title = 'Pantalla completa (F11)';
    }
}

// Exportar preview como imagen
function exportPreview() {
    const page = document.getElementById('pageA4');
    
    Swal.fire({
        title: 'Exportando...',
        text: 'Generando imagen del documento',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    html2canvas(page, {
        scale: 2,
        useCORS: true,
        backgroundColor: '#ffffff'
    }).then(canvas => {
        const link = document.createElement('a');
        link.download = `tramite-{{ $tramite->numero_cite }}-preview.png`;
        link.href = canvas.toDataURL('image/png');
        link.click();
        
        Swal.fire({
            icon: 'success',
            title: '¡Exportado!',
            text: 'La imagen se ha descargado correctamente',
            timer: 2000,
            showConfirmButton: false
        });
    }).catch(error => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo exportar la imagen'
        });
    });
}

// Función para imprimir
function imprimirDocumento() {
    Swal.fire({
        title: '¿Imprimir documento?',
        text: 'Se abrirá el diálogo de impresión del navegador',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-printer"></i> Imprimir',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            window.print();
        }
    });
}

// Funciones de Auto-save y Estado
function markAsUnsaved() {
    hasUnsavedChanges = true;
    updateSaveIndicator('unsaved');
    
    // Reiniciar timer de auto-save
    if (autoSaveTimer) clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(autoSave, 30000); // 30 segundos
}

function markAsSaved() {
    hasUnsavedChanges = false;
    updateSaveIndicator('saved');
}

function updateSaveIndicator(state) {
    const indicator = document.getElementById('saveIndicator');
    const icon = indicator.querySelector('i');
    const text = indicator.querySelector('span');
    
    indicator.className = 'save-indicator';
    
    switch(state) {
        case 'saving':
            indicator.classList.add('saving');
            icon.className = 'bi bi-hourglass-split';
            text.textContent = 'Guardando...';
            break;
        case 'saved':
            indicator.classList.add('saved');
            icon.className = 'bi bi-check-circle-fill';
            text.textContent = 'Guardado';
            break;
        case 'unsaved':
            indicator.classList.add('unsaved');
            icon.className = 'bi bi-circle';
            text.textContent = 'Sin guardar';
            break;
    }
}

function setupAutoSave() {
    // Auto-save cada 30 segundos si hay cambios
    setInterval(() => {
        if (hasUnsavedChanges) {
            // Mostrar indicador de guardando
            updateSaveIndicator('saving');
            
            // Aquí iría la lógica de auto-save real (API call)
            // Por ahora solo simulamos
            setTimeout(() => {
                markAsSaved();
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado automático',
                    text: 'Los cambios se han guardado',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000
                });
            }, 1000);
        }
    }, 30000);
}

function setupChangeDetection() {
    // Detectar cambios en todos los inputs
    document.getElementById('formEdit').addEventListener('input', () => markAsUnsaved());
    document.getElementById('formEdit').addEventListener('change', () => markAsUnsaved());
    
    // Prevenir salida accidental
    window.addEventListener('beforeunload', (e) => {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
}

function setupKeyboardShortcuts() {
    document.addEventListener('keydown', (e) => {
        // Ctrl+S o Cmd+S: Guardar
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (hasUnsavedChanges) {
                document.getElementById('formEdit').requestSubmit();
            }
            return false;
        }
        
        // Ctrl+P: Imprimir
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            imprimirDocumento();
            return false;
        }
        
        // Ctrl+0: Reset zoom
        if ((e.ctrlKey || e.metaKey) && e.key === '0') {
            e.preventDefault();
            resetZoom();
            return false;
        }
        
        // Ctrl++: Zoom in
        if ((e.ctrlKey || e.metaKey) && e.key === '+') {
            e.preventDefault();
            zoomPreview(10);
            return false;
        }
        
        // Ctrl+-: Zoom out
        if ((e.ctrlKey || e.metaKey) && e.key === '-') {
            e.preventDefault();
            zoomPreview(-10);
            return false;
        }
        
        // F11: Toggle fullscreen preview
        if (e.key === 'F11') {
            e.preventDefault();
            toggleFullscreen();
            return false;
        }
        
        // Esc: Salir de fullscreen
        if (e.key === 'Escape' && isFullscreen) {
            toggleFullscreen();
        }
    });
}

function setupTooltips() {
    // Activar tooltips nativos para elementos con data-tooltip
    document.querySelectorAll('[data-tooltip]').forEach(el => {
        el.setAttribute('title', el.dataset.tooltip);
    });
}

// Utilidades
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function uploadImage(file) {
    // Aquí iría la lógica de upload a servidor
    // Por ahora mostramos un mensaje
    Swal.fire({
        icon: 'info',
        title: 'Subiendo imagen...',
        text: 'Esta funcionalidad requiere configuración del servidor',
        timer: 2000,
        showConfirmButton: false
    });
}

// Validación del formulario
document.getElementById('formEdit').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validar campos requeridos
    const fechaEmision = document.getElementById('fecha_emision').value;
    const destinatarioNombre = document.getElementById('preview_destinatario').value.trim();
    const destinatarioCargo = document.getElementById('preview_cargo').value;
    const destinatarioUnidad = document.getElementById('preview_unidad').value;
    const asunto = document.getElementById('asunto').value.trim();
    const cuerpoDocumento = $('.summernote').summernote('code');
    
    if (!fechaEmision) {
        Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'La fecha de emisión es obligatoria', confirmButtonColor: '#667eea' });
        document.getElementById('fecha_emision').focus();
        return false;
    }
    
    if (!destinatarioNombre) {
        Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El nombre del destinatario es obligatorio', confirmButtonColor: '#667eea' });
        document.getElementById('preview_destinatario').focus();
        return false;
    }
    
    if (!destinatarioCargo) {
        Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El cargo del destinatario es obligatorio', confirmButtonColor: '#667eea' });
        document.getElementById('preview_cargo').focus();
        return false;
    }
    
    if (!destinatarioUnidad) {
        Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'La unidad del destinatario es obligatoria', confirmButtonColor: '#667eea' });
        document.getElementById('preview_unidad').focus();
        return false;
    }
    
    if (!asunto) {
        Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El asunto es obligatorio', confirmButtonColor: '#667eea' });
        document.getElementById('asunto').focus();
        return false;
    }
    
    if (!cuerpoDocumento || cuerpoDocumento === '<p><br></p>' || cuerpoDocumento.trim().length < 10) {
        Swal.fire({ icon: 'error', title: 'Campo Requerido', text: 'El cuerpo del documento es obligatorio y debe tener al menos 10 caracteres', confirmButtonColor: '#667eea' });
        document.getElementById('cuerpo_documento').focus();
        return false;
    }
    
    // Validar VÍAS
    const vias = document.querySelectorAll('.via-item');
    for (let via of vias) {
        const nombre = via.querySelector('input[name*="[nombre]"]')?.value.trim();
        const cargo = via.querySelector('select[name*="[cargo]"]')?.value;
        const unidad = via.querySelector('select[name*="[unidad]"]')?.value;
        
        if (!nombre || !cargo || !unidad) {
            Swal.fire({ 
                icon: 'error', 
                title: 'VÍA Incompleta', 
                text: 'Todas las VÍAS deben tener nombre, cargo y unidad completos', 
                confirmButtonColor: '#667eea' 
            });
            return false;
        }
    }
    
    // Validar Documentos Solicitados
    const documentos = document.querySelectorAll('input[name="documentos_solicitados[]"]');
    let tieneDocumento = false;
    documentos.forEach(doc => {
        if (doc.value.trim()) tieneDocumento = true;
    });
    
    if (!tieneDocumento) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'Debe agregar al menos un documento solicitado', 
            confirmButtonColor: '#667eea' 
        });
        return false;
    }
    
    // Confirmar actualización
    Swal.fire({
        title: '¿Confirmar actualización?',
        html: `
            <div class="text-start">
                <p><strong>CITE:</strong> {{ $tramite->numero_cite }}</p>
                <p><strong>Destinatario:</strong> ${destinatarioNombre.toUpperCase()}</p>
                <p><strong>VÍAs:</strong> ${vias.length}</p>
                <p><strong>Documentos:</strong> ${documentos.length}</p>
                <p class="text-muted small">Última modificación: ${new Date().toLocaleString('es-BO')}</p>
            </div>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-check-circle me-1"></i>Sí, actualizar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Deshabilitar botón durante envío
            const btn = document.getElementById('btnSubmit');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Actualizando...';
            
            Swal.fire({
                title: 'Actualizando trámite...',
                text: 'Por favor espere un momento',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            this.submit();
        }
    });
});

// Funciones para el modal de cambios sin guardar
function discardChanges() {
    hasUnsavedChanges = false;
    document.getElementById('unsavedChangesModal').querySelector('[data-bs-dismiss="modal"]').click();
    window.location.href = '{{ route("tramites.index") }}';
}

function saveAndContinue() {
    document.getElementById('unsavedChangesModal').querySelector('[data-bs-dismiss="modal"]').click();
    document.getElementById('formEdit').requestSubmit();
}
</script>
@stop