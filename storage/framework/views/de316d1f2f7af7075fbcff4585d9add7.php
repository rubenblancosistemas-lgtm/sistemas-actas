

<?php $__env->startSection('title', 'Gestión de Usuarios — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* ============================================================
   TOKENS LOCALES (se suman a los del layout)
============================================================ */
:root {
    --u-blue:       #2563eb;
    --u-blue-lt:    #3b82f6;
    --u-indigo:     #4f46e5;
    --u-purple:     #7c3aed;
    --u-green:      #059669;
    --u-emerald:    #10b981;
    --u-amber:      #d97706;
    --u-amber-lt:   #f59e0b;
    --u-red:        #dc2626;
    --u-red-lt:     #ef4444;
    --u-slate:      #475569;
    --u-rad-xl:     20px;
    --u-rad-lg:     14px;
    --u-rad-md:     10px;
    --u-rad-sm:     7px;
    --u-ease:       cubic-bezier(0.4, 0, 0.2, 1);
    --u-shadow:     0 4px 24px rgba(0,0,0,0.07);
    --u-shadow-lg:  0 12px 48px rgba(0,0,0,0.12);
}

/* ============================================================
   HERO BANNER — imagen de fondo institucional
============================================================ */
.u-hero {
    position: relative;
    border-radius: var(--u-rad-xl);
    overflow: hidden;
    margin-bottom: 1.5rem;
    min-height: 170px;
    display: flex;
    align-items: center;
}

.u-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 55%;
    z-index: 0;
}

/* Capa de color sobre la imagen para legibilidad */
.u-hero-wash {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        105deg,
        rgba(13,31,78,0.82)  0%,
        rgba(37,99,235,0.62) 45%,
        rgba(13,31,78,0.18)  100%
    );
    z-index: 1;
}

/* Ornamento diagonal decorativo */
.u-hero-deco {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 38%;
    background: linear-gradient(
        270deg,
        rgba(59,130,246,0.22) 0%,
        transparent 100%
    );
    z-index: 2;
    pointer-events: none;
}

.u-hero-inner {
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

/* Lado izquierdo del hero */
.u-hero-left {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}

.u-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.22);
    backdrop-filter: blur(6px);
    border-radius: 30px;
    padding: 4px 14px;
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.85);
    width: fit-content;
}

.u-hero-eyebrow i { font-size: 0.8rem; color: #93c5fd; }

.u-hero-title {
    font-size: 2rem;
    font-weight: 900;
    color: #ffffff;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 20px rgba(0,0,0,0.4);
    margin: 0;
}

.u-hero-title span {
    background: linear-gradient(90deg, #93c5fd, #c4b5fd);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.u-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.6);
    margin: 0;
    letter-spacing: 0.1px;
}

/* Lado derecho del hero — botones de acción */
.u-hero-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
}

/* Botón principal */
.u-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0.65rem 1.4rem;
    border-radius: var(--u-rad-md);
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.25s var(--u-ease);
    white-space: nowrap;
}

.u-btn-primary {
    background: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
    color: var(--u-blue);
    box-shadow: 0 4px 18px rgba(0,0,0,0.22);
}

.u-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.28);
    color: var(--u-indigo);
}

.u-btn-ghost {
    background: rgba(255,255,255,0.12);
    border: 1.5px solid rgba(255,255,255,0.3);
    color: rgba(255,255,255,0.88);
    backdrop-filter: blur(6px);
}

.u-btn-ghost:hover {
    background: rgba(255,255,255,0.2);
    color: white;
    border-color: rgba(255,255,255,0.5);
}

.u-hero-btn-row {
    display: flex;
    gap: 10px;
}

/* ============================================================
   STAT CARDS — 4 columnas
============================================================ */
.u-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.u-scard {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--u-rad-lg);
    padding: 1.25rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0;
    box-shadow: var(--u-shadow);
    transition: all 0.28s var(--u-ease);
    overflow: hidden;
    position: relative;
}

/* Acento lateral de color */
.u-scard::after {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    border-radius: 4px 0 0 4px;
}

.u-scard.c-blue::after   { background: linear-gradient(180deg, var(--u-blue), var(--u-blue-lt)); }
.u-scard.c-green::after  { background: linear-gradient(180deg, var(--u-green), var(--u-emerald)); }
.u-scard.c-amber::after  { background: linear-gradient(180deg, var(--u-amber), var(--u-amber-lt)); }
.u-scard.c-purple::after { background: linear-gradient(180deg, var(--u-purple), #a78bfa); }

.u-scard:hover {
    transform: translateY(-4px);
    box-shadow: var(--u-shadow-lg);
    border-color: transparent;
}

/* Fila superior: icono + tendencia */
.u-scard-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 0.9rem;
}

.u-scard-icon {
    width: 46px;
    height: 46px;
    border-radius: var(--u-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
    flex-shrink: 0;
}

.u-scard-icon.c-blue   { background: linear-gradient(135deg, var(--u-blue-lt), var(--u-blue)); box-shadow: 0 4px 14px rgba(37,99,235,0.35); }
.u-scard-icon.c-green  { background: linear-gradient(135deg, var(--u-emerald), var(--u-green)); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
.u-scard-icon.c-amber  { background: linear-gradient(135deg, var(--u-amber-lt), var(--u-amber)); box-shadow: 0 4px 14px rgba(245,158,11,0.35); }
.u-scard-icon.c-purple { background: linear-gradient(135deg, #a78bfa, var(--u-purple)); box-shadow: 0 4px 14px rgba(124,58,237,0.35); }

/* Mini sparkline (decorativo SVG inline) */
.u-scard-spark { opacity: 0.55; }

/* Valor principal */
.u-scard-val {
    font-size: 2.2rem;
    font-weight: 900;
    color: var(--text);
    line-height: 1;
    margin-bottom: 3px;
    letter-spacing: -1px;
}

.u-scard-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--muted);
    margin-bottom: 0.75rem;
}

/* Fila inferior: % cambio */
.u-scard-foot {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}

.u-trend-up   { color: var(--u-emerald); }
.u-trend-down { color: var(--u-red-lt); }
.u-trend-flat { color: var(--muted); }

.u-scard-foot span.sep {
    width: 1px; height: 12px;
    background: var(--border);
    display: inline-block;
}

.u-scard-foot .period {
    color: var(--muted);
    font-weight: 400;
}

/* ============================================================
   BARRA DE FILTROS
============================================================ */
.u-filters {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
    align-items: center;
}

.u-search-wrap {
    position: relative;
    flex: 1;
    min-width: 260px;
}

.u-search-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 0.95rem;
    pointer-events: none;
}

.u-search-wrap input {
    width: 100%;
    padding: 0.72rem 1rem 0.72rem 2.8rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--u-rad-md);
    font-size: 0.88rem;
    color: var(--text);
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s;
}

.u-search-wrap input:focus {
    border-color: var(--u-blue);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    background: var(--surface);
}

.u-select {
    padding: 0.72rem 1rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--u-rad-md);
    font-size: 0.88rem;
    color: var(--text);
    font-family: 'Inter', sans-serif;
    outline: none;
    cursor: pointer;
    min-width: 185px;
    transition: all 0.22s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%2364748b' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    padding-right: 2.2rem;
}

.u-select:focus {
    border-color: var(--u-blue);
    box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
}

.u-filter-count {
    padding: 0.5rem 1.1rem;
    background: var(--bg-page);
    border: 2px solid var(--border);
    border-radius: var(--u-rad-md);
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--muted);
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
}

.u-filter-count i { color: var(--u-blue); }

/* ============================================================
   TABLA PREMIUM
============================================================ */
.u-table-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--u-rad-xl);
    overflow: hidden;
    box-shadow: var(--u-shadow);
}

/* Cabecera de la tarjeta */
.u-table-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(90deg, var(--bg-page) 0%, var(--surface) 100%);
}

.u-table-top-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.u-table-top-left h3 {
    font-size: 0.97rem;
    font-weight: 800;
    color: var(--text);
    margin: 0;
}

.u-table-top-left h3 i {
    color: var(--u-blue);
    margin-right: 4px;
}

/* Chips de estado en cabecera */
.u-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.3px;
}

.u-chip.online {
    background: rgba(16,185,129,0.12);
    color: var(--u-green);
    border: 1px solid rgba(16,185,129,0.25);
}

.u-chip.online::before {
    content: '';
    width: 6px; height: 6px;
    background: var(--u-emerald);
    border-radius: 50%;
    animation: blink 2s ease infinite;
}

@keyframes blink {
    0%,100% { opacity: 1; }
    50%      { opacity: 0.3; }
}

/* Tabla en sí */
.u-table {
    width: 100%;
    border-collapse: collapse;
}

.u-table thead th {
    background: var(--bg-page);
    padding: 0.875rem 1.25rem;
    text-align: left;
    font-size: 0.7rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--muted);
    border-bottom: 2px solid var(--border);
    white-space: nowrap;
}

/* Columna sortable — hint visual */
.u-table thead th.sortable {
    cursor: pointer;
    user-select: none;
}

.u-table thead th.sortable:hover { color: var(--u-blue); }
.u-table thead th.sortable i { font-size: 0.65rem; opacity: 0.4; margin-left: 4px; }

.u-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.18s;
}

.u-table tbody tr:last-child { border-bottom: none; }

.u-table tbody tr:hover {
    background: linear-gradient(90deg,
        rgba(37,99,235,0.035) 0%,
        rgba(99,102,241,0.025) 100%
    );
}

.u-table tbody td {
    padding: 0.95rem 1.25rem;
    vertical-align: middle;
    font-size: 0.88rem;
    color: var(--text);
}

/* ID monospace */
.u-id {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 0.8rem;
    color: var(--muted);
    background: var(--bg-page);
    border: 1px solid var(--border);
    padding: 3px 8px;
    border-radius: 6px;
    font-weight: 700;
}

/* Avatar letra */
.u-avatar {
    width: 44px;
    height: 44px;
    border-radius: var(--u-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.92rem;
    color: white;
    position: relative;
    flex-shrink: 0;
    letter-spacing: 0.5px;
}

.u-avatar.role-admin       { background: linear-gradient(135deg, #f87171, #dc2626); }
.u-avatar.role-archivista  { background: linear-gradient(135deg, #60a5fa, #2563eb); }
.u-avatar.role-operador    { background: linear-gradient(135deg, #34d399, #059669); }
.u-avatar.role-visualizador{ background: linear-gradient(135deg, #a78bfa, #7c3aed); }
.u-avatar.role-default     { background: linear-gradient(135deg, #94a3b8, #475569); }

.u-avatar .u-online-dot {
    position: absolute;
    bottom: -3px; right: -3px;
    width: 13px; height: 13px;
    border-radius: 50%;
    border: 2.5px solid var(--surface);
}

.u-online-dot.active   { background: var(--u-emerald); box-shadow: 0 0 0 2px rgba(16,185,129,0.25); }
.u-online-dot.inactive { background: #ef4444; }

/* Info celda usuario */
.u-user-cell { display: flex; align-items: center; gap: 12px; }

.u-user-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--text);
    display: block;
    letter-spacing: 0.1px;
}

.u-user-email {
    font-size: 0.75rem;
    color: var(--muted);
    display: block;
    margin-top: 1px;
}

/* Cargo badge */
.u-cargo {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: var(--u-rad-sm);
    background: var(--bg-page);
    border: 1px solid var(--border);
    font-size: 0.76rem;
    font-weight: 600;
    color: var(--muted);
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Role badges */
.u-role {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 11px;
    border-radius: 30px;
    font-size: 0.73rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.u-role.r-admin       { background: rgba(239,68,68,0.1);   color: var(--u-red);    border: 1px solid rgba(239,68,68,0.28); }
.u-role.r-archivista  { background: rgba(37,99,235,0.1);   color: var(--u-blue);   border: 1px solid rgba(37,99,235,0.28); }
.u-role.r-operador    { background: rgba(16,185,129,0.1);  color: var(--u-green);  border: 1px solid rgba(16,185,129,0.28); }
.u-role.r-visualizador{ background: rgba(124,58,237,0.1);  color: var(--u-purple); border: 1px solid rgba(124,58,237,0.28); }
.u-role.r-sinrol      { background: var(--bg-page);        color: var(--muted);    border: 1px solid var(--border); }

/* Estado badge */
.u-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.73rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.u-status.activo   { background: rgba(16,185,129,0.1); color: var(--u-green); border: 1px solid rgba(16,185,129,0.28); }
.u-status.inactivo { background: rgba(239,68,68,0.08); color: var(--u-red);   border: 1px solid rgba(239,68,68,0.22); }

.u-status i { font-size: 0.7rem; }

/* Fecha */
.u-date-main  { font-size: 0.84rem; color: var(--text); font-weight: 600; }
.u-date-rel   { font-size: 0.72rem; color: var(--muted); margin-top: 1px; display: block; }

/* ============================================================
   BOTONES DE ACCIÓN
============================================================ */
.u-actions { display: flex; gap: 7px; align-items: center; }

.u-act {
    width: 33px; height: 33px;
    border-radius: var(--u-rad-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.88rem;
    cursor: pointer;
    transition: all 0.22s var(--u-ease);
    border: none;
    text-decoration: none;
    flex-shrink: 0;
}

.u-act.view   { background: rgba(37,99,235,0.09);  color: var(--u-blue);   border: 1px solid rgba(37,99,235,0.22); }
.u-act.edit   { background: rgba(245,158,11,0.09); color: var(--u-amber);  border: 1px solid rgba(245,158,11,0.22); }
.u-act.lock   { background: rgba(124,58,237,0.09); color: var(--u-purple); border: 1px solid rgba(124,58,237,0.22); }
.u-act.trash  { background: rgba(239,68,68,0.09);  color: var(--u-red-lt); border: 1px solid rgba(239,68,68,0.22); }
.u-act.toggle { background: rgba(100,116,139,0.09); color: var(--u-slate); border: 1px solid rgba(100,116,139,0.22); }

.u-act:hover { transform: translateY(-2px); color: white; }
.u-act.view:hover   { background: var(--u-blue);   box-shadow: 0 4px 14px rgba(37,99,235,0.35); }
.u-act.edit:hover   { background: var(--u-amber);  box-shadow: 0 4px 14px rgba(245,158,11,0.35); }
.u-act.lock:hover   { background: var(--u-purple); box-shadow: 0 4px 14px rgba(124,58,237,0.35); }
.u-act.trash:hover  { background: var(--u-red-lt); box-shadow: 0 4px 14px rgba(239,68,68,0.35); }
.u-act.toggle:hover { background: var(--u-slate);  box-shadow: 0 4px 14px rgba(71,85,105,0.35); }

/* Divider vertical entre acciones */
.u-act-sep {
    width: 1px; height: 18px;
    background: var(--border);
}

/* ============================================================
   PAGINACIÓN
============================================================ */
.u-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--border);
    background: var(--bg-page);
    flex-wrap: wrap;
    gap: 0.75rem;
}

.u-pagination-info {
    font-size: 0.82rem;
    color: var(--muted);
    font-weight: 500;
}

.u-pagination-info strong { color: var(--text); }

.u-pages {
    display: flex;
    gap: 5px;
    align-items: center;
}

.u-page-btn {
    width: 34px; height: 34px;
    border-radius: var(--u-rad-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.84rem; font-weight: 600;
    cursor: pointer;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--muted);
    transition: all 0.18s;
}

.u-page-btn:hover:not(:disabled) {
    border-color: var(--u-blue);
    color: var(--u-blue);
}

.u-page-btn.active {
    background: var(--u-blue);
    border-color: var(--u-blue);
    color: white;
    box-shadow: 0 3px 10px rgba(37,99,235,0.35);
}

.u-page-btn:disabled { opacity: 0.4; cursor: default; }

.u-per-page-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    color: var(--muted);
}

.u-per-page-wrap select {
    padding: 5px 28px 5px 10px;
    border: 1.5px solid var(--border);
    border-radius: var(--u-rad-sm);
    background: var(--surface);
    font-size: 0.82rem;
    color: var(--text);
    outline: none;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24'%3E%3Cpath fill='%2364748b' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 8px center;
}

/* ============================================================
   EMPTY STATE
============================================================ */
.u-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
    gap: 0.75rem;
    text-align: center;
}

.u-empty-icon {
    width: 72px; height: 72px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(37,99,235,0.08), rgba(99,102,241,0.08));
    border: 2px dashed rgba(37,99,235,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem;
    color: rgba(37,99,235,0.3);
    margin-bottom: 0.5rem;
}

.u-empty h4 { font-size: 1rem; font-weight: 800; color: var(--text); margin: 0; }
.u-empty p  { font-size: 0.84rem; color: var(--muted); margin: 0; }

/* ============================================================
   RESPONSIVE
============================================================ */
@media (max-width: 1100px) {
    .u-stats { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .u-stats { grid-template-columns: 1fr; }

    .u-hero-inner { padding: 1.5rem; }
    .u-hero-title { font-size: 1.5rem; }

    .u-filters { flex-direction: column; }
    .u-search-wrap, .u-select { width: 100%; }

    .u-table thead th:nth-child(3),
    .u-table tbody td:nth-child(3) { display: none; } /* ocultar cargo en móvil */

    .u-pagination { flex-direction: column; align-items: flex-start; }
}

/* ============================================================
   FONDO INSTITUCIONAL — detrás de stats + tabla
============================================================ */

/* El wrapper raíz de la página lleva el fondo */
.u-page-root {
    position: relative;
    max-width: 100%;
    padding: 0;
}

/* Imagen de fondo fija, muy suave, no interfiere con legibilidad */
.u-page-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_USUARIOS.png')); ?>");
    background-size: cover;
    background-position: center 55%;
    background-repeat: no-repeat;
    opacity: 0.16;          /* ← ajusta entre 0.08 y 0.30 a tu gusto */
    z-index: 0;
    pointer-events: none;
}

/* Todo el contenido queda sobre el fondo */
.u-page-root > * {
    position: relative;
    z-index: 1;
}

/* El hero tiene su propia imagen y overlay, se queda encima */
.u-hero { z-index: 2; }

/* Stat cards: glass sobre el fondo */
.u-scard {
    background: rgba(255, 255, 255, 0.91) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

/* Tabla card: glass sobre el fondo */
.u-table-card {
    background: rgba(255, 255, 255, 0.93) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

/* Cabecera de la tabla */
.u-table-top {
    background: rgba(248, 250, 252, 0.95) !important;
}

.u-table thead th {
    background: rgba(240, 245, 251, 0.96) !important;
}

/* Paginación */
.u-pagination {
    background: rgba(240, 245, 251, 0.95) !important;
}

/* Inputs y selects de filtros */
.u-search-wrap input,
.u-select {
    background: rgba(255, 255, 255, 0.92) !important;
    backdrop-filter: blur(6px);
}

.u-filter-count {
    background: rgba(240, 245, 251, 0.92) !important;
    backdrop-filter: blur(6px);
}

/* ============================================================
   MODO OSCURO
============================================================ */
[data-dark="true"] .u-hero-wash,
body.dark-mode .u-hero-wash {
    background: linear-gradient(
        105deg,
        rgba(4,9,26,0.88) 0%,
        rgba(13,31,78,0.72) 50%,
        rgba(4,9,26,0.25) 100%
    );
}

/* Modo oscuro: reducir opacidad del fondo y oscurecer */
body.dark-mode .u-page-root::before {
    opacity: 0.06;
    filter: brightness(0.4);
}

body.dark-mode .u-scard {
    background: rgba(30, 41, 59, 0.94) !important;
}

body.dark-mode .u-table-card {
    background: rgba(30, 41, 59, 0.95) !important;
}

body.dark-mode .u-table-top,
body.dark-mode .u-pagination {
    background: rgba(15, 23, 42, 0.95) !important;
}

body.dark-mode .u-table thead th {
    background: rgba(15, 23, 42, 0.96) !important;
}
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>
<div class="u-page-root">

    <!-- ══════════════════════════════════════
         HERO BANNER CON FONDO INSTITUCIONAL
    ══════════════════════════════════════ -->
    <div class="u-hero">
        
        <img
            src="<?php echo e(asset('imagenes/MODULOS/FONDO_USUARIOS.png')); ?>"
            alt="Fondo Usuarios"
            class="u-hero-bg"
            onerror="this.style.display='none'"
        >
        <div class="u-hero-wash"></div>
        <div class="u-hero-deco"></div>

        <div class="u-hero-inner">
            
            <div class="u-hero-left">
                <div class="u-hero-eyebrow">
                    <i class="bi bi-shield-lock-fill"></i>
                    Panel de Seguridad · GAMEA El Alto
                </div>
                <h1 class="u-hero-title">
                    Gestión de <span>Usuarios</span>
                </h1>
                <p class="u-hero-sub">
                    Administra accesos, roles y permisos del sistema de legalización
                </p>
            </div>

            
            <div class="u-hero-actions">
                <a href="<?php echo e(route('users.create')); ?>" class="u-btn u-btn-primary">
                    <i class="bi bi-person-plus-fill"></i>
                    Nuevo Usuario
                </a>
                <div class="u-hero-btn-row">
                    <button class="u-btn u-btn-ghost" onclick="exportUsers()" title="Exportar">
                        <i class="bi bi-download"></i> Exportar
                    </button>
                    <button class="u-btn u-btn-ghost" onclick="importUsers()" title="Importar">
                        <i class="bi bi-upload"></i> Importar
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- ══════════════════════════════════════
         ESTADÍSTICAS
    ══════════════════════════════════════ -->
    <div class="u-stats">

        
        <div class="u-scard c-blue">
            <div class="u-scard-top">
                <div class="u-scard-icon c-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <svg class="u-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,22 12,18 24,20 36,10 48,14 60,6 70,9"
                              fill="none" stroke="#3b82f6" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="u-scard-val"><?php echo e(str_pad($users->count(), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="u-scard-label">Total Usuarios</div>
            <div class="u-scard-foot">
                <i class="bi bi-arrow-up-short u-trend-up"></i>
                <span class="u-trend-up">12%</span>
                <span class="sep"></span>
                <span class="period">vs mes anterior</span>
            </div>
        </div>

        
        <div class="u-scard c-green">
            <div class="u-scard-top">
                <div class="u-scard-icon c-green">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <svg class="u-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,20 12,16 24,18 36,8 48,12 60,5 70,8"
                              fill="none" stroke="#10b981" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="u-scard-val"><?php echo e(str_pad($users->where('estado', 'activo')->count(), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="u-scard-label">Usuarios Activos</div>
            <div class="u-scard-foot">
                <i class="bi bi-arrow-up-short u-trend-up"></i>
                <span class="u-trend-up">8%</span>
                <span class="sep"></span>
                <span class="period">vs mes anterior</span>
            </div>
        </div>

        
        <div class="u-scard c-amber">
            <div class="u-scard-top">
                <div class="u-scard-icon c-amber">
                    <i class="bi bi-person-x-fill"></i>
                </div>
                <svg class="u-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,8 12,12 24,10 36,18 48,14 60,22 70,19"
                              fill="none" stroke="#f59e0b" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="u-scard-val"><?php echo e(str_pad($users->where('estado', 'inactivo')->count(), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="u-scard-label">Usuarios Inactivos</div>
            <div class="u-scard-foot">
                <i class="bi bi-dash u-trend-flat"></i>
                <span class="u-trend-flat">0%</span>
                <span class="sep"></span>
                <span class="period">Sin cambios</span>
            </div>
        </div>

        
        <div class="u-scard c-purple">
            <div class="u-scard-top">
                <div class="u-scard-icon c-purple">
                    <i class="bi bi-shield-check"></i>
                </div>
                <svg class="u-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,14 14,14 28,14 42,14 56,14 70,14"
                              fill="none" stroke="#a78bfa" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"
                              stroke-dasharray="4 3"/>
                </svg>
            </div>
            <div class="u-scard-val"><?php echo e(str_pad(\Spatie\Permission\Models\Role::count(), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="u-scard-label">Roles Disponibles</div>
            <div class="u-scard-foot">
                <i class="bi bi-dash u-trend-flat"></i>
                <span class="u-trend-flat">Estable</span>
                <span class="sep"></span>
                <span class="period">Sin cambios</span>
            </div>
        </div>

    </div>


    <!-- ══════════════════════════════════════
         FILTROS
    ══════════════════════════════════════ -->
    <div class="u-filters">
        <div class="u-search-wrap">
            <i class="bi bi-search"></i>
            <input
                type="text"
                id="searchInput"
                placeholder="Buscar por nombre, email o cargo…"
                onkeyup="filterTable()"
                autocomplete="off"
            >
        </div>

        <select class="u-select" id="filterRole" onchange="filterTable()">
            <option value="">
                <i class="bi bi-people"></i> Todos los roles
            </option>
            <option value="admin">Administrador</option>
            <option value="archivista">Archivista</option>
            <option value="operador">Operador</option>
            <option value="visualizador">Visualizador</option>
        </select>

        <select class="u-select" id="filterStatus" onchange="filterTable()">
            <option value="">Todos los estados</option>
            <option value="activo">Activos</option>
            <option value="inactivo">Inactivos</option>
        </select>

        <div class="u-filter-count" id="filterCount">
            <i class="bi bi-people"></i>
            <strong id="filterCountNum"><?php echo e($users->count()); ?></strong> usuarios encontrados
        </div>
    </div>


    <!-- ══════════════════════════════════════
         TABLA PRINCIPAL
    ══════════════════════════════════════ -->
    <div class="u-table-card">

        
        <div class="u-table-top">
            <div class="u-table-top-left">
                <h3>
                    <i class="bi bi-list-ul"></i>
                    Usuarios Registrados
                </h3>
                <div class="u-chip online">Sistema activo</div>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <button class="u-act view" onclick="window.print()" title="Imprimir lista">
                    <i class="bi bi-printer"></i>
                </button>
                <button class="u-act edit" onclick="exportUsers()" title="Exportar CSV">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                </button>
            </div>
        </div>

        
        <div class="table-responsive">
            <table class="u-table" id="usersTable">
                <thead>
                    <tr>
                        <th class="sortable" onclick="sortTable(0)">
                            ID <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th class="sortable" onclick="sortTable(1)">
                            Usuario <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th>Cargo</th>
                        <th class="sortable" onclick="sortTable(3)">
                            Rol <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th class="sortable" onclick="sortTable(4)">
                            Estado <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th>Acciones</th>
                        <th class="sortable" onclick="sortTable(6)">
                            Registro <i class="bi bi-chevron-expand"></i>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $roleName  = $user->roles->first()->name ?? 'default';
                        $roleClass = in_array($roleName, ['admin','archivista','operador','visualizador'])
                                     ? 'r-' . $roleName : 'r-sinrol';
                        $roleIcon  = match($roleName) {
                            'admin'        => 'shield-lock-fill',
                            'archivista'   => 'folder-fill',
                            'operador'     => 'gear-fill',
                            'visualizador' => 'eye-fill',
                            default        => 'person-fill'
                        };
                    ?>
                    <tr
                        data-role="<?php echo e($roleName); ?>"
                        data-status="<?php echo e($user->estado); ?>"
                        data-search="<?php echo e(strtolower($user->name . ' ' . $user->email . ' ' . $user->cargo)); ?>"
                    >
                        
                        <td>
                            <span class="u-id">#<?php echo e(str_pad($user->id, 2, '0', STR_PAD_LEFT)); ?></span>
                        </td>

                        
                        <td>
                            <div class="u-user-cell">
                                <div class="u-avatar role-<?php echo e($roleName); ?>">
                                    <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

                                    <span class="u-online-dot <?php echo e($user->estado === 'activo' ? 'active' : 'inactive'); ?>"></span>
                                </div>
                                <div>
                                    <span class="u-user-name"><?php echo e(strtoupper($user->name)); ?></span>
                                    <span class="u-user-email"><?php echo e($user->email); ?></span>
                                </div>
                            </div>
                        </td>

                        
                        <td>
                            <?php if($user->cargo): ?>
                                <span class="u-cargo">
                                    <i class="bi bi-briefcase"></i>
                                    <?php echo e(strtoupper($user->cargo)); ?>

                                </span>
                            <?php else: ?>
                                <span style="color:var(--muted);font-size:0.82rem;">—</span>
                            <?php endif; ?>
                        </td>

                        
                        <td>
                            <?php if($user->roles->first()): ?>
                                <span class="u-role <?php echo e($roleClass); ?>">
                                    <i class="bi bi-<?php echo e($roleIcon); ?>"></i>
                                    <?php echo e(ucfirst($roleName)); ?>

                                </span>
                            <?php else: ?>
                                <span class="u-role r-sinrol">
                                    <i class="bi bi-question-circle"></i> Sin rol
                                </span>
                            <?php endif; ?>
                        </td>

                        
                        <td>
                            <span class="u-status <?php echo e($user->estado); ?>">
                                <i class="bi bi-<?php echo e($user->estado === 'activo' ? 'check-circle-fill' : 'x-circle-fill'); ?>"></i>
                                <?php echo e(ucfirst($user->estado)); ?>

                            </span>
                        </td>

                        
                        <td>
                            <div class="u-actions">
                                
                                <a href="<?php echo e(route('users.edit', $user)); ?>"
                                   class="u-act view" title="Ver perfil">
                                    <i class="bi bi-eye"></i>
                                </a>

                                
                                <a href="<?php echo e(route('users.edit', $user)); ?>"
                                   class="u-act edit" title="Editar usuario">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <div class="u-act-sep"></div>

                                
                                <button
                                    type="button"
                                    class="u-act toggle"
                                    onclick="toggleUserStatus(<?php echo e($user->id); ?>, '<?php echo e(ucfirst($user->name)); ?>', '<?php echo e($user->estado); ?>')"
                                    title="<?php echo e($user->estado === 'activo' ? 'Desactivar usuario' : 'Activar usuario'); ?>"
                                >
                                    <i class="bi bi-<?php echo e($user->estado === 'activo' ? 'slash-circle' : 'check-circle'); ?>"></i>
                                </button>

                                
                                <?php if($user->id !== auth()->id()): ?>
                                <button
                                    type="button"
                                    class="u-act trash"
                                    onclick="confirmDeleteUser(<?php echo e($user->id); ?>, '<?php echo e(strtoupper($user->name)); ?>')"
                                    title="Eliminar usuario"
                                >
                                    <i class="bi bi-trash3"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>

                        
                        <td>
                            <span class="u-date-main"><?php echo e($user->created_at->format('d/m/Y')); ?></span>
                            <span class="u-date-rel"><?php echo e($user->created_at->diffForHumans()); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7">
                            <div class="u-empty">
                                <div class="u-empty-icon">
                                    <i class="bi bi-person-slash"></i>
                                </div>
                                <h4>Sin usuarios registrados</h4>
                                <p>Crea el primer usuario para comenzar a gestionar accesos.</p>
                                <a href="<?php echo e(route('users.create')); ?>" class="u-btn u-btn-primary" style="margin-top:0.5rem;">
                                    <i class="bi bi-person-plus-fill"></i> Crear primer usuario
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        
        <div class="u-pagination">
            <div class="u-pagination-info">
                Mostrando <strong id="paginationShowing">1</strong> a
                <strong id="paginationTo"><?php echo e($users->count()); ?></strong> de
                <strong><?php echo e($users->count()); ?></strong> usuarios
            </div>

            <div class="u-pages">
                <button class="u-page-btn" disabled title="Primera página">
                    <i class="bi bi-chevron-double-left"></i>
                </button>
                <button class="u-page-btn" disabled title="Anterior">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="u-page-btn active">1</button>
                <button class="u-page-btn" disabled title="Siguiente">
                    <i class="bi bi-chevron-right"></i>
                </button>
                <button class="u-page-btn" disabled title="Última página">
                    <i class="bi bi-chevron-double-right"></i>
                </button>
            </div>

            <div class="u-per-page-wrap">
                <span>Mostrar</span>
                <select onchange="alert('Implementar paginación server-side')">
                    <option value="10" selected>10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span>por página</span>
            </div>
        </div>
    </div>

</div>


<form id="deleteUserForm" method="POST" style="display:none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
/* ─────────────────────────────────────────
   FILTRO DE TABLA (búsqueda + rol + estado)
───────────────────────────────────────── */
function filterTable() {
    const q      = document.getElementById('searchInput').value.trim().toLowerCase();
    const role   = document.getElementById('filterRole').value;
    const status = document.getElementById('filterStatus').value;
    const rows   = document.querySelectorAll('#usersTable tbody tr[data-role]');

    let visible = 0;

    rows.forEach(row => {
        const matchQ = !q      || row.dataset.search.includes(q);
        const matchR = !role   || row.dataset.role   === role;
        const matchS = !status || row.dataset.status === status;
        const show   = matchQ && matchR && matchS;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    const el = document.getElementById('filterCountNum');
    if (el) el.textContent = visible;
}

/* ─────────────────────────────────────────
   ORDENAMIENTO DE COLUMNAS (básico)
───────────────────────────────────────── */
let sortDir = {};
function sortTable(col) {
    const tbody = document.querySelector('#usersTable tbody');
    const rows  = Array.from(tbody.querySelectorAll('tr[data-role]'));
    sortDir[col] = !sortDir[col];

    rows.sort((a, b) => {
        const va = a.cells[col]?.textContent.trim().toLowerCase() || '';
        const vb = b.cells[col]?.textContent.trim().toLowerCase() || '';
        if (va < vb) return sortDir[col] ? -1 : 1;
        if (va > vb) return sortDir[col] ?  1 : -1;
        return 0;
    });

    rows.forEach(r => tbody.appendChild(r));
}

/* ─────────────────────────────────────────
   ELIMINAR USUARIO
───────────────────────────────────────── */
function confirmDeleteUser(id, name) {
    Swal.fire({
        title: 'Eliminar Usuario',
        html: `
            <div style="text-align:left;">
                <p style="color:#64748b; margin-bottom:14px;">
                    Estás a punto de eliminar permanentemente al usuario:
                </p>
                <div style="
                    background: #f8fafc;
                    border: 1px solid #e2e8f0;
                    border-radius: 10px;
                    padding: 12px 16px;
                    display: flex; align-items: center; gap: 12px;
                    margin-bottom: 16px;
                ">
                    <div style="
                        width:40px; height:40px; border-radius:8px;
                        background: linear-gradient(135deg,#f87171,#dc2626);
                        display:flex; align-items:center; justify-content:center;
                        color:white; font-weight:800; font-size:1rem;
                    ">${name.substring(0,2)}</div>
                    <div>
                        <strong style="color:#1e293b;">${name}</strong>
                    </div>
                </div>
                <div style="
                    background: rgba(239,68,68,0.06);
                    border: 1px solid rgba(239,68,68,0.22);
                    border-radius: 8px; padding: 10px 14px;
                    color: #dc2626; font-size: 0.84rem;
                    display: flex; align-items: center; gap: 8px;
                ">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Esta acción es <strong>irreversible</strong>.</span>
                </div>
            </div>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash3"></i>&nbsp; Eliminar definitivamente',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' },
        showLoaderOnConfirm: true,
        preConfirm: () => new Promise(resolve => {
            setTimeout(() => {
                const form = document.getElementById('deleteUserForm');
                form.action = `/users/${id}`;
                form.submit();
                resolve();
            }, 600);
        }),
        allowOutsideClick: () => !Swal.isLoading()
    });
}

/* ─────────────────────────────────────────
   TOGGLE ESTADO
───────────────────────────────────────── */
function toggleUserStatus(id, name, currentStatus) {
    const isActive = currentStatus === 'activo';
    const action   = isActive ? 'desactivar' : 'activar';
    const color    = isActive ? '#d97706' : '#059669';
    const icon     = isActive ? 'slash-circle' : 'check-circle';

    Swal.fire({
        title: `${isActive ? 'Desactivar' : 'Activar'} Usuario`,
        html: `
            <p style="color:#64748b;">
                ¿Confirmas que deseas <strong>${action}</strong> al usuario
                <strong style="color:#1e293b;">"${name}"</strong>?
            </p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: color,
        cancelButtonColor: '#64748b',
        confirmButtonText: `<i class="bi bi-${icon}"></i>&nbsp; Sí, ${action}`,
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' },
        showLoaderOnConfirm: true,
        preConfirm: () => new Promise(resolve => {
            setTimeout(() => {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/users/${id}/toggle-estado`;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                    <input type="hidden" name="_method" value="PATCH">
                `;
                document.body.appendChild(form);
                form.submit();
                resolve();
            }, 500);
        }),
        allowOutsideClick: () => !Swal.isLoading()
    });
}

/* ─────────────────────────────────────────
   EXPORT / IMPORT (stubs)
───────────────────────────────────────── */
function exportUsers() {
    Swal.fire({
        icon: 'info',
        title: 'Exportar Usuarios',
        text: 'Implementa aquí la ruta de exportación (CSV / Excel).',
        confirmButtonColor: '#2563eb',
        customClass: { popup: 'rounded-4' }
    });
}

function importUsers() {
    Swal.fire({
        icon: 'info',
        title: 'Importar Usuarios',
        text: 'Implementa aquí el modal de importación masiva.',
        confirmButtonColor: '#2563eb',
        customClass: { popup: 'rounded-4' }
    });
}

/* ─────────────────────────────────────────
   ALERTAS DE SESIÓN (SweetAlert2)
───────────────────────────────────────── */
<?php if(session('success')): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
        html: '<?php echo e(session('success')); ?>',
        confirmButtonColor: '#059669',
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

<?php if($errors->any()): ?>
    Swal.fire({
        icon: 'error',
        title: 'Errores de validación',
        html: `<ul style="text-align:left;color:#64748b;margin:0;padding-left:1.2rem;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($e); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>`,
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
<?php endif; ?>
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/users/index.blade.php ENDPATH**/ ?>