@extends('adminlte::page')

@section('title', 'Trámites Documentales')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        
        --card-shadow: 0 10px 40px rgba(0,0,0,0.08);
        --card-hover-shadow: 0 20px 60px rgba(0,0,0,0.12);
        --border-radius-lg: 16px;
        --border-radius-md: 12px;
        --border-radius-sm: 8px;
        
        --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    /* Filtros de Búsqueda */
    .filter-card {
        border: none;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--card-shadow);
        background: #fff;
        margin-bottom: 1.5rem;
    }

    .filter-card .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding: 1.25rem 1.5rem;
        border-radius: var(--border-radius-lg) var(--border-radius-lg) 0 0;
    }

    .filter-card .card-header h5 {
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #1e293b;
    }

    .filter-card .card-body {
        padding: 1.5rem;
    }

    .form-control, .form-select {
        border-radius: var(--border-radius-sm);
        border: 1px solid #e2e8f0;
        padding: 0.625rem 1rem;
        font-size: 0.9rem;
        transition: var(--transition-smooth);
        background: #f8fafc;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.15);
        background: #fff;
    }

    .form-label {
        font-weight: 600;
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .btn-search {
        background: var(--primary-gradient);
        border: none;
        color: #fff;
        padding: 0.625rem 1.5rem;
        border-radius: var(--border-radius-sm);
        font-weight: 600;
        transition: var(--transition-smooth);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-search:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: #fff;
    }

    .btn-clear {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        color: #64748b;
        padding: 0.625rem 1.5rem;
        border-radius: var(--border-radius-sm);
        font-weight: 600;
        transition: var(--transition-smooth);
    }

    .btn-clear:hover {
        background: #e2e8f0;
        color: #475569;
    }

    /* Tabla de Trámites */
    .table-card {
        border: none;
        border-radius: var(--border-radius-lg);
        box-shadow: var(--card-shadow);
        background: #fff;
        overflow: hidden;
    }

    .table-card .card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .table-card .card-header h5 {
        font-weight: 700;
        font-size: 1rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #1e293b;
    }

    .table thead th {
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        padding: 1rem 1.25rem;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        white-space: nowrap;
    }

    .table tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        color: #334155;
    }

    .table tbody tr {
        transition: var(--transition-smooth);
    }

    .table tbody tr:hover {
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.03) 100%);
        transform: scale(1.002);
    }

    /* Indicador de Impresión */
    .impreso-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.375rem 0.75rem;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .impreso-pendiente {
        background: rgba(245, 158, 11, 0.15);
        color: #d97706;
    }

    .impreso-completado {
        background: rgba(16, 185, 129, 0.15);
        color: #059669;
    }

    /* Botones de Acción */
    .btn-action {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: var(--border-radius-sm);
        transition: var(--transition-smooth);
        border: none;
        margin: 0 2px;
        font-size: 0.9rem;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .btn-view { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .btn-view:hover { background: #3b82f6; color: #fff; }

    .btn-print { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .btn-print:hover { background: #10b981; color: #fff; }

    .btn-edit { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .btn-edit:hover { background: #f59e0b; color: #fff; }

    .btn-delete { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .btn-delete:hover { background: #ef4444; color: #fff; }

    /* Botones de Header */
    .btn-header {
        padding: 0.5rem 1rem;
        border-radius: var(--border-radius-sm);
        font-weight: 600;
        font-size: 0.85rem;
        transition: var(--transition-smooth);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid transparent;
    }

    .btn-reports {
        background: rgba(139, 92, 246, 0.1);
        color: #8b5cf6;
        border-color: rgba(139, 92, 246, 0.3);
    }
    .btn-reports:hover {
        background: #8b5cf6;
        color: #fff;
    }

    .btn-excel {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.3);
    }
    .btn-excel:hover {
        background: #10b981;
        color: #fff;
    }

    .btn-new {
        background: var(--primary-gradient);
        color: #fff;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    .btn-new:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: #fff;
    }

    /* Estado Vacío */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #64748b;
    }

    .empty-state-icon {
        font-size: 5rem;
        margin-bottom: 1.5rem;
        opacity: 0.3;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .empty-state-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.5rem;
    }

    .empty-state-text {
        font-size: 0.9rem;
        color: #64748b;
        margin-bottom: 1.5rem;
    }

    .btn-create-first {
        background: var(--primary-gradient);
        border: none;
        color: #fff;
        padding: 0.75rem 2rem;
        border-radius: var(--border-radius-md);
        font-weight: 600;
        transition: var(--transition-smooth);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-create-first:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        color: #fff;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-responsive-stack tr {
            display: flex;
            flex-direction: column;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            border-radius: var(--border-radius-md);
            padding: 1rem;
            background: #fff;
        }
        
        .table-responsive-stack td {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border: none;
            border-bottom: 1px solid #f1f5f9;
        }
        
        .table-responsive-stack td::before {
            content: attr(data-label);
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
        }
        
        .table-responsive-stack thead { display: none; }
        
        .btn-action {
            width: 28px;
            height: 28px;
            margin: 2px;
        }
    }

    /* Dark Mode */
    body.dark-mode .filter-card,
    body.dark-mode .table-card {
        background: #1e293b;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    }

    body.dark-mode .table thead th {
        background: #0f172a;
        border-bottom-color: #334155;
        color: #94a3b8;
    }

    body.dark-mode .table tbody td {
        border-bottom-color: #334155;
        color: #e2e8f0;
    }

    body.dark-mode .table tbody tr:hover {
        background: linear-gradient(90deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
    }

    body.dark-mode .form-control,
    body.dark-mode .form-select {
        background: #0f172a;
        border-color: #334155;
        color: #e2e8f0;
    }

    body.dark-mode .form-control:focus,
    body.dark-mode .form-select:focus {
        background: #1e293b;
        border-color: #667eea;
    }
</style>
@stop

@section('content')
<div class="container-fluid py-4">
    
    <!-- HEADER DE PÁGINA -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="mb-1" style="font-weight: 800; color: #1e293b;">
                <i class="bi bi-folder2-open me-2" style="color: #667eea;"></i>
                Trámites Documentales
            </h2>
            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                Gestión de Hoja de Ruta y Legalizaciones
            </p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('tramites.reportes') }}" class="btn btn-header btn-reports">
                <i class="bi bi-graph-up"></i>
                <span class="d-none d-sm-inline">Reportes</span>
            </a>
            <button onclick="exportToExcel()" class="btn btn-header btn-excel">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span class="d-none d-sm-inline">Excel</span>
            </button>
            <a href="{{ route('tramites.create') }}" class="btn btn-header btn-new">
                <i class="bi bi-plus-circle-fill"></i>
                <span class="d-none d-sm-inline">Nuevo Trámite</span>
            </a>
        </div>
    </div>

    <!-- FILTROS DE BÚSQUEDA -->
    <div class="filter-card">
        <div class="card-header">
            <h5>
                <i class="bi bi-funnel" style="color: #667eea;"></i>
                Filtros de Búsqueda
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('tramites.index') }}" method="GET" id="filterForm">
                <div class="row g-3">
                    <div class="col-12 col-md-3">
                        <label class="form-label">
                            <i class="bi bi-hash me-1"></i> Número CITE
                        </label>
                        <input type="text" name="cite" class="form-control" 
                               placeholder="Ej: GAMEA/UAC/001/26" 
                               value="{{ request('cite') }}">
                    </div>
                    
                    <div class="col-12 col-md-3">
                        <label class="form-label">
                            <i class="bi bi-person me-1"></i> Destinatario
                        </label>
                        <input type="text" name="destinatario" class="form-control" 
                               placeholder="Nombre, cargo o unidad" 
                               value="{{ request('destinatario') }}">
                    </div>
                    
                    <div class="col-12 col-md-2">
                        <label class="form-label">
                            <i class="bi bi-building me-1"></i> Unidad
                        </label>
                        <select name="unidad" class="form-select">
                            <option value="">Todas las unidades</option>
                            @foreach($unidades ?? [] as $unidad)
                                <option value="{{ $unidad }}" {{ request('unidad') == $unidad ? 'selected' : '' }}>
                                    {{ $unidad }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-12 col-md-2">
                        <label class="form-label">
                            <i class="bi bi-calendar3 me-1"></i> Desde
                        </label>
                        <input type="date" name="desde" class="form-control" 
                               value="{{ request('desde') }}">
                    </div>
                    
                    <div class="col-12 col-md-2">
                        <label class="form-label">
                            <i class="bi bi-calendar3 me-1"></i> Hasta
                        </label>
                        <input type="date" name="hasta" class="form-control" 
                               value="{{ request('hasta') }}">
                    </div>
                    
                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-search">
                            <i class="bi bi-search me-1"></i> Buscar
                        </button>
                        <a href="{{ route('tramites.index') }}" class="btn btn-clear">
                            <i class="bi bi-x-circle me-1"></i> Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLA DE TRÁMITES -->
    <div class="table-card">
        <div class="card-header">
            <h5>
                <i class="bi bi-list-task" style="color: #667eea;"></i>
                Listado de Trámites
            </h5>
            <div class="d-flex gap-2">
                <span class="text-muted" style="font-size: 0.85rem;">
                    <i class="bi bi-info-circle me-1"></i>
                    <span id="totalRegistros">{{ $tramites->total() ?? 0 }}</span> registros encontrados
                </span>
            </div>
        </div>
        <div class="table-responsive">
            @if($tramites && $tramites->count() > 0)
            <table class="table table-hover table-responsive-stack" id="tablaTramites">
                <thead>
                    <tr>
                        <th style="width: 180px;">CITE</th>
                        <th style="width: 130px;">Fecha</th>
                        <th style="width: 160px;">Atención CITE</th>
                        <th>Asunto</th>
                        <th style="width: 150px;">Destinatario</th>
                        <th style="width: 100px; text-align: center;">🖨️ Impreso</th>
                        <th style="width: 180px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tramites as $tramite)
                    <tr>
                        <!-- CITE -->
                        <td data-label="CITE">
                            <a href="{{ route('tramites.show', $tramite) }}" 
                               class="text-decoration-none fw-semibold"
                               style="color: #667eea;">
                                {{ $tramite->numero_cite }}
                            </a>
                            @if($tramite->registro)
                                <br>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    <i class="bi bi-link-45deg me-1"></i>
                                    {{ Str::limit($tramite->registro->numero_contrato ?? '', 15) }}
                                </small>
                            @endif
                        </td>
                        
                        <!-- FECHA -->
                        <td data-label="Fecha">
                            <div class="fw-semibold">{{ $tramite->fecha_emision ? $tramite->fecha_emision->format('d/m/Y') : 'N/A' }}</div>
                            @if($tramite->fecha_emision)
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    {{ $tramite->fecha_emision->diffForHumans() }}
                                </small>
                            @endif
                        </td>
                        
                        <!-- ATENCIÓN CITE (Referencia) -->
                        <td data-label="Atención CITE">
                            @if($tramite->referencia)
                                <span class="badge bg-info text-dark" style="font-size: 0.75rem;">
                                    {{ Str::limit($tramite->referencia, 20) }}
                                </span>
                            @else
                                <span class="text-muted" style="font-size: 0.85rem;">N/A</span>
                            @endif
                        </td>
                        
                        <!-- ASUNTO -->
                        <td data-label="Asunto">
                            <span class="text-truncate d-inline-block" 
                                  style="max-width: 250px;" 
                                  title="{{ $tramite->asunto ?? 'Sin asunto' }}">
                                {{ Str::limit($tramite->asunto ?? 'Sin asunto', 50) }}
                            </span>
                        </td>
                        
                        <!-- DESTINATARIO -->
                        <td data-label="Destinatario">
                            <span class="text-truncate d-inline-block" style="max-width: 140px;" 
                                  title="{{ $tramite->destinatario_nombre }}">
                                {{ $tramite->destinatario_nombre ?? 'N/A' }}
                            </span>
                        </td>
                        
                        <!-- 🖨️ IMPRESO (Indicador) -->
                        <td data-label="Impreso" class="text-center">
                            @if($tramite->impreso)
                                <span class="impreso-indicator impreso-completado" 
                                      title="Impreso el {{ $tramite->fecha_impresion ? $tramite->fecha_impresion->format('d/m/Y H:i') : 'N/A' }}">
                                    🟢 ✅
                                </span>
                            @else
                                <span class="impreso-indicator impreso-pendiente" title="Pendiente de impresión">
                                    🟡 
                                </span>
                            @endif
                        </td>
                        
                        <!-- ACCIONES -->
                        <td data-label="Acciones">
                            <div class="d-flex flex-wrap justify-content-center">
                                <a href="{{ route('tramites.show', $tramite) }}" 
                                   class="btn-action btn-view" 
                                   title="Ver detalle"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('tramites.imprimir', $tramite) }}" 
                                   class="btn-action btn-print" 
                                   title="Imprimir"
                                   data-bs-toggle="tooltip"
                                   target="_blank">
                                    <i class="bi bi-printer"></i>
                                </a>
                                <a href="{{ route('tramites.edit', $tramite) }}" 
                                   class="btn-action btn-edit" 
                                   title="Editar"
                                   data-bs-toggle="tooltip">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button onclick="confirmarEliminar('{{ route('tramites.destroy', $tramite) }}', '{{ $tramite->numero_cite }}')" 
                                        class="btn-action btn-delete" 
                                        title="Eliminar"
                                        data-bs-toggle="tooltip">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Paginación -->
            <div class="p-3">
                {{ $tramites->links('pagination::bootstrap-5') }}
            </div>
            
            @else
            <!-- Estado Vacío -->
            <div class="empty-state">
                <i class="bi bi-folder-x empty-state-icon"></i>
                <h4 class="empty-state-title">No hay trámites registrados</h4>
                <p class="empty-state-text">
                    Comienza creando un nuevo trámite documental para gestionar tu hoja de ruta
                </p>
                <a href="{{ route('tramites.create') }}" class="btn-create-first">
                    <i class="bi bi-plus-circle-fill"></i>
                    Crear Primer Trámite
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    window.APP_ROUTES = {
        tramitesExport: '{{ route("tramites.export") }}',
        tramitesIndex: '{{ route("tramites.index") }}'
    };
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('js/dark-mode.js') }}"></script>

<script>
    const SwalMixin = Swal.mixin({
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6b7280',
        buttonsStyling: true,
        customClass: {
            confirmButton: 'btn btn-primary mx-2',
            cancelButton: 'btn btn-secondary mx-2',
            popup: 'rounded-4'
        }
    });

    function showToast(message, type = 'success') {
        const Toast = SwalMixin.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        const icons = { success: 'success', error: 'error', warning: 'warning', info: 'info' };

        Toast.fire({
            icon: icons[type] || 'success',
            title: message
        });
    }

    function confirmarEliminar(url, itemName = 'este trámite') {
        SwalMixin.fire({
            title: '¿Eliminar trámite?',
            html: `¿Estás seguro de eliminar <strong>${itemName}</strong>?<br><br>
                   <span class="text-danger"><i class="bi bi-exclamation-triangle me-1"></i>Esta acción no se puede deshacer.</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: '<i class="bi bi-trash me-2"></i>Sí, eliminar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.querySelector(`form[action="${url}"]`);
                
                if (!form) {
                    form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;
                    form.innerHTML = `@csrf @method('DELETE')`;
                    document.body.appendChild(form);
                }
                
                form.submit();
            }
        });
    }

    function exportToExcel() {
        showLoading('Generando Excel...', 'Espere un momento');
        setTimeout(() => {
            window.location.href = window.APP_ROUTES.tramitesExport;
            closeLoading();
            showToast('Exportación iniciada', 'success');
        }, 500);
    }

    function showLoading(title = 'Procesando...', text = '') {
        SwalMixin.fire({
            title: title,
            text: text,
            allowOutsideClick: false,
            allowEscapeKey: false,
            didOpen: () => { Swal.showLoading(); }
        });
    }

    function closeLoading() { Swal.close(); }

    $(document).ready(function() {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

        @if(session('success'))
            showToast('{{ session('success') }}', 'success');
        @endif

        @if(session('error'))
            SwalMixin.fire({
                title: 'Error',
                text: '{{ session('error') }}',
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        @endif
    });
</script>
@stop