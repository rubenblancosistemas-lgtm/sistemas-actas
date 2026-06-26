

<?php $__env->startSection('title', 'Historial de Impresiones — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* ================================================
   VARIABLES GLOBALES - HISTORIAL IMPRESIONES PRO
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
    --sh-xl: 0 24px 80px rgba(15,32,68,0.28);
}

/* ================================================
   CONTENEDOR PRINCIPAL CON DOBLE FONDO
=============================================== */
.hi-root {
    min-height: 100vh;
    padding: 0 0 3rem 0;
    position: relative;
    overflow-x: hidden;
}

/* CAPA 1: IMAGEN PRINCIPAL DE FONDO */
.hi-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>");
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    opacity: 0.12;
    z-index: 0;
    pointer-events: none;
    filter: saturate(0.85) brightness(0.92);
}

/* CAPA 2: IMAGEN SECUNDARIA */
.hi-root::after {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/TRAMITES.png')); ?>");
    background-size: contain;
    background-position: right bottom;
    background-repeat: no-repeat;
    opacity: 0.06;
    z-index: 0;
    pointer-events: none;
    filter: grayscale(1) brightness(1.2);
}

/* CAPA 3: OVERLAY DE COLOR */
.hi-overlay {
    position: fixed;
    inset: 0;
    background: 
        radial-gradient(ellipse 80% 50% at 0% 0%, rgba(37,99,235,0.08) 0%, transparent 55%),
        radial-gradient(ellipse 60% 45% at 100% 100%, rgba(245,158,11,0.06) 0%, transparent 55%),
        linear-gradient(160deg, rgba(240,244,255,0.88) 0%, rgba(232,237,248,0.90) 40%, rgba(245,247,252,0.92) 100%);
    z-index: 0;
    pointer-events: none;
}

/* PARTÍCULAS DECORATIVAS */
.hi-particles {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    background-image: 
        radial-gradient(circle 2px at 8% 15%, rgba(37,99,235,0.20) 0%, transparent 100%),
        radial-gradient(circle 3px at 88% 10%, rgba(245,158,11,0.15) 0%, transparent 100%),
        radial-gradient(circle 2px at 75% 82%, rgba(37,99,235,0.12) 0%, transparent 100%),
        radial-gradient(circle 2px at 22% 90%, rgba(217,119,6,0.12) 0%, transparent 100%);
}

.hi-root > * { position: relative; z-index: 1; }

/* ================================================
   PANTALLA
=============================================== */
.hi-hero {
    position: relative;
    border-radius: 0 0 var(--r-xl) var(--r-xl);
    overflow: hidden;
    min-height: 280px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 2.5rem;
    background: 
    linear-gradient(
            115deg,
            rgba(20, 158, 168, 0.93) 0%,
            rgba(4, 70, 124, 0.88) 25%,
            rgba(30,58,138,.45) 75%,
            rgba(216, 157, 31, 0.692) 100%
        );
    backdrop-filter: blur(4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.18);
}

.hi-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.15;
    z-index: 0;
    animation: heroZoom 25s ease-in-out infinite alternate;
}

@keyframes heroZoom {
    0% { transform: scale(1) translateX(0); }
    100% { transform: scale(1.08) translateX(-15px); }
}

.hi-hero-tex {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='16' cy='16' r='1.2' fill='%23ffffff' fill-opacity='0.04'/%3E%3C/svg%3E");
    z-index: 1;
    pointer-events: none;
}

.hi-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}

.hi-orb-1 {
    width: 280px; height: 280px;
    border: 2.5px solid rgba(245,158,11,0.28);
    top: -120px; right: 220px;
    animation: float 8s ease-in-out infinite;
}

.hi-orb-2 {
    width: 420px; height: 420px;
    border: 2px solid rgba(255,255,255,0.12);
    top: -200px; right: 120px;
    animation: float 12s ease-in-out infinite reverse;
}

.hi-orb-3 {
    width: 120px; height: 120px;
    background: rgba(245,158,11,0.12);
    bottom: 30px; right: 18%;
    animation: pulse 4s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

@keyframes pulse {
    0%, 100% { opacity: 0.12; transform: scale(1); }
    50% { opacity: 0.20; transform: scale(1.1); }
}

.hi-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    z-index: 2;
    pointer-events: none;
}

.hi-hero-inner {
    position: relative;
    z-index: 3;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    width: 100%;
    padding: 2.4rem 3rem 3rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.hi-hero-left {
    display: flex;
    align-items: center;
    gap: 1.4rem;
}

.hi-hero-icon {
    width: 80px;
    height: 80px;
    border-radius: 22px;
    background: rgba(255,255,255,0.18);
    border: 3px solid rgba(255,255,255,0.32);
    backdrop-filter: blur(18px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.4rem;
    flex-shrink: 0;
    box-shadow: 0 14px 40px rgba(0,0,0,0.38), 0 0 0 1px rgba(245,158,11,0.28);
    transition: transform 0.4s var(--ease);
}

.hi-hero-icon:hover {
    transform: scale(1.1) rotate(-6deg);
}

.hi-hero-text {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.hi-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    background: rgba(245,158,11,0.25);
    border: 1.8px solid rgba(245,158,11,0.45);
    backdrop-filter: blur(14px);
    border-radius: 30px;
    padding: 6px 18px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    color: var(--gold-200);
    width: fit-content;
}

.hi-hero-title {
    font-size: 2.3rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 5px 28px rgba(0,0,0,0.55);
    margin: 0;
}

.hi-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--gold-200), var(--gold-300));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hi-hero-sub {
    font-size: 0.92rem;
    color: rgba(255,255,255,0.75);
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 5px;
}

.hi-hero-sub i { color: var(--gold-300); }

.hi-live {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 14px;
    padding: 7px 18px;
    background: rgba(34,197,94,0.25);
    border: 1.8px solid rgba(34,197,94,0.45);
    border-radius: 30px;
    font-size: 0.78rem;
    font-weight: 700;
    color: #4ade80;
    width: fit-content;
    backdrop-filter: blur(12px);
}

.hi-live::before {
    content: '';
    width: 9px; height: 9px;
    border-radius: 50%;
    background: #4ade80;
    animation: blink 2s ease infinite;
}

@keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

.hi-hero-actions {
    display: flex;
    gap: 14px;
    align-items: center;
}

.hi-btn {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 0.9rem 1.9rem;
    border-radius: 30px;
    font-size: 0.92rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.3s var(--ease);
    text-decoration: none;
    white-space: nowrap;
}

.hi-btn-gold {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-400));
    color: var(--navy-900);
    box-shadow: 0 7px 28px rgba(245,158,11,0.45);
}

.hi-btn-gold:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 40px rgba(245,158,11,0.58);
    color: var(--navy-950);
}

.hi-btn-ghost {
    background: rgba(255,255,255,0.18);
    color: white;
    border: 2.5px solid rgba(255,255,255,0.36);
    backdrop-filter: blur(14px);
}

.hi-btn-ghost:hover {
    background: rgba(255,255,255,0.28);
    border-color: rgba(255,255,255,0.55);
    color: white;
}

/* ================================================
   STATS CARDS MEJORADAS
=============================================== */
.hi-stats {
    display: grid;
    grid-template-columns: 1fr 1fr 1.7fr;
    gap: 1.6rem;
    margin: 0 2rem 2.2rem;
}

.hi-scard {
    background: rgba(255,255,255,0.98);
    backdrop-filter: blur(20px);
    border-radius: var(--r-lg);
    padding: 1.8rem 1.9rem 1.6rem;
    box-shadow: var(--sh-lg);
    border: 1.8px solid rgba(203,213,225,0.75);
    transition: all 0.38s var(--ease);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.hi-scard::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 6px;
    border-radius: var(--r-lg) var(--r-lg) 0 0;
}

.hi-scard::after {
    content: '';
    position: absolute;
    top: -50px; right: -32px;
    width: 140px; height: 140px;
    border-radius: 50%;
    opacity: 0.08;
    pointer-events: none;
}

.hi-scard:hover {
    transform: translateY(-8px);
    box-shadow: var(--sh-xl);
}

.hi-scard.c-navy::before {
    background: linear-gradient(90deg, var(--navy-500), var(--navy-400));
}

.hi-scard.c-green::before {
    background: linear-gradient(90deg, #16a34a, #22c55e);
}

.hi-scard.c-navy::after { background: var(--navy-500); }
.hi-scard.c-green::after { background: #16a34a; }

.hi-scard-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 1.2rem;
}

.hi-scard-icon {
    width: 68px; height: 68px;
    border-radius: var(--r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.9rem;
    color: white;
    flex-shrink: 0;
}

.hi-scard-icon.c-navy {
    background: linear-gradient(135deg, var(--navy-400), var(--navy-600));
    box-shadow: 0 9px 28px rgba(37,99,235,0.45);
}

.hi-scard-icon.c-green {
    background: linear-gradient(135deg, #4ade80, #16a34a);
    box-shadow: 0 9px 28px rgba(34,197,94,0.45);
}

.hi-spark { opacity: 0.68; display: block; }

.hi-scard-val {
    font-size: 2.7rem;
    font-weight: 900;
    color: var(--slate-900);
    line-height: 1;
    letter-spacing: -1px;
    margin-bottom: 5px;
}

.hi-scard-lbl {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--slate-500);
    margin-bottom: 1rem;
}

.hi-scard-foot {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    font-weight: 600;
    border-top: 1.8px solid var(--slate-100);
    padding-top: 0.9rem;
    margin-top: auto;
}

.hi-up { color: #16a34a; }
.hi-flat { color: var(--slate-500); }
.hi-scard-foot .per { color: var(--slate-500); font-weight: 400; }

/* ================================================
   CATEGORÍAS CARD PREMIUM
=============================================== */
.hi-cat-card {
    background: linear-gradient(135deg, var(--navy-800) 0%, var(--navy-600) 55%, var(--gold-500) 130%);
    border-radius: var(--r-lg);
    padding: 1.7rem 1.8rem;
    box-shadow: 0 16px 48px rgba(15,32,68,0.38);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    border: 1.8px solid rgba(255,255,255,0.15);
}

.hi-cat-card::before {
    content: '';
    position: absolute;
    top: -70px; right: -50px;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: rgba(255,255,255,0.12);
    pointer-events: none;
}

.hi-cat-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 1.1rem;
    position: relative;
    z-index: 1;
}

.hi-cat-eyebrow {
    font-size: 0.74rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.3px;
    color: rgba(255,255,255,0.80);
}

.hi-cat-total {
    font-size: 2.4rem;
    font-weight: 900;
    color: white;
    line-height: 1;
    margin-top: 6px;
    text-shadow: 0 4px 18px rgba(0,0,0,0.28);
}

.hi-cat-icon {
    width: 56px; height: 56px;
    border-radius: var(--r-md);
    background: rgba(255,255,255,0.25);
    border: 2.5px solid rgba(255,255,255,0.36);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    backdrop-filter: blur(12px);
    flex-shrink: 0;
}

.hi-cat-list {
    background: rgba(255,255,255,0.98);
    border-radius: var(--r-md);
    padding: 0.8rem;
    margin-top: auto;
    position: relative;
    z-index: 1;
    box-shadow: 0 7px 28px rgba(0,0,0,0.18);
    max-height: 160px;
    overflow-y: auto;
}

.hi-cat-list::-webkit-scrollbar { width: 7px; }
.hi-cat-list::-webkit-scrollbar-track { background: transparent; }
.hi-cat-list::-webkit-scrollbar-thumb {
    background: rgba(124,58,237,0.38);
    border-radius: 4px;
}

.hi-cat-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 0.8rem 0.9rem;
    border-radius: var(--r-sm);
    transition: background 0.25s;
}

.hi-cat-item:hover { background: rgba(240,244,255,0.92); }
.hi-cat-item + .hi-cat-item { margin-top: 5px; }

.hi-cat-item-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    flex: 1;
}

.hi-cat-item-icon {
    width: 42px; height: 42px;
    border-radius: 11px;
    background: linear-gradient(135deg, var(--navy-400), var(--navy-600));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.92rem;
    flex-shrink: 0;
    box-shadow: 0 5px 14px rgba(37,99,235,0.38);
}

.hi-cat-item-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--slate-900);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.hi-cat-item-sub {
    font-size: 0.72rem;
    color: var(--slate-500);
}

.hi-cat-item-badge {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--gold-300), var(--gold-500));
    color: white;
    font-weight: 800;
    font-size: 0.82rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 5px 14px rgba(245,158,11,0.45);
}

.hi-cat-empty {
    padding: 1.6rem;
    text-align: center;
    color: var(--slate-400);
    font-size: 0.88rem;
}

/* ================================================
   SECCIÓN Y TABLA PROFESIONAL
=============================================== */
.hi-section { padding: 0 2rem; }

.hi-table-card {
    background: rgba(255,255,255,0.98);
    backdrop-filter: blur(20px);
    border-radius: var(--r-xl);
    border: 1.8px solid rgba(203,213,225,0.80);
    box-shadow: var(--sh-lg);
    overflow: hidden;
}

.hi-table-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.4rem 1.9rem;
    background: linear-gradient(90deg, rgba(240,244,255,0.98) 0%, white 100%);
    border-bottom: 1.8px solid var(--slate-100);
    flex-wrap: wrap;
    gap: 1rem;
}

.hi-table-head h3 {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.hi-table-head h3 i { color: var(--navy-500); }

.hi-count-badge {
    padding: 7px 20px;
    border-radius: 30px;
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    font-size: 0.85rem;
    font-weight: 700;
    box-shadow: 0 6px 18px rgba(37,99,235,0.38);
}

/* ================================================
   CONTROL DE PAGINACIÓN - 10/30/50
=============================================== */
.hi-per-page-control {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0.7rem 1.2rem;
    background: rgba(248,250,252,0.95);
    border-radius: var(--r-md);
    border: 1.8px solid var(--slate-200);
}

.hi-per-page-label {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--slate-600);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.hi-per-page-select {
    padding: 0.5rem 2.5rem 0.5rem 1rem;
    border: 2px solid var(--slate-300);
    border-radius: var(--r-sm);
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--navy-700);
    background: white;
    cursor: pointer;
    transition: all 0.25s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.7rem center;
}

.hi-per-page-select:hover {
    border-color: var(--navy-400);
}

.hi-per-page-select:focus {
    outline: none;
    border-color: var(--navy-500);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.12);
}

/* ================================================
   TABLA MEJORADA
=============================================== */
.hi-table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.hi-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

.hi-table thead th {
    padding: 1.1rem 1.6rem;
    font-size: 0.78rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--navy-600);
    background: rgba(240,244,255,0.88);
    border-bottom: 2.8px solid rgba(147,197,253,0.45);
    white-space: nowrap;
    text-align: left;
}

.hi-table tbody tr {
    border-bottom: 1.8px solid rgba(203,213,225,0.45);
    transition: background 0.22s;
}

.hi-table tbody tr:hover {
    background: rgba(240,244,255,0.68);
}

.hi-table tbody tr:last-child { border-bottom: none; }

.hi-table tbody td {
    padding: 1.2rem 1.6rem;
    font-size: 0.92rem;
    color: var(--slate-700);
    vertical-align: middle;
}

.hi-fecha-main {
    font-weight: 700;
    color: var(--slate-900);
    font-size: 0.92rem;
}

.hi-fecha-sub {
    font-size: 0.78rem;
    color: var(--slate-400);
    display: block;
    margin-top: 4px;
}

.hi-contrato {
    font-family: 'JetBrains Mono','Fira Code',monospace;
    font-weight: 800;
    color: var(--navy-600);
    background: rgba(37,99,235,0.12);
    border: 1.8px solid rgba(37,99,235,0.25);
    padding: 6px 12px;
    border-radius: 9px;
    font-size: 0.88rem;
    display: inline-block;
}

.hi-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 700;
    white-space: nowrap;
}

.hi-badge.b-success {
    background: rgba(22,163,74,0.14);
    color: #15803d;
    border: 1.8px solid rgba(22,163,74,0.32);
}

.hi-badge.b-pending {
    background: rgba(245,158,11,0.14);
    color: var(--gold-500);
    border: 1.8px solid rgba(245,158,11,0.32);
}

.hi-badge.b-cat {
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
}

.hi-hoja { font-size: 0.88rem; color: var(--slate-600); }

.hi-ejemplares {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 40px;
    padding: 6px 12px;
    border-radius: 20px;
    background: linear-gradient(135deg, var(--gold-300), var(--gold-500));
    color: white;
    font-size: 0.82rem;
    font-weight: 800;
    box-shadow: 0 5px 14px rgba(245,158,11,0.42);
}

.hi-usuario {
    display: flex;
    align-items: center;
    gap: 12px;
}

.hi-usuario-avatar {
    width: 40px; height: 40px;
    border-radius: 11px;
    background: linear-gradient(135deg, var(--navy-400), var(--navy-700));
    color: white;
    font-size: 0.78rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 5px 14px rgba(37,99,235,0.38);
}

.hi-usuario-name {
    font-weight: 600;
    font-size: 0.88rem;
    color: var(--slate-900);
}

.hi-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 5.5rem 3rem;
    gap: 1.1rem;
    text-align: center;
}

.hi-empty-icon {
    width: 96px; height: 96px;
    border-radius: 26px;
    background: linear-gradient(135deg, rgba(37,99,235,0.12), rgba(30,64,175,0.12));
    border: 3.5px dashed rgba(37,99,235,0.28);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.8rem;
    color: rgba(37,99,235,0.40);
    margin-bottom: 0.7rem;
}

.hi-empty h4 {
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--slate-700);
    margin: 0;
}

.hi-empty p {
    font-size: 0.92rem;
    color: var(--slate-400);
    margin: 0;
}

/* ================================================
   PAGINACIÓN PROFESIONAL
=============================================== */
.hi-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.3rem 1.9rem;
    border-top: 1.8px solid var(--slate-100);
    background: rgba(248,250,252,0.92);
    flex-wrap: wrap;
    gap: 1.1rem;
}

.hi-pagination-info {
    font-size: 0.88rem;
    color: var(--slate-500);
    font-weight: 500;
}

.hi-pagination-info strong { color: var(--slate-900); }

.hi-pages {
    display: flex;
    gap: 8px;
    align-items: center;
}

.hi-page-btn {
    min-width: 44px;
    height: 44px;
    padding: 0 13px;
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.92rem;
    font-weight: 700;
    cursor: pointer;
    border: 2.5px solid var(--slate-200);
    background: white;
    color: var(--slate-500);
    transition: all 0.25s;
    text-decoration: none;
}

.hi-page-btn:hover:not(.disabled) {
    border-color: var(--navy-500);
    color: var(--navy-500);
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(37,99,235,0.26);
}

.hi-page-btn.active {
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    border-color: var(--navy-500);
    color: white;
    box-shadow: 0 6px 18px rgba(37,99,235,0.42);
}

.hi-page-btn.disabled {
    opacity: 0.48;
    cursor: default;
}

/* ================================================
   RESPONSIVE
=============================================== */
@media (max-width: 992px) {
    .hi-stats { grid-template-columns: 1fr 1fr; }
    .hi-cat-card { grid-column: span 2; }
}

@media (max-width: 768px) {
    .hi-stats {
        grid-template-columns: 1fr;
        margin: 0 0.95rem 1.6rem;
    }
    .hi-cat-card { grid-column: span 1; }
    .hi-hero-inner { padding: 1.9rem 1.6rem 2.2rem; }
    .hi-hero-title { font-size: 1.75rem; }
    .hi-section { padding: 0 0.95rem; }
    .hi-per-page-control { width: 100%; justify-content: space-between; }
}

/* ================================================
   MODO OSCURO
=============================================== */
[data-dark="true"] .hi-root::before,
body.dark-mode .hi-root::before {
    opacity: 0.08;
    filter: saturate(0.65) brightness(0.55);
}

body.dark-mode .hi-scard,
body.dark-mode .hi-table-card {
    background: rgba(30,41,59,0.97) !important;
}

body.dark-mode .hi-table-head {
    background: rgba(15,23,42,0.97) !important;
}

body.dark-mode .hi-per-page-control,
body.dark-mode .hi-per-page-select {
    background: rgba(15,23,42,0.8) !important;
    border-color: var(--border);
    color: var(--text);
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<div class="hi-root">
    <div class="hi-overlay"></div>
    <div class="hi-particles"></div>

    <!-- ==========================================
         HERO SECTION
    =========================================== -->
    <div class="hi-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/TRAMITES.png')); ?>" 
             alt="Historial Impresiones" 
             class="hi-hero-img" 
             onerror="this.style.display='none'">
        <div class="hi-hero-tex"></div>
        <div class="hi-orb hi-orb-1"></div>
        <div class="hi-orb hi-orb-2"></div>
        <div class="hi-orb hi-orb-3"></div>

        <svg class="hi-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            <path fill="#f0f4ff" d="M0,20 C360,42 1080,42 1440,20 L1440,40 L0,40 Z"/>
        </svg>

        <div class="hi-hero-inner">
            <div class="hi-hero-left">
                <div class="hi-hero-icon">
                    <i class="bi bi-printer-fill"></i>
                </div>
                <div class="hi-hero-text">
                    <div class="hi-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Archivo Central
                    </div>
                    <h2 class="hi-hero-title">
                        Historial de <em>Impresiones</em>
                    </h2>
                    <div class="hi-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        Registro de actas generadas e impresiones del sistema
                    </div>
                    <div class="hi-live">En tiempo real</div>
                </div>
            </div>

            <div class="hi-hero-actions">
                <a href="<?php echo e(route('dashboard')); ?>" class="hi-btn hi-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Volver al Panel
                </a>
                <button class="hi-btn hi-btn-gold" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>

    <?php
        $totalImpresiones = \App\Models\HistorialImpresion::count();
        $actasGeneradas   = $historias->whereNotNull('codigo_acta')->count() ?? 0;
        $perPage = request('per_page', 10);
    ?>

    <!-- ==========================================
         STATS CARDS
    =========================================== -->
    <div class="hi-stats">
        <div class="hi-scard c-navy">
            <div class="hi-scard-head">
                <div class="hi-scard-icon c-navy">
                    <i class="bi bi-printer-fill"></i>
                </div>
                <svg class="hi-spark" width="68" height="28" viewBox="0 0 68 28">
                    <polyline points="0,22 11,16 22,19 33,8 44,12 55,5 68,9" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,22 11,16 22,19 33,8 44,12 55,5 68,9 68,28 0,28" fill="rgba(59,130,246,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="hi-scard-val"><?php echo e(str_pad($totalImpresiones, 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="hi-scard-lbl">Impresiones Totales</div>
            <div class="hi-scard-foot">
                <i class="bi bi-calendar3 hi-flat"></i>
                <span class="hi-flat">Últimos 30 días</span>
            </div>
        </div>

        <div class="hi-scard c-green">
            <div class="hi-scard-head">
                <div class="hi-scard-icon c-green">
                    <i class="bi bi-file-earmark-check-fill"></i>
                </div>
                <svg class="hi-spark" width="68" height="28" viewBox="0 0 68 28">
                    <polyline points="0,20 11,14 22,17 33,6 44,10 55,3 68,8" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,20 11,14 22,17 33,6 44,10 55,3 68,8 68,28 0,28" fill="rgba(34,197,94,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="hi-scard-val"><?php echo e(str_pad($actasGeneradas, 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="hi-scard-lbl">Actas Generadas</div>
            <div class="hi-scard-foot">
                <i class="bi bi-check-circle-fill hi-up"></i>
                <span class="hi-up">Completadas</span>
            </div>
        </div>

        <div class="hi-cat-card">
            <div class="hi-cat-head">
                <div>
                    <div class="hi-cat-eyebrow">Categorías</div>
                    <div class="hi-cat-total"><?php echo e($categorias->count()); ?></div>
                    <small style="color:rgba(255,255,255,0.85); font-size:0.78rem;">
                        <i class="bi bi-pie-chart-fill me-1"></i>Distribución activa
                    </small>
                </div>
                <div class="hi-cat-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>
            </div>

            <div class="hi-cat-list">
                <?php if($categorias && $categorias->count() > 0): ?>
                    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="hi-cat-item">
                        <div class="hi-cat-item-left">
                            <div class="hi-cat-item-icon">
                                <i class="bi bi-folder-fill"></i>
                            </div>
                            <div style="min-width:0;">
                                <div class="hi-cat-item-name"><?php echo e(ucfirst($cat->categoria)); ?></div>
                                <div class="hi-cat-item-sub">Ejemplares: <?php echo e($cat->ejemplares ?? 0); ?></div>
                            </div>
                        </div>
                        <div class="hi-cat-item-badge"><?php echo e($cat->total); ?></div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="hi-cat-empty">Sin categorías registradas</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ==========================================
         TABLA CON PAGINACIÓN 10/30/50
    =========================================== -->
    <div class="hi-section">
        <div class="hi-table-card">
            <div class="hi-table-head">
                <h3>
                    <i class="bi bi-clock-history"></i>
                    Historial de Impresiones
                </h3>
                <span class="hi-count-badge"><?php echo e($historias->total()); ?> registros</span>
            </div>

            <?php if($historias && $historias->count() > 0): ?>
            <div class="hi-table-wrapper">
                <table class="hi-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Contrato</th>
                            <th>Acta</th>
                            <th>Hoja Ruta</th>
                            <th>Documento</th>
                            <th>Ej.</th>
                            <th>Usuario</th>
                            <th>Categoría</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $historias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $historial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <span class="hi-fecha-main"><?php echo e($historial->fecha_impresion->format('d/m/Y')); ?></span>
                                <span class="hi-fecha-sub"><?php echo e($historial->fecha_impresion->format('H:i')); ?></span>
                            </td>
                            <td>
                                <span class="hi-contrato"><?php echo e($historial->registro->numero_contrato ?? 'N/A'); ?></span>
                            </td>
                            <td>
                                <span class="hi-badge <?php echo e($historial->codigo_acta ? 'b-success' : 'b-pending'); ?>">
                                    <i class="bi bi-<?php echo e($historial->codigo_acta ? 'check-circle-fill' : 'hourglass-split'); ?>"></i>
                                    <?php echo e($historial->codigo_acta ?? 'Pendiente'); ?>

                                </span>
                            </td>
                            <td><span class="hi-hoja"><?php echo e($historial->hoja_ruta ?? '—'); ?></span></td>
                            <td><span class="hi-hoja"><?php echo e($historial->tipo_documento ?? 'Acta'); ?></span></td>
                            <td>
                                <span class="hi-ejemplares"><?php echo e($historial->ejemplares ?? 0); ?></span>
                            </td>
                            <td>
                                <div class="hi-usuario">
                                    <div class="hi-usuario-avatar">
                                        <?php echo e(strtoupper(substr($historial->user->name ?? 'SI', 0, 2))); ?>

                                    </div>
                                    <span class="hi-usuario-name">
                                        <?php echo e(Str::limit($historial->user->name ?? 'Sistema', 16)); ?>

                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="hi-badge b-cat">
                                    <i class="bi bi-tag-fill"></i>
                                    <?php echo e($historial->categoria); ?>

                                </span>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="hi-pagination">
                <div class="hi-per-page-control">
                    <span class="hi-per-page-label">Mostrar:</span>
                    <select class="hi-per-page-select" id="perPageSelect" onchange="cambiarPorPagina(this.value)">
                        <option value="10" <?php echo e($perPage == 10 ? 'selected' : ''); ?>>10 registros</option>
                        <option value="30" <?php echo e($perPage == 30 ? 'selected' : ''); ?>>30 registros</option>
                        <option value="50" <?php echo e($perPage == 50 ? 'selected' : ''); ?>>50 registros</option>
                    </select>
                </div>

                <span class="hi-pagination-info">
                    Mostrando <strong><?php echo e($historias->firstItem() ?? 1); ?></strong> — 
                    <strong><?php echo e($historias->lastItem() ?? $historias->count()); ?></strong> de 
                    <strong><?php echo e($historias->total()); ?></strong> registros
                </span>

                <?php if($historias->hasPages()): ?>
                <div class="hi-pages">
                    <?php if($historias->onFirstPage()): ?>
                        <span class="hi-page-btn disabled"><i class="bi bi-chevron-left"></i></span>
                    <?php else: ?>
                        <a class="hi-page-btn" href="<?php echo e($historias->previousPageUrl()); ?>"><i class="bi bi-chevron-left"></i></a>
                    <?php endif; ?>

                    <?php $__currentLoopData = $historias->getUrlRange(1, $historias->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page == $historias->currentPage()): ?>
                            <span class="hi-page-btn active"><?php echo e($page); ?></span>
                        <?php elseif($page == 1 || $page == $historias->lastPage() || abs($page - $historias->currentPage()) <= 2): ?>
                            <a class="hi-page-btn" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                        <?php elseif($page == $historias->currentPage() - 3 || $page == $historias->currentPage() + 3): ?>
                            <span class="hi-page-btn disabled">...</span>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($historias->hasMorePages()): ?>
                        <a class="hi-page-btn" href="<?php echo e($historias->nextPageUrl()); ?>"><i class="bi bi-chevron-right"></i></a>
                    <?php else: ?>
                        <span class="hi-page-btn disabled"><i class="bi bi-chevron-right"></i></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <?php else: ?>
            <div class="hi-empty">
                <div class="hi-empty-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <h4>No hay registros de impresiones</h4>
                <p>Las impresiones realizadas aparecerán aquí automáticamente</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Cambiar cantidad de registros por página
function cambiarPorPagina(perPage) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', perPage);
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

// Animaciones de entrada
document.addEventListener('DOMContentLoaded', function () {
    const opts = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
    const obs = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.style.opacity = '1';
                e.target.style.transform = 'translateY(0)';
                obs.unobserve(e.target);
            }
        });
    }, opts);

    document.querySelectorAll('.hi-scard, .hi-cat-card, .hi-table-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(18px)';
        el.style.transition = 'opacity 0.55s ease, transform 0.55s ease';
        obs.observe(el);
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/historial_impresiones/index.blade.php ENDPATH**/ ?>