

<?php $__env->startSection('title', 'Reportes Estadísticos — Archivo Central GAMEA'); ?>

<?php $__env->startSection('css'); ?>
<style>
/* ================================================================
   TOKENS INSTITUCIONALES
================================================================ */
:root {
    --p1:   #4f46e5;   /* indigo principal */
    --p2:   #7c3aed;   /* violeta */
    --p3:   #a855f7;   /* púrpura */
    --g1:   #059669;   /* verde */
    --g2:   #10b981;
    --a1:   #d97706;   /* ámbar */
    --a2:   #f59e0b;
    --r1:   #dc2626;
    --c1:   #0891b2;   /* cyan */
    --pk1:  #db2777;   /* pink */

    --dark:   #0a0f1e;
    --dark2:  #111827;
    --dark3:  #1f2937;

    --glass-bg:     rgba(255,255,255,0.08);
    --glass-border: rgba(255,255,255,0.15);
    --glass-hover:  rgba(255,255,255,0.13);

    --rad: 18px;
    --rad-sm: 10px;
    --ease: cubic-bezier(0.4,0,0.2,1);
    --sh: 0 8px 32px rgba(0,0,0,0.35);
    --sh-lg: 0 16px 56px rgba(0,0,0,0.45);
}

/* ================================================================
   WRAPPER RAÍZ — FONDO_CONTRACT.jpg como base global fija
================================================================ */
.rp-root {
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

/* Capa 1: Imagen FONDO_CONTRACT.jpg fija */
.rp-root::before {
    content: '';
    position: fixed; inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>");
    background-size: cover;
    background-position: center 30%;
    background-repeat: no-repeat;
    z-index: 0;
}

/* Capa 2: Overlay oscuro profundo para legibilidad */
.rp-root::after {
    content: '';
    position: fixed; inset: 0;
    background: linear-gradient(
        135deg,
        rgba(10,15,30,0.90) 0%,
        rgba(31,41,55,0.85) 40%,
        rgba(79,70,229,0.25) 80%,
        rgba(124,58,237,0.20) 100%
    );
    z-index: 0;
}

.rp-root > * { position: relative; z-index: 1; }

/* Partículas */
.rp-particles {
    position: fixed; inset: 0; z-index: 0; pointer-events: none; overflow: hidden;
}

.rp-particle {
    position: absolute;
    width: 3px; height: 3px;
    background: rgba(255,255,255,0.25);
    border-radius: 50%;
    animation: ptcl 25s linear infinite;
}

@keyframes ptcl {
    0%   { transform: translateY(100vh) translateX(0);   opacity: 0; }
    8%   { opacity: 0.6; }
    92%  { opacity: 0.3; }
    100% { transform: translateY(-8vh) translateX(60px); opacity: 0; }
}

/* ================================================================
   HERO BANNER — TRAMITES.png como imagen decorativa
================================================================ */
.rp-hero {
    position: relative;
    overflow: hidden;
    padding: 0;
    border-radius: 0 0 var(--rad) var(--rad);
    margin-bottom: 1.75rem;
    min-height: 175px;
    display: flex;
    align-items: flex-end;
}

/* Imagen TRAMITES.png decorativa en hero */
.rp-hero-img {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: center 35%;
    opacity: 0.22;
    z-index: 0;
    transform: scale(1.04);
    transition: transform 12s ease;
}

.rp-hero:hover .rp-hero-img { transform: scale(1.0); }

.rp-hero-ov {
    position: absolute; inset: 0;
    background: linear-gradient(
        125deg,
        rgba(10,15,30,0.92) 0%,
        rgba(79,70,229,0.68) 45%,
        rgba(124,58,237,0.38) 80%,
        rgba(168,85,247,0.15) 100%
    );
    z-index: 1;
}

.rp-hero-glow {
    position: absolute;
    top: -60px; right: -60px;
    width: 320px; height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(168,85,247,0.28) 0%, transparent 65%);
    z-index: 1; pointer-events: none;
}

.rp-hero-arc {
    position: absolute; bottom: -2px; left: 0; right: 0;
    z-index: 2; pointer-events: none;
}

/* Círculos orbitales */
.rp-orb {
    position: absolute; border-radius: 50%;
    pointer-events: none; z-index: 1;
}

.rp-orb-1 { width:200px; height:200px; border:1.5px solid rgba(168,85,247,0.20); top:-70px; right:200px; }
.rp-orb-2 { width:340px; height:340px; border:1px solid rgba(255,255,255,0.06); top:-150px; right:80px; }
.rp-orb-3 { width:80px; height:80px; background:rgba(245,158,11,0.08); bottom:20px; right:12%; }

.rp-hero-inner {
    position: relative; z-index: 3;
    display: flex; align-items: flex-end; justify-content: space-between;
    width: 100%; padding: 1.8rem 2.2rem 2.2rem;
    gap: 1.5rem; flex-wrap: wrap;
}

.rp-hero-left { display:flex; align-items:center; gap:1.1rem; }

.rp-hero-icon {
    width: 64px; height: 64px; border-radius: 17px;
    background: rgba(255,255,255,0.10);
    border: 2px solid rgba(255,255,255,0.18);
    backdrop-filter: blur(12px);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.9rem; flex-shrink: 0;
    box-shadow: 0 8px 26px rgba(0,0,0,0.3);
    transition: transform 0.3s var(--ease);
}

.rp-hero-icon:hover { transform: scale(1.07) rotate(-4deg); }

.rp-hero-text { display:flex; flex-direction:column; gap:4px; }

.rp-hero-eyebrow {
    display: inline-flex; align-items: center; gap:6px;
    background: rgba(168,85,247,0.20);
    border: 1px solid rgba(168,85,247,0.35);
    backdrop-filter: blur(8px);
    border-radius: 30px; padding: 3px 13px;
    font-size: 0.63rem; font-weight:700;
    letter-spacing: 1.3px; text-transform: uppercase;
    color: #d8b4fe; width: fit-content;
}

.rp-hero-title {
    font-size: 1.65rem; font-weight:900; color:white;
    line-height:1.1; letter-spacing:-0.5px;
    text-shadow: 0 2px 18px rgba(0,0,0,0.5);
    margin: 0;
}

.rp-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, #c4b5fd, #f0abfc);
    -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text;
}

.rp-hero-sub {
    font-size: 0.78rem; color: rgba(255,255,255,0.58);
    display:flex; align-items:center; gap:6px; margin-top:2px;
}

.rp-hero-sub i { color: #fbbf24; }

/* KPI hero pills */
.rp-hero-kpis { display:flex; gap:8px; flex-wrap:wrap; align-items:flex-end; }

.rp-hkpi {
    display:flex; flex-direction:column; align-items:center;
    padding: 0.52rem 1rem;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--rad-sm);
    backdrop-filter: blur(10px);
    min-width: 74px;
    transition: background 0.2s;
}

.rp-hkpi:hover { background: var(--glass-hover); }
.rp-hkpi-val { font-size:1.25rem; font-weight:900; color:white; line-height:1; }
.rp-hkpi-lbl { font-size:0.57rem; font-weight:700; color:rgba(255,255,255,0.5); text-transform:uppercase; letter-spacing:0.5px; margin-top:2px; }

/* Botones hero */
.rp-hero-actions { display:flex; gap:8px; align-items:center; }

.rp-btn {
    display:inline-flex; align-items:center; gap:7px;
    padding: 0.58rem 1.25rem; border-radius:30px;
    font-size:0.8rem; font-weight:700;
    cursor:pointer; border:none;
    transition: all 0.25s var(--ease);
    text-decoration:none; white-space:nowrap;
}

.rp-btn-purple {
    background: linear-gradient(135deg, var(--p1), var(--p2));
    color: white; box-shadow: 0 4px 16px rgba(79,70,229,0.4);
}

.rp-btn-purple:hover { transform:translateY(-2px); box-shadow:0 8px 26px rgba(79,70,229,0.5); color:white; }

.rp-btn-ghost {
    background: var(--glass-bg); color:white;
    border: 1.5px solid var(--glass-border); backdrop-filter:blur(8px);
}

.rp-btn-ghost:hover { background: var(--glass-hover); color:white; border-color:rgba(255,255,255,0.3); }

/* ================================================================
   TABS — DOS PLANAS
================================================================ */
.rp-tabs-wrap {
    padding: 0 1.25rem;
    margin-bottom: 1.25rem;
    display: flex;
    gap: 6px;
    align-items: center;
}

.rp-tab {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 0.65rem 1.4rem;
    border-radius: 30px;
    font-size: 0.82rem; font-weight: 700;
    cursor: pointer; border: none;
    background: var(--glass-bg);
    border: 1.5px solid var(--glass-border);
    color: rgba(255,255,255,0.6);
    backdrop-filter: blur(10px);
    transition: all 0.25s var(--ease);
}

.rp-tab:hover { color: white; background: var(--glass-hover); }

.rp-tab.active {
    background: linear-gradient(135deg, var(--p1), var(--p2));
    border-color: transparent;
    color: white;
    box-shadow: 0 4px 18px rgba(79,70,229,0.4);
}

.rp-tab i { font-size: 0.95rem; }

.rp-tab-sep {
    width: 1px; height: 24px;
    background: rgba(255,255,255,0.12);
    margin: 0 4px;
}

.rp-tab-info {
    font-size: 0.72rem; color: rgba(255,255,255,0.4);
    margin-left: auto;
    display: flex; align-items: center; gap: 5px;
}

/* Paneles de contenido de tabs */
.rp-panel { display: none; }
.rp-panel.active { display: block; }

/* ================================================================
   SECCIÓN GENÉRICA
================================================================ */
.rp-section { padding: 0 1.25rem; margin-bottom: 1.25rem; }

.rp-section-hdr {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 0.9rem;
}

.rp-section-title {
    font-size: 0.72rem; font-weight:800;
    text-transform: uppercase; letter-spacing:1.3px;
    color: rgba(255,255,255,0.7);
    display: flex; align-items:center; gap:7px;
}

.rp-section-title i { color: #fbbf24; }

.rp-section-line {
    flex:1; height:1px;
    background: linear-gradient(90deg, rgba(255,255,255,0.15), transparent);
}

/* ================================================================
   KPI CARDS GLASSMORPHISM
================================================================ */
.rp-kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.9rem;
    margin-bottom: 1.1rem;
}

.rp-kpis-2row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0.9rem;
    margin-bottom: 1.1rem;
}

.rp-kcard {
    border-radius: var(--rad);
    padding: 1.2rem 1.25rem 1rem;
    backdrop-filter: blur(16px);
    border: 1px solid var(--glass-border);
    position: relative; overflow: hidden;
    transition: all 0.28s var(--ease);
    box-shadow: var(--sh);
    display: flex; flex-direction: column;
}

.rp-kcard::before {
    content: '';
    position: absolute; top:-50%; right:-40%;
    width: 200%; height: 200%; border-radius:50%;
    background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 65%);
    animation: orbglow 14s linear infinite;
    pointer-events: none;
}

@keyframes orbglow { from{transform:rotate(0deg);} to{transform:rotate(360deg);} }

.rp-kcard:hover {
    transform: translateY(-7px) scale(1.015);
    box-shadow: var(--sh-lg);
}

/* Variantes de color */
.rp-kcard.v-indigo  { background: linear-gradient(135deg, rgba(79,70,229,0.85),  rgba(124,58,237,0.80)); }
.rp-kcard.v-blue    { background: linear-gradient(135deg, rgba(37,99,235,0.85),   rgba(59,130,246,0.80)); }
.rp-kcard.v-green   { background: linear-gradient(135deg, rgba(5,150,105,0.85),   rgba(16,185,129,0.80)); }
.rp-kcard.v-amber   { background: linear-gradient(135deg, rgba(180,83,9,0.85),    rgba(245,158,11,0.80)); }
.rp-kcard.v-purple  { background: linear-gradient(135deg, rgba(124,58,237,0.85),  rgba(168,85,247,0.80)); }
.rp-kcard.v-pink    { background: linear-gradient(135deg, rgba(190,24,93,0.85),   rgba(236,72,153,0.80)); }
.rp-kcard.v-cyan    { background: linear-gradient(135deg, rgba(8,145,178,0.85),   rgba(6,182,212,0.80)); }
.rp-kcard.v-rose    { background: linear-gradient(135deg, rgba(190,18,60,0.85),   rgba(244,63,94,0.80)); }

.rp-kcard-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:0.7rem; }

.rp-kcard-icon {
    width: 52px; height: 52px; border-radius:14px;
    background: rgba(255,255,255,0.22);
    border: 1px solid rgba(255,255,255,0.28);
    display:flex; align-items:center; justify-content:center;
    font-size:1.4rem; color:white; flex-shrink:0;
    box-shadow: 0 4px 14px rgba(0,0,0,0.15);
    position:relative; z-index:1;
}

.rp-kcard-val {
    font-size:2.1rem; font-weight:900; color:white;
    line-height:1; letter-spacing:-1px;
    text-shadow:0 2px 10px rgba(0,0,0,0.2);
    position:relative; z-index:1;
}

.rp-kcard-lbl {
    font-size:0.7rem; font-weight:700;
    text-transform:uppercase; letter-spacing:0.7px;
    color:rgba(255,255,255,0.78); margin-bottom:0.6rem;
    position:relative; z-index:1;
}

.rp-kcard-foot {
    display:flex; align-items:center; gap:5px;
    font-size:0.7rem; font-weight:600;
    border-top: 1px solid rgba(255,255,255,0.15);
    padding-top:0.55rem; margin-top:auto;
    color:rgba(255,255,255,0.8);
    position:relative; z-index:1;
}

.rp-kcard-trend {
    display:inline-flex; align-items:center; gap:4px;
    padding: 2px 9px; border-radius:20px;
    background: rgba(255,255,255,0.2);
    font-size:0.68rem; font-weight:700; color:white;
}

/* ================================================================
   GRÁFICOS — tarjetas glass
================================================================ */
.rp-chart-grid-main {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.rp-chart-grid-3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.rp-chart-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.rp-ccard {
    background: var(--glass-bg);
    backdrop-filter: blur(18px);
    border: 1px solid var(--glass-border);
    border-radius: var(--rad);
    overflow: hidden;
    box-shadow: var(--sh);
    transition: all 0.25s var(--ease);
    display: flex; flex-direction: column;
}

.rp-ccard:hover {
    transform: translateY(-3px);
    box-shadow: var(--sh-lg);
    border-color: rgba(255,255,255,0.22);
}

.rp-ccard-head {
    display:flex; align-items:center; justify-content:space-between;
    padding: 0.9rem 1.2rem 0.7rem;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    background: rgba(255,255,255,0.04);
    flex-shrink: 0;
}

.rp-ccard-title {
    font-size:0.88rem; font-weight:800; color:white;
    display:flex; align-items:center; gap:8px; margin:0;
}

.rp-ccard-title i { color: #fbbf24; font-size:1rem; }

.rp-ccard-body { padding:1rem 1.1rem; flex:1; }

.rp-chart { position:relative; height:220px; }
.rp-chart-sm { position:relative; height:180px; }
.rp-chart-lg { position:relative; height:300px; }

/* Leyenda custom */
.rp-legend {
    display:flex; flex-wrap:wrap; gap:7px;
    margin-top:0.7rem; justify-content:center;
}

.rp-leg-item {
    display:flex; align-items:center; gap:5px;
    padding: 4px 9px; border-radius:9px;
    background: rgba(255,255,255,0.08);
    font-size:0.7rem; font-weight:600; color:rgba(255,255,255,0.85);
    border:1px solid rgba(255,255,255,0.10);
    transition: background 0.18s;
}

.rp-leg-item:hover { background: rgba(255,255,255,0.14); }
.rp-leg-dot { width:10px; height:10px; border-radius:3px; flex-shrink:0; }

/* ================================================================
   TABLA GLASS
================================================================ */
.rp-table-card {
    background: var(--glass-bg);
    backdrop-filter: blur(18px);
    border: 1px solid var(--glass-border);
    border-radius: var(--rad);
    overflow: hidden;
    box-shadow: var(--sh);
}

.rp-table-head {
    display:flex; align-items:center; justify-content:space-between;
    padding: 0.9rem 1.2rem;
    background: rgba(255,255,255,0.04);
    border-bottom: 1px solid rgba(255,255,255,0.08);
}

.rp-table-title {
    font-size:0.9rem; font-weight:800; color:white;
    display:flex; align-items:center; gap:8px; margin:0;
}

.rp-table-title i { color:#fbbf24; }

.rp-table { width:100%; border-collapse:collapse; }

.rp-table thead th {
    padding: 0.7rem 1rem;
    font-size:0.64rem; font-weight:800;
    text-transform:uppercase; letter-spacing:0.7px;
    color:rgba(255,255,255,0.55);
    background: rgba(255,255,255,0.04);
    border-bottom: 1px solid rgba(255,255,255,0.08);
    white-space:nowrap;
}

.rp-table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.06);
    transition: background 0.15s;
}

.rp-table tbody tr:hover { background: rgba(255,255,255,0.07); }
.rp-table tbody tr:last-child { border-bottom:none; }

.rp-table tbody td {
    padding: 0.72rem 1rem;
    font-size:0.82rem; color:rgba(255,255,255,0.85);
    vertical-align:middle;
}

.rp-cite {
    font-family:monospace; font-weight:700; color:#a5b4fc;
    font-size:0.82rem;
}

.rp-badge {
    display:inline-flex; align-items:center; gap:4px;
    padding:3px 9px; border-radius:20px;
    font-size:0.68rem; font-weight:700; white-space:nowrap;
    backdrop-filter:blur(4px);
    border:1px solid rgba(255,255,255,0.18);
}

.rp-badge.b-pendiente  { background:rgba(245,158,11,0.25); color:#fde68a; }
.rp-badge.b-proceso    { background:rgba(236,72,153,0.25); color:#f9a8d4; }
.rp-badge.b-concluido  { background:rgba(16,185,129,0.25); color:#a7f3d0; }
.rp-badge.b-archivado  { background:rgba(100,116,139,0.25); color:#cbd5e1; }
.rp-badge.b-vias       { background:rgba(59,130,246,0.25); color:#93c5fd; }
.rp-badge.b-dirigido   { background:rgba(16,185,129,0.25); color:#6ee7b7; }

/* ================================================================
   RANKING DE DOCUMENTOS Y USUARIOS
================================================================ */
.rp-rank-item {
    display:flex; align-items:center; gap:10px;
    padding: 0.65rem 0.5rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    transition: background 0.15s;
}

.rp-rank-item:last-child { border-bottom:none; }
.rp-rank-item:hover { background:rgba(255,255,255,0.06); border-radius:9px; }

.rp-rank-num {
    width:28px; height:28px; border-radius:50%;
    display:flex; align-items:center; justify-content:center;
    font-weight:800; font-size:0.75rem; color:white;
    flex-shrink:0;
    background: rgba(255,255,255,0.12);
}

.rp-rank-num.gold   { background: linear-gradient(135deg,#fbbf24,#f59e0b); }
.rp-rank-num.silver { background: linear-gradient(135deg,#cbd5e1,#94a3b8); }
.rp-rank-num.bronze { background: linear-gradient(135deg,#fb923c,#ea580c); }

.rp-rank-info { flex:1; min-width:0; }

.rp-rank-name {
    font-size:0.8rem; font-weight:600; color:white;
    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
}

.rp-rank-bar {
    height:5px; border-radius:3px;
    background: rgba(255,255,255,0.1);
    margin-top:5px; overflow:hidden;
}

.rp-rank-bar-fill {
    height:100%;
    background: linear-gradient(90deg,#818cf8,#c084fc);
    border-radius:3px;
    transition: width 1.2s var(--ease);
}

.rp-rank-count {
    font-weight:800; color:#fbbf24;
    font-size:0.9rem; flex-shrink:0;
}

/* Avatar usuario */
.rp-user-item {
    display:flex; align-items:center; gap:10px;
    padding: 0.6rem;
    background: rgba(255,255,255,0.04);
    border-radius:11px; margin-bottom:7px;
    transition: all 0.2s;
}

.rp-user-item:hover { background:rgba(255,255,255,0.09); transform:translateX(4px); }

.rp-user-av {
    width:38px; height:38px; border-radius:50%;
    background: linear-gradient(135deg,var(--p1),var(--p2));
    display:flex; align-items:center; justify-content:center;
    color:white; font-weight:800; font-size:0.9rem;
    border:2px solid rgba(255,255,255,0.2);
    flex-shrink:0;
}

/* ================================================================
   FOOTER INFO
================================================================ */
.rp-footer {
    text-align:center;
    padding: 1.5rem 1.25rem 0;
    color:rgba(255,255,255,0.3);
    font-size:0.72rem;
}

/* ================================================================
   RESPONSIVE
================================================================ */
@media (max-width:1200px) {
    .rp-kpis, .rp-kpis-2row { grid-template-columns: repeat(2,1fr); }
    .rp-chart-grid-main      { grid-template-columns: 1fr; }
    .rp-chart-grid-3         { grid-template-columns: 1fr 1fr; }
}

@media (max-width:768px) {
    .rp-kpis, .rp-kpis-2row { grid-template-columns: 1fr; }
    .rp-chart-grid-2,
    .rp-chart-grid-3         { grid-template-columns: 1fr; }
    .rp-hero-inner           { padding:1.25rem 1rem 1.5rem; }
    .rp-hero-title           { font-size:1.3rem; }
    .rp-hero-kpis            { display:none; }
    .rp-section              { padding:0 0.5rem; }
    .rp-tabs-wrap            { padding:0 0.5rem; flex-wrap:wrap; }
}
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>

<?php
    $mesesLabels       = $mesesLabels ?? [];
    $mesesData         = $mesesData   ?? [];
    $diasLabels        = $diasLabels  ?? [];
    $diasData          = $diasData    ?? [];
    $unidadesLabels    = collect($porUnidad ?? [])->keys()->map(fn($k) => Str::limit($k,28))->values()->toArray();
    $unidadesValues    = collect($porUnidad ?? [])->values()->toArray();
    $comparativaLabels = $comparativaAnual['labels']   ?? [];
    $comparativaActual = $comparativaAnual['actual']   ?? [];
    $comparativaAnt    = $comparativaAnual['anterior'] ?? [];
    $estPend = $porEstado['pendiente']  ?? 0;
    $estProc = $porEstado['en_proceso'] ?? 0;
    $estConc = $porEstado['concluido']  ?? 0;
    $estArch = $porEstado['archivado']  ?? 0;
    $tipoVias = $porTipo['vias']     ?? 0;
    $tipoDirig= $porTipo['dirigido'] ?? 0;
    $maxDoc   = !empty($topDocumentos) ? max($topDocumentos) : 1;
    $maxUser  = $porUsuario->isNotEmpty() ? $porUsuario->max() : 1;
?>

<div class="rp-root">
    <div class="rp-particles" id="rpParticles"></div>

    
    <div class="rp-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/TRAMITES.png')); ?>"
             alt="Trámites" class="rp-hero-img"
             onerror="this.style.display='none'">
        <div class="rp-hero-ov"></div>
        <div class="rp-hero-glow"></div>
        <div class="rp-orb rp-orb-1"></div>
        <div class="rp-orb rp-orb-2"></div>
        <div class="rp-orb rp-orb-3"></div>
        <svg class="rp-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            <path fill="rgba(10,15,30,0.0)" d="M0,20 C360,44 1080,44 1440,20 L1440,40 L0,40 Z"/>
        </svg>
        <div class="rp-hero-inner">
            <div class="rp-hero-left">
                <div class="rp-hero-icon">📊</div>
                <div class="rp-hero-text">
                    <div class="rp-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Archivo Central · Gestión <?php echo e(date('Y')); ?>

                    </div>
                    <h2 class="rp-hero-title">
                        Reportes <em>Estadísticos</em>
                    </h2>
                    <div class="rp-hero-sub">
                        <i class="bi bi-graph-up-arrow"></i>
                        Dashboard analítico de trámites documentales en tiempo real
                    </div>
                </div>
            </div>
            <div class="rp-hero-kpis">
                <div class="rp-hkpi">
                    <span class="rp-hkpi-val"><?php echo e(number_format($totalTramites)); ?></span>
                    <span class="rp-hkpi-lbl">Total</span>
                </div>
                <div class="rp-hkpi">
                    <span class="rp-hkpi-val"><?php echo e($estPend); ?></span>
                    <span class="rp-hkpi-lbl">Pendientes</span>
                </div>
                <div class="rp-hkpi">
                    <span class="rp-hkpi-val"><?php echo e($estConc); ?></span>
                    <span class="rp-hkpi-lbl">Concluidos</span>
                </div>
                <div class="rp-hkpi">
                    <span class="rp-hkpi-val"><?php echo e(($crecimientoAnual > 0 ? '+' : '') . $crecimientoAnual); ?>%</span>
                    <span class="rp-hkpi-lbl">Crecimiento</span>
                </div>
            </div>
            <div class="rp-hero-actions">
                <a href="<?php echo e(route('tramites.index')); ?>" class="rp-btn rp-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Trámites
                </a>
                <button class="rp-btn rp-btn-purple" onclick="window.print()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>

    
    <div class="rp-tabs-wrap">
        <button class="rp-tab active" onclick="switchTab('plana1',this)">
            <i class="bi bi-speedometer2"></i> Resumen Ejecutivo
        </button>
        <button class="rp-tab" onclick="switchTab('plana2',this)">
            <i class="bi bi-bar-chart-line"></i> Análisis Detallado
        </button>
        <div class="rp-tab-sep"></div>
        <div class="rp-tab-info">
            <i class="bi bi-clock"></i>
            Actualizado: <?php echo e(now()->format('d/m/Y H:i')); ?>

        </div>
    </div>


    
    <div class="rp-panel active" id="plana1">

        
        <div class="rp-section">
            <div class="rp-section-hdr">
                <div class="rp-section-title"><i class="bi bi-speedometer2"></i> Indicadores Clave</div>
                <div class="rp-section-line"></div>
            </div>
            <div class="rp-kpis">
                <div class="rp-kcard v-indigo">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-folder-symlink-fill"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e(number_format($totalTramites)); ?></div>
                    <div class="rp-kcard-lbl">Total Trámites</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-database"></i> Histórico completo</span>
                    </div>
                </div>
                <div class="rp-kcard v-blue">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-diagram-3-fill"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e($porTipo['vias'] ?? 0); ?></div>
                    <div class="rp-kcard-lbl">Trámites por Vías</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-diagram-3"></i> Hoja de ruta</span>
                    </div>
                </div>
                <div class="rp-kcard v-green">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-envelope-open-fill"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e($porTipo['dirigido'] ?? 0); ?></div>
                    <div class="rp-kcard-lbl">Trámites Dirigidos</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-envelope-open"></i> Respuesta directa</span>
                    </div>
                </div>
                <div class="rp-kcard v-amber">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e(($crecimientoAnual > 0 ? '+' : '') . $crecimientoAnual); ?>%</div>
                    <div class="rp-kcard-lbl">Crecimiento Anual</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-calendar"></i> vs <?php echo e(date('Y')-1); ?></span>
                    </div>
                </div>
            </div>

            
            <div class="rp-kpis-2row">
                <div class="rp-kcard v-purple">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-printer-fill"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e($tasaImpresion); ?>%</div>
                    <div class="rp-kcard-lbl">Tasa de Impresión</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-printer"></i> <?php echo e($totalImpresos); ?> impresos</span>
                    </div>
                </div>
                <div class="rp-kcard v-cyan">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-calculator"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e($promedioDiario); ?></div>
                    <div class="rp-kcard-lbl">Promedio Diario</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-calendar-day"></i> Últimos 30 días</span>
                    </div>
                </div>
                <div class="rp-kcard v-pink">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-hourglass-split"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e($estProc); ?></div>
                    <div class="rp-kcard-lbl">En Proceso</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-gear"></i> Requieren atención</span>
                    </div>
                </div>
                <div class="rp-kcard v-rose">
                    <div class="rp-kcard-top">
                        <div class="rp-kcard-icon"><i class="bi bi-clock-history"></i></div>
                    </div>
                    <div class="rp-kcard-val"><?php echo e($estPend); ?></div>
                    <div class="rp-kcard-lbl">Pendientes</div>
                    <div class="rp-kcard-foot">
                        <span class="rp-kcard-trend"><i class="bi bi-exclamation-triangle"></i> Prioridad alta</span>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="rp-section">
            <div class="rp-section-hdr">
                <div class="rp-section-title"><i class="bi bi-calendar-event"></i> Análisis Temporal</div>
                <div class="rp-section-line"></div>
            </div>
            <div class="rp-chart-grid-main">
                <div class="rp-ccard">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-bar-chart-fill"></i> Trámites por Mes — <?php echo e(date('Y')); ?></h6>
                        <button class="rp-btn rp-btn-ghost" style="padding:3px 10px;font-size:0.7rem;" onclick="descargarChart('rp-chartMeses')">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                    <div class="rp-ccard-body">
                        <div class="rp-chart"><canvas id="rp-chartMeses"></canvas></div>
                    </div>
                </div>
                <div class="rp-ccard">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-pie-chart-fill"></i> Estado</h6>
                    </div>
                    <div class="rp-ccard-body">
                        <div class="rp-chart-sm"><canvas id="rp-chartEstado"></canvas></div>
                        <div class="rp-legend">
                            <div class="rp-leg-item"><div class="rp-leg-dot" style="background:#fbbf24"></div>Pendiente</div>
                            <div class="rp-leg-item"><div class="rp-leg-dot" style="background:#ec4899"></div>En Proceso</div>
                            <div class="rp-leg-item"><div class="rp-leg-dot" style="background:#10b981"></div>Concluido</div>
                            <div class="rp-leg-item"><div class="rp-leg-dot" style="background:#8b5cf6"></div>Archivado</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rp-chart-grid-3">
                <div class="rp-ccard">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-pie-chart"></i> Tipos de Trámite</h6>
                    </div>
                    <div class="rp-ccard-body">
                        <div class="rp-chart-sm"><canvas id="rp-chartTipo"></canvas></div>
                        <div class="rp-legend">
                            <div class="rp-leg-item"><div class="rp-leg-dot" style="background:#3b82f6"></div>Por Vías</div>
                            <div class="rp-leg-item"><div class="rp-leg-dot" style="background:#10b981"></div>Dirigido</div>
                        </div>
                    </div>
                </div>
                <div class="rp-ccard" style="grid-column:span 2;">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-calendar-week"></i> Por Día de la Semana</h6>
                    </div>
                    <div class="rp-ccard-body">
                        <div class="rp-chart-sm"><canvas id="rp-chartDias"></canvas></div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="rp-section">
            <div class="rp-section-hdr">
                <div class="rp-section-title"><i class="bi bi-clock-history"></i> Últimos Trámites</div>
                <div class="rp-section-line"></div>
            </div>
            <div class="rp-table-card">
                <div class="rp-table-head">
                    <h3 class="rp-table-title"><i class="bi bi-list-ul"></i> Registros Recientes</h3>
                    <a href="<?php echo e(route('tramites.index')); ?>" class="rp-btn rp-btn-purple" style="padding:5px 14px;font-size:0.72rem;">
                        Ver todos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="rp-table">
                        <thead>
                            <tr>
                                <th>CITE</th>
                                <th>Tipo</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $recientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <a href="<?php echo e(route('tramites.show',$t)); ?>" class="rp-cite">
                                        <?php echo e(Str::limit($t->numero_cite,22)); ?>

                                    </a>
                                </td>
                                <td>
                                    <span class="rp-badge b-<?php echo e($t->tipo ?? 'vias'); ?>">
                                        <?php echo e($t->tipo === 'dirigido' ? 'Dirigido' : 'Vías'); ?>

                                    </span>
                                </td>
                                <td style="color:rgba(255,255,255,0.65); font-size:0.78rem;">
                                    <?php echo e($t->fecha_emision?->format('d/m/Y') ?? 'N/A'); ?>

                                </td>
                                <td>
                                    <span class="rp-badge b-<?php echo e($t->estado); ?>">
                                        <?php echo e(ucfirst(str_replace('_',' ',$t->estado))); ?>

                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" style="text-align:center;padding:2rem;color:rgba(255,255,255,0.3);">
                                    Sin trámites registrados
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>


    
    <div class="rp-panel" id="plana2">

        
        <div class="rp-section">
            <div class="rp-section-hdr">
                <div class="rp-section-title"><i class="bi bi-graph-up"></i> Comparativa Interanual</div>
                <div class="rp-section-line"></div>
            </div>
            <div class="rp-ccard">
                <div class="rp-ccard-head">
                    <h6 class="rp-ccard-title">
                        <i class="bi bi-bar-chart-line"></i>
                        Evolución <?php echo e(date('Y')); ?> vs <?php echo e(date('Y')-1); ?>

                    </h6>
                    <button class="rp-btn rp-btn-ghost" style="padding:3px 10px;font-size:0.7rem;" onclick="descargarChart('rp-chartComparativa')">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
                <div class="rp-ccard-body">
                    <div class="rp-chart-lg"><canvas id="rp-chartComparativa"></canvas></div>
                </div>
            </div>
        </div>

        
        <div class="rp-section">
            <div class="rp-section-hdr">
                <div class="rp-section-title"><i class="bi bi-building"></i> Análisis Institucional</div>
                <div class="rp-section-line"></div>
            </div>
            <div class="rp-chart-grid-2">
                <div class="rp-ccard">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-building-fill"></i> Top 10 Unidades Destinatarias</h6>
                    </div>
                    <div class="rp-ccard-body">
                        <div class="rp-chart-lg"><canvas id="rp-chartUnidades"></canvas></div>
                    </div>
                </div>
                <div class="rp-ccard">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-file-earmark-text"></i> Top 10 Documentos Solicitados</h6>
                    </div>
                    <div class="rp-ccard-body" style="overflow-y:auto; max-height:330px;">
                        <?php $__empty_1 = true; $__currentLoopData = $topDocumentos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc => $cnt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $rk = $loop->iteration;
                            $rc = $rk===1?'gold':($rk===2?'silver':($rk===3?'bronze':''));
                            $pct= round(($cnt/$maxDoc)*100);
                        ?>
                        <div class="rp-rank-item">
                            <div class="rp-rank-num <?php echo e($rc); ?>"><?php echo e($rk); ?></div>
                            <div class="rp-rank-info">
                                <div class="rp-rank-name" title="<?php echo e($doc); ?>"><?php echo e($doc); ?></div>
                                <div class="rp-rank-bar">
                                    <div class="rp-rank-bar-fill" style="width:<?php echo e($pct); ?>%"></div>
                                </div>
                            </div>
                            <div class="rp-rank-count"><?php echo e($cnt); ?></div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div style="text-align:center;padding:2rem;color:rgba(255,255,255,0.3);">Sin datos</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="rp-section">
            <div class="rp-section-hdr">
                <div class="rp-section-title"><i class="bi bi-trophy"></i> Productividad del Equipo</div>
                <div class="rp-section-line"></div>
            </div>
            <div class="rp-chart-grid-2">
                <div class="rp-ccard">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-people-fill"></i> Top 5 Usuarios</h6>
                    </div>
                    <div class="rp-ccard-body">
                        <?php $__empty_1 = true; $__currentLoopData = $porUsuario; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $uname => $cnt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $rk = $loop->iteration;
                            $rc = $rk===1?'gold':($rk===2?'silver':($rk===3?'bronze':''));
                            $pct= round(($cnt/$maxUser)*100);
                            $ini= collect(explode(' ',$uname))->map(fn($w)=>strtoupper(substr($w,0,1)))->take(2)->join('');
                        ?>
                        <div class="rp-user-item">
                            <div class="rp-rank-num <?php echo e($rc); ?>"><?php echo e($rk); ?></div>
                            <div class="rp-user-av"><?php echo e($ini ?: 'U'); ?></div>
                            <div class="rp-rank-info">
                                <div class="rp-rank-name"><?php echo e($uname); ?></div>
                                <div class="rp-rank-bar">
                                    <div class="rp-rank-bar-fill" style="width:<?php echo e($pct); ?>%"></div>
                                </div>
                            </div>
                            <div class="rp-rank-count"><?php echo e($cnt); ?></div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div style="text-align:center;padding:2rem;color:rgba(255,255,255,0.3);">Sin datos</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="rp-ccard">
                    <div class="rp-ccard-head">
                        <h6 class="rp-ccard-title"><i class="bi bi-bar-chart-fill"></i> Actividad por Unidad (Barra)</h6>
                    </div>
                    <div class="rp-ccard-body">
                        <div class="rp-chart-lg"><canvas id="rp-chartUnidades2"></canvas></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="rp-footer">
        <i class="bi bi-info-circle me-1"></i>
        Dashboard generado el <?php echo e(now()->format('d/m/Y H:i')); ?> · <?php echo e(number_format($totalTramites)); ?> registros analizados · GAMEA El Alto
    </div>

</div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Partículas ── */
    const pc = document.getElementById('rpParticles');
    for (let i = 0; i < 28; i++) {
        const p = document.createElement('div');
        p.className = 'rp-particle';
        p.style.left = Math.random() * 100 + '%';
        p.style.animationDelay = (Math.random() * 22) + 's';
        p.style.animationDuration = (Math.random() * 10 + 18) + 's';
        pc.appendChild(p);
    }

    /* ── Animación de entrada ── */
    const obs = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.style.opacity = '1';
                e.target.style.transform = 'translateY(0)';
                obs.unobserve(e.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.rp-kcard,.rp-ccard,.rp-table-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(18px)';
        el.style.transition = 'opacity 0.55s ease, transform 0.55s ease';
        obs.observe(el);
    });

    /* ── Configuración global Chart.js ── */
    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.color = 'rgba(255,255,255,0.75)';

    const tooltip = {
        backgroundColor: 'rgba(10,15,30,0.92)',
        titleColor: '#c4b5fd',
        bodyColor: '#e2e8f0',
        borderColor: 'rgba(124,58,237,0.5)',
        borderWidth: 1,
        cornerRadius: 12,
        padding: 12,
    };

    const gridStyle = { color: 'rgba(255,255,255,0.07)', drawBorder: false };

    /* ── Datos PHP → JS ── */
    const MESES_LABELS  = <?php echo json_encode($mesesLabels, 15, 512) ?>;
    const MESES_DATA    = <?php echo json_encode($mesesData, 15, 512) ?>;
    const DIAS_LABELS   = <?php echo json_encode($diasLabels, 15, 512) ?>;
    const DIAS_DATA     = <?php echo json_encode($diasData, 15, 512) ?>;
    const UNIT_LABELS   = <?php echo json_encode($unidadesLabels, 15, 512) ?>;
    const UNIT_VALUES   = <?php echo json_encode($unidadesValues, 15, 512) ?>;
    const COMP_LABELS   = <?php echo json_encode($comparativaLabels, 15, 512) ?>;
    const COMP_ACTUAL   = <?php echo json_encode($comparativaActual, 15, 512) ?>;
    const COMP_ANT      = <?php echo json_encode($comparativaAnt, 15, 512) ?>;
    const E_PEND = <?php echo e($estPend); ?>;
    const E_PROC = <?php echo e($estProc); ?>;
    const E_CONC = <?php echo e($estConc); ?>;
    const E_ARCH = <?php echo e($estArch); ?>;
    const T_VIAS = <?php echo e($tipoVias); ?>;
    const T_DIR  = <?php echo e($tipoDirig); ?>;

    /* ─────────────────────────────────
       GRÁFICO BARRAS MENSUAL
    ───────────────────────────────── */
    const ctxM = document.getElementById('rp-chartMeses')?.getContext('2d');
    if (ctxM) {
        const grd = ctxM.createLinearGradient(0,0,0,220);
        grd.addColorStop(0, 'rgba(167,139,250,0.95)');
        grd.addColorStop(0.5, 'rgba(236,72,153,0.85)');
        grd.addColorStop(1, 'rgba(236,72,153,0.70)');

        new Chart(ctxM, {
            type: 'bar',
            data: {
                labels: MESES_LABELS,
                datasets: [{
                    label: 'Trámites',
                    data: MESES_DATA,
                    backgroundColor: grd,
                    borderColor: 'rgba(255,255,255,0.2)',
                    borderWidth: 1.5,
                    borderRadius: 10,
                    borderSkipped: false,
                    barThickness: 34,
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend:{display:false}, tooltip },
                scales: {
                    y: { beginAtZero:true, ticks:{stepSize:1,font:{size:10}}, grid:gridStyle },
                    x: { grid:{display:false,drawBorder:false}, ticks:{font:{size:10}} }
                }
            }
        });
    }

    /* ─────────────────────────────────
       DOUGHNUT ESTADO
    ───────────────────────────────── */
    const ctxE = document.getElementById('rp-chartEstado')?.getContext('2d');
    if (ctxE) {
        new Chart(ctxE, {
            type: 'doughnut',
            data: {
                labels: ['Pendiente','En Proceso','Concluido','Archivado'],
                datasets: [{
                    data: [E_PEND, E_PROC, E_CONC, E_ARCH],
                    backgroundColor: ['#fbbf24','#ec4899','#10b981','#8b5cf6'],
                    borderColor: 'rgba(255,255,255,0.15)',
                    borderWidth: 3, hoverOffset: 12
                }]
            },
            options: {
                responsive:true, maintainAspectRatio:false, cutout:'72%',
                plugins: {
                    legend:{display:false},
                    tooltip:{
                        ...tooltip,
                        callbacks:{
                            label: ctx => {
                                const tot = E_PEND+E_PROC+E_CONC+E_ARCH;
                                const pct = tot > 0 ? ((ctx.parsed/tot)*100).toFixed(1) : 0;
                                return `${ctx.label}: ${ctx.parsed} (${pct}%)`;
                            }
                        }
                    }
                }
            },
            plugins: [{
                id: 'center',
                afterDraw(chart) {
                    const {ctx,chartArea:{left,top,right,bottom}} = chart;
                    const cx=(left+right)/2, cy=(top+bottom)/2;
                    const tot = E_PEND+E_PROC+E_CONC+E_ARCH;
                    ctx.save();
                    ctx.textAlign='center'; ctx.textBaseline='middle';
                    ctx.font='bold 22px Inter'; ctx.fillStyle='white';
                    ctx.fillText(tot, cx, cy-6);
                    ctx.font='10px Inter'; ctx.fillStyle='rgba(255,255,255,0.5)';
                    ctx.fillText('Total', cx, cy+12);
                    ctx.restore();
                }
            }]
        });
    }

    /* ─────────────────────────────────
       DOUGHNUT TIPO
    ───────────────────────────────── */
    const ctxT = document.getElementById('rp-chartTipo')?.getContext('2d');
    if (ctxT) {
        new Chart(ctxT, {
            type: 'doughnut',
            data: {
                labels: ['Por Vías','Dirigido'],
                datasets: [{
                    data: [T_VIAS, T_DIR],
                    backgroundColor: ['#3b82f6','#10b981'],
                    borderColor: 'rgba(255,255,255,0.15)',
                    borderWidth: 3, hoverOffset: 12
                }]
            },
            options: {
                responsive:true, maintainAspectRatio:false, cutout:'72%',
                plugins: { legend:{display:false}, tooltip }
            }
        });
    }

    /* ─────────────────────────────────
       BARRAS DÍAS SEMANA
    ───────────────────────────────── */
    const ctxD = document.getElementById('rp-chartDias')?.getContext('2d');
    if (ctxD) {
        const grdD = ctxD.createLinearGradient(0,0,0,180);
        grdD.addColorStop(0, 'rgba(6,182,212,0.9)');
        grdD.addColorStop(1, 'rgba(59,130,246,0.7)');
        new Chart(ctxD, {
            type: 'bar',
            data: {
                labels: DIAS_LABELS,
                datasets: [{ label:'Trámites', data:DIAS_DATA, backgroundColor:grdD,
                    borderRadius:9, borderSkipped:false, borderColor:'rgba(255,255,255,0.15)', borderWidth:1.5 }]
            },
            options: {
                responsive:true, maintainAspectRatio:false,
                plugins:{ legend:{display:false}, tooltip },
                scales:{
                    y:{ beginAtZero:true, ticks:{font:{size:10}}, grid:gridStyle },
                    x:{ grid:{display:false}, ticks:{font:{size:11,weight:'600'}} }
                }
            }
        });
    }

    /* ─────────────────────────────────
       COMPARATIVA ANUAL (Plana 2)
    ───────────────────────────────── */
    const ctxC = document.getElementById('rp-chartComparativa')?.getContext('2d');
    if (ctxC) {
        new Chart(ctxC, {
            type: 'line',
            data: {
                labels: COMP_LABELS,
                datasets: [
                    {
                        label: 'Año <?php echo e(date("Y")); ?>',
                        data: COMP_ACTUAL,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.15)',
                        borderWidth: 3, tension: 0.4, fill:true,
                        pointBackgroundColor:'#10b981', pointBorderColor:'#fff',
                        pointBorderWidth:2, pointRadius:5, pointHoverRadius:8
                    },
                    {
                        label: 'Año <?php echo e(date("Y")-1); ?>',
                        data: COMP_ANT,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245,158,11,0.10)',
                        borderWidth: 3, tension: 0.4, fill:true,
                        borderDash:[6,4],
                        pointBackgroundColor:'#f59e0b', pointBorderColor:'#fff',
                        pointBorderWidth:2, pointRadius:5, pointHoverRadius:8
                    }
                ]
            },
            options: {
                responsive:true, maintainAspectRatio:false,
                plugins:{
                    legend:{ labels:{ color:'rgba(255,255,255,0.85)', font:{size:12,weight:'600'}, usePointStyle:true, padding:20 } },
                    tooltip
                },
                scales:{
                    y:{ beginAtZero:true, ticks:{font:{size:10}}, grid:gridStyle },
                    x:{ grid:{display:false}, ticks:{font:{size:10,weight:'600'}} }
                }
            }
        });
    }

    /* ─────────────────────────────────
       BARRAS HORIZONTALES UNIDADES
    ───────────────────────────────── */
    const GRAD_COLORS = [
        'rgba(168,85,247,0.9)','rgba(236,72,153,0.9)','rgba(59,130,246,0.9)',
        'rgba(16,185,129,0.9)','rgba(245,158,11,0.9)','rgba(6,182,212,0.9)',
        'rgba(139,92,246,0.9)','rgba(239,68,68,0.9)','rgba(34,197,94,0.9)','rgba(251,146,60,0.9)'
    ];

    ['rp-chartUnidades','rp-chartUnidades2'].forEach(id => {
        const ctxU = document.getElementById(id)?.getContext('2d');
        if (!ctxU) return;
        new Chart(ctxU, {
            type: 'bar',
            data: {
                labels: UNIT_LABELS,
                datasets: [{
                    label: 'Trámites',
                    data: UNIT_VALUES,
                    backgroundColor: GRAD_COLORS,
                    borderColor: 'rgba(255,255,255,0.2)',
                    borderWidth: 1.5,
                    borderRadius: 9,
                    borderSkipped: false,
                    barThickness: 26
                }]
            },
            options: {
                indexAxis: 'y',
                responsive:true, maintainAspectRatio:false,
                plugins:{ legend:{display:false}, tooltip },
                scales:{
                    x:{ beginAtZero:true, ticks:{font:{size:10}}, grid:gridStyle },
                    y:{ grid:{display:false}, ticks:{font:{size:9,weight:'600'}} }
                }
            }
        });
    });

    /* ─────────────────────────────────
       DESCARGA DE GRÁFICO
    ───────────────────────────────── */
    window.descargarChart = function(id) {
        const c = document.getElementById(id);
        if (c) {
            const a = document.createElement('a');
            a.href = c.toDataURL('image/png');
            a.download = id + '.png';
            a.click();
        }
    };
});

/* ── Switch de tabs ── */
window.switchTab = function(panelId, btn) {
    document.querySelectorAll('.rp-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.rp-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(panelId).classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
};
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/tramites/reportes.blade.php ENDPATH**/ ?>