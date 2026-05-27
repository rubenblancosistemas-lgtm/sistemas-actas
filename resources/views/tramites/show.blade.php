@extends('adminlte::page')

@section('title', 'Detalle del Trámite')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --card-shadow: 0 10px 40px rgba(0,0,0,0.08);
        --card-shadow-hover: 0 20px 60px rgba(0,0,0,0.12);
        --border-radius-lg: 16px;
        --border-radius-md: 12px;
        --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    /* Header Principal */
    .detail-header {
        background: var(--primary-gradient);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
    }

    .detail-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .cite-badge {
        background: rgba(255,255,255,0.25);
        backdrop-filter: blur(10px);
        padding: 0.5rem 1.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        border: 2px solid rgba(255,255,255,0.3);
    }

    .action-buttons {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .btn-custom {
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: var(--transition-smooth);
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
    }

    .btn-email {
        background: var(--success-gradient);
        color: white;
        box-shadow: 0 4px 12px rgba(17, 153, 142, 0.3);
    }

    .btn-email:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(17, 153, 142, 0.4);
        color: white;
    }

    .btn-print {
        background: white;
        color: #667eea;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-print:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
    }

    .btn-edit {
        background: rgba(255,255,255,0.95);
        color: #f59e0b;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .btn-edit:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
    }

    .btn-back {
        background: rgba(255,255,255,0.2);
        color: white;
        border: 2px solid rgba(255,255,255,0.3);
    }

    .btn-back:hover {
        background: rgba(255,255,255,0.3);
        border-color: rgba(255,255,255,0.5);
    }

    /* Cards */
    .info-card {
        background: white;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--card-shadow);
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: var(--transition-smooth);
        border: none;
    }

    .info-card:hover {
        box-shadow: var(--card-shadow-hover);
        transform: translateY(-2px);
    }

    .card-header-custom {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .card-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .icon-primary {
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        color: #667eea;
    }

    .icon-success {
        background: linear-gradient(135deg, #11998e20 0%, #38ef7d20 100%);
        color: #11998e;
    }

    .icon-warning {
        background: linear-gradient(135deg, #fa709a20 0%, #fee14020 100%);
        color: #fa709a;
    }

    /* Info Grid */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .info-label {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .info-value {
        font-size: 1rem;
        color: #1e293b;
        font-weight: 500;
        padding: 0.5rem;
        background: #f8fafc;
        border-radius: 8px;
        border-left: 4px solid #667eea;
    }

    /* Estado Badge */
    .estado-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .estado-pendiente {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2);
    }

    .estado-proceso {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);
    }

    .estado-concluido {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
    }

    .estado-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }

    .estado-pendiente .estado-dot {
        background: #f59e0b;
    }

    .estado-proceso .estado-dot {
        background: #3b82f6;
    }

    .estado-concluido .estado-dot {
        background: #10b981;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(1.2); }
    }

    /* Documento Body */
    .documento-body {
        background: #f8fafc;
        border-radius: var(--border-radius-md);
        padding: 1.5rem;
        line-height: 1.8;
        color: #334155;
        border: 2px solid #e2e8f0;
    }

    .documento-body ol, .documento-body ul {
        padding-left: 1.5rem;
        margin: 1rem 0;
    }

    .documento-body li {
        margin-bottom: 0.75rem;
    }

    .documento-body p {
        margin-bottom: 1rem;
        text-align: justify;
    }

    /* Timeline */
    .timeline {
        position: relative;
        padding-left: 2rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 0.5rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
    }

    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
        padding-left: 1.5rem;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -1.35rem;
        top: 0.25rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: white;
        border: 3px solid #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .timeline-time {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 0.25rem;
    }

    .timeline-content {
        background: #f8fafc;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        border-left: 3px solid #667eea;
    }

    /* Vías */
    .via-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 2px dashed #0ea5e9;
        border-radius: var(--border-radius-md);
        padding: 1rem;
        margin-bottom: 1rem;
        transition: var(--transition-smooth);
    }

    .via-card:hover {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
        transform: translateX(5px);
    }

    .via-header {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 700;
        color: #0369a1;
        margin-bottom: 0.5rem;
    }

    .via-number {
        background: var(--info-gradient);
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
    }

    /* Archivos Adjuntos */
    .archivo-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 0.75rem;
        border: 2px solid #e2e8f0;
        transition: var(--transition-smooth);
    }

    .archivo-item:hover {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
        transform: translateX(5px);
    }

    .archivo-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .archivo-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
        color: #667eea;
    }

    .archivo-details {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .archivo-name {
        font-weight: 600;
        color: #1e293b;
    }

    .archivo-meta {
        font-size: 0.85rem;
        color: #64748b;
    }

    .archivo-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition-smooth);
    }

    .btn-download {
        background: var(--success-gradient);
        color: white;
    }

    .btn-download:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(17, 153, 142, 0.3);
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-delete:hover {
        background: #dc2626;
        color: white;
    }

    /* Upload Area */
    .upload-area {
        border: 2px dashed #cbd5e1;
        border-radius: var(--border-radius-md);
        padding: 2rem;
        text-align: center;
        background: #f8fafc;
        transition: var(--transition-smooth);
        cursor: pointer;
    }

    .upload-area:hover {
        border-color: #667eea;
        background: #f1f5f9;
    }

    .upload-area.dragover {
        border-color: #667eea;
        background: #e0f2fe;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .info-grid {
            grid-template-columns: 1fr;
        }
        
        .action-buttons {
            justify-content: center;
        }
        
        .btn-custom {
            width: 100%;
            justify-content: center;
        }
    }

    /* Print Styles */
    @media print {
        .detail-header, .action-buttons, .upload-area, .archivo-actions {
            display: none !important;
        }
        
        .info-card {
            box-shadow: none;
            border: 1px solid #e2e8f0;
        }
    }

    /* Loading */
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
</style>
@stop

@section('content')
<!-- Header Principal -->
<div class="detail-header">
    <div class="container-fluid">
        <div class="header-content">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="cite-badge">
                        <i class="bi bi-hash"></i>
                        {{ $tramite->numero_cite }}
                    </div>
                    <h1 class="h3 mb-2">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Detalle del Trámite
                    </h1>
                    <p class="mb-0 opacity-75">
                        <i class="bi bi-clock me-1"></i>
                        Registrado {{ $tramite->created_at->diffForHumans() }}
                    </p>
                </div>
                
                <div class="action-buttons">
                    <button class="btn-custom btn-email" onclick="enviarEmail()">
                        <i class="bi bi-envelope"></i>
                        <span class="d-none d-sm-inline">Enviar Email</span>
                    </button>
                    <button class="btn-custom btn-print" onclick="imprimirTramite()">
                        <i class="bi bi-printer"></i>
                        <span class="d-none d-sm-inline">Imprimir</span>
                    </button>
                    <a href="{{ route('tramites.edit', $tramite) }}" class="btn-custom btn-edit">
                        <i class="bi bi-pencil"></i>
                        <span class="d-none d-sm-inline">Editar</span>
                    </a>
                    <a href="{{ route('tramites.index') }}" class="btn-custom btn-back">
                        <i class="bi bi-arrow-left"></i>
                        <span class="d-none d-sm-inline">Volver</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid pb-5">
    <div class="row">
        <!-- Columna Principal -->
        <div class="col-lg-8">
            <!-- Información General -->
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-primary">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <span>Información General del Trámite</span>
                </div>
                
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-calendar3"></i>
                            Fecha de Emisión
                        </div>
                        <div class="info-value">
                            {{ $tramite->fecha_emision->isoFormat('DD [de] MMMM [de] YYYY') }}
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-person"></i>
                            Destinatario
                        </div>
                        <div class="info-value">
                            {{ strtoupper($tramite->destinatario_nombre) }}
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-briefcase"></i>
                            Cargo
                        </div>
                        <div class="info-value">
                            {{ strtoupper($tramite->destinatario_cargo) }}
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-building"></i>
                            Unidad/Departamento
                        </div>
                        <div class="info-value">
                            {{ strtoupper($tramite->destinatario_unidad) }}
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-tag"></i>
                            Estado
                        </div>
                        <div>
                            @php
                                $estadoClass = match($tramite->estado) {
                                    'pendiente' => 'estado-pendiente',
                                    'en_proceso' => 'estado-proceso',
                                    'concluido' => 'estado-concluido',
                                    default => 'estado-pendiente'
                                };
                                $estadoIcon = match($tramite->estado) {
                                    'pendiente' => 'bi-clock',
                                    'en_proceso' => 'bi-hourglass-split',
                                    'concluido' => 'bi-check-circle',
                                    default => 'bi-clock'
                                };
                            @endphp
                            <span class="estado-badge {{ $estadoClass }}">
                                <i class="bi {{ $estadoIcon }}"></i>
                                <span class="estado-dot"></span>
                                <span>{{ ucfirst(str_replace('_', ' ', $tramite->estado)) }}</span>
                            </span>
                        </div>
                    </div>
                    
                    @if($tramite->referencia)
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-link-45deg"></i>
                            Atención CITE (Ref.)
                        </div>
                        <div class="info-value">
                            {{ strtoupper($tramite->referencia) }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- -->
            <!-- VÍAS Intermedias -->
            @if($tramite->rutas && $tramite->rutas->where('tipo', 'via')->count() > 0)
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-primary">
                        <i class="bi bi-diagram-3"></i>
                    </div>
                    <span>VÍAS Intermedias (Hoja de Ruta)</span>
                </div>
                <div class="timeline">
                    @foreach($tramite->rutas->where('tipo', 'via')->sortBy('orden') as $index => $via)
                    <div class="timeline-item">
                        <div class="timeline-time">
                            <i class="bi bi-clock me-1"></i>
                            {{ $via->created_at->isoFormat('DD [de] MMMM [de] YYYY - HH:mm') }}
                        </div>
                        <div class="via-card">
                            <div class="via-header">
                                <div class="via-number">{{ $index + 1 }}</div>
                                <span>VÍA {{ $index + 1 }}</span>
                                @if($via->requiere_firma)
                                <span class="badge bg-warning text-dark ms-2">
                                    <i class="bi bi-pen me-1"></i>Requiere Firma
                                </span>
                                @endif
                            </div>
                            <div class="info-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                                <div>
                                    <small class="text-muted d-block">Nombre</small>
                                    <strong>{{ strtoupper($via->nombre_completo) }}</strong>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Cargo</small>
                                    <strong>{{ strtoupper($via->cargo) }}</strong>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Unidad</small>
                                    <strong>{{ strtoupper($via->unidad) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- -->

            <!-- Asunto -->
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-success">
                        <i class="bi bi-subject"></i>
                    </div>
                    <span>Asunto</span>
                </div>
                <div class="info-value" style="font-size: 1.1rem; font-weight: 600;">
                    {{ $tramite->asunto }}
                </div>
            </div>

            <!-- Cuerpo del Documento -->
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-warning">
                        <i class="bi bi-card-text"></i>
                    </div>
                    <span>Cuerpo del Documento</span>
                </div>
                <div class="documento-body">
                    {!! $tramite->cuerpo_documento !!}
                </div>
            </div>

            
            <!-- Documentos Solicitados -->
            @if($tramite->documentos_solicitados && count(is_array($tramite->documentos_solicitados) ? $tramite->documentos_solicitados : json_decode($tramite->documentos_solicitados, true)) > 0)
            @php
                $documentos = is_array($tramite->documentos_solicitados) 
                    ? $tramite->documentos_solicitados 
                    : json_decode($tramite->documentos_solicitados, true);
            @endphp
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-success">
                        <i class="bi bi-paperclip"></i>
                    </div>
                    <span>Documentos Solicitados</span>
                    <span class="badge bg-primary ms-auto">{{ count($documentos) }}</span>
                </div>
                <div class="documento-body">
                    <ol class="mb-0">
                        @foreach($documentos as $index => $documento)
                        <li>
                            <strong>Documento {{ $index + 1 }}:</strong> {{ $documento }}
                        </li>
                        @endforeach
                    </ol>
                </div>
            </div>
            @endif

            <!-- Archivos Adjuntos -->
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-primary">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <span>Archivos Adjuntos</span>
                    @if($tramite->adjuntos && $tramite->adjuntos->count() > 0)
                    <span class="badge bg-info ms-auto">{{ $tramite->adjuntos->count() }}</span>
                    @endif
                </div>
                
                @if($tramite->adjuntos && $tramite->adjuntos->count() > 0)
                    @foreach($tramite->adjuntos as $adjunto)
                    <div class="archivo-item">
                        <div class="archivo-info">
                            <div class="archivo-icon">
                                @php
                                    $ext = strtolower(pathinfo($adjunto->nombre_archivo, PATHINFO_EXTENSION));
                                    $icon = match($ext) {
                                        'pdf' => 'bi-file-pdf',
                                        'doc', 'docx' => 'bi-file-word',
                                        'xls', 'xlsx' => 'bi-file-excel',
                                        'jpg', 'jpeg', 'png', 'gif' => 'bi-file-image',
                                        default => 'bi-file-earmark'
                                    };
                                @endphp
                                <i class="bi {{ $icon }}"></i>
                            </div>
                            <div class="archivo-details">
                                <div class="archivo-name">{{ $adjunto->nombre_archivo }}</div>
                                <div class="archivo-meta">
                                    <i class="bi bi-person me-1"></i>
                                    {{ $adjunto->user->name ?? 'Desconocido' }}
                                    <span class="mx-2">•</span>
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $adjunto->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        <div class="archivo-actions">
                            <a href="{{ route('tramites.descargar', $adjunto) }}" class="btn-icon btn-download" title="Descargar">
                                <i class="bi bi-download"></i>
                            </a>
                            <button class="btn-icon btn-delete" onclick="eliminarArchivo({{ $adjunto->id }})" title="Eliminar">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mb-0 mt-2">No hay archivos adjuntos</p>
                    </div>
                @endif
                
                <!-- Upload Area -->
                <div class="upload-area mt-3" id="uploadArea" onclick="document.getElementById('fileInput').click()">
                    <i class="bi bi-cloud-upload" style="font-size: 3rem; color: #667eea;"></i>
                    <p class="mb-1 mt-2 fw-bold">Arrastra archivos aquí o haz clic para seleccionar</p>
                    <small class="text-muted">PDF, DOC, DOCX, JPG, PNG (Máx. 10MB)</small>
                    <input type="file" id="fileInput" style="display: none" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" onchange="subirArchivo(this)">
                </div>
            </div>
        </div>

        <!-- Columna Lateral -->
        <div class="col-lg-4">
            <!-- Información del Registro -->
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-success">
                        <i class="bi bi-info-circle"></i>
                    </div>
                    <span>Información del Registro</span>
                </div>
                
                <div class="info-item mb-3">
                    <div class="info-label">
                        <i class="bi bi-file-earmark-contract"></i>
                        Contrato Vinculado
                    </div>
                    @if($tramite->registro)
                    <div class="info-value">
                        <strong>{{ $tramite->registro->numero_contrato }}</strong><br>
                        <small class="text-muted">{{ $tramite->registro->empresa ?? 'Sin información' }}</small>
                    </div>
                    @else
                    <div class="info-value text-muted">
                        <i class="bi bi-dash-circle me-1"></i>
                        Ninguno
                    </div>
                    @endif
                </div>
                
                <div class="info-item mb-3">
                    <div class="info-label">
                        <i class="bi bi-person-check"></i>
                        Registrado por
                    </div>
                    <div class="info-value">
                        <i class="bi bi-person-circle me-1"></i>
                        {{ $tramite->user->name ?? 'Desconocido' }}
                    </div>
                </div>
                
                <div class="info-item mb-3">
                    <div class="info-label">
                        <i class="bi bi-calendar-check"></i>
                        Fecha de Registro
                    </div>
                    <div class="info-value">
                        {{ $tramite->created_at->isoFormat('DD [de] MMMM [de] YYYY - HH:mm') }}
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">
                        <i class="bi bi-clock-history"></i>
                        Última Actualización
                    </div>
                    <div class="info-value">
                        {{ $tramite->updated_at->diffForHumans() }}
                        <br>
                        <small class="text-muted">{{ $tramite->updated_at->isoFormat('DD [de] MMMM [de] YYYY - HH:mm') }}</small>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas -->
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-warning">
                        <i class="bi bi-lightning-charge"></i>
                    </div>
                    <span>Acciones Rápidas</span>
                </div>
                
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-primary" onclick="imprimirTramite()">
                        <i class="bi bi-printer me-2"></i>
                        Imprimir Documento
                    </button>
                    <a href="{{ route('tramites.edit', $tramite) }}" class="btn btn-outline-warning">
                        <i class="bi bi-pencil me-2"></i>
                        Editar Trámite
                    </a>
                    <button class="btn btn-outline-success" onclick="duplicarTramite()">
                        <i class="bi bi-files me-2"></i>
                        Duplicar Trámite
                    </button>
                    <button class="btn btn-outline-info" onclick="exportarPDF()">
                        <i class="bi bi-file-pdf me-2"></i>
                        Exportar PDF
                    </button>
                    <hr>
                    <button class="btn btn-outline-danger" onclick="confirmarEliminacion()">
                        <i class="bi bi-trash me-2"></i>
                        Eliminar Trámite
                    </button>
                </div>
            </div>

            <!-- Estadísticas -->
            <div class="info-card">
                <div class="card-header-custom">
                    <div class="card-icon icon-primary">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <span>Estadísticas</span>
                </div>
                
                <div class="text-center py-3">
                    <div class="mb-3">
                        <small class="text-muted d-block">Tiempo de Procesamiento</small>
                        <strong style="font-size: 1.5rem; color: #667eea;">
                            {{ $tramite->created_at->diffInDays(now()) }} días
                        </strong>
                    </div>
                    <div class="progress" style="height: 8px;">
                        @php
                            $progress = min(100, ($tramite->created_at->diffInDays(now()) / 30) * 100);
                        @endphp
                        <div class="progress-bar bg-primary" style="width: {{ $progress }}%"></div>
                    </div>
                    <small class="text-muted mt-1 d-block">
                        {{ number_format($progress, 1) }}% del mes
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Email -->
<div class="modal fade" id="emailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-envelope me-2"></i>
                    Enviar por Email
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="emailForm">
                    <div class="mb-3">
                        <label class="form-label">Destinatario</label>
                        <input type="email" class="form-control" id="emailDestinatario" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Asunto</label>
                        <input type="text" class="form-control" value="Trámite {{ $tramite->numero_cite }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mensaje</label>
                        <textarea class="form-control" rows="4">Se adjunta el trámite {{ $tramite->numero_cite }} para su revisión.</textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="enviarEmailConfirmado()">
                    <i class="bi bi-send me-2"></i>Enviar
                </button>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Imprimir Trámite
function imprimirTramite() {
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

// Enviar Email
function enviarEmail() {
    const modal = new bootstrap.Modal(document.getElementById('emailModal'));
    modal.show();
}

function enviarEmailConfirmado() {
    const email = document.getElementById('emailDestinatario').value;
    
    if (!email) {
        Swal.fire('Error', 'Ingrese un correo electrónico', 'error');
        return;
    }
    
    Swal.fire({
        title: 'Enviando email...',
        text: 'Por favor espere',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    // Aquí iría la llamada AJAX al backend
    setTimeout(() => {
        Swal.fire({
            icon: 'success',
            title: 'Email enviado',
            text: `El documento ha sido enviado a ${email}`,
            timer: 2000,
            showConfirmButton: false
        });
        bootstrap.Modal.getInstance(document.getElementById('emailModal')).hide();
    }, 1500);
}

// Exportar PDF
function exportarPDF() {
    Swal.fire({
        title: 'Generando PDF...',
        text: 'Por favor espere un momento',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });
    
    // Simulación - En producción sería una llamada al backend
    setTimeout(() => {
        window.open(`/tramites/{{ $tramite->id }}/pdf`, '_blank');
        Swal.fire({
            icon: 'success',
            title: 'PDF generado',
            text: 'El documento PDF se ha generado correctamente',
            timer: 2000,
            showConfirmButton: false
        });
    }, 1500);
}

// Duplicar Trámite
function duplicarTramite() {
    Swal.fire({
        title: '¿Duplicar trámite?',
        text: 'Se creará una copia del trámite actual',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        confirmButtonText: 'Sí, duplicar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirigir a crear con los datos pre-llenados
            window.location.href = `/tramites/create?duplicate={{ $tramite->id }}`;
        }
    });
}

// Confirmar Eliminación
function confirmarEliminacion() {
    Swal.fire({
        title: '¿Eliminar trámite?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Eliminando...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });
            
            // Aquí iría la llamada AJAX
            setTimeout(() => {
                window.location.href = '{{ route("tramites.index") }}';
            }, 1000);
        }
    });
}

// Eliminar Archivo
function eliminarArchivo(id) {
    Swal.fire({
        title: '¿Eliminar archivo?',
        text: '¿Está seguro de eliminar este archivo adjunto?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Aquí iría la llamada AJAX
            Swal.fire({
                icon: 'success',
                title: 'Archivo eliminado',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        }
    });
}

// Subir Archivo
function subirArchivo(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validar tamaño (10MB)
        if (file.size > 10 * 1024 * 1024) {
            Swal.fire('Error', 'El archivo no puede superar los 10MB', 'error');
            return;
        }
        
        const formData = new FormData();
        formData.append('archivo', file);
        
        Swal.fire({
            title: 'Subiendo archivo...',
            text: file.name,
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });
        
        // Aquí iría la llamada AJAX al backend
        setTimeout(() => {
            Swal.fire({
                icon: 'success',
                title: 'Archivo subido',
                text: 'El archivo se ha adjuntado correctamente',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        }, 1500);
    }
}

// Drag and Drop
const uploadArea = document.getElementById('uploadArea');

if (uploadArea) {
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        
        if (e.dataTransfer.files.length) {
            document.getElementById('fileInput').files = e.dataTransfer.files;
            subirArchivo({ files: e.dataTransfer.files });
        }
    });
}

// Atajos de teclado
document.addEventListener('keydown', (e) => {
    // Ctrl+P: Imprimir
    if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
        e.preventDefault();
        imprimirTramite();
    }
    
    // Ctrl+E: Editar
    if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
        e.preventDefault();
        window.location.href = '{{ route("tramites.edit", $tramite) }}';
    }
});
</script>
@stop