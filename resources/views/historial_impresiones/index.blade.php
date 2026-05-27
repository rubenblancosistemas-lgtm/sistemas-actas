@extends('layouts.app')

@section('contenido')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --info-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        --dark-bg: #0f172a;
        --card-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        --transition: all 0.3s ease;
    }

    /* ============================================
       HEADER MODERNO
       ============================================ */
    .page-header-modern {
        background: var(--primary-gradient);
        padding: 25px 30px;
        border-radius: 20px;
        margin-bottom: 30px;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
        animation: slideDown 0.6s ease;
    }

    .page-header-modern::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-20px); }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header-modern h4 {
        color: white;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-header-modern p {
        color: rgba(255, 255, 255, 0.9);
        margin: 8px 0 0 0;
    }

    .btn-back-modern {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid white;
        color: white;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 600;
        transition: var(--transition);
    }

    .btn-back-modern:hover {
        background: white;
        color: #667eea;
        transform: translateY(-2px);
    }

    /* ============================================
       STATS CARDS - ALINEACIÓN UNIFICADA
       ============================================ */
    .stats-row {
        display: flex;
        gap: 20px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }

    .stat-card-modern {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: var(--card-shadow);
        border: none;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        animation: fadeInUp 0.6s ease;
        animation-fill-mode: both;
        flex: 1;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .stat-card-modern:nth-child(1) { animation-delay: 0.1s; }
    .stat-card-modern:nth-child(2) { animation-delay: 0.2s; }
    .stat-card-modern:nth-child(3) { animation-delay: 0.3s; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .stat-card-modern:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
    }

    .stat-card-modern.primary {
        background: var(--primary-gradient);
        color: white;
    }

    .stat-card-modern.success {
        background: var(--success-gradient);
        color: white;
    }

    .stat-card-modern.warning {
        background: var(--warning-gradient);
        color: white;
    }

    .stat-icon-modern {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
    }

    .stat-card-modern.primary .stat-icon-modern { background: rgba(255,255,255,0.3); }
    .stat-card-modern.success .stat-icon-modern { background: rgba(255,255,255,0.3); }
    .stat-card-modern.warning .stat-icon-modern { background: rgba(255,255,255,0.3); }

    .stat-value-modern {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 10px 0;
    }

    .stat-footer-modern {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.85rem;
        opacity: 0.9;
    }

    /* ============================================
       TARJETA DE CATEGORÍAS - DISEÑO UNIFICADO
       ============================================ */
    .category-card-main {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 10px 40px rgba(250, 112, 154, 0.3);
        position: relative;
        overflow: hidden;
        flex: 1;
        min-height: 250px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        animation: fadeInUp 0.6s ease;
        animation-delay: 0.3s;
        animation-fill-mode: both;
    }

    .category-card-main::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        pointer-events: none;
    }

    .category-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
        position: relative;
        z-index: 2;
    }

    .category-header-content h6 {
        color: white;
        font-size: 0.9rem;
        font-weight: 600;
        margin: 0;
        opacity: 0.95;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .category-total {
        color: white;
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1.1;
        margin-top: 5px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .category-icon-box {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        backdrop-filter: blur(5px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .category-list-container {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 15px;
        padding: 10px;
        position: relative;
        z-index: 2;
        margin-top: auto;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .category-item-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 12px;
        margin-bottom: 8px;
        background: white;
        border-radius: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .category-item-box:last-child {
        margin-bottom: 0;
    }

    .category-item-box:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .category-item-info {
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }

    .category-item-icon {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .category-item-text {
        flex: 1;
        min-width: 0;
    }

    .category-item-name {
        font-weight: 700;
        font-size: 0.85rem;
        color: #1e293b;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .category-item-detail {
        font-size: 0.7rem;
        color: #64748b;
    }

    .category-item-badge {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(102, 126, 234, 0.4);
    }

    /* ============================================
       TARJETAS DE CONTENIDO
       ============================================ */
    .content-card-modern {
        background: white;
        border-radius: 20px;
        box-shadow: var(--card-shadow);
        border: none;
        overflow: hidden;
        animation: fadeInUp 0.6s ease;
        animation-delay: 0.4s;
        animation-fill-mode: both;
    }

    .card-header-modern {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 20px 25px;
        border-bottom: 2px solid rgba(102, 126, 234, 0.2);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-title-modern {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .badge-modern {
        background: var(--primary-gradient);
        color: white;
        padding: 6px 18px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.85rem;
    }

    /* ============================================
       TABLA DE HISTORIAL - MEJORADA Y COMPACTA
       ============================================ */
    .history-table-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
    }

    .history-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .history-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .history-table thead th {
        color: white;
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .history-table thead th:first-child {
        border-radius: 15px 0 0 0;
    }

    .history-table thead th:last-child {
        border-radius: 0 15px 0 0;
    }

    .history-table tbody tr {
        background: white;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .history-table tbody tr:last-child {
        border-bottom: none;
    }

    .history-table tbody tr:hover {
        background: #f8fafc;
        transform: scale(1.01);
    }

    .history-table tbody td {
        padding: 12px 15px;
        font-size: 0.85rem;
        vertical-align: middle;
    }

    .history-cell-content {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .history-cell-label {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 500;
    }

    .history-cell-value {
        font-weight: 600;
        color: #1e293b;
    }

    .history-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .history-badge.success {
        background: rgba(16, 185, 129, 0.15);
        color: #10b981;
    }

    .history-badge.pending {
        background: rgba(245, 158, 11, 0.15);
        color: #f59e0b;
    }

    .history-badge.category {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .history-ejemplares-badge {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    /* ============================================
       PAGINACIÓN MEJORADA - COMPACTA Y PROFESIONAL
       ============================================ */
    .history-footer-compact {
        background: #f8fafc;
        padding: 15px 25px;
        border-top: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .history-info-text {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
    }

    .pagination-compact {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pagination-compact .page-item {
        list-style: none;
        display: inline-block;
    }

    .pagination-compact .page-link {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 35px;
        height: 35px;
        padding: 0 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: white;
        color: #667eea;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .pagination-compact .page-link:hover {
        background: var(--primary-gradient);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .pagination-compact .page-item.active .page-link {
        background: var(--primary-gradient);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .pagination-compact .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .pagination-compact .page-item.disabled .page-link:hover {
        background: white;
        color: #667eea;
        transform: none;
        box-shadow: none;
    }

    .pagination-arrow {
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: white;
        color: #667eea;
        font-size: 1rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .pagination-arrow:hover:not(.disabled) {
        background: var(--primary-gradient);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .pagination-arrow.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* ============================================
       EMPTY STATE
       ============================================ */
    .empty-state-modern {
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
    }

    .empty-state-modern i {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.2;
        color: #667eea;
    }

    /* ============================================
       LIVE INDICATOR
       ============================================ */
    .live-indicator-modern {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        background: rgba(16, 185, 129, 0.15);
        border-radius: 30px;
        font-size: 0.8rem;
        color: #10b981;
        font-weight: 600;
        margin-top: 12px;
    }

    .live-dot-modern {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        animation: pulse-modern 2s infinite;
    }

    @keyframes pulse-modern {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.5); }
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 992px) {
        .stat-card-modern, .category-card-main {
            min-height: auto;
        }
    }

    @media (max-width: 768px) {
        .page-header-modern {
            text-align: center;
            padding: 20px;
        }
        
        .page-header-modern .d-flex {
            flex-direction: column;
            gap: 15px;
        }
        
        .stat-card-modern {
            margin-bottom: 15px;
        }

        .category-card-main {
            padding: 20px;
        }
        
        .category-total {
            font-size: 2.2rem;
        }
        
        .category-item-box {
            padding: 10px 12px;
        }
        
        .category-item-icon {
            width: 35px;
            height: 35px;
            font-size: 1rem;
        }

        .history-table {
            font-size: 0.8rem;
        }

        .history-table thead th,
        .history-table tbody td {
            padding: 8px 10px;
        }

        .history-footer-compact {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }

        .pagination-compact {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>

<div class="container-fluid py-4">
    
    <!-- Header Moderno -->
    <div class="page-header-modern">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h4>
                    <i class="bi bi-printer-fill"></i>
                    Historial de Impresiones
                </h4>
                <p class="mb-0">Registros de actas generadas e impresiones guardadas en el sistema</p>
                <div class="live-indicator-modern">
                    <span class="live-dot-modern"></span>
                    En tiempo real
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-back-modern">
                <i class="bi bi-arrow-left"></i> Volver al Panel
            </a>
        </div>
    </div>

    <!-- Stats Cards - Fila Unificada -->
    <div class="stats-row">
        <!-- Tarjeta 1: Impresiones Totales -->
        <div class="stat-card-modern primary">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold mb-1 opacity-75">Impresiones Totales</h6>
                    <div class="stat-value-modern">{{ \App\Models\HistorialImpresion::count() }}</div>
                    <div class="stat-footer-modern">
                        <i class="bi bi-calendar3"></i>
                        <span>Últimos 30 días</span>
                    </div>
                </div>
                <div class="stat-icon-modern">
                    <i class="bi bi-printer"></i>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 2: Actas Generadas -->
        <div class="stat-card-modern success">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="fw-bold mb-1 opacity-75">Actas Generadas</h6>
                    <div class="stat-value-modern">{{ $historias->whereNotNull('codigo_acta')->count() ?? 0 }}</div>
                    <div class="stat-footer-modern">
                        <i class="bi bi-check-circle"></i>
                        <span>Completadas</span>
                    </div>
                </div>
                <div class="stat-icon-modern">
                    <i class="bi bi-file-earmark-check"></i>
                </div>
            </div>
        </div>
        
        <!-- Tarjeta 3: Categorías (Diseño Unificado) -->
        <div class="category-card-main">
            <!-- Encabezado -->
            <div class="category-header">
                <div class="category-header-content">
                    <h6>Categorías</h6>
                    <div class="category-total">{{ $categorias->count() }}</div>
                    <small style="color: rgba(255,255,255,0.9); font-size: 0.8rem;">
                        <i class="bi bi-pie-chart me-1"></i>Distribución
                    </small>
                </div>
                <div class="category-icon-box">
                    <i class="bi bi-folder2-open"></i>
                </div>
            </div>

            <!-- Lista Interna -->
            <div class="category-list-container">
                @if($categorias && $categorias->count() > 0)
                    @foreach($categorias as $cat)
                    <div class="category-item-box">
                        <div class="category-item-info">
                            <div class="category-item-icon">
                                <i class="bi bi-folder-fill"></i>
                            </div>
                            <div class="category-item-text">
                                <div class="category-item-name">{{ ucfirst($cat->categoria) }}</div>
                                <div class="category-item-detail">Ejemplares: {{ $cat->ejemplares ?? 0 }}</div>
                            </div>
                        </div>
                        <div class="category-item-badge">{{ $cat->total }}</div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <small class="text-muted">Sin categorías</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Contenido Principal - Tabla de Historial Mejorada -->
    <div class="row g-4">
        <div class="col-12">
            <div class="content-card-modern">
                <div class="card-header-modern">
                    <div class="card-title-modern">
                        <i class="bi bi-clock-history" style="color: #667eea;"></i>
                        Historial de Impresiones
                    </div>
                    <span class="badge-modern">{{ $historias->total() }} registros</span>
                </div>
                
                @if($historias && $historias->count() > 0)
                    <div class="history-table-card">
                        <div class="table-responsive">
                            <table class="history-table">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Contrato</th>
                                        <th>Acta</th>
                                        <th>Hoja Ruta</th>
                                        <th>Documento</th>
                                        <th>Ej.</th>
                                        <th>Usuario</th>
                                        <th>Categoría</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($historias as $historial)
                                    <tr>
                                        <td>
                                            <div class="history-cell-content">
                                                <span class="history-cell-value">
                                                    {{ $historial->fecha_impresion->format('d/m/Y') }}
                                                </span>
                                                <span class="history-cell-label">
                                                    {{ $historial->fecha_impresion->format('H:i') }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="history-cell-value">
                                                {{ $historial->registro->numero_contrato ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="history-badge {{ $historial->codigo_acta ? 'success' : 'pending' }}">
                                                {{ $historial->codigo_acta ?? 'Pendiente' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="history-cell-value">{{ $historial->hoja_ruta ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="history-cell-label">{{ $historial->tipo_documento ?? 'Acta' }}</span>
                                        </td>
                                        <td>
                                            <span class="history-ejemplares-badge">
                                                {{ $historial->ejemplares ?? 0 }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="history-cell-value">
                                                {{ $historial->user->name ?? 'Sistema' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="history-badge category">
                                                {{ $historial->categoria }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginación Mejorada y Compacta -->
                        <div class="history-footer-compact">
                            <span class="history-info-text">
                                Mostrando {{ $historias->count() }} de {{ $historias->total() }} registros
                            </span>
                            
                            @if($historias->hasPages())
                            <nav>
                                <ul class="pagination-compact mb-0">
                                    {{-- Previous Button --}}
                                    @if($historias->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="pagination-arrow disabled">
                                                <i class="bi bi-chevron-left"></i>
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="pagination-arrow" href="{{ $historias->previousPageUrl() }}" rel="prev">
                                                <i class="bi bi-chevron-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    {{-- Pagination Numbers --}}
                                    @foreach($historias->getUrlRange(1, $historias->lastPage()) as $page => $url)
                                        @if($page == $historias->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Button --}}
                                    @if($historias->hasMorePages())
                                        <li class="page-item">
                                            <a class="pagination-arrow" href="{{ $historias->nextPageUrl() }}" rel="next">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="pagination-arrow disabled">
                                                <i class="bi bi-chevron-right"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="empty-state-modern">
                        <i class="bi bi-inbox"></i>
                        <h5 class="fw-bold mb-2">No hay registros de impresiones</h5>
                        <p class="mb-0">Las impresiones realizadas aparecerán aquí automáticamente</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Animación de entrada suave al hacer scroll
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observar tarjetas
        document.querySelectorAll('.stat-card-modern, .content-card-modern, .category-card-main, .category-item-box').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    });
</script>
@endsection