

<?php $__env->startSection('title', 'Editar Contrato — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* ================================================
   VARIABLES GLOBALES - EDITAR CONTRATO PRO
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
   CONTENEDOR PRINCIPAL CON DOBLE FONDO
=============================================== */
.ec-root {
    min-height: 100vh;
    padding: 0 0 3rem 0;
    position: relative;
    overflow-x: hidden;
}

/* CAPA 1: IMAGEN PRINCIPAL (FONDO_CONTRACT.jpg) */
.ec-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>");
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    opacity: 0.10;
    z-index: 0;
    pointer-events: none;
    filter: saturate(0.85) brightness(0.92);
}

/* CAPA 2: IMAGEN SECUNDARIA (TRAMITES.png) */
.ec-root::after {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/TRAMITES.png')); ?>");
    background-size: contain;
    background-position: right bottom;
    background-repeat: no-repeat;
    opacity: 0.05;
    z-index: 0;
    pointer-events: none;
    filter: grayscale(1) brightness(1.2);
}

/* CAPA 3: OVERLAY DE COLOR */
.ec-overlay {
    position: fixed;
    inset: 0;
    background: 
        radial-gradient(ellipse 80% 50% at 0% 0%, rgba(37,99,235,0.06) 0%, transparent 55%),
        radial-gradient(ellipse 60% 45% at 100% 100%, rgba(245,158,11,0.05) 0%, transparent 55%),
        linear-gradient(160deg, rgba(240,244,255,0.90) 0%, rgba(232,237,248,0.92) 40%, rgba(245,247,252,0.94) 100%);
    z-index: 0;
    pointer-events: none;
}

.ec-root > * { position: relative; z-index: 1; }

/* ================================================
   HERO SECTION PREMIUM
=============================================== */
.ec-hero {
    position: relative;
    border-radius: 0 0 var(--r-xl) var(--r-xl);
    overflow: hidden;
    min-height: 220px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 2.5rem;
    background: linear-gradient(135deg, 
        rgba(90, 46, 5, 0.699) 0%, 
        rgba(133, 75, 10, 0.733) 35%, 
        rgba(206, 172, 19, 0.521) 70%, 
        rgba(136, 107, 11, 0.52) 100%);
    backdrop-filter: blur(4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.18);
}

.ec-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.12;
    z-index: 0;
    animation: heroZoom 25s ease-in-out infinite alternate;
}

@keyframes heroZoom {
    0% { transform: scale(1) translateX(0); }
    100% { transform: scale(1.08) translateX(-15px); }
}

.ec-hero-tex {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='16' cy='16' r='1.2' fill='%23ffffff' fill-opacity='0.04'/%3E%3C/svg%3E");
    z-index: 1;
    pointer-events: none;
}

.ec-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}

.ec-orb-1 {
    width: 240px; height: 240px;
    border: 2px solid rgba(245,158,11,0.25);
    top: -100px; right: 180px;
    animation: float 8s ease-in-out infinite;
}

.ec-orb-2 {
    width: 360px; height: 360px;
    border: 1.5px solid rgba(255,255,255,0.10);
    top: -170px; right: 90px;
    animation: float 12s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

.ec-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    z-index: 2;
    pointer-events: none;
}

.ec-hero-inner {
    position: relative;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 2rem 2.5rem 2.4rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.ec-hero-left {
    display: flex;
    align-items: center;
    gap: 1.3rem;
}

.ec-hero-icon {
    width: 100px;
    height: 100px;
    border-radius: 30px;
    background: rgba(255,255,255,0.16);
    border: 2.5px solid rgba(255,255,255,0.30);
    backdrop-filter: blur(16px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    flex-shrink: 0;
    box-shadow: 0 12px 36px rgba(0,0,0,0.35), 0 0 0 1px rgba(245,158,11,0.25);
    transition: transform 0.4s var(--ease);
}

.ec-hero-icon:hover {
    transform: scale(1.08) rotate(-5deg);
}

.ec-hero-text {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.ec-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(245,158,11,0.22);
    border: 1.5px solid rgba(245,158,11,0.42);
    backdrop-filter: blur(12px);
    border-radius: 30px;
    padding: 5px 16px;
    font-size: 0.70rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--gold-200);
    width: fit-content;
}

.ec-hero-title {
    font-size: 3.5rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 4px 24px rgba(0,0,0,0.52);
    margin: 0;
}

.ec-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--gold-200), var(--gold-300));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.ec-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.72);
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 4px;
}

.ec-hero-sub i { color: var(--gold-300); }

.ec-hero-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.ec-btn {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 0.85rem 1.7rem;
    border-radius: 30px;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.3s var(--ease);
    text-decoration: none;
    white-space: nowrap;
}

.ec-btn-gold {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-400));
    color: var(--navy-900);
    box-shadow: 0 6px 24px rgba(245,158,11,0.42);
}

.ec-btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 36px rgba(245,158,11,0.55);
    color: var(--navy-950);
}

.ec-btn-ghost {
    background: rgba(7, 77, 95, 0.726);
    color: white;
    border: 2.2px solid rgba(255,255,255,0.34);
    backdrop-filter: blur(12px);
}

.ec-btn-ghost:hover {
    background: rgba(255,255,255,0.26);
    border-color: rgba(255,255,255,0.52);
    color: white;
}

/* ================================================
   FORMULARIO PRINCIPAL
=============================================== */
.ec-form {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* ================================================
   TARJETAS PREMIUM
=============================================== */
.ec-card {
    background: rgba(255,255,255,0.97);
    backdrop-filter: blur(18px);
    border-radius: var(--r-lg);
    box-shadow: var(--sh);
    border: 1.5px solid rgba(203,213,225,0.70);
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: all 0.35s var(--ease);
    position: relative;
    animation: cardIn 0.6s var(--ease) backwards;
}

.ec-card:nth-child(1) { animation-delay: 0.1s; }
.ec-card:nth-child(2) { animation-delay: 0.2s; }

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

.ec-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--sh-lg);
}

.ec-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--navy-500), var(--navy-400));
}

.ec-card.c-green::before {
    background: linear-gradient(90deg, #16a34a, #22c55e);
}

.ec-card.c-amber::before {
    background: linear-gradient(90deg, var(--gold-400), var(--gold-300));
}

.ec-card-header {
    padding: 1.2rem 1.6rem;
    background: linear-gradient(135deg, rgba(240,244,255,0.96) 0%, rgba(248,250,252,0.90) 100%);
    border-bottom: 1.5px solid var(--slate-100);
    display: flex;
    align-items: center;
    gap: 13px;
}

.ec-card-icon {
    width: 46px;
    height: 46px;
    border-radius: var(--r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 6px 18px rgba(0,0,0,0.14);
}

.ec-card.c-blue .ec-card-icon {
    background: linear-gradient(135deg, var(--navy-400), var(--navy-600));
}

.ec-card.c-green .ec-card-icon {
    background: linear-gradient(135deg, #4ade80, #16a34a);
}

.ec-card.c-amber .ec-card-icon {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-500));
}

.ec-card-title {
    font-size: 0.98rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
    letter-spacing: -0.3px;
}

.ec-card-subtitle {
    font-size: 0.73rem;
    color: var(--slate-500);
    margin: 2px 0 0 0;
    font-weight: 500;
}

.ec-card-body {
    padding: 1.6rem;
}

/* ================================================
   CAMPOS DEL FORMULARIO
=============================================== */
.ec-field {
    margin-bottom: 1.4rem;
    position: relative;
}

.ec-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.76rem;
    font-weight: 700;
    color: var(--slate-700);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.6rem;
}

.ec-label i {
    font-size: 0.88rem;
    color: var(--navy-500);
}

.ec-label .required {
    color: var(--c-red);
    font-weight: 900;
    font-size: 0.88rem;
}

.ec-input-wrap {
    position: relative;
}

.ec-input-icon {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--slate-400);
    font-size: 0.98rem;
    pointer-events: none;
    z-index: 2;
    transition: color 0.25s;
}

.ec-input,
.ec-select,
.ec-textarea {
    width: 100%;
    padding: 0.82rem 1rem 0.82rem 2.7rem;
    border: 2px solid var(--slate-200);
    border-radius: var(--r-md);
    font-size: 0.90rem;
    font-family: 'Inter', sans-serif;
    background: white;
    color: var(--slate-900);
    outline: none;
    transition: all 0.25s var(--ease);
}

.ec-textarea {
    padding-left: 1rem;
    resize: vertical;
    min-height: 95px;
}

.ec-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 11px center;
    padding-right: 2.4rem;
    cursor: pointer;
}

.ec-input:focus,
.ec-select:focus,
.ec-textarea:focus {
    border-color: var(--navy-500);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.11), 0 5px 18px rgba(0,0,0,0.07);
}

.ec-input:focus ~ .ec-input-icon,
.ec-select:focus ~ .ec-input-icon {
    color: var(--navy-500);
}

.ec-input::placeholder,
.ec-textarea::placeholder {
    color: var(--slate-400);
}

/* Input Group (Monto) */
.ec-input-group {
    position: relative;
    display: flex;
    align-items: stretch;
}

.ec-input-group-prefix {
    display: flex;
    align-items: center;
    padding: 0 0.95rem;
    background: linear-gradient(135deg, var(--slate-50), var(--slate-100));
    border: 2px solid var(--slate-200);
    border-right: none;
    border-radius: var(--r-md) 0 0 var(--r-md);
    font-weight: 800;
    color: var(--c-green);
    font-size: 0.90rem;
    white-space: nowrap;
}

.ec-input-group .ec-input {
    border-radius: 0 var(--r-md) var(--r-md) 0;
    padding-left: 1rem;
    flex: 1;
}

.ec-input-group:focus-within .ec-input-group-prefix {
    border-color: var(--navy-500);
    background: linear-gradient(135deg, rgba(37,99,235,0.05), rgba(37,99,235,0.09));
}

/* Validación visual */
.ec-input.is-valid,
.ec-select.is-valid,
.ec-textarea.is-valid {
    border-color: var(--c-green);
    background: linear-gradient(135deg, rgba(22,163,74,0.02), rgba(34,197,94,0.03));
}

.ec-input.is-valid ~ .ec-input-icon,
.ec-select.is-valid ~ .ec-input-icon {
    color: var(--c-green);
}

.ec-input.is-invalid,
.ec-select.is-invalid,
.ec-textarea.is-invalid {
    border-color: var(--c-red);
    background: linear-gradient(135deg, rgba(220,38,38,0.02), rgba(220,38,38,0.03));
    animation: shake 0.4s ease;
}

.ec-input.is-invalid ~ .ec-input-icon,
.ec-select.is-invalid ~ .ec-input-icon {
    color: var(--c-red);
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.ec-feedback {
    display: none;
    align-items: center;
    gap: 5px;
    margin-top: 6px;
    font-size: 0.76rem;
    font-weight: 600;
    padding-left: 4px;
}

.ec-feedback.valid { color: var(--c-green); }
.ec-feedback.invalid { color: var(--c-red); }

.ec-input.is-valid ~ .ec-feedback.valid,
.ec-select.is-valid ~ .ec-feedback.valid,
.ec-textarea.is-valid ~ .ec-feedback.valid {
    display: flex;
}

.ec-input.is-invalid ~ .ec-feedback.invalid,
.ec-select.is-invalid ~ .ec-feedback.invalid,
.ec-textarea.is-invalid ~ .ec-feedback.invalid {
    display: flex;
}

/* Hint */
.ec-hint {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.70rem;
    color: var(--slate-500);
    margin-top: 6px;
    padding-left: 4px;
}

.ec-hint i {
    color: var(--navy-400);
    font-size: 0.83rem;
}

/* Character counter */
.ec-counter {
    position: absolute;
    right: 11px;
    bottom: -19px;
    font-size: 0.68rem;
    color: var(--slate-400);
    font-weight: 600;
}

.ec-counter.warning { color: var(--c-amber); }
.ec-counter.danger { color: var(--c-red); }

/* ================================================
   PANEL LATERAL - CLASIFICACIÓN
=============================================== */
.ec-sidebar {
    position: sticky;
    top: 20px;
}

.ec-classify-card {
    background: linear-gradient(135deg, rgba(254,243,199,0.96) 0%, rgba(252,211,77,0.96) 100%);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    box-shadow: var(--sh-md);
    border: 1.8px solid rgba(245,158,11,0.28);
    overflow: hidden;
    margin-bottom: 1.5rem;
    animation: cardIn 0.6s var(--ease) 0.3s backwards;
}

.ec-classify-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--gold-400), var(--gold-300));
}

.ec-classify-header {
    padding: 1.15rem 1.4rem;
    background: linear-gradient(135deg, rgba(255,255,255,0.38) 0%, rgba(255,255,255,0.18) 100%);
    border-bottom: 1.8px solid rgba(245,158,11,0.18);
    display: flex;
    align-items: center;
    gap: 11px;
}

.ec-classify-icon {
    width: 46px;
    height: 46px;
    border-radius: var(--r-md);
    background: linear-gradient(135deg, var(--gold-400), var(--gold-600));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    color: white;
    box-shadow: 0 6px 18px rgba(245,158,11,0.33);
}

.ec-classify-title {
    font-size: 0.96rem;
    font-weight: 800;
    color: var(--gold-600);
    margin: 0;
    letter-spacing: -0.3px;
}

.ec-classify-subtitle {
    font-size: 0.70rem;
    color: var(--gold-600);
    opacity: 0.73;
    margin: 2px 0 0 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.ec-classify-body {
    padding: 1.4rem;
}

.ec-classify-card .ec-label {
    color: var(--gold-600);
}

.ec-classify-card .ec-label i {
    color: var(--gold-500);
}

.ec-classify-card .ec-input,
.ec-classify-card .ec-select {
    background: rgba(255,255,255,0.83);
    border-color: rgba(245,158,11,0.28);
}

.ec-classify-card .ec-input:focus,
.ec-classify-card .ec-select:focus {
    border-color: var(--gold-500);
    box-shadow: 0 0 0 4px rgba(245,158,11,0.13);
    background: white;
}

/* Alerta informativa */
.ec-alert {
    background: rgba(255,255,255,0.68);
    border: 1.3px solid rgba(245,158,11,0.28);
    border-radius: var(--r-md);
    padding: 0.95rem 1.1rem;
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-top: 0.95rem;
    font-size: 0.80rem;
    color: var(--gold-600);
    line-height: 1.48;
}

.ec-alert i {
    font-size: 1.08rem;
    flex-shrink: 0;
    margin-top: 2px;
}

/* ================================================
   BOTONES DE ACCIÓN
=============================================== */
.ec-actions {
    display: flex;
    gap: 11px;
    justify-content: flex-end;
    padding: 1.2rem 1.4rem;
    background: linear-gradient(135deg, rgba(248,250,252,0.94) 0%, rgba(241,245,249,0.94) 100%);
    border-radius: var(--r-lg);
    box-shadow: var(--sh);
    border: 1.3px solid rgba(203,213,225,0.63);
    margin-top: 0.95rem;
    animation: cardIn 0.6s var(--ease) 0.4s backwards;
}

.ec-btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0.88rem 2rem;
    border-radius: 50px;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.28s var(--ease);
    text-decoration: none;
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    min-width: 155px;
}

.ec-btn-save {
    background: linear-gradient(135deg, var(--gold-400), var(--gold-500));
    color: white;
    box-shadow: 0 6px 22px rgba(130, 156, 12, 0.4);
}

.ec-btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 34px rgba(109, 151, 11, 0.53);
    color: white;
}

.ec-btn-save:active {
    transform: translateY(-1px);
}

.ec-btn-cancel {
    background: rgb(187, 42, 42);
    color: var(--slate-600);
    border: 2px solid var(--slate-300);
}

.ec-btn-cancel:hover {
    background: var(--slate-100);
    color: var(--slate-900);
    border-color: var(--slate-400);
    transform: translateY(-2px);
}

/* ================================================
   RESPONSIVE
=============================================== */
@media (max-width: 992px) {
    .ec-hero-inner { padding: 1.7rem 1.4rem 2rem; }
    .ec-hero-title { font-size: 1.6rem; }
    .ec-sidebar { position: static; }
}

@media (max-width: 768px) {
    .ec-form { padding: 0 0.73rem; }
    .ec-card-body { padding: 1.15rem; }
    .ec-actions { flex-direction: column; }
    .ec-btn-action { width: 100%; justify-content: center; }
}

/* ================================================
   MODO OSCURO
=============================================== */
[data-dark="true"] .ec-root::before,
body.dark-mode .ec-root::before {
    opacity: 0.07;
    filter: saturate(0.63) brightness(0.53);
}

body.dark-mode .ec-card,
body.dark-mode .ec-actions {
    background: rgba(30,41,59,0.96) !important;
    border-color: var(--border);
}

body.dark-mode .ec-card-header {
    background: rgba(15,23,42,0.96) !important;
    border-bottom-color: var(--border);
}

body.dark-mode .ec-input,
body.dark-mode .ec-select,
body.dark-mode .ec-textarea {
    background: rgba(15,23,42,0.58);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .ec-input:focus,
body.dark-mode .ec-select:focus,
body.dark-mode .ec-textarea:focus {
    background: rgba(15,23,42,0.78);
    border-color: var(--navy-500);
}

body.dark-mode .ec-classify-card {
    background: linear-gradient(135deg, rgba(120,80,0,0.28) 0%, rgba(146,64,14,0.28) 100%) !important;
    border-color: rgba(245,158,11,0.38);
}

body.dark-mode .ec-classify-header {
    background: rgba(0,0,0,0.18) !important;
}

body.dark-mode .ec-label {
    color: var(--slate-300);
}

body.dark-mode .ec-card-title {
    color: white;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<div class="ec-root">
    <div class="ec-overlay"></div>

    <!-- ==========================================
         HERO SECTION
    =========================================== -->
    <div class="ec-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/TRAMITES.png')); ?>" 
             alt="Editar Contrato" 
             class="ec-hero-img" 
             onerror="this.style.display='none'">
        <div class="ec-hero-tex"></div>
        <div class="ec-orb ec-orb-1"></div>
        <div class="ec-orb ec-orb-2"></div>

        <svg class="ec-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            <path fill="#f0f4ff" d="M0,20 C360,42 1080,42 1440,20 L1440,40 L0,40 Z"/>
        </svg>

        <div class="ec-hero-inner">
            <div class="ec-hero-left">
                <div class="ec-hero-icon">✏️</div>
                <div class="ec-hero-text">
                    <div class="ec-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Edición · <?php echo e(date('Y')); ?>

                    </div>
                    <h2 class="ec-hero-title">
                        Editar <em>Contrato</em>
                    </h2>
                    <div class="ec-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        Modifique la información del contrato seleccionado
                    </div>
                </div>
            </div>

            <div class="ec-hero-actions">
                <a href="<?php echo e(route('registros.index')); ?>" class="ec-btn ec-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>

    <!-- ==========================================
         FORMULARIO PRINCIPAL
    =========================================== -->
    <form id="formContrato" action="<?php echo e(route('registros.update', $registro)); ?>" method="POST" novalidate class="ec-form">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row g-4">
            <!-- ==========================================
                 COLUMNA PRINCIPAL
            =========================================== -->
            <div class="col-lg-8">
                
                <!-- 🔵 TARJETA 1: INFORMACIÓN DEL CONTRATO -->
                <div class="ec-card c-blue">
                    <div class="ec-card-header">
                        <div class="ec-card-icon">
                            <i class="bi bi-file-earmark-text-fill"></i>
                        </div>
                        <div>
                            <h3 class="ec-card-title">Información del Contrato</h3>
                            <p class="ec-card-subtitle">Datos principales del documento contractual</p>
                        </div>
                    </div>
                    <div class="ec-card-body">
                        <div class="row g-3">
                            <!-- N° Contrato -->
                            <div class="col-md-6">
                                <div class="ec-field">
                                    <label class="ec-label" for="numero_contrato">
                                        <i class="bi bi-hash"></i>
                                        N° Contrato
                                        <span class="required">*</span>
                                    </label>
                                    <div class="ec-input-wrap">
                                        <input type="text" 
                                               name="numero_contrato" 
                                               id="numero_contrato" 
                                               class="ec-input <?php $__errorArgs = ['numero_contrato'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('numero_contrato', $registro->numero_contrato)); ?>"
                                               placeholder="Ej: 001/26"
                                               required
                                               maxlength="100"
                                               data-validate="numero_contrato">
                                        <i class="bi bi-hash ec-input-icon"></i>
                                    </div>
                                    <div class="ec-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Letras, números, guiones, puntos y barras
                                    </div>
                                    <div class="ec-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Campo válido
                                    </div>
                                    <div class="ec-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Código de Identificación -->
                            <div class="col-md-6">
                                <div class="ec-field">
                                    <label class="ec-label" for="codigo_identificacion">
                                        <i class="bi bi-code-slash"></i>
                                        Código de Identificación
                                        <span class="required">*</span>
                                    </label>
                                    <div class="ec-input-wrap">
                                        <input type="text" 
                                               name="codigo_identificacion" 
                                               id="codigo_identificacion" 
                                               class="ec-input <?php $__errorArgs = ['codigo_identificacion'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('codigo_identificacion', $registro->codigo_identificacion)); ?>"
                                               placeholder="Ej: ANPE/SADM-1/O/031/25"
                                               required
                                               maxlength="150"
                                               data-validate="codigo_identificacion">
                                        <i class="bi bi-upc-scan ec-input-icon"></i>
                                    </div>
                                    <div class="ec-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Código único del sistema
                                    </div>
                                    <div class="ec-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Código válido
                                    </div>
                                    <div class="ec-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Objeto / Proyecto -->
                            <div class="col-12">
                                <div class="ec-field">
                                    <label class="ec-label" for="objeto_proyecto">
                                        <i class="bi bi-card-text"></i>
                                        Objeto / Proyecto
                                        <span class="required">*</span>
                                    </label>
                                    <div class="ec-input-wrap">
                                        <textarea name="objeto_proyecto" 
                                                  id="objeto_proyecto" 
                                                  class="ec-textarea <?php $__errorArgs = ['objeto_proyecto'];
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
                                                  data-counter="counter-objeto"><?php echo e(old('objeto_proyecto', $registro->objeto_proyecto)); ?></textarea>
                                        <span class="ec-counter" id="counter-objeto">0/500</span>
                                    </div>
                                    <div class="ec-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Permite tildes, Ñ, comas y paréntesis
                                    </div>
                                    <div class="ec-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Descripción válida
                                    </div>
                                    <div class="ec-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🟢 TARJETA 2: DATOS ECONÓMICOS -->
                <div class="ec-card c-green">
                    <div class="ec-card-header">
                        <div class="ec-card-icon">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div>
                            <h3 class="ec-card-title">Datos Económicos</h3>
                            <p class="ec-card-subtitle">Información financiera del contrato</p>
                        </div>
                    </div>
                    <div class="ec-card-body">
                        <div class="row g-3">
                            <!-- Monto -->
                            <div class="col-md-6">
                                <div class="ec-field">
                                    <label class="ec-label" for="monto">
                                        <i class="bi bi-currency-dollar"></i>
                                        Monto Total (Bs)
                                        <span class="required">*</span>
                                    </label>
                                    <div class="ec-input-group">
                                        <span class="ec-input-group-prefix">Bs.</span>
                                        <input type="number" 
                                               name="monto" 
                                               id="monto" 
                                               step="0.01" 
                                               min="0.01"
                                               class="ec-input <?php $__errorArgs = ['monto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('monto', $registro->monto)); ?>"
                                               placeholder="0.00"
                                               required
                                               data-validate="monto">
                                    </div>
                                    <div class="ec-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Ingrese el monto total del contrato
                                    </div>
                                    <div class="ec-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Monto válido
                                    </div>
                                    <div class="ec-feedback invalid">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span></span>
                                    </div>
                                </div>
                            </div>

                            <!-- Al Contrato (Referencia) -->
                            <div class="col-md-6">
                                <div class="ec-field">
                                    <label class="ec-label" for="al_contrato">
                                        <i class="bi bi-link-45deg"></i>
                                        Al Contrato
                                        <small style="color: var(--slate-500); font-weight: 500; text-transform: none; letter-spacing: 0;">(Modificatorios)</small>
                                    </label>
                                    <div class="ec-input-wrap">
                                        <input type="text" 
                                               name="al_contrato" 
                                               id="al_contrato" 
                                               class="ec-input <?php $__errorArgs = ['al_contrato'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                               value="<?php echo e(old('al_contrato', $registro->al_contrato)); ?>"
                                               placeholder="Ej: CONTRATO Nº 016/18"
                                               maxlength="255"
                                               data-validate="al_contrato">
                                        <i class="bi bi-link-45deg ec-input-icon"></i>
                                    </div>
                                    <div class="ec-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Solo para modificatorios. Permite ':' y 'º'
                                    </div>
                                    <div class="ec-feedback valid">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Referencia válida
                                    </div>
                                    <div class="ec-feedback invalid">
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
                <div class="ec-sidebar">
                    
                    <!-- 🟡 PANEL DE CLASIFICACIÓN -->
                    <div class="ec-classify-card">
                        <div class="ec-classify-header">
                            <div class="ec-classify-icon">
                                <i class="bi bi-tags-fill"></i>
                            </div>
                            <div>
                                <h3 class="ec-classify-title">Clasificación</h3>
                                <p class="ec-classify-subtitle">Categorización del contrato</p>
                            </div>
                        </div>
                        <div class="ec-classify-body">
                            
                            <!-- Tipo de Contrato -->
                            <div class="ec-field">
                                <label class="ec-label" for="tipo_contrato_id">
                                    <i class="bi bi-collection"></i>
                                    Tipo de Contrato
                                    <span class="required">*</span>
                                </label>
                                <div class="ec-input-wrap">
                                    <select name="tipo_contrato_id" 
                                            id="tipo_contrato_id" 
                                            class="ec-select <?php $__errorArgs = ['tipo_contrato_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            required
                                            data-validate="select">
                                        <option value="">-- Seleccione un tipo --</option>
                                        <?php $__currentLoopData = $tipos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($tipo->id); ?>" <?php echo e(old('tipo_contrato_id', $registro->tipo_contrato_id) == $tipo->id ? 'selected' : ''); ?>>
                                                <?php echo e(strtoupper($tipo->nombre)); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <i class="bi bi-collection ec-input-icon"></i>
                                </div>
                                <div class="ec-feedback valid">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Tipo seleccionado
                                </div>
                                <div class="ec-feedback invalid">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span></span>
                                </div>
                            </div>

                            <!-- Empresa -->
                            <div class="ec-field">
                                <label class="ec-label" for="empresa_id">
                                    <i class="bi bi-building"></i>
                                    Empresa Contratista
                                    <span class="required">*</span>
                                </label>
                                <div class="ec-input-wrap">
                                    <select name="empresa_id" 
                                            id="empresa_id" 
                                            class="ec-select <?php $__errorArgs = ['empresa_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                            required
                                            data-validate="select">
                                        <option value="">-- Seleccione una empresa --</option>
                                        <?php $__currentLoopData = $empresas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $empresa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($empresa->id); ?>" <?php echo e(old('empresa_id', $registro->empresa_id) == $empresa->id ? 'selected' : ''); ?>>
                                                <?php echo e(strtoupper($empresa->nombre)); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                    <i class="bi bi-building ec-input-icon"></i>
                                </div>
                                <div class="ec-feedback valid">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Empresa seleccionada
                                </div>
                                <div class="ec-feedback invalid">
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span></span>
                                </div>
                            </div>

                            <!-- Alerta informativa -->
                            <div class="ec-alert">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <strong>Verificación requerida</strong><br>
                                    Asegúrese que los datos coincidan con los documentos oficiales antes de guardar.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="ec-actions">
                        <a href="<?php echo e(route('registros.index')); ?>" class="ec-btn-action ec-btn-cancel">
                            <i class="bi bi-x-lg"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="ec-btn-action ec-btn-save">
                            <i class="bi bi-save-fill"></i>
                            Actualizar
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
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // SISTEMA DE VALIDACIÓN PREMIUM
    // ==========================================
    
    const patrones = {
        numero_contrato: /^[A-Z0-9Ñ\s\/\-\.\°]+$/i,
        codigo_identificacion: /^[A-Z0-9Ñ\s\/\-\.\°]+$/i,
        objeto_proyecto: /^[A-Z0-9Ñ\s\.\,\(\)\:\-áéíóúÁÉÍÓÚ]+$/i,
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
    
    const camposRequeridos = ['numero_contrato', 'codigo_identificacion', 'objeto_proyecto', 'monto', 'tipo_contrato_id', 'empresa_id'];
    
    function validarCampo(input) {
        const tipo = input.dataset.validate;
        const valor = input.value.trim();
        const feedbackInvalid = input.closest('.ec-field').querySelector('.ec-feedback.invalid span');
        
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
        
        if (tipo && patrones[tipo]) {
            if (!patrones[tipo].test(valor)) {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
                if (feedbackInvalid) feedbackInvalid.textContent = mensajesError[tipo];
                return false;
            }
        }
        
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
        
        if (tipo === 'select' && !valor) {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            if (feedbackInvalid) feedbackInvalid.textContent = mensajesError.select;
            return false;
        }
        
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
        return true;
    }
    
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
    
    function convertirMayusculas(input) {
        const tipo = input.dataset.validate;
        if (tipo === 'objeto_proyecto') return;
        if (['numero_contrato', 'codigo_identificacion', 'al_contrato'].includes(tipo)) {
            const pos = input.selectionStart;
            input.value = input.value.toUpperCase();
            input.setSelectionRange(pos, pos);
        }
    }
    
    document.querySelectorAll('.ec-input, .ec-textarea').forEach(input => {
        input.addEventListener('input', function() {
            convertirMayusculas(this);
            validarCampo(this);
            
            if (this.tagName === 'TEXTAREA') {
                actualizarContador(this);
            }
        });
        
        input.addEventListener('blur', function() {
            validarCampo(this);
        });
    });
    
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
        
        Swal.fire({
            title: 'Actualizando contrato...',
            html: 'Espere un momento mientras procesamos su solicitud',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });
    
    <?php if(session('success')): ?>
        Swal.fire({
            icon: 'success',
            title: '✅ ¡Actualización Exitosa!',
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
            title: '❌ Error al actualizar',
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
    
    document.querySelectorAll('.ec-textarea').forEach(textarea => {
        actualizarContador(textarea);
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/registros/edit.blade.php ENDPATH**/ ?>