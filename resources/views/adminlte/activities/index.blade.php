@extends('adminlte::page')

@section('title', 'Historial de Actividades - SOC')

@section('css')
<style>
    :root {
        --soc-dark: #0a0e27;
        --soc-blue: #00d4ff;
        --soc-green: #10b981;
        --soc-red: #ef4444;
        --soc-orange: #f59e0b;
        --soc-purple: #8b5cf6;
        --soc-cyan: #06b6d4;
        --soc-pink: #ec4899;
        --glass-bg: rgba(10, 14, 39, 0.92);
        --glass-border: rgba(0, 212, 255, 0.15);
        --text-primary: #f8fafc;
        --text-secondary: #94a3b8;
    }

    .soc-bg {
        min-height: 100vh;
        background: linear-gradient(135deg, var(--soc-dark) 0%, #0f172a 50%, #1a0a2e 100%);
        position: relative;
        overflow: hidden;
    }

    .soc-bg::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('{{ asset('imagenes/CIBERSEGURIDAD.jpg') }}') center/cover no-repeat;
        opacity: 0.06;
        z-index: 0;
    }

    .soc-bg::after {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: 
            radial-gradient(circle at 20% 30%, rgba(0, 212, 255, 0.05) 0%, transparent 40%),
            radial-gradient(circle at 80% 70%, rgba(139, 92, 246, 0.05) 0%, transparent 40%);
        z-index: 1;
        pointer-events: none;
    }

    .soc-particles {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: 1;
        overflow: hidden;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        width: 2px; height: 2px;
        background: var(--soc-cyan);
        border-radius: 50%;
        box-shadow: 0 0 4px var(--soc-cyan);
        animation: float-particle 20s infinite linear;
        opacity: 0;
    }

    .particle:nth-child(1) { left: 5%; animation-delay: 0s; }
    .particle:nth-child(2) { left: 15%; animation-delay: 2s; }
    .particle:nth-child(3) { left: 25%; animation-delay: 4s; }
    .particle:nth-child(4) { left: 35%; animation-delay: 1s; }
    .particle:nth-child(5) { left: 45%; animation-delay: 3s; }
    .particle:nth-child(6) { left: 55%; animation-delay: 5s; }
    .particle:nth-child(7) { left: 65%; animation-delay: 2s; }
    .particle:nth-child(8) { left: 75%; animation-delay: 4s; }
    .particle:nth-child(9) { left: 85%; animation-delay: 1s; }
    .particle:nth-child(10) { left: 95%; animation-delay: 3s; }

    @keyframes float-particle {
        0% { transform: translateY(100vh) scale(0); opacity: 0; }
        10% { opacity: 0.6; transform: translateY(90vh) scale(1); }
        90% { opacity: 0.4; }
        100% { transform: translateY(-10vh) scale(0.5); opacity: 0; }
    }

    .soc-content {
        position: relative;
        z-index: 2;
        padding: 15px 20px;
        max-width: 1600px;
        margin: 0 auto;
    }

    /* Header SOC */
    .soc-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 18px 22px;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(0, 212, 255, 0.2);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
    }

    .soc-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(to bottom, #00d4ff, #8b5cf6, #10b981);
        animation: gradient-shift 3s ease infinite;
    }

    @keyframes gradient-shift {
        0%, 100% { opacity: 0.8; }
        50% { opacity: 1; }
    }

    .soc-header-left h1 {
        font-size: 1.4rem;
        font-weight: 700;
        background: linear-gradient(135deg, #00d4ff, #8b5cf6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .soc-header-left h1 i {
        -webkit-text-fill-color: #00d4ff;
        filter: drop-shadow(0 0 10px rgba(0, 212, 255, 0.6));
    }

    .soc-header-left p {
        color: var(--text-secondary);
        font-size: 0.8rem;
        margin: 3px 0 0 0;
    }

    .soc-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(0, 212, 255, 0.1);
        border: 1px solid rgba(0, 212, 255, 0.3);
        padding: 4px 12px;
        border-radius: 20px;
        color: #67e8f9;
        font-size: 0.7rem;
        font-weight: 600;
        margin-bottom: 8px;
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 5px rgba(0, 212, 255, 0.2); }
        50% { box-shadow: 0 0 15px rgba(0, 212, 255, 0.4); }
    }

    .soc-btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
    }

    .soc-btn-primary {
        background: linear-gradient(135deg, #00d4ff, #0ea5e9);
        color: white;
        box-shadow: 0 2px 10px rgba(0, 212, 255, 0.3);
    }

    .soc-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.5);
        color: white;
    }

    .soc-btn-outline {
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .soc-btn-outline:hover {
        background: rgba(255, 255, 255, 0.1);
        color: var(--text-primary);
    }

    /* Stats Cards Grid */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        padding: 18px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 3px;
        height: 100%;
    }

    .stat-card.cyan::before { background: #00d4ff; }
    .stat-card.green::before { background: #10b981; }
    .stat-card.orange::before { background: #f59e0b; }
    .stat-card.purple::before { background: #8b5cf6; }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .stat-card-title {
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-card-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        color: white;
    }

    .stat-card-icon.cyan { background: linear-gradient(135deg, #00d4ff, #0ea5e9); }
    .stat-card-icon.green { background: linear-gradient(135deg, #10b981, #059669); }
    .stat-card-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .stat-card-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }

    .stat-card-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        line-height: 1;
        margin-bottom: 4px;
    }

    .stat-card-subtitle {
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .stat-card-trend {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-top: 8px;
        padding: 2px 8px;
        border-radius: 10px;
    }

    .stat-card-trend.up {
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
    }

    .stat-card-trend.down {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
    }

    /* Charts Section */
    .charts-row {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 15px;
        margin-bottom: 20px;
    }

    .chart-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        padding: 18px;
    }

    .chart-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .chart-card-title {
        color: var(--text-primary);
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chart-card-title i {
        color: var(--soc-cyan);
    }

    .chart-card-actions {
        display: flex;
        gap: 6px;
    }

    .chart-tab {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 500;
        background: transparent;
        color: var(--text-secondary);
        border: 1px solid rgba(255, 255, 255, 0.1);
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .chart-tab.active {
        background: rgba(0, 212, 255, 0.15);
        color: var(--soc-cyan);
        border-color: rgba(0, 212, 255, 0.3);
    }

    /* Filtros */
    .filter-section {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr auto;
        gap: 12px;
        margin-bottom: 20px;
        padding: 15px 18px;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
    }

    .filter-group label {
        display: block;
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .filter-group .form-control,
    .filter-group .form-select {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 6px;
        padding: 8px 12px;
        color: var(--text-primary);
        font-size: 0.8rem;
        outline: none;
        transition: all 0.3s ease;
    }

    .filter-group .form-control:focus,
    .filter-group .form-select:focus {
        border-color: var(--soc-cyan);
        box-shadow: 0 0 0 2px rgba(0, 212, 255, 0.15);
    }

    .filter-group .form-select option {
        background: var(--soc-dark);
    }

    .btn-filter {
        padding: 8px 18px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        background: linear-gradient(135deg, var(--soc-cyan), #0ea5e9);
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        align-self: flex-end;
    }

    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 212, 255, 0.3);
    }

    /* Tabla SOC */
    .soc-table-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        overflow: hidden;
    }

    .soc-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .soc-table-header h3 {
        color: var(--text-primary);
        font-size: 0.95rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .soc-table-header h3 i { color: var(--soc-cyan); }

    .soc-table {
        width: 100%;
        border-collapse: collapse;
    }

    .soc-table thead th {
        background: rgba(0, 212, 255, 0.05);
        padding: 10px 14px;
        text-align: left;
        color: var(--text-secondary);
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    .soc-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
    }

    .soc-table tbody tr:hover {
        background: rgba(0, 212, 255, 0.03);
    }

    .soc-table tbody td {
        padding: 10px 14px;
        color: var(--text-primary);
        font-size: 0.8rem;
        vertical-align: middle;
    }

    .activity-user {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .activity-avatar {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.7rem;
        color: white;
        background: linear-gradient(135deg, #3b82f6, #1e40af);
    }

    .activity-user-info strong {
        display: block;
        font-size: 0.8rem;
    }

    .activity-user-info small {
        color: var(--text-secondary);
        font-size: 0.7rem;
    }

    .action-badge {
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .action-badge.create {
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .action-badge.update {
        background: rgba(59, 130, 246, 0.15);
        color: #93c5fd;
        border: 1px solid rgba(59, 130, 246, 0.3);
    }

    .action-badge.delete {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .action-badge.login {
        background: rgba(139, 92, 246, 0.15);
        color: #c4b5fd;
        border: 1px solid rgba(139, 92, 246, 0.3);
    }

    .action-badge.logout {
        background: rgba(100, 116, 139, 0.15);
        color: #94a3b8;
        border: 1px solid rgba(100, 116, 139, 0.3);
    }

    .module-badge {
        padding: 3px 8px;
        border-radius: 8px;
        font-size: 0.7rem;
        font-weight: 500;
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-secondary);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .ip-cell {
        font-family: 'Courier New', monospace;
        font-size: 0.75rem;
        color: var(--soc-cyan);
    }

    .date-cell {
        font-size: 0.8rem;
    }

    .date-cell small {
        display: block;
        font-size: 0.7rem;
        color: var(--text-secondary);
    }

    .btn-details {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        background: rgba(0, 212, 255, 0.1);
        color: var(--soc-cyan);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 0.75rem;
    }

    .btn-details:hover {
        background: rgba(0, 212, 255, 0.3);
        transform: scale(1.1);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-state i {
        font-size: 3rem;
        color: rgba(0, 212, 255, 0.2);
        margin-bottom: 15px;
    }

    .empty-state h4 {
        color: var(--text-secondary);
        font-size: 1rem;
        margin: 0 0 5px 0;
    }

    .empty-state p {
        color: rgba(148, 163, 184, 0.6);
        font-size: 0.8rem;
        margin: 0;
    }

    /* Live indicator */
    .live-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 600;
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .live-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #10b981;
        animation: live-pulse 1.5s infinite;
    }

    @keyframes live-pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.5); }
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .stats-row { grid-template-columns: repeat(2, 1fr); }
        .charts-row { grid-template-columns: 1fr; }
        .filter-section { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .stats-row { grid-template-columns: 1fr; }
        .filter-section { grid-template-columns: 1fr; }
        .soc-header { flex-direction: column; gap: 15px; text-align: center; }
    }

    /* Scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.3); }
    ::-webkit-scrollbar-thumb { background: rgba(0, 212, 255, 0.3); border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(0, 212, 255, 0.5); }
</style>
@stop

@section('content')
    <div class="soc-bg">
        <div class="soc-particles">
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
            <div class="particle"></div>
        </div>

        <div class="soc-content">
            <!-- Header SOC -->
            <div class="soc-header">
                <div class="soc-header-left">
                    <div class="soc-badge">
                        <i class="fas fa-shield-halved"></i> PANEL DE ACTIVIDADES
                    </div>
                    <h1>
                        <i class="fas fa-history"></i>
                        Historial de Actividades
                    </h1>
                    <p>Monitoreo en tiempo real de todas las acciones del sistema UACGAMEA</p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="live-indicator">
                        <span class="live-dot"></span> EN VIVO
                    </span>
                    <button class="soc-btn soc-btn-outline" onclick="location.reload()">
                        <i class="fas fa-sync-alt"></i> Actualizar
                    </button>
                    <button class="soc-btn soc-btn-primary" onclick="exportActivities()">
                        <i class="fas fa-download"></i> Exportar
                    </button>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-row">
                <div class="stat-card cyan">
                    <div class="stat-card-header">
                        <span class="stat-card-title">Total Actividades</span>
                        <div class="stat-card-icon cyan"><i class="fas fa-list-ul"></i></div>
                    </div>
                    <div class="stat-card-value">{{ $activities->total() }}</div>
                    <div class="stat-card-subtitle">Registros en el sistema</div>
                    <span class="stat-card-trend up"><i class="fas fa-arrow-up"></i> Activas hoy</span>
                </div>
                <div class="stat-card green">
                    <div class="stat-card-header">
                        <span class="stat-card-title">Creaciones</span>
                        <div class="stat-card-icon green"><i class="fas fa-plus-circle"></i></div>
                    </div>
                    <div class="stat-card-value">{{ $activities->where('action', 'create')->count() }}</div>
                    <div class="stat-card-subtitle">Registros creados</div>
                    <span class="stat-card-trend up"><i class="fas fa-arrow-up"></i> Nuevos</span>
                </div>
                <div class="stat-card orange">
                    <div class="stat-card-header">
                        <span class="stat-card-title">Modificaciones</span>
                        <div class="stat-card-icon orange"><i class="fas fa-edit"></i></div>
                    </div>
                    <div class="stat-card-value">{{ $activities->where('action', 'update')->count() }}</div>
                    <div class="stat-card-subtitle">Registros editados</div>
                    <span class="stat-card-trend up"><i class="fas fa-arrow-up"></i> Actualizados</span>
                </div>
                <div class="stat-card purple">
                    <div class="stat-card-header">
                        <span class="stat-card-title">Eliminaciones</span>
                        <div class="stat-card-icon purple"><i class="fas fa-trash-alt"></i></div>
                    </div>
                    <div class="stat-card-value">{{ $activities->where('action', 'delete')->count() }}</div>
                    <div class="stat-card-subtitle">Registros eliminados</div>
                    <span class="stat-card-trend down"><i class="fas fa-arrow-down"></i> Removidos</span>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="charts-row">
                <div class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-card-title">
                            <i class="fas fa-chart-line"></i>
                            Actividades por Día (Últimos 7 días)
                        </div>
                        <div class="chart-card-actions">
                            <button class="chart-tab active">7D</button>
                            <button class="chart-tab">30D</button>
                        </div>
                    </div>
                    <div id="activitiesLineChart" style="min-height: 250px;"></div>
                </div>
                <div class="chart-card">
                    <div class="chart-card-header">
                        <div class="chart-card-title">
                            <i class="fas fa-chart-pie"></i>
                            Distribución por Tipo
                        </div>
                    </div>
                    <div id="actionsDonutChart" style="min-height: 250px;"></div>
                </div>
            </div>

            <!-- Filters -->
            <div class="filter-section">
                <div class="filter-group">
                    <label><i class="fas fa-user me-1"></i> Usuario</label>
                    <select name="user_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos los usuarios</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fas fa-bolt me-1"></i> Acción</label>
                    <select name="action" class="form-select" onchange="this.form.submit()">
                        <option value="">Todas</option>
                        @foreach($actions as $action)
                            <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                {{ ucfirst($action) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fas fa-folder me-1"></i> Módulo</label>
                    <select name="model" class="form-select" onchange="this.form.submit()">
                        <option value="">Todos</option>
                        @foreach($models as $model)
                            <option value="{{ $model }}" {{ request('model') == $model ? 'selected' : '' }}>
                                {{ ucfirst($model) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label><i class="fas fa-calendar me-1"></i> Fecha</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" onchange="this.form.submit()">
                </div>
                <div class="filter-group" style="display: flex; align-items: flex-end;">
                    <form action="{{ route('admin.activities.index') }}" method="GET">
                        <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                        <input type="hidden" name="action" value="{{ request('action') }}">
                        <input type="hidden" name="model" value="{{ request('model') }}">
                        <input type="hidden" name="date_from" value="{{ request('date_from') }}">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Activities Table -->
            <div class="soc-table-card">
                <div class="soc-table-header">
                    <h3>
                        <i class="fas fa-stream"></i>
                        Actividades Recientes
                    </h3>
                    <span class="module-badge">{{ $activities->total() }} registros</span>
                </div>
                <div class="table-responsive">
                    <table class="soc-table">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag me-1"></i>ID</th>
                                <th><i class="fas fa-user me-1"></i>Usuario</th>
                                <th><i class="fas fa-bolt me-1"></i>Acción</th>
                                <th><i class="fas fa-info-circle me-1"></i>Descripción</th>
                                <th><i class="fas fa-cube me-1"></i>Módulo</th>
                                <th><i class="fas fa-globe me-1"></i>IP</th>
                                <th><i class="fas fa-clock me-1"></i>Fecha</th>
                                <th><i class="fas fa-eye me-1"></i>Detalles</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $activity)
                            <tr>
                                <td><span class="module-badge">{{ $activity->id }}</span></td>
                                <td>
                                    <div class="activity-user">
                                        <div class="activity-avatar">
                                            {{ strtoupper(substr($activity->user->name ?? 'S', 0, 2)) }}
                                        </div>
                                        <div class="activity-user-info">
                                            <strong>{{ $activity->user->name ?? 'Sistema' }}</strong>
                                            <small>{{ $activity->user->email ?? '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="action-badge {{ $activity->action }}">
                                        <i class="fas fa-{{ ['create'=>'plus','update'=>'edit','delete'=>'trash','login'=>'sign-in-alt','logout'=>'sign-out-alt'][$activity->action] ?? 'circle' }}"></i>
                                        {{ strtoupper($activity->action) }}
                                    </span>
                                </td>
                                <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    {{ $activity->description }}
                                </td>
                                <td>
                                    @if($activity->model)
                                        <span class="module-badge">{{ ucfirst($activity->model) }}</span>
                                    @endif
                                </td>
                                <td><span class="ip-cell">{{ $activity->ip_address }}</span></td>
                                <td>
                                    <div class="date-cell">
                                        {{ $activity->created_at->format('d/m/Y') }}
                                        <small>{{ $activity->created_at->format('H:i:s') }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($activity->details)
                                        <button type="button" class="btn-details" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalDetails{{ $activity->id }}">
                                            <i class="fas fa-search-plus"></i>
                                        </button>
                                        <div class="modal fade" id="modalDetails{{ $activity->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content" style="background: var(--glass-bg); border: 1px solid var(--glass-border); color: var(--text-primary);">
                                                    <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                                                        <h5 class="modal-title" style="display: flex; align-items: center; gap: 8px;">
                                                            <i class="fas fa-search-plus" style="color: var(--soc-cyan);"></i>
                                                            Detalles de la Actividad #{{ $activity->id }}
                                                        </h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row mb-3">
                                                            <div class="col-md-6">
                                                                <strong style="color: var(--text-secondary);">Usuario:</strong> {{ $activity->user->name ?? 'Sistema' }}
                                                            </div>
                                                            <div class="col-md-6">
                                                                <strong style="color: var(--text-secondary);">Acción:</strong> {{ strtoupper($activity->action) }}
                                                            </div>
                                                        </div>
                                                        <pre style="background: rgba(15, 23, 42, 0.6); padding: 15px; border-radius: 8px; max-height: 400px; overflow-y: auto; border: 1px solid rgba(255,255,255,0.1);"><code style="color: var(--soc-cyan); font-size: 0.8rem;">{{ json_encode($activity->details, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h4>No hay actividades registradas</h4>
                                        <p>Las acciones del sistema aparecerán aquí automáticamente</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-transparent d-flex justify-content-between align-items-center px-3 py-2" style="border-top: 1px solid rgba(255,255,255,0.06);">
                    <span class="text-muted small">Mostrando {{ $activities->count() }} de {{ $activities->total() }} registros</span>
                    {{ $activities->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>
    <script>
        // Gráfico de línea - Actividades por día
        const activitiesData = @json($activities->groupBy(function($item) {
            return $item->created_at->format('Y-m-d');
        })->map->count()->toArray());

        const dates = Object.keys(activitiesData).slice(-7);
        const counts = Object.values(activitiesData).slice(-7);
        const defaultDates = [];
        const defaultCounts = [0, 0, 0, 0, 0, 0, 0];
        
        for (let i = 6; i >= 0; i--) {
            const d = new Date();
            d.setDate(d.getDate() - i);
            defaultDates.push(d.toLocaleDateString('es', { day: '2-digit', month: 'short' }));
        }

        const optionsLine = {
            series: [{
                name: 'Actividades',
                data: counts.length > 0 ? counts : defaultCounts
            }],
            chart: {
                type: 'area',
                height: 250,
                toolbar: { show: false },
                animations: { enabled: true, easing: 'easeinout', speed: 800 }
            },
            stroke: { curve: 'smooth', width: 2.5 },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.5,
                    opacityTo: 0.05,
                    stops: [0, 100]
                }
            },
            colors: ['#00d4ff'],
            xaxis: {
                categories: dates.length > 0 ? dates.map(d => new Date(d).toLocaleDateString('es', { day: '2-digit', month: 'short' })) : defaultDates,
                labels: { style: { colors: '#94a3b8', fontSize: '11px' } }
            },
            yaxis: {
                labels: { style: { colors: '#94a3b8', fontSize: '11px' } },
                tickAmount: 5
            },
            grid: { borderColor: 'rgba(255,255,255,0.06)', strokeDashArray: 3 },
            tooltip: {
                theme: 'dark',
                style: { fontSize: '12px' }
            },
            dataLabels: { enabled: false }
        };

        const chartLine = new ApexCharts(document.querySelector("#activitiesLineChart"), optionsLine);
        chartLine.render();

        // Gráfico de dona - Distribución por tipo
        const actionCounts = @json($activities->groupBy('action')->map->count()->toArray());
        const actionLabels = Object.keys(actionCounts).length > 0 ? Object.keys(actionCounts) : ['Sin datos'];
        const actionValues = Object.values(actionCounts).length > 0 ? Object.values(actionCounts) : [1];

        const optionsDonut = {
            series: actionValues,
            chart: {
                type: 'donut',
                height: 250,
                background: 'transparent'
            },
            labels: actionLabels.map(a => a.toUpperCase()),
            colors: ['#10b981', '#3b82f6', '#ef4444', '#8b5cf6', '#06b6d4'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                color: '#f8fafc',
                                formatter: function(w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                }
                            }
                        }
                    }
                }
            },
            legend: {
                position: 'bottom',
                labels: { colors: '#94a3b8' },
                fontSize: '11px'
            },
            dataLabels: { enabled: false },
            stroke: { width: 0 },
            tooltip: {
                theme: 'dark',
                style: { fontSize: '12px' }
            }
        };

        const chartDonut = new ApexCharts(document.querySelector("#actionsDonutChart"), optionsDonut);
        chartDonut.render();

        // Exportar actividades
        function exportActivities() {
            alert('📊 Función de exportación\n\nSe generará un archivo Excel/PDF con el historial completo de actividades.');
        }

        // Auto-refresh cada 60 segundos
        setTimeout(() => location.reload(), 60000);
    </script>
@stop