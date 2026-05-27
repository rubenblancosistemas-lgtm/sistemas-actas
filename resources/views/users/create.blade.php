@extends('adminlte::page')

@section('title', 'Registrar Nuevo Usuario - Seguridad')

@section('css')
<style>
    :root {
        --cyber-dark: #0a0e27;
        --cyber-blue: #00d4ff;
        --cyber-green: #10b981;
        --cyber-purple: #7c3aed;
        --cyber-red: #ef4444;
        --glass-bg: rgba(10, 14, 39, 0.85);
        --glass-border: rgba(0, 212, 255, 0.2);
        --text-primary: #f8fafc;
        --text-secondary: #94a3b8;
    }

    body, .content-wrapper, .main-sidebar {
        background-color: var(--cyber-dark) !important;
        color: var(--text-primary) !important;
    }
    
    .cyber-bg {
        min-height: 100vh;
        background: linear-gradient(135deg, #020617 0%, #0f172a 50%, #1e1b4b 100%);
        position: relative;
        overflow: hidden;
        padding: 20px 0;
    }

    .cyber-bg::before {
        content: '';
        position: fixed;
        top: 0; left: 0; width: 100%; height: 100%;
        background: url('{{ asset('imagenes/SEGURIDAD.jpg') }}') center/cover no-repeat;
        opacity: 0.1;
        z-index: 0;
    }

    .cyber-bg::after {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: repeating-linear-gradient(
            0deg, transparent, transparent 2px, rgba(0, 212, 255, 0.03) 2px, rgba(0, 212, 255, 0.03) 4px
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
        width: 2px; height: 2px;
        background: var(--cyber-blue);
        border-radius: 50%;
        box-shadow: 0 0 4px var(--cyber-blue);
        animation: float-up 20s infinite linear;
        opacity: 0;
    }
    .particle:nth-child(1) { left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { left: 30%; animation-delay: 2s; }
    .particle:nth-child(3) { left: 50%; animation-delay: 4s; }
    .particle:nth-child(4) { left: 70%; animation-delay: 1s; }
    .particle:nth-child(5) { left: 90%; animation-delay: 3s; }

    @keyframes float-up {
        0% { transform: translateY(100vh) scale(0); opacity: 0; }
        10% { opacity: 0.8; transform: translateY(90vh) scale(1); }
        90% { opacity: 0.6; }
        100% { transform: translateY(-10vh) scale(0.5); opacity: 0; }
    }

    .cyber-content {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px 100px 15px; /* Padding inferior para botones */
    }

    .cyber-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 15px 25px;
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
    }

    .cyber-form-header h1 {
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(90deg, #fff, var(--cyber-blue));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .cyber-form-header h1 i {
        -webkit-text-fill-color: var(--cyber-blue);
        filter: drop-shadow(0 0 10px rgba(0, 212, 255, 0.6));
    }

    .btn-back-cyber {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--text-secondary);
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 0.9rem;
    }
    .btn-back-cyber:hover {
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
    }

    .cyber-card {
        background: var(--glass-bg);
        backdrop-filter: blur(15px);
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
    }

    .card-header-cyber {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .card-icon {
        width: 36px; height: 36px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1rem; color: white;
    }
    .card-icon.blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); box-shadow: 0 0 12px rgba(59, 130, 246, 0.4); }
    .card-icon.green { background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 0 12px rgba(16, 185, 129, 0.4); }
    .card-icon.orange { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 0 12px rgba(245, 158, 11, 0.4); }

    .card-title {
        color: var(--text-primary);
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
    }

    .cyber-input {
        width: 100%;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 10px 14px;
        color: var(--text-primary);
        font-size: 0.9rem;
        outline: none;
        transition: all 0.3s ease;
        margin-bottom: 6px;
    }

    .cyber-input:focus {
        border-color: var(--cyber-blue);
        box-shadow: 0 0 0 3px rgba(0, 212, 255, 0.15);
        background: rgba(15, 23, 42, 0.9);
    }

    .cyber-input::placeholder {
        color: rgba(148, 163, 184, 0.4);
    }

    .cyber-input.is-invalid {
        border-color: var(--cyber-red);
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    .cyber-input.is-valid {
        border-color: var(--cyber-green);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    .cyber-label {
        display: block;
        color: var(--text-secondary);
        font-size: 0.8rem;
        font-weight: 500;
        margin-bottom: 5px;
    }

    .cyber-hint {
        color: var(--text-secondary);
        font-size: 0.7rem;
        display: flex;
        align-items: center;
        gap: 4px;
        margin-top: 3px;
    }
    .cyber-hint i { color: var(--cyber-blue); font-size: 0.65rem; }

    .validation-message {
        font-size: 0.7rem;
        margin-top: 3px;
        display: none;
    }
    .validation-message.error {
        color: var(--cyber-red);
        display: block;
    }
    .validation-message.success {
        color: var(--cyber-green);
        display: block;
    }

    .strength-meter {
        height: 4px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        margin-top: 6px;
        overflow: hidden;
    }
    .strength-bar {
        height: 100%;
        width: 0%;
        transition: all 0.4s ease;
        border-radius: 2px;
    }
    .strength-text {
        font-size: 0.7rem;
        font-weight: 600;
        margin-top: 3px;
        text-align: right;
    }

    /* ✅ ROLES COMPACTOS */
    .role-option {
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .role-option:hover {
        border-color: var(--cyber-blue);
        background: rgba(0, 212, 255, 0.05);
    }

    .role-option input[type="checkbox"] {
        width: 16px; height: 16px;
        accent-color: var(--cyber-blue);
        cursor: pointer;
        margin: 0;
    }

    .role-option label {
        flex: 1;
        cursor: pointer;
        color: var(--text-primary);
        font-size: 0.85rem;
        font-weight: 500;
        margin: 0;
    }

    .role-option .badge {
        font-size: 0.65rem;
        padding: 2px 6px;
        border-radius: 10px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .badge.total { background: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.4); }
    .badge.alto { background: rgba(245, 158, 11, 0.2); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.4); }
    .badge.medio { background: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.4); }
    .badge.bajo { background: rgba(100, 116, 139, 0.2); color: #94a3b8; border: 1px solid rgba(100, 116, 139, 0.4); }

    .role-desc {
        font-size: 0.7rem;
        color: var(--text-secondary);
        margin-left: 26px;
        margin-bottom: 6px;
        margin-top: -4px;
    }

    .cyber-btn {
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-cyber-primary {
        background: linear-gradient(135deg, var(--cyber-green), #059669);
        color: white;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }
    .btn-cyber-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
    }

    .btn-cyber-secondary {
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-secondary);
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    .btn-cyber-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
    }

    /* ✅ BOTONES FIJOS ABAJO */
    .actions-bar {
        position: fixed;
        bottom: 0;
        left: 250px; /* Ancho del sidebar */
        right: 0;
        background: rgba(10, 14, 39, 0.95);
        backdrop-filter: blur(15px);
        border-top: 1px solid var(--glass-border);
        padding: 15px 25px;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        z-index: 100;
        box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.5);
    }

    .estado-selector {
        display: flex;
        gap: 12px;
        margin-top: 8px;
    }

    .estado-option {
        flex: 1;
        position: relative;
    }

    .estado-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }

    .estado-label {
        display: block;
        padding: 10px;
        background: rgba(15, 23, 42, 0.6);
        border: 2px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.85rem;
    }

    .estado-option input[type="radio"]:checked + .estado-label {
        border-color: var(--cyber-green);
        background: rgba(16, 185, 129, 0.1);
        color: var(--cyber-green);
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.2);
    }

    .estado-option.inactivo input[type="radio"]:checked + .estado-label {
        border-color: var(--cyber-red);
        background: rgba(239, 68, 68, 0.1);
        color: var(--cyber-red);
        box-shadow: 0 0 15px rgba(239, 68, 68, 0.2);
    }

    .estado-label i {
        display: block;
        font-size: 1.2rem;
        margin-bottom: 3px;
    }

    .estado-label small {
        display: block;
        font-size: 0.65rem;
        margin-top: 2px;
        font-weight: 400;
    }

    @media (max-width: 768px) {
        .cyber-form-header { flex-direction: column; gap: 10px; text-align: center; }
        .actions-bar {
            left: 0;
            flex-direction: column;
        }
        .cyber-btn { width: 100%; justify-content: center; }
        .estado-selector { flex-direction: column; }
    }
</style>
@stop

@section('content')
<div class="cyber-bg">
    <div class="cyber-particles">
        <div class="particle"></div><div class="particle"></div><div class="particle"></div><div class="particle"></div><div class="particle"></div>
    </div>

    <div class="cyber-content">
        
        <!-- HEADER -->
        <div class="cyber-form-header">
            <h1>
                <i class="fas fa-user-shield"></i>
                Registrar Nuevo Usuario
            </h1>
            <a href="{{ route('users.index') }}" class="btn-back-cyber">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>

        <form action="{{ route('users.store') }}" method="POST" id="userForm" novalidate>
            @csrf

            <div class="row">
                <!-- COLUMNA IZQUIERDA -->
                <div class="col-md-7">
                    
                    <!-- Información Personal -->
                    <div class="cyber-card">
                        <div class="card-header-cyber">
                            <div class="card-icon blue"><i class="fas fa-id-card"></i></div>
                            <h3 class="card-title">Información Personal</h3>
                        </div>
                        
                        <div class="mb-3">
                            <label class="cyber-label">Nombre Completo *</label>
                            <input type="text" name="name" id="name" class="cyber-input @error('name') is-invalid @enderror" 
                                   placeholder="Ej: JUAN CARLOS MAMANI FLORES" value="{{ old('name') }}" required>
                            <div class="validation-message error" id="nameError">
                                <i class="fas fa-exclamation-circle"></i> <span></span>
                            </div>
                            <div class="cyber-hint"><i class="fas fa-info-circle"></i> Solo letras, espacios y tildes.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="cyber-label">Cargo</label>
                                <input type="text" name="cargo" id="cargo" class="cyber-input" 
                                       placeholder="Ej: JEFE DE UNIDAD" value="{{ old('cargo') }}">
                                <div class="validation-message error" id="cargoError">
                                    <i class="fas fa-exclamation-circle"></i> <span></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="cyber-label">Unidad / Departamento</label>
                                <input type="text" name="unidad" id="unidad" class="cyber-input" 
                                       placeholder="Ej: ARCHIVO CENTRAL" value="{{ old('unidad') }}">
                                <div class="validation-message error" id="unidadError">
                                    <i class="fas fa-exclamation-circle"></i> <span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Credenciales -->
                    <div class="cyber-card">
                        <div class="card-header-cyber">
                            <div class="card-icon green"><i class="fas fa-key"></i></div>
                            <h3 class="card-title">Credenciales de Acceso</h3>
                        </div>

                        <div class="mb-3">
                            <label class="cyber-label">Correo Institucional *</label>
                            <input type="email" name="email" id="email" class="cyber-input @error('email') is-invalid @enderror" 
                                   placeholder="usuario@elalto.gob.bo" value="{{ old('email') }}" required>
                            <div class="validation-message error" id="emailError">
                                <i class="fas fa-exclamation-circle"></i> <span></span>
                            </div>
                            <div class="cyber-hint"><i class="fas fa-shield-alt"></i> Debe ser del dominio @elalto.gob.bo</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="cyber-label">Contraseña *</label>
                                <input type="password" name="password" id="password" class="cyber-input @error('password') is-invalid @enderror" 
                                       placeholder="••••••••" required>
                                <div class="strength-meter"><div class="strength-bar" id="strengthBar"></div></div>
                                <div class="strength-text" id="strengthText"></div>
                                <div class="validation-message error" id="passwordError">
                                    <i class="fas fa-exclamation-circle"></i> <span></span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="cyber-label">Confirmar Contraseña *</label>
                                <input type="password" name="password_confirmation" id="confirmPassword" class="cyber-input" 
                                       placeholder="••••••••" required>
                                <div class="validation-message error" id="confirmPasswordError">
                                    <i class="fas fa-exclamation-circle"></i> <span></span>
                                </div>
                                <div id="matchMsg" style="font-size:0.75rem; margin-top:4px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA DERECHA -->
                <div class="col-md-5">
                    
                    <!-- Estado del Usuario -->
                    <div class="cyber-card">
                        <div class="card-header-cyber">
                            <div class="card-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                                <i class="fas fa-toggle-on"></i>
                            </div>
                            <h3 class="card-title">Estado de la Cuenta</h3>
                        </div>

                        <div class="estado-selector">
                            <div class="estado-option">
                                <input type="radio" name="estado" id="estado_activo" value="activo" checked>
                                <label for="estado_activo" class="estado-label">
                                    <i class="fas fa-check-circle"></i>
                                    ACTIVO
                                    <small>Puede acceder</small>
                                </label>
                            </div>
                            <div class="estado-option inactivo">
                                <input type="radio" name="estado" id="estado_inactivo" value="inactivo">
                                <label for="estado_inactivo" class="estado-label">
                                    <i class="fas fa-times-circle"></i>
                                    INACTIVO
                                    <small>Sin acceso</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Roles y Permisos (COMPACTO) -->
                    <div class="cyber-card" style="margin-bottom: 80px;">
                        <div class="card-header-cyber">
                            <div class="card-icon orange"><i class="fas fa-user-tag"></i></div>
                            <h3 class="card-title">Roles y Permisos</h3>
                        </div>

                        <div class="cyber-hint mb-2" style="padding: 8px; background: rgba(0, 212, 255, 0.05); border-radius: 6px; border: 1px solid rgba(0, 212, 255, 0.2);">
                            <i class="fas fa-info-circle"></i> Seleccione al menos un rol
                        </div>

                        <div class="mb-2">
                            <label class="cyber-label mb-2">Asignar Roles *</label>
                            
                            <div class="role-option">
                                <input type="checkbox" name="roles[]" id="role_admin" value="admin">
                                <label for="role_admin">Administrador</label>
                                <span class="badge total">TOTAL</span>
                            </div>
                            <div class="role-desc">Acceso completo: gestión, configuración y reportes.</div>

                            <div class="role-option">
                                <input type="checkbox" name="roles[]" id="role_archivista" value="archivista">
                                <label for="role_archivista">Archivista</label>
                                <span class="badge alto">ALTO</span>
                            </div>
                            <div class="role-desc">Gestión de contratos, actas y reportes.</div>

                            <div class="role-option">
                                <input type="checkbox" name="roles[]" id="role_operador" value="operador">
                                <label for="role_operador">Operador</label>
                                <span class="badge medio">MEDIO</span>
                            </div>
                            <div class="role-desc">Registro de contratos y generación de actas.</div>

                            <div class="role-option">
                                <input type="checkbox" name="roles[]" id="role_visualizador" value="visualizador">
                                <label for="role_visualizador">Visualizador</label>
                                <span class="badge bajo">BAJO</span>
                            </div>
                            <div class="role-desc">Solo consulta y visualización.</div>
                        </div>

                        <div class="validation-message error" id="rolesError">
                            <i class="fas fa-exclamation-circle"></i> Debe seleccionar al menos un rol
                        </div>

                        @error('roles')
                            <div class="text-danger" style="font-size: 0.75rem; margin-top: 8px;">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ✅ BOTONES FIJOS EN LA PARTE INFERIOR -->
    <div class="actions-bar">
        <a href="{{ route('users.index') }}" class="cyber-btn btn-cyber-secondary">
            <i class="fas fa-times"></i> Cancelar
        </a>
        <button type="submit" form="userForm" class="cyber-btn btn-cyber-primary" id="submitBtn">
            <i class="fas fa-user-plus"></i> Crear Usuario Seguro
        </button>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const form = document.getElementById('userForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // Validación de Nombre
    const nameInput = document.getElementById('name');
    nameInput.addEventListener('input', function() {
        const value = this.value;
        const errorDiv = document.getElementById('nameError');
        const errorMsg = errorDiv.querySelector('span');
        
        this.value = value.toUpperCase();
        const regex = /^[A-ZÁÉÍÓÚÑ\s]*$/;
        
        if (value.length === 0) {
            this.classList.remove('is-valid', 'is-invalid');
            errorDiv.classList.remove('error', 'success');
        } else if (!regex.test(value)) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            errorDiv.classList.add('error');
            errorDiv.classList.remove('success');
            errorMsg.textContent = 'Solo se permiten letras, espacios y tildes';
        } else if (value.length < 3) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            errorDiv.classList.add('error');
            errorDiv.classList.remove('success');
            errorMsg.textContent = 'El nombre debe tener al menos 3 caracteres';
        } else {
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
            errorDiv.classList.add('success');
            errorDiv.classList.remove('error');
            errorMsg.textContent = '✓ Nombre válido';
        }
    });

    // Validación de Cargo
    const cargoInput = document.getElementById('cargo');
    cargoInput.addEventListener('input', function() {
        const value = this.value;
        const errorDiv = document.getElementById('cargoError');
        const errorMsg = errorDiv.querySelector('span');
        const regex = /^[A-Za-z0-9\s.,]*$/;
        
        if (value.length === 0) {
            this.classList.remove('is-valid', 'is-invalid');
            errorDiv.classList.remove('error', 'success');
        } else if (!regex.test(value)) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            errorDiv.classList.add('error');
            errorDiv.classList.remove('success');
            errorMsg.textContent = 'Solo letras, números, puntos y comas';
        } else {
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
            errorDiv.classList.add('success');
            errorDiv.classList.remove('error');
            errorMsg.textContent = '✓ Cargo válido';
        }
    });

    // Validación de Unidad
    const unidadInput = document.getElementById('unidad');
    unidadInput.addEventListener('input', function() {
        const value = this.value;
        const errorDiv = document.getElementById('unidadError');
        const errorMsg = errorDiv.querySelector('span');
        const regex = /^[A-Za-z0-9\s.,-]*$/;
        
        if (value.length === 0) {
            this.classList.remove('is-valid', 'is-invalid');
            errorDiv.classList.remove('error', 'success');
        } else if (!regex.test(value)) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            errorDiv.classList.add('error');
            errorDiv.classList.remove('success');
            errorMsg.textContent = 'Solo letras, números, puntos, comas y guiones';
        } else {
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
            errorDiv.classList.add('success');
            errorDiv.classList.remove('error');
            errorMsg.textContent = '✓ Unidad válida';
        }
    });

    // Validación de Email
    const emailInput = document.getElementById('email');
    emailInput.addEventListener('input', function() {
        const value = this.value;
        const errorDiv = document.getElementById('emailError');
        const errorMsg = errorDiv.querySelector('span');
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (value.length === 0) {
            this.classList.remove('is-valid', 'is-invalid');
            errorDiv.classList.remove('error', 'success');
        } else if (!emailRegex.test(value)) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            errorDiv.classList.add('error');
            errorDiv.classList.remove('success');
            errorMsg.textContent = 'Ingrese un correo electrónico válido';
        } else if (!value.endsWith('@elalto.gob.bo')) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            errorDiv.classList.add('error');
            errorDiv.classList.remove('success');
            errorMsg.textContent = 'El correo debe ser del dominio @elalto.gob.bo';
        } else {
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
            errorDiv.classList.add('success');
            errorDiv.classList.remove('error');
            errorMsg.textContent = '✓ Correo válido';
        }
    });

    // Medidor de Fortaleza de Contraseña
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirmPassword');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');
    const matchMsg = document.getElementById('matchMsg');
    const passwordError = document.getElementById('passwordError');
    const confirmError = document.getElementById('confirmPasswordError');

    password.addEventListener('input', function() {
        const val = this.value;
        let strength = 0;
        const errorMsg = passwordError.querySelector('span');
        
        if (val.length >= 8) strength++;
        if (val.match(/[A-Z]/)) strength++;
        if (val.match(/[0-9]/)) strength++;
        if (val.match(/[^a-zA-Z0-9]/)) strength++;

        strengthBar.style.width = (strength * 25) + '%';
        
        if (val.length === 0) {
            strengthText.textContent = '';
            strengthBar.style.width = '0%';
            this.classList.remove('is-valid', 'is-invalid');
            passwordError.classList.remove('error', 'success');
        } else if (val.length < 8) {
            strengthBar.style.background = '#ef4444';
            strengthText.textContent = 'Mínimo 8 caracteres';
            strengthText.style.color = '#ef4444';
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            passwordError.classList.add('error');
            passwordError.classList.remove('success');
            errorMsg.textContent = 'La contraseña debe tener al menos 8 caracteres';
        } else if (strength <= 1) {
            strengthBar.style.background = '#ef4444';
            strengthText.textContent = 'Débil';
            strengthText.style.color = '#ef4444';
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
            passwordError.classList.add('error');
            passwordError.classList.remove('success');
            errorMsg.textContent = 'Use mayúsculas, números y símbolos';
        } else if (strength === 2 || strength === 3) {
            strengthBar.style.background = '#f59e0b';
            strengthText.textContent = 'Media';
            strengthText.style.color = '#f59e0b';
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
            passwordError.classList.add('success');
            passwordError.classList.remove('error');
            errorMsg.textContent = '✓ Contraseña aceptable';
        } else {
            strengthBar.style.background = '#10b981';
            strengthText.textContent = 'Fuerte';
            strengthText.style.color = '#10b981';
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
            passwordError.classList.add('success');
            passwordError.classList.remove('error');
            errorMsg.textContent = '✓ Contraseña segura';
        }
        
        if (confirmPassword.value) {
            validatePasswordMatch();
        }
    });

    confirmPassword.addEventListener('input', validatePasswordMatch);

    function validatePasswordMatch() {
        const errorMsg = confirmError.querySelector('span');
        
        if (confirmPassword.value === '') {
            confirmPassword.classList.remove('is-valid', 'is-invalid');
            confirmError.classList.remove('error', 'success');
            matchMsg.innerHTML = '';
        } else if (confirmPassword.value === password.value) {
            confirmPassword.classList.add('is-valid');
            confirmPassword.classList.remove('is-invalid');
            confirmError.classList.add('success');
            confirmError.classList.remove('error');
            errorMsg.textContent = '✓ Las contraseñas coinciden';
            matchMsg.innerHTML = '<span style="color: #10b981;"><i class="fas fa-check-circle"></i> Coinciden</span>';
        } else {
            confirmPassword.classList.add('is-invalid');
            confirmPassword.classList.remove('is-valid');
            confirmError.classList.add('error');
            confirmError.classList.remove('success');
            errorMsg.textContent = 'Las contraseñas no coinciden';
            matchMsg.innerHTML = '<span style="color: #ef4444;"><i class="fas fa-times-circle"></i> No coinciden</span>';
        }
    }

    // Validación de Roles
    const roleCheckboxes = document.querySelectorAll('input[name="roles[]"]');
    roleCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', validateRoles);
    });

    function validateRoles() {
        const checked = document.querySelectorAll('input[name="roles[]"]:checked').length;
        const errorDiv = document.getElementById('rolesError');
        
        if (checked === 0) {
            errorDiv.style.display = 'block';
        } else {
            errorDiv.style.display = 'none';
        }
    }

    // Validación al enviar formulario
    form.addEventListener('submit', function(e) {
        let isValid = true;
        let errors = [];

        if (nameInput.value.length < 3) {
            isValid = false;
            errors.push('• Nombre inválido o muy corto');
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(emailInput.value) || !emailInput.value.endsWith('@elalto.gob.bo')) {
            isValid = false;
            errors.push('• Correo institucional inválido');
        }

        if (password.value.length < 8) {
            isValid = false;
            errors.push('• La contraseña debe tener al menos 8 caracteres');
        }

        if (password.value !== confirmPassword.value) {
            isValid = false;
            errors.push('• Las contraseñas no coinciden');
        }

        const checkedRoles = document.querySelectorAll('input[name="roles[]"]:checked').length;
        if (checkedRoles === 0) {
            isValid = false;
            errors.push('• Debe seleccionar al menos un rol');
            document.getElementById('rolesError').style.display = 'block';
        }

        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: '⚠️ Campos Inválidos',
                html: errors.join('<br>'),
                confirmButtonColor: '#ef4444',
                background: 'rgba(10, 14, 39, 0.95)',
                color: '#f8fafc',
                backdrop: 'rgba(0, 0, 0, 0.7)',
                customClass: { popup: 'cyber-swal' }
            });
            return false;
        }

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando...';
        submitBtn.disabled = true;
    });

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '✅ ¡Éxito!',
            html: '{{ session('success') }}',
            confirmButtonColor: '#10b981',
            background: 'rgba(10, 14, 39, 0.95)',
            color: '#f8fafc',
            backdrop: 'rgba(0, 0, 0, 0.7)',
            customClass: { popup: 'cyber-swal' },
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
            customClass: { popup: 'cyber-swal' }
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
            customClass: { popup: 'cyber-swal' }
        });
    @endif
</script>
@stop