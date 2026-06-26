

<?php $__env->startSection('title', 'Mi Perfil'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    *, *::before, *::after { box-sizing: border-box; }

    :root {
        --card-bg: #ffffff;
        --body-bg: #ffffff;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --text-placeholder: #94a3b8;
        --input-bg: #f8fafc;
        --input-border: #e2e8f0;
        --input-color: #1e293b;
        --section-border: rgba(99,102,241,0.15);
        --section-color: #4f46e5;
        --label-color: #64748b;
        --divider: #e2e8f0;
        --btn-ghost-bg: #f1f5f9;
        --btn-ghost-color: #64748b;
        --btn-ghost-border: #e2e8f0;
        --btn-ghost-hover-bg: #e2e8f0;
        --btn-ghost-hover-color: #1e293b;
        --req-color: #94a3b8;
        --strength-track: #e2e8f0;
        --alert-success-bg: rgba(16,185,129,0.08);
        --alert-success-border: rgba(16,185,129,0.25);
        --alert-success-color: #065f46;
        --alert-error-bg: rgba(239,68,68,0.1);
        --alert-error-border: rgba(239,68,68,0.28);
        --alert-error-color: #991b1b;
        --card-shadow: 0 24px 70px rgba(0,0,0,0.18), 0 0 0 1px rgba(99,102,241,0.14);
    }

    @media (prefers-color-scheme: dark) {
        :root {
            --card-bg: #1e2433;
            --body-bg: #1a2032;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --text-placeholder: #4b5563;
            --input-bg: #252d3d;
            --input-border: #334155;
            --input-color: #e2e8f0;
            --section-border: rgba(99,102,241,0.25);
            --section-color: #818cf8;
            --label-color: #94a3b8;
            --divider: #2d3748;
            --btn-ghost-bg: #252d3d;
            --btn-ghost-color: #94a3b8;
            --btn-ghost-border: #334155;
            --btn-ghost-hover-bg: #2d3748;
            --btn-ghost-hover-color: #e2e8f0;
            --req-color: #4b5563;
            --strength-track: #334155;
            --alert-success-bg: rgba(16,185,129,0.12);
            --alert-success-border: rgba(16,185,129,0.3);
            --alert-success-color: #6ee7b7;
            --alert-error-bg: rgba(239,68,68,0.14);
            --alert-error-border: rgba(239,68,68,0.32);
            --alert-error-color: #fca5a5;
            --card-shadow: 0 24px 70px rgba(0,0,0,0.5), 0 0 0 1px rgba(99,102,241,0.2);
        }
    }

    .profile-page {
        min-height: calc(100vh - 100px);
        background-image: url('<?php echo e(asset("imagenes/USUARIOS/USUARIOS.png")); ?>');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        position: relative;
        padding: 48px 20px;
        font-family: 'Inter', system-ui, sans-serif;
    }

    .profile-container {
        position: relative;
        z-index: 1;
        max-width: 820px;
        margin: 0 auto;
    }

    .profile-card {
        background: var(--card-bg);
        border-radius: 28px;
        box-shadow: var(--card-shadow);
        overflow: hidden;
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        animation: cardIn 0.55s cubic-bezier(.22,.68,0,1.2) both;
    }

    @keyframes cardIn {
        from { opacity: 0; transform: translateY(36px) scale(0.97); }
        to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    .profile-header {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0f0c29 0%, #1458a5 30%, #1574ac 60%, #51d0f7 85%, #0976a8 100%);
        padding: 0;
    }

    .header-banner {
        position: relative;
        width: 100%;
        height: 110px;
        overflow: hidden;
    }

    .header-banner-mesh {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 80% at 20% 50%, rgba(139,92,246,0.45) 0%, transparent 60%),
            radial-gradient(ellipse 50% 70% at 80% 30%, rgba(99,102,241,0.35) 0%, transparent 55%),
            radial-gradient(ellipse 40% 60% at 60% 90%, rgba(59,130,246,0.25) 0%, transparent 50%);
    }

    .header-grid-lines {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
        background-size: 32px 32px;
    }

    .header-shine {
        position: absolute;
        top: -40px; left: -60px;
        width: 300px; height: 200px;
        background: radial-gradient(ellipse, rgba(255,255,255,0.09) 0%, transparent 70%);
        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: flex-end;
        gap: 28px;
        padding: 0 40px 28px;
        margin-top: -52px;
    }

    .profile-avatar-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .avatar-ring {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(135deg, #a78bfa, #6366f1, #38bdf8);
        box-shadow: 0 8px 32px rgba(99,102,241,0.5), 0 2px 8px rgba(0,0,0,0.3);
        transition: box-shadow 0.3s ease;
    }

    .avatar-ring:hover {
        box-shadow: 0 12px 40px rgba(99,102,241,0.65), 0 4px 12px rgba(0,0,0,0.35);
    }

    .profile-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        display: block;
        transition: transform 0.3s ease;
    }

    .avatar-ring:hover .profile-avatar { transform: scale(1.04); }

    .avatar-edit-btn {
        position: absolute;
        bottom: 3px;
        right: 3px;
        width: 32px;
        height: 32px;
        background: #6366f1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        border: 2.5px solid #fff;
        transition: all 0.25s ease;
        color: #fff;
        font-size: 0.82rem;
        box-shadow: 0 4px 12px rgba(99,102,241,0.5);
    }

    .avatar-edit-btn:hover {
        background: #4f46e5;
        transform: scale(1.12) rotate(10deg);
    }

    .header-info {
        flex: 1;
        min-width: 0;
        padding-bottom: 4px;
    }

    .header-eyebrow {
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(165,180,252,0.8);
        margin-bottom: 4px;
    }

    .profile-header h2 {
        color: #fff;
        font-size: 1.75rem;
        font-weight: 800;
        margin: 0 0 10px;
        letter-spacing: -0.6px;
        line-height: 1.1;
        text-shadow: 0 2px 12px rgba(0,0,0,0.25);
    }

    .header-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .profile-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.18);
        color: #e0e7ff;
        border-radius: 999px;
        padding: 4px 14px;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        backdrop-filter: blur(8px);
    }

    .header-dot { width: 4px; height: 4px; border-radius: 50%; background: rgba(255,255,255,0.3); }

    .header-since {
        font-size: 0.74rem;
        color: rgba(255,255,255,0.5);
        font-weight: 500;
    }

    .header-stats {
        display: flex;
        gap: 0;
        margin-left: auto;
        align-self: flex-end;
        padding-bottom: 4px;
        flex-shrink: 0;
    }

    .hstat {
        text-align: center;
        padding: 0 20px;
        position: relative;
    }

    .hstat + .hstat::before {
        content: '';
        position: absolute;
        left: 0; top: 20%; bottom: 20%;
        width: 1px;
        background: rgba(255,255,255,0.12);
    }

    .hstat-val {
        font-size: 1.3rem;
        font-weight: 800;
        color: #fff;
        line-height: 1;
        margin-bottom: 3px;
        letter-spacing: -0.5px;
    }

    .hstat-label {
        font-size: 0.65rem;
        font-weight: 600;
        color: rgba(165,180,252,0.7);
        letter-spacing: 0.8px;
        text-transform: uppercase;
    }

    .header-wave {
        position: absolute;
        bottom: -1px; left: 0; right: 0;
        overflow: hidden;
        line-height: 0;
        z-index: 1;
    }

    .header-wave svg { display: block; width: 100%; height: 28px; }

    @media (max-width: 640px) {
        .header-content { flex-wrap: wrap; gap: 16px; padding: 0 20px 24px; margin-top: -44px; }
        .header-stats { margin-left: 0; width: 100%; justify-content: flex-start; }
        .hstat:first-child { padding-left: 0; }
        .profile-header h2 { font-size: 1.45rem; }
        .avatar-ring { width: 90px; height: 90px; }
        .header-banner { height: 90px; }
    }

    .profile-body {
        padding: 44px 44px 36px;
        background: var(--body-bg);
        color: var(--text-main);
    }

    .alert-card {
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 32px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        font-size: 0.9rem;
        font-weight: 500;
        animation: slideDown 0.4s ease;
    }

    @keyframes slideDown {
        from { opacity:0; transform:translateY(-16px); }
        to   { opacity:1; transform:translateY(0); }
    }

    .alert-success {
        background: var(--alert-success-bg);
        border: 1px solid var(--alert-success-border);
        color: var(--alert-success-color);
    }

    .alert-error {
        background: var(--alert-error-bg);
        border: 1px solid var(--alert-error-border);
        color: var(--alert-error-color);
    }

    .alert-card i { font-size: 1.3rem; flex-shrink: 0; margin-top: 1px; }

    .section-head {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--section-color);
        letter-spacing: 1.4px;
        text-transform: uppercase;
        margin-bottom: 24px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--section-border);
    }

    .section-head i { font-size: 1rem; }

    .form-section { margin-bottom: 38px; }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group { margin-bottom: 22px; }
    .form-group:last-child { margin-bottom: 0; }

    .form-label {
        display: block;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--label-color);
        margin-bottom: 8px;
        letter-spacing: 0.4px;
        text-transform: uppercase;
    }

    .input-wrap {
        position: relative;
    }

    .input-prefix {
        position: absolute;
        left: 0; top: 0; bottom: 0;
        width: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-placeholder);
        font-size: 1rem;
        pointer-events: none;
        transition: color 0.2s;
        z-index: 1;
    }

    .field-input {
        width: 100%;
        background: var(--input-bg);
        border: 1.5px solid var(--input-border);
        border-radius: 12px;
        padding: 13px 16px 13px 48px;
        color: var(--input-color);
        font-size: 0.93rem;
        font-family: 'Inter', system-ui, sans-serif;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        outline: none;
        -webkit-appearance: none;
    }

    .field-input::placeholder { color: var(--text-placeholder); }

    .field-input:focus {
        border-color: #6366f1;
        background: var(--card-bg);
        box-shadow: 0 0 0 4px rgba(99,102,241,0.14);
    }

    .field-input.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 4px rgba(239,68,68,0.12);
    }

    .field-input.is-valid {
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16,185,129,0.12);
    }

    .input-wrap:focus-within .input-prefix { color: #818cf8; }

    .pass-toggle {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--text-placeholder);
        cursor: pointer;
        padding: 4px;
        font-size: 1.05rem;
        transition: color 0.2s;
        z-index: 2;
        line-height: 1;
    }

    .pass-toggle:hover { color: #818cf8; }

    .field-error {
        font-size: 0.75rem;
        color: #f87171;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
        min-height: 18px;
        font-weight: 500;
    }

    .field-error i { font-size: 0.8rem; }

    .strength-bar-wrap {
        margin-top: 10px;
        display: none;
    }

    .strength-track {
        height: 5px;
        background: var(--strength-track);
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 7px;
    }

    .strength-fill {
        height: 100%;
        border-radius: 999px;
        width: 0%;
        transition: width 0.4s ease, background-color 0.4s ease;
    }

    .strength-label {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .strength-reqs {
        margin-top: 10px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 5px;
    }

    .req-item {
        font-size: 0.73rem;
        color: var(--req-color);
        display: flex;
        align-items: center;
        gap: 5px;
        transition: color 0.25s;
        font-weight: 500;
    }

    .req-item.met { color: #34d399; }
    .req-item i { font-size: 0.75rem; }

    .form-divider {
        border: none;
        border-top: 1px solid var(--divider);
        margin: 36px 0;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        padding-top: 32px;
        border-top: 1px solid var(--divider);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 13px 28px;
        border-radius: 12px;
        font-size: 0.9rem;
        font-weight: 700;
        font-family: 'Inter', system-ui, sans-serif;
        cursor: pointer;
        border: none;
        text-decoration: none;
        transition: all 0.25s ease;
        letter-spacing: 0.1px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #6366f1 60%, #818cf8 100%);
        color: #fff;
        box-shadow: 0 6px 20px rgba(99,102,241,0.4);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(99,102,241,0.55);
        color: #fff;
    }

    .btn-primary:active { transform: translateY(0); }

    .btn-ghost {
        background: var(--btn-ghost-bg);
        color: var(--btn-ghost-color);
        border: 1.5px solid var(--btn-ghost-border);
    }

    .btn-ghost:hover {
        background: var(--btn-ghost-hover-bg);
        color: var(--btn-ghost-hover-color);
        transform: translateY(-1px);
        text-decoration: none;
    }

    @media (max-width: 640px) {
        .profile-body { padding: 32px 24px 28px; }
        .form-row { grid-template-columns: 1fr; gap: 0; }
        .form-actions { flex-direction: column-reverse; }
        .btn { width: 100%; justify-content: center; }
        .strength-reqs { grid-template-columns: 1fr; }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: 0.01ms !important; transition-duration: 0.01ms !important; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<div class="profile-page">
    <div class="profile-container">
        <div class="profile-card">

            <div class="profile-header">

                <div class="header-banner">
                    <div class="header-banner-mesh"></div>
                    <div class="header-grid-lines"></div>
                    <div class="header-shine"></div>
                </div>

                <div class="header-content">
                    <div class="profile-avatar-wrap">
                        <?php
                            $userFoto = auth()->user()->foto ?? 'AVATAR DE DIGITALIZACION.png';
                            $systemAvatars = ['AVATAR DE DIGITALIZACION.png', 'AVATAR_REGISTRO.png'];
                            $isSystemAvatar = in_array($userFoto, $systemAvatars);
                            $avatarUrl = $isSystemAvatar
                                ? asset('imagenes/avatars/' . $userFoto)
                                : asset('storage/avatars/' . $userFoto);
                        ?>
                        <div class="avatar-ring">
                            <img src="<?php echo e($avatarUrl); ?>" alt="<?php echo e(auth()->user()->name); ?>" class="profile-avatar">
                        </div>
                        <div class="avatar-edit-btn" onclick="openAvatarModal()" title="Cambiar avatar">
                            <i class="bi bi-camera-fill"></i>
                        </div>
                    </div>

                    <div class="header-info">
                        <div class="header-eyebrow">Perfil de usuario</div>
                        <h2><?php echo e(auth()->user()->name); ?></h2>
                        <div class="header-meta">
                            <div class="profile-role-badge">
                                <i class="bi bi-shield-check"></i>
                                <?php echo e(auth()->user()->getRoleNames()->first() ?? 'Usuario'); ?>

                            </div>
                            <span class="header-dot"></span>
                            <span class="header-since">
                                <i class="bi bi-calendar3" style="font-size:.7rem;margin-right:3px;"></i>
                                Miembro desde <?php echo e(auth()->user()->created_at->format('M Y')); ?>

                            </span>
                        </div>
                    </div>

                    <div class="header-stats">
                        <div class="hstat">
                            <div class="hstat-val"><?php echo e(auth()->user()->created_at->diffInDays(now())); ?></div>
                            <div class="hstat-label">Días activo</div>
                        </div>
                        <div class="hstat">
                            <div class="hstat-val"><?php echo e(auth()->user()->getRoleNames()->count()); ?></div>
                            <div class="hstat-label">Roles</div>
                        </div>
                        <div class="hstat">
                            <div class="hstat-val" style="color:#a5f3fc;">
                                <i class="bi bi-patch-check-fill" style="font-size:1.1rem;"></i>
                            </div>
                            <div class="hstat-label">Verificado</div>
                        </div>
                    </div>
                </div>

                <div class="header-wave">
                    <svg viewBox="0 0 1200 28" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0,14 C200,28 400,0 600,14 C800,28 1000,0 1200,14 L1200,28 L0,28 Z" fill="var(--card-bg, #ffffff)"/>
                    </svg>
                </div>

            </div>

            <div class="profile-body">

                <?php if(session('success')): ?>
                    <div class="alert-card alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        <div><strong>¡Listo!</strong> <?php echo e(session('success')); ?></div>
                    </div>
                <?php endif; ?>

                <?php if($errors->any()): ?>
                    <div class="alert-card alert-error">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Corrige los siguientes errores:</strong>
                            <ul style="margin:.5rem 0 0;padding-left:1.2rem">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('profile.update')); ?>" method="POST" id="profileForm" novalidate>
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="form-section">
                        <div class="section-head">
                            <i class="bi bi-person-circle"></i>
                            Información personal
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="name" class="form-label">Nombre completo</label>
                                <div class="input-wrap">
                                    <span class="input-prefix"><i class="bi bi-person"></i></span>
                                    <input type="text"
                                           class="field-input"
                                           id="name"
                                           name="name"
                                           value="<?php echo e(old('name', auth()->user()->name)); ?>"
                                           placeholder="Tu nombre completo"
                                           autocomplete="name"
                                           required>
                                </div>
                                <div class="field-error" id="name-error"></div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <div class="input-wrap">
                                    <span class="input-prefix"><i class="bi bi-envelope"></i></span>
                                    <input type="email"
                                           class="field-input"
                                           id="email"
                                           name="email"
                                           value="<?php echo e(old('email', auth()->user()->email)); ?>"
                                           placeholder="tu@correo.com"
                                           autocomplete="email"
                                           required>
                                </div>
                                <div class="field-error" id="email-error"></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-head">
                            <i class="bi bi-lock"></i>
                            Seguridad
                        </div>

                        <div class="form-group">
                            <label for="current_password" class="form-label">Contraseña actual</label>
                            <div class="input-wrap">
                                <span class="input-prefix"><i class="bi bi-key"></i></span>
                                <input type="password"
                                       class="field-input"
                                       id="current_password"
                                       name="current_password"
                                       placeholder="Requerida solo si cambias la contraseña"
                                       autocomplete="current-password">
                                <button type="button" class="pass-toggle" onclick="togglePass('current_password',this)" aria-label="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="field-error" id="current-password-error"></div>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Nueva contraseña</label>
                            <div class="input-wrap">
                                <span class="input-prefix"><i class="bi bi-lock"></i></span>
                                <input type="password"
                                       class="field-input"
                                       id="password"
                                       name="password"
                                       placeholder="Deja vacío para mantener la actual"
                                       autocomplete="new-password">
                                <button type="button" class="pass-toggle" onclick="togglePass('password',this)" aria-label="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="field-error" id="password-error"></div>

                            <div class="strength-bar-wrap" id="strengthWrap">
                                <div class="strength-track">
                                    <div class="strength-fill" id="strengthFill"></div>
                                </div>
                                <span class="strength-label" id="strengthLabel"></span>
                                <div class="strength-reqs">
                                    <div class="req-item" id="req-len"><i class="bi bi-circle"></i> Mínimo 8 caracteres</div>
                                    <div class="req-item" id="req-upper"><i class="bi bi-circle"></i> Mayúscula (A–Z)</div>
                                    <div class="req-item" id="req-lower"><i class="bi bi-circle"></i> Minúscula (a–z)</div>
                                    <div class="req-item" id="req-number"><i class="bi bi-circle"></i> Número (0–9)</div>
                                    <div class="req-item" id="req-special"><i class="bi bi-circle"></i> Símbolo (!@#$…)</div>
                                    <div class="req-item" id="req-no-spaces"><i class="bi bi-circle"></i> Sin espacios</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                            <div class="input-wrap">
                                <span class="input-prefix"><i class="bi bi-lock-fill"></i></span>
                                <input type="password"
                                       class="field-input"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="Repite la nueva contraseña"
                                       autocomplete="new-password">
                                <button type="button" class="pass-toggle" onclick="togglePass('password_confirmation',this)" aria-label="Mostrar contraseña">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="field-error" id="confirm-error"></div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="<?php echo e(url()->previous()); ?>" class="btn btn-ghost">
                            <i class="bi bi-x-circle"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bi bi-check-circle"></i> Guardar cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const MySwal = Swal.mixin({
    customClass: {
        confirmButton: 'swal2-confirm-btn-custom',
        cancelButton:  'swal2-cancel-btn-custom',
    },
    buttonsStyling: false
});

const swalStyleEl = document.createElement('style');
swalStyleEl.textContent = `
    .swal2-popup {
        font-family: 'Inter', system-ui, sans-serif !important;
        border-radius: 20px !important;
    }
    @media (prefers-color-scheme: dark) {
        .swal2-popup {
            background: #1e2433 !important;
            border: 1px solid rgba(99,102,241,.28) !important;
            color: #e2e8f0 !important;
        }
        .swal2-title { color: #f1f5f9 !important; font-weight: 700 !important; }
        .swal2-html-container { color: #94a3b8 !important; }
    }
    @media (prefers-color-scheme: light) {
        .swal2-popup {
            background: #ffffff !important;
            border: 1px solid rgba(99,102,241,.15) !important;
            color: #1e293b !important;
            box-shadow: 0 20px 60px rgba(0,0,0,.15) !important;
        }
        .swal2-title { color: #1e293b !important; font-weight: 700 !important; }
        .swal2-html-container { color: #64748b !important; }
    }
    .swal2-confirm-btn-custom {
        background: linear-gradient(135deg,#4f46e5,#6366f1) !important;
        color: #fff !important;
        border-radius: 10px !important;
        padding: 11px 26px !important;
        font-weight: 700 !important;
        font-size: .9rem !important;
        border: none !important;
        cursor: pointer !important;
        transition: all .2s !important;
        box-shadow: 0 4px 14px rgba(99,102,241,.4) !important;
    }
    .swal2-confirm-btn-custom:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,.5) !important; }
    @media (prefers-color-scheme: dark) {
        .swal2-cancel-btn-custom {
            background: rgba(71,85,105,.3) !important;
            color: #94a3b8 !important;
            border: 1.5px solid rgba(71,85,105,.4) !important;
        }
        .swal2-cancel-btn-custom:hover { background: rgba(71,85,105,.5) !important; color: #e2e8f0 !important; }
    }
    @media (prefers-color-scheme: light) {
        .swal2-cancel-btn-custom {
            background: #f1f5f9 !important;
            color: #64748b !important;
            border: 1.5px solid #e2e8f0 !important;
        }
        .swal2-cancel-btn-custom:hover { background: #e2e8f0 !important; color: #1e293b !important; }
    }
    .swal2-cancel-btn-custom {
        border-radius: 10px !important;
        padding: 11px 26px !important;
        font-weight: 700 !important;
        font-size: .9rem !important;
        cursor: pointer !important;
        transition: all .2s !important;
    }
    .swal2-loader { border-color: #6366f1 transparent #6366f1 transparent !important; }
`;
document.head.appendChild(swalStyleEl);

function togglePass(id, btn) {
    const inp = document.getElementById(id);
    const ic  = btn.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        ic.classList.replace('bi-eye','bi-eye-slash');
        btn.setAttribute('aria-label','Ocultar contraseña');
    } else {
        inp.type = 'password';
        ic.classList.replace('bi-eye-slash','bi-eye');
        btn.setAttribute('aria-label','Mostrar contraseña');
    }
}

function setFieldState(inputEl, errorEl, msg, state) {
    inputEl.classList.remove('is-invalid','is-valid');
    if (state === 'error') {
        inputEl.classList.add('is-invalid');
        errorEl.innerHTML = msg ? `<i class="bi bi-exclamation-circle"></i> ${msg}` : '';
    } else if (state === 'ok') {
        inputEl.classList.add('is-valid');
        errorEl.innerHTML = '';
    } else {
        errorEl.innerHTML = '';
    }
}

const nameInput    = document.getElementById('name');
const emailInput   = document.getElementById('email');
const passInput    = document.getElementById('password');
const confirmInput = document.getElementById('password_confirmation');
const curPassInput = document.getElementById('current_password');

const nameError    = document.getElementById('name-error');
const emailError   = document.getElementById('email-error');
const passError    = document.getElementById('password-error');
const confirmError = document.getElementById('confirm-error');
const curPassError = document.getElementById('current-password-error');

function validateName() {
    const v = nameInput.value.trim();
    if (!v) {
        setFieldState(nameInput, nameError, 'El nombre es obligatorio.', 'error');
        return false;
    }
    if (!/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s'-]+$/.test(v)) {
        setFieldState(nameInput, nameError, 'Solo letras, tildes y espacios. Sin números ni símbolos.', 'error');
        return false;
    }
    if (v.length < 2) {
        setFieldState(nameInput, nameError, 'Mínimo 2 caracteres.', 'error');
        return false;
    }
    if (v.length > 80) {
        setFieldState(nameInput, nameError, 'Máximo 80 caracteres.', 'error');
        return false;
    }
    setFieldState(nameInput, nameError, '', 'ok');
    return true;
}

function validateEmail() {
    const v = emailInput.value.trim();
    if (!v) {
        setFieldState(emailInput, emailError, 'El correo es obligatorio.', 'error');
        return false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
        setFieldState(emailInput, emailError, 'Introduce un correo válido.', 'error');
        return false;
    }
    setFieldState(emailInput, emailError, '', 'ok');
    return true;
}

const strengthWrap  = document.getElementById('strengthWrap');
const strengthFill  = document.getElementById('strengthFill');
const strengthLabel = document.getElementById('strengthLabel');

const levels = [
    { label: 'Muy débil',  color: '#ef4444', pct: '20%' },
    { label: 'Débil',      color: '#f97316', pct: '40%' },
    { label: 'Normal',     color: '#eab308', pct: '60%' },
    { label: 'Segura',     color: '#22c55e', pct: '80%' },
    { label: 'Muy segura', color: '#6366f1', pct: '100%' },
];

function checkReq(id, met) {
    const el = document.getElementById(id);
    const ic = el.querySelector('i');
    if (met) {
        el.classList.add('met');
        ic.classList.replace('bi-circle','bi-check-circle-fill');
    } else {
        el.classList.remove('met');
        ic.classList.replace('bi-check-circle-fill','bi-circle');
    }
    return met;
}

function calcStrength(v) {
    const reqs = {
        len:     v.length >= 8,
        upper:   /[A-Z]/.test(v),
        lower:   /[a-z]/.test(v),
        number:  /[0-9]/.test(v),
        special: /[^A-Za-z0-9\s]/.test(v),
        noSpace: !/\s/.test(v) && v.length > 0,
    };
    checkReq('req-len',     reqs.len);
    checkReq('req-upper',   reqs.upper);
    checkReq('req-lower',   reqs.lower);
    checkReq('req-number',  reqs.number);
    checkReq('req-special', reqs.special);
    checkReq('req-no-spaces', reqs.noSpace);
    const score = Object.values(reqs).filter(Boolean).length;
    return { score, reqs };
}

function validatePassword() {
    const v = passInput.value;
    if (!v) {
        strengthWrap.style.display = 'none';
        setFieldState(passInput, passError, '', 'neutral');
        return true;
    }
    strengthWrap.style.display = 'block';
    const { score, reqs } = calcStrength(v);
    const lvlIdx = Math.max(0, score - 1);
    const lvl = levels[lvlIdx];
    strengthFill.style.width = lvl.pct;
    strengthFill.style.backgroundColor = lvl.color;
    strengthLabel.textContent = lvl.label;
    strengthLabel.style.color = lvl.color;

    if (!reqs.noSpace) {
        setFieldState(passInput, passError, 'La contraseña no puede contener espacios.', 'error');
        return false;
    }
    if (score < 3) {
        setFieldState(passInput, passError, 'La contraseña es muy débil. Agrega mayúsculas, números o símbolos.', 'error');
        return false;
    }
    setFieldState(passInput, passError, '', 'ok');
    return true;
}

function validateConfirm() {
    const p = passInput.value;
    const c = confirmInput.value;
    if (!p) { setFieldState(confirmInput, confirmError, '', 'neutral'); return true; }
    if (!c) {
        if (p) { setFieldState(confirmInput, confirmError, 'Confirma la nueva contraseña.', 'error'); return false; }
        return true;
    }
    if (p !== c) {
        setFieldState(confirmInput, confirmError, 'Las contraseñas no coinciden.', 'error');
        return false;
    }
    setFieldState(confirmInput, confirmError, '', 'ok');
    return true;
}

function validateCurrentPass() {
    const p = passInput.value;
    const c = curPassInput.value;
    if (p && !c) {
        setFieldState(curPassInput, curPassError, 'Debes ingresar tu contraseña actual para cambiarla.', 'error');
        return false;
    }
    setFieldState(curPassInput, curPassError, '', p && c ? 'ok' : 'neutral');
    return true;
}

nameInput.addEventListener('input', validateName);
nameInput.addEventListener('blur',  validateName);
emailInput.addEventListener('input', validateEmail);
emailInput.addEventListener('blur',  validateEmail);
passInput.addEventListener('input', () => { validatePassword(); validateConfirm(); validateCurrentPass(); });
passInput.addEventListener('blur',  () => { validatePassword(); validateConfirm(); });
confirmInput.addEventListener('input', validateConfirm);
confirmInput.addEventListener('blur',  validateConfirm);
curPassInput.addEventListener('blur', validateCurrentPass);

nameInput.addEventListener('keypress', function(e) {
    const allowed = /[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s'-]/;
    if (!allowed.test(e.key)) e.preventDefault();
});

document.getElementById('profileForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const n1 = validateName();
    const n2 = validateEmail();
    const n3 = validatePassword();
    const n4 = validateConfirm();
    const n5 = validateCurrentPass();

    if (!n1 || !n2 || !n3 || !n4 || !n5) {
        MySwal.fire({
            icon: 'error',
            title: 'Campos inválidos',
            text: 'Revisa los campos resaltados antes de continuar.',
            confirmButtonText: 'Entendido',
        });
        return;
    }

    const passVal  = passInput.value;
    const { score } = passVal ? calcStrength(passVal) : { score: 5 };

    if (passVal && score < 3) {
        MySwal.fire({
            icon: 'warning',
            title: 'Contraseña insegura',
            text: 'Tu contraseña es demasiado débil. Agrega mayúsculas, números y símbolos para fortalecerla.',
            confirmButtonText: 'Mejorarla',
        });
        return;
    }

    const result = await MySwal.fire({
        icon: 'question',
        title: 'Guardar cambios',
        text: '¿Confirmas que deseas actualizar tu perfil?',
        showCancelButton: true,
        confirmButtonText: 'Sí, guardar',
        cancelButtonText:  'Cancelar',
    });

    if (result.isConfirmed) {
        MySwal.fire({
            title: 'Guardando…',
            allowOutsideClick: false,
            didOpen: () => MySwal.showLoading()
        });
        this.submit();
    }
});

function openAvatarModal() {
    const modal = document.getElementById('avBackdrop');
    if (modal) {
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

<?php if(session('success')): ?>
window.addEventListener('DOMContentLoaded', function() {
    MySwal.fire({
        icon: 'success',
        title: '¡Perfil actualizado!',
        text: '<?php echo e(session('success')); ?>',
        confirmButtonText: 'Perfecto',
        timer: 4000,
        timerProgressBar: true,
    });
});
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/profile/edit.blade.php ENDPATH**/ ?>