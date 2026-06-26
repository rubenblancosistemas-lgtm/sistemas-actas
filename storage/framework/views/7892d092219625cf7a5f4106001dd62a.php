

<?php $__env->startSection('title', 'Configuración del Sistema'); ?>

<?php $__env->startSection('css'); ?>
<style>
    .settings-page {
        min-height: calc(100vh - 100px);
        background: linear-gradient(135deg, rgba(29, 78, 216, 0.05) 0%, rgba(59, 130, 246, 0.05) 100%);
        background-image: url('<?php echo e(asset("imagenes/USUARIOS/USUARIOS.png")); ?>');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        padding: 40px 20px;
    }

    .settings-page::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(8px);
        z-index: 0;
    }

    .settings-container {
        position: relative;
        z-index: 1;
        max-width: 1000px;
        margin: 0 auto;
    }

    /* Header */
    .settings-header {
        background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
        border-radius: 20px;
        padding: 40px 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(29, 78, 216, 0.2);
        position: relative;
        overflow: hidden;
        animation: slideDown 0.5s ease;
    }

    .settings-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 15s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }

    .settings-header-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .settings-title-group h2 {
        color: white;
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 8px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .settings-title-group p {
        color: rgba(255, 255, 255, 0.9);
        margin: 0;
        font-size: 0.95rem;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-2px);
        color: white;
    }

    /* Cards */
    .settings-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
        overflow: hidden;
        border: none;
        animation: slideUp 0.5s ease;
        transition: all 0.3s ease;
    }

    .settings-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .settings-card-header {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 24px 28px;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .settings-card-header h5 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .settings-card-header i {
        font-size: 1.5rem;
        color: #3b82f6;
    }

    .settings-card-body {
        padding: 28px;
    }

    
    .setting-item {
        padding: 24px;
        background: #f8fafc;
        border-radius: 12px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        border-left: 4px solid transparent;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .setting-item:hover {
        background: rgba(59, 130, 246, 0.05);
        border-left-color: #3b82f6;
        transform: translateX(5px);
    }

    .setting-item:last-child {
        margin-bottom: 0;
    }

    .setting-info {
        flex: 1;
    }

    .setting-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 1rem;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .setting-description {
        font-size: 0.88rem;
        color: #64748b;
        line-height: 1.5;
    }

    /* Toggle Switch */
    .toggle-switch {
        position: relative;
        display: inline-block;
        width: 60px;
        height: 34px;
        flex-shrink: 0;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #e2e8f0;
        transition: 0.4s;
        border-radius: 34px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 26px;
        width: 26px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    input:checked + .toggle-slider {
        background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
    }

    input:checked + .toggle-slider:before {
        transform: translateX(26px);
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .stat-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        border-color: #3b82f6;
    }

    .stat-info h6 {
        margin: 0 0 8px 0;
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 600;
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: #1e293b;
        line-height: 1;
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        flex-shrink: 0;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: white;
    }

    .stat-icon.purple {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
        color: white;
    }

    .stat-icon.gold {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
    }

    /* Tips Section */
    .tips-card {
        background: linear-gradient(135deg, rgba(245,158,11,0.1) 0%, rgba(251,191,36,0.1) 100%);
        border: 2px solid rgba(245,158,11,0.2);
        border-radius: 16px;
        padding: 28px;
    }

    .tips-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 2px solid rgba(245,158,11,0.2);
    }

    .tips-header h5 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .tips-header i {
        font-size: 1.5rem;
        color: #f59e0b;
    }

    .tip-item {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 16px;
        display: flex;
        gap: 16px;
        transition: all 0.3s ease;
    }

    .tip-item:hover {
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .tip-item:last-child {
        margin-bottom: 0;
    }

    .tip-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .tip-content h6 {
        margin: 0 0 6px 0;
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
    }

    .tip-content p {
        margin: 0;
        font-size: 0.85rem;
        color: #64748b;
        line-height: 1.5;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .settings-page {
            padding: 20px 10px;
        }

        .settings-header {
            padding: 30px 20px;
        }

        .settings-header-content {
            flex-direction: column;
            text-align: center;
        }

        .settings-title-group h2 {
            font-size: 1.5rem;
            justify-content: center;
        }

        .settings-card-body {
            padding: 20px;
        }

        .setting-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .tips-card {
            padding: 20px;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<div class="settings-page">
    <div class="settings-container">
        
        <div class="settings-header">
            <div class="settings-header-content">
                <div class="settings-title-group">
                    <h2>
                        <i class="bi bi-gear-fill"></i>
                        Configuración del Sistema
                    </h2>
                    <p>Personaliza las opciones de tu aplicación según tus preferencias</p>
                </div>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn-back">
                    <i class="bi bi-arrow-left"></i>
                    PRINCIPAL 
                </a>
            </div>
        </div>

        <div class="row">
            
            <div class="col-lg-8">
                
                
                <div class="settings-card">
                    <div class="settings-card-header">
                        <h5>
                            <i class="bi bi-palette-fill"></i>
                            Tema de la Aplicación
                        </h5>
                    </div>
                    <div class="settings-card-body">
                        
                        <div class="setting-item" onclick="toggleDarkModeFromConfig()">
                            <div class="setting-info">
                                <div class="setting-title">
                                    <i class="bi bi-moon-stars" style="color: #3b82f6;"></i>
                                    Modo Oscuro
                                </div>
                                <div class="setting-description">
                                    Activa el tema oscuro para una mejor experiencia visual en ambientes con baja iluminación. Reduce la fatiga visual.
                                </div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="darkModeToggle">
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="setting-item" onclick="toggleSystemTheme()">
                            <div class="setting-info">
                                <div class="setting-title">
                                    <i class="bi bi-display" style="color: #8b5cf6;"></i>
                                    Seguir Preferencia del Sistema
                                </div>
                                <div class="setting-description">
                                    La aplicación se adaptará automáticamente a la configuración de tema de tu dispositivo.
                                </div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="systemThemeToggle" checked>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                
                <div class="settings-card">
                    <div class="settings-card-header">
                        <h5>
                            <i class="bi bi-info-circle-fill"></i>
                            Información del Sistema
                        </h5>
                    </div>
                    <div class="settings-card-body">
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-info">
                                    <h6>Versión del Sistema</h6>
                                    <div class="stat-value" style="color: #3b82f6;">v1.0.0.RB</div>
                                </div>
                                <div class="stat-icon blue">
                                    <i class="bi bi-box"></i>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-info">
                                    <h6>Última Actualización</h6>
                                    <div class="stat-value" style="color: #22c55e; font-size: 1.2rem;"><?php echo e(date('d/m/Y')); ?></div>
                                </div>
                                <div class="stat-icon green">
                                    <i class="bi bi-calendar-check"></i>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-info">
                                    <h6>Usuarios Activos</h6>
                                    <div class="stat-value" style="color: #22c55e;">
                                        <?php echo e(\App\Models\User::where('estado', 'Activo')->orWhere('estado', 'active')->count()); ?>

                                    </div>
                                </div>
                                <div class="stat-icon green">
                                    <i class="bi bi-people-fill"></i>
                                </div>
                            </div>

                            <div class="stat-card">
                                <div class="stat-info">
                                    <h6>Total de Usuarios</h6>
                                    <div class="stat-value" style="color: #8b5cf6;">
                                        <?php echo e(\App\Models\User::count()); ?>

                                    </div>
                                </div>
                                <div class="stat-icon purple">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="settings-card">
                    <div class="settings-card-header">
                        <h5>
                            <i class="bi bi-lightning-fill"></i>
                            Acciones Rápidas
                        </h5>
                    </div>
                    <div class="settings-card-body">
                        <div class="stats-grid">
                            <div class="stat-card" onclick="location.href='<?php echo e(route('profile.edit')); ?>'" style="cursor: pointer;">
                                <div class="stat-info">
                                    <h6>Mi Perfil</h6>
                                    <div style="font-size: 0.85rem; color: #64748b;">Editar información</div>
                                </div>
                                <div class="stat-icon blue">
                                    <i class="bi bi-person-circle"></i>
                                </div>
                            </div>

                            <div class="stat-card" onclick="openAvatarModal()" style="cursor: pointer;">
                                <div class="stat-info">
                                    <h6>Cambiar Avatar</h6>
                                    <div style="font-size: 0.85rem; color: #64748b;">Actualizar foto</div>
                                </div>
                                <div class="stat-icon gold">
                                    <i class="bi bi-camera"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Tips -->
            <div class="col-lg-4">
                <div class="tips-card">
                    <div class="tips-header">
                        <h5>
                            <i class="bi bi-lightbulb-fill"></i>
                            Consejos y Ayuda
                        </h5>
                    </div>
                    
                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="bi bi-moon"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Modo Oscuro</h6>
                            <p>Ideal para trabajar en ambientes oscuros o durante la noche. Reduce significativamente la fatiga visual.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="bi bi-cloud-sync"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Sincronización</h6>
                            <p>Tus preferencias se guardan automáticamente en el navegador y se mantienen entre sesiones.</p>
                        </div>
                    </div>
                    
                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="bi bi-keyboard"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Atajo Rápido</h6>
                            <p>Puedes cambiar el tema rápidamente desde el botón en la esquina superior derecha de la pantalla.</p>
                        </div>
                    </div>

                    <div class="tip-item">
                        <div class="tip-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <div class="tip-content">
                            <h6>Seguridad</h6>
                            <p>Tu configuración es privada y solo visible para tu cuenta de usuario.</p>
                        </div>
                    </div>
                </div>

                <!-- System Status -->
                <div class="settings-card" style="margin-top: 25px;">
                    <div class="settings-card-header" style="background: linear-gradient(135deg, rgba(34,197,94,0.1) 0%, rgba(16,185,129,0.1) 100%);">
                        <h5>
                            <i class="bi bi-check-circle-fill" style="color: #22c55e;"></i>
                            Estado del Sistema
                        </h5>
                    </div>
                    <div class="settings-card-body">
                        <div style="padding: 16px; background: rgba(34,197,94,0.1); border-radius: 10px; display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                            <div style="width: 12px; height: 12px; background: #22c55e; border-radius: 50%; animation: pulse 2s infinite;"></div>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #1e293b; font-size: 0.95rem;">Sistema Operativo</div>
                                <div style="font-size: 0.8rem; color: #64748b;">Todos los servicios funcionando</div>
                            </div>
                        </div>
                        <div style="padding: 16px; background: rgba(59,130,246,0.1); border-radius: 10px; display: flex; align-items: center; gap: 12px;">
                            <i class="bi bi-server" style="font-size: 1.5rem; color: #3b82f6;"></i>
                            <div style="flex: 1;">
                                <div style="font-weight: 600; color: #1e293b; font-size: 0.95rem;">Base de Datos</div>
                                <div style="font-size: 0.8rem; color: #64748b;">Conexión estable</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        const systemThemeToggle = document.getElementById('systemThemeToggle');

       
        const currentTheme = localStorage.getItem('darkMode');
        const useSystemTheme = localStorage.getItem('useSystemTheme');
        
        darkModeToggle.checked = currentTheme === 'true';
        systemThemeToggle.checked = useSystemTheme !== 'false';

        
        darkModeToggle.addEventListener('change', function() {
            const isDark = this.checked;
            localStorage.setItem('darkMode', isDark);
            
            
            if (isDark) {
                document.documentElement.style.setProperty('--bg-page', '#0f172a');
                document.documentElement.style.setProperty('--surface', '#1e293b');
                document.documentElement.style.setProperty('--border', '#334155');
                document.documentElement.style.setProperty('--text', '#f1f5f9');
                document.documentElement.style.setProperty('--muted', '#94a3b8');
                document.body.classList.add('dark-mode');
            } else {
                document.documentElement.style.setProperty('--bg-page', '#f0f5fb');
                document.documentElement.style.setProperty('--surface', '#ffffff');
                document.documentElement.style.setProperty('--border', '#e2e8f0');
                document.documentElement.style.setProperty('--text', '#1e293b');
                document.documentElement.style.setProperty('--muted', '#64748b');
                document.body.classList.remove('dark-mode');
            }

            
            if (isDark && systemThemeToggle.checked) {
                systemThemeToggle.checked = false;
                localStorage.setItem('useSystemTheme', 'false');
            }

            
            showToast('Tema actualizado correctamente', 'success');
        });

        
        systemThemeToggle.addEventListener('change', function() {
            const useSystem = this.checked;
            localStorage.setItem('useSystemTheme', useSystem);
            
            if (useSystem) {
                
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                localStorage.setItem('darkMode', prefersDark);
                
                if (prefersDark) {
                    document.documentElement.style.setProperty('--bg-page', '#0f172a');
                    document.documentElement.style.setProperty('--surface', '#1e293b');
                    document.documentElement.style.setProperty('--border', '#334155');
                    document.documentElement.style.setProperty('--text', '#f1f5f9');
                    document.documentElement.style.setProperty('--muted', '#94a3b8');
                    document.body.classList.add('dark-mode');
                    darkModeToggle.checked = true;
                } else {
                    document.documentElement.style.setProperty('--bg-page', '#f0f5fb');
                    document.documentElement.style.setProperty('--surface', '#ffffff');
                    document.documentElement.style.setProperty('--border', '#e2e8f0');
                    document.documentElement.style.setProperty('--text', '#1e293b');
                    document.documentElement.style.setProperty('--muted', '#64748b');
                    document.body.classList.remove('dark-mode');
                    darkModeToggle.checked = false;
                }
            }

            showToast('Preferencia del sistema ' + (useSystem ? 'activada' : 'desactivada'), 'success');
        });

        
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
            if (systemThemeToggle.checked) {
                localStorage.setItem('darkMode', e.matches);
                
                if (e.matches) {
                    document.documentElement.style.setProperty('--bg-page', '#0f172a');
                    document.documentElement.style.setProperty('--surface', '#1e293b');
                    document.documentElement.style.setProperty('--border', '#334155');
                    document.documentElement.style.setProperty('--text', '#f1f5f9');
                    document.documentElement.style.setProperty('--muted', '#94a3b8');
                    document.body.classList.add('dark-mode');
                    darkModeToggle.checked = true;
                } else {
                    document.documentElement.style.setProperty('--bg-page', '#f0f5fb');
                    document.documentElement.style.setProperty('--surface', '#ffffff');
                    document.documentElement.style.setProperty('--border', '#e2e8f0');
                    document.documentElement.style.setProperty('--text', '#1e293b');
                    document.documentElement.style.setProperty('--muted', '#64748b');
                    document.body.classList.remove('dark-mode');
                    darkModeToggle.checked = false;
                }
            }
        });
    });

    function toggleDarkModeFromConfig() {
        const checkbox = document.getElementById('darkModeToggle');
        checkbox.checked = !checkbox.checked;
        checkbox.dispatchEvent(new Event('change'));
    }

    function toggleSystemTheme() {
        const checkbox = document.getElementById('systemThemeToggle');
        checkbox.checked = !checkbox.checked;
        checkbox.dispatchEvent(new Event('change'));
    }

    function showToast(message, type = 'success') {
        
        const toast = document.getElementById('sbToast');
        if (toast) {
            const toastMsg = document.getElementById('sbToastMsg');
            const icon = toast.querySelector('i');
            
            toastMsg.textContent = message;
            toast.className = 'sb-toast ' + type;
            icon.className = type === 'success' ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-circle-fill';
            toast.classList.add('show');
            
            setTimeout(() => toast.classList.remove('show'), 3500);
        } else {
            
            alert(message);
        }
    }

    function openAvatarModal() {
        const modal = document.getElementById('avBackdrop');
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/configuracion/index.blade.php ENDPATH**/ ?>