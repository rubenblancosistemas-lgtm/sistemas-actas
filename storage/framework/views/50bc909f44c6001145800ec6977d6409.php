<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login - Sistema de Legalización | Archivo Central DAC</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary-blue: #1e3c72;
            --secondary-blue: #2a5298;
            --accent-red: #c0392b;
            --gold: #d4af37;
            --gold-light: #f4d03f;
            --purple: #8b5cf6;
            --pink: #ec4899;
            --cyan: #06b6d4;
            --orange: #f97316;
            --text-dark: #2c3e50;
            --text-gray: #5a6c7d;
            --white: #ffffff;
            --gradient-hero: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #1e3c72 100%);
            --gradient-gold: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
            --gradient-vibrant: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #ffd89b 100%);
            --shadow-soft: 0 10px 40px rgba(0,0,0,0.1);
            --shadow-medium: 0 20px 60px rgba(0,0,0,0.15);
            --shadow-hard: 0 30px 90px rgba(0,0,0,0.2);
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            background: #0f172a;
        }
        
        /* Animated Mesh Gradient Background */
        .mesh-gradient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(at 0% 0%, rgba(102, 126, 234, 0.8) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.6) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(6, 182, 212, 0.6) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(139, 92, 246, 0.8) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(249, 115, 22, 0.4) 0px, transparent 50%);
            background-size: 200% 200%;
            z-index: -3;
            animation: meshMove 15s ease infinite;
        }
        
        @keyframes meshMove {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        /* Background Image */
        .bg-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("<?php echo e(asset('imagenes/FONDO_LOGIN.png')); ?>");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            z-index: -2;
            opacity: 0.3;
        }
        
        /* Animated Shapes */
        .shapes-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
            pointer-events: none;
        }
        
        .shape {
            position: absolute;
            filter: blur(50px);
            opacity: 0.6;
            animation: floatShape 20s infinite ease-in-out;
        }
        
        .shape-1 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.6) 0%, transparent 70%);
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }
        
        .shape-2 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.5) 0%, transparent 70%);
            top: 50%;
            right: -50px;
            animation-delay: 5s;
        }
        
        .shape-3 {
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.5) 0%, transparent 70%);
            bottom: -100px;
            left: 30%;
            animation-delay: 10s;
        }
        
        .shape-4 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(249, 115, 22, 0.4) 0%, transparent 70%);
            top: 30%;
            left: 60%;
            animation-delay: 15s;
        }
        
        @keyframes floatShape {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        
        /* Animated Bubbles */
        .bubbles-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
            pointer-events: none;
        }
        
        .bubble {
            position: absolute;
            bottom: -100px;
            background: radial-gradient(circle at 30% 30%, 
                rgba(255, 255, 255, 0.3), 
                rgba(255, 255, 255, 0.05));
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.2);
            animation: rise 15s infinite ease-in;
            opacity: 0;
        }
        
        .bubble:nth-child(1) { width: 80px; height: 80px; left: 10%; animation-duration: 12s; animation-delay: 0s; }
        .bubble:nth-child(2) { width: 120px; height: 120px; left: 25%; animation-duration: 15s; animation-delay: 2s; }
        .bubble:nth-child(3) { width: 60px; height: 60px; left: 40%; animation-duration: 10s; animation-delay: 4s; }
        .bubble:nth-child(4) { width: 100px; height: 100px; left: 55%; animation-duration: 14s; animation-delay: 1s; }
        .bubble:nth-child(5) { width: 70px; height: 70px; left: 70%; animation-duration: 11s; animation-delay: 3s; }
        .bubble:nth-child(6) { width: 90px; height: 90px; left: 85%; animation-duration: 13s; animation-delay: 5s; }
        .bubble:nth-child(7) { width: 50px; height: 50px; left: 15%; animation-duration: 9s; animation-delay: 6s; }
        .bubble:nth-child(8) { width: 110px; height: 110px; left: 60%; animation-duration: 16s; animation-delay: 7s; }
        
        @keyframes rise {
            0% {
                bottom: -100px;
                transform: translateX(0) scale(0.5) rotate(0deg);
                opacity: 0;
            }
            20% { opacity: 0.6; }
            50% {
                transform: translateX(20px) scale(1) rotate(180deg);
                opacity: 0.4;
            }
            80% { opacity: 0.3; }
            100% {
                bottom: 110vh;
                transform: translateX(-20px) scale(0.8) rotate(360deg);
                opacity: 0;
            }
        }
        
        /* Main Container */
        .main-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 60px;
            position: relative;
        }
        
        .container-custom {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 80px;
            align-items: center;
        }
        
        /* Left Side - Branding & Info */
        .branding-section {
            animation: fadeInLeft 1s ease-out;
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .escudo-wrapper {
            margin-bottom: 40px;
            animation: float 3s ease-in-out infinite;
            position: relative;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(2deg); }
        }
        
        .escudo-wrapper::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 250px;
            height: 250px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.4) 0%, transparent 70%);
            border-radius: 50%;
            z-index: -1;
            animation: glow 3s ease-in-out infinite;
        }
        
        @keyframes glow {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
            50% { transform: translate(-50%, -50%) scale(1.3); opacity: 0.8; }
        }
        
        .escudo-wrapper img {
            width: 280px;
            height: auto;
            filter: drop-shadow(0 15px 40px rgba(0,0,0,0.4));
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .escudo-wrapper:hover img {
            transform: scale(1.05) rotate(5deg);
            filter: drop-shadow(0 20px 50px rgba(0,0,0,0.5));
        }

        /*TABLE*/
        @media (max-width: 1200px) {
            .escudo-wrapper img {
                width: 220px;
            }
        }

        /*mobile*/
        @media (max-width: 768px){
            .escudo-wrapper img {
                width: 160px;
            }
        } 
        
        .system-title {
            font-size: 4rem;
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff 0%, #f4d03f 50%, #ffffff 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 3px;
            line-height: 1.1;
            animation: shimmer 3s linear infinite;
            text-shadow: 0 0 40px rgba(244, 208, 63, 0.3);
        }
        
        @keyframes shimmer {
            to { background-position: 200% center; }
        }
        
        .system-subtitle {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold-light);
            margin-bottom: 25px;
            letter-spacing: 5px;
            text-transform: uppercase;
            position: relative;
            display: inline-block;
            animation: slideIn 1s ease-out 0.3s both;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .system-subtitle::before,
        .system-subtitle::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
        }
        
        .system-subtitle::before {
            right: calc(100% + 25px);
        }
        
        .system-subtitle::after {
            left: calc(100% + 25px);
        }
        
        .system-description {
            font-size: 1.2rem;
            color: rgba(255,255,255,0.9);
            line-height: 1.8;
            margin-bottom: 50px;
            font-weight: 400;
            max-width: 600px;
            animation: fadeIn 1s ease-out 0.6s both;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-top: 40px;
        }
        
        .feature-item {
            text-align: center;
            padding: 25px 15px;
            animation: fadeInUp 0.8s ease-out both;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .feature-item:nth-child(1) { animation-delay: 0.1s; }
        .feature-item:nth-child(2) { animation-delay: 0.2s; }
        .feature-item:nth-child(3) { animation-delay: 0.3s; }
        .feature-item:nth-child(4) { animation-delay: 0.4s; }
        
        .feature-item:hover {
            transform: translateY(-10px) scale(1.05);
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--gold);
            box-shadow: 0 20px 40px rgba(212, 175, 55, 0.3);
        }
        
        .feature-item:hover .feature-circle {
            border-color: var(--gold-light);
            box-shadow: 0 0 40px rgba(212, 175, 55, 0.8),
                        inset 0 0 30px rgba(212, 175, 55, 0.3);
            transform: scale(1.1) rotate(360deg);
        }
        
        .feature-item:hover .feature-circle i {
            color: var(--gold-light);
            transform: scale(1.2);
        }
        
        .feature-item:hover .feature-title {
            color: var(--gold-light);
            transform: scale(1.05);
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .feature-circle {
            width: 90px;
            height: 90px;
            margin: 0 auto 20px;
            border: 3px solid var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            transition: all 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        
        .feature-circle::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.2) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .feature-item:hover .feature-circle::before {
            opacity: 1;
        }
        
        .feature-circle i {
            font-size: 2.2rem;
            color: var(--gold);
            transition: all 0.4s ease;
            z-index: 1;
        }
        
        .feature-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: all 0.3s ease;
        }
        
        .feature-text {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.5;
            font-weight: 400;
        }
        
        /* Right Side - Login Card - PREMIUM DESIGN */
        .login-section {
            animation: fadeInRight 1s ease-out 0.5s both;
            position: relative;
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(40px);
            border-radius: 40px;
            padding: 60px 50px;
            box-shadow: 
                0 40px 120px rgba(0,0,0,0.3),
                0 0 0 1px rgba(255, 255, 255, 0.1) inset;
            position: relative;
            overflow: hidden;
            transition: transform 0.4s ease;
        }
        
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--gold), var(--purple), var(--pink), var(--cyan), var(--gold));
            background-size: 300% 100%;
            animation: gradientFlow 3s linear infinite;
        }
        
        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            100% { background-position: 300% 50%; }
        }
        
        .login-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.08) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 45px;
            position: relative;
            z-index: 1;
        }
        
        .login-icon-wrapper {
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 
                0 15px 40px rgba(102, 126, 234, 0.4),
                0 0 0 10px rgba(102, 126, 234, 0.1);
            position: relative;
            animation: pulse 2s ease-in-out infinite;
        }
        
        .login-icon-wrapper::before {
            content: '';
            position: absolute;
            top: -10px;
            left: -10px;
            right: -10px;
            bottom: -10px;
            border-radius: 50%;
            border: 2px solid transparent;
            border-top-color: var(--gold);
            border-right-color: var(--pink);
            animation: spin 3s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0%, 100% { 
                box-shadow: 
                    0 15px 40px rgba(102, 126, 234, 0.4),
                    0 0 0 10px rgba(102, 126, 234, 0.1);
                transform: scale(1);
            }
            50% { 
                box-shadow: 
                    0 20px 50px rgba(102, 126, 234, 0.6),
                    0 0 0 20px rgba(102, 126, 234, 0.05);
                transform: scale(1.05);
            }
        }
        
        .login-icon-wrapper i {
            font-size: 3rem;
            color: var(--white);
            z-index: 1;
        }
        
        /* Iconos específicos para recuperación */
        .recover-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
            box-shadow: 
                0 15px 40px rgba(240, 147, 251, 0.4),
                0 0 0 10px rgba(240, 147, 251, 0.1) !important;
        }
        
        .recover-icon::before {
            border-top-color: var(--pink) !important;
            border-right-color: var(--orange) !important;
        }
        
        .reset-icon {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
            box-shadow: 
                0 15px 40px rgba(79, 172, 254, 0.4),
                0 0 0 10px rgba(79, 172, 254, 0.1) !important;
        }
        
        .reset-icon::before {
            border-top-color: var(--cyan) !important;
            border-right-color: var(--purple) !important;
        }
        
        .login-title {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--purple) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .login-subtitle {
            font-size: 1rem;
            color: var(--text-gray);
            font-weight: 500;
        }
        
        .form-content {
            position: relative;
            z-index: 1;
        }
        
        .form-group {
            margin-bottom: 30px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s ease;
        }
        
        .input-group-custom {
            position: relative;
        }
        
        .input-group-custom i {
            position: absolute;
            left: 22px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-gray);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            z-index: 2;
        }
        
        .form-control {
            width: 100%;
            padding: 18px 25px 18px 60px;
            border: 2px solid #e8ecf1;
            border-radius: 16px;
            font-size: 1rem;
            background: #f8fafc;
            transition: all 0.3s ease;
            outline: none;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-control:focus {
            border-color: var(--purple);
            background: var(--white);
            box-shadow: 
                0 0 0 6px rgba(139, 92, 246, 0.1),
                0 10px 30px rgba(139, 92, 246, 0.2);
            transform: translateY(-2px);
        }
        
        .form-control:focus + i {
            color: var(--purple);
            transform: translateY(-50%) scale(1.1);
        }
        
        .form-control:focus ~ label {
            color: var(--purple);
            transform: translateY(-2px);
        }
        
        .btn-login {
            width: 100%;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            background-size: 200% 200%;
            color: var(--white);
            border: none;
            border-radius: 16px;
            font-size: 1.15rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            cursor: pointer;
            transition: all 0.4s ease;
            margin-top: 15px;
            box-shadow: 
                0 15px 40px rgba(102, 126, 234, 0.4),
                0 0 0 0 rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
            animation: gradientShift 3s ease infinite;
        }
        
        /* Botones específicos de recuperación */
        .btn-recover {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 50%, #ff6b9d 100%) !important;
            box-shadow: 0 15px 40px rgba(240, 147, 251, 0.4) !important;
        }
        
        .btn-recover:hover {
            box-shadow: 
                0 20px 50px rgba(240, 147, 251, 0.5),
                0 0 0 10px rgba(240, 147, 251, 0.1) !important;
        }
        
        .btn-reset {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 50%, #43e97b 100%) !important;
            box-shadow: 0 15px 40px rgba(79, 172, 254, 0.4) !important;
        }
        
        .btn-reset:hover {
            box-shadow: 
                0 20px 50px rgba(79, 172, 254, 0.5),
                0 0 0 10px rgba(79, 172, 254, 0.1) !important;
        }
        
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-login:hover::before {
            width: 400px;
            height: 400px;
        }
        
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 
                0 20px 50px rgba(102, 126, 234, 0.5),
                0 0 0 10px rgba(102, 126, 234, 0.1);
        }
        
        .btn-login:active {
            transform: translateY(-1px);
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 30px;
            position: relative;
            z-index: 1;
        }
        
        .forgot-password a {
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            position: relative;
            cursor: pointer;
        }
        
        .forgot-password a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--purple), var(--pink));
            transition: width 0.3s ease;
        }
        
        .forgot-password a:hover {
            color: var(--purple);
        }
        
        .forgot-password a:hover::after {
            width: 100%;
        }
        
        .footer-copy {
            text-align: center;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 2px solid #e8ecf1;
            font-size: 0.85rem;
            color: var(--text-gray);
            font-weight: 600;
            position: relative;
            z-index: 1;
        }
        
        /* Alert Styles */
        .alert-custom {
            border-radius: 16px;
            border: none;
            padding: 18px 25px;
            font-size: 0.95rem;
            margin-bottom: 25px;
            animation: shake 0.5s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .alert-info-custom {
            border-radius: 16px;
            border: none;
            padding: 18px 25px;
            font-size: 0.9rem;
            margin-bottom: 25px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            color: var(--primary-blue);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.1);
        }
        
        .alert-warning-custom {
            border-radius: 16px;
            border: none;
            padding: 18px 25px;
            font-size: 0.9rem;
            margin-bottom: 25px;
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.15), rgba(255, 152, 0, 0.15));
            color: #f57c00;
            box-shadow: 0 10px 30px rgba(255, 193, 7, 0.15);
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        /* Icono de éxito */
        .success-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: successPop 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 
                0 20px 50px rgba(16, 185, 129, 0.4),
                0 0 0 15px rgba(16, 185, 129, 0.1);
            position: relative;
        }
        
        .success-icon::before {
            content: '';
            position: absolute;
            top: -15px;
            left: -15px;
            right: -15px;
            bottom: -15px;
            border-radius: 50%;
            border: 2px solid transparent;
            border-top-color: #10b981;
            animation: spin 2s linear infinite;
        }
        
        .success-icon i {
            font-size: 4rem;
            color: white;
        }
        
        @keyframes successPop {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); opacity: 1; }
        }
        
        /* Toggle password */
        .toggle-password {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-gray);
            cursor: pointer;
            padding: 8px;
            transition: all 0.3s;
            z-index: 3;
            border-radius: 8px;
        }
        
        .toggle-password:hover {
            color: var(--purple);
            background: rgba(139, 92, 246, 0.1);
            transform: translateY(-50%) scale(1.1);
        }
        
        /* Barra de fortaleza de contraseña */
        .password-strength {
            margin-top: 12px;
        }
        
        .strength-bar {
            height: 6px;
            background: #e8ecf1;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 8px;
        }
        
        #strengthFill {
            width: 0%;
            height: 100%;
            transition: all 0.4s ease;
            border-radius: 3px;
        }
        
        #strengthFill.weak { width: 25%; background: linear-gradient(90deg, #dc3545, #ff6b6b); }
        #strengthFill.fair { width: 50%; background: linear-gradient(90deg, #ffc107, #ffdb4d); }
        #strengthFill.good { width: 75%; background: linear-gradient(90deg, #17a2b8, #4facfe); }
        #strengthFill.strong { width: 100%; background: linear-gradient(90deg, #28a745, #43e97b); }
        
        .strength-text {
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .strength-text.weak { color: #dc3545; }
        .strength-text.fair { color: #ffc107; }
        .strength-text.good { color: #17a2b8; }
        .strength-text.strong { color: #28a745; }
        
        /* Password requirements */
        .password-requirements {
            margin-top: 15px;
            padding: 15px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e8ecf1;
        }
        
        .password-requirements h6 {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .requirement {
            font-size: 0.8rem;
            color: var(--text-gray);
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        
        .requirement i {
            font-size: 0.75rem;
            transition: all 0.3s;
        }
        
        .requirement.met {
            color: #28a745;
        }
        
        .requirement.met i {
            color: #28a745;
        }
        
        .requirement.unmet i {
            color: #dc3545;
        }
        
        /* Animaciones de transición */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        .slide-in {
            animation: slideIn 0.5s ease;
        }
        
        /* Back button */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--text-gray);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 12px;
            transition: all 0.3s;
            cursor: pointer;
            border: 2px solid #e8ecf1;
            background: transparent;
        }
        
        .back-btn:hover {
            color: var(--purple);
            border-color: var(--purple);
            background: rgba(139, 92, 246, 0.05);
            transform: translateX(-5px);
        }
        
        /* Email display */
        .email-display {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 700;
            color: var(--primary-blue);
            display: inline-block;
            margin: 10px 0;
            border: 2px solid rgba(102, 126, 234, 0.2);
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .container-custom {
                grid-template-columns: 1fr;
                gap: 60px;
            }
            
            .branding-section {
                text-align: center;
            }
            
            .system-title {
                font-size: 3rem;
            }
            
            .system-subtitle {
                font-size: 1.4rem;
            }
            
            .system-subtitle::before,
            .system-subtitle::after {
                display: none;
            }
            
            .system-description {
                margin: 0 auto 40px;
            }
            
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                max-width: 600px;
                margin: 0 auto;
            }
            
            .main-wrapper {
                padding: 40px 30px;
            }
        }
        
        @media (max-width: 768px) {
            .system-title {
                font-size: 2.2rem;
            }
            
            .system-subtitle {
                font-size: 1.1rem;
            }
            
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .feature-circle {
                width: 75px;
                height: 75px;
            }
            
            .feature-circle i {
                font-size: 1.8rem;
            }
            
            .feature-title {
                font-size: 0.85rem;
            }
            
            .feature-text {
                font-size: 0.75rem;
            }
            
            .login-card {
                padding: 40px 30px;
            }
            
            .login-icon-wrapper {
                width: 80px;
                height: 80px;
            }
            
            .login-icon-wrapper i {
                font-size: 2.2rem;
            }
            
            .success-icon {
                width: 90px;
                height: 90px;
            }
            
            .success-icon i {
                font-size: 3rem;
            }
            
            .login-title {
                font-size: 1.5rem;
            }
        }
        
        /* Loading Animation */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: var(--white);
            animation: spin 1s ease-in-out infinite;
        }
        
        /* Timer para reenvío */
        .resend-timer {
            font-size: 0.85rem;
            color: var(--text-gray);
            margin-top: 15px;
        }
        
        .resend-link {
            color: var(--purple);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .resend-link:hover {
            color: var(--pink);
            text-decoration: underline;
        }
        
        .resend-link.disabled {
            color: var(--text-gray);
            cursor: not-allowed;
            opacity: 0.6;
        }
    </style>
</head>
<body>
    <!-- Mesh Gradient Background -->
    <div class="mesh-gradient"></div>
    
    <!-- Background Image -->
    <div class="bg-image"></div>
    
    <!-- Animated Shapes -->
    <div class="shapes-container">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>
    
    <!-- Animated Bubbles -->
    <div class="bubbles-container">
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
    </div>
    
    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <div class="container-custom">
            <!-- Left Side - Branding & Features -->
            <div class="branding-section">
                <!-- Escudo -->
                <div class="escudo-wrapper">
                    <img src="<?php echo e(asset('imagenes/ESCUDO.webp')); ?>" alt="Escudo Ciudad de El Alto">
                </div>
                
                <!-- Título del Sistema -->
                <h1 class="system-title">SISTEMA DE LEGALIZACIÓN</h1>
                <h2 class="system-subtitle">ARCHIVO CENTRAL - DAC</h2>
                
                <!-- Descripción -->
                <p class="system-description">
                    Plataforma digital para la gestión, custodia y legalización de documentos oficiales de la Municipalidad.
                </p>
                
                <!-- Features Grid -->
                <div class="features-grid">
                    <!-- SEGURIDAD -->
                    <div class="feature-item">
                        <div class="feature-circle">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">SEGURIDAD</h3>
                        <p class="feature-text">Garantizamos la validez y autenticidad de los documentos.</p>
                    </div>
                    
                    <!-- CUSTODIA -->
                    <div class="feature-item">
                        <div class="feature-circle">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h3 class="feature-title">CUSTODIA</h3>
                        <p class="feature-text">Protegemos la información para las futuras generaciones.</p>
                    </div>
                    
                    <!-- ORGANIZACIÓN -->
                    <div class="feature-item">
                        <div class="feature-circle">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h3 class="feature-title">ORGANIZACIÓN</h3>
                        <p class="feature-text">Documentación ordenada para un mejor servicio y consulta.</p>
                    </div>
                    
                    <!-- EFICIENCIA -->
                    <div class="feature-item">
                        <div class="feature-circle">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="feature-title">EFICIENCIA</h3>
                        <p class="feature-text">Procesos ágiles, seguros y transparentes.</p>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Forms Container -->
            <div class="login-section" id="formsContainer">
                
                <!-- ========== LOGIN FORM ========== -->
                <div class="login-card" id="loginCard">
                    <div class="login-header">
                        <div class="login-icon-wrapper">
                            <i class="fas fa-user-lock"></i>
                        </div>
                        <h3 class="login-title">INICIAR SESIÓN</h3>
                        <p class="login-subtitle">Ingrese sus credenciales para continuar</p>
                    </div>
                    
                    <div class="form-content">
                        <form method="POST" action="<?php echo e(route('login')); ?>" id="loginForm">
                            <?php echo csrf_field(); ?>
                            
                            <!-- Email Field -->
                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-user me-2"></i>Usuario
                                </label>
                                <div class="input-group-custom">
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        value="<?php echo e(old('email')); ?>" 
                                        placeholder="usuario@elalto.gob.bo"
                                        required 
                                        autofocus
                                        autocomplete="email"
                                        class="form-control <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>"
                                    >
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            
                            <!-- Password Field -->
                            <div class="form-group">
                                <label for="password">
                                    <i class="fas fa-lock me-2"></i>Contraseña
                                </label>
                                <div class="input-group-custom">
                                    <input 
                                        type="password" 
                                        id="password" 
                                        name="password" 
                                        placeholder="••••••••"
                                        required
                                        autocomplete="current-password"
                                        class="form-control <?php echo e($errors->has('password') ? 'is-invalid' : ''); ?>"
                                    >
                                    <i class="fas fa-key"></i>
                                    <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback d-block mt-2">
                                        <i class="fas fa-exclamation-circle me-1"></i><?php echo e($message); ?>

                                    </div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            
                            <!-- Error Alert -->
                            <?php if(session('error')): ?>
                                <div class="alert alert-danger alert-custom" role="alert">
                                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

                                </div>
                            <?php endif; ?>
                            
                            <!-- Submit Button -->
                            <button type="submit" class="btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i>INGRESAR
                            </button>
                        </form>
                        
                        <!-- Forgot Password -->
                        <div class="forgot-password">
                            <a onclick="showRecover()">
                                <i class="fas fa-key"></i>
                                ¿Olvidaste tu contraseña?
                            </a>
                        </div>
                        
                        <!-- Footer -->
                        <div class="footer-copy">
                            © <?php echo e(date('Y')); ?> GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO
                        </div>
                    </div>
                </div>
                
                <!-- ========== RECOVER PASSWORD FORM ========== -->
                <div class="login-card" id="recoverCard" style="display: none;">
                    <div class="login-header">
                        <div class="login-icon-wrapper recover-icon">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>
                        <h3 class="login-title">RECUPERAR CONTRASEÑA</h3>
                        <p class="login-subtitle">Restablece tu acceso de forma segura</p>
                    </div>
                    
                    <div class="form-content">
                        <!-- Paso 1: Solicitar email -->
                        <div id="recoverStep1">
                            <div class="alert-info-custom">
                                <i class="fas fa-info-circle me-2"></i>
                                <small>Ingresa tu correo electrónico y te enviaremos un enlace seguro para restablecer tu contraseña.</small>
                            </div>
                            
                            <form id="recoverForm" method="POST" action="<?php echo e(route('password.email')); ?>">
                                <?php echo csrf_field(); ?>
                                
                                <div class="form-group">
                                    <label for="recoverEmail">
                                        <i class="fas fa-envelope me-2"></i>Correo Electrónico
                                    </label>
                                    <div class="input-group-custom">
                                        <input 
                                            type="email" 
                                            id="recoverEmail" 
                                            name="email" 
                                            placeholder="usuario@elalto.gob.bo"
                                            required 
                                            autofocus
                                            autocomplete="email"
                                            class="form-control"
                                        >
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn-login btn-recover">
                                    <i class="fas fa-paper-plane me-2"></i>ENVIAR ENLACE DE RECUPERACIÓN
                                </button>
                            </form>
                            
                            <div class="text-center mt-4">
                                <button onclick="showLogin()" class="back-btn">
                                    <i class="fas fa-arrow-left"></i>
                                    Volver al inicio de sesión
                                </button>
                            </div>
                        </div>
                        
                        <!-- Paso 2: Confirmación de envío -->
                        <div id="recoverStep2" style="display: none;">
                            <div class="text-center py-3">
                                <div class="success-icon">
                                    <i class="fas fa-check"></i>
                                </div>
                                <h4 class="mb-3" style="color: var(--primary-blue); font-weight: 800; font-size: 1.5rem;">
                                    ¡Correo Enviado!
                                </h4>
                                <p class="text-muted mb-3" style="font-size: 0.95rem;">
                                    Hemos enviado un enlace de recuperación a:
                                </p>
                                <div class="email-display" id="emailSent">
                                    <i class="fas fa-envelope me-2"></i>
                                    <span id="emailSentText"></span>
                                </div>
                                
                                <div class="alert-warning-custom mt-4">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <small>Revisa tu bandeja de entrada y la carpeta de spam. El enlace expira en 60 minutos.</small>
                                </div>
                                
                                <div class="resend-timer" id="resendTimer">
                                    <span id="timerText">Puedes reenviar en <strong id="countdown">60</strong> segundos</span>
                                    <a class="resend-link disabled" id="resendLink" style="display: none;" onclick="resendEmail()">
                                        <i class="fas fa-redo me-1"></i> Reenviar correo
                                    </a>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <button onclick="showLogin()" class="back-btn">
                                    <i class="fas fa-arrow-left"></i>
                                    Volver al inicio de sesión
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- ========== RESET PASSWORD FORM ========== -->
                <div class="login-card" id="resetCard" style="display: none;">
                    <div class="login-header">
                        <div class="login-icon-wrapper reset-icon">
                            <i class="fas fa-lock-open"></i>
                        </div>
                        <h3 class="login-title">NUEVA CONTRASEÑA</h3>
                        <p class="login-subtitle">Crea una contraseña segura</p>
                    </div>
                    
                    <div class="form-content">
                        <form id="resetForm" method="POST" action="<?php echo e(route('password.update')); ?>">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="token" id="resetToken" value="<?php echo e(request('token')); ?>">
                            <input type="hidden" name="email" id="resetEmail" value="<?php echo e(request('email')); ?>">
                            
                            <!-- Nueva Contraseña -->
                            <div class="form-group">
                                <label for="newPassword">
                                    <i class="fas fa-lock me-2"></i>Nueva Contraseña
                                </label>
                                <div class="input-group-custom">
                                    <input 
                                        type="password" 
                                        id="newPassword" 
                                        name="password" 
                                        placeholder="Mínimo 8 caracteres"
                                        required 
                                        autocomplete="new-password"
                                        class="form-control"
                                    >
                                    <i class="fas fa-lock"></i>
                                    <button type="button" class="toggle-password" onclick="togglePassword('newPassword', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                
                                <!-- Barra de fortaleza -->
                                <div class="password-strength">
                                    <div class="strength-bar">
                                        <div id="strengthFill"></div>
                                    </div>
                                    <div class="strength-text" id="strengthText">
                                        <i class="fas fa-circle"></i>
                                        <span>Ingresa una contraseña</span>
                                    </div>
                                </div>
                                
                                <!-- Requisitos -->
                                <div class="password-requirements">
                                    <h6><i class="fas fa-list-check me-1"></i> Requisitos de seguridad</h6>
                                    <div class="requirement unmet" id="req-length">
                                        <i class="fas fa-circle"></i>
                                        <span>Mínimo 8 caracteres</span>
                                    </div>
                                    <div class="requirement unmet" id="req-upper">
                                        <i class="fas fa-circle"></i>
                                        <span>Al menos una mayúscula (A-Z)</span>
                                    </div>
                                    <div class="requirement unmet" id="req-lower">
                                        <i class="fas fa-circle"></i>
                                        <span>Al menos una minúscula (a-z)</span>
                                    </div>
                                    <div class="requirement unmet" id="req-number">
                                        <i class="fas fa-circle"></i>
                                        <span>Al menos un número (0-9)</span>
                                    </div>
                                    <div class="requirement unmet" id="req-special">
                                        <i class="fas fa-circle"></i>
                                        <span>Al menos un carácter especial (!@#$%)</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Confirmar Contraseña -->
                            <div class="form-group">
                                <label for="confirmPassword">
                                    <i class="fas fa-lock me-2"></i>Confirmar Contraseña
                                </label>
                                <div class="input-group-custom">
                                    <input 
                                        type="password" 
                                        id="confirmPassword" 
                                        name="password_confirmation" 
                                        placeholder="Repite la contraseña"
                                        required
                                        autocomplete="new-password"
                                        class="form-control"
                                    >
                                    <i class="fas fa-lock"></i>
                                    <button type="button" class="toggle-password" onclick="togglePassword('confirmPassword', this)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div id="passwordMatch" style="display: none;" class="mt-2">
                                    <small class="text-success" style="font-weight: 600;">
                                        <i class="fas fa-check-circle me-1"></i>Las contraseñas coinciden
                                    </small>
                                </div>
                                <div id="passwordMismatch" style="display: none;" class="mt-2">
                                    <small class="text-danger" style="font-weight: 600;">
                                        <i class="fas fa-times-circle me-1"></i>Las contraseñas no coinciden
                                    </small>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn-login btn-reset" id="resetBtn">
                                <i class="fas fa-save me-2"></i>GUARDAR NUEVA CONTRASEÑA
                            </button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <button onclick="showLogin()" class="back-btn">
                                <i class="fas fa-arrow-left"></i>
                                Volver al inicio de sesión
                            </button>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // ==========================================
        // FUNCIONES DE NAVEGACIÓN ENTRE FORMULARIOS
        // ==========================================
        
        function showLogin() {
            document.getElementById('recoverCard').style.display = 'none';
            document.getElementById('resetCard').style.display = 'none';
            document.getElementById('loginCard').style.display = 'block';
            document.getElementById('loginCard').classList.add('fade-in');
            
            // Reset recover form
            document.getElementById('recoverStep1').style.display = 'block';
            document.getElementById('recoverStep2').style.display = 'none';
            document.getElementById('recoverForm').reset();
        }
        
        function showRecover() {
            document.getElementById('loginCard').style.display = 'none';
            document.getElementById('resetCard').style.display = 'none';
            document.getElementById('recoverCard').style.display = 'block';
            document.getElementById('recoverCard').classList.add('fade-in');
        }
        
        function showReset() {
            document.getElementById('loginCard').style.display = 'none';
            document.getElementById('recoverCard').style.display = 'none';
            document.getElementById('resetCard').style.display = 'block';
            document.getElementById('resetCard').classList.add('fade-in');
        }
        
        // ==========================================
        // TOGGLE PASSWORD VISIBILITY
        // ==========================================
        
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        
        // ==========================================
        // PASSWORD STRENGTH CHECKER
        // ==========================================
        
        const newPasswordInput = document.getElementById('newPassword');
        if (newPasswordInput) {
            newPasswordInput.addEventListener('input', function(e) {
                const password = e.target.value;
                const strengthFill = document.getElementById('strengthFill');
                const strengthText = document.getElementById('strengthText');
                
                // Check requirements
                const hasLength = password.length >= 8;
                const hasUpper = /[A-Z]/.test(password);
                const hasLower = /[a-z]/.test(password);
                const hasNumber = /[0-9]/.test(password);
                const hasSpecial = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);
                
                // Update requirement indicators
                updateRequirement('req-length', hasLength);
                updateRequirement('req-upper', hasUpper);
                updateRequirement('req-lower', hasLower);
                updateRequirement('req-number', hasNumber);
                updateRequirement('req-special', hasSpecial);
                
                // Calculate strength
                let strength = 0;
                if (hasLength) strength++;
                if (hasUpper) strength++;
                if (hasLower) strength++;
                if (hasNumber) strength++;
                if (hasSpecial) strength++;
                
                // Update strength bar
                strengthFill.className = '';
                strengthText.className = 'strength-text';
                
                if (password.length === 0) {
                    strengthText.innerHTML = '<i class="fas fa-circle"></i><span>Ingresa una contraseña</span>';
                } else if (strength <= 1) {
                    strengthFill.classList.add('weak');
                    strengthText.classList.add('weak');
                    strengthText.innerHTML = '<i class="fas fa-shield-alt"></i><span>Muy débil</span>';
                } else if (strength === 2) {
                    strengthFill.classList.add('fair');
                    strengthText.classList.add('fair');
                    strengthText.innerHTML = '<i class="fas fa-shield-alt"></i><span>Débil</span>';
                } else if (strength === 3 || strength === 4) {
                    strengthFill.classList.add('good');
                    strengthText.classList.add('good');
                    strengthText.innerHTML = '<i class="fas fa-shield-alt"></i><span>Buena</span>';
                } else {
                    strengthFill.classList.add('strong');
                    strengthText.classList.add('strong');
                    strengthText.innerHTML = '<i class="fas fa-shield-alt"></i><span>¡Excelente!</span>';
                }
                
                // Check match with confirm
                checkPasswordMatch();
            });
        }
        
        function updateRequirement(id, met) {
            const req = document.getElementById(id);
            if (met) {
                req.classList.remove('unmet');
                req.classList.add('met');
                req.querySelector('i').classList.remove('fa-circle');
                req.querySelector('i').classList.add('fa-check-circle');
            } else {
                req.classList.remove('met');
                req.classList.add('unmet');
                req.querySelector('i').classList.remove('fa-check-circle');
                req.querySelector('i').classList.add('fa-circle');
            }
        }
        
        // ==========================================
        // PASSWORD MATCH CHECKER
        // ==========================================
        
        const confirmPasswordInput = document.getElementById('confirmPassword');
        if (confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', checkPasswordMatch);
        }
        
        function checkPasswordMatch() {
            const password = document.getElementById('newPassword')?.value || '';
            const confirm = document.getElementById('confirmPassword')?.value || '';
            const matchDiv = document.getElementById('passwordMatch');
            const mismatchDiv = document.getElementById('passwordMismatch');
            
            if (confirm.length === 0) {
                matchDiv.style.display = 'none';
                mismatchDiv.style.display = 'none';
            } else if (password === confirm) {
                matchDiv.style.display = 'block';
                mismatchDiv.style.display = 'none';
            } else {
                matchDiv.style.display = 'none';
                mismatchDiv.style.display = 'block';
            }
        }
        
        // ==========================================
        // RECOVER FORM SUBMIT
        // ==========================================
        
        const recoverForm = document.getElementById('recoverForm');
        if (recoverForm) {
            recoverForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const email = document.getElementById('recoverEmail').value;
                
                if (!email) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campo requerido',
                        text: 'Por favor, ingresa tu correo electrónico.',
                        confirmButtonColor: '#f093fb'
                    });
                    return;
                }
                
                // Mostrar loading
                Swal.fire({
                    title: 'Enviando correo...',
                    html: 'Por favor espera un momento',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Simular envío (reemplazar con AJAX real)
                setTimeout(() => {
                    Swal.close();
                    
                    // Mostrar paso 2
                    document.getElementById('recoverStep1').style.display = 'none';
                    document.getElementById('recoverStep2').style.display = 'block';
                    document.getElementById('recoverStep2').classList.add('fade-in');
                    document.getElementById('emailSentText').textContent = email;
                    
                    // Iniciar countdown
                    startCountdown();
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Correo Enviado!',
                        text: 'Revisa tu bandeja de entrada para continuar.',
                        confirmButtonColor: '#10b981',
                        timer: 3000,
                        timerProgressBar: true
                    });
                }, 2000);
                
                // Aquí iría el envío real:
                // this.submit();
            });
        }
        
        // ==========================================
        // COUNTDOWN TIMER
        // ==========================================
        
        let countdownInterval;
        
        function startCountdown() {
            let seconds = 60;
            const countdownEl = document.getElementById('countdown');
            const timerText = document.getElementById('timerText');
            const resendLink = document.getElementById('resendLink');
            
            resendLink.style.display = 'none';
            timerText.style.display = 'inline';
            
            countdownInterval = setInterval(() => {
                seconds--;
                countdownEl.textContent = seconds;
                
                if (seconds <= 0) {
                    clearInterval(countdownInterval);
                    timerText.style.display = 'none';
                    resendLink.style.display = 'inline';
                    resendLink.classList.remove('disabled');
                }
            }, 1000);
        }
        
        function resendEmail() {
            const resendLink = document.getElementById('resendLink');
            if (resendLink.classList.contains('disabled')) return;
            
            Swal.fire({
                icon: 'info',
                title: 'Reenviando correo...',
                timer: 2000,
                timerProgressBar: true,
                showConfirmButton: false
            }).then(() => {
                startCountdown();
                Swal.fire({
                    icon: 'success',
                    title: '¡Correo Reenviado!',
                    timer: 2000,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            });
        }
        
        // ==========================================
        // RESET FORM SUBMIT
        // ==========================================
        
        const resetForm = document.getElementById('resetForm');
        if (resetForm) {
            resetForm.addEventListener('submit', function(e) {
                const password = document.getElementById('newPassword').value;
                const confirm = document.getElementById('confirmPassword').value;
                
                if (password !== confirm) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Las contraseñas no coinciden. Por favor, verifica.',
                        confirmButtonColor: '#4facfe'
                    });
                    return;
                }
                
                // Validar fortaleza mínima
                const hasLength = password.length >= 8;
                const hasUpper = /[A-Z]/.test(password);
                const hasLower = /[a-z]/.test(password);
                const hasNumber = /[0-9]/.test(password);
                
                if (!hasLength || !hasUpper || !hasLower || !hasNumber) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Contraseña débil',
                        text: 'Tu contraseña debe cumplir con todos los requisitos de seguridad.',
                        confirmButtonColor: '#4facfe'
                    });
                    return;
                }
            });
        }
        
        // ==========================================
        // DETECTAR TOKEN EN URL (PARA RESET)
        // ==========================================
        
        window.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const token = urlParams.get('token');
            const email = urlParams.get('email');
            
            if (token) {
                document.getElementById('resetToken').value = token;
                if (email) {
                    document.getElementById('resetEmail').value = email;
                }
                showReset();
            }
            
            // Detectar si viene de un envío exitoso de recuperación
            <?php if(session('status')): ?>
                showRecover();
                document.getElementById('recoverStep1').style.display = 'none';
                document.getElementById('recoverStep2').style.display = 'block';
                document.getElementById('emailSentText').textContent = '<?php echo e(old('email', 'tu correo')); ?>';
                startCountdown();
            <?php endif; ?>
        });
        
        // ==========================================
        // SWEETALERT PARA ERRORES
        // ==========================================
        
        <?php if($errors->any()): ?>
            document.addEventListener('DOMContentLoaded', function() {
                const errorMessage = "<?php echo e($errors->first()); ?>";
                let translatedMessage = errorMessage;
                
                if (errorMessage.includes('These credentials do not match our records')) {
                    translatedMessage = 'Las credenciales ingresadas no son correctas. Por favor, verifica tu usuario y contraseña.';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error de Acceso',
                    text: translatedMessage,
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#667eea',
                    showConfirmButton: true
                });
            });
        <?php endif; ?>
        
        <?php if(session('success')): ?>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: '<?php echo e(session('success')); ?>',
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'Aceptar'
                });
            });
        <?php endif; ?>
        
        // ==========================================
        // VALIDACIÓN DEL FORMULARIO DE LOGIN
        // ==========================================
        
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            if (!email || !password) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos requeridos',
                    text: 'Por favor, complete todos los campos.',
                    confirmButtonColor: '#f59e0b'
                });
            }
        });
        
        // ==========================================
        // EFECTO 3D TILT EN LAS TARJETAS
        // ==========================================
        
        function addTiltEffect(card) {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                const xAxis = (centerX - x) / 25;
                const yAxis = (centerY - y) / 25;
                card.style.transform = `perspective(1000px) rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
            });
            
            card.addEventListener('mouseleave', (e) => {
                card.style.transition = 'transform 0.5s ease';
                card.style.transform = 'perspective(1000px) rotateY(0deg) rotateX(0deg)';
            });
            
            card.addEventListener('mouseenter', (e) => {
                card.style.transition = 'none';
            });
        }
        
        // Aplicar efecto a todas las tarjetas
        document.querySelectorAll('.login-card').forEach(addTiltEffect);
    </script>
</body>
</html><?php /**PATH C:\Users\User\sistema-actas\resources\views/auth/login.blade.php ENDPATH**/ ?>