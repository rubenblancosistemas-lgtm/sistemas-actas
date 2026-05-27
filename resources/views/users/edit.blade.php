@extends('layouts.app')

@section('contenido')
<style>
    /* ️ ESTILOS MODERNOS CON FONDOS CREMA */
    
    :root {
        --primary-dark: #0f172a;
        --primary-blue: #1e40af;
        --accent-blue: #3b82f6;
        --security-green: #10b981;
        --warning-amber: #f59e0b;
        --danger-red: #ef4444;
        --bg-light: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-muted: #64748b;
        --border-light: #e2e8f0;
        
        /* Paleta de colores crema */
        --cream-1: #FFF8DC;      /* Cornsilk */
        --cream-2: #FAEBD7;      /* Antique White */
        --cream-3: #F5F5DC;      /* Beige */
        --cream-4: #FFFAF0;      /* Floral White */
        --cream-5: #FAF0E6;      /* Linen */
        --cream-border: #F5DEB3; /* Wheat */
    }
    
    .user-form-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }
    
    /* Header moderno */
    .form-header {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
        color: white;
        padding: 30px 40px;
        border-radius: 16px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.2);
        position: relative;
        overflow: hidden;
    }
    
    .form-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
    }
    
    .form-header h3 {
        font-size: 1.8rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .form-header p {
        margin: 8px 0 0 0;
        opacity: 0.9;
        font-size: 1rem;
    }
    
    .btn-back {
        background: rgba(255, 255, 255, 0.15);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-back:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-2px);
        color: white;
    }
    
    /* Tarjetas de secciones con fondos crema */
    .section-card {
        background: linear-gradient(135deg, var(--cream-1) 0%, var(--cream-2) 100%);
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 2px solid var(--cream-border);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .section-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(to bottom, var(--accent-blue), var(--primary-blue));
    }
    
    .section-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        transform: translateY(-3px);
    }
    
    /* Información Personal - Crema con borde azul */
    .section-card:nth-child(1) {
        background: linear-gradient(135deg, var(--cream-1) 0%, var(--cream-3) 100%);
        border-left: 5px solid var(--primary-blue);
    }
    
    /* Credenciales de Acceso - Crema con borde verde */
    .section-card.security-card {
        background: linear-gradient(135deg, var(--cream-4) 0%, var(--cream-3) 100%);
        border-left: 5px solid var(--security-green);
    }
    
    .section-card.security-card::before {
        background: linear-gradient(to bottom, var(--security-green), #059669);
    }
    
    /* Roles y Permisos - Crema con borde naranja */
    .section-card.roles-card {
        background: linear-gradient(135deg, var(--cream-4) 0%, var(--cream-1) 100%);
        border-left: 5px solid var(--warning-amber);
    }
    
    .section-card.roles-card::before {
        background: linear-gradient(to bottom, var(--warning-amber), #d97706);
    }
    
    /* Estado de la Cuenta - Crema con borde índigo */
    .section-card:last-child {
        background: linear-gradient(135deg, var(--cream-3) 0%, var(--cream-5) 100%);
    }
    
    /* Títulos de sección */
    .section-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(226, 231, 240, 0.6);
    }
    
    .section-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue));
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        box-shadow: 0 2px 8px rgba(30, 64, 175, 0.2);
    }
    
    .security-card .section-icon {
        background: linear-gradient(135deg, var(--security-green), #059669);
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
    }
    
    .roles-card .section-icon {
        background: linear-gradient(135deg, var(--warning-amber), #d97706);
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.2);
    }
    
    /* Inputs modernos */
    .modern-input-group {
        margin-bottom: 20px;
    }
    
    .modern-label {
        display: block;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 0.95rem;
    }
    
    .modern-label .required {
        color: var(--danger-red);
        margin-left: 3px;
    }
    
    .modern-input {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid rgba(226, 231, 240, 0.6);
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #FFFFFF;
        color: var(--text-dark);
    }
    
    .modern-input:focus {
        outline: none;
        border-color: var(--accent-blue);
        background: #FFFFFF;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    }
    
    .modern-input.is-valid {
        border-color: var(--security-green);
        background: #f0fdf4;
    }
    
    .modern-input.is-invalid {
        border-color: var(--danger-red);
        background: #fef2f2;
    }
    
    /* Indicadores de validación */
    .validation-feedback {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 6px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    .validation-feedback.success {
        color: var(--security-green);
    }
    
    .validation-feedback.error {
        color: var(--danger-red);
    }
    
    .validation-feedback.info {
        color: var(--text-muted);
    }
    
    /* Toggle switch moderno */
    .status-toggle {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 20px;
        background: #FFFFFF;
        border-radius: 12px;
        border: 2px solid rgba(226, 231, 240, 0.6);
    }
    
    .toggle-switch {
        position: relative;
        width: 60px;
        height: 32px;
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
        background-color: var(--danger-red);
        transition: 0.4s;
        border-radius: 32px;
    }
    
    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 24px;
        width: 24px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    input:checked + .toggle-slider {
        background-color: var(--security-green);
    }
    
    input:checked + .toggle-slider:before {
        transform: translateX(28px);
    }
    
    /* Checkboxes de roles modernos */
    .role-checkbox {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        background: #FFFFFF;
        border: 2px solid rgba(226, 231, 240, 0.6);
        border-radius: 12px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .role-checkbox:hover {
        background: var(--cream-4);
        border-color: var(--accent-blue);
        transform: translateX(5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .role-checkbox input[type="checkbox"] {
        width: 22px;
        height: 22px;
        margin-right: 15px;
        cursor: pointer;
        accent-color: var(--accent-blue);
    }
    
    .role-checkbox label {
        margin: 0;
        cursor: pointer;
        font-weight: 600;
        color: var(--text-dark);
        flex: 1;
    }
    
    .role-description {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-left: 37px;
        margin-top: 4px;
    }
    
    .role-badge {
        background: linear-gradient(135deg, var(--accent-blue), var(--primary-blue));
        color: white;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-left: 10px;
    }
    
    /* Info boxes */
    .info-box {
        background: linear-gradient(135deg, #FFFFFF 0%, var(--cream-1) 100%);
        border-left: 4px solid var(--accent-blue);
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: start;
        gap: 12px;
    }
    
    .info-box i {
        color: var(--accent-blue);
        font-size: 1.2rem;
        margin-top: 2px;
    }
    
    .info-box-text {
        flex: 1;
        color: var(--primary-blue);
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    /* Action buttons */
    .action-buttons {
        position: sticky;
        bottom: 20px;
        background: white;
        padding: 20px 30px;
        border-radius: 16px;
        border-top: 2px solid var(--border-light);
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.08);
        z-index: 100;
    }
    
    .btn-update {
        background: linear-gradient(135deg, var(--warning-amber), #d97706);
        color: white;
        font-weight: 700;
        padding: 14px 35px;
        border-radius: 12px;
        border: none;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
        cursor: pointer;
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    }
    
    .btn-cancel {
        background: var(--bg-light);
        color: var(--text-muted);
        font-weight: 600;
        padding: 14px 35px;
        border-radius: 12px;
        border: 2px solid var(--border-light);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
        cursor: pointer;
        text-decoration: none;
    }
    
    .btn-cancel:hover {
        background: var(--border-light);
        color: var(--text-dark);
    }
    
    @media (max-width: 992px) {
        .form-header {
            flex-direction: column;
            text-align: center;
            gap: 20px;
            padding: 25px;
        }
        
        .action-buttons {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 16px 16px 0 0;
        }
    }
</style>

<div class="user-form-container">
    <!-- 🛡️ Header Moderno -->
    <div class="form-header">
        <div>
            <h3>
                <i class="bi bi-pencil-square"></i>
                Editar Usuario
            </h3>
            <p>Modifique la información de la cuenta del usuario en el sistema institucional.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Volver al Listado
        </a>
    </div>

    <form action="{{ route('users.update', $user) }}" method="POST" id="userForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Columna Principal -->
            <div class="col-lg-8">
                
                <!-- 👤 Información Personal -->
                <div class="section-card">
                    <div class="section-title">
                        <div class="section-icon">
                            <i class="bi bi-person-vcard"></i>
                        </div>
                        Información Personal
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="modern-input-group">
                                <label class="modern-label">
                                    Nombre Completo
                                    <span class="required">*</span>
                                </label>
                                <input type="text" name="name" id="name" class="modern-input" 
                                       placeholder="Ej: JUAN CARLOS MAMANI FLORES" 
                                       value="{{ old('name', $user->name) }}" required>
                                <div class="validation-feedback info">
                                    <i class="bi bi-info-circle"></i>
                                    Solo letras, espacios y tildes. Se convertirá a mayúsculas.
                                </div>
                                <div class="validation-feedback success" id="name-success" style="display: none;">
                                    <i class="bi bi-check-circle"></i> Nombre válido
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="modern-input-group">
                                <label class="modern-label">
                                    Cargo
                                </label>
                                <input type="text" name="cargo" id="cargo" class="modern-input" 
                                       placeholder="Ej: JEFE DE UNIDAD" value="{{ old('cargo', $user->cargo) }}">
                                <div class="validation-feedback info">
                                    <i class="bi bi-info-circle"></i> Letras, números, puntos y comas.
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="modern-input-group">
                                <label class="modern-label">
                                    Unidad / Departamento
                                </label>
                                <input type="text" name="unidad" id="unidad" class="modern-input" 
                                       placeholder="Ej: ARCHIVO CENTRAL - GAMEA" value="{{ old('unidad', $user->unidad) }}">
                                <div class="validation-feedback info">
                                    <i class="bi bi-info-circle"></i> Letras, números, puntos, comas y guiones.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🔐 Credenciales de Acceso -->
                <div class="section-card security-card">
                    <div class="section-title">
                        <div class="section-icon">
                            <i class="bi bi-key-fill"></i>
                        </div>
                        Credenciales de Acceso
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="modern-input-group">
                                <label class="modern-label">
                                    Correo Institucional
                                    <span class="required">*</span>
                                </label>
                                <input type="email" name="email" id="email" class="modern-input" 
                                       placeholder="usuario@elalto.gob.bo" 
                                       value="{{ old('email', $user->email) }}" required>
                                <div class="validation-feedback info">
                                    <i class="bi bi-info-circle"></i>
                                    Debe ser del dominio @elalto.gob.bo
                                </div>
                                <div class="validation-feedback success" id="email-success" style="display: none;">
                                    <i class="bi bi-check-circle"></i> Correo válido
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="modern-input-group">
                                <label class="modern-label">
                                    Nueva Contraseña
                                    <small class="text-muted">(Dejar en blanco para mantener la actual)</small>
                                </label>
                                <input type="password" name="password" id="password" class="modern-input" 
                                       placeholder="••••••••">
                                <div class="validation-feedback info">
                                    <i class="bi bi-info-circle"></i>
                                    Mínimo 8 caracteres: 1 mayúscula, 1 minúscula, 1 número
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="modern-input-group">
                                <label class="modern-label">
                                    Confirmar Contraseña
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation" 
                                       class="modern-input" placeholder="••••••••">
                                <div class="validation-feedback success" id="password-match" style="display: none;">
                                    <i class="bi bi-check-circle"></i> Las contraseñas coinciden
                                </div>
                                <div class="validation-feedback error" id="password-mismatch" style="display: none;">
                                    <i class="bi bi-x-circle"></i> Las contraseñas no coinciden
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Lateral -->
            <div class="col-lg-4">
                
                <!-- 👥 Roles y Permisos -->
                <div class="section-card roles-card">
                    <div class="section-title">
                        <div class="section-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        Roles y Permisos
                    </div>
                    
                    <div class="info-box">
                        <i class="bi bi-info-circle-fill"></i>
                        <div class="info-box-text">
                            Seleccione al menos un rol. Los roles definen los permisos de acceso al sistema.
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="modern-label">
                            Asignar Roles
                            <span class="required">*</span>
                        </label>
                        
                        <div class="role-checkbox">
                            <input type="checkbox" name="roles[]" id="role_admin" value="admin" 
                                {{ $user->hasRole('admin') ? 'checked' : '' }}>
                            <label for="role_admin">
                                Administrador
                                <span class="role-badge">TOTAL</span>
                            </label>
                        </div>
                        <div class="role-description">
                            Acceso completo: gestión de usuarios, configuración y reportes
                        </div>
                        
                        <div class="role-checkbox mt-3">
                            <input type="checkbox" name="roles[]" id="role_archivista" value="archivista"
                                {{ $user->hasRole('archivista') ? 'checked' : '' }}>
                            <label for="role_archivista">
                                Archivista
                                <span class="role-badge">ALTO</span>
                            </label>
                        </div>
                        <div class="role-description">
                            Gestión de contratos, actas y generación de reportes
                        </div>
                        
                        <div class="role-checkbox mt-3">
                            <input type="checkbox" name="roles[]" id="role_operador" value="operador"
                                {{ $user->hasRole('operador') ? 'checked' : '' }}>
                            <label for="role_operador">
                                Operador
                                <span class="role-badge">MEDIO</span>
                            </label>
                        </div>
                        <div class="role-description">
                            Registro de contratos y generación de actas
                        </div>
                        
                        <div class="role-checkbox mt-3">
                            <input type="checkbox" name="roles[]" id="role_visualizador" value="visualizador"
                                {{ $user->hasRole('visualizador') ? 'checked' : '' }}>
                            <label for="role_visualizador">
                                Visualizador
                                <span class="role-badge">BAJO</span>
                            </label>
                        </div>
                        <div class="role-description">
                            Solo consulta y visualización de registros
                        </div>
                    </div>
                </div>

                <!-- ⚙️ Estado del Usuario -->
                <div class="section-card">
                    <div class="section-title">
                        <div class="section-icon" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                            <i class="bi bi-toggle-on"></i>
                        </div>
                        Estado de la Cuenta
                    </div>
                    
                    <div class="status-toggle">
                        <label class="toggle-switch">
                            <input type="checkbox" name="estado" id="estado" value="activo" 
                                {{ old('estado', $user->estado) === 'activo' ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                        <div>
                            <strong id="estadoText" style="color: {{ old('estado', $user->estado) === 'activo' ? 'var(--security-green)' : 'var(--danger-red)' }};">
                                {{ old('estado', $user->estado) === 'activo' ? 'Cuenta Activa' : 'Cuenta Inactiva' }}
                            </strong><br>
                            <small class="text-muted">
                                {{ old('estado', $user->estado) === 'activo' ? 'El usuario puede acceder al sistema' : 'El usuario NO puede acceder al sistema' }}
                            </small>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="action-buttons">
            <a href="{{ route('users.index') }}" class="btn-cancel">
                <i class="bi bi-x-circle"></i>Cancelar
            </a>
            <button type="submit" class="btn-update">
                <i class="bi bi-check-circle"></i>Actualizar Usuario
            </button>
        </div>
    </form>
</div>

<script>
// ✅ Validación de coincidencia de contraseñas
document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmation = this.value;
    const matchMsg = document.getElementById('password-match');
    const mismatchMsg = document.getElementById('password-mismatch');
    
    if (confirmation.length === 0) {
        matchMsg.style.display = 'none';
        mismatchMsg.style.display = 'none';
        this.classList.remove('is-valid', 'is-invalid');
    } else if (password === confirmation) {
        matchMsg.style.display = 'flex';
        mismatchMsg.style.display = 'none';
        this.classList.add('is-valid');
        this.classList.remove('is-invalid');
    } else {
        matchMsg.style.display = 'none';
        mismatchMsg.style.display = 'flex';
        this.classList.add('is-invalid');
        this.classList.remove('is-valid');
    }
});

// 🔄 Toggle de estado
document.getElementById('estado').addEventListener('change', function() {
    const estadoText = document.getElementById('estadoText');
    if (this.checked) {
        estadoText.textContent = 'Cuenta Activa';
        estadoText.style.color = 'var(--security-green)';
        estadoText.nextElementSibling.textContent = 'El usuario puede acceder al sistema';
    } else {
        estadoText.textContent = 'Cuenta Inactiva';
        estadoText.style.color = 'var(--danger-red)';
        estadoText.nextElementSibling.textContent = 'El usuario NO puede acceder al sistema';
    }
});

// 📧 Validación de email institucional
document.getElementById('email').addEventListener('blur', function() {
    const email = this.value;
    const successMsg = document.getElementById('email-success');
    
    if (email && email.endsWith('@elalto.gob.bo')) {
        successMsg.style.display = 'flex';
        this.classList.add('is-valid');
        this.classList.remove('is-invalid');
    } else if (email) {
        successMsg.style.display = 'none';
        this.classList.add('is-invalid');
        this.classList.remove('is-valid');
    }
});

// 👤 Validación de nombre
document.getElementById('name').addEventListener('input', function() {
    const name = this.value;
    const successMsg = document.getElementById('name-success');
    const regex = /^[A-Za-záéíóúÁÉÍÓÚñÑ\s]*$/;
    
    // Convertir a mayúsculas automáticamente
    this.value = this.value.toUpperCase();
    
    if (name && regex.test(name)) {
        successMsg.style.display = 'flex';
        this.classList.add('is-valid');
        this.classList.remove('is-invalid');
    } else if (name) {
        successMsg.style.display = 'none';
        this.classList.remove('is-valid');
    }
});

// Validación de contraseña
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    if (password.length > 0) {
        const confirmation = document.getElementById('password_confirmation').value;
        if (confirmation && password === confirmation) {
            document.getElementById('password-match').style.display = 'flex';
            document.getElementById('password-mismatch').style.display = 'none';
        }
    }
});
</script>
@endsection