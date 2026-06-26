@extends('layouts.app-moderno')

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
        background: url('{{ asset('imagenes/CIBERTSEGURIDAD.jpg') }}') center/cover no-repeat;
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
    <div class="modal fade modal-cyber" id="createPermissionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('admin.permissions.store') }}" method="POST" id="createPermForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-plus-circle"></i>
                            Crear Nuevo Permiso
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-tag"></i>
                                Nombre del Permiso <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" 
                                   placeholder="Ej: view-dashboard, create-users..." required
                                   pattern="^[a-z0-9-]+$"
                                   title="Solo letras minúsculas, números y guiones">
                            <div class="cyber-hint">
                                <i class="fas fa-info-circle"></i>
                                Formato: acción-módulo (ej: view-contracts, edit-users)
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-folder"></i>
                                Módulo
                            </label>
                            <input type="text" name="module" class="form-control" 
                                   placeholder="Ej: contracts, users, roles...">
                            <div class="cyber-hint">
                                <i class="fas fa-info-circle"></i>
                                Categoría a la que pertenece el permiso
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="cyber-btn cyber-btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="submit" class="cyber-btn cyber-btn-danger">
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
    // Toggle módulo
    function toggleModule(header) {
        const body = header.nextElementSibling;
        const toggle = header.querySelector('.module-toggle');
        body.classList.toggle('collapsed');
        toggle.classList.toggle('collapsed');
    }

    // Buscar permisos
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

            // Mostrar/ocultar tarjeta si no hay items visibles
            if (visibleCount === 0 && (searchTerm || filterModule)) {
                card.style.display = 'none';
            } else {
                card.style.display = 'block';
            }
        });
    }

    // Eliminar permiso con confirmación
    function deletePermission(id, name) {
        if (confirm(`¿Está seguro de eliminar el permiso "${name}"?`)) {
            const form = document.getElementById('deletePermForm');
            form.action = `/admin/permisos/${id}`;
            if (window.AppActionLoader) {
                window.AppActionLoader.showForForm(form);
            }
            form.submit();
        }
    }

    // Abrir/cerrar todos los módulos
    document.querySelectorAll('.module-card-header').forEach(header => {
        header.addEventListener('dblclick', function() {
            const allBodies = document.querySelectorAll('.module-card-body');
            const allToggles = document.querySelectorAll('.module-toggle');
            const isCollapsed = this.nextElementSibling.classList.contains('collapsed');
            
            allBodies.forEach(body => {
                if (isCollapsed) {
                    body.classList.remove('collapsed');
                } else {
                    body.classList.add('collapsed');
                }
            });
            
            allToggles.forEach(toggle => {
                if (isCollapsed) {
                    toggle.classList.remove('collapsed');
                } else {
                    toggle.classList.add('collapsed');
                }
            });
        });
    });
</script>
@stop
@extends('layouts.app-moderno')

@section('title', 'Permisos del Sistema — Ciberseguridad GAMEA')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
/* ============================================================
   TOKENS CYBER PREMIUM
============================================================ */
:root {
    --p-dark:       #0a0e27;
    --p-dark-2:     #1a0a2e;
    --p-dark-3:     #0f172a;
    --p-red:        #ef4444;
    --p-red-lt:     #f87171;
    --p-red-dk:     #dc2626;
    --p-orange:     #f59e0b;
    --p-orange-lt:  #fbbf24;
    --p-amber:      #d97706;
    --p-blue:       #3b82f6;
    --p-blue-lt:    #60a5fa;
    --p-cyan:       #06b6d4;
    --p-cyan-lt:    #22d3ee;
    --p-green:      #10b981;
    --p-green-lt:   #34d399;
    --p-purple:     #8b5cf6;
    --p-purple-lt:  #a78bfa;
    --p-glass:      rgba(10, 14, 39, 0.90);
    --p-glass-lt:   rgba(15, 23, 42, 0.75);
    --p-border:     rgba(239, 68, 68, 0.18);
    --p-border-2:   rgba(0, 212, 255, 0.15);
    --p-text:       #f8fafc;
    --p-text-2:     #94a3b8;
    --p-text-3:     #64748b;
    --p-rad-xl:     20px;
    --p-rad-lg:     14px;
    --p-rad-md:     10px;
    --p-rad-sm:     7px;
    --p-ease:       cubic-bezier(0.4, 0, 0.2, 1);
    --p-shadow:     0 4px 24px rgba(0,0,0,0.25);
    --p-shadow-lg:  0 12px 48px rgba(0,0,0,0.45);
    --p-glow:       0 0 20px rgba(239, 68, 68, 0.25);
}

/* ============================================================
   FONDO CYBER CON IMAGEN INSTITUCIONAL
============================================================ */
.p-page-root {
    position: relative;
    min-height: 100vh;
    background: linear-gradient(135deg, var(--p-dark) 0%, var(--p-dark-2) 50%, var(--p-dark-3) 100%);
    overflow: hidden;
    padding: 0;
    max-width: 100%;
}

/* Imagen de fondo institucional */
.p-page-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("{{ asset('imagenes/MODULOS/FONDO_USUARIOS.png') }}");
    background-size: cover;
    background-position: center 55%;
    background-repeat: no-repeat;
    opacity: 0.08;
    z-index: 0;
    pointer-events: none;
    filter: hue-rotate(180deg) saturate(0.5);
}

/* Scanlines sutiles */
.p-page-root::after {
    content: '';
    position: fixed;
    inset: 0;
    background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(239, 68, 68, 0.015) 2px,
        rgba(239, 68, 68, 0.015) 4px
    );
    z-index: 1;
    pointer-events: none;
    animation: p-scanlines 8s linear infinite;
}

@keyframes p-scanlines {
    0%   { transform: translateY(0); }
    100% { transform: translateY(4px); }
}

.p-page-root > * {
    position: relative;
    z-index: 2;
}

/* ============================================================
   PARTÍCULAS CYBER
============================================================ */
.p-particles {
    position: fixed;
    inset: 0;
    z-index: 1;
    overflow: hidden;
    pointer-events: none;
}

.p-particle {
    position: absolute;
    width: 3px; height: 3px;
    border-radius: 50%;
    animation: p-float 15s infinite linear;
    opacity: 0;
}

.p-particle:nth-child(1)  { left: 5%;  background: var(--p-red);    box-shadow: 0 0 6px var(--p-red);    animation-delay: 0s; }
.p-particle:nth-child(2)  { left: 15%; background: var(--p-orange); box-shadow: 0 0 6px var(--p-orange); animation-delay: 2s; }
.p-particle:nth-child(3)  { left: 25%; background: var(--p-cyan);   box-shadow: 0 0 6px var(--p-cyan);   animation-delay: 4s; }
.p-particle:nth-child(4)  { left: 35%; background: var(--p-purple); box-shadow: 0 0 6px var(--p-purple); animation-delay: 1s; }
.p-particle:nth-child(5)  { left: 45%; background: var(--p-red);    box-shadow: 0 0 6px var(--p-red);    animation-delay: 3s; }
.p-particle:nth-child(6)  { left: 55%; background: var(--p-orange); box-shadow: 0 0 6px var(--p-orange); animation-delay: 5s; }
.p-particle:nth-child(7)  { left: 65%; background: var(--p-cyan);   box-shadow: 0 0 6px var(--p-cyan);   animation-delay: 2s; }
.p-particle:nth-child(8)  { left: 75%; background: var(--p-purple); box-shadow: 0 0 6px var(--p-purple); animation-delay: 4s; }
.p-particle:nth-child(9)  { left: 85%; background: var(--p-red);    box-shadow: 0 0 6px var(--p-red);    animation-delay: 1s; }
.p-particle:nth-child(10) { left: 95%; background: var(--p-orange); box-shadow: 0 0 6px var(--p-orange); animation-delay: 3s; }

@keyframes p-float {
    0%   { transform: translateY(100vh) scale(0); opacity: 0; }
    10%  { opacity: 0.6; transform: translateY(90vh) scale(1); }
    90%  { opacity: 0.4; }
    100% { transform: translateY(-10vh) scale(0.5); opacity: 0; }
}

/* ============================================================
   HERO BANNER CYBER
============================================================ */
.p-hero {
    position: relative;
    border-radius: var(--p-rad-xl);
    overflow: hidden;
    margin-bottom: 1.5rem;
    min-height: 180px;
    display: flex;
    align-items: center;
    border: 1px solid var(--p-border);
    box-shadow: var(--p-shadow);
}

.p-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 55%;
    z-index: 0;
    filter: hue-rotate(200deg) saturate(0.6) brightness(0.5);
}

/* Overlay rojo/naranja cyber */
.p-hero-wash {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        115deg,
        rgba(10,14,39,0.92) 0%,
        rgba(124,28,28,0.78) 45%,
        rgba(10,14,39,0.35) 100%
    );
    z-index: 1;
}

/* Ornamento decorativo */
.p-hero-deco {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 42%;
    background: linear-gradient(
        270deg,
        rgba(239,68,68,0.22) 0%,
        transparent 100%
    );
    z-index: 2;
    pointer-events: none;
}

/* Línea animada superior */
.p-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--p-red), var(--p-orange), var(--p-cyan), var(--p-red));
    background-size: 200% 100%;
    animation: p-gradient-shift 4s linear infinite;
    z-index: 4;
}

@keyframes p-gradient-shift {
    0%   { background-position: 0% 50%; }
    100% { background-position: 200% 50%; }
}

.p-hero-inner {
    position: relative;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    width: 100%;
    padding: 2rem 2.2rem;
    flex-wrap: wrap;
}

.p-hero-left {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}

.p-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(239,68,68,0.12);
    border: 1px solid rgba(239,68,68,0.35);
    backdrop-filter: blur(6px);
    border-radius: 30px;
    padding: 4px 14px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: #fca5a5;
    width: fit-content;
    animation: p-pulse-border 2s infinite;
}

@keyframes p-pulse-border {
    0%,100% { box-shadow: 0 0 5px rgba(239,68,68,0.2); }
    50%     { box-shadow: 0 0 15px rgba(239,68,68,0.5); }
}

.p-hero-eyebrow i { font-size: 0.8rem; color: var(--p-red-lt); }

.p-hero-title {
    font-size: 2rem;
    font-weight: 900;
    color: #ffffff;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 20px rgba(0,0,0,0.6);
    margin: 0;
}

.p-hero-title span {
    background: linear-gradient(90deg, var(--p-red-lt), var(--p-orange-lt));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    filter: drop-shadow(0 0 12px rgba(239,68,68,0.4));
}

.p-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.6);
    margin: 0;
    letter-spacing: 0.1px;
}

.p-hero-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
}

/* Botones cyber */
.p-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0.65rem 1.4rem;
    border-radius: var(--p-rad-md);
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.25s var(--p-ease);
    white-space: nowrap;
}

.p-btn-danger {
    background: linear-gradient(135deg, var(--p-red) 0%, var(--p-red-dk) 100%);
    color: white;
    box-shadow: 0 4px 18px rgba(239,68,68,0.4);
    border: 1px solid rgba(239,68,68,0.5);
}

.p-btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(239,68,68,0.6);
    color: white;
}

.p-btn-ghost {
    background: rgba(255,255,255,0.08);
    border: 1.5px solid rgba(255,255,255,0.2);
    color: rgba(255,255,255,0.85);
    backdrop-filter: blur(6px);
}

.p-btn-ghost:hover {
    background: rgba(239,68,68,0.15);
    color: white;
    border-color: rgba(239,68,68,0.5);
}

.p-hero-btn-row {
    display: flex;
    gap: 10px;
}

/* ============================================================
   STAT CARDS CYBER
============================================================ */
.p-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.p-scard {
    background: var(--p-glass);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid var(--p-border-2);
    border-radius: var(--p-rad-lg);
    padding: 1.25rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0;
    box-shadow: var(--p-shadow);
    transition: all 0.28s var(--p-ease);
    overflow: hidden;
    position: relative;
}

/* Acento lateral */
.p-scard::after {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    border-radius: 4px 0 0 4px;
}

.p-scard.c-red::after    { background: linear-gradient(180deg, var(--p-red), var(--p-orange)); box-shadow: 0 0 12px rgba(239,68,68,0.4); }
.p-scard.c-blue::after   { background: linear-gradient(180deg, var(--p-blue), var(--p-cyan));  box-shadow: 0 0 12px rgba(59,130,246,0.4); }
.p-scard.c-green::after  { background: linear-gradient(180deg, var(--p-green), var(--p-green-lt)); box-shadow: 0 0 12px rgba(16,185,129,0.4); }
.p-scard.c-purple::after { background: linear-gradient(180deg, var(--p-purple), var(--p-purple-lt)); box-shadow: 0 0 12px rgba(139,92,246,0.4); }

.p-scard:hover {
    transform: translateY(-4px);
    box-shadow: var(--p-shadow-lg);
    border-color: rgba(239,68,68,0.3);
}

.p-scard-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 0.9rem;
}

.p-scard-icon {
    width: 46px;
    height: 46px;
    border-radius: var(--p-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
    flex-shrink: 0;
}

.p-scard-icon.c-red    { background: linear-gradient(135deg, var(--p-red-lt), var(--p-red)); box-shadow: 0 0 14px rgba(239,68,68,0.4); }
.p-scard-icon.c-blue   { background: linear-gradient(135deg, var(--p-blue-lt), var(--p-blue)); box-shadow: 0 0 14px rgba(59,130,246,0.4); }
.p-scard-icon.c-green  { background: linear-gradient(135deg, var(--p-green-lt), var(--p-green)); box-shadow: 0 0 14px rgba(16,185,129,0.4); }
.p-scard-icon.c-purple { background: linear-gradient(135deg, var(--p-purple-lt), var(--p-purple)); box-shadow: 0 0 14px rgba(139,92,246,0.4); }

.p-scard-spark { opacity: 0.6; }

.p-scard-val {
    font-size: 2.2rem;
    font-weight: 900;
    color: var(--p-text);
    line-height: 1;
    margin-bottom: 3px;
    letter-spacing: -1px;
    text-shadow: 0 0 20px rgba(239,68,68,0.2);
}

.p-scard-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--p-text-2);
    margin-bottom: 0.75rem;
}

.p-scard-foot {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}

.p-trend-up   { color: var(--p-green-lt); }
.p-trend-flat { color: var(--p-text-3); }

.p-scard-foot span.sep {
    width: 1px; height: 12px;
    background: rgba(255,255,255,0.1);
    display: inline-block;
}

.p-scard-foot .period {
    color: var(--p-text-3);
    font-weight: 400;
}

/* ============================================================
   BARRA DE BÚSQUEDA Y FILTROS
============================================================ */
.p-filters {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
    align-items: center;
}

.p-search-wrap {
    position: relative;
    flex: 1;
    min-width: 260px;
}

.p-search-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--p-text-3);
    font-size: 0.95rem;
    pointer-events: none;
}

.p-search-wrap input {
    width: 100%;
    padding: 0.72rem 1rem 0.72rem 2.8rem;
    background: var(--p-glass);
    backdrop-filter: blur(15px);
    border: 1.5px solid var(--p-border-2);
    border-radius: var(--p-rad-md);
    font-size: 0.88rem;
    color: var(--p-text);
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s;
}

.p-search-wrap input::placeholder {
    color: var(--p-text-3);
}

.p-search-wrap input:focus {
    border-color: var(--p-red);
    box-shadow: 0 0 0 3px rgba(239,68,68,0.15);
}

.p-select {
    padding: 0.72rem 2.2rem 0.72rem 1rem;
    background: var(--p-glass);
    backdrop-filter: blur(15px);
    border: 1.5px solid var(--p-border-2);
    border-radius: var(--p-rad-md);
    font-size: 0.88rem;
    color: var(--p-text);
    font-family: 'Inter', sans-serif;
    outline: none;
    cursor: pointer;
    min-width: 185px;
    transition: all 0.22s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%2394a3b8' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
}

.p-select option {
    background: var(--p-dark);
    color: var(--p-text);
}

.p-select:focus {
    border-color: var(--p-red);
    box-shadow: 0 0 0 3px rgba(239,68,68,0.15);
}

.p-filter-count {
    padding: 0.5rem 1.1rem;
    background: var(--p-glass-lt);
    border: 1.5px solid var(--p-border-2);
    border-radius: var(--p-rad-md);
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--p-text-2);
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
    backdrop-filter: blur(10px);
}

.p-filter-count i { color: var(--p-red-lt); }
.p-filter-count strong { color: var(--p-text); }

/* ============================================================
   GRID DE MÓDULOS
============================================================ */
.p-modules-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 1.1rem;
    margin-bottom: 1.5rem;
}

.p-module-card {
    background: var(--p-glass);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    border: 1px solid var(--p-border-2);
    border-radius: var(--p-rad-lg);
    overflow: hidden;
    transition: all 0.3s var(--p-ease);
    box-shadow: var(--p-shadow);
}

.p-module-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--p-shadow-lg);
    border-color: rgba(239,68,68,0.35);
}

/* Header del módulo */
.p-module-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    cursor: pointer;
    transition: background 0.2s ease;
    position: relative;
}

.p-module-header::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, var(--p-red), var(--p-orange));
    opacity: 0.7;
}

.p-module-header:hover {
    background: rgba(239,68,68,0.04);
}

.p-module-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.p-module-icon {
    width: 36px;
    height: 36px;
    border-radius: var(--p-rad-sm);
    background: rgba(239,68,68,0.12);
    border: 1px solid rgba(239,68,68,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--p-red-lt);
    font-size: 0.95rem;
}

.p-module-header h4 {
    color: var(--p-text);
    font-size: 0.95rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: 0.2px;
}

.p-module-header-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.p-module-badge {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    background: rgba(239,68,68,0.12);
    color: #fca5a5;
    border: 1px solid rgba(239,68,68,0.3);
    letter-spacing: 0.3px;
}

.p-module-toggle {
    color: var(--p-text-2);
    transition: transform 0.3s var(--p-ease);
    font-size: 0.85rem;
}

.p-module-toggle.collapsed {
    transform: rotate(-90deg);
}

/* Body del módulo */
.p-module-body {
    padding: 0.75rem 1.25rem;
    max-height: 500px;
    overflow-y: auto;
    transition: max-height 0.35s var(--p-ease), padding 0.35s var(--p-ease);
}

.p-module-body.collapsed {
    max-height: 0;
    padding: 0 1.25rem;
    overflow: hidden;
}

/* Scrollbar personalizado */
.p-module-body::-webkit-scrollbar { width: 5px; }
.p-module-body::-webkit-scrollbar-track { background: rgba(15,23,42,0.3); }
.p-module-body::-webkit-scrollbar-thumb {
    background: rgba(239,68,68,0.3);
    border-radius: 3px;
}
.p-module-body::-webkit-scrollbar-thumb:hover { background: rgba(239,68,68,0.5); }

/* Item de permiso */
.p-perm-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.65rem 0.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    transition: all 0.2s var(--p-ease);
    border-radius: var(--p-rad-sm);
    margin: 2px -0.5rem;
}

.p-perm-item:last-child { border-bottom: none; }

.p-perm-item:hover {
    background: rgba(239,68,68,0.05);
    padding-left: 0.75rem;
}

.p-perm-left {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    min-width: 0;
}

.p-perm-icon {
    width: 32px;
    height: 32px;
    border-radius: var(--p-rad-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.78rem;
    flex-shrink: 0;
    border: 1px solid transparent;
}

.p-perm-icon.view    { background: rgba(59,130,246,0.15); color: var(--p-blue-lt); border-color: rgba(59,130,246,0.25); }
.p-perm-icon.create  { background: rgba(16,185,129,0.15); color: var(--p-green-lt); border-color: rgba(16,185,129,0.25); }
.p-perm-icon.edit    { background: rgba(245,158,11,0.15); color: var(--p-orange-lt); border-color: rgba(245,158,11,0.25); }
.p-perm-icon.delete  { background: rgba(239,68,68,0.15); color: var(--p-red-lt); border-color: rgba(239,68,68,0.25); }
.p-perm-icon.print   { background: rgba(139,92,246,0.15); color: var(--p-purple-lt); border-color: rgba(139,92,246,0.25); }
.p-perm-icon.export  { background: rgba(6,182,212,0.15); color: var(--p-cyan-lt); border-color: rgba(6,182,212,0.25); }
.p-perm-icon.default { background: rgba(100,116,139,0.15); color: var(--p-text-2); border-color: rgba(100,116,139,0.25); }

.p-perm-info {
    flex: 1;
    min-width: 0;
}

.p-perm-name {
    color: var(--p-text);
    font-size: 0.85rem;
    font-weight: 600;
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.p-perm-slug {
    color: var(--p-text-3);
    font-size: 0.7rem;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    display: block;
    margin-top: 1px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.p-perm-delete {
    width: 30px; height: 30px;
    border-radius: var(--p-rad-sm);
    border: 1px solid rgba(239,68,68,0.2);
    background: rgba(239,68,68,0.08);
    color: var(--p-red-lt);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.22s var(--p-ease);
    font-size: 0.78rem;
    flex-shrink: 0;
}

.p-perm-delete:hover {
    background: var(--p-red);
    color: white;
    transform: scale(1.08);
    box-shadow: 0 0 12px rgba(239,68,68,0.5);
    border-color: var(--p-red);
}

/* ============================================================
   EMPTY STATE
============================================================ */
.p-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
    gap: 0.75rem;
    text-align: center;
    grid-column: 1 / -1;
}

.p-empty-icon {
    width: 80px; height: 80px;
    border-radius: 22px;
    background: rgba(239,68,68,0.08);
    border: 2px dashed rgba(239,68,68,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 2.2rem;
    color: rgba(239,68,68,0.4);
    margin-bottom: 0.5rem;
    animation: p-pulse-icon 3s ease infinite;
}

@keyframes p-pulse-icon {
    0%,100% { box-shadow: 0 0 0 0 rgba(239,68,68,0.2); }
    50%     { box-shadow: 0 0 0 15px rgba(239,68,68,0); }
}

.p-empty h4 {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--p-text);
    margin: 0;
}

.p-empty p {
    font-size: 0.85rem;
    color: var(--p-text-2);
    margin: 0;
    max-width: 400px;
}

/* ============================================================
   MODAL CYBER PREMIUM
============================================================ */
.p-modal .modal-content {
    background: var(--p-glass);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid var(--p-border);
    border-radius: var(--p-rad-xl);
    color: var(--p-text);
    box-shadow: var(--p-shadow-lg);
    overflow: hidden;
}

.p-modal .modal-header {
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, rgba(239,68,68,0.06), rgba(245,158,11,0.04));
    position: relative;
}

.p-modal .modal-header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--p-red), var(--p-orange), var(--p-cyan));
}

.p-modal .modal-title {
    color: var(--p-text);
    font-weight: 800;
    font-size: 1.05rem;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.p-modal .modal-title i {
    color: var(--p-red-lt);
    font-size: 1.2rem;
    filter: drop-shadow(0 0 8px rgba(239,68,68,0.5));
}

.p-modal .modal-body {
    padding: 1.5rem;
}

.p-modal .form-label {
    color: var(--p-text-2);
    font-size: 0.82rem;
    font-weight: 600;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.p-modal .form-label i {
    color: var(--p-red-lt);
    font-size: 0.75rem;
}

.p-modal .form-control {
    background: rgba(15,23,42,0.6);
    border: 2px solid rgba(255,255,255,0.1);
    border-radius: var(--p-rad-md);
    color: var(--p-text);
    padding: 0.7rem 1rem;
    font-size: 0.9rem;
    transition: all 0.22s;
}

.p-modal .form-control:focus {
    border-color: var(--p-red);
    box-shadow: 0 0 0 3px rgba(239,68,68,0.15);
    background: rgba(15,23,42,0.8);
    color: var(--p-text);
}

.p-modal .form-control::placeholder {
    color: rgba(148,163,184,0.5);
}

.p-modal .modal-footer {
    border-top: 1px solid rgba(255,255,255,0.08);
    padding: 1rem 1.5rem;
    background: rgba(15,23,42,0.4);
}

.p-modal .btn-close {
    filter: invert(1) brightness(1.5);
    opacity: 0.7;
}

.p-modal .btn-close:hover { opacity: 1; }

.p-hint {
    display: flex;
    align-items: center;
    gap: 6px;
    color: var(--p-text-3);
    font-size: 0.75rem;
    margin-top: 6px;
    padding: 6px 10px;
    background: rgba(239,68,68,0.05);
    border-radius: var(--p-rad-sm);
    border-left: 2px solid var(--p-red);
}

.p-hint i { color: var(--p-red-lt); font-size: 0.7rem; }

/* ============================================================
   RESPONSIVE
============================================================ */
@media (max-width: 1100px) {
    .p-stats { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .p-stats { grid-template-columns: 1fr; }
    .p-modules-grid { grid-template-columns: 1fr; }

    .p-hero-inner { padding: 1.5rem; }
    .p-hero-title { font-size: 1.5rem; }

    .p-filters { flex-direction: column; }
    .p-search-wrap, .p-select { width: 100%; }
}

/* ============================================================
   MODO OSCURO (forzar tema cyber)
============================================================ */
body.dark-mode .p-page-root,
[data-dark="true"] .p-page-root {
    background: linear-gradient(135deg, #050816 0%, #0a0520 50%, #0a0e27 100%);
}

body.dark-mode .p-page-root::before,
[data-dark="true"] .p-page-root::before {
    opacity: 0.05;
    filter: hue-rotate(200deg) saturate(0.3) brightness(0.3);
}
</style>
@endsection


@section('contenido')
<div class="p-page-root">

    {{-- Partículas cyber animadas --}}
    <div class="p-particles">
        <div class="p-particle"></div><div class="p-particle"></div>
        <div class="p-particle"></div><div class="p-particle"></div>
        <div class="p-particle"></div><div class="p-particle"></div>
        <div class="p-particle"></div><div class="p-particle"></div>
        <div class="p-particle"></div><div class="p-particle"></div>
    </div>

    <!-- ══════════════════════════════════════
         HERO BANNER CYBER
    ══════════════════════════════════════ -->
    <div class="p-hero">
        <img
            src="{{ asset('imagenes/MODULOS/FONDO_USUARIOS.png') }}"
            alt="Fondo Permisos"
            class="p-hero-bg"
            onerror="this.style.display='none'"
        >
        <div class="p-hero-wash"></div>
        <div class="p-hero-deco"></div>

        <div class="p-hero-inner">
            <div class="p-hero-left">
                <div class="p-hero-eyebrow">
                    <i class="bi bi-shield-lock-fill"></i>
                    Ciberseguridad · GAMEA El Alto
                </div>
                <h1 class="p-hero-title">
                    Permisos del <span>Sistema</span>
                </h1>
                <p class="p-hero-sub">
                    Gestiona los permisos de acceso y seguridad del sistema UACGAMEA
                </p>
            </div>

            <div class="p-hero-actions">
                <button type="button" class="p-btn p-btn-danger" data-bs-toggle="modal" data-bs-target="#createPermissionModal">
                    <i class="bi bi-plus-circle-fill"></i>
                    Nuevo Permiso
                </button>
                <div class="p-hero-btn-row">
                    <button class="p-btn p-btn-ghost" onclick="exportPermissions()" title="Exportar">
                        <i class="bi bi-download"></i> Exportar
                    </button>
                    <button class="p-btn p-btn-ghost" onclick="window.print()" title="Imprimir">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- ══════════════════════════════════════
         ESTADÍSTICAS CYBER
    ══════════════════════════════════════ -->
    <div class="p-stats">

        {{-- Total Permisos --}}
        <div class="p-scard c-red">
            <div class="p-scard-top">
                <div class="p-scard-icon c-red">
                    <i class="bi bi-key-fill"></i>
                </div>
                <svg class="p-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,20 12,16 24,18 36,10 48,14 60,8 70,12"
                              fill="none" stroke="#f87171" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="p-scard-val">{{ str_pad($permissions->flatten()->count(), 2, '0', STR_PAD_LEFT) }}</div>
            <div class="p-scard-label">Total Permisos</div>
            <div class="p-scard-foot">
                <i class="bi bi-check-circle-fill p-trend-up"></i>
                <span class="p-trend-up">Registrados</span>
                <span class="sep"></span>
                <span class="period">En el sistema</span>
            </div>
        </div>

        {{-- Módulos --}}
        <div class="p-scard c-blue">
            <div class="p-scard-top">
                <div class="p-scard-icon c-blue">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <svg class="p-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,18 12,14 24,16 36,8 48,12 60,6 70,10"
                              fill="none" stroke="#60a5fa" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="p-scard-val">{{ str_pad($permissions->count(), 2, '0', STR_PAD_LEFT) }}</div>
            <div class="p-scard-label">Módulos</div>
            <div class="p-scard-foot">
                <i class="bi bi-grid-3x3-gap-fill p-trend-up"></i>
                <span class="p-trend-up">Categorías</span>
                <span class="sep"></span>
                <span class="period">Activas</span>
            </div>
        </div>

        {{-- Roles --}}
        <div class="p-scard c-green">
            <div class="p-scard-top">
                <div class="p-scard-icon c-green">
                    <i class="bi bi-people-fill"></i>
                </div>
                <svg class="p-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,22 12,18 24,20 36,12 48,16 60,10 70,14"
                              fill="none" stroke="#34d399" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="p-scard-val">{{ str_pad(\Spatie\Permission\Models\Role::count(), 2, '0', STR_PAD_LEFT) }}</div>
            <div class="p-scard-label">Roles con Permisos</div>
            <div class="p-scard-foot">
                <i class="bi bi-shield-fill-check p-trend-up"></i>
                <span class="p-trend-up">Configurados</span>
                <span class="sep"></span>
                <span class="period">Sistema completo</span>
            </div>
        </div>

        {{-- Permisos Activos --}}
        <div class="p-scard c-purple">
            <div class="p-scard-top">
                <div class="p-scard-icon c-purple">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
                <svg class="p-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,14 14,14 28,14 42,14 56,14 70,14"
                              fill="none" stroke="#a78bfa" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"
                              stroke-dasharray="4 3"/>
                </svg>
            </div>
            <div class="p-scard-val">{{ str_pad(\Spatie\Permission\Models\Permission::count(), 2, '0', STR_PAD_LEFT) }}</div>
            <div class="p-scard-label">Permisos Activos</div>
            <div class="p-scard-foot">
                <i class="bi bi-lightning-charge-fill p-trend-up"></i>
                <span class="p-trend-up">Operativos</span>
                <span class="sep"></span>
                <span class="period">100% disponibles</span>
            </div>
        </div>

    </div>


    <!-- ══════════════════════════════════════
         BARRA DE BÚSQUEDA Y FILTROS
    ══════════════════════════════════════ -->
    <div class="p-filters">
        <div class="p-search-wrap">
            <i class="bi bi-search"></i>
            <input
                type="text"
                id="searchPerms"
                placeholder="Buscar permiso por nombre o slug…"
                onkeyup="filterPermissions()"
                autocomplete="off"
            >
        </div>

        <select class="p-select" id="filterModule" onchange="filterPermissions()">
            <option value="">Todos los módulos</option>
            @foreach($permissions as $module => $perms)
                <option value="{{ $module }}">{{ ucfirst($module) }}</option>
            @endforeach
        </select>

        <div class="p-filter-count">
            <i class="bi bi-key-fill"></i>
            <strong id="filterCountNum">{{ $permissions->flatten()->count() }}</strong> permisos visibles
        </div>
    </div>


    <!-- ══════════════════════════════════════
         GRID DE MÓDULOS CON PERMISOS
    ══════════════════════════════════════ -->
    <div class="p-modules-grid" id="permissionsGrid">
        @forelse($permissions as $module => $modulePermissions)
        <div class="p-module-card" data-module="{{ $module }}">
            <div class="p-module-header" onclick="toggleModule(this)">
                <div class="p-module-header-left">
                    <div class="p-module-icon">
                        <i class="bi bi-folder-fill"></i>
                    </div>
                    <h4>{{ ucfirst($module) }}</h4>
                </div>
                <div class="p-module-header-right">
                    <span class="p-module-badge">{{ $modulePermissions->count() }} permisos</span>
                    <i class="bi bi-chevron-down p-module-toggle"></i>
                </div>
            </div>
            <div class="p-module-body">
                @foreach($modulePermissions as $permission)
                @php
                    $parts = explode('-', $permission->name);
                    $type  = $parts[0] ?? 'default';
                    $iconMap = [
                        'view'   => 'eye-fill',
                        'create' => 'plus-circle-fill',
                        'edit'   => 'pencil-fill',
                        'delete' => 'trash3-fill',
                        'print'  => 'printer-fill',
                        'export' => 'download',
                        'import' => 'upload',
                    ];
                    $icon = $iconMap[$type] ?? 'key-fill';
                @endphp
                <div class="p-perm-item" data-name="{{ strtolower($permission->name) }}" data-module="{{ $module }}">
                    <div class="p-perm-left">
                        <div class="p-perm-icon {{ $type }}">
                            <i class="bi bi-{{ $icon }}"></i>
                        </div>
                        <div class="p-perm-info">
                            <span class="p-perm-name">{{ ucwords(str_replace('-', ' ', str_replace($module . '-', '', $permission->name))) }}</span>
                            <span class="p-perm-slug">{{ $permission->name }}</span>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="p-perm-delete"
                        onclick="deletePermission({{ $permission->id }}, '{{ $permission->name }}')"
                        title="Eliminar permiso"
                    >
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="p-empty">
            <div class="p-empty-icon">
                <i class="bi bi-shield-lock"></i>
            </div>
            <h4>No hay permisos registrados</h4>
            <p>Crea el primer permiso para comenzar a configurar la seguridad del sistema UACGAMEA</p>
            <button type="button" class="p-btn p-btn-danger" data-bs-toggle="modal" data-bs-target="#createPermissionModal" style="margin-top:0.75rem;">
                <i class="bi bi-plus-circle-fill"></i> Crear primer permiso
            </button>
        </div>
        @endforelse
    </div>

</div>


<!-- ══════════════════════════════════════
     MODAL CREAR PERMISO
══════════════════════════════════════ -->
<div class="modal fade p-modal" id="createPermissionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.permissions.store') }}" method="POST" id="createPermForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle-fill"></i>
                        Crear Nuevo Permiso
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-tag-fill"></i>
                            Nombre del Permiso <span style="color: var(--p-red);">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Ej: view-dashboard, create-users..."
                            required
                            pattern="^[a-z0-9-]+$"
                            title="Solo letras minúsculas, números y guiones"
                        >
                        <div class="p-hint">
                            <i class="bi bi-info-circle-fill"></i>
                            Formato: <code style="color:var(--p-orange-lt);">acción-módulo</code> (ej: view-contracts, edit-users)
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="bi bi-folder-fill"></i>
                            Módulo
                        </label>
                        <input
                            type="text"
                            name="module"
                            class="form-control"
                            placeholder="Ej: contracts, users, roles..."
                        >
                        <div class="p-hint">
                            <i class="bi bi-info-circle-fill"></i>
                            Categoría a la que pertenece el permiso
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="p-btn p-btn-ghost" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="p-btn p-btn-danger">
                        <i class="bi bi-shield-fill-check"></i> Crear Permiso
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Formulario oculto DELETE --}}
<form id="deletePermForm" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>
@endsection


@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
/* ─────────────────────────────────────────
   TOGGLE MÓDULO (expandir/colapsar)
───────────────────────────────────────── */
function toggleModule(header) {
    const body   = header.nextElementSibling;
    const toggle = header.querySelector('.p-module-toggle');
    body.classList.toggle('collapsed');
    toggle.classList.toggle('collapsed');
}

/* ─────────────────────────────────────────
   FILTRAR PERMISOS
───────────────────────────────────────── */
function filterPermissions() {
    const searchTerm = document.getElementById('searchPerms').value.toLowerCase().trim();
    const filterModule = document.getElementById('filterModule').value;
    const cards = document.querySelectorAll('.p-module-card');

    let totalVisible = 0;

    cards.forEach(card => {
        const module = card.dataset.module;
        const items = card.querySelectorAll('.p-perm-item');
        let visibleCount = 0;

        items.forEach(item => {
            const name = item.dataset.name;
            const matchSearch = !searchTerm || name.includes(searchTerm);
            const matchModule = !filterModule || module === filterModule;

            if (matchSearch && matchModule) {
                item.style.display = 'flex';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });

        if (visibleCount === 0 && (searchTerm || filterModule)) {
            card.style.display = 'none';
        } else {
            card.style.display = 'block';
        }
        totalVisible += visibleCount;
    });

    const el = document.getElementById('filterCountNum');
    if (el) el.textContent = totalVisible;
}

/* ─────────────────────────────────────────
   ELIMINAR PERMISO (SweetAlert2)
───────────────────────────────────────── */
function deletePermission(id, name) {
    Swal.fire({
        title: 'Eliminar Permiso',
        html: `
            <div style="text-align:left;">
                <p style="color:#64748b; margin-bottom:14px;">
                    Estás a punto de eliminar el permiso:
                </p>
                <div style="
                    background: rgba(239,68,68,0.06);
                    border: 1px solid rgba(239,68,68,0.22);
                    border-radius: 10px;
                    padding: 12px 16px;
                    display: flex; align-items: center; gap: 12px;
                    margin-bottom: 16px;
                ">
                    <div style="
                        width:40px; height:40px; border-radius:8px;
                        background: linear-gradient(135deg,#f87171,#dc2626);
                        display:flex; align-items:center; justify-content:center;
                        color:white; font-size:1.1rem;
                    "><i class="bi bi-key-fill"></i></div>
                    <div style="flex:1;">
                        <strong style="color:#1e293b; display:block;">${name}</strong>
                        <small style="color:#64748b; font-family:monospace;">${name}</small>
                    </div>
                </div>
                <div style="
                    background: rgba(239,68,68,0.06);
                    border: 1px solid rgba(239,68,68,0.22);
                    border-radius: 8px; padding: 10px 14px;
                    color: #dc2626; font-size: 0.84rem;
                    display: flex; align-items: center; gap: 8px;
                ">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Esta acción es <strong>irreversible</strong>. Los usuarios con este permiso perderán el acceso.</span>
                </div>
            </div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash3"></i>&nbsp; Eliminar definitivamente',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' },
        showLoaderOnConfirm: true,
        preConfirm: () => new Promise(resolve => {
            setTimeout(() => {
                const form = document.getElementById('deletePermForm');
                form.action = `/admin/permisos/${id}`;
                if (window.AppActionLoader) {
                    window.AppActionLoader.showForForm(form);
                }
                form.submit();
                resolve();
            }, 600);
        }),
        allowOutsideClick: () => !Swal.isLoading()
    });
}

/* ─────────────────────────────────────────
   EXPORTAR PERMISOS A CSV
───────────────────────────────────────── */
function exportPermissions() {
    const items = document.querySelectorAll('.p-perm-item');
    let csv = 'Módulo,Nombre,Slug\n';
    let count = 0;

    items.forEach(item => {
        if (item.style.display === 'none') return;
        const module = item.dataset.module || '';
        const name   = item.querySelector('.p-perm-name')?.textContent.trim() || '';
        const slug   = item.querySelector('.p-perm-slug')?.textContent.trim() || '';
        csv += [module, name, slug].map(v => `"${v.replace(/"/g, '""')}"`).join(',') + '\n';
        count++;
    });

    if (count === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Sin permisos visibles',
            text: 'No hay permisos para exportar con los filtros actuales.',
            confirmButtonColor: '#ef4444',
            customClass: { popup: 'rounded-4' }
        });
        return;
    }

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `permisos_${new Date().toISOString().slice(0,10)}.csv`;
    link.click();

    Swal.fire({
        icon: 'success',
        title: '¡Exportación exitosa!',
        text: `Se exportaron ${count} permisos.`,
        confirmButtonColor: '#10b981',
        customClass: { popup: 'rounded-4' },
        timer: 2500,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

/* ─────────────────────────────────────────
   DOBLE-CLICK PARA EXPANDIR/COLAPSAR TODOS
───────────────────────────────────────── */
document.querySelectorAll('.p-module-header').forEach(header => {
    header.addEventListener('dblclick', function(e) {
        e.preventDefault();
        const allBodies  = document.querySelectorAll('.p-module-body');
        const allToggles = document.querySelectorAll('.p-module-toggle');
        const isCollapsed = this.nextElementSibling.classList.contains('collapsed');

        allBodies.forEach(body => body.classList.toggle('collapsed', !isCollapsed));
        allToggles.forEach(toggle => toggle.classList.toggle('collapsed', !isCollapsed));
    });
});

/* ─────────────────────────────────────────
   ALERTAS DE SESIÓN (SweetAlert2)
───────────────────────────────────────── */
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
        html: @json(session('success')),
        confirmButtonColor: '#10b981',
        customClass: { popup: 'rounded-4' },
        timer: 3500,
        timerProgressBar: true,
        showConfirmButton: false
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error',
        html: @json(session('error')),
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
@endif

@if($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Errores de validación',
        html: `<ul style="text-align:left;color:#64748b;margin:0;padding-left:1.2rem;">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>`,
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
@endif
</script>
@endsection