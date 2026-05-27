@extends('adminlte::page')

@section('title', 'Configuración del Sistema')

@section('content_header')
    <h1 class="m-0 text-dark">
        <i class="fas fa-cog mr-2"></i>Configuración del Sistema
    </h1>
@stop

@section('css')
    <style>
        .settings-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .settings-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        .settings-card .card-header {
            border: none;
            padding: 20px;
            font-weight: 600;
            font-size: 1rem;
        }
        .toggle-switch {
            display: inline-block;
            position: relative;
            width: 60px;
            height: 34px;
        }
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #3b82f6;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        .setting-item {
            padding: 20px;
            margin-bottom: 15px;
            background: #f8fafc;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        .setting-item:hover {
            border-left-color: #3b82f6;
            background: #f0f5ff;
        }
        body.dark-mode .setting-item {
            background: #1e293b;
        }
        body.dark-mode .setting-item:hover {
            background: #263449;
        }
        .setting-label {
            font-weight: 600;
            color: #0f172a;
            font-size: 1rem;
        }
        body.dark-mode .setting-label {
            color: #f1f5f9;
        }
        .setting-description {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 5px;
        }
        body.dark-mode .setting-description {
            color: #94a3b8;
        }
        .info-badge {
            display: inline-block;
            padding: 8px 12px;
            background: #e0f2fe;
            color: #0369a1;
            border-radius: 6px;
            font-weight: 500;
        }
        body.dark-mode .info-badge {
            background: #064e3b;
            color: #6ee7b7;
        }
        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-top: 30px;
            margin-bottom: 15px;
            color: #0f172a;
            display: flex;
            align-items: center;
        }
        body.dark-mode .section-title {
            color: #f1f5f9;
        }
        .section-title i {
            margin-right: 10px;
            color: #3b82f6;
        }
        .btn-back {
            margin-top: 20px;
        }
    </style>
@stop

@section('content')
    <div class="container-fluid">
        <!-- Panel de Configuración de Tema -->
        <div class="row">
            <div class="col-lg-8">
                <div class="card settings-card">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-palette mr-2"></i>Tema de la Aplicación
                    </div>
                    <div class="card-body">
                        <div class="setting-item">
                            <div>
                                <div class="setting-label">Modo Oscuro</div>
                                <div class="setting-description">Activa el tema oscuro en toda la aplicación para una mejor experiencia visual en ambientes con baja iluminación</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="darkModeToggle">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="setting-item">
                            <div>
                                <div class="setting-label">Seguir Preferencia del Sistema</div>
                                <div class="setting-description">La aplicación se adaptará automáticamente a la configuración de tema de tu dispositivo</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="systemThemeToggle" checked>
                                <span class="slider"></span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Panel de Información -->
                <div class="card settings-card mt-4">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-info-circle mr-2"></i>Información del Sistema
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="setting-item">
                                    <div>
                                        <div class="setting-label">Versión del Sistema</div>
                                    </div>
                                    <span class="info-badge">v1.0.0</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="setting-item">
                                    <div>
                                        <div class="setting-label">Última Actualización</div>
                                    </div>
                                    <small class="info-badge">{{ date('d/m/Y H:i') }}</small>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="setting-item">
                                    <div>
                                        <div class="setting-label">Usuarios Activos</div>
                                    </div>
                                    <span class="info-badge">{{ \App\Models\User::where('estado', 'Activo')->count() }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="setting-item">
                                    <div>
                                        <div class="setting-label">Total de Usuarios</div>
                                    </div>
                                    <span class="info-badge">{{ \App\Models\User::count() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botón Volver -->
                <div class="row btn-back">
                    <div class="col-12">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left mr-2"></i>Volver al Dashboard
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar de Ayuda -->
            <div class="col-lg-4">
                <div class="card settings-card">
                    <div class="card-header bg-warning text-white">
                        <i class="fas fa-lightbulb mr-2"></i>Consejos
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="font-weight-bold mb-2">💡 Modo Oscuro</h6>
                            <p class="small text-muted">Ideal para trabajar en ambientes oscuros o durante la noche. Reduce la fatiga visual.</p>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <h6 class="font-weight-bold mb-2">🌙 Sincronización</h6>
                            <p class="small text-muted">Tus preferencias se guardan automáticamente en el navegador.</p>
                        </div>
                        <hr>
                        <div>
                            <h6 class="font-weight-bold mb-2">⌨️ Atajo</h6>
                            <p class="small text-muted">Puedes cambiar el tema rápidamente desde el botón de la esquina superior derecha.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const darkModeToggle = document.getElementById('darkModeToggle');
            const systemThemeToggle = document.getElementById('systemThemeToggle');

            // Obtener el tema actual
            const currentTheme = localStorage.getItem('theme') || 'light';
            darkModeToggle.checked = currentTheme === 'dark';

            // Obtener la preferencia de seguir al sistema
            const followSystem = localStorage.getItem('followSystemTheme') !== 'false';
            systemThemeToggle.checked = followSystem;

            // Toggle del modo oscuro
            darkModeToggle.addEventListener('change', function() {
                const theme = this.checked ? 'dark' : 'light';
                localStorage.setItem('theme', theme);
                
                if (theme === 'dark') {
                    document.body.classList.add('dark-mode');
                    document.documentElement.setAttribute('data-bs-theme', 'dark');
                } else {
                    document.body.classList.remove('dark-mode');
                    document.documentElement.setAttribute('data-bs-theme', 'light');
                }

                // Mostrar notificación
                showNotification('Tema actualizado correctamente', 'success');
            });

            // Toggle de preferencia del sistema
            systemThemeToggle.addEventListener('change', function() {
                localStorage.setItem('followSystemTheme', this.checked ? 'true' : 'false');
                showNotification('Preferencia actualizada', 'info');
            });

            // Función para mostrar notificaciones
            function showNotification(message, type) {
                const alertDiv = document.createElement('div');
                const alertType = type === 'success' ? 'alert-success' : 'alert-info';
                alertDiv.className = `alert ${alertType} alert-dismissible fade show`;
                alertDiv.style.position = 'fixed';
                alertDiv.style.top = '20px';
                alertDiv.style.right = '20px';
                alertDiv.style.zIndex = '9999';
                alertDiv.style.minWidth = '300px';
                alertDiv.innerHTML = `
                    <i class="fas fa-check-circle mr-2"></i>${message}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                `;
                document.body.appendChild(alertDiv);

                setTimeout(() => {
                    alertDiv.remove();
                }, 3000);
            }
        });
    </script>
@stop
