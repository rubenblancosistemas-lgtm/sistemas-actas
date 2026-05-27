<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistema de Gestión de Contratos</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e22ce 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        /* Efecto de partículas de fondo */
        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255,255,255,0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255,255,255,0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            padding: 45px 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s ease-out;
            border-top: 6px solid #c0392b;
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
        
        .login-logo {
            margin-bottom: 25px;
            animation: fadeIn 1s ease-out;
        }
        
        .login-logo img {
            max-width: 200px;
            height: auto;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
            transition: transform 0.3s ease;
        }
        
        .login-logo img:hover {
            transform: scale(1.05);
        }
        
        .login-title {
            color: #2c3e50;
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 35px;
            position: relative;
            padding-bottom: 15px;
        }
        
        .login-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #c0392b, #e74c3c);
            border-radius: 2px;
        }
        
        .form-group {
            margin-bottom: 25px;
            text-align: left;
            position: relative;
        }
        
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid #e0e0e0;
            border-radius: 50px;
            font-size: 1rem;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
            outline: none;
        }
        
        .form-group input:focus {
            border-color: #3498db;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
        }
        
        .form-group input.input-error {
            border-color: #e74c3c;
            background-color: #fff5f5;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .input-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #95a5a6;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }
        
        .form-group input:focus + .input-icon {
            color: #3498db;
        }
        
        .btn-ingresar {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            box-shadow: 0 4px 15px rgba(192, 57, 43, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-ingresar::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-ingresar:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-ingresar:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(192, 57, 43, 0.4);
        }
        
        .btn-ingresar:active {
            transform: translateY(-1px);
        }
        
        .footer-text {
            margin-top: 30px;
            font-size: 0.8rem;
            color: #7f8c8d;
            letter-spacing: 1px;
        }
        
        /* SweetAlert personalizado */
        .swal2-popup {
            border-radius: 15px !important;
            font-family: 'Segoe UI', sans-serif !important;
        }
        
        .swal2-confirm {
            background: linear-gradient(135deg, #c0392b, #e74c3c) !important;
            border-radius: 25px !important;
            padding: 10px 25px !important;
            font-weight: 600 !important;
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }
            
            .login-logo img {
                max-width: 160px;
            }
            
            .login-title {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Logo -->
        <div class="login-logo">
            <img src="{{ asset('imagenes/LOGIN.png') }}" alt="GAMEA - Gobierno Autónomo Municipal de El Alto">
        </div>
        
        <!-- Título -->
        <h2 class="login-title">Gestión de Contratos</h2>
        
        <!-- Formulario -->
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            
            <!-- Usuario -->
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-user me-2"></i>Usuario
                </label>
                <div class="input-wrapper">
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        placeholder="usuario@elalto.gob.bo"
                        required 
                        autofocus
                        autocomplete="email"
                        class="{{ $errors->has('email') ? 'input-error' : '' }}"
                    >
                    <i class="fas fa-envelope input-icon"></i>
                </div>
                @error('email')
                    <div class="text-danger small mt-2" style="font-size: 0.85rem;">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>
            
            <!-- Contraseña -->
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock me-2"></i>Contraseña
                </label>
                <div class="input-wrapper">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                        class="{{ $errors->any() ? 'input-error' : '' }}"
                    >
                    <i class="fas fa-key input-icon"></i>
                </div>
                @error('password')
                    <div class="text-danger small mt-2" style="font-size: 0.85rem;">
                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                    </div>
                @enderror
            </div>
            
            <!-- Mensaje de error general -->
            @if(session('error'))
                <div class="alert alert-danger mb-3" role="alert" style="border-radius: 10px; font-size: 0.9rem;">
                    <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                </div>
            @endif
            
            <!-- Botón Ingresar -->
            <button type="submit" class="btn-ingresar">
                <i class="fas fa-sign-in-alt me-2"></i>INGRESAR
            </button>
        </form>
        
        <!-- Footer -->
        <div class="footer-text">
            © {{ date('Y') }} GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Mostrar errores con SweetAlert2 en español
        @if($errors->any())
            document.addEventListener('DOMContentLoaded', function() {
                // Obtener el primer mensaje de error
                const errorMessage = "{{ $errors->first() }}";
                
                // Traducir mensajes comunes
                let translatedMessage = errorMessage;
                if (errorMessage.includes('These credentials do not match our records')) {
                    translatedMessage = 'Las credenciales ingresadas no son correctas. Por favor, verifica tu usuario y contraseña.';
                } else if (errorMessage.includes('Acceso restringido')) {
                    translatedMessage = errorMessage; // Ya está en español
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Acceso',
                    text: translatedMessage,
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#c0392b',
                    showConfirmButton: true
                });
                
                // Agregar animación de shake a los campos con error
                document.querySelectorAll('.input-error').forEach(input => {
                    input.classList.add('input-error');
                });
            });
        @endif
        
        @if(session('success'))
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: '{{ session('success') }}',
                    confirmButtonColor: '#27ae60',
                    confirmButtonText: 'Aceptar'
                });
            });
        @endif
        
        // Validación en tiempo real
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos requeridos',
                    text: 'Por favor, complete todos los campos.',
                    confirmButtonColor: '#f39c12'
                });
            }
        });
    </script>
</body>
</html>