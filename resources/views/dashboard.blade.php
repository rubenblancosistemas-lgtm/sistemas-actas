@extends('layouts.app')

@section('contenido')
<style>
    :root {
        --pastel-orange: #fff5eb;
        --pastel-peach: #ffe4d6;
        --shadow-soft: 0 4px 16px rgba(255, 107, 53, 0.08);
    }

    /* 🌄 FONDO PASTEL NARANJA SIMPLE */
    .dashboard-bg {
        min-height: 100vh;
        background: linear-gradient(135deg, var(--pastel-orange) 0%, var(--pastel-peach) 100%);
        padding: 10px;
    }

    .dashboard-content {
        position: relative;
        z-index: 2;
    }

    /* 🎯 HEADER COMPACTO */
    .modern-dashboard-header {
        background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
        padding: 10px 12px;
        border-radius: 12px;
        margin-bottom: 10px;
        box-shadow: var(--shadow-soft);
    }

    .modern-dashboard-header h4 {
        color: white;
        font-weight: 700;
        margin: 0;
        font-size: 1rem;
    }

    .modern-dashboard-header p {
        color: rgba(255, 255, 255, 0.95);
        margin: 2px 0 0 0;
        font-size: 0.7rem;
    }

    .btn-gradient-export {
        background: linear-gradient(135deg, #fff 0%, #ffe4d6 100%);
        border: none;
        color: #ff6b35;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.7rem;
    }

    /* 📊 TARJETAS DE ESTADÍSTICAS CON NUEVOS COLORES */
    .stat-card-vibrant {
        background: white;
        border: none;
        border-radius: 12px;
        padding: 10px;
        box-shadow: var(--shadow-soft);
        height: 100%;
        position: relative;
        transition: all 0.3s ease;
    }

    .stat-card-vibrant:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
    }

    .stat-card-vibrant::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 5px;
        height: 100%;
        border-radius: 12px 0 0 12px;
    }

    /* 🟢 VERDE AGUA - Total Contratos */
    .stat-card-vibrant.teal::before { 
        background: linear-gradient(180deg, #20c997 0%, #17a2b8 100%); 
    }
    
    /* 🟢 VERDE - Actas Generadas */
    .stat-card-vibrant.green::before { 
        background: linear-gradient(180deg, #28a745 0%, #20c997 100%); 
    }
    
    /* 🟡 AMARILLO - Monto Acumulado */
    .stat-card-vibrant.yellow::before { 
        background: linear-gradient(180deg, #ffc107 0%, #ff9800 100%); 
    }
    
    /* 🔵 CELESTE OSCURO CON CELESTE - Empresas */
    .stat-card-vibrant.sky::before { 
        background: linear-gradient(180deg, #0072ff 0%, #00c6ff 100%); 
    }

    .stat-label-vibrant {
        font-size: 0.65rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .stat-icon-vibrant {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: white;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    /* 🟢 VERDE AGUA - Total Contratos */
    .stat-icon-vibrant.teal { 
        background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%); 
    }
    
    /* 🟢 VERDE - Actas Generadas */
    .stat-icon-vibrant.green { 
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%); 
    }
    
    /* 🟡 AMARILLO - Monto Acumulado */
    .stat-icon-vibrant.yellow { 
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); 
    }
    
    /* 🔵 CELESTE OSCURO CON CELESTE - Empresas */
    .stat-icon-vibrant.sky { 
        background: linear-gradient(135deg, #0072ff 0%, #00c6ff 100%); 
    }

    .stat-value-vibrant {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1e293b;
        margin: 4px 0;
    }

    /* 📊 TARJETAS DE CONTENIDO */
    .content-card-vibrant {
        background: white;
        border: none;
        border-radius: 12px;
        box-shadow: var(--shadow-soft);
        overflow: hidden;
        height: 100%;
    }

    .card-header-vibrant {
        background: linear-gradient(135deg, rgba(255, 245, 235, 0.8) 0%, rgba(255, 228, 214, 0.8) 100%);
        padding: 8px 10px;
        border-bottom: 2px solid rgba(255, 107, 53, 0.1);
    }

    .card-title-vibrant {
        font-size: 0.8rem;
        font-weight: 700;
        color: #ff6b35;
        margin: 0;
    }

    /* 📊 GRÁFICOS */
    .chart-container {
        position: relative;
        height: 160px;
    }

    .chart-container-small {
        position: relative;
        height: 120px;
    }

    /* 📋 TABLA */
    .modern-table-vibrant thead th {
        color: #ff6b35;
        padding: 8px;
        font-weight: 700;
        font-size: 0.7rem;
        text-transform: uppercase;
    }

    .modern-table-vibrant tbody td {
        padding: 8px;
        font-size: 0.75rem;
    }

    .table-badge-vibrant {
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 0.65rem;
        font-weight: 700;
        background: linear-gradient(135deg, rgba(255, 154, 158, 0.2) 0%, rgba(254, 207, 239, 0.2) 100%);
        color: #ff6b35;
    }

    /* 📱 ACTIVIDAD */
    .activity-item-vibrant {
        padding: 6px 8px;
        margin-bottom: 4px;
        border-radius: 8px;
        background: rgba(255, 245, 235, 0.3);
    }

    /* 🌊 TARJETAS DE ONDA (Promedios por Tipo) */
    .stat-card-wave {
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card-wave:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .modern-dashboard-header h4 {
            font-size: 0.9rem;
        }
        
        .stat-card-vibrant {
            margin-bottom: 8px;
        }
    }
</style>

<div class="dashboard-bg">
    <div class="container-fluid dashboard-content">
        
        <!-- Header -->
        <div class="modern-dashboard-header d-flex justify-content-between align-items-center">
            <div>
                <h4><i class="bi bi-hand-thumbs-up-fill"></i> Hola, {{ Auth::user()->name }} 👋</h4>
                <p>{{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</p>
            </div>
            <button class="btn-gradient-export">
                <i class="bi bi-download"></i> Exportar
            </button>
        </div>

        @php
            $totalContratos = \App\Models\Registro::count();
            $totalActas = \App\Models\Acta::count();
            $totalEmpresas = \App\Models\Empresa::count();
            $montoTotal = \App\Models\Registro::sum('monto');
        @endphp

        <!-- Stats con NUEVOS COLORES -->
        <div class="row g-2 mb-2">
            <!-- TOTAL CONTRATOS - VERDE AGUA -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-vibrant teal">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label-vibrant">Total Contratos</div>
                            <div class="stat-value-vibrant">{{ $totalContratos }}</div>
                        </div>
                        <div class="stat-icon-vibrant teal">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ACTAS GENERADAS - VERDE -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-vibrant green">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label-vibrant">Actas Generadas</div>
                            <div class="stat-value-vibrant">{{ $totalActas }}</div>
                        </div>
                        <div class="stat-icon-vibrant green">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MONTO ACUMULADO - AMARILLO -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-vibrant yellow">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label-vibrant">Monto Acumulado</div>
                            <div class="stat-value-vibrant">Bs. {{ number_format($montoTotal, 0, ',', '.') }}</div>
                        </div>
                        <div class="stat-icon-vibrant yellow">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- EMPRESAS - CELESTE OSCURO CON CELESTE -->
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-vibrant sky">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label-vibrant">Empresas</div>
                            <div class="stat-value-vibrant">{{ $totalEmpresas }}</div>
                        </div>
                        <div class="stat-icon-vibrant sky">
                            <i class="bi bi-building"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="row g-2 mb-2">
            <div class="col-lg-8">
                <div class="content-card-vibrant">
                    <div class="card-header-vibrant d-flex justify-content-between align-items-center">
                        <h6 class="card-title-vibrant mb-0"><i class="bi bi-graph-up"></i> Registro de Contratos por Mes</h6>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-info btn-sm" onclick="descargarGrafico('chartContratosMes')" style="padding: 1px 6px; font-size: 0.7rem;"><i class="bi bi-download"></i></button>
                        </div>
                    </div>
                    <div class="card-body p-2">
                        <div class="chart-container">
                            <canvas id="chartContratosMes"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card-vibrant">
                    <div class="card-header-vibrant">
                        <h6 class="card-title-vibrant mb-0"><i class="bi bi-pie-chart"></i> Distribución por Tipo</h6>
                    </div>
                    <div class="card-body p-2">
                        <div class="chart-container-small">
                            <canvas id="chartTipos"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Promedios por Tipo con diseño de ONDAS -->
        <div class="row g-2 mb-2">
            <div class="col-12">
                <h5 class="fw-700 mb-2" style="color: #ff6b35; font-size: 0.8rem;">
                    <i class="bi bi-graph-up-arrow me-2"></i>Promedios por Tipo
                </h5>
            </div>
            @php
                $tiposContrato = \App\Models\TipoContrato::with(['registros'])->get();
                $colores = [
                    ['icon' => 'bi-hammer', 'gradient' => 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)'],
                    ['icon' => 'bi-briefcase', 'gradient' => 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'],
                    ['icon' => 'bi-box-seam', 'gradient' => 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)'],
                    ['icon' => 'bi-pencil-square', 'gradient' => 'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)']
                ];
            @endphp
            
            @foreach($tiposContrato as $index => $tipo)
            @php
                $contador = $tipo->registros->count();
                $promedio = $contador > 0 ? $tipo->registros->sum('monto') / $contador : 0;
                $totalTipo = $tipo->registros->sum('monto');
                $color = $colores[$index] ?? $colores[0];
            @endphp
            <div class="col-xl-3 col-md-6">
                <div class="stat-card-wave" style="background: {{ $color['gradient'] }}; padding: 12px;">
                    <!-- Wave SVG Background -->
                    <svg style="position: absolute; bottom: 0; left: 0; width: 100%; height: 60px; opacity: 0.2;" viewBox="0 0 1440 320" preserveAspectRatio="none">
                        <path fill="#ffffff" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
                    </svg>
                    
                    <div class="d-flex justify-content-between align-items-start mb-2" style="position: relative; z-index: 1;">
                        <div style="color: white;">
                            <div style="font-size: 0.6rem; opacity: 0.9; text-transform: uppercase; margin-bottom: 4px;">{{ $tipo->nombre }}</div>
                            <div style="font-size: 1.3rem; font-weight: 700; color: white; margin: 4px 0;">Bs. {{ number_format($promedio, 0) }}</div>
                            <small style="color: rgba(255, 255, 255, 0.9); display: block; margin-top: 4px; font-size: 0.65rem;">
                                <i class="bi bi-graph-up me-1"></i>Promedio
                            </small>
                        </div>
                        <div style="width: 36px; height: 36px; border-radius: 12px; background: rgba(255, 255, 255, 0.25); display: flex; align-items: center; justify-content: center; color: white; font-size: 1.1rem; backdrop-filter: blur(10px);">
                            <i class="bi {{ $color['icon'] }}"></i>
                        </div>
                    </div>
                    
                    <div style="border-top: 1px solid rgba(255, 255, 255, 0.2); margin: 8px 0;"></div>
                    
                    <div class="d-flex justify-content-between" style="color: rgba(255, 255, 255, 0.95); font-size: 0.65rem; position: relative; z-index: 1;">
                        <span>Total: <strong>{{ $contador }}</strong></span>
                        <span>Acum: <strong>Bs. {{ number_format($totalTipo, 0) }}</strong></span>
                    </div>
                    
                    <a href="{{ route('registros.index', ['tipo' => $tipo->id]) }}" class="btn btn-sm mt-2 w-100" style="background: rgba(255, 255, 255, 0.95); color: #667eea; border: none; border-radius: 8px; font-size: 0.65rem; font-weight: 600; position: relative; z-index: 1;">
                        <i class="bi bi-arrow-right me-1"></i>Detalles
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Tabla y Actividad -->
        <div class="row g-2">
            <div class="col-lg-8">
                <div class="content-card-vibrant">
                    <div class="card-header-vibrant d-flex justify-content-between align-items-center">
                        <h6 class="card-title-vibrant mb-0"><i class="bi bi-table"></i> Últimos Contratos</h6>
                        <a href="{{ route('registros.index') }}" class="btn btn-sm" style="background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); color: white; border: none; border-radius: 15px; padding: 2px 8px; font-size: 0.65rem;">Ver Todos</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table modern-table-vibrant mb-0">
                            <thead>
                                <tr>
                                    <th>Nº Contrato</th>
                                    <th>Empresa</th>
                                    <th>Tipo</th>
                                    <th class="text-end">Monto</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\Registro::with(['empresa','tipoContrato'])->latest()->take(4)->get() as $c)
                                <tr>
                                    <td class="fw-bold" style="color: #ff6b35;">{{ $c->numero_contrato }}</td>
                                    <td>{{ Str::limit($c->empresa->nombre, 20) }}</td>
                                    <td><span class="table-badge-vibrant">{{ $c->tipoContrato->nombre }}</span></td>
                                    <td class="text-end fw-bold" style="color: #10b981;">{{ number_format($c->monto, 0) }}</td>
                                    <td class="text-muted">{{ $c->created_at->format('d/m') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="content-card-vibrant">
                    <div class="card-header-vibrant">
                        <h6 class="card-title-vibrant mb-0"><i class="bi bi-clock-history"></i> Actividad Reciente</h6>
                    </div>
                    <div class="card-body p-0">
                        @php
                            $actividades = \App\Models\HistorialImpresion::with(['user','registro'])->latest()->take(5)->get();
                        @endphp
                        @forelse($actividades as $h)
                        <div class="activity-item-vibrant">
                            <div class="d-flex justify-content-between">
                                <small class="fw-bold" style="color: #ff6b35; font-size: 0.65rem;">{{ Str::limit($h->user->name, 12) }}</small>
                                <small class="text-muted" style="font-size: 0.6rem;">{{ $h->fecha_impresion->diffForHumans() }}</small>
                            </div>
                            <small class="text-muted" style="font-size: 0.65rem;">
                                <i class="bi bi-printer me-1"></i>{{ $h->registro->numero_contrato }}
                            </small>
                        </div>
                        @empty
                            <div class="text-center text-muted py-3" style="font-size: 0.75rem;">
                                <i class="bi bi-inbox d-block mb-1"></i>Sin actividad
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    // Preparar datos para el gráfico de meses
    $mesesData = [];
    for ($i = 1; $i <= 12; $i++) {
        $mesesData[] = \App\Models\Registro::whereMonth('created_at', $i)->whereYear('created_at', date('Y'))->count();
    }
    
    // Preparar datos para el gráfico de tipos
    $tiposContratoChart = \App\Models\TipoContrato::withCount('registros')->get();
    $tiposChartData = $tiposContratoChart->pluck('registros_count')->toArray();
    $tiposChartLabels = $tiposContratoChart->pluck('nombre')->toArray();
@endphp

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    Chart.defaults.font.family = "'Inter', sans-serif";
    
    document.addEventListener('DOMContentLoaded', function() {
        // Obtener datos desde PHP
        const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        const datosMeses = @json($mesesData);
        
        const ctxContratos = document.getElementById('chartContratosMes');
        
        if (!ctxContratos) {
            console.error('No se encontró el canvas chartContratosMes');
            return;
        }
        
        const ctx = ctxContratos.getContext('2d');
        const gradientContratos = ctx.createLinearGradient(0, 0, 0, 160);
        gradientContratos.addColorStop(0, 'rgba(255, 107, 53, 0.4)');
        gradientContratos.addColorStop(1, 'rgba(255, 107, 53, 0.05)');
        
        new Chart(ctxContratos, {
            type: 'line',
            data: {
                labels: meses,
                datasets: [{
                    label: 'Contratos',
                    data: datosMeses,
                    borderColor: '#ff6b35',
                    backgroundColor: gradientContratos,
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(255, 107, 53, 0.9)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: '#ff6b35',
                        borderWidth: 2,
                        cornerRadius: 10
                    }
                },
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        ticks: { stepSize: 1, font: { size: 9 }, color: '#94a3b8' },
                        grid: { color: 'rgba(255, 107, 53, 0.05)' }
                    },
                    x: {
                        ticks: { font: { size: 9 }, color: '#94a3b8' },
                        grid: { display: false }
                    }
                }
            }
        });

        // Gráfico Circular
        const tiposData = @json($tiposChartData);
        const tiposLabels = @json($tiposChartLabels);
        
        const ctxTipos = document.getElementById('chartTipos');
        if (ctxTipos) {
            new Chart(ctxTipos, {
                type: 'doughnut',
                data: {
                    labels: tiposLabels.length > 0 ? tiposLabels : ['Sin datos'],
                    datasets: [{
                        data: tiposData.length > 0 ? tiposData : [1],
                        backgroundColor: ['#667eea', '#f093fb', '#4facfe', '#ff9a9e'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { 
                            position: 'bottom', 
                            labels: { boxWidth: 10, font: { size: 9 }, padding: 10 } 
                        } 
                    },
                    cutout: '70%'
                }
            });
        }
    });

    function descargarGrafico(elementId) {
        const canvas = document.getElementById(elementId);
        if (canvas) {
            const link = document.createElement('a');
            link.href = canvas.toDataURL('image/png');
            link.download = elementId + '.png';
            link.click();
        }
    }
</script>
@endpush
@endsection