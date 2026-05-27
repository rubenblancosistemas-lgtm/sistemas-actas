@extends('layouts.app')

@section('contenido')
<style>
    /* 📊 TARJETAS DE ESTADÍSTICAS */
    .stat-card {
        border: none;
        border-radius: 16px;
        padding: 25px;
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255,255,255,0.1);
        z-index: 0;
    }
    
    .stat-card > * {
        position: relative;
        z-index: 1;
    }
    
    .stat-card-blue {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border-left: 5px solid #0a58ca;
    }
    
    .stat-card-yellow {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        border-left: 5px solid #ff9800;
    }
    
    .stat-card-green {
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        border-left: 5px solid #146c43;
    }
    
    .stat-icon {
        position: absolute;
        right: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 3.5rem;
        opacity: 0.3;
    }
    
    .stat-label {
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.9;
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .stat-value {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0;
    }
    
    /* 🔍 ESTILOS PARA FILTROS Y BUSCADOR */
    .filter-section {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-radius: 16px;
        padding: 20px 25px;
        margin: 25px 0;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid rgba(13, 110, 253, 0.1);
    }
    
    .filter-label {
        font-weight: 700;
        color: #1976d2;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-right: 15px;
        font-size: 0.95rem;
    }
    
    .filter-label i {
        color: #1976d2;
        font-size: 1.1rem;
    }
    
    .filter-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        margin-right: 8px;
        margin-bottom: 8px;
        border-radius: 50px;
        border: 2px solid #dee2e6;
        background: white;
        color: #6c757d;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .filter-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #adb5bd;
        color: #495057;
    }
    
    .filter-pill.active {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        color: white;
        border-color: #0d6efd;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
    }
    
    .filter-pill[data-tipo="obras"] { border-left: 4px solid #e74c3c; }
    .filter-pill[data-tipo="ss-grales"] { border-left: 4px solid #3498db; }
    .filter-pill[data-tipo="bienes"] { border-left: 4px solid #2ecc71; }
    .filter-pill[data-tipo="modificatorios"] { border-left: 4px solid #f39c12; }
    
    .filter-pill.active[data-tipo="obras"] { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); }
    .filter-pill.active[data-tipo="ss-grales"] { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); }
    .filter-pill.active[data-tipo="bienes"] { background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); }
    .filter-pill.active[data-tipo="modificatorios"] { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); }
    
    .filter-badge {
        background: rgba(255,255,255,0.3);
        padding: 2px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        min-width: 24px;
        text-align: center;
    }
    
    .filter-pill.active .filter-badge {
        background: rgba(255,255,255,0.25);
        color: white;
    }
    
    .search-container {
        position: relative;
        max-width: 500px;
    }
    
    .search-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .search-icon {
        position: absolute;
        left: 20px;
        color: #6c757d;
        font-size: 1.1rem;
        z-index: 10;
        transition: color 0.3s ease;
    }
    
    .search-input {
        width: 100%;
        padding: 14px 50px 14px 50px;
        border: 2px solid #dee2e6;
        border-radius: 50px;
        font-size: 0.95rem;
        background: white;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .search-input:focus {
        outline: none;
        border-color: #0d6efd;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15), 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .search-input:focus + .search-icon {
        color: #0d6efd;
    }
    
    .search-button {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
        border-radius: 50%;
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(13, 110, 253, 0.3);
    }
    
    .search-button:hover {
        transform: translateY(-50%) scale(1.05);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.4);
    }
    
    .search-results {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        right: 0;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        max-height: 400px;
        overflow-y: auto;
        z-index: 1000;
        display: none;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .search-results.show {
        display: block;
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .search-result-item {
        padding: 15px 20px;
        border-bottom: 1px solid #f1f3f5;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .search-result-item:hover {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }
    
    .search-result-item:last-child {
        border-bottom: none;
    }
    
    .search-result-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }
    
    .search-result-content h6 {
        margin: 0;
        font-weight: 600;
        color: #2c3e50;
        font-size: 0.95rem;
    }
    
    .search-result-content small {
        color: #6c757d;
        font-size: 0.8rem;
    }
    
    .search-result-highlight {
        background: yellow;
        padding: 0 2px;
        border-radius: 2px;
        font-weight: 600;
    }
    
    .no-results {
        padding: 30px 20px;
        text-align: center;
        color: #6c757d;
    }
    
    .no-results i {
        font-size: 3rem;
        margin-bottom: 10px;
        opacity: 0.3;
    }
    
    .search-loading {
        position: absolute;
        right: 60px;
        top: 50%;
        transform: translateY(-50%);
        display: none;
    }
    
    .search-loading.show {
        display: block;
    }
</style>

<div class="container-fluid py-4" style="background: linear-gradient(135deg, #b3e5fc 0%, #81d4fa 50%, #4fc3f7 100%); min-height: 100vh;">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Registro de Contratos
            </h3>
            <p class="text-muted mb-0">Gestión de Contratos 2026 - Unidad de Archivo Central</p>
        </div>
        <a href="{{ route('registros.create') }}" class="btn btn-success shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> AGREGAR NUEVO CONTRATO
        </a>
    </div>

    <!-- 📊 TARJETAS DE ESTADÍSTICAS (DINÁMICAS) -->
    <div class="row mb-4">
    <!-- Total Contratos -->
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-label">Total Contratos</div>
            <!-- Aquí usamos la variable del controlador -->
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-icon"><i class="bi bi-files"></i></div>
        </div>
    </div>
    
    <!-- Monto Acumulado -->
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card stat-card-yellow">
            <div class="stat-label">Monto Acumulado</div>
            <!-- Aquí usamos la variable del controlador -->
            <div class="stat-value" style="color: #fff;">Bs. {{ number_format($stats['monto'], 2) }}</div>
            <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
        </div>
    </div>
    
    <!-- Actas Generadas -->
    <div class="col-lg-4 col-md-6 mb-3">
        <div class="stat-card stat-card-green">
            <div class="stat-label">Actas Generadas</div>
            <!-- Aquí usamos la variable del controlador -->
            <div class="stat-value">{{ $stats['actas'] }}</div>
            <div class="stat-icon"><i class="bi bi-printer"></i></div>
        </div>
    </div>
    </div>

    <!-- 🔍 SECCIÓN DE FILTROS Y BÚSQUEDA (FONDO CELESTE PASTEL) -->
    <div class="filter-section">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6 mb-3 mb-md-0">
                <div class="d-flex flex-wrap align-items-center">
                    <span class="filter-label">
                        <i class="bi bi-funnel"></i>
                        TIPO:
                    </span>
                    
                    <!-- TODOS -->
                    <a href="{{ route('registros.index') }}" 
                       class="filter-pill {{ !request('tipo') ? 'active' : '' }}" 
                       data-tipo="todos">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <span>TODOS</span>
                        <span class="filter-badge">{{ $stats['total'] }}</span>
                    </a>

                    <!-- OBRAS -->
                    @php
                        $obrasCount = \App\Models\Registro::where('tipo_contrato_id', 1)->count();
                    @endphp
                    <a href="{{ route('registros.index', ['tipo' => 1]) }}" 
                       class="filter-pill {{ request('tipo') == 1 ? 'active' : '' }}" 
                       data-tipo="obras">
                        <i class="bi bi-hammer"></i>
                        <span>OBRAS</span>
                        <span class="filter-badge">{{ $obrasCount }}</span>
                    </a>

                    <!-- SS. GRALES -->
                    @php
                        $ssGralCount = \App\Models\Registro::where('tipo_contrato_id', 2)->count();
                    @endphp
                    <a href="{{ route('registros.index', ['tipo' => 2]) }}" 
                       class="filter-pill {{ request('tipo') == 2 ? 'active' : '' }}" 
                       data-tipo="ss-grales">
                        <i class="bi bi-briefcase"></i>
                        <span>SS. GRALES</span>
                        <span class="filter-badge">{{ $ssGralCount }}</span>
                    </a>

                    <!-- BIENES -->
                    @php
                        $bienesCount = \App\Models\Registro::where('tipo_contrato_id', 3)->count();
                    @endphp
                    <a href="{{ route('registros.index', ['tipo' => 3]) }}" 
                       class="filter-pill {{ request('tipo') == 3 ? 'active' : '' }}" 
                       data-tipo="bienes">
                        <i class="bi bi-box-seam"></i>
                        <span>BIENES</span>
                        <span class="filter-badge">{{ $bienesCount }}</span>
                    </a>

                    <!-- MODIFICATORIOS -->
                    @php
                        $modifCount = \App\Models\Registro::where('tipo_contrato_id', 4)->count();
                    @endphp
                    <a href="{{ route('registros.index', ['tipo' => 4]) }}" 
                       class="filter-pill {{ request('tipo') == 4 ? 'active' : '' }}" 
                       data-tipo="modificatorios">
                        <i class="bi bi-pencil-square"></i>
                        <span>MODIFICATORIOS</span>
                        <span class="filter-badge">{{ $modifCount }}</span>
                    </a>
                </div>
            </div>

            <div class="col-lg-5 col-md-6">
                <div class="search-container">
                    <div class="search-input-wrapper">
                        <i class="bi bi-search search-icon"></i>
                        <input 
                            type="text" 
                            id="searchInput"
                            class="search-input" 
                            placeholder="Buscar contrato, código o empresa..."
                            value="{{ request('search') }}"
                            autocomplete="off"
                        >
                        <div class="search-loading" id="searchLoading">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">Buscando...</span>
                            </div>
                        </div>
                        <button type="button" class="search-button" onclick="realizarBusqueda()">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    
                    <!-- Resultados de búsqueda en tiempo real -->
                    <div class="search-results" id="searchResults"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- 📋 TABLA DE CONTRATOS (tu código existente de la tabla)... -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">N° CONTRATO</th>
                            <th>CÓDIGO ID</th>
                            <th>EMPRESA</th>
                            <th>PROYECTO / OBJETO</th>
                            <th class="text-end">MONTO (Bs)</th>
                            <th>ESTADO</th>
                            <th class="text-center pe-3">ACCIÓN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registros as $r)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $r->numero_contrato }}</td>
                            <td><small class="text-muted">{{ $r->codigo_identificacion }}</small></td>
                            <td>
                                <div class="text-truncate" style="max-width: 200px;" title="{{ $r->empresa->nombre }}">
                                    <small>{{ Str::limit($r->empresa->nombre, 40) }}</small>
                                </div>
                            </td>
                            <td>{{ Str::limit($r->objeto_proyecto, 50) }}</td>
                            <td class="text-end fw-bold text-success">{{ number_format($r->monto, 2) }}</td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border">
                                    {{ $r->tipoContrato->nombre }}
                                </span>
                            </td>
                            <td class="text-center pe-3">
                                <div class="btn-group">
                                    <a href="{{ route('registros.edit', $r) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('registros.show', $r) }}" class="btn btn-sm btn-outline-info" title="Ver Detalles">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Eliminar" onclick="confirmarEliminar({{ $r->id }}, '{{ $r->numero_contrato }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                No se encontraron registros
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            {{ $registros->links() }}
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Formulario oculto para DELETE -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
// 🔍 BÚSQUEDA EN TIEMPO REAL
let searchTimeout;
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');
const searchLoading = document.getElementById('searchLoading');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const query = e.target.value.trim();
        clearTimeout(searchTimeout);
        
        if (query.length < 2) {
            searchResults.classList.remove('show');
            return;
        }
        
        searchLoading.classList.add('show');
        
        searchTimeout = setTimeout(() => {
            buscarEnTiempoReal(query);
        }, 300);
    });
    
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.remove('show');
        }
    });
}

function buscarEnTiempoReal(query) {
    const tipoFiltro = new URLSearchParams(window.location.search).get('tipo') || '';
    
    fetch(`/registros/buscar-ajax?query=${encodeURIComponent(query)}&tipo=${tipoFiltro}`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        searchLoading.classList.remove('show');
        mostrarResultados(data);
    })
    .catch(error => {
        console.error('Error:', error);
        searchLoading.classList.remove('show');
        searchResults.classList.remove('show');
    });
}

function mostrarResultados(resultados) {
    if (resultados.length === 0) {
        searchResults.innerHTML = `
            <div class="no-results">
                <i class="bi bi-inbox"></i>
                <p class="mb-0">No se encontraron resultados</p>
            </div>
        `;
    } else {
        let html = '';
        resultados.forEach(item => {
            html += `
                <div class="search-result-item" onclick="irARegistro(${item.id})">
                    <div class="search-result-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="search-result-content">
                        <h6>${resaltarTexto(item.numero_contrato, searchInput.value)}</h6>
                        <small>
                            <i class="bi bi-hash me-1"></i>${resaltarTexto(item.codigo_identificacion, searchInput.value)}<br>
                            <i class="bi bi-building me-1"></i>${resaltarTexto(item.empresa_nombre, searchInput.value)}
                        </small>
                    </div>
                </div>
            `;
        });
        searchResults.innerHTML = html;
    }
    
    searchResults.classList.add('show');
}

function resaltarTexto(texto, busqueda) {
    if (!busqueda) return texto;
    const regex = new RegExp(`(${busqueda})`, 'gi');
    return texto.replace(regex, '<span class="search-result-highlight">$1</span>');
}

function irARegistro(id) {
    window.location.href = `/registros/${id}`;
}

function realizarBusqueda() {
    const query = searchInput.value.trim();
    if (query) {
        const tipoFiltro = new URLSearchParams(window.location.search).get('tipo') || '';
        window.location.href = `/registros?search=${encodeURIComponent(query)}&tipo=${tipoFiltro}`;
    }
}

if (searchInput) {
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            realizarBusqueda();
        }
    });
}

@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#28a745',
            timer: 3000
        });
    });
@endif

// 🗑️ FUNCIÓN PARA ELIMINAR REGISTRO
function confirmarEliminar(id, numeroContrato) {
    Swal.fire({
        title: '¿Eliminar registro?',
        html: `<strong>Contrato: ${numeroContrato}</strong><br><small class="text-muted">Esta acción no se puede deshacer</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        focusConfirm: false
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            form.action = `/registros/${id}`;
            form.submit();
        }
    });
}
</script>
@endsection 


