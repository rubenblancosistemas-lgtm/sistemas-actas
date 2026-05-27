@extends('layouts.app')

@section('title', 'Gestión de Usuarios - Seguridad')

@section('css')
<style>
    :root {
        --cyber-dark: #0a0e27;
        --cyber-blue: #00d4ff;
        --cyber-green: #10b981;
        --cyber-purple: #7c3aed;
        --cyber-red: #ef4444;
        --cyber-orange: #f59e0b;
        --glass-bg: rgba(10, 14, 39, 0.88);
        --glass-border: rgba(0, 212, 255, 0.2);
        --text-primary: #f8fafc;
        --text-secondary: #94a3b8;
    }

    .cyber-bg {
        min-height: 100vh;
        background: linear-gradient(135deg, var(--cyber-dark) 0%, #1e1b4b 50%, #0f172a 100%);
        position: relative;
        overflow: hidden;
    }

    .cyber-bg::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('{{ asset('imagenes/SEGURIDAD.jpg') }}') center/cover no-repeat;
        opacity: 0.15;
        z-index: 0;
    }

    /* Scanlines effect */
    .cyber-bg::after {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: repeating-linear-gradient(
            0deg,
            transparent,
            transparent 2px,
            rgba(0, 212, 255, 0.02) 2px,
            rgba(0, 212, 255, 0.02) 4px
        );
        z-index: 1;
        pointer-events: none;
    }

    .cyber-particles {
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        z-index: 1;
        overflow: hidden;
        pointer-events: none;
    }

    .particle {
        position: absolute;
        width: 3px; height: 3px;
        background: var(--cyber-blue);
        border-radius: 50%;
        box-shadow: 0 0 6px var(--cyber-blue);
        animation: float-up 18s infinite linear;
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

    @keyframes float-up {
        0% { transform: translateY(100vh) scale(0); opacity: 0; }
        10% { opacity: 0.8; transform: translateY(90vh) scale(1); }
        90% { opacity: 0.6; }
        100% { transform: translateY(-10vh) scale(0.5); opacity: 0; }
    }

    .cyber-content {
        position: relative;
        z-index: 2;
        padding: 15px 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Cyber */
    .cyber-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 15px 20px;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
    }

    .cyber-header::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(to bottom, var(--cyber-blue), var(--cyber-purple));
        animation: gradient-shift 3s ease infinite;
    }

    @keyframes gradient-shift {
        0%, 100% { opacity: 0.8; }
        50% { opacity: 1; }
    }

    .cyber-header-left h1 {
        font-size: 1.4rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--cyber-blue), var(--cyber-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cyber-header-left h1 i {
        -webkit-text-fill-color: var(--cyber-blue);
        filter: drop-shadow(0 0 8px rgba(0, 212, 255, 0.5));
    }

    .cyber-header-left p {
        color: var(--text-secondary);
        font-size: 0.8rem;
        margin: 3px 0 0 0;
    }

    .cyber-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(0, 212, 255, 0.1);
        border: 1px solid rgba(0, 212, 255, 0.3);
        padding: 4px 12px;
        border-radius: 20px;
        color: var(--cyber-blue);
        font-size: 0.7rem;
        font-weight: 600;
        margin-bottom: 8px;
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 5px rgba(0, 212, 255, 0.2); }
        50% { box-shadow: 0 0 15px rgba(0, 212, 255, 0.4); }
    }

    .cyber-btn {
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

    .cyber-btn-primary {
        background: linear-gradient(135deg, var(--cyber-blue), #0ea5e9);
        color: white;
        box-shadow: 0 2px 10px rgba(0, 212, 255, 0.3);
    }

    .cyber-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 212, 255, 0.5);
        color: white;
    }

    .cyber-btn-outline {
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-secondary);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .cyber-btn-outline:hover {
        background: rgba(255, 255, 255, 0.1);
        color: var(--text-primary);
        transform: translateY(-2px);
    }

    /* Stats Cards */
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
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0;
        width: 3px;
        height: 100%;
    }

    .stat-card.blue::before { background: var(--cyber-blue); box-shadow: 0 0 10px var(--cyber-blue); }
    .stat-card.green::before { background: var(--cyber-green); box-shadow: 0 0 10px var(--cyber-green); }
    .stat-card.orange::before { background: var(--cyber-orange); box-shadow: 0 0 10px var(--cyber-orange); }
    .stat-card.purple::before { background: var(--cyber-purple); box-shadow: 0 0 10px var(--cyber-purple); }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 212, 255, 0.15);
        border-color: rgba(0, 212, 255, 0.4);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: white;
    }

    .stat-icon.blue { background: linear-gradient(135deg, #0ea5e9, #0284c7); box-shadow: 0 0 12px rgba(14, 165, 233, 0.3); }
    .stat-icon.green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 0 12px rgba(16, 185, 129, 0.3); }
    .stat-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 0 12px rgba(245, 158, 11, 0.3); }
    .stat-icon.purple { background: linear-gradient(135deg, #8b5cf6, #7c3aed); box-shadow: 0 0 12px rgba(139, 92, 246, 0.3); }

    .stat-info h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        line-height: 1;
    }

    .stat-info p {
        font-size: 0.75rem;
        color: var(--text-secondary);
        margin: 4px 0 0 0;
    }

    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-top: 6px;
        padding: 2px 8px;
        border-radius: 10px;
    }

    .stat-trend.up {
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
    }

    /* Search Bar */
    .search-section {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .search-cyber {
        position: relative;
        flex: 1;
    }

    .search-cyber input {
        width: 100%;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        padding: 12px 16px 12px 42px;
        color: var(--text-primary);
        font-size: 0.9rem;
        outline: none;
        transition: all 0.3s ease;
    }

    .search-cyber input:focus {
        border-color: var(--cyber-blue);
        box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.15);
    }

    .search-cyber i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 0.9rem;
    }

    .filter-select {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 10px;
        padding: 12px 16px;
        color: var(--text-primary);
        font-size: 0.85rem;
        outline: none;
        cursor: pointer;
        min-width: 160px;
    }

    .filter-select option {
        background: var(--cyber-dark);
    }

    /* Tabla Cyber */
    .cyber-table-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .cyber-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .cyber-table-header h3 {
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .cyber-table-header h3 i { color: var(--cyber-blue); }

    .cyber-table {
        width: 100%;
        border-collapse: collapse;
    }

    .cyber-table thead th {
        background: rgba(0, 212, 255, 0.05);
        padding: 12px 16px;
        text-align: left;
        color: var(--text-secondary);
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .cyber-table tbody tr {
        transition: all 0.2s ease;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
    }

    .cyber-table tbody tr:hover {
        background: rgba(0, 212, 255, 0.05);
    }

    .cyber-table tbody td {
        padding: 12px 16px;
        color: var(--text-primary);
        font-size: 0.85rem;
        vertical-align: middle;
    }

    /* User Avatar & Info */
    .user-info-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        color: white;
        position: relative;
    }

    .user-avatar.admin { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .user-avatar.archivista { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .user-avatar.operador { background: linear-gradient(135deg, #10b981, #059669); }
    .user-avatar.visualizador { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .user-avatar.default { background: linear-gradient(135deg, #64748b, #475569); }

    .user-avatar .status-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid var(--cyber-dark);
    }

    .status-dot.active { background: var(--cyber-green); box-shadow: 0 0 6px var(--cyber-green); }
    .status-dot.inactive { background: var(--cyber-red); box-shadow: 0 0 6px var(--cyber-red); }

    .user-details strong {
        display: block;
        font-size: 0.9rem;
        color: var(--text-primary);
    }

    .user-details small {
        color: var(--text-secondary);
        font-size: 0.75rem;
    }

    /* Badges */
    .role-badge {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .role-badge.admin { background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3); }
    .role-badge.archivista { background: rgba(59, 130, 246, 0.15); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.3); }
    .role-badge.operador { background: rgba(16, 185, 129, 0.15); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.3); }
    .role-badge.visualizador { background: rgba(139, 92, 246, 0.15); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.3); }

    .cargo-badge {
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 500;
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-secondary);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .status-badge.active {
        background: rgba(16, 185, 129, 0.15);
        color: #6ee7b7;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .status-badge.inactive {
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    /* Action Buttons */
    .action-btns {
        display: flex;
        gap: 6px;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        font-size: 0.8rem;
    }

    .action-btn.edit {
        background: rgba(245, 158, 11, 0.15);
        color: var(--cyber-orange);
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .action-btn.edit:hover {
        background: rgba(245, 158, 11, 0.3);
        transform: scale(1.1);
    }

    .action-btn.delete {
        background: rgba(239, 68, 68, 0.15);
        color: var(--cyber-red);
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .action-btn.delete:hover {
        background: rgba(239, 68, 68, 0.3);
        transform: scale(1.1);
    }

    .action-btn.toggle {
        background: rgba(100, 116, 139, 0.15);
        color: var(--text-secondary);
        border: 1px solid rgba(100, 116, 139, 0.3);
    }

    .action-btn.toggle:hover {
        background: rgba(100, 116, 139, 0.3);
        transform: scale(1.1);
    }

    .date-cell {
        color: var(--text-secondary);
        font-size: 0.8rem;
    }

    .date-cell small {
        display: block;
        font-size: 0.7rem;
        color: rgba(148, 163, 184, 0.6);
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

    /* SweetAlert2 Custom */
    .swal2-popup.cyber-swal {
        background: var(--glass-bg) !important;
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border) !important;
        border-radius: 16px !important;
        color: var(--text-primary) !important;
    }

    .swal2-popup.cyber-swal .swal2-title {
        color: var(--text-primary) !important;
        font-weight: 700 !important;
    }

    .swal2-popup.cyber-swal .swal2-html-container {
        color: var(--text-secondary) !important;
    }

    .swal2-popup.cyber-swal .swal2-confirm {
        background: linear-gradient(135deg, var(--cyber-red), #dc2626) !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
    }

    .swal2-popup.cyber-swal .swal2-cancel {
        background: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.2) !important;
        color: var(--text-secondary) !important;
        border-radius: 8px !important;
        font-weight: 600 !important;
    }

    @media (max-width: 992px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .stats-row {
            grid-template-columns: 1fr;
        }
        
        .cyber-header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        
        .search-section {
            flex-direction: column;
        }
        
        .cyber-table {
            font-size: 0.8rem;
        }
        
        .cyber-table thead th,
        .cyber-table tbody td {
            padding: 8px 10px;
        }
    }

    /* Scrollbar personalizado */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: rgba(15, 23, 42, 0.3); }
    ::-webkit-scrollbar-thumb { background: rgba(0, 212, 255, 0.3); border-radius: 3px; }
    ::-webkit-scrollbar-thumb:hover { background: rgba(0, 212, 255, 0.5); }
    
</style>
@stop

@section('contenido')
    <div class="cyber-bg">
        <div class="cyber-particles">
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

        <div class="cyber-content">
            <!-- Header -->
            <div class="cyber-header">
                <div class="cyber-header-left">
                    <div class="cyber-badge">
                        <i class="fas fa-shield-halved"></i> PANEL DE USUARIOS
                    </div>
                    <h1>
                        <i class="fas fa-users-cog"></i>
                        Gestión de Usuarios
                    </h1>
                    <p>Administra los usuarios y sus permisos de acceso al sistema UACGAMEA</p>
                </div>
                <a href="{{ route('users.create') }}" class="cyber-btn cyber-btn-primary">
                    <i class="fas fa-user-plus"></i> Nuevo Usuario
                </a>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card blue">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $users->count() }}</h3>
                        <p>Total Usuarios</p>
                    </div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon green">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $users->where('estado', 'activo')->count() }}</h3>
                        <p>Usuarios Activos</p>
                    </div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-icon orange">
                        <i class="fas fa-user-slash"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $users->where('estado', 'inactivo')->count() }}</h3>
                        <p>Usuarios Inactivos</p>
                    </div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon purple">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ \Spatie\Permission\Models\Role::count() }}</h3>
                        <p>Roles Disponibles</p>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="search-section">
                <div class="search-cyber">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Buscar usuario, email, cargo..." onkeyup="filterTable()">
                </div>
                <select class="filter-select" id="filterRole" onchange="filterTable()">
                    <option value="">Todos los roles</option>
                    <option value="admin">Administrador</option>
                    <option value="archivista">Archivista</option>
                    <option value="operador">Operador</option>
                    <option value="visualizador">Visualizador</option>
                </select>
                <select class="filter-select" id="filterStatus" onchange="filterTable()">
                    <option value="">Todos los estados</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                </select>
            </div>

            <!-- Tabla -->
            <div class="cyber-table-card">
                <div class="cyber-table-header">
                    <h3>
                        <i class="fas fa-list"></i>
                        Usuarios Registrados
                    </h3>
                    <span style="font-size: 0.8rem; color: var(--text-secondary);">{{ $users->count() }} usuarios</span>
                </div>
                <div class="table-responsive">
                    <table class="cyber-table" id="usersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Cargo</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                                <th>Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr data-role="{{ $user->roles->first()->name ?? '' }}" data-status="{{ $user->estado }}">
                                <td><span style="color: var(--text-secondary); font-family: monospace;">#{{ $user->id }}</span></td>
                                <td>
                                    <div class="user-info-cell">
                                        <div class="user-avatar {{ $user->roles->first()->name ?? 'default' }}">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                            <span class="status-dot {{ $user->estado === 'activo' ? 'active' : 'inactive' }}"></span>
                                        </div>
                                        <div class="user-details">
                                            <strong>{{ strtoupper($user->name) }}</strong>
                                            <small>{{ $user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($user->cargo)
                                        <span class="cargo-badge">{{ strtoupper($user->cargo) }}</span>
                                    @else
                                        <span style="color: var(--text-secondary); font-size: 0.8rem;">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->roles->first())
                                        <span class="role-badge {{ $user->roles->first()->name }}">
                                            <i class="fas fa-{{ $user->roles->first()->name === 'admin' ? 'crown' : ($user->roles->first()->name === 'archivista' ? 'folder-open' : ($user->roles->first()->name === 'operador' ? 'cog' : 'eye')) }}"></i>
                                            {{ ucfirst($user->roles->first()->name) }}
                                        </span>
                                    @else
                                        <span style="color: var(--text-secondary); font-size: 0.8rem;">Sin rol</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="status-badge {{ $user->estado }}">
                                        <i class="fas fa-{{ $user->estado === 'activo' ? 'check-circle' : 'times-circle' }}"></i>
                                        {{ ucfirst($user->estado) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <button type="button" class="action-btn toggle" 
                                                onclick="toggleUserStatus({{ $user->id }}, '{{ ucfirst($user->name) }}', '{{ $user->estado }}')"
                                                title="{{ $user->estado === 'activo' ? 'Desactivar' : 'Activar' }}">
                                            <i class="fas fa-{{ $user->estado === 'activo' ? 'ban' : 'check' }}"></i>
                                        </button>
                                        <a href="{{ route('users.edit', $user) }}" class="action-btn edit" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($user->id !== auth()->id())
                                        <button type="button" class="action-btn delete" 
                                                onclick="confirmDeleteUser({{ $user->id }}, '{{ strtoupper($user->name) }}')"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="date-cell">
                                        {{ $user->created_at->format('d/m/Y') }}
                                        <small>{{ $user->created_at->diffForHumans() }}</small>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-user-slash"></i>
                                        <h4>No hay usuarios registrados</h4>
                                        <p>Crea el primer usuario para comenzar</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulario oculto para eliminar -->
    <form id="deleteUserForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Búsqueda y filtro en tabla
    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const filterRole = document.getElementById('filterRole').value;
        const filterStatus = document.getElementById('filterStatus').value;
        const rows = document.querySelectorAll('#usersTable tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const role = row.dataset.role;
            const status = row.dataset.status;
            
            const matchSearch = text.includes(searchTerm);
            const matchRole = !filterRole || role === filterRole;
            const matchStatus = !filterStatus || status === filterStatus;
            
            row.style.display = (matchSearch && matchRole && matchStatus) ? '' : 'none';
        });
    }

    // Confirmar eliminación de usuario
    function confirmDeleteUser(id, name) {
        Swal.fire({
            title: '🗑️ Eliminar Usuario',
            html: `¿Está seguro de eliminar al usuario <strong>"${name}"</strong>?<br><br>
                   <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); padding: 10px; border-radius: 8px;">
                       <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i> 
                       <strong style="color: #ef4444;">¡Atención!</strong> Esta acción no se puede deshacer.
                   </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-trash"></i> Sí, eliminar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            background: 'rgba(10, 14, 39, 0.95)',
            color: '#f8fafc',
            backdrop: 'rgba(0, 0, 0, 0.7)',
            customClass: {
                popup: 'cyber-swal'
            },
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return new Promise((resolve) => {
                    setTimeout(() => {
                        const form = document.getElementById('deleteUserForm');
                        form.action = `/users/${id}`;
                        form.submit();
                        resolve();
                    }, 500);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        });
    }

    // Cambiar estado del usuario
    function toggleUserStatus(id, name, currentStatus) {
        const newStatus = currentStatus === 'activo' ? 'inactivo' : 'activo';
        const action = currentStatus === 'activo' ? 'desactivar' : 'activar';
        const icon = currentStatus === 'activo' ? 'ban' : 'check-circle';
        const color = currentStatus === 'activo' ? '#f59e0b' : '#10b981';

        Swal.fire({
            title: `🔄 ${action.charAt(0).toUpperCase() + action.slice(1)} Usuario`,
            html: `¿Está seguro de <strong>${action}</strong> al usuario <strong>"${name}"</strong>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: color,
            cancelButtonColor: '#64748b',
            confirmButtonText: `<i class="fas fa-${icon}"></i> Sí, ${action}`,
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            background: 'rgba(10, 14, 39, 0.95)',
            color: '#f8fafc',
            backdrop: 'rgba(0, 0, 0, 0.7)',
            customClass: {
                popup: 'cyber-swal'
            },
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return new Promise((resolve) => {
                    setTimeout(() => {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/users/${id}/toggle-estado`;
                        form.innerHTML = '@csrf @method('PATCH')';
                        document.body.appendChild(form);
                        form.submit();
                        resolve();
                    }, 500);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        });
    }

    // Mostrar SweetAlert2 para mensajes de sesión
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '✅ ¡Éxito!',
            html: '{{ session('success') }}',
            confirmButtonColor: '#10b981',
            background: 'rgba(10, 14, 39, 0.95)',
            color: '#f8fafc',
            backdrop: 'rgba(0, 0, 0, 0.7)',
            customClass: {
                popup: 'cyber-swal'
            },
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: '❌ Error',
            html: '{{ session('error') }}',
            confirmButtonColor: '#ef4444',
            background: 'rgba(10, 14, 39, 0.95)',
            color: '#f8fafc',
            backdrop: 'rgba(0, 0, 0, 0.7)',
            customClass: {
                popup: 'cyber-swal'
            }
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: '⚠️ Errores de Validación',
            html: '<ul style="text-align: left; color: #94a3b8;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            confirmButtonColor: '#ef4444',
            background: 'rgba(10, 14, 39, 0.95)',
            color: '#f8fafc',
            backdrop: 'rgba(0, 0, 0, 0.7)',
            customClass: {
                popup: 'cyber-swal'
            }
        });
    @endif
</script>
@stop