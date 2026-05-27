@extends('adminlte::page')

@section('title', 'Permisos del Sistema')

@section('css')
<style>
    :root {
        --cyber-dark: #0a0e27;
        --cyber-blue: #00d4ff;
        --cyber-green: #10b981;
        --cyber-red: #ef4444;
        --cyber-orange: #f59e0b;
        --cyber-purple: #8b5cf6;
        --cyber-cyan: #06b6d4;
        --glass-bg: rgba(10, 14, 39, 0.90);
        --glass-border: rgba(0, 212, 255, 0.15);
        --text-primary: #f8fafc;
        --text-secondary: #94a3b8;
    }

    .cyber-bg {
        min-height: 100vh;
        background: linear-gradient(135deg, var(--cyber-dark) 0%, #1a0a2e 50%, #0f172a 100%);
        position: relative;
        overflow: hidden;
    }

    .cyber-bg::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('{{ asset('imagenes/IMG_PERMISOS.jpeg') }}') center/cover no-repeat;
        opacity: 0.1;
        z-index: 0;
    }

    /* Scanlines */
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
        animation: scanlines 8s linear infinite;
    }

    @keyframes scanlines {
        0% { transform: translateY(0); }
        100% { transform: translateY(4px); }
    }

    /* Partículas animadas */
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
        border-radius: 50%;
        animation: float-particle 15s infinite linear;
        opacity: 0;
    }

    .particle:nth-child(1) { left: 5%; background: #00d4ff; box-shadow: 0 0 6px #00d4ff; animation-delay: 0s; }
    .particle:nth-child(2) { left: 15%; background: #ef4444; box-shadow: 0 0 6px #ef4444; animation-delay: 2s; }
    .particle:nth-child(3) { left: 25%; background: #10b981; box-shadow: 0 0 6px #10b981; animation-delay: 4s; }
    .particle:nth-child(4) { left: 35%; background: #8b5cf6; box-shadow: 0 0 6px #8b5cf6; animation-delay: 1s; }
    .particle:nth-child(5) { left: 45%; background: #f59e0b; box-shadow: 0 0 6px #f59e0b; animation-delay: 3s; }
    .particle:nth-child(6) { left: 55%; background: #00d4ff; box-shadow: 0 0 6px #00d4ff; animation-delay: 5s; }
    .particle:nth-child(7) { left: 65%; background: #ef4444; box-shadow: 0 0 6px #ef4444; animation-delay: 2s; }
    .particle:nth-child(8) { left: 75%; background: #10b981; box-shadow: 0 0 6px #10b981; animation-delay: 4s; }
    .particle:nth-child(9) { left: 85%; background: #8b5cf6; box-shadow: 0 0 6px #8b5cf6; animation-delay: 1s; }
    .particle:nth-child(10) { left: 95%; background: #f59e0b; box-shadow: 0 0 6px #f59e0b; animation-delay: 3s; }

    @keyframes float-particle {
        0% { transform: translateY(100vh) scale(0); opacity: 0; }
        10% { opacity: 0.6; transform: translateY(90vh) scale(1); }
        90% { opacity: 0.4; }
        100% { transform: translateY(-10vh) scale(0.5); opacity: 0; }
    }

    .cyber-content {
        position: relative;
        z-index: 2;
        padding: 15px 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Principal */
    .cyber-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 18px 22px;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(239, 68, 68, 0.2);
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
        background: linear-gradient(to bottom, #ef4444, #f59e0b, #00d4ff);
        animation: gradient-shift 3s ease infinite;
    }

    @keyframes gradient-shift {
        0%, 100% { opacity: 0.8; }
        50% { opacity: 1; }
    }

    .cyber-header-left h1 {
        font-size: 1.4rem;
        font-weight: 700;
        background: linear-gradient(135deg, #ef4444, #f59e0b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cyber-header-left h1 i {
        -webkit-text-fill-color: #ef4444;
        filter: drop-shadow(0 0 10px rgba(239, 68, 68, 0.6));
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
        background: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        padding: 4px 12px;
        border-radius: 20px;
        color: #fca5a5;
        font-size: 0.7rem;
        font-weight: 600;
        margin-bottom: 8px;
        animation: pulse-border 2s infinite;
    }

    @keyframes pulse-border {
        0%, 100% { box-shadow: 0 0 5px rgba(239, 68, 68, 0.2); }
        50% { box-shadow: 0 0 15px rgba(239, 68, 68, 0.4); }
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

    .cyber-btn-danger {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        box-shadow: 0 2px 10px rgba(239, 68, 68, 0.3);
    }

    .cyber-btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.5);
        color: white;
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

    .stat-card.red::before { background: #ef4444; }
    .stat-card.blue::before { background: #3b82f6; }
    .stat-card.green::before { background: #10b981; }
    .stat-card.purple::before { background: #8b5cf6; }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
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

    .stat-icon.red { background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 0 12px rgba(239, 68, 68, 0.3); }
    .stat-icon.blue { background: linear-gradient(135deg, #3b82f6, #2563eb); box-shadow: 0 0 12px rgba(59, 130, 246, 0.3); }
    .stat-icon.green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 0 12px rgba(16, 185, 129, 0.3); }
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

    /* Search & Filter Bar */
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
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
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

    /* Grid de Permisos por Módulo */
    .modules-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 18px;
        margin-bottom: 20px;
    }

    .module-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .module-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        border-color: rgba(239, 68, 68, 0.3);
    }

    .module-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 18px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        cursor: pointer;
        transition: background 0.2s ease;
    }

    .module-card-header:hover {
        background: rgba(239, 68, 68, 0.03);
    }

    .module-card-header h4 {
        color: var(--text-primary);
        font-size: 0.95rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .module-card-header h4 i {
        color: #ef4444;
    }

    .module-badge {
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        background: rgba(239, 68, 68, 0.15);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .module-toggle {
        color: var(--text-secondary);
        transition: transform 0.3s ease;
    }

    .module-toggle.collapsed {
        transform: rotate(-90deg);
    }

    .module-card-body {
        padding: 12px 18px;
        max-height: 400px;
        overflow-y: auto;
        transition: max-height 0.3s ease;
    }

    .module-card-body.collapsed {
        max-height: 0;
        padding: 0 18px;
        overflow: hidden;
    }

    .perm-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        transition: all 0.2s ease;
    }

    .perm-item:last-child {
        border-bottom: none;
    }

    .perm-item:hover {
        padding-left: 5px;
        background: rgba(239, 68, 68, 0.03);
        margin: 0 -18px;
        padding-left: 23px;
    }

    .perm-item-left {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
    }

    .perm-icon {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    .perm-icon.view { background: rgba(59, 130, 246, 0.15); color: #60a5fa; }
    .perm-icon.create { background: rgba(16, 185, 129, 0.15); color: #6ee7b7; }
    .perm-icon.edit { background: rgba(245, 158, 11, 0.15); color: #fcd34d; }
    .perm-icon.delete { background: rgba(239, 68, 68, 0.15); color: #fca5a5; }
    .perm-icon.print { background: rgba(139, 92, 246, 0.15); color: #c4b5fd; }
    .perm-icon.export { background: rgba(6, 182, 212, 0.15); color: #67e8f9; }
    .perm-icon.default { background: rgba(100, 116, 139, 0.15); color: #94a3b8; }

    .perm-info {
        flex: 1;
        min-width: 0;
    }

    .perm-name {
        color: var(--text-primary);
        font-size: 0.85rem;
        font-weight: 500;
    }

    .perm-slug {
        color: var(--text-secondary);
        font-size: 0.7rem;
        font-family: 'Courier New', monospace;
    }

    .perm-delete-btn {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: none;
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        font-size: 0.75rem;
        flex-shrink: 0;
    }

    .perm-delete-btn:hover {
        background: rgba(239, 68, 68, 0.3);
        transform: scale(1.1);
    }

    /* Alertas */
    .cyber-alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
    }

    .cyber-alert.success {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.3);
        color: #6ee7b7;
    }

    .cyber-alert.success i { color: #10b981; font-size: 1.1rem; }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        grid-column: 1 / -1;
    }

    .empty-state i {
        font-size: 3rem;
        color: rgba(239, 68, 68, 0.2);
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

    /* Modal Styles */
    .modal-cyber .modal-content {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        color: var(--text-primary);
    }

    .modal-cyber .modal-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 18px 22px;
    }

    .modal-cyber .modal-title {
        color: var(--text-primary);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-cyber .modal-title i {
        color: #ef4444;
    }

    .modal-cyber .modal-body {
        padding: 22px;
    }

    .modal-cyber .form-label {
        color: var(--text-secondary);
        font-size: 0.85rem;
        font-weight: 500;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .modal-cyber .form-label i {
        color: #ef4444;
        font-size: 0.8rem;
    }

    .modal-cyber .form-control {
        background: rgba(15, 23, 42, 0.6);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: var(--text-primary);
        padding: 10px 14px;
    }

    .modal-cyber .form-control:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
        background: rgba(15, 23, 42, 0.8);
    }

    .modal-cyber .form-control::placeholder {
        color: rgba(148, 163, 184, 0.5);
    }

    .modal-cyber .modal-footer {
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 15px 22px;
    }

    .modal-cyber .btn-close {
        filter: invert(1);
    }

    .cyber-hint {
        display: flex;
        align-items: center;
        gap: 5px;
        color: var(--text-secondary);
        font-size: 0.75rem;
        margin-top: 6px;
    }

    .cyber-hint i {
        color: #ef4444;
    }

    @media (max-width: 992px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .modules-grid {
            grid-template-columns: 1fr;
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
    }

    /* Scrollbar personalizado */
    .module-card-body::-webkit-scrollbar {
        width: 6px;
    }

    .module-card-body::-webkit-scrollbar-track {
        background: rgba(15, 23, 42, 0.3);
        border-radius: 3px;
    }

    .module-card-body::-webkit-scrollbar-thumb {
        background: rgba(239, 68, 68, 0.3);
        border-radius: 3px;
    }

    .module-card-body::-webkit-scrollbar-thumb:hover {
        background: rgba(239, 68, 68, 0.5);
    }
</style>
@stop

@section('content')
    @include('partials.action-loader')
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
            <!-- Alertas -->
            @if(session('success'))
            <div class="cyber-alert success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif

            <!-- Header -->
            <div class="cyber-header">
                <div class="cyber-header-left">
                    <div class="cyber-badge">
                        <i class="fas fa-shield-halved"></i> PANEL DE PERMISOS
                    </div>
                    <h1>
                        <i class="fas fa-lock"></i>
                        Permisos del Sistema
                    </h1>
                    <p>Gestiona los permisos de acceso y seguridad del sistema UACGAMEA</p>
                </div>
                <button type="button" class="cyber-btn cyber-btn-danger" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                    <i class="fas fa-plus-circle"></i> Nuevo Permiso
                </button>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card red">
                    <div class="stat-icon red">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $permissions->flatten()->count() }}</h3>
                        <p>Total Permisos</p>
                    </div>
                </div>
                <div class="stat-card blue">
                    <div class="stat-icon blue">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $permissions->count() }}</h3>
                        <p>Módulos</p>
                    </div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon green">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ \Spatie\Permission\Models\Role::count() }}</h3>
                        <p>Roles con Permisos</p>
                    </div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon purple">
                        <i class="fas fa-shield-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ \Spatie\Permission\Models\Permission::count() }}</h3>
                        <p>Permisos Activos</p>
                    </div>
                </div>
            </div>

            <!-- Search & Filter -->
            <div class="search-section">
                <div class="search-cyber">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchPerms" placeholder="Buscar permiso..." onkeyup="filterPermissions()">
                </div>
                <select class="filter-select" id="filterModule" onchange="filterPermissions()">
                    <option value="">Todos los módulos</option>
                    @foreach($permissions as $module => $perms)
                        <option value="{{ $module }}">{{ ucfirst($module) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Permisos por Módulo -->
            <div class="modules-grid" id="permissionsGrid">
                @forelse($permissions as $module => $modulePermissions)
                <div class="module-card" data-module="{{ $module }}">
                    <div class="module-card-header" onclick="toggleModule(this)">
                        <h4>
                            <i class="fas fa-folder"></i>
                            {{ ucfirst($module) }}
                        </h4>
                        <div class="d-flex align-items-center gap-2">
                            <span class="module-badge">{{ $modulePermissions->count() }} permisos</span>
                            <i class="fas fa-chevron-down module-toggle"></i>
                        </div>
                    </div>
                    <div class="module-card-body">
                        @foreach($modulePermissions as $permission)
                        <div class="perm-item" data-name="{{ $permission->name }}">
                            <div class="perm-item-left">
                                @php
                                    $type = explode('-', $permission->name)[0] ?? 'default';
                                    $iconMap = ['view' => 'eye', 'create' => 'plus', 'edit' => 'edit', 'delete' => 'trash', 'print' => 'print', 'export' => 'file-export'];
                                @endphp
                                <div class="perm-icon {{ $type }}">
                                    <i class="fas fa-{{ $iconMap[$type] ?? 'key' }}"></i>
                                </div>
                                <div class="perm-info">
                                    <div class="perm-name">{{ ucwords(str_replace('-', ' ', str_replace($module . '-', '', $permission->name))) }}</div>
                                    <div class="perm-slug">{{ $permission->name }}</div>
                                </div>
                            </div>
                            <button type="button" class="perm-delete-btn" onclick="deletePermission({{ $permission->id }}, '{{ $permission->name }}')" title="Eliminar permiso">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="fas fa-shield-halved"></i>
                    <h4>No hay permisos registrados</h4>
                    <p>Crea el primer permiso para comenzar a configurar la seguridad del sistema</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

        <!-- Modal Crear Permiso -->
    <div class="modal fade modal-cyber" id="createPermissionModal" tabindex="-1" aria-labelledby="createPermModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.permissions.store') }}" method="POST" id="createPermForm" onsubmit="return handleCreatePerm(event)">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createPermModalLabel">
                            <i class="fas fa-plus-circle"></i>
                            Crear Nuevo Permiso
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-tag"></i>
                                Nombre del Permiso <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="permName" 
                                   class="form-control" 
                                   placeholder="Ej: view-dashboard, create-contracts..." 
                                   required
                                   pattern="^[a-z0-9-]+$"
                                   title="Solo letras minúsculas, números y guiones (ej: view-users)">
                            <div class="cyber-hint mt-2">
                                <i class="fas fa-info-circle"></i>
                                Formato: <code>accion-modulo</code> (ej: <code>view-contracts</code>, <code>edit-users</code>)
                            </div>
                            <div id="permNameError" class="text-danger mt-1" style="display: none; font-size: 0.8rem;">
                                <i class="fas fa-exclamation-circle"></i> Solo se permiten letras minúsculas, números y guiones
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-folder"></i>
                                Módulo (Opcional)
                            </label>
                            <input type="text" 
                                   name="module_hint" 
                                   id="permModule" 
                                   class="form-control" 
                                   placeholder="Ej: contracts, users, reports...">
                            <div class="cyber-hint">
                                <i class="fas fa-info-circle"></i>
                                Sirve para organizar visualmente los permisos en la interfaz
                            </div>
                        </div>

                        <!-- Preview en tiempo real -->
                        <div class="p-3 rounded" style="background: rgba(239, 68, 68, 0.05); border: 1px solid rgba(239, 68, 68, 0.2);">
                            <label class="form-label mb-2" style="color: #fca5a5; font-size: 0.8rem;">
                                <i class="fas fa-eye"></i> Vista Previa del Permiso
                            </label>
                            <div class="d-flex align-items-center gap-2">
                                <div class="perm-icon view" style="width: 28px; height: 28px; font-size: 0.7rem;">
                                    <i class="fas fa-key"></i>
                                </div>
                                <div>
                                    <div id="previewName" class="perm-name" style="font-size: 0.85rem; color: var(--text-primary);">Nombre del permiso</div>
                                    <div id="previewSlug" class="perm-slug" style="font-size: 0.7rem;">slug-aqui</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cyber-btn cyber-btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="submit" class="cyber-btn cyber-btn-danger" id="submitPermBtn">
                            <i class="fas fa-shield-check"></i> Crear Permiso
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Formulario oculto para eliminar -->
    <form id="deletePermForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@stop

@section('js')
<script>
    // Toggle módulo (colapsar/expandir)
    function toggleModule(header) {
        const body = header.nextElementSibling;
        const toggle = header.querySelector('.module-toggle');
        body.classList.toggle('collapsed');
        toggle.classList.toggle('collapsed');
    }

    // Buscar permisos en tiempo real
    function filterPermissions() {
        const searchTerm = document.getElementById('searchPerms').value.toLowerCase();
        const filterModule = document.getElementById('filterModule').value;
        const cards = document.querySelectorAll('.module-card');

        cards.forEach(card => {
            const module = card.dataset.module;
            const items = card.querySelectorAll('.perm-item');
            let visibleCount = 0;

            items.forEach(item => {
                const name = item.dataset.name.toLowerCase();
                const matchSearch = name.includes(searchTerm);
                const matchModule = !filterModule || module === filterModule;
                
                if (matchSearch && matchModule) {
                    item.style.display = 'flex';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            card.style.display = (visibleCount === 0 && (searchTerm || filterModule)) ? 'none' : 'block';
        });
    }

    // Eliminar permiso con confirmación
    function deletePermission(id, name) {
        Swal.fire({
            title: '¿Eliminar Permiso?',
            text: `¿Está seguro de eliminar el permiso "${name}"? Esta acción no se puede deshacer.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="fas fa-trash"></i> Sí, eliminar',
            cancelButtonText: 'Cancelar',
            background: 'var(--glass-bg)',
            color: 'var(--text-primary)',
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('deletePermForm');
                form.action = `/admin/permissions/${id}`;
                if (window.AppActionLoader) {
                    window.AppActionLoader.showForForm(form);
                }
                form.submit();
            }
        });
    }

    // Dobleclic para expandir/colapsar todos
    document.querySelectorAll('.module-card-header').forEach(header => {
        header.addEventListener('dblclick', function() {
            const allBodies = document.querySelectorAll('.module-card-body');
            const allToggles = document.querySelectorAll('.module-toggle');
            const isCollapsed = this.nextElementSibling.classList.contains('collapsed');
            
            allBodies.forEach(body => body.classList.toggle('collapsed', !isCollapsed));
            allToggles.forEach(toggle => toggle.classList.toggle('collapsed', !isCollapsed));
        });
    });

    // Preview en tiempo real del nombre del permiso
    const permNameInput = document.getElementById('permName');
    const permModuleInput = document.getElementById('permModule');
    const previewName = document.getElementById('previewName');
    const previewSlug = document.getElementById('previewSlug');
    const permNameError = document.getElementById('permNameError');

    permNameInput.addEventListener('input', function() {
        const value = this.value.toLowerCase().replace(/[^a-z0-9-]/g, '');
        if (value !== this.value) {
            this.value = value;
            permNameError.style.display = 'block';
            setTimeout(() => permNameError.style.display = 'none', 2000);
        } else {
            permNameError.style.display = 'none';
        }

        // Actualizar preview
        if (value) {
            const parts = value.split('-');
            const action = parts[0] ? parts[0].charAt(0).toUpperCase() + parts[0].slice(1) : '';
            const module = parts.slice(1).join(' ');
            previewName.textContent = module ? `${action} ${module}` : value;
            previewSlug.textContent = value;
        } else {
            previewName.textContent = 'Nombre del permiso';
            previewSlug.textContent = 'slug-aqui';
        }
    });

    // Validación al enviar
    function handleCreatePerm(event) {
        const name = document.getElementById('permName').value;
        const pattern = /^[a-z0-9-]+$/;
        
        if (!pattern.test(name)) {
            event.preventDefault();
            permNameError.style.display = 'block';
            document.getElementById('permName').focus();
            return false;
        }
        
        // Mostrar loading en el botón
        const btn = document.getElementById('submitPermBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando...';
        btn.disabled = true;
        
        return true;
    }

    // Resetear modal al cerrarse
    document.getElementById('createPermissionModal').addEventListener('hidden.bs.modal', function() {
        document.getElementById('createPermForm').reset();
        previewName.textContent = 'Nombre del permiso';
        previewSlug.textContent = 'slug-aqui';
        const btn = document.getElementById('submitPermBtn');
        btn.innerHTML = '<i class="fas fa-shield-check"></i> Crear Permiso';
        btn.disabled = false;
    });
</script>
@stop
