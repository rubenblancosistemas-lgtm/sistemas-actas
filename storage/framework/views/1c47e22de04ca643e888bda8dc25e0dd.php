

<?php $__env->startSection('title', 'Historial de Actividades — SOC GAMEA'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
/* ============================================================
   TOKENS SOC — CYAN + VIOLET
============================================================ */
:root {
    --a-cyan:       #06b6d4;
    --a-cyan-lt:    #22d3ee;
    --a-cyan-dk:    #0891b2;
    --a-violet:     #8b5cf6;
    --a-violet-lt:  #a78bfa;
    --a-violet-dk:  #7c3aed;
    --a-blue:       #3b82f6;
    --a-blue-lt:    #60a5fa;
    --a-green:      #10b981;
    --a-green-lt:   #34d399;
    --a-amber:      #f59e0b;
    --a-amber-lt:   #fbbf24;
    --a-red:        #ef4444;
    --a-red-lt:     #f87171;
    --a-slate:      #64748b;
    --a-rad-xl:     20px;
    --a-rad-lg:     14px;
    --a-rad-md:     10px;
    --a-rad-sm:     7px;
    --a-ease:       cubic-bezier(0.4, 0, 0.2, 1);
    --a-shadow:     0 4px 24px rgba(0,0,0,0.07);
    --a-shadow-lg:  0 12px 48px rgba(0,0,0,0.12);
}

/* ============================================================
   FONDO PRINCIAPAL
============================================================ */
.a-page-root {
    position: relative;
    max-width: 100%;
    padding: 0;
}

.a-page-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_USUARIOS.png')); ?>");
    background-size: cover;
    background-position: center 55%;
    background-repeat: no-repeat;
    opacity: 0.12;
    z-index: 0;
    pointer-events: none;
    filter: hue-rotate(160deg) saturate(0.7);
}

.a-page-root > * {
    position: relative;
    z-index: 1;
}

/* ============================================================
   HERO BANNER SOC
============================================================ */
.a-hero {
    position: relative;
    border-radius: var(--a-rad-xl);
    overflow: hidden;
    margin-bottom: 1.5rem;
    min-height: 180px;
    display: flex;
    align-items: center;
}

.a-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 110%;
    object-fit: cover;
    animation: heroZoom 20s ease-in-out infinite alternate;
}
@keyframes heroZoom {
    0% {
        transform: scale(1) translateX(0);
    }
    100% {
        transform: scale(1.15) translateX(-20px);
    }
}

.a-hero-wash {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        115deg,
        rgba(8,145,178,0.90)  0%,
        rgba(6,182,212,0.72)  45%,
        rgba(124,58,237,0.28) 100%
    );
    z-index: 1;
}

.a-hero-deco {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 42%;
    background: linear-gradient(
        270deg,
        rgba(139,92,246,0.28) 0%,
        transparent 100%
    );
    z-index: 2;
    pointer-events: none;
}

/* Línea animada superior tipo "scanner" */
.a-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--a-cyan), var(--a-violet), var(--a-cyan));
    background-size: 200% 100%;
    animation: a-scanner 3s linear infinite;
    z-index: 4;
}

@keyframes a-scanner {
    0%   { background-position: 0% 50%; }
    100% { background-position: 200% 50%; }
}

.a-hero-inner {
    position: relative;
    z-index: 3;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1.5rem;
    width: 100%;
    padding: 2rem 2.2rem;
    flex-wrap: wrap;
}

.a-hero-left {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}

.a-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.26);
    backdrop-filter: blur(6px);
    border-radius: 30px;
    padding: 4px 14px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.9);
    width: fit-content;
}

.a-hero-eyebrow i { font-size: 0.8rem; color: #a5f3fc; }

.a-hero-title {
    font-size: 2rem;
    font-weight: 900;
    color: #ffffff;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 20px rgba(0,0,0,0.4);
    margin: 0;
}

.a-hero-title span {
    background: linear-gradient(90deg, #a5f3fc, #c4b5fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.a-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.65);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Indicador EN VIVO */
.a-live {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 20px;
    background: rgba(16,185,129,0.22);
    border: 1px solid rgba(16,185,129,0.4);
    font-size: 0.68rem;
    font-weight: 800;
    letter-spacing: 1px;
    color: #d1fae5;
    text-transform: uppercase;
}

.a-live-dot {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #34d399;
    box-shadow: 0 0 0 0 rgba(52,211,153,0.7);
    animation: a-live-pulse 1.5s infinite;
}

@keyframes a-live-pulse {
    0%   { box-shadow: 0 0 0 0 rgba(52,211,153,0.7); }
    70%  { box-shadow: 0 0 0 8px rgba(52,211,153,0); }
    100% { box-shadow: 0 0 0 0 rgba(52,211,153,0); }
}

.a-hero-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
}

.a-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0.65rem 1.4rem;
    border-radius: var(--a-rad-md);
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.25s var(--a-ease);
    white-space: nowrap;
}

.a-btn-primary {
    background: linear-gradient(135deg, #ffffff 0%, #cffafe 100%);
    color: var(--a-cyan-dk);
    box-shadow: 0 4px 18px rgba(0,0,0,0.22);
}

.a-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.28);
    color: var(--a-cyan-dk);
}

.a-btn-ghost {
    background: rgba(255,255,255,0.12);
    border: 1.5px solid rgba(255,255,255,0.3);
    color: rgba(255,255,255,0.88);
    backdrop-filter: blur(6px);
}

.a-btn-ghost:hover {
    background: rgba(255,255,255,0.2);
    color: white;
    border-color: rgba(255,255,255,0.5);
}

.a-hero-btn-row {
    display: flex;
    gap: 10px;
}

/* ============================================================
   STAT CARDS SOC
============================================================ */
.a-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.a-scard {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border);
    border-radius: var(--a-rad-lg);
    padding: 1.25rem 1.4rem;
    display: flex;
    flex-direction: column;
    box-shadow: var(--a-shadow);
    transition: all 0.28s var(--a-ease);
    overflow: hidden;
    position: relative;
}

.a-scard::after {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    border-radius: 4px 0 0 4px;
}

.a-scard.c-cyan::after   { background: linear-gradient(180deg, var(--a-cyan), var(--a-cyan-dk)); box-shadow: 0 0 12px rgba(6,182,212,0.4); }
.a-scard.c-green::after  { background: linear-gradient(180deg, var(--a-green), var(--a-green-lt)); box-shadow: 0 0 12px rgba(16,185,129,0.4); }
.a-scard.c-amber::after  { background: linear-gradient(180deg, var(--a-amber), var(--a-amber-lt)); box-shadow: 0 0 12px rgba(245,158,11,0.4); }
.a-scard.c-violet::after { background: linear-gradient(180deg, var(--a-violet), var(--a-violet-dk)); box-shadow: 0 0 12px rgba(139,92,246,0.4); }

.a-scard:hover {
    transform: translateY(-4px);
    box-shadow: var(--a-shadow-lg);
    border-color: transparent;
}

.a-scard-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 0.9rem;
}

.a-scard-icon {
    width: 46px;
    height: 46px;
    border-radius: var(--a-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
    flex-shrink: 0;
}

.a-scard-icon.c-cyan   { background: linear-gradient(135deg, var(--a-cyan-lt), var(--a-cyan)); box-shadow: 0 4px 14px rgba(6,182,212,0.35); }
.a-scard-icon.c-green  { background: linear-gradient(135deg, var(--a-green-lt), var(--a-green)); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
.a-scard-icon.c-amber  { background: linear-gradient(135deg, var(--a-amber-lt), var(--a-amber)); box-shadow: 0 4px 14px rgba(245,158,11,0.35); }
.a-scard-icon.c-violet { background: linear-gradient(135deg, var(--a-violet-lt), var(--a-violet)); box-shadow: 0 4px 14px rgba(139,92,246,0.35); }

.a-scard-spark { opacity: 0.55; }

.a-scard-val {
    font-size: 2.2rem;
    font-weight: 900;
    color: var(--text);
    line-height: 1;
    margin-bottom: 3px;
    letter-spacing: -1px;
}

.a-scard-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--muted);
    margin-bottom: 0.75rem;
}

.a-scard-foot {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}

.a-trend-up   { color: var(--a-green); }
.a-trend-down { color: var(--a-red); }
.a-trend-flat { color: var(--muted); }

.a-scard-foot span.sep {
    width: 1px; height: 12px;
    background: var(--border);
    display: inline-block;
}

.a-scard-foot .period {
    color: var(--muted);
    font-weight: 400;
}

/* ============================================================
   GRÁFICOS
============================================================ */
.a-charts {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.a-chart-card {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border);
    border-radius: var(--a-rad-lg);
    overflow: hidden;
    box-shadow: var(--a-shadow);
}

.a-chart-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(90deg, var(--bg-page) 0%, var(--surface) 100%);
}

.a-chart-top-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.a-chart-top-left h3 {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.a-chart-top-left h3 i {
    color: var(--a-cyan);
    font-size: 1.05rem;
}

.a-chart-tabs {
    display: flex;
    gap: 4px;
}

.a-chart-tab {
    padding: 4px 11px;
    border-radius: 6px;
    font-size: 0.7rem;
    font-weight: 700;
    background: transparent;
    color: var(--muted);
    border: 1px solid var(--border);
    cursor: pointer;
    transition: all 0.2s var(--a-ease);
    letter-spacing: 0.3px;
}

.a-chart-tab.active {
    background: rgba(6,182,212,0.12);
    color: var(--a-cyan-dk);
    border-color: rgba(6,182,212,0.35);
}

.a-chart-tab:hover:not(.active) {
    background: rgba(6,182,212,0.05);
    color: var(--a-cyan);
}

.a-chart-body {
    padding: 1.25rem;
}

/* ============================================================
   FILTROS PREMIUM
============================================================ */
.a-filters {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr auto;
    gap: 0.85rem;
    margin-bottom: 1.5rem;
    padding: 1.25rem;
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border);
    border-radius: var(--a-rad-lg);
    box-shadow: var(--a-shadow);
    align-items: end;
}

.a-filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.4rem;
}

.a-filter-label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.7rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.6px;
}

.a-filter-label i {
    color: var(--a-cyan);
    font-size: 0.75rem;
}

.a-filter-select,
.a-filter-input {
    padding: 0.65rem 0.9rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--a-rad-md);
    font-size: 0.85rem;
    color: var(--text);
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s;
    cursor: pointer;
    width: 100%;
}

.a-filter-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%2364748b' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 2.2rem;
}

.a-filter-select:focus,
.a-filter-input:focus {
    border-color: var(--a-cyan);
    box-shadow: 0 0 0 3px rgba(6,182,212,0.1);
    background: var(--surface);
}

.a-btn-filter {
    padding: 0.65rem 1.25rem;
    border-radius: var(--a-rad-md);
    background: linear-gradient(135deg, var(--a-cyan), var(--a-cyan-dk));
    color: white;
    border: none;
    cursor: pointer;
    transition: all 0.25s var(--a-ease);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-weight: 700;
    font-size: 0.85rem;
    box-shadow: 0 4px 14px rgba(6,182,212,0.35);
    height: fit-content;
}

.a-btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(6,182,212,0.45);
}

/* ============================================================
   TABLA PREMIUM
============================================================ */
.a-table-card {
    background: rgba(255,255,255,0.93);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border);
    border-radius: var(--a-rad-xl);
    overflow: hidden;
    box-shadow: var(--a-shadow);
}

.a-table-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(90deg, var(--bg-page) 0%, var(--surface) 100%);
}

.a-table-top-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.a-table-top-left h3 {
    font-size: 0.97rem;
    font-weight: 800;
    color: var(--text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.a-table-top-left h3 i {
    color: var(--a-cyan);
}

.a-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.3px;
}

.a-chip.monitoring {
    background: rgba(6,182,212,0.12);
    color: var(--a-cyan-dk);
    border: 1px solid rgba(6,182,212,0.25);
}

.a-chip.monitoring::before {
    content: '';
    width: 6px; height: 6px;
    background: var(--a-cyan);
    border-radius: 50%;
    animation: a-live-pulse 2s ease infinite;
}

.a-table-top-right {
    display: flex;
    gap: 8px;
    align-items: center;
}

.a-refresh-info {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.72rem;
    color: var(--muted);
    padding: 4px 10px;
    background: var(--bg-page);
    border: 1px solid var(--border);
    border-radius: 20px;
}

.a-refresh-info i { color: var(--a-cyan); }

.a-table {
    width: 100%;
    border-collapse: collapse;
}

.a-table thead th {
    background: var(--bg-page);
    padding: 0.875rem 1rem;
    text-align: left;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--muted);
    border-bottom: 2px solid var(--border);
    white-space: nowrap;
}

.a-table thead th i {
    margin-right: 4px;
    font-size: 0.7rem;
    opacity: 0.6;
}

.a-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.18s;
}

.a-table tbody tr:last-child { border-bottom: none; }

.a-table tbody tr:hover {
    background: linear-gradient(90deg,
        rgba(6,182,212,0.035) 0%,
        rgba(139,92,246,0.025) 100%
    );
}

.a-table tbody td {
    padding: 0.85rem 1rem;
    vertical-align: middle;
    font-size: 0.85rem;
    color: var(--text);
}

/* ID */
.a-id {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 0.78rem;
    color: var(--muted);
    background: var(--bg-page);
    border: 1px solid var(--border);
    padding: 3px 8px;
    border-radius: 6px;
    font-weight: 700;
}

/* Avatar usuario */
.a-avatar {
    width: 38px;
    height: 38px;
    border-radius: var(--a-rad-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.78rem;
    color: white;
    flex-shrink: 0;
    background: linear-gradient(135deg, var(--a-cyan-lt), var(--a-cyan));
    box-shadow: 0 3px 10px rgba(6,182,212,0.3);
}

.a-avatar.system {
    background: linear-gradient(135deg, var(--a-violet-lt), var(--a-violet));
    box-shadow: 0 3px 10px rgba(139,92,246,0.3);
}

.a-user-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.a-user-name {
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--text);
    display: block;
}

.a-user-email {
    font-size: 0.7rem;
    color: var(--muted);
    display: block;
    margin-top: 1px;
}

/* Badges de acción */
.a-action {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: 1px solid transparent;
}

.a-action.create {
    background: rgba(16,185,129,0.12);
    color: var(--a-green);
    border-color: rgba(16,185,129,0.28);
}

.a-action.update {
    background: rgba(59,130,246,0.12);
    color: var(--a-blue);
    border-color: rgba(59,130,246,0.28);
}

.a-action.delete {
    background: rgba(239,68,68,0.12);
    color: var(--a-red);
    border-color: rgba(239,68,68,0.28);
}

.a-action.login {
    background: rgba(139,92,246,0.12);
    color: var(--a-violet);
    border-color: rgba(139,92,246,0.28);
}

.a-action.logout {
    background: rgba(100,116,139,0.12);
    color: var(--a-slate);
    border-color: rgba(100,116,139,0.28);
}

.a-action.export {
    background: rgba(6,182,212,0.12);
    color: var(--a-cyan-dk);
    border-color: rgba(6,182,212,0.28);
}

.a-action.print {
    background: rgba(245,158,11,0.12);
    color: var(--a-amber);
    border-color: rgba(245,158,11,0.28);
}

/* Descripción */
.a-desc {
    max-width: 240px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    font-size: 0.82rem;
    color: var(--text);
}

/* Módulo */
.a-module {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 0.72rem;
    font-weight: 600;
    background: var(--bg-page);
    color: var(--muted);
    border: 1px solid var(--border);
}

.a-module i { font-size: 0.7rem; color: var(--a-cyan); }

/* IP */
.a-ip {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 0.78rem;
    color: var(--a-cyan-dk);
    font-weight: 600;
    background: rgba(6,182,212,0.06);
    padding: 3px 8px;
    border-radius: 6px;
    border: 1px solid rgba(6,182,212,0.15);
}

/* Fecha */
.a-date-main {
    font-size: 0.82rem;
    color: var(--text);
    font-weight: 600;
    display: block;
}

.a-date-rel {
    font-size: 0.7rem;
    color: var(--muted);
    display: block;
    margin-top: 1px;
}

/* Botón detalles */
.a-btn-details {
    width: 32px; height: 32px;
    border-radius: var(--a-rad-sm);
    border: 1px solid rgba(6,182,212,0.22);
    background: rgba(6,182,212,0.09);
    color: var(--a-cyan-dk);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.22s var(--a-ease);
    font-size: 0.85rem;
}

.a-btn-details:hover {
    background: var(--a-cyan);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(6,182,212,0.35);
    border-color: var(--a-cyan);
}

.a-no-details {
    color: var(--muted);
    font-size: 0.8rem;
    font-style: italic;
}

/* ============================================================
   MODAL DE DETALLES (tipo terminal)
============================================================ */
.a-modal-detail .modal-content {
    background: #0f172a;
    border: 1px solid rgba(6,182,212,0.3);
    border-radius: var(--a-rad-lg);
    color: #e2e8f0;
    box-shadow: 0 24px 80px rgba(0,0,0,0.5);
    overflow: hidden;
}

.a-modal-detail .modal-header {
    background: linear-gradient(135deg, rgba(6,182,212,0.15), rgba(139,92,246,0.1));
    border-bottom: 1px solid rgba(6,182,212,0.2);
    padding: 1.1rem 1.5rem;
    position: relative;
}

.a-modal-detail .modal-header::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: linear-gradient(90deg, var(--a-cyan), var(--a-violet), var(--a-cyan));
    background-size: 200% 100%;
    animation: a-scanner 3s linear infinite;
}

.a-modal-detail .modal-title {
    color: #f1f5f9;
    font-weight: 800;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 0;
}

.a-modal-detail .modal-title i {
    color: var(--a-cyan-lt);
    font-size: 1.2rem;
}

.a-modal-detail .btn-close {
    filter: invert(1) brightness(1.5);
    opacity: 0.7;
}

.a-modal-detail .btn-close:hover { opacity: 1; }

.a-modal-detail .modal-body {
    padding: 1.5rem;
}

.a-detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
}

.a-detail-item {
    background: rgba(30,41,59,0.6);
    border: 1px solid rgba(148,163,184,0.1);
    border-radius: var(--a-rad-md);
    padding: 0.75rem 1rem;
}

.a-detail-item .label {
    font-size: 0.68rem;
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.a-detail-item .label i {
    color: var(--a-cyan-lt);
    font-size: 0.7rem;
}

.a-detail-item .value {
    font-size: 0.88rem;
    font-weight: 600;
    color: #f1f5f9;
}

.a-json-viewer {
    background: #020617;
    border: 1px solid rgba(6,182,212,0.25);
    border-radius: var(--a-rad-md);
    padding: 1rem 1.25rem;
    max-height: 400px;
    overflow-y: auto;
    position: relative;
}

.a-json-viewer::before {
    content: 'JSON';
    position: absolute;
    top: 8px;
    right: 12px;
    font-size: 0.6rem;
    font-weight: 800;
    color: var(--a-cyan);
    letter-spacing: 1px;
    background: rgba(6,182,212,0.1);
    padding: 2px 8px;
    border-radius: 4px;
    border: 1px solid rgba(6,182,212,0.2);
}

.a-json-viewer pre {
    margin: 0;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 0.8rem;
    line-height: 1.6;
    color: #a5f3fc;
    white-space: pre-wrap;
    word-break: break-word;
}

/* Scrollbar JSON */
.a-json-viewer::-webkit-scrollbar { width: 6px; }
.a-json-viewer::-webkit-scrollbar-track { background: rgba(15,23,42,0.5); }
.a-json-viewer::-webkit-scrollbar-thumb {
    background: rgba(6,182,212,0.3);
    border-radius: 3px;
}
.a-json-viewer::-webkit-scrollbar-thumb:hover { background: rgba(6,182,212,0.5); }

/* ============================================================
   EMPTY STATE
============================================================ */
.a-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
    gap: 0.75rem;
    text-align: center;
}

.a-empty-icon {
    width: 72px; height: 72px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(6,182,212,0.08), rgba(139,92,246,0.08));
    border: 2px dashed rgba(6,182,212,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem;
    color: rgba(6,182,212,0.35);
    margin-bottom: 0.5rem;
}

.a-empty h4 { font-size: 1rem; font-weight: 800; color: var(--text); margin: 0; }
.a-empty p  { font-size: 0.84rem; color: var(--muted); margin: 0; }

/* ============================================================
   PAGINACIÓN
============================================================ */
.a-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--border);
    background: var(--bg-page);
    flex-wrap: wrap;
    gap: 0.75rem;
}

.a-pagination-info {
    font-size: 0.82rem;
    color: var(--muted);
    font-weight: 500;
}

.a-pagination-info strong { color: var(--text); }

.a-pagination .pagination {
    margin: 0;
    gap: 4px;
}

.a-pagination .page-link {
    border-radius: var(--a-rad-sm);
    padding: 0.45rem 0.75rem;
    color: var(--text);
    background: var(--surface);
    border: 1.5px solid var(--border);
    transition: all 0.18s;
    font-size: 0.82rem;
    font-weight: 600;
    margin: 0 1px;
}

.a-pagination .page-link:hover {
    background: var(--bg-page);
    border-color: var(--a-cyan);
    color: var(--a-cyan);
}

.a-pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--a-cyan), var(--a-cyan-dk));
    border-color: var(--a-cyan);
    color: white;
    box-shadow: 0 3px 10px rgba(6,182,212,0.35);
}

.a-pagination .page-item.disabled .page-link {
    opacity: 0.4;
    cursor: not-allowed;
}

/* ============================================================
   RESPONSIVE
============================================================ */
@media (max-width: 1200px) {
    .a-stats { grid-template-columns: repeat(2, 1fr); }
    .a-charts { grid-template-columns: 1fr; }
    .a-filters { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .a-stats { grid-template-columns: 1fr; }
    .a-filters { grid-template-columns: 1fr; }
    .a-hero-inner { padding: 1.5rem; }
    .a-hero-title { font-size: 1.5rem; }
    .a-detail-grid { grid-template-columns: 1fr; }
    .a-table thead th:nth-child(4),
    .a-table tbody td:nth-child(4) { display: none; }
}

/* ============================================================
   MODO OSCURO
============================================================ */
[data-dark="true"] .a-hero-wash,
body.dark-mode .a-hero-wash {
    background: linear-gradient(
        115deg,
        rgba(8,47,73,0.92) 0%,
        rgba(6,78,96,0.78) 50%,
        rgba(88,28,135,0.35) 100%
    );
}

body.dark-mode .a-page-root::before {
    opacity: 0.05;
    filter: hue-rotate(180deg) saturate(0.3) brightness(0.3);
}

body.dark-mode .a-scard,
body.dark-mode .a-chart-card,
body.dark-mode .a-filters,
body.dark-mode .a-table-card {
    background: rgba(30, 41, 59, 0.94) !important;
}

body.dark-mode .a-chart-top,
body.dark-mode .a-table-top,
body.dark-mode .a-pagination {
    background: rgba(15, 23, 42, 0.95) !important;
}

body.dark-mode .a-table thead th {
    background: rgba(15, 23, 42, 0.96) !important;
}

body.dark-mode .a-filter-select,
body.dark-mode .a-filter-input {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .a-filter-select:focus,
body.dark-mode .a-filter-input:focus {
    background: rgba(15, 23, 42, 0.8);
    border-color: var(--a-cyan);
}
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>
<div class="a-page-root">

    <!-- ══════════════════════════════════════
        FONDO TITULOS
    ══════════════════════════════════════ -->
    <div class="a-hero">
        <img
            src="<?php echo e(asset('imagenes/USUARIOS/FONDO_USEREST.jpg')); ?>"
            alt="Fondo SOC"
            class="a-hero-bg"
            onerror="this.style.display='none'"
        >
        <div class="a-hero-wash"></div>
        <div class="a-hero-deco"></div>

        <div class="a-hero-inner">
            <div class="a-hero-left">
                <div class="a-hero-eyebrow">
                    <i class="bi bi-shield-lock-fill"></i>
                    Security Operations Center · GAMEA
                </div>
                <h1 class="a-hero-title">
                    Historial de <span>Actividades</span>
                </h1>
                <p class="a-hero-sub">
                    Monitoreo en tiempo real
                    <span class="a-live">
                        <span class="a-live-dot"></span>
                        EN VIVO
                    </span>
                </p>
            </div>

            <div class="a-hero-actions">
                <button class="a-btn a-btn-primary" onclick="exportActivities()">
                    <i class="bi bi-download"></i> Exportar Auditoría
                </button>
                <div class="a-hero-btn-row">
                    <button class="a-btn a-btn-ghost" onclick="location.reload()" title="Actualizar">
                        <i class="bi bi-arrow-clockwise"></i> Actualizar
                    </button>
                    <button class="a-btn a-btn-ghost" onclick="window.print()" title="Imprimir">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- ══════════════════════════════════════
         ESTADÍSTICAS
    ══════════════════════════════════════ -->
    <div class="a-stats">

        
        <div class="a-scard c-cyan">
            <div class="a-scard-top">
                <div class="a-scard-icon c-cyan">
                    <i class="bi bi-list-ul"></i>
                </div>
                <svg class="a-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,20 12,16 24,18 36,10 48,14 60,8 70,12"
                              fill="none" stroke="#06b6d4" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="a-scard-val"><?php echo e(number_format($activities->total())); ?></div>
            <div class="a-scard-label">Total Actividades</div>
            <div class="a-scard-foot">
                <i class="bi bi-activity a-trend-up"></i>
                <span class="a-trend-up">Registros</span>
                <span class="sep"></span>
                <span class="period">En el sistema</span>
            </div>
        </div>

        
        <div class="a-scard c-green">
            <div class="a-scard-top">
                <div class="a-scard-icon c-green">
                    <i class="bi bi-plus-circle-fill"></i>
                </div>
                <svg class="a-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,18 12,14 24,16 36,8 48,12 60,6 70,10"
                              fill="none" stroke="#10b981" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="a-scard-val"><?php echo e(number_format($activities->where('action', 'create')->count())); ?></div>
            <div class="a-scard-label">Creaciones</div>
            <div class="a-scard-foot">
                <i class="bi bi-arrow-up-short a-trend-up"></i>
                <span class="a-trend-up">Nuevos</span>
                <span class="sep"></span>
                <span class="period">Registros creados</span>
            </div>
        </div>

        
        <div class="a-scard c-amber">
            <div class="a-scard-top">
                <div class="a-scard-icon c-amber">
                    <i class="bi bi-pencil-fill"></i>
                </div>
                <svg class="a-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,22 12,18 24,20 36,12 48,16 60,10 70,14"
                              fill="none" stroke="#f59e0b" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="a-scard-val"><?php echo e(number_format($activities->where('action', 'update')->count())); ?></div>
            <div class="a-scard-label">Modificaciones</div>
            <div class="a-scard-foot">
                <i class="bi bi-arrow-up-short a-trend-up"></i>
                <span class="a-trend-up">Editados</span>
                <span class="sep"></span>
                <span class="period">Registros actualizados</span>
            </div>
        </div>

        
        <div class="a-scard c-violet">
            <div class="a-scard-top">
                <div class="a-scard-icon c-violet">
                    <i class="bi bi-trash3-fill"></i>
                </div>
                <svg class="a-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,8 12,12 24,10 36,18 48,14 60,22 70,19"
                              fill="none" stroke="#8b5cf6" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="a-scard-val"><?php echo e(number_format($activities->where('action', 'delete')->count())); ?></div>
            <div class="a-scard-label">Eliminaciones</div>
            <div class="a-scard-foot">
                <i class="bi bi-arrow-down-short a-trend-down"></i>
                <span class="a-trend-down">Removidos</span>
                <span class="sep"></span>
                <span class="period">Registros eliminados</span>
            </div>
        </div>

    </div>


    <!-- ══════════════════════════════════════
         GRÁFICOS
    ══════════════════════════════════════ -->
    <div class="a-charts">

        
        <div class="a-chart-card">
            <div class="a-chart-top">
                <div class="a-chart-top-left">
                    <h3>
                        <i class="bi bi-graph-up-arrow"></i>
                        Actividades por Día
                    </h3>
                </div>
                <div class="a-chart-tabs">
                    <button class="a-chart-tab active" onclick="switchChartRange(this, 7)">7D</button>
                    <button class="a-chart-tab" onclick="switchChartRange(this, 15)">15D</button>
                    <button class="a-chart-tab" onclick="switchChartRange(this, 30)">30D</button>
                </div>
            </div>
            <div class="a-chart-body">
                <div id="activitiesLineChart" style="min-height: 280px;"></div>
            </div>
        </div>

        
        <div class="a-chart-card">
            <div class="a-chart-top">
                <div class="a-chart-top-left">
                    <h3>
                        <i class="bi bi-pie-chart-fill"></i>
                        Distribución
                    </h3>
                </div>
            </div>
            <div class="a-chart-body">
                <div id="actionsDonutChart" style="min-height: 280px;"></div>
            </div>
        </div>

    </div>


    <!-- ══════════════════════════════════════
         FILTROS
    ══════════════════════════════════════ -->
    <form action="<?php echo e(route('admin.activities.index')); ?>" method="GET">
        <div class="a-filters">
            <div class="a-filter-group">
                <label class="a-filter-label">
                    <i class="bi bi-person-fill"></i> Usuario
                </label>
                <select name="user_id" class="a-filter-select">
                    <option value="">Todos los usuarios</option>
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($user->id); ?>" <?php echo e(request('user_id') == $user->id ? 'selected' : ''); ?>>
                            <?php echo e($user->name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="a-filter-group">
                <label class="a-filter-label">
                    <i class="bi bi-lightning-charge-fill"></i> Acción
                </label>
                <select name="action" class="a-filter-select">
                    <option value="">Todas las acciones</option>
                    <?php $__currentLoopData = $actions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($action); ?>" <?php echo e(request('action') == $action ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($action)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="a-filter-group">
                <label class="a-filter-label">
                    <i class="bi bi-folder-fill"></i> Módulo
                </label>
                <select name="model" class="a-filter-select">
                    <option value="">Todos los módulos</option>
                    <?php $__currentLoopData = $models; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($model); ?>" <?php echo e(request('model') == $model ? 'selected' : ''); ?>>
                            <?php echo e(ucfirst($model)); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="a-filter-group">
                <label class="a-filter-label">
                    <i class="bi bi-calendar-event-fill"></i> Fecha desde
                </label>
                <input type="date" name="date_from" class="a-filter-input" value="<?php echo e(request('date_from')); ?>">
            </div>

            <div class="a-filter-group">
                <button type="submit" class="a-btn-filter">
                    <i class="bi bi-funnel-fill"></i> Filtrar
                </button>
            </div>
        </div>
    </form>


    <!-- ══════════════════════════════════════
         TABLA DE ACTIVIDADES
    ══════════════════════════════════════ -->
    <div class="a-table-card">
        <div class="a-table-top">
            <div class="a-table-top-left">
                <h3>
                    <i class="bi bi-activity"></i>
                    Registro de Auditoría
                </h3>
                <span class="a-chip monitoring">Monitoreo activo</span>
            </div>
            <div class="a-table-top-right">
                <span class="a-refresh-info">
                    <i class="bi bi-arrow-repeat"></i>
                    Auto-refresh: <strong id="countdown">60</strong>s
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="a-table">
                <thead>
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-person-fill"></i> Usuario</th>
                        <th><i class="bi bi-lightning-charge-fill"></i> Acción</th>
                        <th><i class="bi bi-chat-left-text-fill"></i> Descripción</th>
                        <th><i class="bi bi-box-fill"></i> Módulo</th>
                        <th><i class="bi bi-globe2"></i> IP</th>
                        <th><i class="bi bi-clock-fill"></i> Fecha</th>
                        <th><i class="bi bi-eye-fill"></i> Detalles</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $actionIcons = [
                            'create' => 'plus-circle-fill',
                            'update' => 'pencil-fill',
                            'delete' => 'trash3-fill',
                            'login'  => 'box-arrow-in-right',
                            'logout' => 'box-arrow-right',
                            'export' => 'download',
                            'print'  => 'printer-fill',
                        ];
                        $actionIcon = $actionIcons[$activity->action] ?? 'circle';
                        $userName = $activity->user->name ?? 'Sistema';
                        $userEmail = $activity->user->email ?? '';
                        $initials = strtoupper(substr($userName, 0, 2));
                        $isSystem = !$activity->user;
                    ?>
                    <tr>
                        
                        <td><span class="a-id">#<?php echo e($activity->id); ?></span></td>

                        
                        <td>
                            <div class="a-user-cell">
                                <div class="a-avatar <?php echo e($isSystem ? 'system' : ''); ?>">
                                    <?php echo e($initials); ?>

                                </div>
                                <div>
                                    <span class="a-user-name"><?php echo e($userName); ?></span>
                                    <?php if($userEmail): ?>
                                        <span class="a-user-email"><?php echo e($userEmail); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        
                        <td>
                            <span class="a-action <?php echo e($activity->action); ?>">
                                <i class="bi bi-<?php echo e($actionIcon); ?>"></i>
                                <?php echo e(strtoupper($activity->action)); ?>

                            </span>
                        </td>

                        
                        <td>
                            <span class="a-desc" title="<?php echo e($activity->description); ?>">
                                <?php echo e($activity->description); ?>

                            </span>
                        </td>

                        
                        <td>
                            <?php if($activity->model): ?>
                                <span class="a-module">
                                    <i class="bi bi-box-fill"></i>
                                    <?php echo e(ucfirst($activity->model)); ?>

                                </span>
                            <?php else: ?>
                                <span class="a-no-details">—</span>
                            <?php endif; ?>
                        </td>

                        
                        <td>
                            <span class="a-ip"><?php echo e($activity->ip_address ?? '—'); ?></span>
                        </td>

                        
                        <td>
                            <span class="a-date-main"><?php echo e($activity->created_at->format('d/m/Y H:i')); ?></span>
                            <span class="a-date-rel"><?php echo e($activity->created_at->diffForHumans()); ?></span>
                        </td>

                        
                        <td>
                            <?php if($activity->details): ?>
                                <button type="button" class="a-btn-details"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDetail<?php echo e($activity->id); ?>"
                                        title="Ver detalles">
                                    <i class="bi bi-zoom-in"></i>
                                </button>
                            <?php else: ?>
                                <span class="a-no-details">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="8">
                            <div class="a-empty">
                                <div class="a-empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>
                                <h4>Sin actividades registradas</h4>
                                <p>Las acciones del sistema aparecerán aquí automáticamente</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="a-pagination">
            <div class="a-pagination-info">
                Mostrando <strong><?php echo e($activities->count()); ?></strong> de
                <strong><?php echo e($activities->total()); ?></strong> registros
            </div>
            <?php echo e($activities->links()); ?>

        </div>
    </div>

</div>


<!-- ══════════════════════════════════════
     MODALES DE DETALLES (uno por actividad)
══════════════════════════════════════ -->
<?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($activity->details): ?>
    <div class="modal fade a-modal-detail" id="modalDetail<?php echo e($activity->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-terminal-fill"></i>
                        Detalles · Actividad #<?php echo e($activity->id); ?>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="a-detail-grid">
                        <div class="a-detail-item">
                            <div class="label"><i class="bi bi-person-fill"></i> Usuario</div>
                            <div class="value"><?php echo e($activity->user->name ?? 'Sistema'); ?></div>
                        </div>
                        <div class="a-detail-item">
                            <div class="label"><i class="bi bi-lightning-charge-fill"></i> Acción</div>
                            <div class="value">
                                <span class="a-action <?php echo e($activity->action); ?>" style="font-size:0.72rem;">
                                    <?php echo e(strtoupper($activity->action)); ?>

                                </span>
                            </div>
                        </div>
                        <div class="a-detail-item">
                            <div class="label"><i class="bi bi-box-fill"></i> Módulo</div>
                            <div class="value"><?php echo e(ucfirst($activity->model ?? 'N/A')); ?></div>
                        </div>
                        <div class="a-detail-item">
                            <div class="label"><i class="bi bi-globe2"></i> Dirección IP</div>
                            <div class="value" style="font-family:'JetBrains Mono',monospace; color:var(--a-cyan-lt);">
                                <?php echo e($activity->ip_address ?? '—'); ?>

                            </div>
                        </div>
                        <div class="a-detail-item" style="grid-column: 1 / -1;">
                            <div class="label"><i class="bi bi-chat-left-text-fill"></i> Descripción</div>
                            <div class="value" style="font-size:0.85rem; font-weight:500;"><?php echo e($activity->description); ?></div>
                        </div>
                        <div class="a-detail-item" style="grid-column: 1 / -1;">
                            <div class="label"><i class="bi bi-clock-fill"></i> Fecha y Hora</div>
                            <div class="value"><?php echo e($activity->created_at->format('d/m/Y H:i:s')); ?> · <?php echo e($activity->created_at->diffForHumans()); ?></div>
                        </div>
                    </div>

                    <div class="a-json-viewer">
                        <pre><code><?php echo e(json_encode($activity->details, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></code></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.44.0/dist/apexcharts.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
/* ============================================================
   DATOS PARA GRÁFICOS
============================================================ */
const activitiesByDate = <?php echo json_encode(
    $activities->groupBy(fn($item) => $item->created_at->format('Y-m-d'))
                ->map->count()
                ->toArray()
, 15, 512) ?>;

const actionCounts = <?php echo json_encode(
    $activities->groupBy('action')->map->count()->toArray()
, 15, 512) ?>;

/* ============================================================
   GRÁFICO DE LÍNEA — Actividades por día
============================================================ */
function buildLineCategories(days) {
    const cats = [];
    for (let i = days - 1; i >= 0; i--) {
        const d = new Date();
        d.setDate(d.getDate() - i);
        cats.push(d.toLocaleDateString('es', { day: '2-digit', month: 'short' }));
    }
    return cats;
}

function buildLineSeries(days) {
    const cats = [];
    const series = [];
    for (let i = days - 1; i >= 0; i--) {
        const d = new Date();
        d.setDate(d.getDate() - i);
        const key = d.toISOString().slice(0, 10);
        cats.push(d.toLocaleDateString('es', { day: '2-digit', month: 'short' }));
        series.push(activitiesByDate[key] || 0);
    }
    return { cats, series };
}

const initial = buildLineSeries(7);

const lineOptions = {
    series: [{
        name: 'Actividades',
        data: initial.series
    }],
    chart: {
        type: 'area',
        height: 280,
        toolbar: { show: false },
        animations: { enabled: true, easing: 'easeinout', speed: 800 },
        fontFamily: 'Inter, sans-serif',
        background: 'transparent'
    },
    stroke: { curve: 'smooth', width: 2.5 },
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.45,
            opacityTo: 0.05,
            stops: [0, 100]
        }
    },
    colors: ['#06b6d4'],
    xaxis: {
        categories: initial.cats,
        labels: {
            style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 }
        },
        axisBorder: { show: false },
        axisTicks: { show: false }
    },
    yaxis: {
        labels: {
            style: { colors: '#64748b', fontSize: '11px', fontWeight: 600 },
            formatter: val => Math.floor(val)
        },
        tickAmount: 5
    },
    grid: {
        borderColor: '#e2e8f0',
        strokeDashArray: 4,
        padding: { left: 10, right: 10 }
    },
    tooltip: {
        theme: 'light',
        style: { fontSize: '12px', fontWeight: 600 },
        y: { formatter: val => val + ' actividades' },
        marker: { show: true }
    },
    dataLabels: { enabled: false },
    markers: {
        size: 4,
        colors: ['#06b6d4'],
        strokeColors: '#fff',
        strokeWidth: 2,
        hover: { size: 6 }
    },
    legend: { show: false }
};

const chartLine = new ApexCharts(document.querySelector("#activitiesLineChart"), lineOptions);
chartLine.render();

/* Cambiar rango del gráfico */
function switchChartRange(btn, days) {
    document.querySelectorAll('.a-chart-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');

    const data = buildLineSeries(days);
    chartLine.updateOptions({
        xaxis: { categories: data.cats }
    });
    chartLine.updateSeries([{ data: data.series }]);
}

/* ============================================================
   GRÁFICO DE DONA — Distribución por tipo
============================================================ */
const actionLabels = Object.keys(actionCounts).length > 0
    ? Object.keys(actionCounts).map(a => a.toUpperCase())
    : ['SIN DATOS'];
const actionValues = Object.values(actionCounts).length > 0
    ? Object.values(actionCounts)
    : [1];

const actionColors = {
    'CREATE': '#10b981',
    'UPDATE': '#3b82f6',
    'DELETE': '#ef4444',
    'LOGIN':  '#8b5cf6',
    'LOGOUT': '#64748b',
    'EXPORT': '#06b6d4',
    'PRINT':  '#f59e0b',
    'SIN DATOS': '#94a3b8'
};

const donutColors = actionLabels.map(l => actionColors[l] || '#94a3b8');

const donutOptions = {
    series: actionValues,
    chart: {
        type: 'donut',
        height: 280,
        background: 'transparent',
        fontFamily: 'Inter, sans-serif'
    },
    labels: actionLabels,
    colors: donutColors,
    plotOptions: {
        pie: {
            donut: {
                size: '72%',
                labels: {
                    show: true,
                    name: {
                        fontSize: '13px',
                        fontWeight: 700,
                        color: '#1e293b'
                    },
                    value: {
                        fontSize: '22px',
                        fontWeight: 800,
                        color: '#1e293b'
                    },
                    total: {
                        show: true,
                        label: 'Total',
                        fontSize: '12px',
                        fontWeight: 600,
                        color: '#64748b',
                        formatter: w => w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                    }
                }
            }
        }
    },
    legend: {
        position: 'bottom',
        fontSize: '11px',
        fontWeight: 600,
        labels: { colors: '#64748b' },
        markers: { size: 6, radius: 2 }
    },
    dataLabels: { enabled: false },
    stroke: { width: 2, colors: ['#fff'] },
    tooltip: {
        theme: 'light',
        y: { formatter: val => val + ' registros' }
    }
};

const chartDonut = new ApexCharts(document.querySelector("#actionsDonutChart"), donutOptions);
chartDonut.render();

/* ============================================================
   AUTO-REFRESH CON COUNTDOWN
============================================================ */
let countdown = 60;
const countdownEl = document.getElementById('countdown');

const countdownInterval = setInterval(() => {
    countdown--;
    if (countdownEl) countdownEl.textContent = countdown;

    if (countdown <= 0) {
        clearInterval(countdownInterval);
        location.reload();
    }
}, 1000);

/* ============================================================
   EXPORTAR ACTIVIDADES A CSV
============================================================ */
function exportActivities() {
    const rows = document.querySelectorAll('.a-table tbody tr');
    if (rows.length === 0 || (rows.length === 1 && rows[0].querySelector('.a-empty'))) {
        Swal.fire({
            icon: 'info',
            title: 'Sin datos',
            text: 'No hay actividades para exportar.',
            confirmButtonColor: '#06b6d4',
            customClass: { popup: 'rounded-4' }
        });
        return;
    }

    let csv = 'ID,Usuario,Email,Accion,Descripcion,Modulo,IP,Fecha\n';
    let count = 0;

    rows.forEach(row => {
        if (row.querySelector('.a-empty')) return;
        const cells = row.querySelectorAll('td');
        if (cells.length < 8) return;

        const id     = cells[0].textContent.trim();
        const name   = cells[1].querySelector('.a-user-name')?.textContent.trim() || '';
        const email  = cells[1].querySelector('.a-user-email')?.textContent.trim() || '';
        const action = cells[2].textContent.trim();
        const desc   = cells[3].textContent.trim();
        const model  = cells[4].textContent.trim();
        const ip     = cells[5].textContent.trim();
        const date   = cells[6].querySelector('.a-date-main')?.textContent.trim() || '';

        csv += [id, name, email, action, desc, model, ip, date]
            .map(v => `"${(v || '').replace(/"/g, '""')}"`)
            .join(',') + '\n';
        count++;
    });

    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `auditoria_soc_${new Date().toISOString().slice(0,10)}.csv`;
    link.click();

    Swal.fire({
        icon: 'success',
        title: '¡Exportación exitosa!',
        html: `Se exportaron <strong>${count}</strong> registros de auditoría.`,
        confirmButtonColor: '#10b981',
        customClass: { popup: 'rounded-4' },
        timer: 2500,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

/* ============================================================
   ALERTAS DE SESIÓN
============================================================ */
<?php if(session('success')): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
        html: <?php echo json_encode(session('success'), 15, 512) ?>,
        confirmButtonColor: '#10b981',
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
        html: <?php echo json_encode(session('error'), 15, 512) ?>,
        confirmButtonColor: '#ef4444',
        customClass: { popup: 'rounded-4' }
    });
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/adminlte/activities/index.blade.php ENDPATH**/ ?>