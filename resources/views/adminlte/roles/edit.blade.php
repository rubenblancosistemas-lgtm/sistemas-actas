@extends('adminlte::page')

@section('title', 'Editar Rol - ' . ucfirst($role->name))

@section('css')
<style>
    :root {
        --cyber-dark: #0a0e27;
        --cyber-blue: #00d4ff;
        --cyber-green: #10b981;
        --cyber-purple: #7c3aed;
        --cyber-red: #ef4444;
        --cyber-orange: #f59e0b;
        --glass-bg: rgba(15, 23, 42, 0.85);
        --glass-border: rgba(0, 212, 255, 0.2);
        --text-primary: #f8fafc;
        --text-secondary: #94a3b8;
    }

    .cyber-bg {
        background: linear-gradient(135deg, var(--cyber-dark) 0%, #1e1b4b 50%, #0f172a 100%);
        position: relative;
        overflow: hidden;
    }

    .cyber-bg::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('{{ asset('imagenes/IMG_SEGURIDAD_CREATE.webp') }}') center/cover no-repeat;
        opacity: 0.15;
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
        width: 2px; height: 2px;
        background: var(--cyber-orange);
        border-radius: 50%;
        animation: float-particle 15s infinite linear;
        opacity: 0.5;
    }

    .particle:nth-child(1) { left: 15%; animation-delay: 0s; animation-duration: 20s; }
    .particle:nth-child(2) { left: 35%; animation-delay: 2s; animation-duration: 18s; }
    .particle:nth-child(3) { left: 55%; animation-delay: 4s; animation-duration: 22s; }
    .particle:nth-child(4) { left: 75%; animation-delay: 1s; animation-duration: 19s; }
    .particle:nth-child(5) { left: 85%; animation-delay: 3s; animation-duration: 21s; }

    @keyframes float-particle {
        0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
        10% { opacity: 0.8; }
        90% { opacity: 0.8; }
        100% { transform: translateY(-100vh) rotate(720deg); opacity: 0; }
    }

    .cyber-content {
        position: relative;
        z-index: 2;
        padding: 15px 20px;
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Compacto */
    .cyber-header {
        text-align: center;
        margin-bottom: 20px;
        padding: 15px 20px;
        background: rgba(245, 158, 11, 0.05);
        border: 1px solid rgba(245, 158, 11, 0.15);
        border-radius: 12px;
        backdrop-filter: blur(10px);
    }

    .cyber-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--cyber-orange), var(--cyber-purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .cyber-header h1 i {
        -webkit-text-fill-color: var(--cyber-orange);
        filter: drop-shadow(0 0 8px rgba(245, 158, 11, 0.5));
    }

    .cyber-header p {
        color: var(--text-secondary);
        font-size: 0.85rem;
        margin: 5px 0 0 0;
    }

    .cyber-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(245, 158, 11, 0.1);
        border: 1px solid rgba(245, 158, 11, 0.3);
        padding: 4px 14px;
        border-radius: 20px;
        color: var(--cyber-orange);
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 10px;
    }

    /* Cards Compactas */
    .cyber-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
    }

    .cyber-card:hover {
        border-color: rgba(0, 212, 255, 0.3);
        box-shadow: 0 0 15px rgba(0, 212, 255, 0.15);
    }

    .cyber-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .cyber-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        color: white;
    }

    .cyber-icon.blue { background: linear-gradient(135deg, #0ea5e9, #0284c7); box-shadow: 0 0 12px rgba(14, 165, 233, 0.3); }
    .cyber-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 0 12px rgba(245, 158, 11, 0.3); }
    .cyber-icon.green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 0 12px rgba(16, 185, 129, 0.3); }

    .cyber-card-title h3 {
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
    }

    .cyber-card-title p {
        color: var(--text-secondary);
        font-size: 0.75rem;
        margin: 2px 0 0 0;
    }

    /* Input Compacto */
    .cyber-input {
        width: 100%;
        padding: 10px 14px;
        background: rgba(15, 23, 42, 0.6);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: var(--text-primary);
        font-size: 0.9rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .cyber-input:focus {
        border-color: var(--cyber-orange);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }

    .cyber-label {
        display: flex;
        align-items: center;
        gap: 6px;
        color: var(--text-secondary);
        font-size: 0.8rem;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .cyber-label i { color: var(--cyber-orange); font-size: 0.75rem; }

    .cyber-hint {
        display: flex;
        align-items: center;
        gap: 5px;
        color: var(--text-secondary);
        font-size: 0.7rem;
        margin-top: 5px;
    }

    .cyber-hint i { color: var(--cyber-orange); }

    .security-level {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        margin-top: 8px;
    }

    .security-level.low { background: rgba(239, 68, 68, 0.15); color: #fca5a5; }
    .security-level.medium { background: rgba(245, 158, 11, 0.15); color: #fcd34d; }
    .security-level.high { background: rgba(16, 185, 129, 0.15); color: #6ee7b7; }

    /* Progress Compacto */
    .progress-bar-cyber {
        height: 6px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 3px;
        overflow: hidden;
        margin: 8px 0;
    }

    .progress-fill-cyber {
        height: 100%;
        background: linear-gradient(90deg, var(--cyber-orange), var(--cyber-green));
        border-radius: 3px;
        transition: width 0.4s ease;
    }

    /* Grid de Permisos Compacto */
    .permissions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 12px;
    }

    .permission-card {
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.2s ease;
    }

    .permission-card:hover {
        border-color: rgba(245, 158, 11, 0.25);
        transform: translateY(-1px);
    }

    .permission-card-header {
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        background: rgba(245, 158, 11, 0.03);
    }

    .permission-card-header i {
        font-size: 0.9rem;
    }

    .permission-card-header.view i { color: #3b82f6; }
    .permission-card-header.create i { color: #10b981; }
    .permission-card-header.edit i { color: #f59e0b; }
    .permission-card-header.delete i { color: #ef4444; }
    .permission-card-header.print i { color: #8b5cf6; }
    .permission-card-header.export i { color: #06b6d4; }

    .permission-card-header h4 {
        flex: 1;
        color: var(--text-primary);
        font-size: 0.8rem;
        font-weight: 600;
        margin: 0;
    }

    .permission-card-header .check-all {
        width: 16px;
        height: 16px;
        accent-color: var(--cyber-orange);
        cursor: pointer;
    }

    .permission-card-body {
        padding: 6px 12px 10px;
    }

    .permission-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 0;
        cursor: pointer;
    }

    .permission-item input[type="checkbox"] {
        width: 15px;
        height: 15px;
        accent-color: var(--cyber-orange);
        cursor: pointer;
    }

    .permission-item label {
        color: var(--text-secondary);
        font-size: 0.75rem;
        cursor: pointer;
    }

    .permission-item input[type="checkbox"]:checked + label {
        color: var(--cyber-orange);
        font-weight: 500;
    }

    /* Rol Actual Badge */
    .current-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.2), rgba(124, 58, 237, 0.2));
        border: 1px solid rgba(245, 158, 11, 0.4);
        padding: 6px 16px;
        border-radius: 20px;
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Botones Compactos */
    .cyber-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 15px;
    }

    .cyber-btn {
        padding: 10px 24px;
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

    .cyber-btn-warning {
        background: linear-gradient(135deg, var(--cyber-orange), #d97706);
        color: white;
        box-shadow: 0 2px 10px rgba(245, 158, 11, 0.3);
    }

    .cyber-btn-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.5);
    }

    .cyber-btn-danger {
        background: linear-gradient(135deg, var(--cyber-red), #dc2626);
        color: white;
        box-shadow: 0 2px 10px rgba(239, 68, 68, 0.3);
    }

    .cyber-btn-danger:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.5);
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

    @media (max-width: 768px) {
        .permissions-grid {
            grid-template-columns: 1fr 1fr;
        }
        
        .cyber-actions {
            flex-direction: column;
        }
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
        </div>

        <div class="cyber-content">
            <!-- Header Compacto -->
            <div class="cyber-header">
                <div class="cyber-badge">
                    <i class="fas fa-shield-halved"></i> EDICIÓN DE ROL
                </div>
                <h1>
                    <i class="fas fa-user-pen"></i>
                    Editar Rol: {{ ucfirst($role->name) }}
                </h1>
                <p>Modifique los permisos de acceso para este rol del sistema</p>
            </div>

            <form action="{{ route('admin.roles.update', $role) }}" method="POST" id="roleForm">
                @csrf
                @method('PUT')
                
                <div class="row g-3 mb-3">
                    <!-- Info del Rol (Mitad izquierda) -->
                    <div class="col-md-5">
                        <div class="cyber-card h-100">
                            <div class="cyber-card-header">
                                <div class="cyber-icon blue"><i class="fas fa-id-card"></i></div>
                                <div class="cyber-card-title">
                                    <h3>Información del Rol</h3>
                                    <p>Modificar datos del rol</p>
                                </div>
                            </div>
                            <div class="cyber-input-group">
                                <label class="cyber-label" for="name">
                                    <i class="fas fa-tag"></i> Nombre del Rol <span style="color: var(--cyber-red);">*</span>
                                </label>
                                <input type="text" name="name" id="name" class="cyber-input @error('name') is-invalid @enderror" 
                                       placeholder="Ej: Administrador..." value="{{ old('name', $role->name) }}" required>
                                @error('name')<div class="invalid-feedback" style="display:block;font-size:0.7rem;color:var(--cyber-red);">{{ $message }}</div>@enderror
                                <div class="cyber-hint"><i class="fas fa-info-circle"></i> Nombre único para el rol</div>
                                
                                <div class="current-role-badge mt-3">
                                    <i class="fas fa-crown" style="color: var(--cyber-orange);"></i>
                                    Rol actual: <strong>{{ ucfirst($role->name) }}</strong>
                                </div>
                                
                                <div class="security-level {{ $role->permissions->count() > 10 ? 'high' : ($role->permissions->count() > 4 ? 'medium' : 'low') }}" id="securityLevel">
                                    <i class="fas fa-shield-{{ $role->permissions->count() > 10 ? 'check' : 'halved' }}"></i> 
                                    <span>Nivel: {{ $role->permissions->count() > 10 ? 'Alto' : ($role->permissions->count() > 4 ? 'Medio' : 'Bajo') }} ({{ $role->permissions->count() }} permisos)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Progreso (Mitad derecha) -->
                    <div class="col-md-7">
                        <div class="cyber-card h-100">
                            <div class="cyber-card-header">
                                <div class="cyber-icon orange"><i class="fas fa-chart-pie"></i></div>
                                <div class="cyber-card-title">
                                    <h3>Progreso de Asignación</h3>
                                    <p>Resumen de permisos actuales</p>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="cyber-hint" style="margin:0;"><i class="fas fa-key"></i> Permisos Asignados</span>
                                <span class="progress-count" id="progressCount" style="color:var(--cyber-orange);font-weight:700;font-size:1.1rem;">0/0</span>
                            </div>
                            <div class="progress-bar-cyber">
                                <div class="progress-fill-cyber" id="progressFill" style="width: 0%;"></div>
                            </div>
                            <div class="cyber-hint mt-2">
                                <i class="fas fa-lightbulb"></i> Click en el nombre del módulo para seleccionar todos
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Permisos (Fila completa) -->
                <div class="cyber-card mb-3">
                    <div class="cyber-card-header">
                        <div class="cyber-icon green"><i class="fas fa-lock-open"></i></div>
                        <div class="cyber-card-title">
                            <h3>Asignar Permisos</h3>
                            <p>Modificar permisos por módulo</p>
                        </div>
                        <div class="cyber-badge" style="margin-left:auto;"><i class="fas fa-fingerprint"></i> CONFIGURACIÓN DE ACCESO</div>
                    </div>
                    <div class="permissions-grid">
                        @foreach($permissions as $module => $modulePermissions)
                        <div class="permission-card" data-module="{{ $module }}">
                            <div class="permission-card-header {{ $module }}">
                                <i class="fas fa-folder"></i>
                                <h4>{{ ucfirst($module) }}</h4>
                                <input type="checkbox" class="check-all" data-module="{{ $module }}" title="Seleccionar todos">
                            </div>
                            <div class="permission-card-body">
                                @foreach($modulePermissions as $permission)
                                <div class="permission-item">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                           id="perm_{{ $permission->id }}" class="permission-checkbox"
                                           data-module="{{ $module }}"
                                           {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label for="perm_{{ $permission->id }}">
                                        {{ ucwords(str_replace('-', ' ', str_replace($module . '-', '', $permission->name))) }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Botones -->
                <div class="cyber-actions">
                    <a href="{{ route('admin.roles.index') }}" class="cyber-btn cyber-btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                    <button type="submit" class="cyber-btn cyber-btn-warning">
                        <i class="fas fa-shield-check"></i> Actualizar Rol
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('roleForm');
    const checkboxes = document.querySelectorAll('.permission-checkbox');
    const checkAllBoxes = document.querySelectorAll('.check-all');
    const progressFill = document.getElementById('progressFill');
    const progressCount = document.getElementById('progressCount');
    const securityLevel = document.getElementById('securityLevel');
    const totalPermissions = checkboxes.length;

    function updateProgress() {
        const checked = document.querySelectorAll('.permission-checkbox:checked').length;
        const percentage = totalPermissions > 0 ? (checked / totalPermissions) * 100 : 0;
        
        progressFill.style.width = percentage + '%';
        progressCount.textContent = `${checked}/${totalPermissions}`;
        
        if (percentage === 0) {
            securityLevel.className = 'security-level low';
            securityLevel.innerHTML = '<i class="fas fa-shield-halved"></i> <span>Nivel: Bajo (0)</span>';
        } else if (percentage < 40) {
            securityLevel.className = 'security-level medium';
            securityLevel.innerHTML = '<i class="fas fa-shield-halved"></i> <span>Nivel: Medio (' + checked + ')</span>';
        } else {
            securityLevel.className = 'security-level high';
            securityLevel.innerHTML = '<i class="fas fa-shield-check"></i> <span>Nivel: Alto (' + checked + ')</span>';
        }
        
        checkAllBoxes.forEach(box => {
            const module = box.dataset.module;
            const moduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
            box.checked = moduleCheckboxes.length > 0 && Array.from(moduleCheckboxes).every(cb => cb.checked);
        });
    }

    checkAllBoxes.forEach(box => {
        box.addEventListener('change', function() {
            const module = this.dataset.module;
            document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`).forEach(cb => cb.checked = this.checked);
            updateProgress();
        });
    });

    document.querySelectorAll('.permission-card-header').forEach(header => {
        header.addEventListener('click', function(e) {
            if (e.target.classList.contains('check-all')) return;
            const card = this.closest('.permission-card');
            const module = card.dataset.module;
            const moduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
            const allChecked = Array.from(moduleCheckboxes).every(cb => cb.checked);
            moduleCheckboxes.forEach(cb => cb.checked = !allChecked);
            updateProgress();
        });
    });

    checkboxes.forEach(cb => cb.addEventListener('change', updateProgress));
    
    // Inicializar con los valores actuales
    updateProgress();

    form.addEventListener('submit', function(e) {
        if (document.querySelectorAll('.permission-checkbox:checked').length === 0) {
            e.preventDefault();
            if (!confirm('⚠️ Sin permisos. ¿Continuar?')) return;
            if (window.AppActionLoader) {
                window.AppActionLoader.showForForm(form);
            }
            form.submit();
        }
    });
});
</script>
@stop
