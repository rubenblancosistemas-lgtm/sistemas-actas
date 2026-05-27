@extends('layouts.app')

@section('contenido')
<style>
    /* 🎨 ESTILOS PREMIUM CON COLORES PASTEL */
    
    /* Tarjetas con fondo pastel y efectos */
    .card-form {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        margin-bottom: 25px;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .card-form:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    /* Colores pastel para cada sección */
    .bg-pastel-blue {
        background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
        border-left: 5px solid #2196f3;
    }
    
    .bg-pastel-green {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-left: 5px solid #4caf50;
    }
    
    .bg-pastel-yellow {
        background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
        border-left: 5px solid #ffc107;
    }
    
    .card-header-form {
        padding: 16px 24px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 2px solid rgba(0,0,0,0.05);
    }
    
    .card-header-form h6 {
        color: #2c3e50;
        font-weight: 700;
        margin: 0;
        font-size: 1.05rem;
        letter-spacing: 0.5px;
    }
    
    .card-header-form i {
        font-size: 1.3rem;
        padding: 8px;
        border-radius: 10px;
        background: rgba(255,255,255,0.6);
    }
    
    .bg-pastel-blue .card-header-form i { color: #1976d2; }
    .bg-pastel-green .card-header-form i { color: #388e3c; }
    .bg-pastel-yellow .card-header-form i { color: #f57c00; }
    
    .form-label {
        font-weight: 600;
        color: #34495e;
        margin-bottom: 8px;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .form-label .required {
        color: #e74c3c;
        font-weight: 700;
    }
    
    .form-control, .form-select {
        border: 2px solid rgba(0,0,0,0.08);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: rgba(255,255,255,0.9);
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.15);
        background-color: #fff;
        outline: none;
    }
    
    /* Validación visual */
    .form-control.is-invalid-custom { 
        border-color: #e74c3c !important; 
        background-color: #fff5f5; 
        animation: shake 0.4s ease;
    }
    
    .form-control.is-valid-custom { 
        border-color: #27ae60 !important; 
        background-color: #f0fff4; 
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }
    
    .invalid-feedback-custom, .valid-feedback-custom {
        display: none;
        width: 100%;
        margin-top: 6px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    .invalid-feedback-custom { 
        color: #e74c3c; 
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .valid-feedback-custom { 
        color: #27ae60; 
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .form-control.is-invalid-custom ~ .invalid-feedback-custom,
    .form-control.is-valid-custom ~ .valid-feedback-custom { 
        display: flex; 
    }
    
    .input-hint {
        font-size: 0.75rem;
        color: #7f8c8d;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
        padding-left: 4px;
    }
    
    .input-hint i {
        color: #3498db;
        font-size: 0.9rem;
    }
    
    /* Botones */
    .btn-update {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
        color: white;
        font-weight: 700;
        padding: 14px 35px;
        border-radius: 50px;
        border: none;
        box-shadow: 0 4px 15px rgba(243, 156, 18, 0.35);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(243, 156, 18, 0.5);
        background: linear-gradient(135deg, #e67e22 0%, #d35400 100%);
        color: white;
    }
    
    .btn-cancel {
        border-radius: 50px;
        padding: 14px 35px;
        font-weight: 600;
        border: 2px solid #95a5a6;
        color: #7f8c8d;
        background: transparent;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-cancel:hover {
        background: #95a5a6;
        color: white;
        border-color: #95a5a6;
    }
    
    /* Panel lateral */
    .panel-clasificacion {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        border: 2px solid #ffb74d;
        border-radius: 16px;
        padding: 20px;
        height: 100%;
    }
    
    .panel-clasificacion .form-label {
        color: #e65100;
    }
    
    /* Animación de entrada */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card-form {
        animation: fadeInUp 0.5s ease forwards;
    }
    
    .card-form:nth-child(2) { animation-delay: 0.1s; }
    .card-form:nth-child(3) { animation-delay: 0.2s; }
</style>

<div class="container-fluid py-4">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-pencil-square me-2 text-warning"></i>Editar Contrato
            </h3>
            <p class="text-muted mb-0 small">Modifique la información del contrato seleccionado.</p>
        </div>
        <a href="{{ route('registros.index') }}" class="btn btn-light border shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Volver al Listado
        </a>
    </div>

    <form id="formContrato" action="{{ route('registros.update', $registro) }}" method="POST" novalidate>
        @csrf
        @method('PUT')

        <div class="row">
            <!-- Columna Principal -->
            <div class="col-lg-8">
                
                <!-- 🔵 Tarjeta 1: Información del Contrato (AZUL PASTEL) -->
                <div class="card card-form bg-pastel-blue">
                    <div class="card-header-form">
                        <i class="bi bi-file-earmark-text"></i>
                        <h6>Información del Contrato</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- N° Contrato -->
                            <div class="col-md-6">
                                <label class="form-label" for="numero_contrato">
                                    <i class="bi bi-hash text-primary"></i>
                                    N° Contrato <span class="required">*</span>
                                </label>
                                <input type="text" name="numero_contrato" id="numero_contrato" 
                                    class="form-control @error('numero_contrato') is-invalid @enderror" 
                                    value="{{ old('numero_contrato', $registro->numero_contrato) }}" 
                                    placeholder="Ej: 001/26" required maxlength="100"
                                    oninput="validarCampoTexto(this, 'numero_contrato')" 
                                    onblur="validarRequerido(this, 'numero_contrato')">
                                <div class="input-hint">
                                    <i class="bi bi-info-circle"></i> Letras, números, guiones, puntos y barras.
                                </div>
                                <div class="invalid-feedback-custom" id="error-numero_contrato">
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                                <div class="valid-feedback-custom">
                                    <i class="bi bi-check-circle"></i> Campo válido
                                </div>
                            </div>

                            <!-- Código de Identificación -->
                            <div class="col-md-6">
                                <label class="form-label" for="codigo_identificacion">
                                    <i class="bi bi-code-slash text-primary"></i>
                                    Código de Identificación <span class="required">*</span>
                                </label>
                                <input type="text" name="codigo_identificacion" id="codigo_identificacion" 
                                    class="form-control @error('codigo_identificacion') is-invalid @enderror" 
                                    value="{{ old('codigo_identificacion', $registro->codigo_identificacion) }}" 
                                    placeholder="Ej: ANPE/SADM-1/O/031/25" required maxlength="150"
                                    oninput="validarCampoTexto(this, 'codigo_identificacion')" 
                                    onblur="validarRequerido(this, 'codigo_identificacion')">
                                <div class="input-hint">
                                    <i class="bi bi-info-circle"></i> Código único del sistema.
                                </div>
                                <div class="invalid-feedback-custom" id="error-codigo_identificacion">
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                                <div class="valid-feedback-custom">
                                    <i class="bi bi-check-circle"></i> Código válido
                                </div>
                            </div>

                            <!-- Objeto / Proyecto -->
                            <div class="col-12 mt-3">
                                <label class="form-label" for="objeto_proyecto">
                                    <i class="bi bi-card-text text-primary"></i>
                                    Objeto / Proyecto <span class="required">*</span>
                                </label>
                                <textarea name="objeto_proyecto" id="objeto_proyecto" 
                                    class="form-control @error('objeto_proyecto') is-invalid @enderror" 
                                    rows="3" placeholder="Describa brevemente el objeto del contrato..." 
                                    required maxlength="500"
                                    oninput="validarCampoTexto(this, 'objeto_proyecto')" 
                                    onblur="validarRequerido(this, 'objeto_proyecto')">{{ old('objeto_proyecto', $registro->objeto_proyecto) }}</textarea>
                                <div class="input-hint">
                                    <i class="bi bi-info-circle"></i> Permite tildes, Ñ, comas y paréntesis.
                                </div>
                                <div class="invalid-feedback-custom" id="error-objeto_proyecto">
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                                <div class="valid-feedback-custom">
                                    <i class="bi bi-check-circle"></i> Campo válido
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🟢 Tarjeta 2: Datos Económicos (VERDE PASTEL) -->
                <div class="card card-form bg-pastel-green">
                    <div class="card-header-form">
                        <i class="bi bi-cash-stack"></i>
                        <h6>Datos Económicos</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Monto -->
                            <div class="col-md-6">
                                <label class="form-label" for="monto">
                                    <i class="bi bi-currency-dollar text-success"></i>
                                    Monto Total (Bs) <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white fw-bold text-success border-end-0">Bs.</span>
                                    <input type="number" name="monto" id="monto" step="0.01" min="0.01"
                                        class="form-control @error('monto') is-invalid @enderror border-start-0" 
                                        value="{{ old('monto', $registro->monto) }}" placeholder="0.00" required
                                        oninput="validarMonto(this)" onblur="validarRequerido(this, 'monto')">
                                </div>
                                <div class="invalid-feedback-custom" id="error-monto">
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                                <div class="valid-feedback-custom">
                                    <i class="bi bi-check-circle"></i> Monto válido
                                </div>
                            </div>

                            <!-- Al Contrato (Referencia) -->
                            <div class="col-md-6">
                                <label class="form-label" for="al_contrato">
                                    <i class="bi bi-link-45deg text-success"></i>
                                    Al Contrato <small class="text-muted fw-normal">(Modificatorios)</small>
                                </label>
                                <input type="text" name="al_contrato" id="al_contrato" 
                                    class="form-control @error('al_contrato') is-invalid @enderror" 
                                    value="{{ old('al_contrato', $registro->al_contrato) }}" 
                                    placeholder="Ej: CONTRATO Nº 016/18" maxlength="255"
                                    oninput="validarCampoTexto(this, 'al_contrato')">
                                <div class="input-hint">
                                    <i class="bi bi-info-circle"></i> Solo para modificatorios. Permite ':' y 'º'.
                                </div>
                                <div class="invalid-feedback-custom" id="error-al_contrato">
                                    <i class="bi bi-exclamation-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🟡 Columna Lateral: Clasificación (AMARILLO PASTEL) -->
            <div class="col-lg-4">
                
                <div class="panel-clasificacion">
                    <div class="d-flex align-items-center mb-4 pb-2 border-bottom" style="border-color: rgba(230, 81, 0, 0.2) !important;">
                        <i class="bi bi-tags-fill fs-4 me-2" style="color: #e65100;"></i>
                        <h6 class="mb-0 fw-bold" style="color: #e65100;">Clasificación</h6>
                    </div>
                    
                    <!-- Tipo de Contrato -->
                    <div class="mb-4">
                        <label class="form-label" for="tipo_contrato_id">
                            <i class="bi bi-collection" style="color: #e65100;"></i>
                            Tipo de Contrato <span class="required">*</span>
                        </label>
                        <select name="tipo_contrato_id" id="tipo_contrato_id" 
                            class="form-select @error('tipo_contrato_id') is-invalid @enderror" required
                            onchange="validarRequerido(this, 'tipo_contrato_id')">
                            <option value="">-- Seleccione --</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}" {{ old('tipo_contrato_id', $registro->tipo_contrato_id) == $tipo->id ? 'selected' : '' }}>
                                    {{ strtoupper($tipo->nombre) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback-custom" id="error-tipo_contrato_id">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>

                    <!-- Empresa -->
                    <div class="mb-4">
                        <label class="form-label" for="empresa_id">
                            <i class="bi bi-building" style="color: #e65100;"></i>
                            Empresa Contratista <span class="required">*</span>
                        </label>
                        <select name="empresa_id" id="empresa_id" 
                            class="form-select @error('empresa_id') is-invalid @enderror" required
                            onchange="validarRequerido(this, 'empresa_id')">
                            <option value="">-- Seleccione --</option>
                            @foreach($empresas as $empresa)
                                <option value="{{ $empresa->id }}" {{ old('empresa_id', $registro->empresa_id) == $empresa->id ? 'selected' : '' }}>
                                    {{ strtoupper($empresa->nombre) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback-custom" id="error-empresa_id">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>
                    
                    <!-- Nota de ayuda -->
                    <div class="alert mt-4 small" style="background: rgba(255,255,255,0.6); border: 1px solid rgba(230, 81, 0, 0.2); color: #bf360c;">
                        <i class="bi bi-shield-check me-1"></i>
                        Verifique que los datos coincidan con los documentos oficiales.
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="mt-4 text-end">
                    <a href="{{ route('registros.index') }}" class="btn btn-cancel me-2">
                        <i class="bi bi-x-lg"></i>Cancelar
                    </a>
                    <button type="submit" class="btn btn-update">
                        <i class="bi bi-save-fill"></i>ACTUALIZAR CONTRATO
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Validación en tiempo real (MANTIENE TU LÓGICA ORIGINAL)
function validarCampoTexto(input, campo) {
    input.value = input.value.toUpperCase();
    let patron;
    switch(campo) {
        case 'numero_contrato':
        case 'codigo_identificacion':
            patron = /^[A-Z0-9Ñ\s\/\-\.\°]*$/;
            break;
        case 'al_contrato':
            patron = /^[A-Z0-9Ñ\s\/\-\.\,\(\)\:\º°]*$/;
            break;
        case 'objeto_proyecto':
            patron = /^[A-Z0-9Ñ\s\.\,\(\)\:\-áéíóúÁÉÍÓÚ]*$/i;
            break;
        default:
            patron = /^[A-Z0-9Ñ\s]*$/;
    }
    
    const valor = input.value;
    const errorDiv = document.getElementById(`error-${campo}`);
    
    if (valor && !patron.test(valor)) {
        input.classList.add('is-invalid-custom');
        input.classList.remove('is-valid-custom');
        if (errorDiv) errorDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Caracteres no permitidos.';
        return false;
    } else if (valor) {
        input.classList.remove('is-invalid-custom');
        input.classList.add('is-valid-custom');
        if (errorDiv) errorDiv.textContent = '';
        return true;
    }
    input.classList.remove('is-invalid-custom', 'is-valid-custom');
    if (errorDiv) errorDiv.textContent = '';
    return true;
}

function validarMonto(input) {
    const valor = parseFloat(input.value);
    const errorDiv = document.getElementById('error-monto');
    
    if (input.value && (isNaN(valor) || valor < 0.01)) {
        input.classList.add('is-invalid-custom');
        input.classList.remove('is-valid-custom');
        if (errorDiv) errorDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> El monto debe ser mayor a cero.';
        return false;
    } else if (valor > 999999999.99) {
        input.classList.add('is-invalid-custom');
        input.classList.remove('is-valid-custom');
        if (errorDiv) errorDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Monto excede el límite.';
        return false;
    } else if (input.value) {
        input.classList.remove('is-invalid-custom');
        input.classList.add('is-valid-custom');
        if (errorDiv) errorDiv.textContent = '';
        return true;
    }
    input.classList.remove('is-invalid-custom', 'is-valid-custom');
    if (errorDiv) errorDiv.textContent = '';
    return true;
}

function validarRequerido(input, campo) {
    const valor = input.value.trim();
    const errorDiv = document.getElementById(`error-${campo}`);
    
    if (!valor) {
        input.classList.add('is-invalid-custom');
        input.classList.remove('is-valid-custom');
        if (errorDiv) errorDiv.innerHTML = '<i class="bi bi-exclamation-circle"></i> Campo obligatorio.';
        return false;
    } else {
        input.classList.remove('is-invalid-custom');
        input.classList.add('is-valid-custom');
        if (errorDiv) errorDiv.textContent = '';
        return true;
    }
}

// Validación al enviar
document.getElementById('formContrato').addEventListener('submit', function(e) {
    let esValido = true;
    const campos = ['numero_contrato', 'codigo_identificacion', 'objeto_proyecto', 'monto', 'empresa_id', 'tipo_contrato_id'];
    
    campos.forEach(campo => {
        const input = document.getElementById(campo);
        if (input && !validarRequerido(input, campo)) esValido = false;
    });
    
    if (!esValido) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: '⚠️ Campos incompletos',
            text: 'Por favor, complete todos los campos obligatorios.',
            confirmButtonColor: '#f39c12'
        });
    }
});

// Mensajes SweetAlert2
@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: '✅ ¡Actualización Exitosa!',
            html: '{!! session('success') !!}',
            confirmButtonColor: '#27ae60',
            timer: 4000,
            timerProgressBar: true
        });
    });
@endif

@if(session('error'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: '❌ Error',
            text: '{{ session('error') }}',
            confirmButtonColor: '#e74c3c'
        });
    });
@endif

@if($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: '⚠️ Error de Validación',
            text: '{{ $errors->first() }}',
            confirmButtonColor: '#e74c3c'
        });
    });
@endif
</script>
@endsection