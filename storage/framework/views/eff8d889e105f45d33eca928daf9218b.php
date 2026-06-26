

<?php $__env->startSection('title', 'Gestión de Roles — Seguridad GAMEA'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
/* ============================================================
   TOKENS DE DISEÑO PARA ROLES
============================================================ */
:root {
    --r-blue:       #2563eb;
    --r-blue-lt:    #3b82f6;
    --r-indigo:     #4f46e5;
    --r-purple:     #7c3aed;
    --r-violet:     #8b5cf6;
    --r-green:      #059669;
    --r-emerald:    #10b981;
    --r-amber:      #d97706;
    --r-amber-lt:   #f59e0b;
    --r-red:        #dc2626;
    --r-red-lt:     #ef4444;
    --r-slate:      #475569;
    --r-rad-xl:     20px;
    --r-rad-lg:     14px;
    --r-rad-md:     10px;
    --r-rad-sm:     7px;
    --r-ease:       cubic-bezier(0.4, 0, 0.2, 1);
    --r-shadow:     0 4px 24px rgba(0,0,0,0.07);
    --r-shadow-lg:  0 12px 48px rgba(0,0,0,0.12);
}

/* ============================================================
   HERO BANNER — IDENTIDAD VISUAL DE ROLES
============================================================ */
.r-hero {
    position: relative;
    border-radius: var(--r-rad-xl);
    overflow: hidden;
    margin-bottom: 1.5rem;
    min-height: 180px;
    display: flex;
    align-items: center;
}

.r-hero-bg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 55%;
    z-index: 0;
}

/* Overlay con gradiente institucional */
.r-hero-wash {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        115deg,
        rgba(79,70,229,0.88)  0%,
        rgba(124,58,237,0.72) 45%,
        rgba(79,70,229,0.25)  100%
    );
    z-index: 1;
}

/* Ornamento decorativo */
.r-hero-deco {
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

.r-hero-inner {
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

.r-hero-left {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}

.r-hero-eyebrow {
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

.r-hero-eyebrow i { font-size: 0.8rem; color: #c4b5fd; }

.r-hero-title {
    font-size: 2rem;
    font-weight: 900;
    color: #ffffff;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 20px rgba(0,0,0,0.4);
    margin: 0;
}

.r-hero-title span {
    background: linear-gradient(90deg, #c4b5fd, #f0abfc);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.r-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.65);
    margin: 0;
    letter-spacing: 0.1px;
}

.r-hero-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
}

/* Botones del hero */
.r-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 0.65rem 1.4rem;
    border-radius: var(--r-rad-md);
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    text-decoration: none;
    border: none;
    transition: all 0.25s var(--r-ease);
    white-space: nowrap;
}

.r-btn-primary {
    background: linear-gradient(135deg, #ffffff 0%, #ede9fe 100%);
    color: var(--r-purple);
    box-shadow: 0 4px 18px rgba(0,0,0,0.22);
}

.r-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.28);
    color: var(--r-indigo);
}

.r-btn-ghost {
    background: rgba(255,255,255,0.12);
    border: 1.5px solid rgba(255,255,255,0.3);
    color: rgba(255,255,255,0.88);
    backdrop-filter: blur(6px);
}

.r-btn-ghost:hover {
    background: rgba(255,255,255,0.2);
    color: white;
    border-color: rgba(255,255,255,0.5);
}

/* ============================================================
   STAT CARDS PREMIUM — 4 COLUMNAS
============================================================ */
.r-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.r-scard {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-rad-lg);
    padding: 1.25rem 1.4rem;
    display: flex;
    flex-direction: column;
    gap: 0;
    box-shadow: var(--r-shadow);
    transition: all 0.28s var(--r-ease);
    overflow: hidden;
    position: relative;
}

/* Acento lateral de color */
.r-scard::after {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    border-radius: 4px 0 0 4px;
}

.r-scard.c-blue::after   { background: linear-gradient(180deg, var(--r-blue), var(--r-blue-lt)); }
.r-scard.c-green::after  { background: linear-gradient(180deg, var(--r-green), var(--r-emerald)); }
.r-scard.c-amber::after  { background: linear-gradient(180deg, var(--r-amber), var(--r-amber-lt)); }
.r-scard.c-purple::after { background: linear-gradient(180deg, var(--r-purple), var(--r-violet)); }

.r-scard:hover {
    transform: translateY(-4px);
    box-shadow: var(--r-shadow-lg);
    border-color: transparent;
}

.r-scard-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 0.9rem;
}

.r-scard-icon {
    width: 46px;
    height: 46px;
    border-radius: var(--r-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
    flex-shrink: 0;
}

.r-scard-icon.c-blue   { background: linear-gradient(135deg, var(--r-blue-lt), var(--r-blue)); box-shadow: 0 4px 14px rgba(37,99,235,0.35); }
.r-scard-icon.c-green  { background: linear-gradient(135deg, var(--r-emerald), var(--r-green)); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
.r-scard-icon.c-amber  { background: linear-gradient(135deg, var(--r-amber-lt), var(--r-amber)); box-shadow: 0 4px 14px rgba(245,158,11,0.35); }
.r-scard-icon.c-purple { background: linear-gradient(135deg, var(--r-violet), var(--r-purple)); box-shadow: 0 4px 14px rgba(124,58,237,0.35); }

.r-scard-spark { opacity: 0.55; }

.r-scard-val {
    font-size: 2.2rem;
    font-weight: 900;
    color: var(--text);
    line-height: 1;
    margin-bottom: 3px;
    letter-spacing: -1px;
}

.r-scard-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--muted);
    margin-bottom: 0.75rem;
}

.r-scard-foot {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}

.r-trend-up   { color: var(--r-emerald); }
.r-trend-down { color: var(--r-red-lt); }
.r-trend-flat { color: var(--muted); }

.r-scard-foot span.sep {
    width: 1px; height: 12px;
    background: var(--border);
    display: inline-block;
}

.r-scard-foot .period {
    color: var(--muted);
    font-weight: 400;
}

/* ============================================================
   BARRA DE BÚSQUEDA
============================================================ */
.r-filters {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1.25rem;
    flex-wrap: wrap;
    align-items: center;
}

.r-search-wrap {
    position: relative;
    flex: 1;
    min-width: 260px;
}

.r-search-wrap i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 0.95rem;
    pointer-events: none;
}

.r-search-wrap input {
    width: 100%;
    padding: 0.72rem 1rem 0.72rem 2.8rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--r-rad-md);
    font-size: 0.88rem;
    color: var(--text);
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s;
}

.r-search-wrap input:focus {
    border-color: var(--r-purple);
    box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
    background: var(--surface);
}

.r-filter-count {
    padding: 0.5rem 1.1rem;
    background: var(--bg-page);
    border: 2px solid var(--border);
    border-radius: var(--r-rad-md);
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--muted);
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 6px;
}

.r-filter-count i { color: var(--r-purple); }

/* ============================================================
   TABLA PREMIUM DE ROLES
============================================================ */
.r-table-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-rad-xl);
    overflow: hidden;
    box-shadow: var(--r-shadow);
}

.r-table-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(90deg, var(--bg-page) 0%, var(--surface) 100%);
}

.r-table-top-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.r-table-top-left h3 {
    font-size: 0.97rem;
    font-weight: 800;
    color: var(--text);
    margin: 0;
}

.r-table-top-left h3 i {
    color: var(--r-purple);
    margin-right: 4px;
}

.r-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.3px;
}

.r-chip.secure {
    background: rgba(124,58,237,0.12);
    color: var(--r-purple);
    border: 1px solid rgba(124,58,237,0.25);
}

.r-chip.secure::before {
    content: '';
    width: 6px; height: 6px;
    background: var(--r-violet);
    border-radius: 50%;
    animation: r-blink 2s ease infinite;
}

@keyframes r-blink {
    0%,100% { opacity: 1; }
    50%      { opacity: 0.3; }
}

.r-table {
    width: 100%;
    border-collapse: collapse;
}

.r-table thead th {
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

.r-table thead th.sortable {
    cursor: pointer;
    user-select: none;
}

.r-table thead th.sortable:hover { color: var(--r-purple); }
.r-table thead th.sortable i { font-size: 0.65rem; opacity: 0.4; margin-left: 4px; }

.r-table tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background 0.18s;
}

.r-table tbody tr:last-child { border-bottom: none; }

.r-table tbody tr:hover {
    background: linear-gradient(90deg,
        rgba(124,58,237,0.035) 0%,
        rgba(139,92,246,0.025) 100%
    );
}

.r-table tbody td {
    padding: 0.95rem 1.25rem;
    vertical-align: middle;
    font-size: 0.88rem;
    color: var(--text);
}

/* ID monospace */
.r-id {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-size: 0.8rem;
    color: var(--muted);
    background: var(--bg-page);
    border: 1px solid var(--border);
    padding: 3px 8px;
    border-radius: 6px;
    font-weight: 700;
}

/* Avatar de rol */
.r-role-avatar {
    width: 48px;
    height: 48px;
    border-radius: var(--r-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1rem;
    color: white;
    position: relative;
    flex-shrink: 0;
    letter-spacing: 0.5px;
}

.r-role-avatar.role-admin       { background: linear-gradient(135deg, #f87171, #dc2626); box-shadow: 0 4px 14px rgba(239,68,68,0.35); }
.r-role-avatar.role-archivista  { background: linear-gradient(135deg, #60a5fa, #2563eb); box-shadow: 0 4px 14px rgba(37,99,235,0.35); }
.r-role-avatar.role-operador    { background: linear-gradient(135deg, #34d399, #059669); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
.r-role-avatar.role-visualizador{ background: linear-gradient(135deg, #a78bfa, #7c3aed); box-shadow: 0 4px 14px rgba(124,58,237,0.35); }
.r-role-avatar.role-default     { background: linear-gradient(135deg, #94a3b8, #475569); box-shadow: 0 4px 14px rgba(71,85,105,0.35); }

.r-role-cell { display: flex; align-items: center; gap: 12px; }

.r-role-name {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--text);
    display: block;
    letter-spacing: 0.1px;
}

.r-role-meta {
    font-size: 0.75rem;
    color: var(--muted);
    display: block;
    margin-top: 1px;
}

/* Badge de permisos */
.r-perm-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 30px;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.3px;
}

.r-perm-badge.high {
    background: rgba(16,185,129,0.12);
    color: var(--r-green);
    border: 1px solid rgba(16,185,129,0.28);
}

.r-perm-badge.medium {
    background: rgba(245,158,11,0.12);
    color: var(--r-amber);
    border: 1px solid rgba(245,158,11,0.28);
}

.r-perm-badge.low {
    background: rgba(100,116,139,0.12);
    color: var(--r-slate);
    border: 1px solid rgba(100,116,139,0.28);
}

/* Contador de usuarios */
.r-user-count {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.88rem;
    color: var(--text);
    font-weight: 600;
}

.r-user-count i {
    color: var(--r-purple);
    font-size: 0.9rem;
}

/* Fecha */
.r-date-main  { font-size: 0.84rem; color: var(--text); font-weight: 600; }
.r-date-rel   { font-size: 0.72rem; color: var(--muted); margin-top: 1px; display: block; }

/* ============================================================
   BOTONES DE ACCIÓN
============================================================ */
.r-actions { display: flex; gap: 7px; align-items: center; }

.r-act {
    width: 34px; height: 34px;
    border-radius: var(--r-rad-sm);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.22s var(--r-ease);
    border: none;
    text-decoration: none;
    flex-shrink: 0;
}

.r-act.edit   { background: rgba(245,158,11,0.09); color: var(--r-amber);  border: 1px solid rgba(245,158,11,0.22); }
.r-act.trash  { background: rgba(239,68,68,0.09);  color: var(--r-red-lt); border: 1px solid rgba(239,68,68,0.22); }

.r-act:hover { transform: translateY(-2px); color: white; }
.r-act.edit:hover   { background: var(--r-amber);  box-shadow: 0 4px 14px rgba(245,158,11,0.35); }
.r-act.trash:hover  { background: var(--r-red-lt); box-shadow: 0 4px 14px rgba(239,68,68,0.35); }

/* ============================================================
   EMPTY STATE
============================================================ */
.r-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 4rem 2rem;
    gap: 0.75rem;
    text-align: center;
}

.r-empty-icon {
    width: 72px; height: 72px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(124,58,237,0.08), rgba(139,92,246,0.08));
    border: 2px dashed rgba(124,58,237,0.2);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem;
    color: rgba(124,58,237,0.3);
    margin-bottom: 0.5rem;
}

.r-empty h4 { font-size: 1rem; font-weight: 800; color: var(--text); margin: 0; }
.r-empty p  { font-size: 0.84rem; color: var(--muted); margin: 0; }

/* ============================================================
   RESPONSIVE
============================================================ */
@media (max-width: 1100px) {
    .r-stats { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 768px) {
    .r-stats { grid-template-columns: 1fr; }

    .r-hero-inner { padding: 1.5rem; }
    .r-hero-title { font-size: 1.5rem; }

    .r-filters { flex-direction: column; }
    .r-search-wrap { width: 100%; }

    .r-table thead th:nth-child(3),
    .r-table tbody td:nth-child(3) { display: none; }
}

/* ============================================================
   FONDO PRINCIPAL DETRAS
============================================================ */
.r-page-root {
    position: relative;
    max-width: 100%;
    padding: 0;
}

.r-page-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("<?php echo e(asset('imagenes/MODULOS/FONDO_USUARIOS.png')); ?>");
    background-size: cover;
    background-position: center 55%;
    background-repeat: no-repeat;
    opacity: 0.14;
    z-index: 0;
    pointer-events: none;
}

.r-page-root > * {
    position: relative;
    z-index: 1;
}

.r-hero { z-index: 2; }

/* Glassmorphism en cards */
.r-scard {
    background: rgba(255, 255, 255, 0.91) !important;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

.r-table-card {
    background: rgba(255, 255, 255, 0.93) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.r-table-top {
    background: rgba(248, 250, 252, 0.95) !important;
}

.r-table thead th {
    background: rgba(240, 245, 251, 0.96) !important;
}

.r-search-wrap input {
    background: rgba(255, 255, 255, 0.92) !important;
    backdrop-filter: blur(6px);
}

.r-filter-count {
    background: rgba(240, 245, 251, 0.92) !important;
    backdrop-filter: blur(6px);
}

/* ============================================================
   MODO OSCURO
============================================================ */
[data-dark="true"] .r-hero-wash,
body.dark-mode .r-hero-wash {
    background: linear-gradient(
        115deg,
        rgba(30,27,75,0.92) 0%,
        rgba(76,29,149,0.78) 50%,
        rgba(30,27,75,0.30) 100%
    );
}

body.dark-mode .r-page-root::before {
    opacity: 0.06;
    filter: brightness(0.4);
}

body.dark-mode .r-scard {
    background: rgba(30, 41, 59, 0.94) !important;
}

body.dark-mode .r-table-card {
    background: rgba(30, 41, 59, 0.95) !important;
}

body.dark-mode .r-table-top {
    background: rgba(15, 23, 42, 0.95) !important;
}

body.dark-mode .r-table thead th {
    background: rgba(15, 23, 42, 0.96) !important;
}
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>
<div class="r-page-root">

    <!-- ══════════════════════════════════════
         FONDO PRINIPAL DE TITULO
    ══════════════════════════════════════ -->
    <div class="r-hero">
        <img
            src="<?php echo e(asset('imagenes/MODULOS/FONDO_ROLES.jpg')); ?>"
            alt="Fondo Roles"
            class="r-hero-bg"
            onerror="this.style.display='none'"
        >
        <div class="r-hero-wash"></div>
        <div class="r-hero-deco"></div>

        <div class="r-hero-inner">
            <div class="r-hero-left">
                <div class="r-hero-eyebrow">
                    <i class="bi bi-shield-lock-fill"></i>
                    Panel de Seguridad · GAMEA El Alto
                </div>
                <h1 class="r-hero-title">
                    Gestión de <span>Roles</span>
                </h1>
                <p class="r-hero-sub">
                    Administra permisos y niveles de acceso del sistema
                </p>
            </div>

            <div class="r-hero-actions">
                <a href="<?php echo e(route('admin.roles.create')); ?>" class="r-btn r-btn-primary">
                    <i class="bi bi-plus-circle-fill"></i>
                    Nuevo Rol
                </a>
                <div style="display:flex; gap:10px;">
                    <button class="r-btn r-btn-ghost" onclick="exportRoles()" title="Exportar">
                        <i class="bi bi-download"></i> Exportar
                    </button>
                    <button class="r-btn r-btn-ghost" onclick="window.print()" title="Imprimir">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- ══════════════════════════════════════
         ESTADÍSTICAS PREMIUM
    ══════════════════════════════════════ -->
    <div class="r-stats">

        
        <div class="r-scard c-blue">
            <div class="r-scard-top">
                <div class="r-scard-icon c-blue">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <svg class="r-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,20 12,16 24,18 36,10 48,14 60,8 70,12"
                              fill="none" stroke="#3b82f6" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="r-scard-val"><?php echo e(str_pad($roles->count(), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="r-scard-label">Total Roles</div>
            <div class="r-scard-foot">
                <i class="bi bi-arrow-up-short r-trend-up"></i>
                <span class="r-trend-up">Estable</span>
                <span class="sep"></span>
                <span class="period">Sistema activo</span>
            </div>
        </div>

        
        <div class="r-scard c-green">
            <div class="r-scard-top">
                <div class="r-scard-icon c-green">
                    <i class="bi bi-key-fill"></i>
                </div>
                <svg class="r-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,18 12,14 24,16 36,8 48,12 60,6 70,10"
                              fill="none" stroke="#10b981" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="r-scard-val"><?php echo e(str_pad(\Spatie\Permission\Models\Permission::count(), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="r-scard-label">Total Permisos</div>
            <div class="r-scard-foot">
                <i class="bi bi-check-circle r-trend-up"></i>
                <span class="r-trend-up">Configurados</span>
                <span class="sep"></span>
                <span class="period">Sistema completo</span>
            </div>
        </div>

        
        <div class="r-scard c-amber">
            <div class="r-scard-top">
                <div class="r-scard-icon c-amber">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <svg class="r-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,22 12,18 24,20 36,12 48,16 60,10 70,14"
                              fill="none" stroke="#f59e0b" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="r-scard-val"><?php echo e(str_pad(\App\Models\User::where('estado', 'activo')->count(), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="r-scard-label">Usuarios Activos</div>
            <div class="r-scard-foot">
                <i class="bi bi-arrow-up-short r-trend-up"></i>
                <span class="r-trend-up">Conectados</span>
                <span class="sep"></span>
                <span class="period">En línea</span>
            </div>
        </div>

        
        <div class="r-scard c-purple">
            <div class="r-scard-top">
                <div class="r-scard-icon c-purple">
                    <i class="bi bi-shield-fill-check"></i>
                </div>
                <svg class="r-scard-spark" width="70" height="28" viewBox="0 0 70 28">
                    <polyline points="0,14 14,14 28,14 42,14 56,14 70,14"
                              fill="none" stroke="#a78bfa" stroke-width="2.5"
                              stroke-linecap="round" stroke-linejoin="round"
                              stroke-dasharray="4 3"/>
                </svg>
            </div>
            <div class="r-scard-val"><?php echo e(str_pad($roles->sum(fn($r) => $r->permissions->count()), 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="r-scard-label">Permisos Asignados</div>
            <div class="r-scard-foot">
                <i class="bi bi-check2-all r-trend-up"></i>
                <span class="r-trend-up">Distribuidos</span>
                <span class="sep"></span>
                <span class="period">En roles activos</span>
            </div>
        </div>

    </div>


    <!-- ══════════════════════════════════════
         BARRA DE BÚSQUEDA
    ══════════════════════════════════════ -->
    <div class="r-filters">
        <div class="r-search-wrap">
            <i class="bi bi-search"></i>
            <input
                type="text"
                id="searchInput"
                placeholder="Buscar rol por nombre, ID o permisos…"
                onkeyup="filterTable()"
                autocomplete="off"
            >
        </div>

        <div class="r-filter-count" id="filterCount">
            <i class="bi bi-person-badge"></i>
            <strong id="filterCountNum"><?php echo e($roles->count()); ?></strong> roles encontrados
        </div>
    </div>


    <!-- ══════════════════════════════════════
         TABLA PRINCIPAL DE ROLES
    ══════════════════════════════════════ -->
    <div class="r-table-card">

        <div class="r-table-top">
            <div class="r-table-top-left">
                <h3>
                    <i class="bi bi-list-ul"></i>
                    Roles Registrados
                </h3>
                <div class="r-chip secure">Sistema seguro</div>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                <button class="r-act edit" onclick="window.print()" title="Imprimir lista">
                    <i class="bi bi-printer"></i>
                </button>
                <button class="r-act trash" onclick="exportRoles()" title="Exportar CSV">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="r-table" id="rolesTable">
                <thead>
                    <tr>
                        <th class="sortable" onclick="sortTable(0)">
                            ID <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th class="sortable" onclick="sortTable(1)">
                            Rol <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th class="sortable" onclick="sortTable(2)">
                            Permisos <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th class="sortable" onclick="sortTable(3)">
                            Usuarios <i class="bi bi-chevron-expand"></i>
                        </th>
                        <th>Acciones</th>
                        <th class="sortable" onclick="sortTable(5)">
                            Registro <i class="bi bi-chevron-expand"></i>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $roleClass = in_array(strtolower($role->name), ['admin','archivista','operador','visualizador'])
                                     ? 'role-' . strtolower($role->name) : 'role-default';
                        $permCount = $role->permissions->count();
                        $permLevel = $permCount > 10 ? 'high' : ($permCount > 4 ? 'medium' : 'low');
                    ?>
                    <tr data-search="<?php echo e(strtolower($role->name . ' ' . $role->id . ' ' . $role->guard_name)); ?>">
                        
                        <td>
                            <span class="r-id">#<?php echo e(str_pad($role->id, 2, '0', STR_PAD_LEFT)); ?></span>
                        </td>

                        
                        <td>
                            <div class="r-role-cell">
                                <div class="r-role-avatar <?php echo e($roleClass); ?>">
                                    <?php echo e(strtoupper(substr($role->name, 0, 2))); ?>

                                </div>
                                <div>
                                    <span class="r-role-name"><?php echo e(ucfirst($role->name)); ?></span>
                                    <span class="r-role-meta">Guard: <?php echo e($role->guard_name); ?></span>
                                </div>
                            </div>
                        </td>

                        
                        <td>
                            <span class="r-perm-badge <?php echo e($permLevel); ?>">
                                <i class="bi bi-key-fill"></i>
                                <?php echo e($permCount); ?> permisos
                            </span>
                        </td>

                        
                        <td>
                            <span class="r-user-count">
                                <i class="bi bi-people-fill"></i>
                                <?php echo e($role->users->count()); ?> usuarios
                            </span>
                        </td>

                        
                        <td>
                            <div class="r-actions">
                                <a href="<?php echo e(route('admin.roles.edit', $role)); ?>"
                                   class="r-act edit" title="Editar rol">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>

                                <?php if($role->name !== 'admin'): ?>
                                <button
                                    type="button"
                                    class="r-act trash"
                                    onclick="confirmDeleteRole(<?php echo e($role->id); ?>, '<?php echo e(ucfirst($role->name)); ?>', <?php echo e($role->users->count()); ?>)"
                                    title="Eliminar rol"
                                >
                                    <i class="bi bi-trash3-fill"></i>
                                </button>
                                <?php else: ?>
                                <button
                                    type="button"
                                    class="r-act trash"
                                    disabled
                                    title="No se puede eliminar el rol administrador"
                                    style="opacity:0.3; cursor:not-allowed;"
                                >
                                    <i class="bi bi-lock-fill"></i>
                                </button>
                                <?php endif; ?>
                            </div>
                        </td>

                        
                        <td>
                            <span class="r-date-main"><?php echo e($role->created_at->format('d/m/Y')); ?></span>
                            <span class="r-date-rel"><?php echo e($role->created_at->diffForHumans()); ?></span>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6">
                            <div class="r-empty">
                                <div class="r-empty-icon">
                                    <i class="bi bi-person-badge"></i>
                                </div>
                                <h4>Sin roles registrados</h4>
                                <p>Crea el primer rol para comenzar a gestionar permisos del sistema.</p>
                                <a href="<?php echo e(route('admin.roles.create')); ?>" class="r-btn r-btn-primary" style="margin-top:0.5rem;">
                                    <i class="bi bi-plus-circle-fill"></i> Crear primer rol
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>


<form id="deleteRoleForm" method="POST" style="display:none;">
    <?php echo csrf_field(); ?>
    <?php echo method_field('DELETE'); ?>
</form>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
/* ─────────────────────────────────────────
   FILTRO DE TABLA (búsqueda)
───────────────────────────────────────── */
function filterTable() {
    const q    = document.getElementById('searchInput').value.trim().toLowerCase();
    const rows = document.querySelectorAll('#rolesTable tbody tr[data-search]');

    let visible = 0;

    rows.forEach(row => {
        const show = !q || row.dataset.search.includes(q);
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    const el = document.getElementById('filterCountNum');
    if (el) el.textContent = visible;
}

/* ─────────────────────────────────────────
   ORDENAMIENTO DE COLUMNAS
───────────────────────────────────────── */
let sortDir = {};
function sortTable(col) {
    const tbody = document.querySelector('#rolesTable tbody');
    const rows  = Array.from(tbody.querySelectorAll('tr[data-search]'));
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
   ELIMINAR ROL
───────────────────────────────────────── */
function confirmDeleteRole(id, name, userCount) {
    let warningHTML = `
        <div style="text-align:left;">
            <p style="color:#64748b; margin-bottom:14px;">
                Estás a punto de eliminar el rol:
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
                    background: linear-gradient(135deg,#a78bfa,#7c3aed);
                    display:flex; align-items:center; justify-content:center;
                    color:white; font-weight:800; font-size:1rem;
                ">${name.substring(0,2)}</div>
                <div>
                    <strong style="color:#1e293b;">${name}</strong>
                </div>
            </div>`;

    if (userCount > 0) {
        warningHTML += `
            <div style="
                background: rgba(239,68,68,0.06);
                border: 1px solid rgba(239,68,68,0.22);
                border-radius: 8px; padding: 10px 14px;
                color: #dc2626; font-size: 0.84rem;
                display: flex; align-items: center; gap: 8px;
                margin-bottom: 12px;
            ">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>Este rol tiene <strong>${userCount} usuario(s)</strong> asignado(s). Al eliminarlo, perderán estos permisos.</span>
            </div>`;
    }

    warningHTML += `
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
        </div>`;

    Swal.fire({
        title: 'Eliminar Rol',
        html: warningHTML,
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
                const form = document.getElementById('deleteRoleForm');
                form.action = `/admin/roles/${id}`;
                form.submit();
                resolve();
            }, 600);
        }),
        allowOutsideClick: () => !Swal.isLoading()
    });
}

/* ─────────────────────────────────────────
   EXPORTAR ROLES
───────────────────────────────────────── */
function exportRoles() {
    const rows = document.querySelectorAll('#rolesTable tbody tr[data-search]');
    let csv = 'ID,Rol,Guard,Permisos,Usuarios,Fecha\n';
    
    rows.forEach(row => {
        if (row.style.display === 'none') return;
        const cells = row.querySelectorAll('td');
        csv += [
            cells[0].textContent.trim(),
            cells[1].querySelector('.r-role-name')?.textContent.trim() || '',
            cells[1].querySelector('.r-role-meta')?.textContent.trim() || '',
            cells[2].textContent.trim(),
            cells[3].textContent.trim(),
            cells[5].querySelector('.r-date-main')?.textContent.trim() || ''
        ].map(v => `"${v.replace(/"/g, '""')}"`).join(',') + '\n';
    });

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `roles_${new Date().toISOString().slice(0,10)}.csv`;
    link.click();

    Swal.fire({
        icon: 'success',
        title: '¡Exportación exitosa!',
        text: 'El archivo CSV ha sido descargado.',
        confirmButtonColor: '#059669',
        customClass: { popup: 'rounded-4' },
        timer: 2500,
        timerProgressBar: true,
        showConfirmButton: false
    });
}

/* ─────────────────────────────────────────
   ALERTAS DE SESIÓN
───────────────────────────────────────── */
<?php if(session('success')): ?>
    Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
        html: <?php echo json_encode(session('success'), 15, 512) ?>,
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
        html: <?php echo json_encode(session('error'), 15, 512) ?>,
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
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/adminlte/roles/index.blade.php ENDPATH**/ ?>