

<?php $__env->startSection('title', 'Permisos del Sistema — Seguridad GAMEA'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
/* ============================================================
   TOKENS DE DISEÑO — TEMA CYBER INSTITUCIONAL
============================================================ */
:root {
    --ck-bg:          #060c1f;
    --ck-bg2:         #0d1533;
    --ck-bg3:         #111827;
    --ck-surface:     rgba(13, 21, 51, 0.92);
    --ck-surface2:    rgba(17, 24, 39, 0.78);
    --ck-border:      rgba(239, 68, 68, 0.15);
    --ck-border2:     rgba(59, 130, 246, 0.18);
    --ck-border3:     rgba(255, 255, 255, 0.07);

    /* Paleta semántica */
    --ck-red:         #ef4444;
    --ck-red-lt:      #f87171;
    --ck-red-dk:      #dc2626;
    --ck-orange:      #f97316;
    --ck-amber:       #f59e0b;
    --ck-amber-lt:    #fbbf24;
    --ck-blue:        #3b82f6;
    --ck-blue-lt:     #60a5fa;
    --ck-cyan:        #06b6d4;
    --ck-cyan-lt:     #22d3ee;
    --ck-green:       #10b981;
    --ck-green-lt:    #34d399;
    --ck-purple:      #8b5cf6;
    --ck-purple-lt:   #a78bfa;
    --ck-slate:       #64748b;

    /* Tipografía */
    --ck-text:        #f1f5f9;
    --ck-text2:       #94a3b8;
    --ck-text3:       #475569;

    /* Radios y sombras */
    --ck-r-xl:        18px;
    --ck-r-lg:        12px;
    --ck-r-md:        8px;
    --ck-r-sm:        5px;
    --ck-ease:        cubic-bezier(0.4, 0, 0.2, 1);
    --ck-shadow:      0 4px 24px rgba(0,0,0,0.35);
    --ck-shadow-lg:   0 12px 48px rgba(0,0,0,0.55);
    --ck-glow-red:    0 0 18px rgba(239,68,68,0.3);
    --ck-glow-blue:   0 0 18px rgba(59,130,246,0.3);
    --ck-glow-green:  0 0 18px rgba(16,185,129,0.3);
}

/* ============================================================
   RAÍZ DE PÁGINA
============================================================ */
.ck-root {
    position: relative;
    min-height: 100vh;
    background: linear-gradient(150deg, var(--ck-bg) 0%, var(--ck-bg2) 55%, var(--ck-bg3) 100%);
    padding-bottom: 3rem;
    overflow-x: hidden;
}

/* Fondo institucional con filtro ciber */
.ck-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_USUARIOS.png')); ?>");
    background-size: cover;
    background-position: center 55%;
    opacity: 0.06;
    z-index: 0;
    pointer-events: none;
    filter: hue-rotate(200deg) saturate(0.4) brightness(0.5);
}

/* Grid punteado decorativo */
.ck-root::after {
    content: '';
    position: fixed;
    inset: 0;
    background-image: radial-gradient(rgba(239,68,68,0.08) 1px, transparent 1px);
    background-size: 28px 28px;
    z-index: 0;
    pointer-events: none;
}

.ck-root > * { position: relative; z-index: 1; }

/* ============================================================
   PARTÍCULAS FLOTANTES
============================================================ */
.ck-particles {
    position: fixed;
    inset: 0;
    z-index: 0;
    pointer-events: none;
    overflow: hidden;
}

.ck-particle {
    position: absolute;
    width: 2px; height: 2px;
    border-radius: 50%;
    animation: ck-rise 20s linear infinite;
    opacity: 0;
}

@keyframes ck-rise {
    0%   { transform: translateY(100vh); opacity: 0; }
    8%   { opacity: 0.7; }
    92%  { opacity: 0.3; }
    100% { transform: translateY(-10vh); opacity: 0; }
}

/* ============================================================
   HERO BANNER
============================================================ */
.ck-hero {
    position: relative;
    overflow: hidden;
    border-radius: 0 0 var(--ck-r-xl) var(--ck-r-xl);
    min-height: 190px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 1.75rem;
}

.ck-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    z-index: 0;
    filter: hue-rotate(195deg) saturate(0.5) brightness(0.45);
    animation: ck-zoom 25s ease-in-out infinite alternate;
}

@keyframes ck-zoom {
    from { transform: scale(1); }
    to   { transform: scale(1.07); }
}

.ck-hero-ov {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        110deg,
        rgba(4,7,20,0.95) 0%,
        rgba(100,20,20,0.80) 40%,
        rgba(4,7,20,0.30) 100%
    );
    z-index: 1;
}

/* Línea top animada */
.ck-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg,
        var(--ck-red),
        var(--ck-amber),
        var(--ck-cyan),
        var(--ck-red)
    );
    background-size: 200% 100%;
    animation: ck-bar 5s linear infinite;
    z-index: 3;
}

@keyframes ck-bar {
    from { background-position: 0% 50%; }
    to   { background-position: 200% 50%; }
}

/* Arc inferior */
.ck-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    z-index: 2;
    pointer-events: none;
}

.ck-hero-inner {
    position: relative;
    z-index: 3;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    width: 100%;
    padding: 2rem 2.2rem 2.5rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.ck-hero-left { display: flex; flex-direction: column; gap: 6px; }

.ck-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(239,68,68,0.12);
    border: 1px solid rgba(239,68,68,0.32);
    border-radius: 30px;
    padding: 4px 14px;
    font-size: 0.67rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #fca5a5;
    width: fit-content;
    animation: ck-pulse 2.5s ease infinite;
}

@keyframes ck-pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(239,68,68,0.3); }
    50%     { box-shadow: 0 0 12px 4px rgba(239,68,68,0.15); }
}

.ck-hero-title {
    font-size: 1.9rem;
    font-weight: 900;
    color: #fff;
    margin: 0;
    line-height: 1.1;
    letter-spacing: -0.4px;
    text-shadow: 0 2px 20px rgba(0,0,0,0.7);
}

.ck-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--ck-red-lt), var(--ck-amber-lt));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.ck-hero-sub {
    font-size: 0.86rem;
    color: rgba(255,255,255,0.55);
    margin: 4px 0 0;
}

.ck-hero-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

/* ============================================================
   BOTONES
============================================================ */
.ck-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0.65rem 1.4rem;
    border-radius: var(--ck-r-md);
    font-size: 0.86rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.25s var(--ck-ease);
    white-space: nowrap;
    font-family: 'Inter', sans-serif;
}

.ck-btn-danger {
    background: linear-gradient(135deg, var(--ck-red), var(--ck-red-dk));
    color: white;
    box-shadow: var(--ck-glow-red);
    border: 1px solid rgba(239,68,68,0.4);
}

.ck-btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 28px rgba(239,68,68,0.55);
    color: white;
}

.ck-btn-blue {
    background: linear-gradient(135deg, var(--ck-blue), #1d4ed8);
    color: white;
    box-shadow: var(--ck-glow-blue);
    border: 1px solid rgba(59,130,246,0.4);
}

.ck-btn-blue:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 28px rgba(59,130,246,0.55);
    color: white;
}

.ck-btn-ghost {
    background: rgba(255,255,255,0.08);
    border: 1.5px solid rgba(255,255,255,0.18);
    color: rgba(255,255,255,0.82);
    backdrop-filter: blur(6px);
}

.ck-btn-ghost:hover {
    background: rgba(239,68,68,0.12);
    border-color: rgba(239,68,68,0.4);
    color: white;
}

.ck-btn-green {
    background: linear-gradient(135deg, var(--ck-green), #047857);
    color: white;
    box-shadow: var(--ck-glow-green);
    border: 1px solid rgba(16,185,129,0.4);
}

.ck-btn-green:hover {
    transform: translateY(-2px);
    box-shadow: 0 0 28px rgba(16,185,129,0.55);
    color: white;
}

/* ============================================================
   STAT CARDS
============================================================ */
.ck-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    padding: 0 0 1.5rem;
}

.ck-scard {
    background: var(--ck-surface);
    backdrop-filter: blur(14px);
    border: 1px solid var(--ck-border3);
    border-radius: var(--ck-r-lg);
    padding: 1.2rem 1.35rem;
    position: relative;
    overflow: hidden;
    box-shadow: var(--ck-shadow);
    transition: all 0.3s var(--ck-ease);
}

.ck-scard::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: var(--ck-r-lg) var(--ck-r-lg) 0 0;
}

.ck-scard.c-red::before    { background: linear-gradient(90deg, var(--ck-red), var(--ck-orange)); }
.ck-scard.c-blue::before   { background: linear-gradient(90deg, var(--ck-blue), var(--ck-cyan)); }
.ck-scard.c-green::before  { background: linear-gradient(90deg, var(--ck-green), var(--ck-cyan)); }
.ck-scard.c-purple::before { background: linear-gradient(90deg, var(--ck-purple), var(--ck-blue)); }

.ck-scard:hover {
    transform: translateY(-4px);
    box-shadow: var(--ck-shadow-lg);
    border-color: rgba(239,68,68,0.25);
}

.ck-scard-row { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 0.85rem; }

.ck-scard-icon {
    width: 44px; height: 44px;
    border-radius: var(--ck-r-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: white; flex-shrink: 0;
}

.ck-scard-icon.c-red    { background: linear-gradient(135deg, var(--ck-red-lt), var(--ck-red-dk)); box-shadow: 0 0 12px rgba(239,68,68,0.35); }
.ck-scard-icon.c-blue   { background: linear-gradient(135deg, var(--ck-blue-lt), var(--ck-blue)); box-shadow: 0 0 12px rgba(59,130,246,0.35); }
.ck-scard-icon.c-green  { background: linear-gradient(135deg, var(--ck-green-lt), var(--ck-green)); box-shadow: 0 0 12px rgba(16,185,129,0.35); }
.ck-scard-icon.c-purple { background: linear-gradient(135deg, var(--ck-purple-lt), var(--ck-purple)); box-shadow: 0 0 12px rgba(139,92,246,0.35); }

.ck-scard-val { font-size: 2.1rem; font-weight: 900; color: var(--ck-text); line-height: 1; letter-spacing: -1px; margin-bottom: 3px; }
.ck-scard-lbl { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: var(--ck-text2); margin-bottom: 0.7rem; }
.ck-scard-foot { display: flex; align-items: center; gap: 5px; font-size: 0.73rem; font-weight: 600; color: var(--ck-green-lt); }
.ck-scard-foot.muted { color: var(--ck-text3); }

/* ============================================================
   TABS — VISTAS
============================================================ */
.ck-tabs-wrap {
    display: flex;
    gap: 6px;
    margin-bottom: 1.25rem;
    background: var(--ck-surface);
    border: 1px solid var(--ck-border3);
    border-radius: var(--ck-r-lg);
    padding: 6px;
    backdrop-filter: blur(12px);
    width: fit-content;
}

.ck-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 0.6rem 1.3rem;
    border-radius: var(--ck-r-md);
    font-size: 0.84rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    background: transparent;
    color: var(--ck-text2);
    transition: all 0.25s var(--ck-ease);
    font-family: 'Inter', sans-serif;
    letter-spacing: 0.2px;
    white-space: nowrap;
}

.ck-tab:hover {
    color: var(--ck-text);
    background: rgba(255,255,255,0.05);
}

.ck-tab.active {
    background: linear-gradient(135deg, var(--ck-red), var(--ck-red-dk));
    color: white;
    box-shadow: 0 4px 14px rgba(239,68,68,0.4);
}

.ck-tab i { font-size: 1rem; }

.ck-panel { display: none; }
.ck-panel.active { display: block; }

/* ============================================================
   FILTROS
============================================================ */
.ck-filters {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
    align-items: center;
}

.ck-search-wrap {
    position: relative;
    flex: 1;
    min-width: 240px;
}

.ck-search-wrap i {
    position: absolute;
    left: 13px; top: 50%;
    transform: translateY(-50%);
    color: var(--ck-text3);
    pointer-events: none;
}

.ck-search-wrap input {
    width: 100%;
    padding: 0.68rem 1rem 0.68rem 2.6rem;
    background: var(--ck-surface);
    border: 1.5px solid var(--ck-border3);
    border-radius: var(--ck-r-md);
    font-size: 0.86rem;
    color: var(--ck-text);
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s;
    backdrop-filter: blur(10px);
}

.ck-search-wrap input::placeholder { color: var(--ck-text3); }
.ck-search-wrap input:focus {
    border-color: var(--ck-red);
    box-shadow: 0 0 0 3px rgba(239,68,68,0.12);
}

.ck-select {
    padding: 0.68rem 2rem 0.68rem 0.9rem;
    background: var(--ck-surface);
    border: 1.5px solid var(--ck-border3);
    border-radius: var(--ck-r-md);
    font-size: 0.86rem;
    color: var(--ck-text);
    font-family: 'Inter', sans-serif;
    outline: none;
    cursor: pointer;
    transition: all 0.22s;
    appearance: none;
    backdrop-filter: blur(10px);
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24'%3E%3Cpath fill='%2394a3b8' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 8px center;
    min-width: 170px;
}

.ck-select:focus { border-color: var(--ck-red); }
.ck-select option { background: var(--ck-bg2); color: var(--ck-text); }

.ck-count-pill {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 0.5rem 1rem;
    background: rgba(239,68,68,0.08);
    border: 1px solid rgba(239,68,68,0.2);
    border-radius: var(--ck-r-md);
    font-size: 0.8rem; font-weight: 700; color: var(--ck-red-lt);
    white-space: nowrap;
}

/* ============================================================
   VISTA 1: MÓDULOS CON PERMISOS
============================================================ */
.ck-modules-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1rem;
}

.ck-mod-card {
    background: var(--ck-surface);
    backdrop-filter: blur(14px);
    border: 1px solid var(--ck-border3);
    border-radius: var(--ck-r-lg);
    overflow: hidden;
    box-shadow: var(--ck-shadow);
    transition: all 0.3s var(--ck-ease);
}

.ck-mod-card:hover {
    border-color: rgba(239,68,68,0.28);
    transform: translateY(-2px);
    box-shadow: var(--ck-shadow-lg);
}

.ck-mod-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.2rem;
    border-bottom: 1px solid var(--ck-border3);
    cursor: pointer;
    position: relative;
    transition: background 0.2s;
    user-select: none;
}

.ck-mod-head::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: linear-gradient(180deg, var(--ck-red), var(--ck-orange));
    opacity: 0.75;
}

.ck-mod-head:hover { background: rgba(239,68,68,0.04); }

.ck-mod-head-left { display: flex; align-items: center; gap: 10px; }

.ck-mod-ico {
    width: 34px; height: 34px;
    border-radius: var(--ck-r-sm);
    background: rgba(239,68,68,0.1);
    border: 1px solid rgba(239,68,68,0.22);
    display: flex; align-items: center; justify-content: center;
    color: var(--ck-red-lt); font-size: 0.88rem; flex-shrink: 0;
}

.ck-mod-head h4 {
    color: var(--ck-text); font-size: 0.92rem; font-weight: 700;
    margin: 0; letter-spacing: 0.2px;
}

.ck-mod-badge {
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 0.68rem; font-weight: 700;
    background: rgba(239,68,68,0.1);
    color: #fca5a5;
    border: 1px solid rgba(239,68,68,0.25);
}

.ck-mod-chevron {
    color: var(--ck-text3);
    transition: transform 0.3s var(--ck-ease);
    font-size: 0.82rem;
}

.ck-mod-chevron.collapsed { transform: rotate(-90deg); }

.ck-mod-body {
    max-height: 500px;
    overflow: hidden;
    transition: max-height 0.35s var(--ck-ease);
}

.ck-mod-body.collapsed { max-height: 0; }

.ck-mod-body-inner { padding: 0.5rem 0.75rem 0.75rem; }

.ck-perm-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 0.55rem 0.5rem;
    border-radius: var(--ck-r-sm);
    transition: background 0.18s;
    border-bottom: 1px solid rgba(255,255,255,0.03);
}

.ck-perm-row:last-child { border-bottom: none; }
.ck-perm-row:hover { background: rgba(239,68,68,0.05); padding-left: 0.85rem; }

.ck-perm-row-left { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 0; }

.ck-perm-ico {
    width: 30px; height: 30px;
    border-radius: var(--ck-r-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; flex-shrink: 0;
    border: 1px solid transparent;
}

.ck-perm-ico.view    { background: rgba(59,130,246,0.14);  color: var(--ck-blue-lt);   border-color: rgba(59,130,246,0.25); }
.ck-perm-ico.create  { background: rgba(16,185,129,0.14);  color: var(--ck-green-lt);  border-color: rgba(16,185,129,0.25); }
.ck-perm-ico.edit    { background: rgba(245,158,11,0.14);  color: var(--ck-amber-lt);  border-color: rgba(245,158,11,0.25); }
.ck-perm-ico.delete  { background: rgba(239,68,68,0.14);   color: var(--ck-red-lt);    border-color: rgba(239,68,68,0.25); }
.ck-perm-ico.print   { background: rgba(139,92,246,0.14);  color: var(--ck-purple-lt); border-color: rgba(139,92,246,0.25); }
.ck-perm-ico.export  { background: rgba(6,182,212,0.14);   color: var(--ck-cyan-lt);   border-color: rgba(6,182,212,0.25); }
.ck-perm-ico.default { background: rgba(100,116,139,0.14); color: var(--ck-text2);     border-color: rgba(100,116,139,0.25); }

.ck-perm-info { flex: 1; min-width: 0; }
.ck-perm-name {
    color: var(--ck-text); font-size: 0.82rem; font-weight: 600;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block;
}
.ck-perm-slug {
    color: var(--ck-text3); font-size: 0.68rem;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    display: block; margin-top: 1px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

.ck-perm-del {
    width: 28px; height: 28px;
    border-radius: var(--ck-r-sm);
    border: 1px solid rgba(239,68,68,0.2);
    background: rgba(239,68,68,0.08);
    color: var(--ck-red-lt);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s var(--ck-ease); font-size: 0.76rem; flex-shrink: 0;
}

.ck-perm-del:hover {
    background: var(--ck-red); color: white;
    transform: scale(1.1); box-shadow: 0 0 10px rgba(239,68,68,0.5);
    border-color: var(--ck-red);
}

/* ============================================================
   VISTA 2: MATRIZ ROLES × PERMISOS
   El elemento estrella — grid interactivo
============================================================ */
.ck-matrix-wrap {
    background: var(--ck-surface);
    backdrop-filter: blur(14px);
    border: 1px solid var(--ck-border3);
    border-radius: var(--ck-r-lg);
    overflow: hidden;
    box-shadow: var(--ck-shadow);
}

.ck-matrix-top {
    display: flex; align-items: center; justify-content: space-between;
    padding: 1rem 1.4rem;
    border-bottom: 1px solid var(--ck-border3);
    background: rgba(0,0,0,0.2);
    flex-wrap: wrap;
    gap: 1rem;
}

.ck-matrix-top h3 {
    color: var(--ck-text); font-size: 0.95rem; font-weight: 800; margin: 0;
    display: flex; align-items: center; gap: 8px;
}

.ck-matrix-top h3 i { color: var(--ck-red-lt); }

.ck-legend {
    display: flex; gap: 12px; align-items: center; flex-wrap: wrap;
}

.ck-leg-item {
    display: flex; align-items: center; gap: 5px;
    font-size: 0.72rem; font-weight: 600; color: var(--ck-text2);
}

.ck-leg-dot {
    width: 14px; height: 14px;
    border-radius: 3px;
    border: 1.5px solid;
}

/* Tabla de matriz */
.ck-matrix-scroll {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.ck-matrix-scroll::-webkit-scrollbar { height: 6px; }
.ck-matrix-scroll::-webkit-scrollbar-track { background: rgba(255,255,255,0.04); }
.ck-matrix-scroll::-webkit-scrollbar-thumb { background: rgba(239,68,68,0.3); border-radius: 3px; }

.ck-matrix {
    width: 100%;
    border-collapse: collapse;
    min-width: 680px;
}

/* Cabecera: columnas de roles */
.ck-matrix thead th {
    padding: 0.85rem 0.75rem;
    text-align: center;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    white-space: nowrap;
    border-bottom: 2px solid var(--ck-border3);
    position: sticky;
    top: 0;
    z-index: 5;
}

.ck-matrix thead th:first-child {
    text-align: left;
    min-width: 200px;
    max-width: 260px;
    background: rgba(6,12,31,0.95);
    color: var(--ck-text2);
    padding-left: 1.2rem;
    z-index: 6;
    position: sticky;
    left: 0;
    border-right: 1px solid var(--ck-border3);
}

/* Cabeceras de rol con color */
.ck-th-admin       { background: rgba(6,12,31,0.95); }
.ck-th-archivista  { background: rgba(6,12,31,0.95); }
.ck-th-operador    { background: rgba(6,12,31,0.95); }
.ck-th-visualizador{ background: rgba(6,12,31,0.95); }

.ck-role-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    min-width: 90px;
}

.ck-role-ico-sm {
    width: 32px; height: 32px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem; color: white; margin: 0 auto;
}

.ck-role-ico-sm.admin       { background: linear-gradient(135deg, #f87171, #dc2626); }
.ck-role-ico-sm.archivista  { background: linear-gradient(135deg, #60a5fa, #2563eb); }
.ck-role-ico-sm.operador    { background: linear-gradient(135deg, #34d399, #059669); }
.ck-role-ico-sm.visualizador{ background: linear-gradient(135deg, #a78bfa, #7c3aed); }
.ck-role-ico-sm.default     { background: linear-gradient(135deg, #94a3b8, #475569); }

.ck-role-name-sm {
    font-size: 0.72rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.5px;
    color: var(--ck-text);
}

/* Separador de módulo */
.ck-module-row td {
    padding: 0.55rem 1.2rem;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--ck-red-lt);
    background: rgba(239,68,68,0.06);
    border-top: 1px solid rgba(239,68,68,0.12);
    border-bottom: 1px solid rgba(239,68,68,0.08);
}

.ck-module-row td:first-child {
    display: flex; align-items: center; gap: 7px;
    position: sticky; left: 0;
    background: rgba(239,68,68,0.06);
    border-right: 1px solid var(--ck-border3);
}

/* Filas de permisos */
.ck-matrix tbody tr.ck-perm-tr {
    border-bottom: 1px solid rgba(255,255,255,0.03);
    transition: background 0.15s;
}

.ck-matrix tbody tr.ck-perm-tr:hover { background: rgba(239,68,68,0.04); }

.ck-matrix tbody td {
    padding: 0.65rem 0.75rem;
    vertical-align: middle;
}

/* Primera celda: nombre del permiso */
.ck-matrix tbody td:first-child {
    position: sticky; left: 0;
    background: rgba(6,12,31,0.9);
    border-right: 1px solid var(--ck-border3);
    padding-left: 1.2rem;
    z-index: 2;
}

.ck-matrix tbody tr.ck-perm-tr:hover td:first-child {
    background: rgba(15,21,55,0.92);
}

.ck-perm-cell-name {
    display: flex; align-items: center; gap: 8px; min-width: 0;
}

.ck-perm-cell-name .ico-xs {
    width: 24px; height: 24px;
    border-radius: 5px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.68rem;
}

.ck-perm-cell-name .label {
    font-size: 0.8rem; font-weight: 600; color: var(--ck-text);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

.ck-perm-cell-name .slug-xs {
    font-size: 0.62rem; color: var(--ck-text3);
    font-family: monospace;
    display: block; margin-top: 1px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

/* Celda de toggle (checkbox visual) */
.ck-matrix tbody td.ck-toggle-cell {
    text-align: center;
}

/* ── CHECKBOX TOGGLE CYBER ── */
.ck-toggle-wrap {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.ck-toggle-wrap input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    width: 0; height: 0;
    pointer-events: none;
}

.ck-toggle-btn {
    width: 38px; height: 22px;
    border-radius: 11px;
    border: 2px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.06);
    cursor: pointer;
    position: relative;
    transition: all 0.28s var(--ck-ease);
    display: block;
    flex-shrink: 0;
}

.ck-toggle-btn::after {
    content: '';
    position: absolute;
    left: 2px; top: 50%;
    width: 14px; height: 14px;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    transform: translateY(-50%);
    transition: all 0.28s var(--ck-ease);
    box-shadow: 0 1px 4px rgba(0,0,0,0.3);
}

/* Estado: MARCADO — verde brillante */
.ck-toggle-wrap input:checked + .ck-toggle-btn {
    background: linear-gradient(135deg, var(--ck-green), #047857);
    border-color: var(--ck-green);
    box-shadow: 0 0 10px rgba(16,185,129,0.4);
}

.ck-toggle-wrap input:checked + .ck-toggle-btn::after {
    left: calc(100% - 16px);
    background: white;
    box-shadow: 0 1px 6px rgba(0,0,0,0.25);
}

/* Animación de carga */
.ck-toggle-btn.loading {
    opacity: 0.7;
    cursor: not-allowed;
}

.ck-toggle-btn.loading::after {
    animation: ck-spin 0.5s linear infinite;
    background: var(--ck-amber);
}

@keyframes ck-spin {
    from { transform: translateY(-50%) rotate(0deg); }
    to   { transform: translateY(-50%) rotate(360deg); }
}

/* Tooltip nativo en el toggle */
.ck-toggle-wrap { cursor: pointer; }

/* ============================================================
   ACCIONES MASIVAS
============================================================ */
.ck-bulk-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.7rem 1.4rem;
    border-bottom: 1px solid var(--ck-border3);
    background: rgba(0,0,0,0.15);
    flex-wrap: wrap;
}

.ck-bulk-label {
    font-size: 0.78rem; font-weight: 600; color: var(--ck-text2);
    margin-right: 4px;
}

.ck-bulk-btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: var(--ck-r-sm);
    font-size: 0.75rem; font-weight: 700; cursor: pointer;
    border: 1px solid; transition: all 0.2s; font-family: 'Inter', sans-serif;
}

.ck-bulk-btn.grant-all {
    background: rgba(16,185,129,0.1); color: var(--ck-green-lt); border-color: rgba(16,185,129,0.3);
}

.ck-bulk-btn.grant-all:hover {
    background: var(--ck-green); color: white; box-shadow: var(--ck-glow-green);
}

.ck-bulk-btn.revoke-all {
    background: rgba(239,68,68,0.1); color: var(--ck-red-lt); border-color: rgba(239,68,68,0.3);
}

.ck-bulk-btn.revoke-all:hover {
    background: var(--ck-red); color: white; box-shadow: var(--ck-glow-red);
}

/* Separador por rol */
.ck-bulk-sep { width: 1px; height: 20px; background: var(--ck-border3); margin: 0 4px; }

/* ============================================================
   MODAL CREAR PERMISO
============================================================ */
.ck-modal .modal-content {
    background: var(--ck-bg2);
    border: 1px solid var(--ck-border);
    border-radius: var(--ck-r-xl);
    color: var(--ck-text);
    box-shadow: var(--ck-shadow-lg);
    overflow: hidden;
}

.ck-modal .modal-header {
    border-bottom: 1px solid var(--ck-border3);
    padding: 1.2rem 1.5rem;
    background: linear-gradient(135deg, rgba(239,68,68,0.06), rgba(245,158,11,0.04));
    position: relative;
}

.ck-modal .modal-header::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--ck-red), var(--ck-amber), var(--ck-cyan));
}

.ck-modal .modal-title {
    color: var(--ck-text);
    font-weight: 800; font-size: 1rem;
    display: flex; align-items: center; gap: 9px; margin: 0;
}

.ck-modal .modal-title i { color: var(--ck-red-lt); font-size: 1.15rem; filter: drop-shadow(0 0 6px rgba(239,68,68,0.5)); }
.ck-modal .btn-close { filter: invert(1) brightness(1.3); opacity: 0.7; }
.ck-modal .btn-close:hover { opacity: 1; }

.ck-modal .modal-body { padding: 1.5rem; }

.ck-modal .modal-footer {
    border-top: 1px solid var(--ck-border3);
    padding: 1rem 1.5rem;
    background: rgba(0,0,0,0.2);
    display: flex; gap: 10px; justify-content: flex-end;
}

.ck-field { margin-bottom: 1.2rem; }

.ck-field-label {
    display: flex; align-items: center; gap: 6px;
    font-size: 0.75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.5px;
    color: var(--ck-text2); margin-bottom: 0.5rem;
}

.ck-field-label i { color: var(--ck-red-lt); font-size: 0.75rem; }

.ck-field-input {
    width: 100%;
    padding: 0.7rem 1rem;
    background: rgba(6,12,31,0.7);
    border: 2px solid rgba(255,255,255,0.08);
    border-radius: var(--ck-r-md);
    color: var(--ck-text);
    font-size: 0.88rem;
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s;
}

.ck-field-input::placeholder { color: rgba(148,163,184,0.4); }
.ck-field-input:focus {
    border-color: var(--ck-red);
    box-shadow: 0 0 0 3px rgba(239,68,68,0.12);
    background: rgba(6,12,31,0.9);
}

.ck-field-hint {
    display: flex; align-items: center; gap: 5px;
    font-size: 0.72rem; color: var(--ck-text3);
    margin-top: 5px;
    padding: 5px 9px;
    background: rgba(239,68,68,0.05);
    border-radius: var(--ck-r-sm);
    border-left: 2px solid rgba(239,68,68,0.3);
}

.ck-field-hint i { color: var(--ck-red-lt); font-size: 0.68rem; }
.ck-field-hint code { color: var(--ck-amber-lt); font-size: 0.7rem; }

/* ============================================================
   EMPTY STATE
============================================================ */
.ck-empty {
    display: flex; flex-direction: column; align-items: center;
    padding: 4rem 2rem; gap: 0.85rem; text-align: center;
}

.ck-empty-icon {
    width: 76px; height: 76px;
    border-radius: 22px;
    background: rgba(239,68,68,0.08);
    border: 2px dashed rgba(239,68,68,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 2.1rem; color: rgba(239,68,68,0.45); margin-bottom: 0.5rem;
    animation: ck-pulse 2.5s ease infinite;
}

.ck-empty h4 { font-size: 1rem; font-weight: 800; color: var(--ck-text); margin: 0; }
.ck-empty p  { font-size: 0.84rem; color: var(--ck-text2); margin: 0; max-width: 380px; }

/* ============================================================
   TOAST DE RETROALIMENTACIÓN
============================================================ */
.ck-toast {
    position: fixed;
    bottom: 1.5rem; right: 1.5rem;
    padding: 0.75rem 1.25rem;
    border-radius: var(--ck-r-lg);
    font-size: 0.84rem; font-weight: 600;
    display: flex; align-items: center; gap: 9px;
    color: white; z-index: 9999;
    backdrop-filter: blur(12px);
    box-shadow: var(--ck-shadow-lg);
    transform: translateX(130%);
    transition: transform 0.35s var(--ck-ease);
    max-width: 320px;
    border: 1px solid rgba(255,255,255,0.12);
}

.ck-toast.show { transform: translateX(0); }
.ck-toast.success { background: linear-gradient(135deg, rgba(16,185,129,0.92), rgba(5,150,105,0.92)); }
.ck-toast.error   { background: linear-gradient(135deg, rgba(239,68,68,0.92), rgba(185,28,28,0.92)); }
.ck-toast.info    { background: linear-gradient(135deg, rgba(59,130,246,0.92), rgba(29,78,216,0.92)); }
.ck-toast i { font-size: 1rem; }

/* ============================================================
   RESPONSIVE
============================================================ */
@media (max-width: 1100px) {
    .ck-stats { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .ck-stats { grid-template-columns: 1fr; }
    .ck-modules-grid { grid-template-columns: 1fr; }
    .ck-filters { flex-direction: column; }
    .ck-search-wrap, .ck-select { width: 100%; }
    .ck-hero-inner { padding: 1.5rem 1.25rem 1.75rem; }
    .ck-hero-title { font-size: 1.5rem; }
    .ck-matrix tbody td:first-child,
    .ck-matrix thead th:first-child { min-width: 150px; }
}
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>
<?php
    /*
    |──────────────────────────────────────────────
    | Datos que debe proveer el controlador:
    |   $permissions  : Collection agrupada por módulo
    |                   Ej: ['contratos' => Collection<Permission>, ...]
    |   $roles        : Collection de Role (Spatie)
    |   $rolePermMap  : ['admin' => [1,3,5,...], 'archivista' => [2,...], ...]
    |                   (array de IDs de permiso por nombre de rol)
    |──────────────────────────────────────────────
    */
    
    // ✅ VALIDACIÓN DE VARIABLES - CORRECCIÓN CRÍTICA
    $permissions = $permissions ?? collect([]);
    $roles = $roles ?? collect([]);
    $rolePermMap = $rolePermMap ?? [];
    
    // Asegurar que rolePermMap sea un array
    if (!is_array($rolePermMap)) {
        $rolePermMap = [];
    }
    
    // Flatten solo si es una colección válida
    $allPermissions = $permissions instanceof \Illuminate\Support\Collection 
        ? $permissions->flatten() 
        : collect([]);
    
    $totalPerms     = $allPermissions->count();
    $totalModules   = $permissions->count();
    $totalRoles     = $roles->count();

    /* Mapa rápido: nombre_rol => array de IDs */
    

    /* Iconos de tipo de acción */
    $permIcons = [
        'view'   => 'eye-fill',
        'create' => 'plus-circle-fill',
        'edit'   => 'pencil-fill',
        'delete' => 'trash3-fill',
        'print'  => 'printer-fill',
        'export' => 'download',
        'import' => 'upload',
    ];

    /* Colores de tipo de acción */
    $permColors = [
        'view'   => 'view',
        'create' => 'create',
        'edit'   => 'edit',
        'delete' => 'delete',
        'print'  => 'print',
        'export' => 'export',
        'import' => 'export',
    ];

    /* Clase CSS del rol */
    $roleClass = fn($r) => in_array($r, ['admin','archivista','operador','visualizador']) ? $r : 'default';
?>

<div class="ck-root">

    
    <div class="ck-particles" id="ckParticles"></div>

    
    <div class="ck-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/FONDO_USUARIOS.png')); ?>"
             alt="Fondo Permisos" class="ck-hero-img"
             onerror="this.style.display='none'">
        <div class="ck-hero-ov"></div>
        <svg class="ck-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            
            <path fill="var(--ck-bg)" d="M0,20 C360,42 1080,42 1440,20 L1440,40 L0,40 Z"/>
        </svg>
        <div class="ck-hero-inner">
            <div class="ck-hero-left">
                <div class="ck-eyebrow">
                    <i class="bi bi-shield-lock-fill"></i>
                    Seguridad · GAMEA El Alto
                </div>
                <h2 class="ck-hero-title">
                    Permisos del <em>Sistema</em>
                </h2>
                <p class="ck-hero-sub">
                    Gestiona y asigna permisos de acceso por módulo y por rol de forma dinámica
                </p>
            </div>
            <div class="ck-hero-actions">
                <button type="button" class="ck-btn ck-btn-danger"
                        data-bs-toggle="modal" data-bs-target="#modalCrearPermiso">
                    <i class="bi bi-plus-circle-fill"></i> Nuevo Permiso
                </button>
                <button type="button" class="ck-btn ck-btn-ghost" onclick="exportarPermisos()">
                    <i class="bi bi-download"></i> Exportar CSV
                </button>
                <button type="button" class="ck-btn ck-btn-ghost" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>

    
    <div class="ck-stats">
        <div class="ck-scard c-red">
            <div class="ck-scard-row">
                <div class="ck-scard-icon c-red"><i class="bi bi-key-fill"></i></div>
            </div>
            <div class="ck-scard-val"><?php echo e(str_pad($totalPerms, 2,'0',STR_PAD_LEFT)); ?></div>
            <div class="ck-scard-lbl">Total Permisos</div>
            <div class="ck-scard-foot">
                <i class="bi bi-check-circle-fill"></i> Registrados en sistema
            </div>
        </div>
        <div class="ck-scard c-blue">
            <div class="ck-scard-row">
                <div class="ck-scard-icon c-blue"><i class="bi bi-folder2-open"></i></div>
            </div>
            <div class="ck-scard-val"><?php echo e(str_pad($totalModules, 2,'0',STR_PAD_LEFT)); ?></div>
            <div class="ck-scard-lbl">Módulos</div>
            <div class="ck-scard-foot">
                <i class="bi bi-grid-fill"></i> Categorías activas
            </div>
        </div>
        <div class="ck-scard c-green">
            <div class="ck-scard-row">
                <div class="ck-scard-icon c-green"><i class="bi bi-people-fill"></i></div>
            </div>
            <div class="ck-scard-val"><?php echo e(str_pad($totalRoles, 2,'0',STR_PAD_LEFT)); ?></div>
            <div class="ck-scard-lbl">Roles Configurados</div>
            <div class="ck-scard-foot">
                <i class="bi bi-shield-fill-check"></i> Asignando permisos
            </div>
        </div>
        <div class="ck-scard c-purple">
            <div class="ck-scard-row">
                <div class="ck-scard-icon c-purple"><i class="bi bi-shield-fill-check"></i></div>
            </div>
            <div class="ck-scard-val"><?php echo e(str_pad(\Spatie\Permission\Models\Permission::count(), 2,'0',STR_PAD_LEFT)); ?></div>
            <div class="ck-scard-lbl">Permisos Operativos</div>
            <div class="ck-scard-foot">
                <i class="bi bi-lightning-charge-fill"></i> 100% disponibles
            </div>
        </div>
    </div>

    
    <div class="ck-tabs-wrap">
        <button class="ck-tab active" id="tab-modulos" onclick="switchTab('modulos')">
            <i class="bi bi-folder2-open"></i> Por Módulo
        </button>
        <button class="ck-tab" id="tab-matriz" onclick="switchTab('matriz')">
            <i class="bi bi-grid-3x3-gap-fill"></i> Matriz Roles × Permisos
        </button>
    </div>

    
    <div class="ck-panel active" id="panel-modulos">

        
        <div class="ck-filters">
            <div class="ck-search-wrap">
                <i class="bi bi-search"></i>
                <input type="text" id="searchModulos"
                       placeholder="Buscar permiso…"
                       autocomplete="off"
                       oninput="filtrarModulos()">
            </div>
            <select class="ck-select" id="filterModulo" onchange="filtrarModulos()">
                <option value="">Todos los módulos</option>
                <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module => $perms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($module); ?>"><?php echo e(ucfirst($module)); ?> (<?php echo e($perms->count()); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <div class="ck-count-pill">
                <i class="bi bi-key-fill"></i>
                <strong id="countModulos"><?php echo e($totalPerms); ?></strong> permisos visibles
            </div>
        </div>

        
        <div class="ck-modules-grid" id="modulosGrid">
            <?php $__empty_1 = true; $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module => $modulePerms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="ck-mod-card" data-module="<?php echo e($module); ?>">
                <div class="ck-mod-head" onclick="toggleModulo(this)">
                    <div class="ck-mod-head-left">
                        <div class="ck-mod-ico"><i class="bi bi-folder-fill"></i></div>
                        <h4><?php echo e(ucfirst($module)); ?></h4>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span class="ck-mod-badge"><?php echo e($modulePerms->count()); ?></span>
                        <i class="bi bi-chevron-down ck-mod-chevron"></i>
                    </div>
                </div>
                <div class="ck-mod-body">
                    <div class="ck-mod-body-inner">
                        <?php $__currentLoopData = $modulePerms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $parts   = explode('-', $perm->name);
                            $type    = $parts[0] ?? 'default';
                            $icon    = $permIcons[$type] ?? 'key-fill';
                            $color   = $permColors[$type] ?? 'default';
                            $label   = ucwords(str_replace('-', ' ', str_replace($module.'-', '', $perm->name)));
                        ?>
                        <div class="ck-perm-row"
                             data-perm-name="<?php echo e(strtolower($perm->name)); ?>"
                             data-module="<?php echo e($module); ?>">
                            <div class="ck-perm-row-left">
                                <div class="ck-perm-ico <?php echo e($color); ?>">
                                    <i class="bi bi-<?php echo e($icon); ?>"></i>
                                </div>
                                <div class="ck-perm-info">
                                    <span class="ck-perm-name"><?php echo e($label); ?></span>
                                    <span class="ck-perm-slug"><?php echo e($perm->name); ?></span>
                                </div>
                            </div>
                            <button type="button" class="ck-perm-del"
                                    onclick="eliminarPermiso(<?php echo e($perm->id); ?>, '<?php echo e($perm->name); ?>')"
                                    title="Eliminar permiso">
                                <i class="bi bi-trash3-fill"></i>
                            </button>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="ck-empty" style="grid-column:1/-1;">
                <div class="ck-empty-icon"><i class="bi bi-shield-lock"></i></div>
                <h4>Sin permisos registrados</h4>
                <p>Crea el primer permiso para configurar la seguridad del sistema.</p>
                <button type="button" class="ck-btn ck-btn-danger" style="margin-top:.75rem;"
                        data-bs-toggle="modal" data-bs-target="#modalCrearPermiso">
                    <i class="bi bi-plus-circle-fill"></i> Crear permiso
                </button>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="ck-panel" id="panel-matriz">

        
        <div class="ck-filters">
            <div class="ck-search-wrap">
                <i class="bi bi-search"></i>
                <input type="text" id="searchMatriz"
                       placeholder="Buscar permiso en matriz…"
                       autocomplete="off"
                       oninput="filtrarMatriz()">
            </div>
            <select class="ck-select" id="filterMatrizModulo" onchange="filtrarMatriz()">
                <option value="">Todos los módulos</option>
                <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module => $perms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($module); ?>"><?php echo e(ucfirst($module)); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <div class="ck-count-pill">
                <i class="bi bi-grid-fill"></i>
                <strong id="countMatriz"><?php echo e($totalPerms); ?></strong> permisos × <?php echo e($totalRoles); ?> roles
            </div>
        </div>

        
        <div class="ck-matrix-wrap">

            
            <div class="ck-matrix-top">
                <h3><i class="bi bi-grid-3x3-gap-fill"></i> Matriz de Permisos por Rol</h3>
                <div class="ck-legend">
                    <div class="ck-leg-item">
                        <div class="ck-leg-dot" style="background:rgba(16,185,129,0.6); border-color: var(--ck-green);"></div>
                        Tiene permiso
                    </div>
                    <div class="ck-leg-item">
                        <div class="ck-leg-dot" style="background:rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.12);"></div>
                        Sin permiso
                    </div>
                    <div class="ck-leg-item" style="margin-left:8px; font-style:italic;">
                        <i class="bi bi-info-circle" style="color:var(--ck-cyan-lt);"></i>
                        Haz clic en un toggle para cambiar
                    </div>
                </div>
            </div>

            
            <div class="ck-bulk-bar">
                <span class="ck-bulk-label"><i class="bi bi-lightning-charge-fill" style="color:var(--ck-amber-lt);"></i> Acciones masivas:</span>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $rc = $roleClass($role->name); ?>
                <span class="ck-bulk-sep"></span>
                <div style="display:flex; align-items:center; gap:6px;">
                    <div class="ck-role-ico-sm <?php echo e($rc); ?>" style="width:22px;height:22px;border-radius:5px;font-size:0.68rem;display:inline-flex;align-items:center;justify-content:center;color:white;">
                        <i class="bi bi-<?php echo e($rc === 'admin' ? 'shield-lock-fill' : ($rc === 'archivista' ? 'folder-fill' : ($rc === 'operador' ? 'gear-fill' : ($rc === 'visualizador' ? 'eye-fill' : 'person-fill')))); ?>"></i>
                    </div>
                    <span style="font-size:0.75rem; font-weight:700; color:var(--ck-text2); text-transform:uppercase; letter-spacing:0.5px;"><?php echo e(ucfirst($role->name)); ?></span>
                    <button class="ck-bulk-btn grant-all"
                            onclick="bulkAssign('<?php echo e($role->name); ?>', true)"
                            title="Conceder TODOS los permisos a <?php echo e(ucfirst($role->name)); ?>">
                        <i class="bi bi-check-all"></i> Todo
                    </button>
                    <button class="ck-bulk-btn revoke-all"
                            onclick="bulkAssign('<?php echo e($role->name); ?>', false)"
                            title="Revocar TODOS los permisos de <?php echo e(ucfirst($role->name)); ?>">
                        <i class="bi bi-x-lg"></i> Ninguno
                    </button>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="ck-matrix-scroll">
                <table class="ck-matrix" id="matrizTable">
                    <thead>
                        <tr>
                            <th>Permiso / Módulo</th>
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $rc = $roleClass($role->name); ?>
                            <th class="ck-th-<?php echo e($rc); ?>">
                                <div class="ck-role-head">
                                    <div class="ck-role-ico-sm <?php echo e($rc); ?>">
                                        <i class="bi bi-<?php echo e($rc === 'admin' ? 'shield-lock-fill' : ($rc === 'archivista' ? 'folder-fill' : ($rc === 'operador' ? 'gear-fill' : ($rc === 'visualizador' ? 'eye-fill' : 'person-fill')))); ?>"></i>
                                    </div>
                                    <span class="ck-role-name-sm"><?php echo e(ucfirst($role->name)); ?></span>
                                </div>
                            </th>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $permissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $module => $modulePerms): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        
                        <tr class="ck-module-row" data-module="<?php echo e($module); ?>">
                            <td colspan="<?php echo e($roles->count() + 1); ?>">
                                <i class="bi bi-folder-fill" style="color:var(--ck-red-lt);"></i>
                                <?php echo e(strtoupper($module)); ?>

                                <span style="font-size:0.65rem; color:var(--ck-text3); font-weight:500; text-transform:none; margin-left:6px;">
                                    (<?php echo e($modulePerms->count()); ?> permisos)
                                </span>
                            </td>
                        </tr>
                        
                        <?php $__currentLoopData = $modulePerms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $perm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $parts  = explode('-', $perm->name);
                            $type   = $parts[0] ?? 'default';
                            $icon   = $permIcons[$type] ?? 'key-fill';
                            $color  = $permColors[$type] ?? 'default';
                            $label  = ucwords(str_replace('-', ' ', str_replace($module.'-', '', $perm->name)));
                        ?>
                        <tr class="ck-perm-tr"
                            data-perm-id="<?php echo e($perm->id); ?>"
                            data-perm-name="<?php echo e(strtolower($perm->name)); ?>"
                            data-module="<?php echo e($module); ?>">
                            
                            <td>
                                <div class="ck-perm-cell-name">
                                    <div class="ck-perm-ico <?php echo e($color); ?> ico-xs">
                                        <i class="bi bi-<?php echo e($icon); ?>"></i>
                                    </div>
                                    <div>
                                        <span class="label"><?php echo e($label); ?></span>
                                        <span class="slug-xs"><?php echo e($perm->name); ?></span>
                                    </div>
                                </div>
                            </td>
                            
                            <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $hasPermission = isset($rolePermMap[$role->name])
                                    && in_array($perm->id, $rolePermMap[$role->name]);
                            ?>
                            <td class="ck-toggle-cell">
                                <label class="ck-toggle-wrap"
                                       title="<?php echo e($hasPermission ? 'Revocar' : 'Conceder'); ?> — <?php echo e($perm->name); ?> para <?php echo e($role->name); ?>">
                                    <input type="checkbox"
                                           class="ck-matrix-cb"
                                           data-role="<?php echo e($role->name); ?>"
                                           data-perm="<?php echo e($perm->id); ?>"
                                           data-perm-name="<?php echo e($perm->name); ?>"
                                           <?php echo e($hasPermission ? 'checked' : ''); ?>>
                                    <span class="ck-toggle-btn"></span>
                                </label>
                            </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>



<div class="modal fade ck-modal" id="modalCrearPermiso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?php echo e(route('admin.permissions.store')); ?>" method="POST" id="formCrearPermiso">
            <?php echo csrf_field(); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle-fill"></i>
                        Crear Nuevo Permiso
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="ck-field">
                        <div class="ck-field-label">
                            <i class="bi bi-tag-fill"></i>
                            Nombre del Permiso <span style="color:var(--ck-red);">*</span>
                        </div>
                        <input type="text" name="name" class="ck-field-input"
                               id="inputNombrePermiso"
                               placeholder="Ej: view-contratos, create-actas…"
                               required pattern="^[a-z0-9\-]+$"
                               title="Solo minúsculas, números y guiones"
                               autocomplete="off">
                        <div class="ck-field-hint">
                            <i class="bi bi-info-circle-fill"></i>
                            Formato recomendado: <code>acción-módulo</code>
                            &nbsp;|&nbsp; Ej: <code>view-contratos</code>, <code>edit-usuarios</code>
                        </div>
                    </div>
                    <div class="ck-field" style="margin-bottom:0;">
                        <div class="ck-field-label">
                            <i class="bi bi-folder-fill"></i>
                            Módulo (opcional)
                        </div>
                        <input type="text" name="module" class="ck-field-input"
                               placeholder="Ej: contratos, usuarios, actas…"
                               autocomplete="off">
                        <div class="ck-field-hint">
                            <i class="bi bi-info-circle-fill"></i>
                            Categoría que aparecerá en la vista de módulos
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="ck-btn ck-btn-ghost" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle"></i> Cancelar
                    </button>
                    <button type="submit" class="ck-btn ck-btn-danger">
                        <i class="bi bi-shield-fill-check"></i> Crear Permiso
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


<form id="formEliminarPermiso" method="POST" style="display:none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>


<div class="ck-toast" id="ckToast">
    <i class="bi bi-check-circle-fill" id="ckToastIcon"></i>
    <span id="ckToastMsg">OK</span>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
/* ================================================================
   CONFIGURACIÓN GLOBAL
================================================================ */
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

/* ================================================================
   PARTÍCULAS DECORATIVAS
================================================================ */
(function spawnParticles() {
    const container = document.getElementById('ckParticles');
    if (!container) return;
    const colors = ['#ef4444','#f59e0b','#06b6d4','#8b5cf6','#10b981'];
    for (let i = 0; i < 18; i++) {
        const p = document.createElement('div');
        p.className = 'ck-particle';
        p.style.left = Math.random() * 100 + '%';
        p.style.background = colors[i % colors.length];
        p.style.boxShadow  = `0 0 5px ${colors[i % colors.length]}`;
        p.style.animationDelay    = (Math.random() * 20) + 's';
        p.style.animationDuration = (Math.random() * 12 + 14) + 's';
        container.appendChild(p);
    }
})();

/* ================================================================
   TABS — alternar entre vistas
================================================================ */
function switchTab(tab) {
    ['modulos','matriz'].forEach(t => {
        document.getElementById('tab-' + t).classList.toggle('active', t === tab);
        document.getElementById('panel-' + t).classList.toggle('active', t === tab);
    });
    if (tab === 'matriz') actualizarContadorMatriz();
}

/* ================================================================
   TOAST DE RETROALIMENTACIÓN
================================================================ */
let toastTimer = null;

function showToast(msg, type = 'success') {
    const toast = document.getElementById('ckToast');
    const icon  = document.getElementById('ckToastIcon');
    const text  = document.getElementById('ckToastMsg');

    const icons = { success: 'check-circle-fill', error: 'exclamation-circle-fill', info: 'info-circle-fill' };
    icon.className = `bi bi-${icons[type] ?? 'info-circle-fill'}`;
    toast.className = `ck-toast ${type}`;
    text.textContent = msg;

    clearTimeout(toastTimer);
    setTimeout(() => toast.classList.add('show'), 10);
    toastTimer = setTimeout(() => toast.classList.remove('show'), 3200);
}

/* ================================================================
   MÓDULOS — expandir / colapsar
================================================================ */
function toggleModulo(header) {
    const body    = header.nextElementSibling;
    const chevron = header.querySelector('.ck-mod-chevron');
    body.classList.toggle('collapsed');
    chevron.classList.toggle('collapsed');
}

/* ================================================================
   FILTRAR MÓDULOS (Panel 1)
================================================================ */
function filtrarModulos() {
    const q      = document.getElementById('searchModulos').value.toLowerCase().trim();
    const modulo = document.getElementById('filterModulo').value;
    const cards  = document.querySelectorAll('#modulosGrid .ck-mod-card');
    let count    = 0;

    cards.forEach(card => {
        const cardModule = card.dataset.module;
        const rows       = card.querySelectorAll('.ck-perm-row');
        let visible      = 0;

        rows.forEach(row => {
            const name   = row.dataset.permName ?? '';
            const show   = (!q || name.includes(q)) && (!modulo || cardModule === modulo);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        card.style.display = (visible === 0 && (q || modulo)) ? 'none' : '';
        count += visible;
    });

    document.getElementById('countModulos').textContent = count;
}

/* ================================================================
   FILTRAR MATRIZ (Panel 2)
================================================================ */
function filtrarMatriz() {
    const q      = document.getElementById('searchMatriz').value.toLowerCase().trim();
    const modulo = document.getElementById('filterMatrizModulo').value;
    const rows   = document.querySelectorAll('#matrizTable tr.ck-perm-tr');
    const modRows= document.querySelectorAll('#matrizTable tr.ck-module-row');
    let count    = 0;

    rows.forEach(row => {
        const name = row.dataset.permName ?? '';
        const mod  = row.dataset.module ?? '';
        const show = (!q || name.includes(q)) && (!modulo || mod === modulo);
        row.style.display = show ? '' : 'none';
        if (show) count++;
    });

    /* Ocultar separadores de módulo si todos sus permisos están ocultos */
    modRows.forEach(mr => {
        const mod     = mr.dataset.module;
        const siblings = document.querySelectorAll(`#matrizTable tr.ck-perm-tr[data-module="${mod}"]`);
        const anyVisible = Array.from(siblings).some(s => s.style.display !== 'none');
        mr.style.display = (!modulo || mod === modulo) && anyVisible ? '' : 'none';
    });

    document.getElementById('countMatriz').textContent = count;
}

/* ================================================================
   ACTUALIZAR CONTADOR MATRIZ
================================================================ */
function actualizarContadorMatriz() {
    const count = document.querySelectorAll('#matrizTable tr.ck-perm-tr').length;
    document.getElementById('countMatriz').textContent = count;
}

/* ================================================================
   TOGGLE INDIVIDUAL — asignar / revocar permiso a un rol
================================================================ */
document.addEventListener('change', function(e) {
    const cb = e.target;
    if (!cb.classList.contains('ck-matrix-cb')) return;

    const role     = cb.dataset.role;
    const permId   = cb.dataset.perm;
    const permName = cb.dataset.permName;
    const grant    = cb.checked;
    const btn      = cb.nextElementSibling; /* .ck-toggle-btn */

    /* Bloquear durante la petición */
    cb.disabled = true;
    btn.classList.add('loading');

    fetch('<?php echo e(route("admin.permissions.assign")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': CSRF,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ role, permission_id: permId, grant }),
    })
    .then(r => {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
    })
    .then(data => {
        if (data.success) {
            const action = grant ? 'concedido' : 'revocado';
            showToast(`Permiso "${permName}" ${action} a ${role}`, 'success');
        } else {
            /* Revertir el toggle si falla */
            cb.checked = !grant;
            showToast(data.message ?? 'Error al actualizar', 'error');
        }
    })
    .catch(err => {
        cb.checked = !grant;
        showToast('Error de red: ' + err.message, 'error');
    })
    .finally(() => {
        cb.disabled = false;
        btn.classList.remove('loading');
        btn.title = (cb.checked ? 'Revocar' : 'Conceder') + ` — ${permName} para ${role}`;
    });
});

/* ================================================================
   ACCIONES MASIVAS — conceder/revocar TODOS los permisos a un rol
================================================================ */
function bulkAssign(roleName, grant) {
    const label  = grant ? 'conceder' : 'revocar';
    const action = grant ? 'Conceder todos' : 'Revocar todos';
    const color  = grant ? '#10b981' : '#dc2626';

    Swal.fire({
        title: `${action}`,
        html: `
            <p style="color:#94a3b8; margin-bottom:12px;">
                ¿Seguro que deseas <strong style="color:${color};">${label}</strong>
                <strong style="color:#f1f5f9;">TODOS los permisos</strong>
                al rol <strong style="color:#f1f5f9;">${roleName}</strong>?
            </p>
            <div style="background:rgba(239,68,68,0.07); border:1px solid rgba(239,68,68,0.2);
                        border-radius:8px; padding:10px 14px; color:#fca5a5;
                        font-size:0.83rem; display:flex; align-items:center; gap:8px;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Esta acción afectará <strong>${document.querySelectorAll(`[data-role="${roleName}"]`).length}</strong> permisos de una vez.
            </div>`,
        icon: 'question',
        background: '#0d1533',
        color: '#f1f5f9',
        showCancelButton: true,
        confirmButtonColor: color,
        cancelButtonColor: '#475569',
        confirmButtonText: `<i class="bi bi-${grant ? 'check-all' : 'x-lg'}"></i>&nbsp; Sí, ${label}`,
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' },
        showLoaderOnConfirm: true,
        preConfirm: () => {
            /* Recolectar todos los IDs visibles */
            const permIds = Array.from(document.querySelectorAll(`[data-role="${roleName}"]`))
                .map(cb => cb.dataset.perm);

            return fetch('<?php echo e(route("admin.permissions.assign-bulk")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': CSRF,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ role: roleName, permission_ids: permIds, grant }),
            })
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(data => {
                if (!data.success) throw new Error(data.message ?? 'Error del servidor');
                return data;
            })
            .catch(err => Swal.showValidationMessage(err.message));
        },
        allowOutsideClick: () => !Swal.isLoading(),
    })
    .then(result => {
        if (!result.isConfirmed || !result.value) return;

        /* Actualizar todos los toggles en la UI sin recargar */
        document.querySelectorAll(`[data-role="${roleName}"]`).forEach(cb => {
            cb.checked = grant;
            /* Actualizar title del label padre */
            const label = cb.closest('.ck-toggle-wrap');
            if (label) {
                label.title = (grant ? 'Revocar' : 'Conceder') + ` — ${cb.dataset.permName} para ${roleName}`;
            }
        });

        const permIds = Array.from(document.querySelectorAll(`[data-role="${roleName}"]`)).map(cb => cb.dataset.perm);
        showToast(
            `${grant ? '✅' : '🚫'} ${permIds.length} permisos ${grant ? 'concedidos' : 'revocados'} a ${roleName}`,
            'success'
        );
    });
}

/* ================================================================
   ELIMINAR PERMISO (desde vista de módulos)
================================================================ */
function eliminarPermiso(id, nombre) {
    Swal.fire({
        title: 'Eliminar Permiso',
        html: `
            <p style="color:#94a3b8; margin-bottom:14px;">
                Estás a punto de eliminar permanentemente:
            </p>
            <div style="background:rgba(239,68,68,0.08); border:1px solid rgba(239,68,68,0.22);
                        border-radius:10px; padding:12px 16px; display:flex; align-items:center;
                        gap:12px; margin-bottom:16px;">
                <div style="width:38px;height:38px;border-radius:8px;
                            background:linear-gradient(135deg,#f87171,#dc2626);
                            display:flex;align-items:center;justify-content:center;color:white;">
                    <i class="bi bi-key-fill"></i>
                </div>
                <div>
                    <strong style="color:#f1f5f9; display:block;">${nombre}</strong>
                    <small style="color:#64748b; font-family:monospace;">${nombre}</small>
                </div>
            </div>
            <div style="background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.22);
                        border-radius:8px;padding:10px 14px;color:#fca5a5;font-size:0.83rem;
                        display:flex;align-items:center;gap:8px;">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Acción <strong>irreversible</strong>. Los roles que lo tengan perderán este acceso.</span>
            </div>`,
        icon: 'warning',
        background: '#0d1533',
        color: '#f1f5f9',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#475569',
        confirmButtonText: '<i class="bi bi-trash3"></i>&nbsp; Eliminar definitivamente',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' },
        showLoaderOnConfirm: true,
        preConfirm: () => {
            // ✅ RUTA CORRECTA: /admin/permissions (en inglés)
            return fetch(`/admin/permissions/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                },
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { 
                        throw new Error(err.message || 'Error al eliminar'); 
                    });
                }
                return response.json();
            })
            .then(data => {
                if (!data.success) {
                    throw new Error(data.message || 'Error al eliminar');
                }
                return data;
            })
            .catch(error => {
                Swal.showValidationMessage(error.message);
                throw error;
            });
        },
        allowOutsideClick: () => !Swal.isLoading(),
    })
    .then((result) => {
        if (result.isConfirmed) {
            showToast('Permiso eliminado correctamente', 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        }
    })
    .catch(error => {
        showToast('Error: ' + error.message, 'error');
    });
}

/* ================================================================
   EXPORTAR PERMISOS A CSV
================================================================ */
function exportarPermisos() {
    const rows = document.querySelectorAll('.ck-perm-row:not([style*="display: none"])');
    let csv = 'Módulo,Nombre,Slug\n';
    let count = 0;

    rows.forEach(row => {
        const mod  = row.dataset.module ?? '';
        const name = row.querySelector('.ck-perm-name')?.textContent.trim() ?? '';
        const slug = row.querySelector('.ck-perm-slug')?.textContent.trim() ?? '';
        csv += [mod, name, slug].map(v => `"${v.replace(/"/g,'""')}"`).join(',') + '\n';
        count++;
    });

    if (count === 0) {
        showToast('No hay permisos visibles para exportar', 'info');
        return;
    }

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `permisos_gamea_${new Date().toISOString().slice(0,10)}.csv`;
    link.click();

    showToast(`✅ ${count} permisos exportados como CSV`, 'success');
}

/* ================================================================
   VALIDACIÓN NOMBRE EN TIEMPO REAL
================================================================ */
document.getElementById('inputNombrePermiso')?.addEventListener('input', function() {
    const clean = this.value.toLowerCase().replace(/[^a-z0-9\-]/g,'');
    if (this.value !== clean) this.value = clean;
});

/* ================================================================
   ALERTAS DE SESIÓN
================================================================ */
<?php if(session('success')): ?>
    showToast(<?php echo json_encode(session('success'), 15, 512) ?>, 'success');
    Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
        html: <?php echo json_encode(session('success'), 15, 512) ?>,
        background: '#0d1533', color: '#f1f5f9',
        confirmButtonColor: '#10b981',
        customClass: { popup: 'rounded-4' },
        timer: 3500, timerProgressBar: true, showConfirmButton: false
    });
<?php endif; ?>

<?php if(session('error')): ?>
    showToast(<?php echo json_encode(session('error'), 15, 512) ?>, 'error');
    Swal.fire({
        icon: 'error',
        title: 'Error',
        html: <?php echo json_encode(session('error'), 15, 512) ?>,
        background: '#0d1533', color: '#f1f5f9',
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
<?php endif; ?>

<?php if($errors->any()): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error de validación',
        html: `<ul style="text-align:left;color:#94a3b8;margin:0;padding-left:1.2rem;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($e); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>`,
        background: '#0d1533', color: '#f1f5f9',
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/adminlte/permissions/index.blade.php ENDPATH**/ ?>