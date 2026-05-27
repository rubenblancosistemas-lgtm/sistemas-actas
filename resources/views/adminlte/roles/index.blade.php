@extends('adminlte::page')

@section('title', 'Gestión de Roles - Seguridad')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
        background: url('{{ asset('imagenes/IMG_ROLES.avif') }}') center/cover no-repeat;
        opacity: 0.12;
        z-index: 0;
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

    .cyber-btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-secondary);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .cyber-btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        color: var(--text-primary);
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
    }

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

    .search-cyber {
        position: relative;
    }

    .search-cyber input {
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 8px 14px 8px 35px;
        color: var(--text-primary);
        font-size: 0.85rem;
        outline: none;
        width: 220px;
        transition: all 0.3s ease;
    }

    .search-cyber input:focus {
        border-color: var(--cyber-blue);
        box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.1);
    }

    .search-cyber i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-secondary);
        font-size: 0.8rem;
    }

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

    .role-name {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .role-avatar {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        color: white;
    }

    .role-avatar.admin { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .role-avatar.archivista { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .role-avatar.operador { background: linear-gradient(135deg, #10b981, #059669); }
    .role-avatar.visualizador { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .role-avatar.default { background: linear-gradient(135deg, #64748b, #475569); }

    .role-info strong {
        display: block;
        font-size: 0.9rem;
    }

    .role-info small {
        color: var(--text-secondary);
        font-size: 0.7rem;
    }

    .perm-count {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .perm-count.high { background: rgba(16, 185, 129, 0.15); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.3); }
    .perm-count.medium { background: rgba(245, 158, 11, 0.15); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.3); }
    .perm-count.low { background: rgba(100, 116, 139, 0.15); color: #94a3b8; border: 1px solid rgba(100, 116, 139, 0.3); }

    .user-count {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: var(--text-secondary);
        font-size: 0.8rem;
    }

    .user-count i { color: var(--cyber-blue); }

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

    .action-btn.view {
        background: rgba(0, 212, 255, 0.15);
        color: var(--cyber-blue);
        border: 1px solid rgba(0, 212, 255, 0.3);
    }

    .action-btn.view:hover {
        background: rgba(0, 212, 255, 0.3);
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

    /* Alertas SweetAlert2 Custom */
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

    .swal2-popup.cyber-swal .swal2-success {
        border-color: var(--cyber-green) !important;
    }

    .swal2-popup.cyber-swal .swal2-success .swal2-success-ring {
        border-color: rgba(16, 185, 129, 0.3) !important;
    }

    .swal2-popup.cyber-swal .swal2-success .swal2-success-line-tip,
    .swal2-popup.cyber-swal .swal2-success .swal2-success-line-long {
        background-color: var(--cyber-green) !important;
    }

    .swal2-popup.cyber-swal .swal2-warning {
        border-color: var(--cyber-orange) !important;
    }

    .swal2-popup.cyber-swal .swal2-error {
        border-color: var(--cyber-red) !important;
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
        
        .cyber-table {
            font-size: 0.8rem;
        }
        
        .cyber-table thead th,
        .cyber-table tbody td {
            padding: 8px 10px;
        }
    }
</style>
@stop

@section('content')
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
                        <i class="fas fa-shield-halved"></i> PANEL DE SEGURIDAD
                    </div>
                    <h1>
                        <i class="fas fa-user-shield"></i>
                        Gestión de Roles
                    </h1>
                    <p>Administra los roles y niveles de acceso del sistema UACGAMEA</p>
                </div>
                <a href="{{ route('admin.roles.create') }}" class="cyber-btn cyber-btn-primary">
                    <i class="fas fa-plus-circle"></i> Nuevo Rol
                </a>
            </div>

            <!-- Stats -->
            <div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $roles->count() }}</h3>
                        <p>Total Roles</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-key"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ \Spatie\Permission\Models\Permission::count() }}</h3>
                        <p>Total Permisos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ \App\Models\User::where('estado', 'activo')->count() }}</h3>
                        <p>Usuarios Activos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-shield-check"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $roles->sum(fn($r) => $r->permissions->count()) }}</h3>
                        <p>Permisos Asignados</p>
                    </div>
                </div>
            </div>

            <!-- Tabla -->
            <div class="cyber-table-card">
                <div class="cyber-table-header">
                    <h3>
                        <i class="fas fa-list"></i>
                        Roles Registrados
                    </h3>
                    <div class="search-cyber">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Buscar rol..." onkeyup="filterTable()">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="cyber-table" id="rolesTable">
                        <thead>
                            <tr>
                                <th>Rol</th>
                                <th>Permisos</th>
                                <th>Usuarios</th>
                                <th>Creado</th>
                                <th style="width: 140px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($roles as $role)
                            <tr>
                                <td>
                                    <div class="role-name">
                                        <div class="role-avatar {{ strtolower($role->name) }}">
                                            {{ strtoupper(substr($role->name, 0, 2)) }}
                                        </div>
                                        <div class="role-info">
                                            <strong>{{ ucfirst($role->name) }}</strong>
                                            <small>ID: #{{ $role->id }} • {{ $role->guard_name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php
                                        $count = $role->permissions->count();
                                        $level = $count > 10 ? 'high' : ($count > 4 ? 'medium' : 'low');
                                    @endphp
                                    <span class="perm-count {{ $level }}">
                                        <i class="fas fa-key"></i>
                                        {{ $count }} permisos
                                    </span>
                                </td>
                                <td>
                                    <span class="user-count">
                                        <i class="fas fa-user"></i>
                                        {{ $role->users->count() }} usuarios
                                    </span>
                                </td>
                                <td>
                                    <div class="date-cell">
                                        {{ $role->created_at->format('d/m/Y') }}
                                        <small>{{ $role->created_at->diffForHumans() }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.roles.edit', $role) }}" class="action-btn edit" title="Editar" onclick="showEditAlert('{{ ucfirst($role->name) }}')">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="action-btn delete" title="Eliminar" onclick="confirmDeleteRole({{ $role->id }}, '{{ ucfirst($role->name) }}', {{ $role->users->count() }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <h4>No hay roles registrados</h4>
                                        <p>Crea el primer rol para comenzar a gestionar los permisos del sistema</p>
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
    <form id="deleteRoleForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Búsqueda en tabla
    function filterTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const table = document.getElementById('rolesTable');
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            let found = false;
            
            for (let j = 0; j < cells.length; j++) {
                if (cells[j].textContent.toLowerCase().includes(input)) {
                    found = true;
                    break;
                }
            }
            
            rows[i].style.display = found ? '' : 'none';
        }
    }

    // Confirmar eliminación de rol con SweetAlert2
    function confirmDeleteRole(id, name, userCount) {
        let warningText = `¿Está seguro de eliminar el rol <strong>"${name}"</strong>?`;
        
        if (userCount > 0) {
            warningText += `<br><br><div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); padding: 10px; border-radius: 8px; margin-top: 10px;">
                <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i> 
                <strong style="color: #ef4444;">¡Atención!</strong> Este rol tiene <strong>${userCount} usuario(s)</strong> asignado(s). 
                Al eliminarlo, los usuarios perderán estos permisos.
            </div>`;
        }

        Swal.fire({
            title: '🗑️ Eliminar Rol',
            html: warningText,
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
                popup: 'cyber-swal',
                confirmButton: 'cyber-swal-confirm',
                cancelButton: 'cyber-swal-cancel'
            },
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return new Promise((resolve) => {
                    setTimeout(() => {
                        const form = document.getElementById('deleteRoleForm');
                        form.action = `/admin/roles/${id}`;
                        form.submit();
                        resolve();
                    }, 500);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        });
    }

    // Alerta al editar rol
    function showEditAlert(roleName) {
        // Opcional: Mostrar toast al hacer clic en editar
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            background: 'rgba(10, 14, 39, 0.95)',
            color: '#f8fafc',
            customClass: {
                popup: 'cyber-swal'
            }
        });

        Toast.fire({
            icon: 'info',
            title: `Editando rol: ${roleName}`
        });
    }

    // Mostrar SweetAlert2 si hay mensajes de sesión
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