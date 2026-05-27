@extends('adminlte::page')

@section('title', 'Reportes Estadísticos')

@section('content_header')
    <h1 class="m-0 text-dark">
        <i class="fas fa-chart-bar mr-2"></i>Reportes Estadísticos 2026
    </h1>
@stop

@section('css')
    <style>
        .stat-card {
            border-left: 4px solid;
            padding: 20px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .stat-card-blue {
            border-left-color: #007bff;
        }
        .stat-card-success {
            border-left-color: #28a745;
        }
        .stat-card-warning {
            border-left-color: #ffc107;
        }
        .stat-number {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        .stat-label {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .chart-box {
            position: relative;
            width: 100%;
            height: 400px;
        }
        .chart-box-small {
            position: relative;
            width: 100%;
            height: 350px;
        }
    </style>
@stop

@section('content')
    <div class="container-fluid">
        <!-- Row de Estadísticas Rápidas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card stat-card-blue">
                    <div class="stat-number">{{ $tramitesPorMes['total'] ?? 0 }}</div>
                    <div class="stat-label">Total Trámites en 2026</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card stat-card-success">
                    <div class="stat-number">{{ $distribucionEstados['total'] ?? 0 }}</div>
                    <div class="stat-label">Total Actas Procesadas</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card stat-card-warning">
                    <div class="stat-number">{{ $top5Unidades['total'] ?? 0 }}</div>
                    <div class="stat-label">Documentos Tramitados</div>
                </div>
            </div>
        </div>

        <!-- Row de Gráficos -->
        <div class="row">
            <!-- Gráfico 1: Trámites por Mes -->
            <div class="col-lg-6">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-alt mr-2"></i>Trámites por Mes - 2026
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="chart-box">
                            <canvas id="tramitesPorMesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráfico 2: Distribución por Estado -->
            <div class="col-lg-6">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-pie mr-2"></i>Distribución por Estado
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="chart-box-small">
                            <canvas id="distribucionEstadosChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row: Top 5 Unidades -->
        <div class="row mt-4">
            <div class="col-lg-12">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-trophy mr-2"></i>Top 5 Unidades con Mayor Cantidad de Trámites
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="chart-box-small">
                            <canvas id="top5UnidadesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.js"></script>
    <script>
        console.log('Iniciando reportes...');
        
        // Esperar a que Chart.js esté disponible
        function inicializarGraficos() {
            if (typeof Chart === 'undefined') {
                console.log('Chart.js no está disponible, esperando...');
                setTimeout(inicializarGraficos, 100);
                return;
            }

            console.log('Chart.js cargado correctamente');

            // Datos desde PHP
            const tramitesPorMesData = {
                labels: {!! json_encode($tramitesPorMes['labels'] ?? []) !!},
                data: {!! json_encode($tramitesPorMes['data'] ?? []) !!}
            };

            const distribucionEstadosData = {
                labels: {!! json_encode($distribucionEstados['labels'] ?? []) !!},
                data: {!! json_encode($distribucionEstados['data'] ?? []) !!},
                colors: {!! json_encode($distribucionEstados['colors'] ?? []) !!}
            };

            const top5UnidadesData = {
                labels: {!! json_encode($top5Unidades['labels'] ?? []) !!},
                data: {!! json_encode($top5Unidades['data'] ?? []) !!}
            };

            console.log('Datos de Trámites por Mes:', tramitesPorMesData);
            console.log('Datos de Distribución por Estado:', distribucionEstadosData);
            console.log('Datos de Top 5 Unidades:', top5UnidadesData);

            // Gráfico 1: Línea - Trámites por Mes
            const canvasLinea = document.getElementById('tramitesPorMesChart');
            if (canvasLinea) {
                console.log('Canvas Línea encontrado');
                const ctx1 = canvasLinea.getContext('2d');
                new Chart(ctx1, {
                    type: 'line',
                    data: {
                        labels: tramitesPorMesData.labels,
                        datasets: [{
                            label: 'Trámites por Mes',
                            data: tramitesPorMesData.data,
                            borderColor: '#007bff',
                            backgroundColor: 'rgba(0, 123, 255, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 6,
                            pointBackgroundColor: '#007bff',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    font: { size: 14, weight: 'bold' },
                                    padding: 15
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            } else {
                console.error('Canvas Línea NO encontrado');
            }

            // Gráfico 2: Doughnut - Distribución por Estado
            const canvasPastel = document.getElementById('distribucionEstadosChart');
            if (canvasPastel) {
                console.log('Canvas Pastel encontrado');
                const ctx2 = canvasPastel.getContext('2d');
                new Chart(ctx2, {
                    type: 'doughnut',
                    data: {
                        labels: distribucionEstadosData.labels,
                        datasets: [{
                            data: distribucionEstadosData.data,
                            backgroundColor: distribucionEstadosData.colors,
                            borderColor: '#fff',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: { size: 13 },
                                    padding: 15
                                }
                            }
                        }
                    }
                });
            } else {
                console.error('Canvas Pastel NO encontrado');
            }

            // Gráfico 3: Barras - Top 5 Unidades
            const canvasBarras = document.getElementById('top5UnidadesChart');
            if (canvasBarras) {
                console.log('Canvas Barras encontrado');
                const ctx3 = canvasBarras.getContext('2d');
                new Chart(ctx3, {
                    type: 'bar',
                    data: {
                        labels: top5UnidadesData.labels,
                        datasets: [{
                            label: 'Cantidad de Trámites',
                            data: top5UnidadesData.data,
                            backgroundColor: [
                                '#FF6384',
                                '#36A2EB',
                                '#FFCE56',
                                '#4BC0C0',
                                '#9966FF'
                            ],
                            borderColor: [
                                '#FF6384',
                                '#36A2EB',
                                '#FFCE56',
                                '#4BC0C0',
                                '#9966FF'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    font: { size: 12 }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            } else {
                console.error('Canvas Barras NO encontrado');
            }

            console.log('Gráficos inicializados correctamente');
        }

        // Inicializar cuando el documento esté listo
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', inicializarGraficos);
        } else {
            inicializarGraficos();
        }
    </script>
@stop
