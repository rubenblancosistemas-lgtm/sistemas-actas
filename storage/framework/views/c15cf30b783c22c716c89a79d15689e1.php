

<?php $__env->startSection('title', 'Detalle del Contrato — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* ================================================
   VARIABLES GLOBALES - SHOW DETAIL PRO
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
.sd-root {
    min-height: 100vh;
    padding: 0 0 3rem 0;
    position: relative;
    overflow-x: hidden;
}

.sd-root::before {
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

.sd-root::after {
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

.sd-overlay {
    position: fixed;
    inset: 0;
    background: 
        radial-gradient(ellipse 80% 50% at 0% 0%, rgba(37,99,235,0.06) 0%, transparent 55%),
        radial-gradient(ellipse 60% 45% at 100% 100%, rgba(245,158,11,0.05) 0%, transparent 55%),
        linear-gradient(160deg, rgba(240,244,255,0.90) 0%, rgba(232,237,248,0.92) 40%, rgba(245,247,252,0.94) 100%);
    z-index: 0;
    pointer-events: none;
}

.sd-root > * { position: relative; z-index: 1; }

/* ================================================
   HERO SECTION PREMIUM
=============================================== */
.sd-hero {
    position: relative;
    border-radius: 0 0 var(--r-xl) var(--r-xl);
    overflow: hidden;
    min-height: 260px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 2.5rem;
    background: linear-gradient(135deg, 
        rgba(2,8,23,0.85) 0%, 
        rgba(10,22,40,0.78) 35%, 
        rgba(30,64,175,0.65) 70%, 
        rgba(37,99,235,0.55) 100%);
    backdrop-filter: blur(4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.18);
}

.sd-hero-img {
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

.sd-hero-tex {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='16' cy='16' r='1.2' fill='%23ffffff' fill-opacity='0.04'/%3E%3C/svg%3E");
    z-index: 1;
    pointer-events: none;
}

.sd-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}

.sd-orb-1 {
    width: 260px; height: 260px;
    border: 2px solid rgba(245,158,11,0.25);
    top: -110px; right: 200px;
    animation: float 8s ease-in-out infinite;
}

.sd-orb-2 {
    width: 380px; height: 380px;
    border: 1.5px solid rgba(255,255,255,0.10);
    top: -180px; right: 100px;
    animation: float 12s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

.sd-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    z-index: 2;
    pointer-events: none;
}

.sd-hero-inner {
    position: relative;
    z-index: 3;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    width: 100%;
    padding: 2.2rem 2.8rem 2.8rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.sd-hero-left {
    display: flex;
    align-items: center;
    gap: 1.3rem;
}

.sd-hero-icon {
    width: 78px;
    height: 78px;
    border-radius: 22px;
    background: rgba(255,255,255,0.16);
    border: 2.5px solid rgba(255,255,255,0.30);
    backdrop-filter: blur(16px);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.3rem;
    flex-shrink: 0;
    box-shadow: 0 12px 36px rgba(0,0,0,0.35), 0 0 0 1px rgba(245,158,11,0.25);
    transition: transform 0.4s var(--ease);
}

.sd-hero-icon:hover {
    transform: scale(1.08) rotate(-5deg);
}

.sd-hero-text {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.sd-hero-eyebrow {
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

.sd-hero-title {
    font-size: 2.2rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 4px 24px rgba(0,0,0,0.52);
    margin: 0;
}

.sd-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--gold-200), var(--gold-300));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.sd-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.72);
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 4px;
}

.sd-hero-sub i { color: var(--gold-300); }

.sd-hero-actions {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

.sd-btn {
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

.sd-btn-gold {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-400));
    color: var(--navy-900);
    box-shadow: 0 6px 24px rgba(245,158,11,0.42);
}

.sd-btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 36px rgba(245,158,11,0.55);
    color: var(--navy-950);
}

.sd-btn-ghost {
    background: rgba(255,255,255,0.16);
    color: white;
    border: 2.2px solid rgba(255,255,255,0.34);
    backdrop-filter: blur(12px);
}

.sd-btn-ghost:hover {
    background: rgba(255,255,255,0.26);
    border-color: rgba(255,255,255,0.52);
    color: white;
}

.sd-btn-edit {
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    box-shadow: 0 6px 24px rgba(37,99,235,0.42);
}

.sd-btn-edit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 36px rgba(37,99,235,0.55);
    color: white;
}

/* ================================================
   INFO BAR - DATOS DESTACADOS
=============================================== */
.sd-info-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin: 0 2rem 2rem;
}

.sd-info-item {
    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(16px);
    border-radius: var(--r-md);
    padding: 1.1rem 1.3rem;
    box-shadow: var(--sh);
    border: 1.5px solid rgba(203,213,225,0.65);
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s var(--ease);
    position: relative;
    overflow: hidden;
}

.sd-info-item::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
}

.sd-info-item.c-navy::before { background: linear-gradient(90deg, var(--navy-500), var(--navy-400)); }
.sd-info-item.c-green::before { background: linear-gradient(90deg, #16a34a, #22c55e); }
.sd-info-item.c-gold::before { background: linear-gradient(90deg, var(--gold-400), var(--gold-300)); }
.sd-info-item.c-purple::before { background: linear-gradient(90deg, var(--c-purple), #a78bfa); }

.sd-info-item:hover {
    transform: translateY(-4px);
    box-shadow: var(--sh-md);
}

.sd-info-icon {
    width: 48px;
    height: 48px;
    border-radius: var(--r-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.3rem;
    flex-shrink: 0;
    box-shadow: 0 5px 14px rgba(0,0,0,0.15);
}

.sd-info-item.c-navy .sd-info-icon { background: linear-gradient(135deg, var(--navy-400), var(--navy-600)); }
.sd-info-item.c-green .sd-info-icon { background: linear-gradient(135deg, #4ade80, #16a34a); }
.sd-info-item.c-gold .sd-info-icon { background: linear-gradient(135deg, var(--gold-300), var(--gold-500)); }
.sd-info-item.c-purple .sd-info-icon { background: linear-gradient(135deg, #a78bfa, #7c3aed); }

.sd-info-content {
    min-width: 0;
    flex: 1;
}

.sd-info-label {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--slate-500);
    margin-bottom: 3px;
}

.sd-info-value {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--slate-900);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sd-info-value.mono {
    font-family: 'JetBrains Mono', monospace;
    color: var(--navy-600);
    background: rgba(37,99,235,0.08);
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid rgba(37,99,235,0.18);
    display: inline-block;
    max-width: 100%;
}

.sd-info-value.monto {
    color: var(--c-green);
    font-family: 'JetBrains Mono', monospace;
}

/* ================================================
   CONTENEDOR PRINCIPAL
=============================================== */
.sd-main {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* ================================================
   TARJETAS PREMIUM
=============================================== */
.sd-card {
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

.sd-card:nth-child(1) { animation-delay: 0.1s; }
.sd-card:nth-child(2) { animation-delay: 0.2s; }
.sd-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes cardIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.sd-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--sh-lg);
}

.sd-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--navy-500), var(--navy-400));
}

.sd-card.c-green::before { background: linear-gradient(90deg, #16a34a, #22c55e); }
.sd-card.c-amber::before { background: linear-gradient(90deg, var(--gold-400), var(--gold-300)); }

.sd-card-header {
    padding: 1.2rem 1.6rem;
    background: linear-gradient(135deg, rgba(240,244,255,0.96) 0%, rgba(248,250,252,0.90) 100%);
    border-bottom: 1.5px solid var(--slate-100);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 13px;
    flex-wrap: wrap;
}

.sd-card-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
}

.sd-card-icon {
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

.sd-card.c-blue .sd-card-icon { background: linear-gradient(135deg, var(--navy-400), var(--navy-600)); }
.sd-card.c-green .sd-card-icon { background: linear-gradient(135deg, #4ade80, #16a34a); }
.sd-card.c-amber .sd-card-icon { background: linear-gradient(135deg, var(--gold-300), var(--gold-500)); }

.sd-card-title {
    font-size: 0.98rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
    letter-spacing: -0.3px;
}

.sd-card-subtitle {
    font-size: 0.73rem;
    color: var(--slate-500);
    margin: 2px 0 0 0;
    font-weight: 500;
}

.sd-card-body {
    padding: 1.6rem;
}

/* Badge contador */
.sd-badge-count {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    border-radius: 30px;
    font-size: 0.78rem;
    font-weight: 700;
    box-shadow: 0 4px 14px rgba(37,99,235,0.35);
}

.sd-badge-count i { font-size: 0.9rem; }

/* ================================================
   DETAIL GRID - INFORMACIÓN DEL CONTRATO
=============================================== */
.sd-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.sd-detail-item {
    background: linear-gradient(135deg, rgba(248,250,252,0.85) 0%, rgba(241,245,249,0.85) 100%);
    border: 1.5px solid var(--slate-100);
    border-radius: var(--r-md);
    padding: 1rem 1.2rem;
    transition: all 0.25s var(--ease);
    position: relative;
}

.sd-detail-item:hover {
    border-color: var(--navy-300);
    background: linear-gradient(135deg, rgba(240,244,255,0.95) 0%, rgba(248,250,252,0.95) 100%);
    transform: translateX(3px);
}

.sd-detail-item.full {
    grid-column: span 2;
}

.sd-detail-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--slate-500);
    margin-bottom: 6px;
}

.sd-detail-label i {
    color: var(--navy-500);
    font-size: 0.88rem;
}

.sd-detail-value {
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--slate-900);
    line-height: 1.4;
    word-break: break-word;
}

.sd-detail-value.mono {
    font-family: 'JetBrains Mono', monospace;
    color: var(--navy-600);
    background: rgba(37,99,235,0.08);
    padding: 4px 10px;
    border-radius: 7px;
    border: 1px solid rgba(37,99,235,0.18);
    display: inline-block;
}

.sd-detail-value.monto {
    color: var(--c-green);
    font-family: 'JetBrains Mono', monospace;
    font-size: 1.1rem;
    font-weight: 800;
}

.sd-detail-value.tipo {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    box-shadow: 0 4px 12px rgba(37,99,235,0.30);
}

/* ================================================
   TABLA DE ACTAS PREMIUM
=============================================== */
.sd-actas-table {
    width: 100%;
    border-collapse: collapse;
}

.sd-actas-table thead th {
    padding: 0.9rem 1.2rem;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--navy-600);
    background: rgba(240,244,255,0.80);
    border-bottom: 2px solid rgba(147,197,253,0.35);
    white-space: nowrap;
    text-align: left;
}

.sd-actas-table tbody tr {
    border-bottom: 1.5px solid rgba(203,213,225,0.40);
    transition: background 0.22s;
}

.sd-actas-table tbody tr:hover {
    background: rgba(240,244,255,0.60);
}

.sd-actas-table tbody tr:last-child {
    border-bottom: none;
}

.sd-actas-table tbody td {
    padding: 1rem 1.2rem;
    font-size: 0.88rem;
    color: var(--slate-700);
    vertical-align: middle;
}

.sd-acta-code {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--navy-600);
    background: rgba(37,99,235,0.08);
    border: 1.5px solid rgba(37,99,235,0.18);
    padding: 5px 10px;
    border-radius: 7px;
    display: inline-block;
}

.sd-acta-fecha-main {
    font-weight: 700;
    color: var(--slate-900);
    font-size: 0.88rem;
}

.sd-acta-fecha-sub {
    font-size: 0.72rem;
    color: var(--slate-400);
    display: block;
    margin-top: 3px;
}

.sd-acta-doc {
    font-size: 0.82rem;
    color: var(--slate-600);
    max-width: 200px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block;
}

.sd-acta-ejemplares {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    padding: 4px 10px;
    border-radius: 20px;
    background: linear-gradient(135deg, var(--gold-300), var(--gold-500));
    color: white;
    font-size: 0.78rem;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(245,158,11,0.35);
}

.sd-act-btn {
    width: 34px;
    height: 34px;
    border-radius: var(--r-sm);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.88rem;
    cursor: pointer;
    border: none;
    transition: all 0.22s var(--ease);
    text-decoration: none;
    flex-shrink: 0;
    margin: 0 2px;
}

.sd-act-btn.print {
    background: rgba(37,99,235,0.10);
    color: var(--navy-500);
    border: 1.5px solid rgba(37,99,235,0.25);
}

.sd-act-btn.view {
    background: rgba(22,163,74,0.10);
    color: #16a34a;
    border: 1.5px solid rgba(22,163,74,0.22);
}

.sd-act-btn.edit {
    background: rgba(245,158,11,0.10);
    color: var(--gold-400);
    border: 1.5px solid rgba(245,158,11,0.25);
}

.sd-act-btn.del {
    background: rgba(220,38,38,0.09);
    color: #dc2626;
    border: 1.5px solid rgba(220,38,38,0.22);
}

.sd-act-btn:hover {
    transform: translateY(-2px);
    color: white;
}

.sd-act-btn.print:hover {
    background: var(--navy-500);
    box-shadow: 0 5px 16px rgba(37,99,235,0.38);
}

.sd-act-btn.view:hover {
    background: #16a34a;
    box-shadow: 0 5px 16px rgba(22,163,74,0.38);
}

.sd-act-btn.edit:hover {
    background: var(--gold-400);
    box-shadow: 0 5px 16px rgba(217,119,6,0.38);
}

.sd-act-btn.del:hover {
    background: #dc2626;
    box-shadow: 0 5px 16px rgba(220,38,38,0.38);
}

/* Empty state */
.sd-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 3.5rem 2rem;
    gap: 0.85rem;
    text-align: center;
}

.sd-empty-icon {
    width: 80px;
    height: 80px;
    border-radius: 22px;
    background: linear-gradient(135deg, rgba(37,99,235,0.08), rgba(30,64,175,0.08));
    border: 2.5px dashed rgba(37,99,235,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.4rem;
    color: rgba(37,99,235,0.40);
    margin-bottom: 0.5rem;
}

.sd-empty h4 {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--slate-700);
    margin: 0;
}

.sd-empty p {
    font-size: 0.85rem;
    color: var(--slate-400);
    margin: 0;
}

/* ================================================
   FORMULARIO LATERAL - NUEVA ACTA RÁPIDA
=============================================== */
.sd-sidebar {
    position: sticky;
    top: 20px;
}

.sd-form-card {
    background: linear-gradient(135deg, rgba(254,243,199,0.96) 0%, rgba(252,211,77,0.96) 100%);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    box-shadow: var(--sh-md);
    border: 1.8px solid rgba(245,158,11,0.28);
    overflow: hidden;
    margin-bottom: 1.5rem;
    animation: cardIn 0.6s var(--ease) 0.3s backwards;
    position: relative;
}

.sd-form-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--gold-400), var(--gold-300));
}

.sd-form-header {
    padding: 1.15rem 1.4rem;
    background: linear-gradient(135deg, rgba(255,255,255,0.38) 0%, rgba(255,255,255,0.18) 100%);
    border-bottom: 1.8px solid rgba(245,158,11,0.18);
    display: flex;
    align-items: center;
    gap: 11px;
}

.sd-form-icon {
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

.sd-form-title {
    font-size: 0.96rem;
    font-weight: 800;
    color: var(--gold-600);
    margin: 0;
    letter-spacing: -0.3px;
}

.sd-form-subtitle {
    font-size: 0.70rem;
    color: var(--gold-600);
    opacity: 0.73;
    margin: 2px 0 0 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.sd-form-body {
    padding: 1.4rem;
}

.sd-field {
    margin-bottom: 1.1rem;
    position: relative;
}

.sd-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.74rem;
    font-weight: 700;
    color: var(--gold-600);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.5rem;
}

.sd-label i {
    font-size: 0.85rem;
    color: var(--gold-500);
}

.sd-label .required {
    color: var(--c-red);
    font-weight: 900;
    font-size: 0.85rem;
}

.sd-input-wrap {
    position: relative;
}

.sd-input-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--gold-500);
    font-size: 0.92rem;
    pointer-events: none;
    z-index: 2;
    transition: color 0.25s;
}

.sd-input,
.sd-select,
.sd-textarea {
    width: 100%;
    padding: 0.72rem 0.9rem 0.72rem 2.5rem;
    border: 2px solid rgba(245,158,11,0.28);
    border-radius: var(--r-md);
    font-size: 0.85rem;
    font-family: 'Inter', sans-serif;
    background: rgba(255,255,255,0.83);
    color: var(--slate-900);
    outline: none;
    transition: all 0.25s var(--ease);
}

.sd-textarea {
    padding-left: 0.9rem;
    resize: vertical;
    min-height: 70px;
}

.sd-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%23b45309' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    padding-right: 2.2rem;
    cursor: pointer;
}

.sd-input:focus,
.sd-select:focus,
.sd-textarea:focus {
    border-color: var(--gold-500);
    box-shadow: 0 0 0 4px rgba(245,158,11,0.13);
    background: white;
}

.sd-input:focus ~ .sd-input-icon {
    color: var(--gold-600);
}

.sd-input::placeholder,
.sd-textarea::placeholder {
    color: var(--slate-400);
}

.sd-hint {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.68rem;
    color: var(--gold-600);
    opacity: 0.75;
    margin-top: 5px;
    padding-left: 4px;
}

.sd-hint i {
    color: var(--gold-500);
    font-size: 0.8rem;
}

/* Botón submit */
.sd-btn-submit {
    width: 100%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0.9rem 1.5rem;
    border-radius: 50px;
    font-size: 0.88rem;
    font-weight: 800;
    cursor: pointer;
    border: none;
    transition: all 0.28s var(--ease);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: linear-gradient(135deg, var(--c-green), #22c55e);
    color: white;
    box-shadow: 0 6px 22px rgba(22,163,74,0.40);
    margin-top: 0.5rem;
}

.sd-btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 34px rgba(22,163,74,0.53);
    color: white;
}

/* ================================================
   RESPONSIVE
=============================================== */
@media (max-width: 1200px) {
    .sd-info-bar { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 992px) {
    .sd-hero-inner { padding: 1.7rem 1.4rem 2rem; }
    .sd-hero-title { font-size: 1.6rem; }
    .sd-sidebar { position: static; }
    .sd-detail-grid { grid-template-columns: 1fr; }
    .sd-detail-item.full { grid-column: span 1; }
}

@media (max-width: 768px) {
    .sd-info-bar { grid-template-columns: 1fr; margin: 0 0.95rem 1.5rem; }
    .sd-main { padding: 0 0.73rem; }
    .sd-card-body { padding: 1.15rem; }
    .sd-hero-actions { width: 100%; justify-content: flex-start; }
}

/* ================================================
   MODO OSCURO
=============================================== */
[data-dark="true"] .sd-root::before,
body.dark-mode .sd-root::before {
    opacity: 0.07;
    filter: saturate(0.63) brightness(0.53);
}

body.dark-mode .sd-card,
body.dark-mode .sd-info-item {
    background: rgba(30,41,59,0.96) !important;
    border-color: var(--border);
}

body.dark-mode .sd-card-header {
    background: rgba(15,23,42,0.96) !important;
    border-bottom-color: var(--border);
}

body.dark-mode .sd-input,
body.dark-mode .sd-select,
body.dark-mode .sd-textarea {
    background: rgba(15,23,42,0.58);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .sd-detail-item {
    background: linear-gradient(135deg, rgba(15,23,42,0.6) 0%, rgba(15,23,42,0.4) 100%) !important;
    border-color: var(--border);
}

body.dark-mode .sd-form-card {
    background: linear-gradient(135deg, rgba(120,80,0,0.28) 0%, rgba(146,64,14,0.28) 100%) !important;
    border-color: rgba(245,158,11,0.38);
}

body.dark-mode .sd-form-header {
    background: rgba(0,0,0,0.18) !important;
}

body.dark-mode .sd-label {
    color: var(--gold-300);
}

body.dark-mode .sd-card-title,
body.dark-mode .sd-detail-value {
    color: white;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<?php
    if (!isset($registro) || !$registro) {
        abort(404, 'Registro no encontrado');
    }
    
    $tipoNombre = $registro->tipoContrato->nombre ?? 'Sin tipo';
    $tipoClass = 'default';
    $tipoIcon = 'bi-tag-fill';
    
    $n = strtolower($tipoNombre);
    if (str_contains($n,'obra')) { $tipoClass = 'obras'; $tipoIcon = 'bi-hammer'; }
    elseif (str_contains($n,'ss') || str_contains($n,'servicio')) { $tipoClass = 'ss'; $tipoIcon = 'bi-briefcase-fill'; }
    elseif (str_contains($n,'bien')) { $tipoClass = 'bienes'; $tipoIcon = 'bi-box-seam-fill'; }
    elseif (str_contains($n,'modif')) { $tipoClass = 'modif'; $tipoIcon = 'bi-pencil-fill'; }
?>

<div class="sd-root">
    <div class="sd-overlay"></div>

    <!-- ==========================================
         HERO SECTION
    =========================================== -->
    <div class="sd-hero">
        <img src="<?php echo e(asset('imagenes/MODULOS/TRAMITES.png')); ?>" 
             alt="Detalle del Contrato" 
             class="sd-hero-img" 
             onerror="this.style.display='none'">
        <div class="sd-hero-tex"></div>
        <div class="sd-orb sd-orb-1"></div>
        <div class="sd-orb sd-orb-2"></div>

        <svg class="sd-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            <path fill="#f0f4ff" d="M0,20 C360,42 1080,42 1440,20 L1440,40 L0,40 Z"/>
        </svg>

        <div class="sd-hero-inner">
            <div class="sd-hero-left">
                <div class="sd-hero-icon">📄</div>
                <div class="sd-hero-text">
                    <div class="sd-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Archivo Central · <?php echo e(date('Y')); ?>

                    </div>
                    <h2 class="sd-hero-title">
                        Contrato <em><?php echo e($registro->numero_contrato); ?></em>
                    </h2>
                    <div class="sd-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        <?php echo e($registro->empresa->nombre ?? 'Sin empresa'); ?> · <?php echo e($tipoNombre); ?>

                    </div>
                </div>
            </div>

            <div class="sd-hero-actions">
                <a href="<?php echo e(route('registros.index')); ?>" class="sd-btn sd-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Volver al Listado
                </a>
                <a href="<?php echo e(route('registros.edit', $registro)); ?>" class="sd-btn sd-btn-edit">
                    <i class="bi bi-pencil-fill"></i> Editar
                </a>
                <a href="<?php echo e(route('actas.create', $registro)); ?>" class="sd-btn sd-btn-gold">
                    <i class="bi bi-plus-circle-fill"></i> Nueva Acta Completa
                </a>
            </div>
        </div>
    </div>

    <!-- ==========================================
         INFO BAR - DATOS DESTACADOS
    =========================================== -->
    <div class="sd-info-bar">
        <div class="sd-info-item c-navy">
            <div class="sd-info-icon">
                <i class="bi bi-hash"></i>
            </div>
            <div class="sd-info-content">
                <div class="sd-info-label">N° Contrato</div>
                <div class="sd-info-value mono"><?php echo e($registro->numero_contrato); ?></div>
            </div>
        </div>

        <div class="sd-info-item c-green">
            <div class="sd-info-icon">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div class="sd-info-content">
                <div class="sd-info-label">Monto Total</div>
                <div class="sd-info-value monto">Bs. <?php echo e(number_format($registro->monto, 2)); ?></div>
            </div>
        </div>

        <div class="sd-info-item c-gold">
            <div class="sd-info-icon">
                <i class="bi bi-building"></i>
            </div>
            <div class="sd-info-content">
                <div class="sd-info-label">Empresa</div>
                <div class="sd-info-value" title="<?php echo e($registro->empresa->nombre ?? 'N/A'); ?>">
                    <?php echo e(Str::limit($registro->empresa->nombre ?? 'N/A', 25)); ?>

                </div>
            </div>
        </div>

        <div class="sd-info-item c-purple">
            <div class="sd-info-icon">
                <i class="bi bi-file-earmark-check"></i>
            </div>
            <div class="sd-info-content">
                <div class="sd-info-label">Actas Registradas</div>
                <div class="sd-info-value"><?php echo e($registro->actas->count()); ?> acta(s)</div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         CONTENIDO PRINCIPAL
    =========================================== -->
    <div class="sd-main">
        <div class="row g-4">
            
            <!-- ==========================================
                 COLUMNA PRINCIPAL
            =========================================== -->
            <div class="col-lg-8">
                
                <!-- 🔵 TARJETA 1: INFORMACIÓN DETALLADA -->
                <div class="sd-card c-blue">
                    <div class="sd-card-header">
                        <div class="sd-card-header-left">
                            <div class="sd-card-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>
                            <div>
                                <h3 class="sd-card-title">Información del Contrato</h3>
                                <p class="sd-card-subtitle">Datos completos del documento contractual</p>
                            </div>
                        </div>
                        <span class="sd-badge-count">
                            <i class="bi bi-patch-check-fill"></i>
                            ID: <?php echo e($registro->id); ?>

                        </span>
                    </div>
                    <div class="sd-card-body">
                        <div class="sd-detail-grid">
                            
                            <div class="sd-detail-item">
                                <div class="sd-detail-label">
                                    <i class="bi bi-hash"></i> N° Contrato
                                </div>
                                <div class="sd-detail-value mono"><?php echo e($registro->numero_contrato); ?></div>
                            </div>

                            <div class="sd-detail-item">
                                <div class="sd-detail-label">
                                    <i class="bi bi-code-slash"></i> Código Identificación
                                </div>
                                <div class="sd-detail-value mono"><?php echo e($registro->codigo_identificacion); ?></div>
                            </div>

                            <div class="sd-detail-item">
                                <div class="sd-detail-label">
                                    <i class="bi bi-tag-fill"></i> Tipo de Contrato
                                </div>
                                <div class="sd-detail-value tipo">
                                    <i class="bi <?php echo e($tipoIcon); ?>"></i>
                                    <?php echo e(strtoupper($tipoNombre)); ?>

                                </div>
                            </div>

                            <div class="sd-detail-item">
                                <div class="sd-detail-label">
                                    <i class="bi bi-building"></i> Empresa Contratista
                                </div>
                                <div class="sd-detail-value"><?php echo e($registro->empresa->nombre ?? 'N/A'); ?></div>
                            </div>

                            <div class="sd-detail-item full">
                                <div class="sd-detail-label">
                                    <i class="bi bi-card-text"></i> Objeto / Proyecto
                                </div>
                                <div class="sd-detail-value"><?php echo e($registro->objeto_proyecto ?? 'N/A'); ?></div>
                            </div>

                            <div class="sd-detail-item">
                                <div class="sd-detail-label">
                                    <i class="bi bi-cash-stack"></i> Monto Total
                                </div>
                                <div class="sd-detail-value monto">Bs. <?php echo e(number_format($registro->monto, 2)); ?></div>
                            </div>

                            <div class="sd-detail-item">
                                <div class="sd-detail-label">
                                    <i class="bi bi-link-45deg"></i> Al Contrato (Modificatorio)
                                </div>
                                <div class="sd-detail-value"><?php echo e($registro->al_contrato ?? 'N/A'); ?></div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- 🟢 TARJETA 2: LISTA DE ACTAS -->
                <div class="sd-card c-green">
                    <div class="sd-card-header">
                        <div class="sd-card-header-left">
                            <div class="sd-card-icon">
                                <i class="bi bi-file-earmark-text-fill"></i>
                            </div>
                            <div>
                                <h3 class="sd-card-title">Actas de Entrega</h3>
                                <p class="sd-card-subtitle">Historial de actas generadas para este contrato</p>
                            </div>
                        </div>
                        <span class="sd-badge-count">
                            <i class="bi bi-stack"></i>
                            <?php echo e($registro->actas->count()); ?> acta(s)
                        </span>
                    </div>
                    <div class="sd-card-body" style="padding: 0;">
                        <?php if($registro->actas->count() > 0): ?>
                        <div style="overflow-x: auto;">
                            <table class="sd-actas-table">
                                <thead>
                                    <tr>
                                        <th>Código Acta</th>
                                        <th>Hoja Ruta</th>
                                        <th>Fecha Entrega</th>
                                        <th>Documento</th>
                                        <th style="text-align:center;">Ej.</th>
                                        <th style="text-align:center;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $registro->actas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $acta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <span class="sd-acta-code"><?php echo e($acta->codigo_acta); ?></span>
                                        </td>
                                        <td>
                                            <span style="font-size: 0.85rem; color: var(--slate-700);">
                                                <?php echo e($acta->hoja_ruta ?? '—'); ?>

                                            </span>
                                        </td>
                                        <td>
    <?php if($acta->fecha_entrega_formateada): ?>
        <div class="sd-acta-fecha-main">
            <?php echo e($acta->fecha_entrega_formateada); ?>

        </div>
        <?php if($acta->hora_entrega): ?>
            <div class="sd-acta-fecha-sub">
                <i class="bi bi-clock"></i>
                <?php echo e($acta->hora_entrega); ?>

            </div>
        <?php endif; ?>
        
        
        <?php if($acta->esReciente()): ?>
            <span class="badge bg-success mt-1" style="font-size: 0.65rem;">
                Reciente
            </span>
        <?php endif; ?>
    <?php else: ?>
        <span class="text-muted">—</span>
    <?php endif; ?>
</td>
                                        <td>
                                            <span class="sd-acta-doc" title="<?php echo e($acta->tipo_documento ?? 'Sin documento'); ?>">
                                                <?php echo e(Str::limit($acta->tipo_documento ?? 'Sin documento', 30)); ?>

                                            </span>
                                            <?php if($acta->numero_documento): ?>
                                                <small style="display:block; font-size:0.72rem; color:var(--slate-400); margin-top:2px;">
                                                    <?php echo e($acta->numero_documento); ?>

                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align:center;">
                                            <span class="sd-acta-ejemplares"><?php echo e($acta->ejemplares ?? 0); ?></span>
                                        </td>
                                        <td>
                                            <div style="display:flex; gap:4px; justify-content:center;">
                                                <a href="<?php echo e(route('actas.imprimir', $acta)); ?>" 
                                                   class="sd-act-btn print" 
                                                   title="Imprimir PDF" 
                                                   target="_blank">
                                                    <i class="bi bi-printer-fill"></i>
                                                </a>
                                                <a href="<?php echo e(route('actas.edit', $acta)); ?>" 
                                                   class="sd-act-btn edit" 
                                                   title="Editar acta">
                                                    <i class="bi bi-pencil-fill"></i>
                                                </a>
                                                <button type="button" 
                                                        class="sd-act-btn del" 
                                                        title="Eliminar acta"
                                                        onclick="confirmarEliminarActa(<?php echo e($acta->id); ?>, '<?php echo e($acta->codigo_acta); ?>')">
                                                    <i class="bi bi-trash3-fill"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="sd-empty">
                            <div class="sd-empty-icon">
                                <i class="bi bi-inbox"></i>
                            </div>
                            <h4>Sin actas registradas</h4>
                            <p>Crea la primera acta de entrega para este contrato</p>
                            <a href="<?php echo e(route('actas.create', $registro)); ?>" 
                               class="sd-btn sd-btn-gold" 
                               style="margin-top: 0.75rem;">
                                <i class="bi bi-plus-circle-fill"></i> Crear Primera Acta
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 COLUMNA LATERAL - FORMULARIO RÁPIDO
            =========================================== -->
            <div class="col-lg-4">
                <div class="sd-sidebar">
                    
                    <!--  FORMULARIO RÁPIDO - NUEVA ACTA -->
                    <div class="sd-form-card">
                        <div class="sd-form-header">
                            <div class="sd-form-icon">
                                <i class="bi bi-plus-circle-fill"></i>
                            </div>
                            <div>
                                <h3 class="sd-form-title">Nueva Acta Rápida</h3>
                                <p class="sd-form-subtitle">Registro simplificado</p>
                            </div>
                        </div>
                        <div class="sd-form-body">
                            <form action="<?php echo e(route('actas.store', $registro)); ?>" method="POST" id="formActaRapida">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="registro_id" value="<?php echo e($registro->id); ?>">

                                <!-- Código Acta -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-hash"></i>
                                        Código Acta
                                        <span class="required">*</span>
                                    </label>
                                    <div class="sd-input-wrap">
                                        <input type="text" 
                                               name="codigo_acta" 
                                               class="sd-input"
                                               placeholder="UAC/AL/Nº 001/GAMEA-2025" 
                                               required>
                                        <i class="bi bi-hash sd-input-icon"></i>
                                    </div>
                                </div>

                                <!-- Hoja Ruta -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-signpost-split"></i>
                                        Hoja Ruta
                                        <span class="required">*</span>
                                    </label>
                                    <div class="sd-input-wrap">
                                        <input type="text" 
                                               name="hoja_ruta" 
                                               class="sd-input"
                                               placeholder="GAMEA-71514-2025" 
                                               required>
                                        <i class="bi bi-signpost-split sd-input-icon"></i>
                                    </div>
                                </div>

                                <!-- Fecha y Hora -->
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div class="sd-field">
                                            <label class="sd-label">
                                                <i class="bi bi-calendar3"></i>
                                                Fecha
                                                <span class="required">*</span>
                                            </label>
                                            <div class="sd-input-wrap">
                                                <input type="date" 
                                                       name="fecha_entrega" 
                                                       class="sd-input"
                                                       value="<?php echo e(date('Y-m-d')); ?>"
                                                       required>
                                                <i class="bi bi-calendar3 sd-input-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="sd-field">
                                            <label class="sd-label">
                                                <i class="bi bi-clock"></i>
                                                Hora
                                                <span class="required">*</span>
                                            </label>
                                            <div class="sd-input-wrap">
                                                <input type="time" 
                                                       name="hora_entrega" 
                                                       class="sd-input"
                                                       value="<?php echo e(date('H:i')); ?>"
                                                       required>
                                                <i class="bi bi-clock sd-input-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tipo Documento -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-file-earmark"></i>
                                        Tipo Documento
                                        <span class="required">*</span>
                                    </label>
                                    <div class="sd-input-wrap">
                                        <input type="text" 
                                               name="tipo_documento" 
                                               class="sd-input"
                                               placeholder="CONTRATO ADMINISTRATIVO" 
                                               required>
                                        <i class="bi bi-file-earmark sd-input-icon"></i>
                                    </div>
                                </div>

                                <!-- Nº Documento -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-card-heading"></i>
                                        Nº Documento
                                        <span class="required">*</span>
                                    </label>
                                    <div class="sd-input-wrap">
                                        <input type="text" 
                                               name="numero_documento" 
                                               class="sd-input"
                                               value="<?php echo e($registro->numero_contrato); ?>"
                                               required>
                                        <i class="bi bi-card-heading sd-input-icon"></i>
                                    </div>
                                </div>

                                <!-- Ejemplares -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-layers"></i>
                                        Ejemplares
                                        <span class="required">*</span>
                                    </label>
                                    <div class="sd-input-wrap">
                                        <input type="number" 
                                               name="ejemplares" 
                                               class="sd-input"
                                               min="1" 
                                               value="1" 
                                               required>
                                        <i class="bi bi-layers sd-input-icon"></i>
                                    </div>
                                </div>

                                <!-- Nombre Receptor -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-person"></i>
                                        Nombre Receptor
                                    </label>
                                    <div class="sd-input-wrap">
                                        <input type="text" 
                                               name="nombre_receptor" 
                                               class="sd-input"
                                               placeholder="Nombre completo"
                                               style="text-transform: uppercase;">
                                        <i class="bi bi-person sd-input-icon"></i>
                                    </div>
                                </div>

                                <!-- CI Receptor -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-person-badge"></i>
                                        C.I. Receptor
                                    </label>
                                    <div class="sd-input-wrap">
                                        <input type="text" 
                                               name="ci_receptor" 
                                               class="sd-input"
                                               placeholder="1234567"
                                               pattern="[0-9]+">
                                        <i class="bi bi-person-badge sd-input-icon"></i>
                                    </div>
                                    <div class="sd-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Solo números
                                    </div>
                                </div>

                                <!-- Nota Legal -->
                                <div class="sd-field">
                                    <label class="sd-label">
                                        <i class="bi bi-journal-text"></i>
                                        Nota Legal
                                        <small style="color: var(--gold-600); opacity: 0.7; font-weight: 500; text-transform: none;">(Opcional)</small>
                                    </label>
                                    <textarea name="nota_legal" 
                                              class="sd-textarea" 
                                              rows="2"
                                              placeholder="Nota legal opcional..."></textarea>
                                </div>

                                <!-- Botón Submit -->
                                <button type="submit" class="sd-btn-submit">
                                    <i class="bi bi-save-fill"></i>
                                    Guardar Acta
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<form id="deleteActaForm" method="POST" style="display:none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Conversión automática a mayúsculas
    const nombreReceptor = document.querySelector('input[name="nombre_receptor"]');
    if (nombreReceptor) {
        nombreReceptor.addEventListener('input', function() {
            const pos = this.selectionStart;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(pos, pos);
        });
    }
    
    // Solo números para CI
    const ciReceptor = document.querySelector('input[name="ci_receptor"]');
    if (ciReceptor) {
        ciReceptor.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
    
    // Validación del formulario
    document.getElementById('formActaRapida').addEventListener('submit', function(e) {
        Swal.fire({
            title: 'Registrando acta...',
            html: 'Espere un momento',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });
    
    // Mensajes de sesión
    <?php if(session('success')): ?>
        Swal.fire({
            icon: 'success',
            title: ' ¡Operación Exitosa!',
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
            title: ' Error',
            html: '<?php echo e(session('error')); ?>',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-4' }
        });
    <?php endif; ?>
    
    <?php if($errors->any()): ?>
        Swal.fire({
            icon: 'error',
            title: ' Error de Validación',
            html: '<ul style="text-align:left;color:#64748b;margin-top:10px;"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-4' }
        });
    <?php endif; ?>
});

// Eliminar acta
function confirmarEliminarActa(id, codigo) {
    Swal.fire({
        title: '¿Eliminar Acta?',
        html: `
            <p style="color:#64748b;margin-bottom:14px;">Estás a punto de eliminar:</p>
            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 16px;display:flex;align-items:center;gap:12px;margin-bottom:14px;">
                <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);display:flex;align-items:center;justify-content:center;color:white;font-size:1.2rem;flex-shrink:0;">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
                <div>
                    <strong style="color:#0f172a;display:block;">${codigo}</strong>
                    <small style="color:#64748b;">Acta de Entrega</small>
                </div>
            </div>
            <div style="background:rgba(220,38,38,0.06);border:1px solid rgba(220,38,38,0.20);border-radius:8px;padding:10px 14px;color:#b91c1c;font-size:0.85rem;display:flex;align-items:center;gap:8px;">
                <i class="bi bi-exclamation-triangle-fill"></i> 
                Esta acción es <strong>irreversible</strong>.
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash3"></i> Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteActaForm');
            form.action = `/actas/${id}`;
            form.submit();
        }
    });
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/registros/show.blade.php ENDPATH**/ ?>