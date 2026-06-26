

<?php $__env->startSection('title', 'Nuevo Contrato — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css">
<style>
/* ================================================
   VARIABLES GLOBALES - FORMULARIO CONTRATOS
=============================================== */
:root {
    --navy-950:  #020817;
    --navy-900:  #0a1628;
    --navy-800:  #0f2044;
    --navy-700:  #1a3460;
    --navy-600:  #1e40af;
    --navy-500:  #2563eb;
    --navy-400:  #3b82f6;
    --navy-300:  #93c5fd;

    --gold-600:  #92400e;
    --gold-500:  #b45309;
    --gold-400:  #d97706;
    --gold-300:  #f59e0b;
    --gold-200:  #fcd34d;
    --gold-100:  #fef3c7;

    --slate-900: #0f172a;
    --slate-700: #334155;
    --slate-500: #64748b;
    --slate-300: #cbd5e1;
    --slate-100: #f1f5f9;
    --slate-50:  #f8fafc;

    --c-red:    #dc2626;
    --c-green:  #16a34a;
    --c-teal:   #0891b2;
    --c-purple: #7c3aed;
    --c-amber:  #d97706;

    --r-xl:  24px;
    --r-lg:  18px;
    --r-md:  12px;
    --r-sm:  8px;
    --ease:  cubic-bezier(0.4,0,0.2,1);
    --sh:    0 4px 24px rgba(15,32,68,0.12);
    --sh-md: 0 8px 40px rgba(15,32,68,0.16);
    --sh-lg: 0 16px 64px rgba(15,32,68,0.22);
}

/* ================================================
   CONTENEDOR PRINCIPAL
=============================================== */
.fc-root {
    min-height: 100vh;
    padding: 0 0 3rem 0;
    position: relative;
    overflow-x: hidden;
}

.fc-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>");
    background-size: cover;
    background-position: center 20%;
    background-repeat: no-repeat;
    opacity: 0.06;
    z-index: 0;
    pointer-events: none;
    filter: saturate(0.7) brightness(0.9);
}

.fc-root > * { position: relative; z-index: 1; }

/* ================================================
   HERO SECTION COMPACTO
=============================================== */
.fc-hero {
    position: relative;
    border-radius: 0 0 var(--r-xl) var(--r-xl);
    overflow: hidden;
    min-height: 180px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 2rem;
}

.fc-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    animation: heroZoom 20s ease-in-out infinite alternate;
}

@keyframes heroZoom {
    0% { transform: scale(1) translateX(0); }
    100% { transform: scale(1.15) translateX(-20px); }
}

.fc-hero-ov1 {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        125deg,
        rgba(13, 68, 5, 0.75) 0%,
        rgba(19, 199, 19, 0.65) 35%,
        rgba(106, 219, 31, 0.55) 70%,
        rgba(175, 243, 65, 0.45) 100%
    );
    z-index: 1;
}

.fc-hero-ov2 {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        270deg,
        rgba(245,158,11,0.25) 0%,
        transparent 45%
    );
    z-index: 2;
}

.fc-hero-tex {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='16' cy='16' r='1.2' fill='%23ffffff' fill-opacity='0.03'/%3E%3C/svg%3E");
    z-index: 3;
    pointer-events: none;
}

.fc-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    z-index: 4;
    pointer-events: none;
}

.fc-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 3;
}

.fc-orb-1 { width:200px; height:200px; border: 1.5px solid rgba(245,158,11,0.20); top:-80px; right:150px; }
.fc-orb-2 { width:320px; height:320px; border: 1px solid rgba(255,255,255,0.08); top:-150px; right:80px; }

.fc-hero-inner {
    position: relative;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 1.8rem 2.5rem 2.2rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.fc-hero-left { display:flex; align-items:center; gap:1.2rem; }

.fc-hero-icon {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    background: rgba(255,255,255,0.14);
    border: 2px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(14px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    flex-shrink: 0;
    box-shadow: 0 10px 32px rgba(0,0,0,0.28), 0 0 0 1px rgba(245,158,11,0.22);
    transition: transform 0.4s var(--ease);
}

.fc-hero-icon:hover { transform: scale(1.08) rotate(-5deg); }

.fc-hero-text { display:flex; flex-direction:column; gap:5px; }

.fc-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap:7px;
    background: rgba(245,158,11,0.20);
    border: 1px solid rgba(245,158,11,0.38);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 4px 14px;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--gold-200);
    width: fit-content;
}

.fc-hero-title {
    font-size: 2.5rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 3px 20px rgba(0,0,0,0.45);
    margin: 0;
}

.fc-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--gold-200), var(--gold-300));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.fc-hero-sub {
    font-size: 0.82rem;
    color: rgba(255,255,255,0.65);
    display: flex;
    align-items: center;
    gap:7px;
    margin-top:3px;
}

.fc-hero-sub i { color: var(--gold-300); }

.fc-hero-actions { display:flex; gap:10px; }

.fc-btn-back {
    display: inline-flex;
    align-items: center;
    gap:8px;
    padding: 0.65rem 1.3rem;
    border-radius: 30px;
    font-size: 0.82rem;
    font-weight: 700;
    cursor: pointer;
    border: 1.8px solid rgba(255,255,255,0.28);
    background: rgba(255,255,255,0.14);
    color: white;
    backdrop-filter: blur(10px);
    transition: all 0.28s var(--ease);
    text-decoration: none;
    white-space: nowrap;
}

.fc-btn-back:hover {
    background: rgba(255,255,255,0.25);
    border-color: rgba(255,255,255,0.45);
    transform: translateX(-3px);
}

/* ================================================
   FORMULARIO PRINCIPAL
=============================================== */
.fc-form {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* ================================================
   TARJETAS PREMIUM
=============================================== */
.fc-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    box-shadow: var(--sh);
    border: 1px solid rgba(203,213,225,0.65);
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: all 0.32s var(--ease);
    position: relative;
    animation: cardIn 0.6s var(--ease) backwards;
}

.fc-card:nth-child(1) { animation-delay: 0.1s; }
.fc-card:nth-child(2) { animation-delay: 0.2s; }
.fc-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes cardIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fc-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--sh-lg);
}

.fc-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--navy-500), var(--navy-400));
}

.fc-card.c-green::before {
    background: linear-gradient(90deg, #16a34a, #22c55e);
}

.fc-card.c-amber::before {
    background: linear-gradient(90deg, var(--gold-400), var(--gold-300));
}

.fc-card-header {
    padding: 1.25rem 1.75rem;
    background: linear-gradient(135deg, rgba(240,244,255,0.98) 0%, rgba(248,250,252,0.92) 100%);
    border-bottom: 1px solid var(--slate-100);
    display: flex;
    align-items: center;
    gap: 14px;
}

.fc-card-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.fc-card.c-blue .fc-card-icon {
    background: linear-gradient(135deg, var(--navy-400), var(--navy-600));
}

.fc-card.c-green .fc-card-icon {
    background: linear-gradient(135deg, #4ade80, #16a34a);
}

.fc-card.c-amber .fc-card-icon {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-500));
}

.fc-card-title {
    font-size: 1rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
    letter-spacing: -0.3px;
}

.fc-card-subtitle {
    font-size: 0.75rem;
    color: var(--slate-500);
    margin: 2px 0 0 0;
    font-weight: 500;
}

.fc-card-body {
    padding: 1.75rem;
}

/* ================================================
   CAMPOS DEL FORMULARIO
=============================================== */
.fc-field {
    margin-bottom: 1.5rem;
    position: relative;
}

.fc-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--slate-700);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.6rem;
}

.fc-label i {
    font-size: 0.9rem;
    color: var(--navy-500);
}

.fc-label .required {
    color: var(--c-red);
    font-weight: 900;
    font-size: 0.9rem;
}

.fc-input-wrap {
    position: relative;
}

.fc-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--slate-400);
    font-size: 1rem;
    pointer-events: none;
    z-index: 2;
    transition: color 0.25s;
}

.fc-input,
.fc-select,
.fc-textarea {
    width: 100%;
    padding: 0.85rem 1rem 0.85rem 2.8rem;
    border: 2px solid var(--slate-200);
    border-radius: var(--r-md);
    font-size: 0.92rem;
    font-family: 'Inter', sans-serif;
    background: white;
    color: var(--slate-900);
    outline: none;
    transition: all 0.25s var(--ease);
}

.fc-textarea {
    padding-left: 1rem;
    resize: vertical;
    min-height: 100px;
}

.fc-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 2.5rem;
    cursor: pointer;
}

.fc-input:focus,
.fc-select:focus,
.fc-textarea:focus {
    border-color: var(--navy-500);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.12), 0 5px 18px rgba(0,0,0,0.08);
}

.fc-input:focus ~ .fc-input-icon,
.fc-select:focus ~ .fc-input-icon {
    color: var(--navy-500);
}

.fc-input::placeholder,
.fc-textarea::placeholder {
    color: var(--slate-400);
}

/* Input Group (Monto) */
.fc-input-group {
    position: relative;
    display: flex;
    align-items: stretch;
}

.fc-input-group-prefix {
    display: flex;
    align-items: center;
    padding: 0 1rem;
    background: linear-gradient(135deg, var(--slate-50), var(--slate-100));
    border: 2px solid var(--slate-200);
    border-right: none;
    border-radius: var(--r-md) 0 0 var(--r-md);
    font-weight: 800;
    color: var(--c-green);
    font-size: 0.92rem;
    white-space: nowrap;
}

.fc-input-group .fc-input {
    border-radius: 0 var(--r-md) var(--r-md) 0;
    padding-left: 1rem;
    flex: 1;
}

.fc-input-group:focus-within .fc-input-group-prefix {
    border-color: var(--navy-500);
    background: linear-gradient(135deg, rgba(37,99,235,0.05), rgba(37,99,235,0.1));
}

/* Validación visual */
.fc-input.is-valid,
.fc-select.is-valid,
.fc-textarea.is-valid {
    border-color: var(--c-green);
    background: linear-gradient(135deg, rgba(22,163,74,0.02), rgba(34,197,94,0.04));
}

.fc-input.is-valid ~ .fc-input-icon,
.fc-select.is-valid ~ .fc-input-icon {
    color: var(--c-green);
}

.fc-input.is-invalid,
.fc-select.is-invalid,
.fc-textarea.is-invalid {
    border-color: var(--c-red);
    background: linear-gradient(135deg, rgba(220,38,38,0.02), rgba(220,38,38,0.04));
    animation: shake 0.4s ease;
}

.fc-input.is-invalid ~ .fc-input-icon,
.fc-select.is-invalid ~ .fc-input-icon {
    color: var(--c-red);
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.fc-feedback {
    display: none;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    font-size: 0.78rem;
    font-weight: 600;
    padding-left: 4px;
}

.fc-feedback.valid {
    color: var(--c-green);
}

.fc-feedback.invalid {
    color: var(--c-red);
}

.fc-input.is-valid ~ .fc-feedback.valid,
.fc-select.is-valid ~ .fc-feedback.valid,
.fc-textarea.is-valid ~ .fc-feedback.valid {
    display: flex;
}

.fc-input.is-invalid ~ .fc-feedback.invalid,
.fc-select.is-invalid ~ .fc-feedback.invalid,
.fc-textarea.is-invalid ~ .fc-feedback.invalid {
    display: flex;
}

/* Hint */
.fc-hint {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    color: var(--slate-500);
    margin-top: 6px;
    padding-left: 4px;
}

.fc-hint i {
    color: var(--navy-400);
    font-size: 0.85rem;
}

/* Character counter */
.fc-counter {
    position: absolute;
    right: 12px;
    bottom: -20px;
    font-size: 0.7rem;
    color: var(--slate-400);
    font-weight: 600;
}

.fc-counter.warning { color: var(--c-amber); }
.fc-counter.danger { color: var(--c-red); }

/* ================================================
   TOM SELECT (Select Mejorado)
=============================================== */
.ts-wrapper {
    width: 100%;
}

.ts-wrapper .ts-control {
    border: 2px solid var(--slate-200) !important;
    border-radius: var(--r-md) !important;
    padding: 0.6rem 1rem !important;
    min-height: 48px !important;
    display: flex !important;
    align-items: center !important;
    background: white !important;
    transition: all 0.25s var(--ease) !important;
}

.ts-wrapper.focus .ts-control {
    border-color: var(--navy-500) !important;
    box-shadow: 0 0 0 4px rgba(37,99,235,0.12) !important;
}

.ts-wrapper .ts-control input {
    font-size: 0.92rem !important;
    color: var(--slate-900) !important;
}

.ts-wrapper .ts-dropdown {
    border: 2px solid var(--navy-500) !important;
    border-radius: var(--r-md) !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12) !important;
    margin-top: 4px !important;
}

.ts-wrapper .ts-dropdown .option {
    padding: 0.7rem 1rem !important;
    font-size: 0.9rem !important;
}

.ts-wrapper .ts-dropdown .option.active {
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600)) !important;
}

.ts-wrapper .ts-dropdown .option:hover {
    background: rgba(37,99,235,0.1) !important;
}

/* Estado válido/inválido para TomSelect */
.ts-wrapper.is-valid .ts-control {
    border-color: var(--c-green) !important;
}

.ts-wrapper.is-invalid .ts-control {
    border-color: var(--c-red) !important;
    animation: shake 0.4s ease;
}

/* ================================================
   PANEL LATERAL - CLASIFICACIÓN
=============================================== */
.fc-sidebar {
    position: sticky;
    top: 20px;
}

.fc-classify-card {
    background: linear-gradient(135deg, rgba(254,243,199,0.95) 0%, rgba(252,211,77,0.95) 100%);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    box-shadow: var(--sh-md);
    border: 2px solid rgba(245,158,11,0.3);
    overflow: hidden;
    margin-bottom: 1.5rem;
    animation: cardIn 0.6s var(--ease) 0.4s backwards;
}

.fc-classify-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--gold-400), var(--gold-300));
}

.fc-classify-header {
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, rgba(255,255,255,0.4) 0%, rgba(255,255,255,0.2) 100%);
    border-bottom: 2px solid rgba(245,158,11,0.2);
    display: flex;
    align-items: center;
    gap: 12px;
}

.fc-classify-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--r-md);
    background: linear-gradient(135deg, var(--gold-400), var(--gold-600));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    color: white;
    box-shadow: 0 6px 18px rgba(245,158,11,0.35);
}

.fc-classify-title {
    font-size: 1rem;
    font-weight: 800;
    color: var(--gold-600);
    margin: 0;
    letter-spacing: -0.3px;
}

.fc-classify-subtitle {
    font-size: 0.72rem;
    color: var(--gold-600);
    opacity: 0.75;
    margin: 2px 0 0 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.fc-classify-body {
    padding: 1.5rem;
}

.fc-classify-card .fc-label {
    color: var(--gold-600);
}

.fc-classify-card .fc-label i {
    color: var(--gold-500);
}

/* Alerta informativa */
.fc-alert {
    background: rgba(255,255,255,0.7);
    border: 1.5px solid rgba(245,158,11,0.3);
    border-radius: var(--r-md);
    padding: 1rem 1.2rem;
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 1rem;
    font-size: 0.82rem;
    color: var(--gold-600);
    line-height: 1.5;
}

.fc-alert i {
    font-size: 1.1rem;
    flex-shrink: 0;
    margin-top: 2px;
}

/* ================================================
   BOTONES DE ACCIÓN - TAMAÑOS AJUSTADOS
=============================================== */
.fc-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, rgba(248,250,252,0.95) 0%, rgba(241,245,249,0.95) 100%);
    border-radius: var(--r-lg);
    box-shadow: var(--sh);
    border: 1px solid rgba(203,213,225,0.65);
    margin-top: 1rem;
    animation: cardIn 0.6s var(--ease) 0.5s backwards;
}

.fc-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 0.95rem 2.2rem;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.28s var(--ease);
    text-decoration: none;
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    min-width: 160px;
}

.fc-btn-save {
    background: linear-gradient(135deg, var(--c-green), #22c55e);
    color: white;
    box-shadow: 0 5px 20px rgba(22,163,74,0.38);
}

.fc-btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 32px rgba(22,163,74,0.52);
    color: white;
}

.fc-btn-save:active {
    transform: translateY(-1px);
}

.fc-btn-cancel {
    background: rgb(218, 34, 34);
    color: var(--slate-600);
    border: 2px solid var(--slate-300);
}

.fc-btn-cancel:hover {
    background: var(--slate-100);
    color: var(--slate-900);
    border-color: var(--slate-400);
    transform: translateY(-2px);
}

/* ================================================
   PROGRESS BAR (Indicador de completitud)
=============================================== */
.fc-progress {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    box-shadow: var(--sh);
    border: 1px solid rgba(203,213,225,0.65);
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    animation: cardIn 0.6s var(--ease) backwards;
}

.fc-progress-label {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--slate-700);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
}

.fc-progress-label i {
    color: var(--navy-500);
}

.fc-progress-bar {
    flex: 1;
    height: 8px;
    background: var(--slate-100);
    border-radius: 10px;
    overflow: hidden;
    position: relative;
}

.fc-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--navy-500), var(--gold-400));
    border-radius: 10px;
    width: 0%;
    transition: width 0.5s var(--ease);
    position: relative;
}

.fc-progress-fill::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.fc-progress-percent {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--navy-600);
    min-width: 45px;
    text-align: right;
}

/* ================================================
   RESPONSIVE
=============================================== */
@media (max-width: 992px) {
    .fc-hero-inner { padding: 1.5rem 1.25rem 1.75rem; }
    .fc-hero-title { font-size: 1.4rem; }
    .fc-sidebar { position: static; }
}

@media (max-width: 768px) {
    .fc-form { padding: 0 0.75rem; }
    .fc-card-body { padding: 1.25rem; }
    .fc-actions { flex-direction: column; }
    .fc-btn { width: 100%; justify-content: center; }
    .fc-progress { flex-wrap: wrap; }
    .fc-progress-bar { width: 100%; }
}

/* ================================================
   MODO OSCURO
=============================================== */
[data-dark="true"] .fc-root::before,
body.dark-mode .fc-root::before {
    opacity: 0.04;
    filter: saturate(0.5) brightness(0.4);
}

body.dark-mode .fc-card,
body.dark-mode .fc-progress,
body.dark-mode .fc-actions {
    background: rgba(30, 41, 59, 0.95) !important;
    border-color: var(--border);
}

body.dark-mode .fc-card-header {
    background: rgba(15, 23, 42, 0.95) !important;
    border-bottom-color: var(--border);
}

body.dark-mode .fc-input,
body.dark-mode .fc-select,
body.dark-mode .fc-textarea {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .fc-input:focus,
body.dark-mode .fc-select:focus,
body.dark-mode .fc-textarea:focus {
    background: rgba(15, 23, 42, 0.8);
    border-color: var(--navy-500);
}

body.dark-mode .fc-classify-card {
    background: linear-gradient(135deg, rgba(120,80,0,0.3) 0%, rgba(146,64,14,0.3) 100%) !important;
    border-color: rgba(245,158,11,0.4);
}

body.dark-mode .fc-classify-header {
    background: rgba(0,0,0,0.2) !important;
}

body.dark-mode .fc-label {
    color: var(--slate-300);
}

body.dark-mode .fc-card-title {
    color: white;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<div class="fc-root">

    <!-- ==========================================
         HERO SECTION
    =========================================== -->
    <div class="fc-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>" 
             alt="Nuevo Contrato GAMEA" 
             class="fc-hero-img" 
             onerror="this.style.display='none'">
        <div class="fc-hero-ov1"></div>
        <div class="fc-hero-ov2"></div>
        <div class="fc-hero-tex"></div>

        <div class="fc-orb fc-orb-1"></div>
        <div class="fc-orb fc-orb-2"></div>

        <svg class="fc-hero-arc" viewBox="0 0 1440 44" preserveAspectRatio="none" height="44">
            <path fill="#f0f4ff" d="M0,22 C360,46 1080,46 1440,22 L1440,44 L0,44 Z"/>
        </svg>

        <div class="fc-hero-inner">
            <div class="fc-hero-left">
                <div class="fc-hero-icon">📝</div>
                <div class="fc-hero-text">
                    <div class="fc-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Nuevo Registro · <?php echo e(date('Y')); ?>

                    </div>
                    <h2 class="fc-hero-title">
                        Registrar <em>Nuevo Contrato</em>
                    </h2>
                    <div class="fc-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        Complete la información para generar un nuevo registro institucional
                    </div>
                </div>
            </div>

            <div class="fc-hero-actions">
                <a href="<?php echo e(route('registros.index')); ?>" class="fc-btn-back">
                    <i class="bi bi-arrow-left"></i>
                    Volver al Listado
                </a>
            </div>
        </div>
    </div>

    <!-- ==========================================
         FORMULARIO PRINCIPAL
    =========================================== -->
    <form id="formContrato" action="<?php echo e(route('registros.store')); ?>" method="POST" novalidate class="fc-form">
        <?php echo csrf_field(); ?>

        <!-- Barra de Progreso -->
        <div class="fc-progress">
            <div class="fc-progress-label">
                <i class="bi bi-pie-chart-fill"></i>
                Completitud
            </div>
            <div class="fc-progress-bar">
                <div class="fc-progress-fill" id="progressFill"></div>
            </div>
            <div class="fc-progress-percent" id="progressPercent">0%</div>
        </div>

        <div class="row g-4">
            <!-- ==========================================
                 COLUMNA PRINCIPAL
            =========================================== -->
            <div class="col-lg-8">
                
                <!-- 🔵 TARJETA 1: INFORMACIÓN DEL CONTRATO -->
                <div class="fc-card c-blue">
                    <div class="fc-card-header">
                        <div class="fc-card-icon">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div>
                            <h3 class="fc-card-title">Información del Contrato</h3>
                            <p class="fc-card-subtitle">Datos principales del documento contractual</p>
                        </div>
                    </div>
                    <div class="fc-card-body">
                        <div class="row g-3">
                            <!-- N° Contrato -->
                            <div class="col-md-6">
                                <div class="fc-field">
                                    <label class="fc-label" for="numero_contrato">
                                        <i class="bi bi-hash"></i>
                                        N° Contrato
                                        <span class="required">*</span>
                                    </label>
                                    <div class="fc-input-wrap">
                                        <input type="text" 
                                               name="numero_contrato" 
                                               id="numero_contrato" 
                                               class="fc-input <?php $__errorArgs = ['numero_contrato'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('numero_contrato')); ?>"
                                               placeholder="Ej: 001/26"
                                               required
                                               maxlength="100"
                                               data-validate="numero_contrato">
                                        <i class="bi bi-hash fc-input-icon"></i>
                                    </div>
                                    <div class="fc-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Letras, números, guiones, puntos y barras
                                    </div>
                                    <div class="fc-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Campo válido
                                    </div>
                                    <div class="fc-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Código de Identificación -->
                            <div class="col-md-6">
                                <div class="fc-field">
                                    <label class="fc-label" for="codigo_identificacion">
                                        <i class="bi bi-code-slash"></i>
                                        Código de Identificación
                                        <span class="required">*</span>
                                    </label>
                                    <div class="fc-input-wrap">
                                        <input type="text" 
                                               name="codigo_identificacion" 
                                               id="codigo_identificacion" 
                                               class="fc-input <?php $__errorArgs = ['codigo_identificacion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('codigo_identificacion')); ?>"
                                               placeholder="Ej: ANPE/SADM-1/O/031/25"
                                               required
                                               maxlength="150"
                                               data-validate="codigo_identificacion">
                                        <i class="bi bi-upc-scan fc-input-icon"></i>
                                    </div>
                                    <div class="fc-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Código único del sistema
                                    </div>
                                    <div class="fc-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Código disponible
                                    </div>
                                    <div class="fc-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Objeto / Proyecto -->
                            <div class="col-12">
                                <div class="fc-field">
                                    <label class="fc-label" for="objeto_proyecto">
                                        <i class="bi bi-card-text"></i>
                                        Objeto / Proyecto
                                        <span class="required">*</span>
                                    </label>
                                    <div class="fc-input-wrap">
                                        <textarea name="objeto_proyecto" 
                                                  id="objeto_proyecto" 
                                                  class="fc-textarea <?php $__errorArgs = ['objeto_proyecto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                                  rows="4"
                                                  placeholder="Describa brevemente el objeto del contrato..."
                                                  required
                                                  maxlength="500"
                                                  data-validate="objeto_proyecto"
                                                  data-counter="counter-objeto"><?php echo e(old('objeto_proyecto')); ?></textarea>
                                        <span class="fc-counter" id="counter-objeto">0/500</span>
                                    </div>
                                    <div class="fc-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Permite tildes, Ñ, comas y paréntesis
                                    </div>
                                    <div class="fc-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Descripción válida
                                    </div>
                                    <div class="fc-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🟢 TARJETA 2: DATOS ECONÓMICOS -->
                <div class="fc-card c-green">
                    <div class="fc-card-header">
                        <div class="fc-card-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div>
                            <h3 class="fc-card-title">Datos Económicos</h3>
                            <p class="fc-card-subtitle">Información financiera del contrato</p>
                        </div>
                    </div>
                    <div class="fc-card-body">
                        <div class="row g-3">
                            <!-- Monto -->
                            <div class="col-md-6">
                                <div class="fc-field">
                                    <label class="fc-label" for="monto">
                                        <i class="bi bi-currency-dollar"></i>
                                        Monto Total (Bs)
                                        <span class="required">*</span>
                                    </label>
                                    <div class="fc-input-group">
                                        <span class="fc-input-group-prefix">Bs.</span>
                                        <input type="number" 
                                               name="monto" 
                                               id="monto" 
                                               step="0.01" 
                                               min="0.01"
                                               class="fc-input <?php $__errorArgs = ['monto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('monto')); ?>"
                                               placeholder="0.00"
                                               required
                                               data-validate="monto">
                                    </div>
                                    <div class="fc-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Ingrese el monto total del contrato
                                    </div>
                                    <div class="fc-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Monto válido
                                    </div>
                                    <div class="fc-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Al Contrato (Referencia) -->
                            <div class="col-md-6">
                                <div class="fc-field">
                                    <label class="fc-label" for="al_contrato">
                                        <i class="bi bi-link-45deg"></i>
                                        Al Contrato
                                        <small style="color: var(--slate-500); font-weight: 500; text-transform: none; letter-spacing: 0;">(Modificatorios)</small>
                                    </label>
                                    <div class="fc-input-wrap">
                                        <input type="text" 
                                               name="al_contrato" 
                                               id="al_contrato" 
                                               class="fc-input <?php $__errorArgs = ['al_contrato'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('al_contrato')); ?>"
                                               placeholder="Ej: CONTRATO Nº 016/18"
                                               maxlength="255"
                                               data-validate="al_contrato">
                                        <i class="bi bi-link-45deg fc-input-icon"></i>
                                    </div>
                                    <div class="fc-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Solo para modificatorios. Permite ':' y 'º'
                                    </div>
                                    <div class="fc-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Referencia válida
                                    </div>
                                    <div class="fc-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 COLUMNA LATERAL - CLASIFICACIÓN
            =========================================== -->
            <div class="col-lg-4">
                <div class="fc-sidebar">
                    
                    <!-- 🟡 PANEL DE CLASIFICACIÓN -->
                    <div class="fc-classify-card">
                        <div class="fc-classify-header">
                            <div class="fc-classify-icon">
                                <i class="bi bi-tags-fill"></i>
                            </div>
                            <div>
                                <h3 class="fc-classify-title">Clasificación</h3>
                                <p class="fc-classify-subtitle">Categorización del contrato</p>
                            </div>
                        </div>
                        <div class="fc-classify-body">
                            
                            <!-- Tipo de Contrato - TOM SELECT MEJORADO -->
                            <div class="fc-field">
                                <label class="fc-label" for="tipo_contrato_id">
                                    <i class="bi bi-collection"></i>
                                    Tipo de Contrato
                                    <span class="required">*</span>
                                </label>
                                <select name="tipo_contrato_id" 
                                        id="tipo_contrato_id" 
                                        class="fc-select <?php $__errorArgs = ['tipo_contrato_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        required
                                        data-validate="select"
                                        autocomplete="off">
                                    <option value="">-- Seleccione un tipo --</option>
                                    <?php $__currentLoopData = $tipos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($tipo->id); ?>" <?php echo e(old('tipo_contrato_id') == $tipo->id ? 'selected' : ''); ?>>
                                            <?php echo e(strtoupper($tipo->nombre)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="fc-feedback valid">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Tipo seleccionado
                                </div>
                                <div class="fc-feedback invalid">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span></span>
                                </div>
                            </div>

                            <!-- Empresa - TOM SELECT CON CREATE -->
                            <div class="fc-field">
                                <label class="fc-label" for="empresa_id">
                                    <i class="bi bi-building"></i>
                                    Empresa Contratista
                                    <span class="required">*</span>
                                </label>
                                <select name="empresa_id" 
                                        id="empresa_id" 
                                        class="fc-select <?php $__errorArgs = ['empresa_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                        required
                                        data-validate="select"
                                        autocomplete="off">
                                    <option value="">-- Seleccione o escriba una empresa --</option>
                                    <?php $__currentLoopData = $empresas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empresa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($empresa->id); ?>" <?php echo e(old('empresa_id') == $empresa->id ? 'selected' : ''); ?>>
                                            <?php echo e(strtoupper($empresa->nombre)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="fc-hint">
                                    <i class="bi bi-info-circle"></i>
                                    Seleccione una existente o escriba para crear nueva
                                </div>
                                <div class="fc-feedback valid">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Empresa seleccionada
                                </div>
                                <div class="fc-feedback invalid">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span></span>
                                </div>
                            </div>

                            <!-- Alerta informativa -->
                            <div class="fc-alert">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <strong>Verificación requerida</strong><br>
                                    Asegúrese que los datos coincidan con los documentos oficiales antes de guardar.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción - TAMAÑOS AJUSTADOS -->
                    <div class="fc-actions">
                        <a href="<?php echo e(route('registros.index')); ?>" class="fc-btn fc-btn-cancel">
                            <i class="bi bi-x-lg"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="fc-btn fc-btn-save">
                            <i class="bi bi-save-fill"></i>
                            Guardar
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // CONFIGURACIÓN DE TOM SELECT
    // ==========================================
    
    let tomSelectTipo = null;
    let tomSelectEmpresa = null;
    
    // Tipo de Contrato - Solo selección
    tomSelectTipo = new TomSelect('#tipo_contrato_id', {
        create: false,
        sortField: {
            field: "text",
            direction: "asc"
        },
        placeholder: 'Buscar tipo de contrato...',
        allowEmptyOption: true,
        hidePlaceholder: true,
        onChange: function(value) {
            const wrapper = this.$wrapper;
            const feedbackInvalid = document.querySelector('#tipo_contrato_id').closest('.fc-field').querySelector('.fc-feedback.invalid span');
            
            if (value) {
                wrapper.classList.add('is-valid');
                wrapper.classList.remove('is-invalid');
                if (feedbackInvalid) feedbackInvalid.textContent = '';
            } else {
                wrapper.classList.remove('is-valid', 'is-invalid');
            }
            actualizarProgreso();
        }
    });
    
    // Empresa - Permite crear nuevas con AJAX
    tomSelectEmpresa = new TomSelect('#empresa_id', {
        create: false, // Desactivamos create automático, lo manejamos manualmente
        sortField: {
            field: "text",
            direction: "asc"
        },
        placeholder: 'Buscar o escribir nombre de empresa...',
        allowEmptyOption: true,
        hidePlaceholder: true,
        onChange: function(value) {
            const wrapper = this.$wrapper;
            const feedbackInvalid = document.querySelector('#empresa_id').closest('.fc-field').querySelector('.fc-feedback.invalid span');
            
            if (value) {
                wrapper.classList.add('is-valid');
                wrapper.classList.remove('is-invalid');
                if (feedbackInvalid) feedbackInvalid.textContent = '';
            } else {
                wrapper.classList.remove('is-valid', 'is-invalid');
            }
            actualizarProgreso();
        }
    });
    
    // Detectar cuando el usuario escribe algo que no existe
    tomSelectEmpresa.on('type', function(input) {
        // Si el input no coincide con ninguna opción existente
        const options = Object.values(this.options);
        const existe = options.some(opt => opt.text.toLowerCase() === input.toLowerCase());
        
        if (input.length >= 3 && !existe) {
            // Mostrar botón para crear nueva empresa
            if (!document.getElementById('btn-crear-empresa')) {
                const btnCrear = document.createElement('button');
                btnCrear.type = 'button';
                btnCrear.id = 'btn-crear-empresa';
                btnCrear.className = 'btn btn-primary btn-sm mt-2 w-100';
                btnCrear.innerHTML = '<i class="bi bi-plus-circle"></i> Crear nueva empresa: <strong>' + input.toUpperCase() + '</strong>';
                btnCrear.onclick = function() {
                    crearNuevaEmpresa(input);
                };
                
                // Insertar después del TomSelect
                const field = document.querySelector('#empresa_id').closest('.fc-field');
                const hint = field.querySelector('.fc-hint');
                if (hint) {
                    hint.insertAdjacentElement('afterend', btnCrear);
                }
            } else {
                document.getElementById('btn-crear-empresa').innerHTML = '<i class="bi bi-plus-circle"></i> Crear nueva empresa: <strong>' + input.toUpperCase() + '</strong>';
            }
        } else {
            const btnCrear = document.getElementById('btn-crear-empresa');
            if (btnCrear) btnCrear.remove();
        }
    });
    
    // Función para crear nueva empresa vía AJAX
    function crearNuevaEmpresa(nombre) {
        Swal.fire({
            title: '¿Crear nueva empresa?',
            html: `Se creará la empresa: <strong>${nombre.toUpperCase()}</strong>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="bi bi-plus-circle"></i> Sí, crear',
            cancelButtonText: 'Cancelar',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Creando empresa...',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                
                // Hacer petición AJAX
                fetch('<?php echo e(route("empresas.store")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ nombre: nombre.toUpperCase() })
                })
                .then(response => response.json())
                .then(data => {
                    Swal.close();
                    
                    if (data.success) {
                        // Agregar nueva opción al TomSelect
                        tomSelectEmpresa.addOption({
                            value: data.empresa.id,
                            text: data.empresa.nombre
                        });
                        
                        // Seleccionar la nueva empresa
                        tomSelectEmpresa.setValue(data.empresa.id);
                        
                        // Remover botón de crear
                        const btnCrear = document.getElementById('btn-crear-empresa');
                        if (btnCrear) btnCrear.remove();
                        
                        // Mostrar éxito
                        Swal.fire({
                            icon: 'success',
                            title: '✅ Empresa creada',
                            html: `La empresa <strong>${data.empresa.nombre}</strong> ha sido creada y seleccionada`,
                            confirmButtonColor: '#16a34a',
                            timer: 2500,
                            timerProgressBar: true,
                            customClass: { popup: 'rounded-4' }
                        });
                    } else {
                        throw new Error(data.message || 'Error al crear la empresa');
                    }
                })
                .catch(error => {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: '❌ Error',
                        html: error.message || 'No se pudo crear la empresa',
                        confirmButtonColor: '#dc2626',
                        customClass: { popup: 'rounded-4' }
                    });
                });
            }
        });
    }
    
    // ==========================================
    // SISTEMA DE VALIDACIÓN PREMIUM
    // ==========================================
    
    const patrones = {
        numero_contrato: /^[A-Z0-9Ñ\s\/\-\.\°]+$/i,
        codigo_identificacion: /^[A-Z0-9Ñ\s\/\-\.\°]+$/i,
        objeto_proyecto: /^[A-Z0-9Ñ\s\.\,\(\)\:\-áéíóúÁÉÍÓÚüÜ]+$/i,
        al_contrato: /^[A-Z0-9Ñ\s\/\-\.\,\(\)\:\º°]+$/i
    };
    
    const mensajesError = {
        numero_contrato: 'Solo letras, números, guiones, puntos y barras',
        codigo_identificacion: 'Solo letras, números, guiones, puntos y barras',
        objeto_proyecto: 'Caracteres no permitidos',
        al_contrato: 'Solo letras, números, guiones, puntos, comas y paréntesis',
        monto: 'El monto debe ser mayor a cero',
        select: 'Debe seleccionar una opción'
    };
    
    // Campos a validar
    const camposRequeridos = ['numero_contrato', 'codigo_identificacion', 'objeto_proyecto', 'monto', 'tipo_contrato_id', 'empresa_id'];
    
    // Validar campo individual
    function validarCampo(input) {
        const tipo = input.dataset.validate;
        const valor = input.value.trim();
        const feedbackInvalid = input.closest('.fc-field').querySelector('.fc-feedback.invalid span');
        
        // Campo vacío
        if (!valor) {
            if (input.hasAttribute('required')) {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
                if (feedbackInvalid) feedbackInvalid.textContent = 'Campo obligatorio';
                return false;
            }
            input.classList.remove('is-valid', 'is-invalid');
            return true;
        }
        
        // Validar patrón
        if (tipo && patrones[tipo]) {
            if (!patrones[tipo].test(valor)) {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
                if (feedbackInvalid) feedbackInvalid.textContent = mensajesError[tipo];
                return false;
            }
        }
        
        // Validar monto
        if (tipo === 'monto') {
            const monto = parseFloat(valor);
            if (isNaN(monto) || monto < 0.01) {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
                if (feedbackInvalid) feedbackInvalid.textContent = mensajesError.monto;
                return false;
            }
            if (monto > 999999999.99) {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
                if (feedbackInvalid) feedbackInvalid.textContent = 'Monto excede el límite permitido';
                return false;
            }
        }
        
        // Validar select
        if (tipo === 'select' && !valor) {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            if (feedbackInvalid) feedbackInvalid.textContent = mensajesError.select;
            return false;
        }
        
        // Todo válido
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        return true;
    }
    
    // Actualizar barra de progreso
    function actualizarProgreso() {
        let completados = 0;
        camposRequeridos.forEach(campo => {
            const input = document.getElementById(campo);
            if (input && input.value.trim() && input.classList.contains('is-valid')) {
                completados++;
            }
        });
        
        const porcentaje = Math.round((completados / camposRequeridos.length) * 100);
        const fill = document.getElementById('progressFill');
        const percent = document.getElementById('progressPercent');
        
        if (fill) fill.style.width = porcentaje + '%';
        if (percent) percent.textContent = porcentaje + '%';
    }
    
    // Contador de caracteres
    function actualizarContador(textarea) {
        const counterId = textarea.dataset.counter;
        if (!counterId) return;
        
        const counter = document.getElementById(counterId);
        if (!counter) return;
        
        const max = parseInt(textarea.getAttribute('maxlength'));
        const actual = textarea.value.length;
        
        counter.textContent = `${actual}/${max}`;
        counter.classList.remove('warning', 'danger');
        
        if (actual > max * 0.9) {
            counter.classList.add('danger');
        } else if (actual > max * 0.7) {
            counter.classList.add('warning');
        }
    }
    
    // Convertir a mayúsculas automáticamente
    function convertirMayusculas(input) {
        const tipo = input.dataset.validate;
        if (tipo === 'objeto_proyecto') return; // Este permite minúsculas
        if (['numero_contrato', 'codigo_identificacion', 'al_contrato'].includes(tipo)) {
            const pos = input.selectionStart;
            input.value = input.value.toUpperCase();
            input.setSelectionRange(pos, pos);
        }
    }
    
    // Event listeners para todos los inputs
    document.querySelectorAll('.fc-input, .fc-textarea').forEach(input => {
        // Validación en tiempo real
        input.addEventListener('input', function() {
            convertirMayusculas(this);
            validarCampo(this);
            actualizarProgreso();
            
            if (this.tagName === 'TEXTAREA') {
                actualizarContador(this);
            }
        });
        
        // Validación al perder foco
        input.addEventListener('blur', function() {
            validarCampo(this);
            actualizarProgreso();
        });
    });
    
    // ==========================================
    // VALIDACIÓN AL ENVIAR FORMULARIO
    // ==========================================
    
    document.getElementById('formContrato').addEventListener('submit', function(e) {
        let esValido = true;
        let primerInvalido = null;
        
        camposRequeridos.forEach(campo => {
            const input = document.getElementById(campo);
            if (input) {
                const valido = validarCampo(input);
                if (!valido && !primerInvalido) {
                    primerInvalido = input;
                }
                if (!valido) esValido = false;
            }
        });
        
        if (!esValido) {
            e.preventDefault();
            
            // Scroll al primer campo inválido
            if (primerInvalido) {
                primerInvalido.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => primerInvalido.focus(), 500);
            }
            
            Swal.fire({
                icon: 'warning',
                title: '⚠️ Campos incompletos',
                html: '<p style="color:#64748b;margin-top:10px;">Por favor, complete todos los campos obligatorios marcados con <span style="color:#dc2626;font-weight:700;">*</span></p>',
                confirmButtonColor: '#2563eb',
                customClass: { popup: 'rounded-4' }
            });
            
            return false;
        }
        
        // Confirmar antes de enviar
        e.preventDefault();
        
        Swal.fire({
            title: '¿Confirmar registro?',
            html: '<p style="color:#64748b;">Se guardará el contrato con los datos ingresados</p>',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="bi bi-check-circle"></i> Sí, guardar',
            cancelButtonText: 'Cancelar',
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Guardando contrato...',
                    html: 'Espere un momento mientras procesamos su solicitud',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                
                // Enviar formulario
                this.submit();
            }
        });
    });
    
    // ==========================================
    // MENSAJES SWEETALERT2
    // ==========================================
    
    <?php if(session('success')): ?>
        Swal.fire({
            icon: 'success',
            title: '✅ ¡Registro Exitoso!',
            html: '<?php echo session('success'); ?>',
            confirmButtonColor: '#16a34a',
            customClass: { popup: 'rounded-4' },
            timer: 4000,
            timerProgressBar: true
        });
    <?php endif; ?>
    
    <?php if(session('error')): ?>
        Swal.fire({
            icon: 'error',
            title: '❌ Error al guardar',
            html: '<?php echo e(session('error')); ?>',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-4' }
        });
    <?php endif; ?>
    
    <?php if($errors->any()): ?>
        Swal.fire({
            icon: 'error',
            title: '⚠️ Error de Validación',
            html: '<ul style="text-align:left;color:#64748b;margin-top:10px;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-4' }
        });
    <?php endif; ?>
    
    // Inicializar contadores de texto
    document.querySelectorAll('.fc-textarea').forEach(textarea => {
        actualizarContador(textarea);
    });
    
    // Inicializar progreso
    actualizarProgreso();
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/registros/create.blade.php ENDPATH**/ ?>