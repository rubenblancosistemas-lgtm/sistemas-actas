@extends('layouts.app')

@section('title', 'Reportes Estadísticos - Trámites')

@section('contenido')

<style>
    /* ============================================
       DISEÑO SUPER PRO MEJORADO
       ============================================ */
    
    .reportes-wrapper {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
        min-height: 100vh;
        padding: 30px;
        position: relative;
    }
    
    .reportes-wrapper::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: 
            radial-gradient(circle at 20% 50%, rgba(120, 119, 198, 0.3) 0%, transparent 50%),
            radial-gradient(circle at 80% 80%, rgba(255, 119, 198, 0.2) 0%, transparent 50%),
            radial-gradient(circle at 40% 20%, rgba(120, 219, 255, 0.2) 0%, transparent 50%);
        z-index: 0;
        pointer-events: none;
    }
    
    .chart-container-glass {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 8px 32px rgba(139, 92, 246, 0.15);
    }
    
    .chart-title {
        color: white;
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        text-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    
    .chart-title i {
        font-size: 1.3rem;
        color: #fbbf24;
    }
    
    .stat-card-glass {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 20px;
        padding: 25px;
        transition: all 0.4s ease;
        box-shadow: 0 8px 32px rgba(139, 92, 246, 0.1);
    }
    
    .stat-card-glass:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
    }
    
    .stat-card-glass.total {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.8) 0%, rgba(118, 75, 162, 0.8) 100%);
    }
    .stat-card-glass.concluidos {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.8) 0%, rgba(5, 150, 105, 0.8) 100%);
    }
    .stat-card-glass.pendientes {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.8) 0%, rgba(217, 119, 6, 0.8) 100%);
    }
    .stat-card-glass.en-proceso {
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.8) 0%, rgba(219, 39, 119, 0.8) 100%);
    }
    
    .stat-icon-glass {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: white;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        line-height: 1;
    }
    
    .stat-label {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        font-weight: 500;
        margin-top: 5px;
    }
    
    .table-glass {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(139, 92, 246, 0.15);
    }
    
    .table-glass thead th {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        font-weight: 600;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        padding: 15px;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table-glass tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.2s ease;
    }
    
    .table-glass tbody tr:hover {
        background: rgba(255, 255, 255, 0.15);
    }
    
    .table-glass tbody td {
        color: rgba(255, 255, 255, 0.9);
        padding: 12px 15px;
        vertical-align: middle;
    }
    
    .badge-glass {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .badge-concluido { background: rgba(16, 185, 129, 0.3); color: #a7f3d0; }
    .badge-pendiente { background: rgba(245, 158, 11, 0.3); color: #fde68a; }
    .badge-en_proceso { background: rgba(236, 72, 153, 0.3); color: #f9a8d4; }
    .badge-archivado { background: rgba(100, 116, 139, 0.3); color: #cbd5e1; }
    
    .btn-back-glass {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        color: white;
        padding: 10px 25px;
        border-radius: 30px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-back-glass:hover {
        background: rgba(255, 255, 255, 0.35);
        color: white;
        transform: translateX(-5px);
    }
    
    .page-title {
        color: white;
        font-size: 2rem;
        font-weight: 800;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }
    
    /* Leyenda personalizada mejorada */
    .custom-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 20px;
        justify-content: center;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        transition: all 0.2s ease;
    }
    
    .legend-item:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-2px);
    }
    
    .legend-color {
        width: 16px;
        height: 16px;
        border-radius: 6px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .legend-label {
        color: white;
        font-size: 0.85rem;
        font-weight: 600;
    }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-in { animation: fadeInUp 0.6s ease forwards; }
    .animate-delay-1 { animation-delay: 0.1s; }
    .animate-delay-2 { animation-delay: 0.2s; }
    .animate-delay-3 { animation-delay: 0.3s; }
    .animate-delay-4 { animation-delay: 0.4s; }
</style>

<div class="reportes-wrapper">
    <div style="position: relative; z-index: 1;">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 animate-in">
            <h1 class="page-title mb-0">
                <i class="bi bi-graph-up-arrow me-3"></i>Reportes Estadísticos
            </h1>
            <a href="{{ route('tramites.index') }}" class="btn-back-glass">
                <i class="bi bi-arrow-left"></i>Volver a Trámites
            </a>
        </div>

        <!-- Tarjetas de Resumen -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3 animate-in animate-delay-1">
                <div class="stat-card-glass total">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Total Trámites</div>
                            <div class="stat-number">{{ $totalTramites }}</div>
                        </div>
                        <div class="stat-icon-glass">
                            <i class="bi bi-folder-symlink"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3 animate-in animate-delay-2">
                <div class="stat-card-glass concluidos">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Concluidos</div>
                            <div class="stat-number">{{ $porEstado['concluido'] ?? 0 }}</div>
                        </div>
                        <div class="stat-icon-glass">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3 animate-in animate-delay-3">
                <div class="stat-card-glass pendientes">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">Pendientes</div>
                            <div class="stat-number">{{ $porEstado['pendiente'] ?? 0 }}</div>
                        </div>
                        <div class="stat-icon-glass">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3 animate-in animate-delay-4">
                <div class="stat-card-glass en-proceso">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label">En Proceso</div>
                            <div class="stat-number">{{ $porEstado['en_proceso'] ?? 0 }}</div>
                        </div>
                        <div class="stat-icon-glass">
                            <i class="bi bi-gear-wide-connected"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FILA 1: Gráficos -->
        <div class="row mb-4">
            <!-- Gráfico de Barras con Gradiente Mejorado -->
            <div class="col-lg-8 mb-4 animate-in animate-delay-2">
                <div class="chart-container-glass">
                    <div class="chart-title">
                        <i class="bi bi-calendar-event"></i>
                        Trámites por Mes - {{ date('Y') }}
                    </div>
                    <div style="height: 350px;">
                        <canvas id="chartMeses"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Gráfico de Dona con Leyenda -->
            <div class="col-lg-4 mb-4 animate-in animate-delay-3">
                <div class="chart-container-glass">
                    <div class="chart-title">
                        <i class="bi bi-pie-chart"></i>
                        Distribución por Estado
                    </div>
                    <div style="height: 280px; position: relative;">
                        <canvas id="chartEstado"></canvas>
                    </div>
                    <!-- Leyenda personalizada -->
                    <div class="custom-legend">
                        <div class="legend-item">
                            <div class="legend-color" style="background: #fbbf24;"></div>
                            <span class="legend-label">Pendiente</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #ec4899;"></div>
                            <span class="legend-label">En Proceso</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #10b981;"></div>
                            <span class="legend-label">Concluido</span>
                        </div>
                        <div class="legend-item">
                            <div class="legend-color" style="background: #8b5cf6;"></div>
                            <span class="legend-label">Archivado</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FILA 2: Top Unidades + Últimos Trámites -->
        <div class="row">
            <!-- Gráfico de Barras Horizontales Mejorado -->
            <div class="col-lg-6 mb-4 animate-in animate-delay-3">
                <div class="chart-container-glass">
                    <div class="chart-title">
                        <i class="bi bi-building"></i>
                        Top 5 Unidades Destinatarias
                    </div>
                    <div style="height: 300px;">
                        <canvas id="chartUnidades"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- ✅ ÚLTIMOS TRÁMITES - MANTENIDO -->
            <div class="col-lg-6 mb-4 animate-in animate-delay-4">
                <div class="table-glass">
                    <div class="p-3 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
                        <div class="chart-title mb-0">
                            <i class="bi bi-clock-history"></i>
                            Últimos Trámites
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table-glass mb-0">
                            <thead>
                                <tr>
                                    <th>CITE</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recientes as $tramite)
                                <tr>
                                    <td>
                                        <a href="{{ route('tramites.show', $tramite) }}" class="text-decoration-none" style="color: #a5b4fc; font-weight: 600;">
                                            {{ Str::limit($tramite->numero_cite, 25) }}
                                        </a>
                                    </td>
                                    <td>{{ $tramite->fecha_emision->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge-glass badge-{{ $tramite->estado }}">
                                            {{ ucfirst(str_replace('_', ' ', $tramite->estado)) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // Configuración global
        Chart.defaults.font.family = "'Segoe UI', 'Helvetica Neue', 'Arial', sans-serif";
        Chart.defaults.color = 'rgba(255, 255, 255, 0.8)';
        
        // Datos desde PHP
        const mesesLabels = @json($mesesLabels ?? []);
        const mesesData = @json($mesesData ?? []);
        const estadoPendiente = {{ $porEstado['pendiente'] ?? 0 }};
        const estadoEnProceso = {{ $porEstado['en_proceso'] ?? 0 }};
        const estadoConcluido = {{ $porEstado['concluido'] ?? 0 }};
        const estadoArchivado = {{ $porEstado['archivado'] ?? 0 }};
        const unidadesLabels = @json($porUnidad->keys()->map(fn($k) => Str::limit($k, 25)) ?? []);
        const unidadesData = @json($porUnidad->values() ?? []);
        
        // 1. GRÁFICO DE BARRAS CON GRADIENTE MEJORADO (Imagen 1)
        const ctxMeses = document.getElementById('chartMeses')?.getContext('2d');
        if (ctxMeses) {
            // Gradiente vertical púrpura→rosa
            const gradientMeses = ctxMeses.createLinearGradient(0, 0, 0, 350);
            gradientMeses.addColorStop(0, 'rgba(168, 85, 247, 0.95)');
            gradientMeses.addColorStop(0.5, 'rgba(236, 72, 153, 0.85)');
            gradientMeses.addColorStop(1, 'rgba(236, 72, 153, 0.75)');
            
            new Chart(ctxMeses, {
                type: 'bar',
                data: {
                    labels: mesesLabels,
                    datasets: [{
                        label: 'Trámites',
                        data: mesesData,
                        backgroundColor: gradientMeses,
                        borderColor: 'rgba(255, 255, 255, 0.3)',
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        barThickness: 50,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(76, 29, 149, 0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: 'rgba(168, 85, 247, 0.5)',
                            borderWidth: 2,
                            cornerRadius: 12,
                            padding: 12,
                            displayColors: false,
                            titleFont: { size: 14, weight: 'bold' },
                            bodyFont: { size: 13 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { 
                                stepSize: 1, 
                                color: 'rgba(255,255,255,0.8)',
                                font: { size: 11, weight: '500' }
                            },
                            grid: { 
                                color: 'rgba(255, 255, 255, 0.1)',
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { 
                                color: 'rgba(255,255,255,0.8)',
                                font: { size: 11, weight: '500' }
                            }
                        }
                    }
                }
            });
        }

        // 2. GRÁFICO DE DONA CON LEYENDA (Imagen 2)
        const ctxEstado = document.getElementById('chartEstado')?.getContext('2d');
        if (ctxEstado) {
            new Chart(ctxEstado, {
                type: 'doughnut',
                data: {
                    labels: ['Pendiente', 'En Proceso', 'Concluido', 'Archivado'],
                    datasets: [{
                        data: [estadoPendiente, estadoEnProceso, estadoConcluido, estadoArchivado],
                        backgroundColor: ['#fbbf24', '#ec4899', '#10b981', '#8b5cf6'],
                        borderColor: 'rgba(255, 255, 255, 0.4)',
                        borderWidth: 4,
                        hoverOffset: 15,
                        offset: [0, 0, 0, 0]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(76, 29, 149, 0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            cornerRadius: 12,
                            borderWidth: 2,
                            borderColor: 'rgba(236, 72, 153, 0.5)',
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    let value = context.parsed;
                                    let total = estadoPendiente + estadoEnProceso + estadoConcluido + estadoArchivado;
                                    let percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                    return label + ': ' + value + ' (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }

        // 3. GRÁFICO DE BARRAS HORIZONTALES CON GRADIENTES (Imagen 3)
        const ctxUnidades = document.getElementById('chartUnidades')?.getContext('2d');
        if (ctxUnidades) {
            // Crear gradientes individuales para cada barra
            const gradientColors = [
                'rgba(168, 85, 247, 0.9)',
                'rgba(236, 72, 153, 0.9)',
                'rgba(59, 130, 246, 0.9)',
                'rgba(16, 185, 129, 0.9)',
                'rgba(245, 158, 11, 0.9)'
            ];
            
            const backgroundColors = unidadesData.map((_, i) => {
                const g = ctxUnidades.createLinearGradient(0, 0, 400, 0);
                g.addColorStop(0, gradientColors[i % gradientColors.length]);
                g.addColorStop(1, gradientColors[i % gradientColors.length].replace('0.9', '0.5'));
                return g;
            });
            
            new Chart(ctxUnidades, {
                type: 'bar',
                data: {
                    labels: unidadesLabels,
                    datasets: [{
                        label: 'Trámites',
                        data: unidadesData,
                        backgroundColor: backgroundColors,
                        borderColor: gradientColors,
                        borderWidth: 2,
                        borderRadius: 12,
                        borderSkipped: false,
                        barThickness: 45,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(76, 29, 149, 0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            cornerRadius: 12,
                            padding: 12,
                            displayColors: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { 
                                stepSize: 1, 
                                color: 'rgba(255,255,255,0.8)',
                                font: { size: 11, weight: '500' }
                            },
                            grid: { 
                                color: 'rgba(255, 255, 255, 0.1)',
                                drawBorder: false
                            }
                        },
                        y: {
                            grid: { display: false, drawBorder: false },
                            ticks: { 
                                color: 'rgba(255,255,255,0.95)',
                                font: { size: 11, weight: '600' }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endsection