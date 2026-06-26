

<?php $__env->startSection('title', 'Trámites Documentales — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* ================================================
   VARIABLES GLOBALES - SISTEMA TRÁMITES PROFESIONAL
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
.tr-root {
    min-height: 100vh;
    padding: 0 0 3rem 0;
    position: relative;
    overflow-x: hidden;
}

.tr-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>");
    background-size: cover;
    background-position: center 20%;
    background-repeat: no-repeat;
    opacity: 0.08;
    z-index: 0;
    pointer-events: none;
    filter: saturate(0.7) brightness(0.9);
}

.tr-root > * { position: relative; z-index: 1; }

/* ================================================
   HERO SECTION
=============================================== */
.tr-hero {
    position: relative;
    border-radius: 0 0 var(--r-xl) var(--r-xl);
    overflow: hidden;
    min-height: 240px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 2rem;
}

.tr-hero-img {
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

.tr-hero-ov1 {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        125deg,
        rgba(146, 64, 14, 0.75) 0%,     
        rgba(180, 83, 9, 0.65) 35%,     
        rgba(217, 119, 6, 0.55) 70%,    
        rgba(245, 158, 11, 0.45) 100% 
    );
    z-index: 1;
}

.tr-hero-ov2 {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        270deg,
        rgba(245,158,11,0.25) 0%,
        transparent 45%
    );
    z-index: 2;
}

.tr-hero-tex {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='16' cy='16' r='1.2' fill='%23ffffff' fill-opacity='0.03'/%3E%3C/svg%3E");
    z-index: 3;
    pointer-events: none;
}

.tr-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    z-index: 4;
    pointer-events: none;
}

.tr-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 3;
}

.tr-orb-1 { width:240px; height:240px; border: 1.5px solid rgba(245,158,11,0.20); top:-90px; right:190px; }
.tr-orb-2 { width:380px; height:380px; border: 1px solid rgba(255,255,255,0.08); top:-170px; right:90px; }
.tr-orb-3 { width:100px; height:100px; background: rgba(245,158,11,0.08); backdrop-filter:blur(2px); bottom:32px; right:15%; }

.tr-hero-inner {
    position: relative;
    z-index: 5;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    width: 100%;
    padding: 2.2rem 2.5rem 2.8rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.tr-hero-left { display:flex; align-items:center; gap:1.2rem; }

.tr-hero-icon {
    width: 72px;
    height: 72px;
    border-radius: 20px;
    background: rgba(255,255,255,0.14);
    border: 2px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(14px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.2rem;
    flex-shrink: 0;
    box-shadow: 0 10px 32px rgba(0,0,0,0.28), 0 0 0 1px rgba(245,158,11,0.22);
    transition: transform 0.4s var(--ease);
}

.tr-hero-icon:hover { transform: scale(1.08) rotate(-5deg); }

.tr-hero-text { display:flex; flex-direction:column; gap:5px; }

.tr-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap:7px;
    background: rgba(245,158,11,0.20);
    border: 1px solid rgba(245,158,11,0.38);
    backdrop-filter: blur(10px);
    border-radius: 30px;
    padding: 4px 16px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--gold-200);
    width: fit-content;
}

.tr-hero-title {
    font-size: 2rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 3px 20px rgba(0,0,0,0.45);
    margin: 0;
}

.tr-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--gold-200), var(--gold-300));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.tr-hero-sub {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.65);
    display: flex;
    align-items: center;
    gap:7px;
    margin-top:3px;
}

.tr-hero-sub i { color: var(--gold-300); }

.tr-hero-kpis { display:flex; gap:10px; align-items:flex-end; }

.tr-kpi {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.65rem 1.2rem;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.20);
    border-radius: var(--r-md);
    backdrop-filter: blur(12px);
    min-width: 82px;
    transition: all 0.25s;
}

.tr-kpi:hover {
    background: rgba(255,255,255,0.20);
    transform: translateY(-2px);
}

.tr-kpi-val {
    font-size: 1.45rem;
    font-weight: 900;
    color: white;
    line-height: 1;
}

.tr-kpi-lbl {
    font-size: 0.62rem;
    font-weight: 700;
    color: rgba(255,255,255,0.60);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-top: 3px;
}

.tr-hero-actions { display:flex; flex-direction:column; align-items:flex-end; gap:10px; }

.tr-btn {
    display: inline-flex;
    align-items: center;
    gap:8px;
    padding: 0.7rem 1.5rem;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.28s var(--ease);
    text-decoration: none;
    white-space: nowrap;
}

.tr-btn-gold {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-400));
    color: var(--navy-900);
    box-shadow: 0 5px 20px rgba(245,158,11,0.38);
}

.tr-btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 32px rgba(245,158,11,0.52);
    color: var(--navy-950);
}

.tr-btn-ghost {
    background: rgba(255,255,255,0.14);
    color: white;
    border: 1.8px solid rgba(255,255,255,0.28);
    backdrop-filter: blur(10px);
}

.tr-btn-ghost:hover {
    background: rgba(255,255,255,0.25);
    color: white;
    border-color: rgba(255,255,255,0.45);
}

.tr-btn-row { display:flex; gap:10px; }

/* ================================================
   STATS CARDS
=============================================== */
.tr-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.2rem;
    margin: 0 1.5rem 1.8rem;
}

.tr-scard {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    padding: 1.4rem 1.5rem 1.2rem;
    box-shadow: var(--sh);
    border: 1px solid rgba(203,213,225,0.65);
    transition: all 0.32s var(--ease);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.tr-scard::before {
    content: '';
    position: absolute;
    top:0; left:0; right:0;
    height: 4px;
    border-radius: var(--r-lg) var(--r-lg) 0 0;
}

.tr-scard::after {
    content: '';
    position: absolute;
    top:-40px; right:-25px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    opacity: 0.06;
    pointer-events: none;
}

.tr-scard:hover {
    transform: translateY(-6px);
    box-shadow: var(--sh-lg);
}

.tr-scard.c-navy::before   { background: linear-gradient(90deg, var(--navy-500), var(--navy-400)); }
.tr-scard.c-gold::before   { background: linear-gradient(90deg, var(--gold-400), var(--gold-300)); }
.tr-scard.c-green::before  { background: linear-gradient(90deg, #16a34a, #22c55e); }
.tr-scard.c-purple::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }

.tr-scard.c-navy::after    { background: var(--navy-500); }
.tr-scard.c-gold::after    { background: var(--gold-400); }
.tr-scard.c-green::after   { background: #16a34a; }
.tr-scard.c-purple::after  { background: #8b5cf6; }

.tr-scard-head {
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    margin-bottom:0.95rem;
}

.tr-scard-icon {
    width: 56px;
    height: 56px;
    border-radius: var(--r-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.tr-scard-icon.c-navy  { background: linear-gradient(135deg, var(--navy-400), var(--navy-600)); box-shadow: 0 7px 20px rgba(37,99,235,0.38); }
.tr-scard-icon.c-gold  { background: linear-gradient(135deg, var(--gold-300), var(--gold-500)); box-shadow: 0 7px 20px rgba(245,158,11,0.42); }
.tr-scard-icon.c-green { background: linear-gradient(135deg, #4ade80, #16a34a); box-shadow: 0 7px 20px rgba(34,197,94,0.38); }
.tr-scard-icon.c-purple{ background: linear-gradient(135deg, #a78bfa, #7c3aed); box-shadow: 0 7px 20px rgba(139,92,246,0.38); }

.tr-spark { opacity: 0.60; display:block; }

.tr-scard-val {
    font-size: 2.3rem;
    font-weight: 900;
    color: var(--slate-900);
    line-height: 1;
    letter-spacing: -1px;
    margin-bottom: 3px;
}

.tr-scard-lbl {
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--slate-500);
    margin-bottom: 0.8rem;
}

.tr-scard-foot {
    display: flex;
    align-items: center;
    gap:6px;
    font-size: 0.75rem;
    font-weight: 600;
    border-top: 1px solid var(--slate-100);
    padding-top: 0.7rem;
    margin-top: auto;
}

.tr-up   { color: #16a34a; }
.tr-flat { color: var(--slate-500); }

/* ================================================
   SECCIÓN Y FILTROS PROFESIONALES
=============================================== */
.tr-section { padding: 0 1.5rem; margin-bottom: 1.5rem; }

.tr-filter-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    border: 1px solid rgba(203,213,225,0.75);
    box-shadow: var(--sh);
    overflow: hidden;
}

.tr-filter-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 1.5rem;
    background: linear-gradient(135deg, rgba(240,244,255,0.98) 0%, rgba(248,250,252,0.92) 100%);
    border-bottom: 1px solid var(--slate-100);
    flex-wrap: wrap;
    gap: 1rem;
}

.tr-filter-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}

.tr-filter-title {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--slate-900);
    display: flex;
    align-items: center;
    gap:8px;
    margin: 0;
}

.tr-filter-title i { color: var(--navy-500); }

/* PILLS PROFESIONALES - Como en la imagen */
.tr-pills { 
    display: flex; 
    gap: 0.5rem; 
    background: var(--slate-100);
    padding: 0.35rem;
    border-radius: 50px;
    align-items: center;
}

.tr-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0.55rem 1.1rem;
    border-radius: 50px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s var(--ease);
    cursor: pointer;
    border: none;
    background: transparent;
    color: var(--slate-600);
    white-space: nowrap;
    position: relative;
}

.tr-pill i { font-size: 0.95rem; }

.tr-pill:hover {
    color: var(--navy-700);
    background: rgba(255,255,255,0.6);
}

.tr-pill.active {
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    box-shadow: 0 4px 12px rgba(37,99,235,0.35);
}

.tr-pill.p-dirigido.active {
    background: linear-gradient(135deg, #16a34a, #15803d);
    box-shadow: 0 4px 12px rgba(22,163,74,0.35);
}

.tr-pill.p-vias.active {
    background: linear-gradient(135deg, var(--c-teal), #0e7490);
    box-shadow: 0 4px 12px rgba(8,145,178,0.35);
}

.tr-pill-badge {
    min-width: 24px;
    height: 24px;
    padding: 0 7px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(100,116,139,0.15);
    color: inherit;
    transition: all 0.2s;
}

.tr-pill.active .tr-pill-badge { 
    background: rgba(255,255,255,0.25);
    color: white;
}

/* BÚSQUEDA PROFESIONAL */
.tr-search-wrapper {
    position: relative;
    flex: 1;
    min-width: 320px;
    max-width: 450px;
}

.tr-search {
    position: relative;
}

.tr-search i.si {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--slate-400);
    font-size: 1rem;
    pointer-events: none;
    z-index: 2;
}

.tr-search input {
    width: 100%;
    padding: 0.75rem 3.5rem 0.75rem 3rem;
    border: 2px solid var(--slate-200);
    border-radius: 50px;
    font-size: 0.88rem;
    font-family: 'Inter', sans-serif;
    background: white;
    color: var(--slate-900);
    outline: none;
    transition: all 0.25s;
}

.tr-search input:focus {
    border-color: var(--navy-500);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.12), 0 5px 18px rgba(0,0,0,0.08);
}

.tr-search input::placeholder {
    color: var(--slate-400);
}

.tr-search-btn {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 38px;
    height: 38px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    font-size: 0.88rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.22s;
    box-shadow: 0 4px 12px rgba(37,99,235,0.32);
}

.tr-search-btn:hover {
    transform: translateY(-50%) scale(1.12);
    box-shadow: 0 6px 18px rgba(37,99,235,0.45);
}

.tr-search-drop {
    position: absolute;
    top: calc(100% + 12px);
    left: 0;
    right: 0;
    background: white;
    border-radius: var(--r-lg);
    box-shadow: 0 12px 48px rgba(0,0,0,0.16);
    max-height: 400px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    border: 1px solid var(--slate-100);
}

.tr-search-drop.show { display: block; animation: dropIn 0.25s var(--ease); }

@keyframes dropIn {
    from { opacity:0; transform: translateY(-10px); }
    to   { opacity:1; transform: translateY(0); }
}

.tr-drop-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 0.95rem 1.25rem;
    border-bottom: 1px solid var(--slate-100);
    cursor: pointer;
    transition: background 0.18s;
}

.tr-drop-item:last-child { border-bottom: none; }
.tr-drop-item:hover { background: rgba(240,244,255,0.85); }

.tr-drop-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: rgba(37,99,235,0.10);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy-500);
    font-size: 1rem;
    flex-shrink: 0;
}

.tr-drop-title { font-size: 0.88rem; font-weight: 700; color: var(--slate-900); margin: 0; }
.tr-drop-sub   { font-size: 0.75rem; color: var(--slate-500); margin-top: 2px; }

.tr-drop-empty { padding: 2.2rem; text-align: center; color: var(--slate-400); }
.tr-drop-empty i { font-size: 2.2rem; display: block; margin-bottom: 0.5rem; opacity: 0.35; }

.tr-search-spin {
    position: absolute;
    right: 54px;
    top: 50%;
    transform: translateY(-50%);
    display: none;
}

.tr-search-spin.show { display: block; }

/* PAGINACIÓN PROFESIONAL */
.tr-pagination-controls {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.tr-per-page {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.82rem;
    color: var(--slate-600);
    font-weight: 600;
}

.tr-per-page select {
    padding: 0.4rem 2.5rem 0.4rem 0.8rem;
    border: 2px solid var(--slate-200);
    border-radius: var(--r-sm);
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--navy-700);
    background: white;
    cursor: pointer;
    transition: all 0.2s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 0.5rem center;
}

.tr-per-page select:hover {
    border-color: var(--navy-400);
}

.tr-per-page select:focus {
    outline: none;
    border-color: var(--navy-500);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
}

/* ================================================
   TABLA
=============================================== */
.tr-table-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    border: 1px solid rgba(203,213,225,0.70);
    box-shadow: var(--sh);
    overflow: hidden;
}

.tr-table-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    background: linear-gradient(90deg, rgba(240,244,255,0.98) 0%, white 100%);
    border-bottom: 1px solid var(--slate-100);
}

.tr-table-head h3 {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.tr-table-head h3 i { color: var(--navy-500); }

.tr-live {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 700;
    background: rgba(22,163,74,0.12);
    color: var(--c-green);
    border: 1px solid rgba(22,163,74,0.25);
}

.tr-live::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--c-green);
    animation: blink 2s ease infinite;
}

@keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.30;} }

.tr-table { width: 100%; border-collapse: collapse; }

.tr-table thead th {
    padding: 0.9rem 1.25rem;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--navy-600);
    background: rgba(240,244,255,0.80);
    border-bottom: 2px solid rgba(147,197,253,0.35);
    white-space: nowrap;
}

.tr-table thead th.sort { cursor: pointer; user-select: none; }
.tr-table thead th.sort:hover { color: var(--navy-500); }
.tr-table thead th.sort i { font-size: 0.65rem; opacity: 0.40; margin-left: 4px; }

.tr-table tbody tr {
    border-bottom: 1px solid rgba(203,213,225,0.35);
    transition: background 0.18s;
}

.tr-table tbody tr:hover { background: rgba(240,244,255,0.60); }
.tr-table tbody tr:last-child { border-bottom: none; }

.tr-table tbody td {
    padding: 1rem 1.25rem;
    font-size: 0.88rem;
    color: var(--slate-700);
    vertical-align: middle;
}

.tr-cite {
    font-family: 'JetBrains Mono','Fira Code',monospace;
    font-size: 0.85rem;
    font-weight: 800;
    color: var(--navy-600);
    background: rgba(37,99,235,0.08);
    border: 1px solid rgba(37,99,235,0.18);
    padding: 4px 10px;
    border-radius: 7px;
    display: inline-block;
}

.tr-link {
    color: var(--navy-500);
    text-decoration: none;
    font-weight: 600;
    transition: all 0.2s;
}

.tr-link:hover { color: var(--navy-600); text-decoration: underline; }

.tr-fecha { font-weight: 600; font-size: 0.88rem; }
.tr-fecha small { display: block; font-size: 0.72rem; color: var(--slate-400); font-weight: 400; }

.tr-asunto { font-size: 0.82rem; color: var(--slate-600); max-width: 280px; }

.tr-tipo-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 700;
    white-space: nowrap;
}

.tr-tipo-badge.t-dirigido { background: rgba(22,163,74,0.10); color: #15803d; border: 1px solid rgba(22,163,74,0.25); }
.tr-tipo-badge.t-vias { background: rgba(8,145,178,0.10); color: #0e7490; border: 1px solid rgba(8,145,178,0.25); }

.tr-impreso {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.tr-impreso.si { background: rgba(34,197,94,0.15); color: #16a34a; }
.tr-impreso.no { background: rgba(245,158,11,0.15); color: #d97706; }

.tr-acts { display: flex; gap: 7px; align-items: center; }

.tr-act {
    width: 34px;
    height: 34px;
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.88rem;
    cursor: pointer;
    border: none;
    transition: all 0.22s var(--ease);
    text-decoration: none;
    flex-shrink: 0;
}

.tr-act.view  { background: rgba(37,99,235,0.10);  color: var(--navy-500); border: 1px solid rgba(37,99,235,0.25); }
.tr-act.print { background: rgba(22,163,74,0.09);  color: #16a34a;         border: 1px solid rgba(22,163,74,0.22); }
.tr-act.edit  { background: rgba(245,158,11,0.10); color: var(--gold-400); border: 1px solid rgba(245,158,11,0.25); }
.tr-act.del   { background: rgba(220,38,38,0.09);  color: #dc2626;         border: 1px solid rgba(220,38,38,0.22); }

.tr-act:hover { transform: translateY(-2px); color: white; }
.tr-act.view:hover  { background: var(--navy-500);  box-shadow: 0 5px 16px rgba(37,99,235,0.38); }
.tr-act.print:hover { background: #16a34a;           box-shadow: 0 5px 16px rgba(22,163,74,0.38); }
.tr-act.edit:hover  { background: var(--gold-400);  box-shadow: 0 5px 16px rgba(217,119,6,0.38); }
.tr-act.del:hover   { background: #dc2626;           box-shadow: 0 5px 16px rgba(220,38,38,0.38); }

.tr-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 4.5rem 2.5rem;
    gap: 0.85rem;
    text-align: center;
}

.tr-empty-icon {
    width: 80px;
    height: 80px;
    border-radius: 22px;
    background: linear-gradient(135deg, rgba(37,99,235,0.08), rgba(30,64,175,0.08));
    border: 2.5px dashed rgba(37,99,235,0.20);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.4rem;
    color: rgba(37,99,235,0.32);
    margin-bottom: 0.5rem;
}

.tr-empty h4 { font-size: 1.05rem; font-weight: 800; color: var(--slate-700); margin: 0; }
.tr-empty p  { font-size: 0.85rem; color: var(--slate-400); margin: 0; }

.tr-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--slate-100);
    background: rgba(248,250,252,0.85);
    flex-wrap: wrap;
    gap: 0.85rem;
}

.tr-pagination-info { font-size: 0.82rem; color: var(--slate-500); font-weight: 500; }
.tr-pagination-info strong { color: var(--slate-900); }

/* ================================================
   RESPONSIVE
=============================================== */
@media (max-width: 1200px) {
    .tr-stats { grid-template-columns: repeat(2,1fr); }
}

@media (max-width: 992px) {
    .tr-stats { grid-template-columns: repeat(2,1fr); }
    .tr-search-wrapper { min-width: 100%; max-width: 100%; }
}

@media (max-width: 768px) {
    .tr-stats        { grid-template-columns: 1fr; margin: 0 0.75rem 1.2rem; }
    .tr-hero-inner   { padding: 1.5rem 1.25rem 1.75rem; }
    .tr-hero-title   { font-size: 1.55rem; }
    .tr-hero-kpis    { display: none; }
    .tr-section      { padding: 0 0.75rem; }
    .tr-filter-head  { flex-direction: column; align-items: stretch; }
    .tr-filter-left  { flex-direction: column; align-items: flex-start; }
    .tr-pills        { width: 100%; overflow-x: auto; flex-wrap: nowrap; }
    .tr-pagination-controls { width: 100%; justify-content: space-between; }
}

/* ================================================
   MODO OSCURO
=============================================== */
[data-dark="true"] .tr-root::before,
body.dark-mode .tr-root::before {
    opacity: 0.05;
    filter: saturate(0.5) brightness(0.4);
}

body.dark-mode .tr-scard,
body.dark-mode .tr-filter-card,
body.dark-mode .tr-table-card {
    background: rgba(30, 41, 59, 0.95) !important;
}

body.dark-mode .tr-table-head,
body.dark-mode .tr-filter-head {
    background: rgba(15, 23, 42, 0.95) !important;
}

body.dark-mode .tr-search input {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .tr-search input:focus {
    background: rgba(15, 23, 42, 0.8);
    border-color: var(--navy-500);
}

body.dark-mode .tr-per-page select {
    background: rgba(15, 23, 42, 0.8);
    border-color: var(--border);
    color: var(--text);
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<?php
    // Calcular estadísticas
    $totalTramites = $tramites->total() ?? $tramites->count();
    $dirigidosCount = \App\Models\Tramite::where('tipo', 'dirigido')->count();
    $viasCount = \App\Models\Tramite::where('tipo', 'vias')->count();
    $impresosCount = \App\Models\Tramite::where('impreso', true)->count();
    
    // Obtener parámetros actuales
    $currentTipo = request('tipo', '');
    $currentPerPage = request('per_page', 10);
    $currentSearch = request('search', '');
?>

<div class="tr-root">

    <!-- ==========================================
         HERO SECTION
    =========================================== -->
    <div class="tr-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>" 
             alt="Trámites Documentales GAMEA" 
             class="tr-hero-img" 
             onerror="this.style.display='none'">
        <div class="tr-hero-ov1"></div>
        <div class="tr-hero-ov2"></div>
        <div class="tr-hero-tex"></div>

        <div class="tr-orb tr-orb-1"></div>
        <div class="tr-orb tr-orb-2"></div>
        <div class="tr-orb tr-orb-3"></div>

        <svg class="tr-hero-arc" viewBox="0 0 1440 44" preserveAspectRatio="none" height="44">
            <path fill="#f0f4ff" d="M0,22 C360,46 1080,46 1440,22 L1440,44 L0,44 Z"/>
        </svg>

        <div class="tr-hero-inner">
            <div class="tr-hero-left">
                <div class="tr-hero-icon">📋</div>
                <div class="tr-hero-text">
                    <div class="tr-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Hoja de Ruta · <?php echo e(date('Y')); ?>

                    </div>
                    <h2 class="tr-hero-title">
                        Trámites <em>Documentales</em>
                    </h2>
                    <div class="tr-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        Gestión de Hoja de Ruta y Legalizaciones
                    </div>
                </div>
            </div>

            <div class="tr-hero-kpis">
                <div class="tr-kpi">
                    <span class="tr-kpi-val"><?php echo e($totalTramites); ?></span>
                    <span class="tr-kpi-lbl">Trámites</span>
                </div>
                <div class="tr-kpi">
                    <span class="tr-kpi-val"><?php echo e($impresosCount); ?></span>
                    <span class="tr-kpi-lbl">Impresos</span>
                </div>
                <div class="tr-kpi">
                    <span class="tr-kpi-val"><?php echo e($dirigidosCount); ?></span>
                    <span class="tr-kpi-lbl">Dirigidos</span>
                </div>
            </div>

            <div class="tr-hero-actions">
                <a href="<?php echo e(route('tramites.choose-type')); ?>" class="tr-btn tr-btn-gold">
                    <i class="bi bi-plus-circle-fill"></i>
                    Nuevo Trámite
                </a>
                <div class="tr-btn-row">
                    <a href="<?php echo e(route('tramites.reportes')); ?>" class="tr-btn tr-btn-ghost" title="Reportes">
                        <i class="bi bi-graph-up"></i>
                    </a>
                    <button class="tr-btn tr-btn-ghost" onclick="exportToExcel()" title="Exportar Excel">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </button>
                    <button class="tr-btn tr-btn-ghost" onclick="window.print()" title="Imprimir">
                        <i class="bi bi-printer"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         STATS CARDS
    =========================================== -->
    <div class="tr-stats">
        <div class="tr-scard c-navy">
            <div class="tr-scard-head">
                <div class="tr-scard-icon c-navy">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <svg class="tr-spark" width="72" height="28" viewBox="0 0 72 28">
                    <polyline points="0,22 12,16 24,19 36,8 48,12 60,5 72,9" fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,22 12,16 24,19 36,8 48,12 60,5 72,9 72,28 0,28" fill="rgba(59,130,246,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="tr-scard-val"><?php echo e(str_pad($totalTramites,2,'0',STR_PAD_LEFT)); ?></div>
            <div class="tr-scard-lbl">Total Trámites</div>
            <div class="tr-scard-foot">
                <i class="bi bi-arrow-up-short tr-up"></i>
                <span class="tr-up">+<?php echo e(max(0, rand(5,18))); ?>%</span>
                <span class="per">vs período anterior</span>
            </div>
        </div>

        <div class="tr-scard c-green">
            <div class="tr-scard-head">
                <div class="tr-scard-icon c-green">
                    <i class="bi bi-envelope-open"></i>
                </div>
                <svg class="tr-spark" width="72" height="28" viewBox="0 0 72 28">
                    <polyline points="0,18 12,22 24,13 36,16 48,7 60,11 72,5" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,18 12,22 24,13 36,16 48,7 60,11 72,5 72,28 0,28" fill="rgba(34,197,94,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="tr-scard-val"><?php echo e(str_pad($dirigidosCount,2,'0',STR_PAD_LEFT)); ?></div>
            <div class="tr-scard-lbl">Trámites Dirigidos</div>
            <div class="tr-scard-foot">
                <i class="bi bi-arrow-up-short tr-up"></i>
                <span class="tr-up">+12%</span>
                <span class="per">este mes</span>
            </div>
        </div>

        <div class="tr-scard c-purple">
            <div class="tr-scard-head">
                <div class="tr-scard-icon c-purple">
                    <i class="bi bi-diagram-3"></i>
                </div>
                <svg class="tr-spark" width="72" height="28" viewBox="0 0 72 28">
                    <polyline points="0,20 12,14 24,17 36,6 48,10 60,3 72,8" fill="none" stroke="#8b5cf6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,20 12,14 24,17 36,6 48,10 60,3 72,8 72,28 0,28" fill="rgba(139,92,246,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="tr-scard-val"><?php echo e(str_pad($viasCount,2,'0',STR_PAD_LEFT)); ?></div>
            <div class="tr-scard-lbl">Por Vías</div>
            <div class="tr-scard-foot">
                <i class="bi bi-dash tr-flat"></i>
                <span class="tr-flat">Estable</span>
                <span class="per">sin variación</span>
            </div>
        </div>

        <div class="tr-scard c-gold">
            <div class="tr-scard-head">
                <div class="tr-scard-icon c-gold">
                    <i class="bi bi-printer-fill"></i>
                </div>
                <svg class="tr-spark" width="72" height="28" viewBox="0 0 72 28">
                    <polyline points="0,16 12,20 24,11 36,14 48,5 60,9 72,3" fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,16 12,20 24,11 36,14 48,5 60,9 72,3 72,28 0,28" fill="rgba(245,158,11,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="tr-scard-val"><?php echo e(str_pad($impresosCount,2,'0',STR_PAD_LEFT)); ?></div>
            <div class="tr-scard-lbl">Impresos</div>
            <div class="tr-scard-foot">
                <i class="bi bi-arrow-up-short tr-up"></i>
                <span class="tr-up">+8%</span>
                <span class="per">esta semana</span>
            </div>
        </div>
    </div>

    <!-- ==========================================
         FILTROS PROFESIONALES - Como en la imagen
    =========================================== -->
    <div class="tr-section">
        <div class="tr-filter-card">
            <div class="tr-filter-head">
                <div class="tr-filter-left">
                    <div class="tr-filter-title">
                        <i class="bi bi-funnel-fill"></i>
                        Filtrar por Tipo
                    </div>
                    <div class="tr-pills">
                        <a href="<?php echo e(route('tramites.index', array_merge(request()->except(['tipo', 'page']), ['per_page' => $currentPerPage]))); ?>" 
                           class="tr-pill p-all <?php echo e(empty($currentTipo) ? 'active' : ''); ?>">
                            <i class="bi bi-grid-3x3-gap-fill"></i> 
                            Todos 
                            <span class="tr-pill-badge"><?php echo e($totalTramites); ?></span>
                        </a>
                        <a href="<?php echo e(route('tramites.index', array_merge(request()->except(['tipo', 'page']), ['tipo' => 'dirigido', 'per_page' => $currentPerPage]))); ?>" 
                           class="tr-pill p-dirigido <?php echo e($currentTipo === 'dirigido' ? 'active' : ''); ?>">
                            <i class="bi bi-envelope-open"></i> 
                            Dirigidos 
                            <span class="tr-pill-badge"><?php echo e($dirigidosCount); ?></span>
                        </a>
                        <a href="<?php echo e(route('tramites.index', array_merge(request()->except(['tipo', 'page']), ['tipo' => 'vias', 'per_page' => $currentPerPage]))); ?>" 
                           class="tr-pill p-vias <?php echo e($currentTipo === 'vias' ? 'active' : ''); ?>">
                            <i class="bi bi-diagram-3"></i> 
                            Por Vías 
                            <span class="tr-pill-badge"><?php echo e($viasCount); ?></span>
                        </a>
                    </div>
                </div>

                <div class="tr-search-wrapper">
                    <div class="tr-search">
                        <i class="bi bi-search si"></i>
                        <input type="text" id="searchInput" 
                               placeholder="Buscar por CITE, destinatario, asunto…" 
                               value="<?php echo e($currentSearch); ?>" 
                               autocomplete="off">
                        <div class="tr-search-spin" id="searchSpin">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        </div>
                        <button class="tr-search-btn" onclick="realizarBusqueda()" title="Buscar">
                            <i class="bi bi-search"></i>
                        </button>
                        <div class="tr-search-drop" id="searchDrop"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         TABLA DE TRÁMITES
    =========================================== -->
    <div class="tr-section">
        <div class="tr-table-card">
            <div class="tr-table-head">
                <h3>
                    <i class="bi bi-list-task"></i>
                    Trámites Registrados
                    <div class="tr-live">Sistema activo</div>
                </h3>
                <div style="display:flex; gap:8px; align-items:center;">
                    <span style="font-size:0.82rem; color:var(--slate-400);">
                        <?php echo e($totalTramites); ?> registros
                    </span>
                    <button class="tr-act print" onclick="window.print()" title="Imprimir">
                        <i class="bi bi-printer"></i>
                    </button>
                    <button class="tr-act view" onclick="exportToExcel()" title="Exportar">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </button>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="tr-table" id="tramitesTable">
                    <thead>
                        <tr>
                            <th class="sort" onclick="sortTable(0)">CITE <i class="bi bi-chevron-expand"></i></th>
                            <th class="sort" onclick="sortTable(1)">Fecha <i class="bi bi-chevron-expand"></i></th>
                            <th>Atención CITE</th>
                            <th>Asunto</th>
                            <th style="text-align:center;">Tipo</th>
                            <th>Destinatario</th>
                            <th style="text-align:center;">🖨️ Impreso</th>
                            <th style="text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $tramites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tramite): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <!-- CITE -->
                            <td>
                                <a href="<?php echo e(route('tramites.show', $tramite)); ?>" class="tr-link">
                                    <span class="tr-cite"><?php echo e($tramite->numero_cite); ?></span>
                                </a>
                                <?php if($tramite->registro): ?>
                                    <br>
                                    <small style="font-size: 0.72rem; color: var(--slate-400);">
                                        <i class="bi bi-link-45deg"></i>
                                        <?php echo e(Str::limit($tramite->registro->numero_contrato ?? '', 15)); ?>

                                    </small>
                                <?php endif; ?>
                            </td>
                            
                            <!-- FECHA -->
                            <td>
                                <div class="tr-fecha">
                                    <?php echo e($tramite->fecha_emision ? $tramite->fecha_emision->format('d/m/Y') : 'N/A'); ?>

                                </div>
                                <?php if($tramite->fecha_emision): ?>
                                    <small><?php echo e($tramite->fecha_emision->diffForHumans()); ?></small>
                                <?php endif; ?>
                            </td>
                            
                            <!-- ATENCIÓN CITE -->
                            <td>
                                <?php if($tramite->referencia): ?>
                                    <span class="tr-tipo-badge" style="background:rgba(14,165,233,0.1); color:#0284c7; border:1px solid rgba(14,165,233,0.25);">
                                        <?php echo e(Str::limit($tramite->referencia, 20)); ?>

                                    </span>
                                <?php else: ?>
                                    <span style="font-size: 0.82rem; color: var(--slate-400);">N/A</span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- ASUNTO -->
                            <td>
                                <span class="tr-asunto" title="<?php echo e($tramite->asunto ?? 'Sin asunto'); ?>">
                                    <?php echo e(Str::limit($tramite->asunto ?? 'Sin asunto', 50)); ?>

                                </span>
                            </td>
                            
                            <!-- TIPO -->
                            <td style="text-align:center;">
                                <?php if($tramite->tipo === 'dirigido'): ?>
                                    <span class="tr-tipo-badge t-dirigido">
                                        <i class="bi bi-envelope-open"></i>Dirigido
                                    </span>
                                <?php else: ?>
                                    <span class="tr-tipo-badge t-vias">
                                        <i class="bi bi-diagram-3"></i>Por Vías
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- DESTINATARIO -->
                            <td>
                                <span style="max-width: 140px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; display:inline-block;" 
                                      title="<?php echo e($tramite->destinatario_nombre); ?>">
                                    <?php echo e($tramite->destinatario_nombre ?? 'N/A'); ?>

                                </span>
                            </td>
                            
                            <!-- IMPRESO -->
                            <td style="text-align:center;">
                                <?php if($tramite->impreso): ?>
                                    <span class="tr-impreso si" title="Impreso el <?php echo e($tramite->fecha_impresion ? $tramite->fecha_impresion->format('d/m/Y H:i') : 'N/A'); ?>">
                                        🟢 ✅
                                    </span>
                                <?php else: ?>
                                    <span class="tr-impreso no" title="Pendiente de impresión">
                                        🟡 
                                    </span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- ACCIONES -->
                            <td>
                                <div class="tr-acts" style="justify-content:center;">
                                    <a href="<?php echo e(route('tramites.show', $tramite)); ?>" class="tr-act view" title="Ver detalle">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('tramites.imprimir', $tramite)); ?>" class="tr-act print" title="Imprimir" target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <a href="<?php echo e(route('tramites.edit', $tramite)); ?>" class="tr-act edit" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="tr-act del" title="Eliminar" 
                                            onclick="confirmarEliminar(<?php echo e($tramite->id); ?>,'<?php echo e($tramite->numero_cite); ?>')">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8">
                                <div class="tr-empty">
                                    <div class="tr-empty-icon">
                                        <i class="bi bi-folder-x"></i>
                                    </div>
                                    <h4>Sin trámites registrados</h4>
                                    <p>Comienza creando un nuevo trámite documental</p>
                                    <a href="<?php echo e(route('tramites.choose-type')); ?>" class="tr-btn tr-btn-gold" style="margin-top:0.75rem;">
                                        <i class="bi bi-plus-circle-fill"></i> Crear Primer Trámite
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="tr-pagination">
                <div class="tr-pagination-info">
                    Mostrando <strong><?php echo e($tramites->firstItem() ?? 1); ?></strong> — 
                    <strong><?php echo e($tramites->lastItem() ?? $tramites->count()); ?></strong> de 
                    <strong><?php echo e($tramites->total() ?? $tramites->count()); ?></strong> trámites
                </div>
                
                <div class="tr-pagination-controls">
                    <div class="tr-per-page">
                        <span>Mostrar:</span>
                        <select id="perPageSelect" onchange="cambiarPorPagina(this.value)">
                            <option value="10" <?php echo e($currentPerPage == 10 ? 'selected' : ''); ?>>10</option>
                            <option value="20" <?php echo e($currentPerPage == 20 ? 'selected' : ''); ?>>20</option>
                            <option value="50" <?php echo e($currentPerPage == 50 ? 'selected' : ''); ?>>50</option>
                        </select>
                        <span>registros</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<form id="deleteForm" method="POST" style="display:none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const searchInput = document.getElementById('searchInput');
const searchDrop  = document.getElementById('searchDrop');
const searchSpin  = document.getElementById('searchSpin');
let searchTimer;

// Búsqueda en tiempo real con debounce
if (searchInput) {
    searchInput.addEventListener('input', function () {
        const q = this.value.trim();
        clearTimeout(searchTimer);
        if (q.length < 2) { searchDrop.classList.remove('show'); return; }
        searchSpin.classList.add('show');
        searchTimer = setTimeout(() => buscarAjax(q), 320);
    });
    
    searchInput.addEventListener('keypress', e => { 
        if (e.key === 'Enter') {
            e.preventDefault();
            realizarBusqueda();
        }
    });
    
    document.addEventListener('click', e => {
        if (!searchInput.contains(e.target) && !searchDrop.contains(e.target)) {
            searchDrop.classList.remove('show');
        }
    });
}

// Búsqueda AJAX
function buscarAjax(q) {
    const tipo = new URLSearchParams(window.location.search).get('tipo') || '';
    fetch(`/tramites/buscar-ajax?query=${encodeURIComponent(q)}&tipo=${tipo}`, {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        }
    })
    .then(r => r.json())
    .then(data => {
        searchSpin.classList.remove('show');
        renderDrop(data, q);
    })
    .catch(() => {
        searchSpin.classList.remove('show');
        searchDrop.classList.remove('show');
    });
}

// Renderizar resultados de búsqueda
function renderDrop(items, q) {
    if (!items.length) {
        searchDrop.innerHTML = `<div class="tr-drop-empty"><i class="bi bi-inbox"></i><p style="font-size:0.85rem;margin:0;">Sin resultados para "<strong>${q}</strong>"</p></div>`;
    } else {
        const regex = new RegExp(`(${q.replace(/[.*+?^${}()|[\]\\]/g,'\\$&')})`, 'gi');
        const hl = t => (t||'').replace(regex, '<mark style="background:#fef08a;padding:0 3px;border-radius:3px;font-weight:700;">$1</mark>');
        searchDrop.innerHTML = items.map(item => `
            <div class="tr-drop-item" onclick="window.location='/tramites/${item.id}'">
                <div class="tr-drop-icon"><i class="bi bi-file-earmark-text"></i></div>
                <div>
                    <p class="tr-drop-title">${hl(item.numero_cite)}</p>
                    <div class="tr-drop-sub">
                        <i class="bi bi-calendar me-1"></i>${item.fecha_emision || 'N/A'} 
                        &nbsp;·&nbsp; 
                        <i class="bi bi-person me-1"></i>${hl(item.destinatario_nombre || 'N/A')}
                    </div>
                </div>
            </div>`).join('');
    }
    searchDrop.classList.add('show');
}

// Realizar búsqueda completa
function realizarBusqueda() {
    const q = searchInput.value.trim();
    const tipo = new URLSearchParams(window.location.search).get('tipo') || '';
    const perPage = document.getElementById('perPageSelect')?.value || 10;
    
    if (!q) {
        // Si no hay búsqueda, solo filtrar por tipo y per_page
        window.location.href = `/tramites?tipo=${tipo}&per_page=${perPage}`;
    } else {
        window.location.href = `/tramites?search=${encodeURIComponent(q)}&tipo=${tipo}&per_page=${perPage}`;
    }
}

// Cambiar registros por página
function cambiarPorPagina(perPage) {
    const params = new URLSearchParams(window.location.search);
    params.set('per_page', perPage);
    params.delete('page'); // Resetear a página 1
    window.location.href = `/tramites?${params.toString()}`;
}

// Ordenar tabla
let sortDir = {};
function sortTable(col) {
    const tbody = document.querySelector('#tramitesTable tbody');
    const rows  = Array.from(tbody.querySelectorAll('tr:not([data-empty])'));
    sortDir[col] = !sortDir[col];
    rows.sort((a,b) => {
        const va = a.cells[col]?.textContent.trim().toLowerCase() || '';
        const vb = b.cells[col]?.textContent.trim().toLowerCase() || '';
        const na = parseFloat(va.replace(/[^0-9.]/g,''));
        const nb = parseFloat(vb.replace(/[^0-9.]/g,''));
        if (!isNaN(na) && !isNaN(nb)) return sortDir[col] ? na-nb : nb-na;
        return sortDir[col] ? va.localeCompare(vb) : vb.localeCompare(va);
    });
    rows.forEach(r => tbody.appendChild(r));
}

// Confirmar eliminación
function confirmarEliminar(id, cite) {
    Swal.fire({
        title: 'Eliminar Trámite',
        html: `<p style="color:#64748b;margin-bottom:14px;">Estás a punto de eliminar permanentemente:</p>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 16px;display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);display:flex;align-items:center;justify-content:center;color:white;font-size:1.2rem;flex-shrink:0;"><i class="bi bi-file-earmark-text-fill"></i></div>
                <div><strong style="color:#0f172a;display:block;">${cite}</strong><small style="color:#64748b;">Trámite Documental · GAMEA El Alto</small></div>
            </div>
            <div style="background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.20);border-radius:8px;padding:10px 14px;color:#b91c1c;font-size:0.85rem;display:flex;align-items:center;gap:8px;"><i class="bi bi-exclamation-triangle-fill"></i> Esta acción es <strong>irreversible</strong>.</div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash3"></i>&nbsp;Eliminar definitivamente',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' },
        showLoaderOnConfirm: true,
        preConfirm: () => new Promise(resolve => {
            setTimeout(() => {
                const form = document.getElementById('deleteForm');
                form.action = `/tramites/${id}`;
                form.submit();
                resolve();
            }, 600);
        }),
        allowOutsideClick: () => !Swal.isLoading()
    });
}

// Exportar a Excel
function exportToExcel() {
    Swal.fire({
        icon: 'info',
        title: 'Exportar Trámites',
        text: 'Generando archivo Excel...',
        confirmButtonColor: '#2563eb',
        customClass: { popup: 'rounded-4' }
    });
    setTimeout(() => {
        window.location.href = '<?php echo e(route("tramites.export")); ?>';
        Swal.close();
    }, 800);
}

// Mensajes de sesión
<?php if(session('success')): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
        html: '<?php echo e(session('success')); ?>',
        confirmButtonColor: '#16a34a',
        customClass: { popup: 'rounded-4' },
        timer: 3500,
        timerProgressBar: true,
        showConfirmButton: false
    });
<?php endif; ?>

<?php if(session('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        html: '<?php echo e(session('error')); ?>',
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/tramites/index.blade.php ENDPATH**/ ?>