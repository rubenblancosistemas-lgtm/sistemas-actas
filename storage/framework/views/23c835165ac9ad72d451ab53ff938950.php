

<?php $__env->startSection('title', 'Registro de Contratos — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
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

.cr-root {
    min-height: 100vh;
    padding: 0 0 3rem 0;
    position: relative;
    overflow-x: hidden;
}

.cr-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/CONTRATOS.png')); ?>");
    background-size: cover;
    background-position: center 20%;
    background-repeat: no-repeat;
    opacity: 0.08;
    z-index: 0;
    pointer-events: none;
    filter: saturate(0.7) brightness(0.9);
}

.cr-root > * { position: relative; z-index: 1; }

.cr-hero {
    position: relative;
    border-radius: 0 0 var(--r-xl) var(--r-xl);
    overflow: hidden;
    min-height: 240px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 2rem;
}

.cr-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    animation: heroZoom 20s ease-in-out infinite alternate;
}

@keyframes heroZoom {
    0%   { transform: scale(1) translateX(0); }
    100% { transform: scale(1.15) translateX(-20px); }
}

.cr-hero:hover .cr-hero-img { transform: scale(1.0); }

.cr-hero-ov1 {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        120deg,
        rgba(15,109,153,0.82) 0%,
        rgba(25,65,131,0.55) 45%,
        rgba(59,130,246,.18) 75%,
        rgba(251,191,36,.12) 100%
    );
    z-index: 1;
}

.cr-hero-ov2 {
    position: absolute;
    inset: 0;
    background: linear-gradient(270deg, rgba(245,158,11,0.25) 0%, transparent 45%);
    z-index: 2;
}

.cr-hero-tex {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='16' cy='16' r='1.2' fill='%23ffffff' fill-opacity='0.03'/%3E%3C/svg%3E");
    z-index: 3;
    pointer-events: none;
}

.cr-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    z-index: 4;
    pointer-events: none;
}

.cr-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 3;
}

.cr-orb-1 { width:240px; height:240px; border: 1.5px solid rgba(245,158,11,0.20); top:-90px; right:190px; }
.cr-orb-2 { width:380px; height:380px; border: 1px solid rgba(255,255,255,0.08); top:-170px; right:90px; }
.cr-orb-3 { width:100px; height:100px; background: rgba(245,158,11,0.08); backdrop-filter:blur(2px); bottom:32px; right:15%; }

.cr-hero-inner {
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

.cr-hero-left { display:flex; align-items:center; gap:1.2rem; }

.cr-hero-icon {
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

.cr-hero-icon:hover { transform: scale(1.08) rotate(-5deg); }

.cr-hero-text { display:flex; flex-direction:column; gap:5px; }

.cr-hero-eyebrow {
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

.cr-hero-title {
    font-size: 2rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 3px 20px rgba(0,0,0,0.45);
    margin: 0;
}

.cr-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--gold-200), var(--gold-300));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.cr-hero-sub {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.65);
    display: flex;
    align-items: center;
    gap:7px;
    margin-top:3px;
}

.cr-hero-sub i { color: var(--gold-300); }

.cr-hero-kpis { display:flex; gap:10px; align-items:flex-end; }

.cr-kpi {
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

.cr-kpi:hover {
    background: rgba(255,255,255,0.20);
    transform: translateY(-2px);
}

.cr-kpi-val {
    font-size: 1.45rem;
    font-weight: 900;
    color: white;
    line-height: 1;
}

.cr-kpi-lbl {
    font-size: 0.62rem;
    font-weight: 700;
    color: rgba(255,255,255,0.60);
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-top: 3px;
}

.cr-hero-actions { display:flex; flex-direction:column; align-items:flex-end; gap:10px; }

.cr-btn {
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

.cr-btn-gold {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-400));
    color: var(--navy-900);
    box-shadow: 0 5px 20px rgba(245,158,11,0.38);
}

.cr-btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 32px rgba(245,158,11,0.52);
    color: var(--navy-950);
}

.cr-btn-ghost {
    background: rgba(255,255,255,0.14);
    color: white;
    border: 1.8px solid rgba(255,255,255,0.28);
    backdrop-filter: blur(10px);
}

.cr-btn-ghost:hover {
    background: rgba(255,255,255,0.25);
    color: white;
    border-color: rgba(255,255,255,0.45);
}

.cr-btn-row { display:flex; gap:10px; }

.cr-section { padding: 0 1.5rem; margin-bottom: 1.5rem; }

.cr-filter-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    border: 1px solid rgba(203,213,225,0.75);
    box-shadow: var(--sh);
    overflow: hidden;
}

.cr-filter-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    background: linear-gradient(90deg, rgba(240,244,255,0.98) 0%, rgba(248,250,252,0.92) 100%);
    border-bottom: 1px solid var(--slate-100);
    flex-wrap: wrap;
    gap: 1rem;
}

.cr-filter-title {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--slate-900);
    display: flex;
    align-items: center;
    gap:8px;
    margin: 0;
}

.cr-filter-title i { color: var(--navy-500); }

.cr-pills { display:flex; gap:8px; flex-wrap:wrap; }

.cr-pill {
    display: inline-flex;
    align-items: center;
    gap:7px;
    padding: 0.5rem 1.1rem;
    border-radius: 30px;
    font-size: 0.78rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.25s var(--ease);
    cursor: pointer;
    border: 2px solid var(--slate-200);
    background: var(--slate-50);
    color: var(--slate-500);
    white-space: nowrap;
}

.cr-pill:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 16px rgba(0,0,0,0.10);
    border-color: var(--slate-300);
    color: var(--slate-700);
}

.cr-pill.p-all.active    { background: linear-gradient(135deg,var(--navy-500),var(--navy-600)); color:white; border-color:var(--navy-500); box-shadow:0 5px 18px rgba(37,99,235,0.35); }
.cr-pill.p-obras.active  { background: linear-gradient(135deg,#dc2626,#b91c1c); color:white; border-color:#dc2626; box-shadow:0 5px 18px rgba(220,38,38,0.32); }
.cr-pill.p-ss.active     { background: linear-gradient(135deg,var(--c-teal),#0e7490); color:white; border-color:var(--c-teal); box-shadow:0 5px 18px rgba(8,145,178,0.32); }
.cr-pill.p-bienes.active { background: linear-gradient(135deg,#16a34a,#15803d); color:white; border-color:#16a34a; box-shadow:0 5px 18px rgba(22,163,74,0.32); }
.cr-pill.p-modif.active  { background: linear-gradient(135deg,var(--gold-400),var(--gold-500)); color:white; border-color:var(--gold-400); box-shadow:0 5px 18px rgba(217,119,6,0.32); }

.cr-pill.p-obras  { border-left: 4px solid #dc2626; }
.cr-pill.p-ss     { border-left: 4px solid var(--c-teal); }
.cr-pill.p-bienes { border-left: 4px solid #16a34a; }
.cr-pill.p-modif  { border-left: 4px solid var(--gold-400); }

.cr-pill-badge {
    min-width: 22px;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 800;
    background: rgba(100,116,139,0.14);
    color: inherit;
    text-align: center;
}

.cr-pill.active .cr-pill-badge { background: rgba(255,255,255,0.25); }

.cr-search-wrap { position: relative; min-width: 340px; }

.cr-search-fields {
    display: flex;
    background: var(--slate-50);
    border: 2px solid var(--slate-200);
    border-radius: 30px;
    overflow: hidden;
    transition: all 0.25s;
    align-items: center;
}

.cr-search-fields:focus-within {
    border-color: var(--navy-500);
    background: white;
    box-shadow: 0 0 0 4px rgba(37,99,235,0.14), 0 5px 18px rgba(0,0,0,0.08);
}

.cr-search-icon-left {
    padding: 0 0 0 14px;
    color: var(--slate-400);
    font-size: 0.95rem;
    flex-shrink: 0;
    pointer-events: none;
}

.cr-search-input {
    flex: 1;
    padding: 0.72rem 0.6rem 0.72rem 0.5rem;
    border: none;
    background: transparent;
    font-size: 0.88rem;
    font-family: 'Inter', sans-serif;
    color: var(--slate-900);
    outline: none;
    min-width: 0;
}

.cr-search-input::placeholder { color: var(--slate-400); }

.cr-search-sep {
    width: 1px;
    height: 22px;
    background: var(--slate-200);
    flex-shrink: 0;
}

.cr-search-select {
    padding: 0 12px;
    border: none;
    background: transparent;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--navy-600);
    outline: none;
    cursor: pointer;
    white-space: nowrap;
    font-family: 'Inter', sans-serif;
}

.cr-search-spin {
    padding: 0 8px;
    display: none;
    align-items: center;
}

.cr-search-spin.show { display: flex; }

.cr-search-btn {
    margin: 4px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    font-size: 0.85rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.22s;
    box-shadow: 0 4px 12px rgba(37,99,235,0.32);
    flex-shrink: 0;
}

.cr-search-btn:hover {
    transform: scale(1.12);
    box-shadow: 0 6px 18px rgba(37,99,235,0.45);
}

.cr-search-clear {
    padding: 0 8px;
    background: none;
    border: none;
    color: var(--slate-400);
    cursor: pointer;
    font-size: 0.85rem;
    display: none;
    align-items: center;
    transition: color 0.18s;
}

.cr-search-clear.show { display: flex; }
.cr-search-clear:hover { color: var(--c-red); }

.cr-search-drop {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    right: 0;
    background: white;
    border-radius: var(--r-lg);
    box-shadow: 0 12px 48px rgba(0,0,0,0.16);
    max-height: 420px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    border: 1px solid var(--slate-100);
}

.cr-search-drop.show { display: block; animation: dropIn 0.22s var(--ease); }

@keyframes dropIn {
    from { opacity:0; transform: translateY(-8px); }
    to   { opacity:1; transform: translateY(0); }
}

.cr-drop-header {
    padding: 0.65rem 1.2rem;
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--slate-400);
    background: var(--slate-50);
    border-bottom: 1px solid var(--slate-100);
    display: flex;
    align-items: center;
    gap: 6px;
}

.cr-drop-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 0.9rem 1.2rem;
    border-bottom: 1px solid var(--slate-100);
    cursor: pointer;
    transition: background 0.15s;
}

.cr-drop-item:last-child { border-bottom: none; }

.cr-drop-item:hover { background: rgba(240,244,255,0.90); }

.cr-drop-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(37,99,235,0.10);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--navy-500);
    font-size: 0.95rem;
    flex-shrink: 0;
}

.cr-drop-body { flex: 1; min-width: 0; }
.cr-drop-title { font-size: 0.87rem; font-weight: 700; color: var(--slate-900); margin: 0; }
.cr-drop-sub   { font-size: 0.73rem; color: var(--slate-500); margin-top: 3px; display: flex; gap: 8px; flex-wrap: wrap; }

.cr-drop-field {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 0.68rem;
    font-weight: 700;
}

.cr-drop-field.f-num    { background: rgba(37,99,235,0.08);  color: var(--navy-600); }
.cr-drop-field.f-cod    { background: rgba(100,116,139,0.10); color: var(--slate-600); }
.cr-drop-field.f-emp    { background: rgba(22,163,74,0.08);  color: #15803d; }

.cr-drop-match-type {
    font-size: 0.65rem;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    flex-shrink: 0;
}

.cr-drop-match-type.m-num { background: rgba(37,99,235,0.12); color: var(--navy-600); }
.cr-drop-match-type.m-cod { background: rgba(100,116,139,0.12); color: var(--slate-600); }
.cr-drop-match-type.m-emp { background: rgba(22,163,74,0.12); color: #15803d; }

.cr-drop-empty {
    padding: 2.5rem;
    text-align: center;
    color: var(--slate-400);
}

.cr-drop-empty i { font-size: 2.2rem; display: block; margin-bottom: 0.5rem; opacity: 0.35; }
.cr-drop-empty p { font-size: 0.85rem; margin: 0; }

.cr-table-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    border: 1px solid rgba(203,213,225,0.70);
    box-shadow: var(--sh);
    overflow: hidden;
}

.cr-table-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    background: linear-gradient(90deg, rgba(240,244,255,0.98) 0%, white 100%);
    border-bottom: 1px solid var(--slate-100);
}

.cr-table-head h3 {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.cr-table-head h3 i { color: var(--navy-500); }

.cr-live {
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

.cr-live::before {
    content: '';
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: var(--c-green);
    animation: blink 2s ease infinite;
}

@keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.30;} }

.cr-table { width: 100%; border-collapse: collapse; }

.cr-table thead th {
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

.cr-table thead th.sort { cursor: pointer; user-select: none; }
.cr-table thead th.sort:hover { color: var(--navy-500); }
.cr-table thead th.sort i { font-size: 0.65rem; opacity: 0.40; margin-left: 4px; }

.cr-table tbody tr {
    border-bottom: 1px solid rgba(203,213,225,0.35);
    transition: background 0.18s;
}

.cr-table tbody tr:hover { background: rgba(240,244,255,0.60); }
.cr-table tbody tr:last-child { border-bottom: none; }

.cr-table tbody td {
    padding: 1rem 1.25rem;
    font-size: 0.88rem;
    color: var(--slate-700);
    vertical-align: middle;
}

.cr-num {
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

.cr-code {
    font-family: monospace;
    font-size: 0.78rem;
    color: var(--slate-400);
    background: var(--slate-50);
    border: 1px solid var(--slate-200);
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-block;
}

.cr-empresa     { font-weight: 600; color: var(--slate-900); font-size: 0.86rem; }
.cr-empresa-sub { font-size: 0.72rem; color: var(--slate-400); margin-top: 2px; display: block; }
.cr-objeto      { font-size: 0.82rem; color: var(--slate-600); max-width: 240px; }
.cr-monto       { font-weight: 800; color: var(--c-green); font-family: monospace; font-size: 0.87rem; }

.cr-tipo {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 700;
    white-space: nowrap;
}

.cr-tipo.t-obras   { background:rgba(220,38,38,0.10);   color:#b91c1c;  border:1px solid rgba(220,38,38,0.25); }
.cr-tipo.t-ss      { background:rgba(8,145,178,0.10);   color:#0e7490;  border:1px solid rgba(8,145,178,0.25); }
.cr-tipo.t-bienes  { background:rgba(22,163,74,0.10);   color:#15803d;  border:1px solid rgba(22,163,74,0.25); }
.cr-tipo.t-modif   { background:rgba(217,119,6,0.10);   color:#b45309;  border:1px solid rgba(217,119,6,0.25); }
.cr-tipo.t-default { background:rgba(100,116,139,0.10); color:#475569;  border:1px solid rgba(100,116,139,0.25); }

.cr-acts { display: flex; gap: 7px; align-items: center; }

.cr-act {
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

.cr-act.edit  { background:rgba(245,158,11,0.10); color:var(--gold-400); border:1px solid rgba(245,158,11,0.25); }
.cr-act.view  { background:rgba(37,99,235,0.10);  color:var(--navy-500); border:1px solid rgba(37,99,235,0.25); }
.cr-act.del   { background:rgba(220,38,38,0.09);  color:#dc2626;         border:1px solid rgba(220,38,38,0.22); }
.cr-act.print { background:rgba(22,163,74,0.09);  color:#16a34a;         border:1px solid rgba(22,163,74,0.22); }

.cr-act:hover { transform: translateY(-2px); color: white; }
.cr-act.edit:hover  { background:var(--gold-400);  box-shadow:0 5px 16px rgba(217,119,6,0.38); }
.cr-act.view:hover  { background:var(--navy-500);  box-shadow:0 5px 16px rgba(37,99,235,0.38); }
.cr-act.del:hover   { background:#dc2626;           box-shadow:0 5px 16px rgba(220,38,38,0.38); }
.cr-act.print:hover { background:#16a34a;           box-shadow:0 5px 16px rgba(22,163,74,0.38); }

.cr-act-sep { width: 1.5px; height: 18px; background: var(--slate-200); }

.cr-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 4.5rem 2.5rem;
    gap: 0.85rem;
    text-align: center;
}

.cr-empty-icon {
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

.cr-empty h4 { font-size: 1.05rem; font-weight: 800; color: var(--slate-700); margin: 0; }
.cr-empty p  { font-size: 0.85rem; color: var(--slate-400); margin: 0; }

.cr-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--slate-100);
    background: rgba(248,250,252,0.85);
    flex-wrap: wrap;
    gap: 0.85rem;
}

.cr-pagination-info { font-size: 0.82rem; color: var(--slate-500); font-weight: 500; }
.cr-pagination-info strong { color: var(--slate-900); }

@media (max-width: 992px) {
    .cr-stats { grid-template-columns: repeat(2,1fr); }
}

@media (max-width: 768px) {
    .cr-hero-inner   { padding: 1.5rem 1.25rem 1.75rem; }
    .cr-hero-title   { font-size: 1.55rem; }
    .cr-hero-kpis    { display: none; }
    .cr-section      { padding: 0 0.75rem; }
    .cr-filter-head  { flex-direction: column; }
    .cr-search-wrap  { min-width: 100%; }
}

body.dark-mode .cr-root::before { opacity: 0.05; filter: saturate(0.5) brightness(0.4); }
body.dark-mode .cr-filter-card,
body.dark-mode .cr-table-card { background: rgba(30,41,59,0.95) !important; }
body.dark-mode .cr-table-head,
body.dark-mode .cr-filter-head { background: rgba(15,23,42,0.95) !important; }
body.dark-mode .cr-search-fields { background: rgba(15,23,42,0.6); border-color: var(--border); }
body.dark-mode .cr-search-input { color: var(--text); }
body.dark-mode .cr-search-fields:focus-within { background: rgba(15,23,42,0.8); border-color: var(--navy-500); }
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>
<?php
    $tipoClass = function($nombre) {
        $n = strtolower($nombre ?? '');
        if (str_contains($n,'obra'))    return 't-obras';
        if (str_contains($n,'ss') || str_contains($n,'servicio')) return 't-ss';
        if (str_contains($n,'bien'))    return 't-bienes';
        if (str_contains($n,'modif'))   return 't-modif';
        return 't-default';
    };

    $tipoIcon = function($nombre) {
        $n = strtolower($nombre ?? '');
        if (str_contains($n,'obra'))    return 'bi-hammer';
        if (str_contains($n,'ss') || str_contains($n,'servicio')) return 'bi-briefcase-fill';
        if (str_contains($n,'bien'))    return 'bi-box-seam-fill';
        if (str_contains($n,'modif'))   return 'bi-pencil-fill';
        return 'bi-tag-fill';
    };

    $obrasCount = \App\Models\Registro::where('tipo_contrato_id',1)->count();
    $ssGralCount= \App\Models\Registro::where('tipo_contrato_id',2)->count();
    $bienesCount= \App\Models\Registro::where('tipo_contrato_id',3)->count();
    $modifCount = \App\Models\Registro::where('tipo_contrato_id',4)->count();
?>

<div class="cr-root">

    <div class="cr-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/CONTRATOS.png')); ?>" alt="Sistema de Contratos GAMEA" class="cr-hero-img" onerror="this.style.display='none'">
        <div class="cr-hero-ov1"></div>
        <div class="cr-hero-ov2"></div>
        <div class="cr-hero-tex"></div>

        <div class="cr-orb cr-orb-1"></div>
        <div class="cr-orb cr-orb-2"></div>
        <div class="cr-orb cr-orb-3"></div>

        <svg class="cr-hero-arc" viewBox="0 0 1440 44" preserveAspectRatio="none" height="44">
            <path fill="#f0f4ff" d="M0,22 C360,46 1080,46 1440,22 L1440,44 L0,44 Z"/>
        </svg>

        <div class="cr-hero-inner">
            <div class="cr-hero-left">
                <div class="cr-hero-icon">⚖️</div>
                <div class="cr-hero-text">
                    <div class="cr-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Archivo Central · <?php echo e(date('Y')); ?>

                    </div>
                    <h2 class="cr-hero-title">
                        Registro de <em>Contratos</em>
                    </h2>
                    <div class="cr-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        Gestión legal centralizada — Unidad de Archivo Central
                    </div>
                </div>
            </div>

            <div class="cr-hero-kpis">
                <div class="cr-kpi">
                    <span class="cr-kpi-val"><?php echo e($stats['total']); ?></span>
                    <span class="cr-kpi-lbl">Contratos</span>
                </div>
                <div class="cr-kpi">
                    <span class="cr-kpi-val"><?php echo e($stats['actas']); ?></span>
                    <span class="cr-kpi-lbl">Actas</span>
                </div>
                <div class="cr-kpi">
                    <span class="cr-kpi-val">Bs.<?php echo e(number_format($stats['monto']/1000,0)); ?>K</span>
                    <span class="cr-kpi-lbl">Monto</span>
                </div>
            </div>

            <div class="cr-hero-actions">
                <a href="<?php echo e(route('registros.create')); ?>" class="cr-btn cr-btn-gold">
                    <i class="bi bi-plus-circle-fill"></i>
                    Nuevo Contrato
                </a>
                <div class="cr-btn-row">
                    <button class="cr-btn cr-btn-ghost" onclick="exportarLista()" title="Exportar">
                        <i class="bi bi-download"></i> Exportar
                    </button>
                    <button class="cr-btn cr-btn-ghost" onclick="imprimirPagina()" title="Imprimir">
                        <i class="bi bi-printer"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="cr-section">
        <div class="cr-filter-card">
            <div class="cr-filter-head">
                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    <h6 class="cr-filter-title">
                        <i class="bi bi-funnel-fill"></i>
                        Filtrar por Tipo
                    </h6>
                    <div class="cr-pills">
                        <a href="<?php echo e(route('registros.index')); ?>" class="cr-pill p-all <?php echo e(!request('tipo') ? 'active' : ''); ?>">
                            <i class="bi bi-grid-3x3-gap-fill"></i> Todos
                            <span class="cr-pill-badge"><?php echo e($stats['total']); ?></span>
                        </a>
                        <a href="<?php echo e(route('registros.index', ['tipo'=>1])); ?>" class="cr-pill p-obras <?php echo e(request('tipo')==1 ? 'active' : ''); ?>">
                            <i class="bi bi-hammer"></i> Obras
                            <span class="cr-pill-badge"><?php echo e($obrasCount); ?></span>
                        </a>
                        <a href="<?php echo e(route('registros.index', ['tipo'=>2])); ?>" class="cr-pill p-ss <?php echo e(request('tipo')==2 ? 'active' : ''); ?>">
                            <i class="bi bi-briefcase-fill"></i> SS. Grales
                            <span class="cr-pill-badge"><?php echo e($ssGralCount); ?></span>
                        </a>
                        <a href="<?php echo e(route('registros.index', ['tipo'=>3])); ?>" class="cr-pill p-bienes <?php echo e(request('tipo')==3 ? 'active' : ''); ?>">
                            <i class="bi bi-box-seam-fill"></i> Bienes
                            <span class="cr-pill-badge"><?php echo e($bienesCount); ?></span>
                        </a>
                        <a href="<?php echo e(route('registros.index', ['tipo'=>4])); ?>" class="cr-pill p-modif <?php echo e(request('tipo')==4 ? 'active' : ''); ?>">
                            <i class="bi bi-pencil-fill"></i> Modificatorios
                            <span class="cr-pill-badge"><?php echo e($modifCount); ?></span>
                        </a>
                    </div>
                </div>

                <div class="cr-search-wrap" id="searchWrap">
                    <div class="cr-search-fields">
                        <span class="cr-search-icon-left"><i class="bi bi-search"></i></span>
                        <input
                            type="text"
                            id="searchInput"
                            class="cr-search-input"
                            placeholder="Buscar por nº contrato, código o empresa…"
                            value="<?php echo e(request('search')); ?>"
                            autocomplete="off"
                        >
                        <button class="cr-search-clear" id="searchClear" title="Limpiar">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        <div class="cr-search-sep"></div>
                        <select class="cr-search-select" id="searchField" title="Campo de búsqueda">
                            <option value="all">Todos</option>
                            <option value="numero">Nº Contrato</option>
                            <option value="codigo">Código ID</option>
                            <option value="empresa">Empresa</option>
                        </select>
                        <div class="cr-search-spin" id="searchSpin">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        </div>
                        <button class="cr-search-btn" id="searchBtn" onclick="realizarBusqueda()" title="Buscar">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <div class="cr-search-drop" id="searchDrop"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="cr-section">
        <div class="cr-table-card">
            <div class="cr-table-head">
                <h3>
                    <i class="bi bi-list-ul"></i>
                    Contratos Registrados
                    <div class="cr-live">Sistema activo</div>
                </h3>
                <div style="display:flex; gap:8px; align-items:center;">
                    <span style="font-size:0.82rem; color:var(--slate-400);">
                        <?php echo e($registros->total() ?? $registros->count()); ?> registros
                    </span>
                    <button class="cr-act print" onclick="imprimirPagina()" title="Imprimir tabla">
                        <i class="bi bi-printer"></i>
                    </button>
                    <button class="cr-act view" onclick="exportarLista()" title="Exportar">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </button>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="cr-table" id="contratosTable">
                    <thead>
                        <tr>
                            <th class="sort" onclick="sortTable(0)">Nº Contrato <i class="bi bi-chevron-expand"></i></th>
                            <th>Código ID</th>
                            <th class="sort" onclick="sortTable(2)">Empresa <i class="bi bi-chevron-expand"></i></th>
                            <th>Objeto / Proyecto</th>
                            <th style="text-align:right;" class="sort" onclick="sortTable(4)">Monto (Bs.) <i class="bi bi-chevron-expand"></i></th>
                            <th>Tipo</th>
                            <th style="text-align:center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $nombre = $r->tipoContrato->nombre ?? '';
                            $tClass = $tipoClass($nombre);
                            $tIcon  = $tipoIcon($nombre);
                        ?>
                        <tr>
                            <td><span class="cr-num"><?php echo e($r->numero_contrato); ?></span></td>
                            <td><span class="cr-code"><?php echo e($r->codigo_identificacion); ?></span></td>
                            <td><div class="cr-empresa"><?php echo e(Str::limit($r->empresa->nombre ?? '—', 28)); ?></div></td>
                            <td><span class="cr-objeto"><?php echo e(Str::limit($r->objeto_proyecto, 52)); ?></span></td>
                            <td style="text-align:right;"><span class="cr-monto"><?php echo e(number_format($r->monto,2,',','.')); ?></span></td>
                            <td><span class="cr-tipo <?php echo e($tClass); ?>"><i class="bi <?php echo e($tIcon); ?>"></i> <?php echo e($nombre ?: '—'); ?></span></td>
                            <td>
                                <div class="cr-acts" style="justify-content:center;">
                                    <a href="<?php echo e(route('registros.show', $r)); ?>" class="cr-act view" title="Ver detalles"><i class="bi bi-eye"></i></a>
                                    <a href="<?php echo e(route('registros.edit', $r)); ?>" class="cr-act edit" title="Editar"><i class="bi bi-pencil"></i></a>
                                    <div class="cr-act-sep"></div>
                                    <button
                                        type="button"
                                        class="cr-act del"
                                        title="Eliminar"
                                        onclick="confirmarEliminar(<?php echo e($r->id); ?>, '<?php echo e(addslashes($r->numero_contrato)); ?>', '<?php echo e(addslashes($r->empresa->nombre ?? '')); ?>')"
                                    ><i class="bi bi-trash3"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7">
                                <div class="cr-empty">
                                    <div class="cr-empty-icon"><i class="bi bi-file-earmark-x"></i></div>
                                    <h4>Sin contratos registrados</h4>
                                    <p>Agrega el primer contrato para comenzar</p>
                                    <a href="<?php echo e(route('registros.create')); ?>" class="cr-btn cr-btn-gold" style="margin-top:0.75rem;">
                                        <i class="bi bi-plus-circle-fill"></i> Agregar contrato
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="cr-pagination">
                <div class="cr-pagination-info">
                    Mostrando <strong><?php echo e($registros->firstItem() ?? 1); ?></strong> — <strong><?php echo e($registros->lastItem() ?? $registros->count()); ?></strong> de <strong><?php echo e($registros->total() ?? $registros->count()); ?></strong> contratos
                </div>
                <div><?php echo e($registros->links()); ?></div>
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
(function () {
    const searchInput = document.getElementById('searchInput');
    const searchDrop  = document.getElementById('searchDrop');
    const searchSpin  = document.getElementById('searchSpin');
    const searchClear = document.getElementById('searchClear');
    const searchField = document.getElementById('searchField');

    let searchTimer = null;

    function updateClearBtn() {
        if (searchInput.value.trim().length > 0) {
            searchClear.classList.add('show');
        } else {
            searchClear.classList.remove('show');
        }
    }

    searchInput.addEventListener('input', function () {
        updateClearBtn();
        const q = this.value.trim();
        clearTimeout(searchTimer);
        if (q.length < 2) {
            searchDrop.classList.remove('show');
            return;
        }
        searchSpin.classList.add('show');
        searchTimer = setTimeout(function () {
            buscarAjax(q, searchField.value);
        }, 300);
    });

    searchField.addEventListener('change', function () {
        const q = searchInput.value.trim();
        if (q.length >= 2) {
            searchSpin.classList.add('show');
            buscarAjax(q, this.value);
        }
    });

    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            realizarBusqueda();
        }
        if (e.key === 'Escape') {
            searchDrop.classList.remove('show');
        }
    });

    searchClear.addEventListener('click', function () {
        searchInput.value = '';
        searchDrop.classList.remove('show');
        searchClear.classList.remove('show');
        searchInput.focus();
        const tipo = new URLSearchParams(window.location.search).get('tipo') || '';
        window.location.href = '/registros' + (tipo ? '?tipo=' + tipo : '');
    });

    document.addEventListener('click', function (e) {
        const wrap = document.getElementById('searchWrap');
        if (wrap && !wrap.contains(e.target)) {
            searchDrop.classList.remove('show');
        }
    });

    updateClearBtn();

    window.buscarAjax = function (q, campo) {
        campo = campo || 'all';
        const tipo = new URLSearchParams(window.location.search).get('tipo') || '';
        const url  = '/registros/buscar-ajax?query=' + encodeURIComponent(q) + '&campo=' + encodeURIComponent(campo) + '&tipo=' + tipo;

        fetch(url, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            searchSpin.classList.remove('show');
            renderDrop(data, q, campo);
        })
        .catch(function () {
            searchSpin.classList.remove('show');
            searchDrop.classList.remove('show');
        });
    };

    window.renderDrop = function (items, q, campo) {
        if (!items || !items.length) {
            var campoLabel = { all: 'ningún campo', numero: 'Nº Contrato', codigo: 'Código ID', empresa: 'Empresa' };
            searchDrop.innerHTML =
                '<div class="cr-drop-empty">' +
                    '<i class="bi bi-inbox"></i>' +
                    '<p>Sin resultados para <strong>"' + escapeHtml(q) + '"</strong>' +
                    (campo !== 'all' ? ' en ' + campoLabel[campo] : '') + '</p>' +
                '</div>';
            searchDrop.classList.add('show');
            return;
        }

        var fieldLabels = { numero: 'Nº Contrato', codigo: 'Código', empresa: 'Empresa' };
        var fieldClasses = { numero: 'm-num', codigo: 'm-cod', empresa: 'm-emp' };

        var headerHtml =
            '<div class="cr-drop-header">' +
                '<i class="bi bi-list-check"></i> ' +
                items.length + ' resultado' + (items.length !== 1 ? 's' : '') +
                (campo !== 'all' ? ' — buscado en ' + (fieldLabels[campo] || campo) : '') +
            '</div>';

        var itemsHtml = items.map(function (item) {
            var matchType = item.match_field || 'all';
            var matchLabel = fieldLabels[matchType] || '';
            var matchClass = fieldClasses[matchType] || '';

            return '<div class="cr-drop-item" onclick="irAContrato(' + item.id + ')">' +
                '<div class="cr-drop-icon"><i class="bi bi-file-earmark-text"></i></div>' +
                '<div class="cr-drop-body">' +
                    '<p class="cr-drop-title">' + highlight(item.numero_contrato, q) + '</p>' +
                    '<div class="cr-drop-sub">' +
                        '<span class="cr-drop-field f-cod"><i class="bi bi-hash"></i>' + highlight(item.codigo_identificacion, q) + '</span>' +
                        '<span class="cr-drop-field f-emp"><i class="bi bi-building"></i>' + highlight(item.empresa_nombre, q) + '</span>' +
                    '</div>' +
                '</div>' +
                (matchLabel ? '<span class="cr-drop-match-type ' + matchClass + '">' + matchLabel + '</span>' : '') +
            '</div>';
        }).join('');

        searchDrop.innerHTML = headerHtml + itemsHtml;
        searchDrop.classList.add('show');
    };

    window.irAContrato = function (id) {
        searchDrop.classList.remove('show');
        window.location.href = '/registros/' + id;
    };

    window.realizarBusqueda = function () {
        var q = searchInput.value.trim();
        if (!q) return;
        var campo = searchField.value;
        var tipo  = new URLSearchParams(window.location.search).get('tipo') || '';
        var url   = '/registros?search=' + encodeURIComponent(q) + '&campo=' + encodeURIComponent(campo);
        if (tipo) url += '&tipo=' + tipo;
        window.location.href = url;
    };

    function highlight(text, q) {
        if (!text) return '';
        var safe  = escapeHtml(String(text));
        var safeQ = escapeHtml(q).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        return safe.replace(new RegExp('(' + safeQ + ')', 'gi'), '<mark style="background:#fef08a;padding:0 2px;border-radius:3px;font-weight:700;">$1</mark>');
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }
})();

var sortDir = {};
function sortTable(col) {
    var tbody = document.querySelector('#contratosTable tbody');
    var rows  = Array.from(tbody.querySelectorAll('tr')).filter(function (r) { return r.cells.length > 1; });
    sortDir[col] = !sortDir[col];
    rows.sort(function (a, b) {
        var va = (a.cells[col] ? a.cells[col].textContent.trim().toLowerCase() : '');
        var vb = (b.cells[col] ? b.cells[col].textContent.trim().toLowerCase() : '');
        var na = parseFloat(va.replace(/[^0-9.]/g, ''));
        var nb = parseFloat(vb.replace(/[^0-9.]/g, ''));
        if (!isNaN(na) && !isNaN(nb)) return sortDir[col] ? na - nb : nb - na;
        return sortDir[col] ? va.localeCompare(vb) : vb.localeCompare(va);
    });
    rows.forEach(function (r) { tbody.appendChild(r); });
}

function confirmarEliminar(id, num, empresa) {
    Swal.fire({
        title: 'Eliminar Contrato',
        html:
            '<p style="color:#64748b;margin-bottom:14px;">Estás a punto de eliminar permanentemente:</p>' +
            '<div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 16px;display:flex;align-items:center;gap:12px;margin-bottom:14px;">' +
                '<div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);display:flex;align-items:center;justify-content:center;color:white;font-size:1.2rem;flex-shrink:0;">' +
                    '<i class="bi bi-file-earmark-text-fill"></i>' +
                '</div>' +
                '<div style="text-align:left;">' +
                    '<strong style="color:#0f172a;display:block;font-size:0.95rem;">' + num + '</strong>' +
                    '<small style="color:#64748b;">' + (empresa || 'GAMEA El Alto') + '</small>' +
                '</div>' +
            '</div>' +
            '<div style="background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.20);border-radius:8px;padding:10px 14px;color:#b91c1c;font-size:0.85rem;display:flex;align-items:center;gap:8px;">' +
                '<i class="bi bi-exclamation-triangle-fill"></i> Esta acción es <strong>irreversible</strong> y eliminará todos los datos asociados.' +
            '</div>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash3"></i>&nbsp;Eliminar definitivamente',
        cancelButtonText: '<i class="bi bi-x"></i>&nbsp;Cancelar',
        reverseButtons: true,
        focusCancel: true,
        customClass: { popup: 'rounded-4' },
        showLoaderOnConfirm: true,
        preConfirm: function () {
            return new Promise(function (resolve) {
                var form = document.getElementById('deleteForm');
                form.action = '/registros/' + id;
                form.submit();
                resolve();
            });
        },
        allowOutsideClick: function () { return !Swal.isLoading(); }
    });
}

function imprimirPagina() {
    Swal.fire({
        title: 'Imprimir listado',
        html: '<p style="color:#64748b;margin:0;">Se abrirá el diálogo de impresión del navegador con la tabla de contratos actual.</p>',
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-printer-fill"></i>&nbsp;Imprimir ahora',
        cancelButtonText: 'Cancelar',
        customClass: { popup: 'rounded-4' }
    }).then(function (result) {
        if (result.isConfirmed) {
            window.print();
        }
    });
}

function exportarLista() {
    Swal.fire({
        title: 'Exportar Contratos',
        html:
            '<p style="color:#64748b;margin-bottom:16px;">Selecciona el formato de exportación:</p>' +
            '<div style="display:flex;gap:12px;justify-content:center;">' +
                '<button onclick="exportarFormato(\'excel\')" class="swal2-confirm swal2-styled" style="background:#16a34a;padding:10px 22px;border-radius:10px;font-size:0.88rem;">' +
                    '<i class="bi bi-file-earmark-excel-fill"></i>&nbsp;Excel (.xlsx)' +
                '</button>' +
                '<button onclick="exportarFormato(\'pdf\')" class="swal2-confirm swal2-styled" style="background:#dc2626;padding:10px 22px;border-radius:10px;font-size:0.88rem;">' +
                    '<i class="bi bi-file-earmark-pdf-fill"></i>&nbsp;PDF' +
                '</button>' +
            '</div>',
        showConfirmButton: false,
        showCancelButton: true,
        cancelButtonText: 'Cancelar',
        cancelButtonColor: '#64748b',
        customClass: { popup: 'rounded-4' }
    });
}

function exportarFormato(formato) {
    Swal.close();
    var tipo   = new URLSearchParams(window.location.search).get('tipo') || '';
    var search = new URLSearchParams(window.location.search).get('search') || '';
    var url    = '/registros/exportar?formato=' + formato + (tipo ? '&tipo=' + tipo : '') + (search ? '&search=' + encodeURIComponent(search) : '');

    Swal.fire({
        title: 'Generando archivo…',
        html: '<p style="color:#64748b;margin:0;">Preparando la exportación en formato <strong>' + formato.toUpperCase() + '</strong>.</p>',
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: function () {
            Swal.showLoading();
            setTimeout(function () {
                window.location.href = url;
                Swal.fire({
                    icon: 'success',
                    title: '¡Exportación lista!',
                    text: 'El archivo se ha descargado correctamente.',
                    confirmButtonColor: '#2563eb',
                    customClass: { popup: 'rounded-4' },
                    timer: 2800,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }, 900);
        }
    });
}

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
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/registros/index.blade.php ENDPATH**/ ?>