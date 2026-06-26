@extends('layouts.app-moderno')

@section('title', 'Crear Nuevo Rol — Seguridad GAMEA')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
/* ============================================================
   TOKENS DE DISEÑO — ROLES (VIOLETA/ÍNDIGO)
============================================================ */
:root {
    --r-blue:       #2563eb;
    --r-blue-lt:    #3b82f6;
    --r-indigo:     #4f46e5;
    --r-purple:     #7c3aed;
    --r-purple-lt:  #8b5cf6;
    --r-violet:     #a78bfa;
    --r-green:      #059669;
    --r-emerald:    #10b981;
    --r-emerald-lt: #34d399;
    --r-amber:      #d97706;
    --r-amber-lt:   #f59e0b;
    --r-red:        #dc2626;
    --r-red-lt:     #ef4444;
    --r-cyan:       #06b6d4;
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
   FONDO INSTITUCIONAL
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
    background-image: url("{{ asset('imagenes/MODULOS/FONDO_USUARIOS.png') }}");
    background-size: cover;
    background-position: center 55%;
    background-repeat: no-repeat;
    opacity: 0.14;
    z-index: 0;
    pointer-events: none;
    filter: hue-rotate(240deg) saturate(0.6);
}

.r-page-root > * {
    position: relative;
    z-index: 1;
}

/* ============================================================
   HERO BANNER — TEMA VIOLETA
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
    filter: hue-rotate(240deg) saturate(0.6) brightness(0.7);
}

.r-hero-wash {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        115deg,
        rgba(76,29,149,0.90)  0%,
        rgba(124,58,237,0.72) 45%,
        rgba(79,70,229,0.25)  100%
    );
    z-index: 1;
}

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

/* Línea scanner superior */
.r-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--r-purple), var(--r-blue), var(--r-purple));
    background-size: 200% 100%;
    animation: r-scanner 3s linear infinite;
    z-index: 4;
}

@keyframes r-scanner {
    0%   { background-position: 0% 50%; }
    100% { background-position: 200% 50%; }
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
}

.r-hero-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
}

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
   LAYOUT PRINCIPAL
============================================================ */
.r-form-layout {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 1.5rem;
    margin-bottom: 100px;
}

.r-form-main {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.r-form-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    position: sticky;
    top: 20px;
    align-self: start;
}

/* ============================================================
   FORM CARDS
============================================================ */
.r-form-card {
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border);
    border-radius: var(--r-rad-xl);
    overflow: hidden;
    box-shadow: var(--r-shadow);
    transition: all 0.3s var(--r-ease);
}

.r-form-card:hover {
    box-shadow: var(--r-shadow-lg);
}

.r-form-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(90deg, var(--bg-page) 0%, var(--surface) 100%);
}

.r-form-card-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.r-form-card-icon {
    width: 42px;
    height: 42px;
    border-radius: var(--r-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    color: white;
    flex-shrink: 0;
}

.r-form-card-icon.c-purple { background: linear-gradient(135deg, var(--r-purple-lt), var(--r-purple)); box-shadow: 0 4px 14px rgba(124,58,237,0.35); }
.r-form-card-icon.c-blue   { background: linear-gradient(135deg, var(--r-blue-lt), var(--r-blue)); box-shadow: 0 4px 14px rgba(37,99,235,0.35); }
.r-form-card-icon.c-green  { background: linear-gradient(135deg, var(--r-emerald-lt), var(--r-green)); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
.r-form-card-icon.c-amber  { background: linear-gradient(135deg, var(--r-amber-lt), var(--r-amber)); box-shadow: 0 4px 14px rgba(245,158,11,0.35); }

.r-form-card-title {
    font-size: 0.97rem;
    font-weight: 800;
    color: var(--text);
    margin: 0;
}

.r-form-card-subtitle {
    font-size: 0.72rem;
    color: var(--muted);
    margin: 2px 0 0 0;
}

.r-form-card-body {
    padding: 1.5rem;
}

/* ============================================================
   INPUTS PREMIUM
============================================================ */
.r-field {
    margin-bottom: 1.1rem;
}

.r-field:last-child { margin-bottom: 0; }

.r-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.r-label i { color: var(--r-purple); font-size: 0.82rem; }
.r-label .required { color: var(--r-red-lt); font-weight: 800; }

.r-input-wrap {
    position: relative;
}

.r-input-wrap i.r-input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 0.95rem;
    pointer-events: none;
    transition: color 0.2s;
    z-index: 2;
}

.r-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.6rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--r-rad-md);
    font-size: 0.88rem;
    color: var(--text);
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s var(--r-ease);
}

.r-input:focus {
    border-color: var(--r-purple);
    box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
    background: var(--surface);
}

.r-input-wrap:focus-within i.r-input-icon {
    color: var(--r-purple);
}

.r-input::placeholder {
    color: var(--muted);
    font-size: 0.84rem;
}

.r-input.is-valid {
    border-color: var(--r-emerald);
    background: rgba(16,185,129,0.02);
}

.r-input.is-invalid {
    border-color: var(--r-red-lt);
    background: rgba(239,68,68,0.02);
}

/* Validación indicator */
.r-validation-indicator {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1rem;
    opacity: 0;
    transition: opacity 0.2s;
}

.r-input.is-valid ~ .r-validation-indicator.valid,
.r-input.is-invalid ~ .r-validation-indicator.invalid {
    opacity: 1;
}

.r-validation-indicator.valid { color: var(--r-emerald); }
.r-validation-indicator.invalid { color: var(--r-red-lt); }

.r-hint {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    color: var(--muted);
    margin-top: 0.4rem;
}

.r-hint i { color: var(--r-purple); font-size: 0.75rem; }

.r-validation-msg {
    font-size: 0.72rem;
    margin-top: 0.35rem;
    display: none;
    align-items: center;
    gap: 5px;
    font-weight: 600;
}

.r-validation-msg.show { display: flex; }
.r-validation-msg.error { color: var(--r-red-lt); }
.r-validation-msg.success { color: var(--r-emerald); }

/* ============================================================
   NIVEL DE SEGURIDAD
============================================================ */
.r-security-level {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.85rem 1.1rem;
    background: var(--bg-page);
    border: 1.5px solid var(--border);
    border-radius: var(--r-rad-md);
    margin-top: 1rem;
    transition: all 0.3s var(--r-ease);
}

.r-security-level.low {
    border-color: rgba(239,68,68,0.3);
    background: rgba(239,68,68,0.04);
}

.r-security-level.medium {
    border-color: rgba(245,158,11,0.3);
    background: rgba(245,158,11,0.04);
}

.r-security-level.high {
    border-color: rgba(16,185,129,0.3);
    background: rgba(16,185,129,0.04);
}

.r-security-level.critical {
    border-color: rgba(124,58,237,0.3);
    background: rgba(124,58,237,0.04);
}

.r-security-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: white;
    flex-shrink: 0;
    transition: all 0.3s;
}

.r-security-level.low .r-security-icon { background: linear-gradient(135deg, #f87171, #dc2626); box-shadow: 0 3px 10px rgba(239,68,68,0.3); }
.r-security-level.medium .r-security-icon { background: linear-gradient(135deg, #fbbf24, #d97706); box-shadow: 0 3px 10px rgba(245,158,11,0.3); }
.r-security-level.high .r-security-icon { background: linear-gradient(135deg, #34d399, #059669); box-shadow: 0 3px 10px rgba(16,185,129,0.3); }
.r-security-level.critical .r-security-icon { background: linear-gradient(135deg, #a78bfa, #7c3aed); box-shadow: 0 3px 10px rgba(124,58,237,0.3); }

.r-security-info {
    flex: 1;
}

.r-security-title {
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--text);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.r-security-level.low .r-security-title { color: var(--r-red); }
.r-security-level.medium .r-security-title { color: var(--r-amber); }
.r-security-level.high .r-security-title { color: var(--r-green); }
.r-security-level.critical .r-security-title { color: var(--r-purple); }

.r-security-desc {
    font-size: 0.7rem;
    color: var(--muted);
    margin-top: 2px;
}

/* ============================================================
   PROGRESS BAR PREMIUM
============================================================ */
.r-progress-wrap {
    margin-top: 1rem;
}

.r-progress-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.5rem;
}

.r-progress-label {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--text);
    display: flex;
    align-items: center;
    gap: 6px;
}

.r-progress-label i { color: var(--r-purple); }

.r-progress-count {
    font-size: 0.85rem;
    font-weight: 800;
    color: var(--r-purple);
    font-family: 'JetBrains Mono', monospace;
}

.r-progress-bar {
    height: 8px;
    background: var(--border);
    border-radius: 4px;
    overflow: hidden;
    position: relative;
}

.r-progress-fill {
    height: 100%;
    width: 0%;
    background: linear-gradient(90deg, var(--r-purple), var(--r-blue));
    border-radius: 4px;
    transition: width 0.4s var(--r-ease);
    position: relative;
    overflow: hidden;
}

.r-progress-fill::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(
        90deg,
        transparent 0%,
        rgba(255,255,255,0.3) 50%,
        transparent 100%
    );
    animation: r-shimmer 2s infinite;
}

@keyframes r-shimmer {
    0%   { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.r-progress-stats {
    display: flex;
    justify-content: space-between;
    margin-top: 0.5rem;
    font-size: 0.7rem;
    color: var(--muted);
}

.r-progress-stats span {
    display: flex;
    align-items: center;
    gap: 4px;
}

.r-progress-stats i { font-size: 0.7rem; }

/* ============================================================
   GRID DE PERMISOS PREMIUM
============================================================ */
.r-perm-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1rem;
}

.r-perm-module {
    background: var(--surface);
    border: 1.5px solid var(--border);
    border-radius: var(--r-rad-lg);
    overflow: hidden;
    transition: all 0.25s var(--r-ease);
}

.r-perm-module:hover {
    border-color: var(--r-purple-lt);
    box-shadow: 0 6px 20px rgba(124,58,237,0.1);
}

.r-perm-module.all-selected {
    border-color: var(--r-emerald);
    background: rgba(16,185,129,0.03);
}

.r-perm-module-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.85rem 1rem;
    background: linear-gradient(90deg, var(--bg-page), var(--surface));
    border-bottom: 1px solid var(--border);
    cursor: pointer;
    transition: background 0.2s;
}

.r-perm-module-header:hover {
    background: rgba(124,58,237,0.04);
}

.r-perm-module-icon {
    width: 32px;
    height: 32px;
    border-radius: var(--r-rad-sm);
    background: linear-gradient(135deg, var(--r-purple-lt), var(--r-purple));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.85rem;
    flex-shrink: 0;
    box-shadow: 0 3px 10px rgba(124,58,237,0.25);
}

.r-perm-module-info {
    flex: 1;
    min-width: 0;
}

.r-perm-module-name {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--text);
    text-transform: capitalize;
    display: block;
}

.r-perm-module-count {
    font-size: 0.68rem;
    color: var(--muted);
    display: block;
    margin-top: 1px;
}

.r-perm-module-count strong {
    color: var(--r-purple);
    font-weight: 800;
}

/* Checkbox "select all" estilizado */
.r-check-all {
    position: relative;
    width: 22px;
    height: 22px;
    flex-shrink: 0;
}

.r-check-all input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
    width: 100%;
    height: 100%;
    z-index: 2;
}

.r-check-all-box {
    position: absolute;
    inset: 0;
    border: 2px solid var(--border);
    border-radius: 6px;
    background: var(--surface);
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    font-size: 0.75rem;
    transition: all 0.2s;
}

.r-check-all input:checked ~ .r-check-all-box {
    background: linear-gradient(135deg, var(--r-purple-lt), var(--r-purple));
    border-color: var(--r-purple);
    color: white;
    box-shadow: 0 3px 10px rgba(124,58,237,0.35);
}

/* Body del módulo */
.r-perm-module-body {
    padding: 0.5rem 0.75rem;
    max-height: 280px;
    overflow-y: auto;
}

/* Scrollbar */
.r-perm-module-body::-webkit-scrollbar { width: 5px; }
.r-perm-module-body::-webkit-scrollbar-track { background: transparent; }
.r-perm-module-body::-webkit-scrollbar-thumb {
    background: rgba(124,58,237,0.25);
    border-radius: 3px;
}
.r-perm-module-body::-webkit-scrollbar-thumb:hover { background: rgba(124,58,237,0.45); }

/* Item de permiso */
.r-perm-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0.5rem 0.4rem;
    border-radius: var(--r-rad-sm);
    cursor: pointer;
    transition: all 0.18s;
    position: relative;
}

.r-perm-item:hover {
    background: rgba(124,58,237,0.04);
    padding-left: 0.6rem;
}

.r-perm-item.checked {
    background: rgba(124,58,237,0.06);
}

.r-perm-item input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.r-perm-check {
    width: 18px;
    height: 18px;
    border: 2px solid var(--border);
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: transparent;
    font-size: 0.65rem;
    transition: all 0.2s;
    background: var(--surface);
}

.r-perm-item input:checked ~ .r-perm-check {
    background: linear-gradient(135deg, var(--r-purple-lt), var(--r-purple));
    border-color: var(--r-purple);
    color: white;
    box-shadow: 0 2px 8px rgba(124,58,237,0.3);
}

/* Icono por tipo de acción */
.r-perm-type-icon {
    width: 26px;
    height: 26px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    flex-shrink: 0;
    border: 1px solid transparent;
}

.r-perm-type-icon.view    { background: rgba(59,130,246,0.12); color: var(--r-blue-lt); border-color: rgba(59,130,246,0.22); }
.r-perm-type-icon.create  { background: rgba(16,185,129,0.12); color: var(--r-emerald-lt); border-color: rgba(16,185,129,0.22); }
.r-perm-type-icon.edit    { background: rgba(245,158,11,0.12); color: var(--r-amber-lt); border-color: rgba(245,158,11,0.22); }
.r-perm-type-icon.delete  { background: rgba(239,68,68,0.12); color: var(--r-red-lt); border-color: rgba(239,68,68,0.22); }
.r-perm-type-icon.print   { background: rgba(124,58,237,0.12); color: var(--r-violet); border-color: rgba(124,58,237,0.22); }
.r-perm-type-icon.export  { background: rgba(6,182,212,0.12); color: var(--r-cyan); border-color: rgba(6,182,212,0.22); }
.r-perm-type-icon.default { background: rgba(100,116,139,0.12); color: var(--r-slate); border-color: rgba(100,116,139,0.22); }

.r-perm-info {
    flex: 1;
    min-width: 0;
}

.r-perm-name {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text);
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    transition: color 0.2s;
}

.r-perm-item input:checked ~ .r-perm-info .r-perm-name {
    color: var(--r-purple);
    font-weight: 700;
}

.r-perm-slug {
    font-size: 0.65rem;
    color: var(--muted);
    font-family: 'JetBrains Mono', monospace;
    display: block;
    margin-top: 1px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* ============================================================
   SIDEBAR — PREVIEW DEL ROL
============================================================ */
.r-preview-card {
    background: linear-gradient(135deg, rgba(124,58,237,0.06), rgba(79,70,229,0.04));
    border: 1.5px solid rgba(124,58,237,0.2);
    border-radius: var(--r-rad-lg);
    padding: 1.5rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.r-preview-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(124,58,237,0.08) 0%, transparent 70%);
    pointer-events: none;
}

.r-preview-avatar {
    width: 80px;
    height: 80px;
    border-radius: 20px;
    background: linear-gradient(135deg, var(--r-purple-lt), var(--r-purple));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 900;
    color: white;
    margin: 0 auto 1rem;
    box-shadow: 0 8px 24px rgba(124,58,237,0.35);
    position: relative;
    transition: all 0.3s var(--r-ease);
    letter-spacing: 1px;
}

.r-preview-avatar::after {
    content: '';
    position: absolute;
    inset: -4px;
    border-radius: 24px;
    border: 2px dashed rgba(124,58,237,0.3);
    animation: r-rotate 20s linear infinite;
}

@keyframes r-rotate {
    to { transform: rotate(360deg); }
}

.r-preview-name {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--text);
    margin-bottom: 0.25rem;
    word-break: break-word;
}

.r-preview-placeholder {
    font-size: 1.1rem;
    font-weight: 800;
    color: var(--muted);
    margin-bottom: 0.25rem;
    font-style: italic;
}

.r-preview-meta {
    font-size: 0.75rem;
    color: var(--muted);
    margin-bottom: 1rem;
}

.r-preview-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px dashed rgba(124,58,237,0.2);
}

.r-preview-stat {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 2px;
}

.r-preview-stat-value {
    font-size: 1.2rem;
    font-weight: 900;
    color: var(--r-purple);
    line-height: 1;
    font-family: 'JetBrains Mono', monospace;
}

.r-preview-stat-label {
    font-size: 0.65rem;
    font-weight: 700;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* ============================================================
   INFO CARDS
============================================================ */
.r-info-card {
    background: linear-gradient(135deg, rgba(124,58,237,0.06), rgba(79,70,229,0.04));
    border: 1px solid rgba(124,58,237,0.18);
    border-radius: var(--r-rad-md);
    padding: 0.85rem 1rem;
    display: flex;
    gap: 10px;
    font-size: 0.78rem;
    color: var(--text);
    line-height: 1.5;
}

.r-info-card i {
    color: var(--r-purple);
    font-size: 1rem;
    flex-shrink: 0;
    margin-top: 1px;
}

.r-info-card.warning {
    background: linear-gradient(135deg, rgba(245,158,11,0.06), rgba(217,119,6,0.04));
    border-color: rgba(245,158,11,0.22);
}

.r-info-card.warning i { color: var(--r-amber); }

/* ============================================================
   BARRA DE ACCIONES FIJA
============================================================ */
.r-actions-bar {
    position: fixed;
    bottom: 0;
    left: 280px;
    right: 0;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(15px);
    border-top: 1px solid var(--border);
    padding: 1rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    z-index: 100;
    box-shadow: 0 -4px 20px rgba(0,0,0,0.06);
}

.r-actions-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.82rem;
    color: var(--muted);
}

.r-actions-left i { color: var(--r-purple); font-size: 1rem; }

.r-actions-right {
    display: flex;
    gap: 0.75rem;
}

.r-btn-form {
    padding: 0.75rem 1.5rem;
    border-radius: var(--r-rad-md);
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
    transition: all 0.25s var(--r-ease);
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.r-btn-form.secondary {
    background: var(--surface);
    color: var(--text);
    border: 2px solid var(--border);
}

.r-btn-form.secondary:hover {
    background: var(--bg-page);
    border-color: var(--r-purple-lt);
    color: var(--r-purple);
}

.r-btn-form.primary {
    background: linear-gradient(135deg, var(--r-purple-lt), var(--r-purple));
    color: white;
    box-shadow: 0 4px 16px rgba(124,58,237,0.35);
}

.r-btn-form.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(124,58,237,0.45);
    color: white;
}

.r-btn-form.primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* ============================================================
   EMPTY STATE
============================================================ */
.r-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 2rem;
    gap: 0.75rem;
    text-align: center;
    grid-column: 1 / -1;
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
    .r-form-layout { grid-template-columns: 1fr; }
    .r-form-sidebar { position: static; }
    .r-perm-grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); }
}

@media (max-width: 768px) {
    .r-hero-inner { padding: 1.5rem; }
    .r-hero-title { font-size: 1.5rem; }
    .r-perm-grid { grid-template-columns: 1fr; }
    .r-actions-bar {
        left: 0;
        flex-direction: column;
        padding: 1rem;
    }
    .r-actions-right {
        width: 100%;
        flex-direction: column;
    }
    .r-btn-form {
        width: 100%;
        justify-content: center;
    }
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
    filter: hue-rotate(240deg) saturate(0.3) brightness(0.3);
}

body.dark-mode .r-form-card,
body.dark-mode .r-actions-bar {
    background: rgba(30, 41, 59, 0.95) !important;
}

body.dark-mode .r-form-card-header {
    background: linear-gradient(90deg, rgba(15,23,42,0.95), rgba(30,41,59,0.95)) !important;
}

body.dark-mode .r-input {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .r-input:focus {
    background: rgba(15, 23, 42, 0.8);
    border-color: var(--r-purple);
}

body.dark-mode .r-perm-module {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
}

body.dark-mode .r-perm-module-header {
    background: linear-gradient(90deg, rgba(15,23,42,0.8), rgba(30,41,59,0.6));
}

body.dark-mode .r-preview-card {
    background: linear-gradient(135deg, rgba(124,58,237,0.1), rgba(79,70,229,0.06));
    border-color: rgba(124,58,237,0.3);
}

body.dark-mode .r-security-level {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
}
</style>
@endsection


@section('contenido')
<div class="r-page-root">

    <!-- ══════════════════════════════════════
         HERO BANNER
    ══════════════════════════════════════ -->
    <div class="r-hero">
        <img
            src="{{ asset('imagenes/MODULOS/FONDO_USUARIOS.png') }}"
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
                    Crear Nuevo <span>Rol</span>
                </h1>
                <p class="r-hero-sub">
                    Configure permisos de acceso según las necesidades de seguridad
                </p>
            </div>

            <div class="r-hero-actions">
                <a href="{{ route('admin.roles.index') }}" class="r-btn r-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Volver al listado
                </a>
            </div>
        </div>
    </div>


    <form action="{{ route('admin.roles.store') }}" method="POST" id="roleForm" novalidate>
        @csrf

        <div class="r-form-layout">

            <!-- ══════════════════════════════════════
                 COLUMNA PRINCIPAL
            ══════════════════════════════════════ -->
            <div class="r-form-main">

                <!-- INFORMACIÓN DEL ROL -->
                <div class="r-form-card">
                    <div class="r-form-card-header">
                        <div class="r-form-card-header-left">
                            <div class="r-form-card-icon c-purple">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div>
                                <h3 class="r-form-card-title">Información del Rol</h3>
                                <p class="r-form-card-subtitle">Identificación única del nuevo rol</p>
                            </div>
                        </div>
                    </div>
                    <div class="r-form-card-body">

                        <div class="r-field">
                            <label class="r-label" for="name">
                                <i class="bi bi-tag-fill"></i>
                                Nombre del Rol <span class="required">*</span>
                            </label>
                            <div class="r-input-wrap">
                                <input
                                    type="text"
                                    name="name"
                                    id="name"
                                    class="r-input @error('name') is-invalid @enderror"
                                    placeholder="Ej: administrador, archivista, operador..."
                                    value="{{ old('name') }}"
                                    required
                                    pattern="^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$"
                                >
                                <i class="bi bi-tag-fill r-input-icon"></i>
                                <span class="r-validation-indicator valid"><i class="bi bi-check-circle-fill"></i></span>
                                <span class="r-validation-indicator invalid"><i class="bi bi-exclamation-circle-fill"></i></span>
                            </div>
                            <div class="r-validation-msg error" id="nameError"><i class="bi bi-exclamation-circle-fill"></i> <span></span></div>
                            <div class="r-hint"><i class="bi bi-info-circle-fill"></i> Nombre descriptivo y único para identificar el rol en el sistema</div>
                        </div>

                        {{-- Nivel de seguridad --}}
                        <div class="r-security-level low" id="securityLevel">
                            <div class="r-security-icon">
                                <i class="bi bi-shield-fill-exclamation" id="securityIcon"></i>
                            </div>
                            <div class="r-security-info">
                                <div class="r-security-title" id="securityTitle">Nivel de Acceso: Bajo</div>
                                <div class="r-security-desc" id="securityDesc">Seleccione permisos para aumentar el nivel</div>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- ASIGNAR PERMISOS -->
                <div class="r-form-card">
                    <div class="r-form-card-header">
                        <div class="r-form-card-header-left">
                            <div class="r-form-card-icon c-green">
                                <i class="bi bi-key-fill"></i>
                            </div>
                            <div>
                                <h3 class="r-form-card-title">Asignar Permisos</h3>
                                <p class="r-form-card-subtitle">Seleccione permisos por módulo</p>
                            </div>
                        </div>
                    </div>
                    <div class="r-form-card-body">

                        <div class="r-info-card" style="margin-bottom: 1.25rem;">
                            <i class="bi bi-lightbulb-fill"></i>
                            <div>
                                <strong>Tip:</strong> Haga click en el nombre del módulo para seleccionar/deseleccionar todos sus permisos rápidamente.
                            </div>
                        </div>

                        {{-- Progress bar --}}
                        <div class="r-progress-wrap">
                            <div class="r-progress-header">
                                <span class="r-progress-label">
                                    <i class="bi bi-bar-chart-fill"></i> Progreso de Asignación
                                </span>
                                <span class="r-progress-count" id="progressCount">0/0</span>
                            </div>
                            <div class="r-progress-bar">
                                <div class="r-progress-fill" id="progressFill"></div>
                            </div>
                            <div class="r-progress-stats">
                                <span><i class="bi bi-check-circle-fill" style="color:var(--r-emerald)"></i> <span id="selectedCount">0</span> seleccionados</span>
                                <span><i class="bi bi-circle" style="color:var(--muted)"></i> <span id="remainingCount">0</span> restantes</span>
                                <span><i class="bi bi-percent"></i> <span id="percentageCount">0</span>%</span>
                            </div>
                        </div>

                        {{-- Grid de módulos --}}
                        <div class="r-perm-grid" style="margin-top: 1.25rem;">
                            @forelse($permissions as $module => $modulePermissions)
                            <div class="r-perm-module" data-module="{{ $module }}">
                                <div class="r-perm-module-header" onclick="toggleModuleAll(this, '{{ $module }}')">
                                    <div class="r-perm-module-icon">
                                        <i class="bi bi-folder-fill"></i>
                                    </div>
                                    <div class="r-perm-module-info">
                                        <span class="r-perm-module-name">{{ ucfirst($module) }}</span>
                                        <span class="r-perm-module-count">
                                            <strong class="module-selected-count">0</strong>/{{ $modulePermissions->count() }} permisos
                                        </span>
                                    </div>
                                    <label class="r-check-all" onclick="event.stopPropagation()">
                                        <input type="checkbox" class="check-all" data-module="{{ $module }}" onchange="toggleModulePermissions(this, '{{ $module }}')">
                                        <span class="r-check-all-box"><i class="bi bi-check-lg"></i></span>
                                    </label>
                                </div>
                                <div class="r-perm-module-body">
                                    @foreach($modulePermissions as $permission)
                                    @php
                                        $parts = explode('-', $permission->name);
                                        $type  = $parts[0] ?? 'default';
                                        $iconMap = [
                                            'view'   => 'eye-fill',
                                            'create' => 'plus-circle-fill',
                                            'edit'   => 'pencil-fill',
                                            'delete' => 'trash3-fill',
                                            'print'  => 'printer-fill',
                                            'export' => 'download',
                                            'import' => 'upload',
                                        ];
                                        $icon = $iconMap[$type] ?? 'key-fill';
                                    @endphp
                                    <label class="r-perm-item" data-module="{{ $module }}">
                                        <input
                                            type="checkbox"
                                            name="permissions[]"
                                            value="{{ $permission->name }}"
                                            id="perm_{{ $permission->id }}"
                                            class="permission-checkbox"
                                            data-module="{{ $module }}"
                                            {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}
                                        >
                                        <span class="r-perm-check"><i class="bi bi-check-lg"></i></span>
                                        <div class="r-perm-type-icon {{ $type }}">
                                            <i class="bi bi-{{ $icon }}"></i>
                                        </div>
                                        <div class="r-perm-info">
                                            <span class="r-perm-name">{{ ucwords(str_replace('-', ' ', str_replace($module . '-', '', $permission->name))) }}</span>
                                            <span class="r-perm-slug">{{ $permission->name }}</span>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @empty
                            <div class="r-empty">
                                <div class="r-empty-icon">
                                    <i class="bi bi-key"></i>
                                </div>
                                <h4>Sin permisos disponibles</h4>
                                <p>Primero debe crear permisos en el sistema</p>
                            </div>
                            @endforelse
                        </div>

                    </div>
                </div>

            </div>


            <!-- ══════════════════════════════════════
                 SIDEBAR
            ══════════════════════════════════════ -->
            <div class="r-form-sidebar">

                <!-- PREVIEW DEL ROL -->
                <div class="r-form-card">
                    <div class="r-form-card-header">
                        <div class="r-form-card-header-left">
                            <div class="r-form-card-icon c-blue">
                                <i class="bi bi-eye-fill"></i>
                            </div>
                            <div>
                                <h3 class="r-form-card-title">Vista Previa</h3>
                                <p class="r-form-card-subtitle">Así se verá el rol</p>
                            </div>
                        </div>
                    </div>
                    <div class="r-form-card-body">
                        <div class="r-preview-card">
                            <div class="r-preview-avatar" id="previewAvatar">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div class="r-preview-placeholder" id="previewPlaceholder">Nombre del rol</div>
                            <div class="r-preview-name" id="previewName" style="display:none;"></div>
                            <div class="r-preview-meta">Rol del sistema · GAMEA</div>

                            <div class="r-preview-stats">
                                <div class="r-preview-stat">
                                    <span class="r-preview-stat-value" id="previewModules">0</span>
                                    <span class="r-preview-stat-label">Módulos</span>
                                </div>
                                <div class="r-preview-stat">
                                    <span class="r-preview-stat-value" id="previewPerms">0</span>
                                    <span class="r-preview-stat-label">Permisos</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- RESUMEN RÁPIDO -->
                <div class="r-form-card">
                    <div class="r-form-card-header">
                        <div class="r-form-card-header-left">
                            <div class="r-form-card-icon c-amber">
                                <i class="bi bi-clipboard-data-fill"></i>
                            </div>
                            <div>
                                <h3 class="r-form-card-title">Resumen</h3>
                                <p class="r-form-card-subtitle">Desglose por tipo</p>
                            </div>
                        </div>
                    </div>
                    <div class="r-form-card-body">
                        <div id="summaryList" style="display:flex; flex-direction:column; gap:0.5rem;">
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0.75rem; background:var(--bg-page); border-radius:var(--r-rad-sm); font-size:0.8rem;">
                                <span style="display:flex; align-items:center; gap:6px; color:var(--muted);">
                                    <i class="bi bi-eye-fill" style="color:var(--r-blue-lt)"></i> Visualizar
                                </span>
                                <strong id="summaryView" style="color:var(--r-blue); font-family:'JetBrains Mono',monospace;">0</strong>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0.75rem; background:var(--bg-page); border-radius:var(--r-rad-sm); font-size:0.8rem;">
                                <span style="display:flex; align-items:center; gap:6px; color:var(--muted);">
                                    <i class="bi bi-plus-circle-fill" style="color:var(--r-emerald-lt)"></i> Crear
                                </span>
                                <strong id="summaryCreate" style="color:var(--r-green); font-family:'JetBrains Mono',monospace;">0</strong>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0.75rem; background:var(--bg-page); border-radius:var(--r-rad-sm); font-size:0.8rem;">
                                <span style="display:flex; align-items:center; gap:6px; color:var(--muted);">
                                    <i class="bi bi-pencil-fill" style="color:var(--r-amber-lt)"></i> Editar
                                </span>
                                <strong id="summaryEdit" style="color:var(--r-amber); font-family:'JetBrains Mono',monospace;">0</strong>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0.75rem; background:var(--bg-page); border-radius:var(--r-rad-sm); font-size:0.8rem;">
                                <span style="display:flex; align-items:center; gap:6px; color:var(--muted);">
                                    <i class="bi bi-trash3-fill" style="color:var(--r-red-lt)"></i> Eliminar
                                </span>
                                <strong id="summaryDelete" style="color:var(--r-red); font-family:'JetBrains Mono',monospace;">0</strong>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0.75rem; background:var(--bg-page); border-radius:var(--r-rad-sm); font-size:0.8rem;">
                                <span style="display:flex; align-items:center; gap:6px; color:var(--muted);">
                                    <i class="bi bi-grid-fill" style="color:var(--r-violet)"></i> Otros
                                </span>
                                <strong id="summaryOther" style="color:var(--r-purple); font-family:'JetBrains Mono',monospace;">0</strong>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </form>

</div>


<!-- ══════════════════════════════════════
     BARRA DE ACCIONES FIJA
══════════════════════════════════════ -->
<div class="r-actions-bar">
    <div class="r-actions-left">
        <i class="bi bi-shield-fill-check"></i>
        <span>Configuración de seguridad · GAMEA El Alto</span>
    </div>
    <div class="r-actions-right">
        <a href="{{ route('admin.roles.index') }}" class="r-btn-form secondary">
            <i class="bi bi-x-circle"></i> Cancelar
        </a>
        <button type="submit" form="roleForm" class="r-btn-form primary" id="submitBtn">
            <i class="bi bi-shield-fill-check"></i> Crear Rol
        </button>
    </div>
</div>
@endsection


@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
/* ============================================================
   VARIABLES GLOBALES
============================================================ */
const form              = document.getElementById('roleForm');
const submitBtn         = document.getElementById('submitBtn');
const nameInput         = document.getElementById('name');
const checkboxes        = document.querySelectorAll('.permission-checkbox');
const checkAllBoxes     = document.querySelectorAll('.check-all');
const progressFill      = document.getElementById('progressFill');
const progressCount     = document.getElementById('progressCount');
const selectedCount     = document.getElementById('selectedCount');
const remainingCount    = document.getElementById('remainingCount');
const percentageCount   = document.getElementById('percentageCount');
const securityLevel     = document.getElementById('securityLevel');
const securityIcon      = document.getElementById('securityIcon');
const securityTitle     = document.getElementById('securityTitle');
const securityDesc      = document.getElementById('securityDesc');
const previewAvatar     = document.getElementById('previewAvatar');
const previewName       = document.getElementById('previewName');
const previewPlaceholder= document.getElementById('previewPlaceholder');
const previewModules    = document.getElementById('previewModules');
const previewPerms      = document.getElementById('previewPerms');

const totalPermissions  = checkboxes.length;

/* ============================================================
   VALIDACIÓN DE NOMBRE
============================================================ */
nameInput.addEventListener('input', function() {
    const value = this.value.trim();
    const errorDiv = document.getElementById('nameError');

    // Actualizar preview
    updatePreview();

    if (value.length === 0) {
        this.classList.remove('is-valid', 'is-invalid');
        errorDiv.classList.remove('show');
        return;
    }

    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;

    if (!regex.test(value)) {
        this.classList.add('is-invalid');
        this.classList.remove('is-valid');
        errorDiv.classList.add('show');
        errorDiv.querySelector('span').textContent = 'Solo letras y espacios';
    } else if (value.length < 3) {
        this.classList.add('is-invalid');
        this.classList.remove('is-valid');
        errorDiv.classList.add('show');
        errorDiv.querySelector('span').textContent = 'Mínimo 3 caracteres';
    } else {
        this.classList.add('is-valid');
        this.classList.remove('is-invalid');
        errorDiv.classList.remove('show');
    }
});

/* ============================================================
   ACTUALIZAR PREVIEW
============================================================ */
function updatePreview() {
    const name = nameInput.value.trim();
    const checkedCount = document.querySelectorAll('.permission-checkbox:checked').length;
    const modules = new Set(Array.from(document.querySelectorAll('.permission-checkbox:checked')).map(cb => cb.dataset.module));

    if (name.length > 0) {
        previewName.textContent = name.toUpperCase();
        previewName.style.display = 'block';
        previewPlaceholder.style.display = 'none';

        // Generar iniciales
        const parts = name.split(' ').filter(p => p.length > 0);
        const initials = (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
        previewAvatar.textContent = initials;
    } else {
        previewName.style.display = 'none';
        previewPlaceholder.style.display = 'block';
        previewAvatar.innerHTML = '<i class="bi bi-person-badge-fill"></i>';
    }

    previewModules.textContent = modules.size;
    previewPerms.textContent = checkedCount;
}

/* ============================================================
   ACTUALIZAR PROGRESO
============================================================ */
function updateProgress() {
    const checked = document.querySelectorAll('.permission-checkbox:checked').length;
    const percentage = totalPermissions > 0 ? (checked / totalPermissions) * 100 : 0;

    // Progress bar
    progressFill.style.width = percentage + '%';
    progressCount.textContent = `${checked}/${totalPermissions}`;
    selectedCount.textContent = checked;
    remainingCount.textContent = totalPermissions - checked;
    percentageCount.textContent = Math.round(percentage);

    // Nivel de seguridad
    securityLevel.className = 'r-security-level';
    if (percentage === 0) {
        securityLevel.classList.add('low');
        securityIcon.className = 'bi bi-shield-fill-exclamation';
        securityTitle.textContent = 'Nivel de Acceso: Bajo';
        securityDesc.textContent = 'Sin permisos asignados';
    } else if (percentage < 25) {
        securityLevel.classList.add('low');
        securityIcon.className = 'bi bi-shield-fill-exclamation';
        securityTitle.textContent = 'Nivel de Acceso: Bajo';
        securityDesc.textContent = `${checked} permisos · Acceso limitado`;
    } else if (percentage < 50) {
        securityLevel.classList.add('medium');
        securityIcon.className = 'bi bi-shield-fill-plus';
        securityTitle.textContent = 'Nivel de Acceso: Medio';
        securityDesc.textContent = `${checked} permisos · Acceso moderado`;
    } else if (percentage < 85) {
        securityLevel.classList.add('high');
        securityIcon.className = 'bi bi-shield-fill-check';
        securityTitle.textContent = 'Nivel de Acceso: Alto';
        securityDesc.textContent = `${checked} permisos · Acceso extendido`;
    } else {
        securityLevel.classList.add('critical');
        securityIcon.className = 'bi bi-shield-fill';
        securityTitle.textContent = 'Nivel de Acceso: Total';
        securityDesc.textContent = `${checked} permisos · Acceso completo al sistema`;
    }

    // Actualizar "select all" por módulo
    checkAllBoxes.forEach(box => {
        const module = box.dataset.module;
        const moduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
        box.checked = moduleCheckboxes.length > 0 && Array.from(moduleCheckboxes).every(cb => cb.checked);
    });

    // Actualizar estado visual de módulos
    document.querySelectorAll('.r-perm-module').forEach(moduleCard => {
        const module = moduleCard.dataset.module;
        const moduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
        const checkedInModule = Array.from(moduleCheckboxes).filter(cb => cb.checked).length;

        // Actualizar contador del módulo
        const countEl = moduleCard.querySelector('.module-selected-count');
        if (countEl) countEl.textContent = checkedInModule;

        // Marcar módulo como completo
        if (checkedInModule === moduleCheckboxes.length && moduleCheckboxes.length > 0) {
            moduleCard.classList.add('all-selected');
        } else {
            moduleCard.classList.remove('all-selected');
        }
    });

    // Actualizar resumen por tipo
    updateSummary();

    // Actualizar preview
    updatePreview();
}

/* ============================================================
   RESUMEN POR TIPO DE PERMISO
============================================================ */
function updateSummary() {
    const checked = document.querySelectorAll('.permission-checkbox:checked');
    const counts = { view: 0, create: 0, edit: 0, delete: 0, other: 0 };

    checked.forEach(cb => {
        const name = cb.value;
        if (name.startsWith('view-')) counts.view++;
        else if (name.startsWith('create-')) counts.create++;
        else if (name.startsWith('edit-')) counts.edit++;
        else if (name.startsWith('delete-')) counts.delete++;
        else counts.other++;
    });

    document.getElementById('summaryView').textContent = counts.view;
    document.getElementById('summaryCreate').textContent = counts.create;
    document.getElementById('summaryEdit').textContent = counts.edit;
    document.getElementById('summaryDelete').textContent = counts.delete;
    document.getElementById('summaryOther').textContent = counts.other;
}

/* ============================================================
   TOGGLE MÓDULO COMPLETO (click en header)
============================================================ */
function toggleModuleAll(header, module) {
    const moduleCheckboxes = document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`);
    const allChecked = Array.from(moduleCheckboxes).every(cb => cb.checked);
    moduleCheckboxes.forEach(cb => cb.checked = !allChecked);
    updateProgress();
}

/* ============================================================
   TOGGLE MÓDULO (checkbox select all)
============================================================ */
function toggleModulePermissions(checkbox, module) {
    document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`).forEach(cb => {
        cb.checked = checkbox.checked;
    });
    updateProgress();
}

/* ============================================================
   EVENT LISTENERS
============================================================ */
checkboxes.forEach(cb => {
    cb.addEventListener('change', function() {
        // Marcar visualmente el item
        const item = this.closest('.r-perm-item');
        if (this.checked) {
            item.classList.add('checked');
        } else {
            item.classList.remove('checked');
        }
        updateProgress();
    });
});

checkAllBoxes.forEach(box => {
    box.addEventListener('change', function() {
        const module = this.dataset.module;
        document.querySelectorAll(`.permission-checkbox[data-module="${module}"]`).forEach(cb => {
            cb.checked = this.checked;
            const item = cb.closest('.r-perm-item');
            if (this.checked) item.classList.add('checked');
            else item.classList.remove('checked');
        });
        updateProgress();
    });
});

/* Inicializar items marcados (old values) */
checkboxes.forEach(cb => {
    if (cb.checked) {
        cb.closest('.r-perm-item').classList.add('checked');
    }
});

/* Inicializar */
updateProgress();

/* ============================================================
   ENVÍO DEL FORMULARIO
============================================================ */
form.addEventListener('submit', function(e) {
    const checkedCount = document.querySelectorAll('.permission-checkbox:checked').length;
    const name = nameInput.value.trim();

    // Validar nombre
    if (name.length < 3 || !/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/.test(name)) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Nombre inválido',
            html: 'El nombre del rol debe tener al menos 3 caracteres y solo contener letras y espacios.',
            confirmButtonColor: '#7c3aed',
            customClass: { popup: 'rounded-4' }
        });
        nameInput.focus();
        return false;
    }

    // Confirmar si no hay permisos
    if (checkedCount === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: '¿Crear rol sin permisos?',
            html: '<p style="color:#64748b;">No ha seleccionado ningún permiso. El rol se creará sin acceso a ninguna funcionalidad del sistema.</p>',
            showCancelButton: true,
            confirmButtonColor: '#7c3aed',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<i class="bi bi-shield-fill-check"></i>&nbsp; Crear sin permisos',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            customClass: { popup: 'rounded-4' }
        }).then((result) => {
            if (result.isConfirmed) {
                submitForm();
            }
        });
        return false;
    }

    // Confirmación normal
    e.preventDefault();
    Swal.fire({
        title: '¿Confirmar creación del rol?',
        html: `
            <div style="text-align:left;">
                <p style="color:#64748b; margin-bottom:12px;">Se creará el rol con la siguiente configuración:</p>
                <div style="
                    background: linear-gradient(135deg, rgba(124,58,237,0.08), rgba(79,70,229,0.05));
                    border: 1px solid rgba(124,58,237,0.2);
                    border-radius: 10px;
                    padding: 14px;
                    margin-bottom: 12px;
                ">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:8px;">
                        <div style="
                            width:40px; height:40px; border-radius:10px;
                            background: linear-gradient(135deg,#8b5cf6,#7c3aed);
                            display:flex; align-items:center; justify-content:center;
                            color:white; font-weight:800; font-size:0.9rem;
                        ">${name.substring(0,2).toUpperCase()}</div>
                        <div>
                            <strong style="color:#1e293b; display:block;">${name.toUpperCase()}</strong>
                            <small style="color:#64748b;">Nuevo rol del sistema</small>
                        </div>
                    </div>
                    <div style="display:flex; gap:12px; font-size:0.82rem;">
                        <span style="color:#64748b;"><i class="bi bi-key-fill" style="color:#7c3aed;"></i> <strong style="color:#1e293b;">${checkedCount}</strong> permisos</span>
                        <span style="color:#64748b;"><i class="bi bi-folder-fill" style="color:#7c3aed;"></i> <strong style="color:#1e293b;">${previewModules.textContent}</strong> módulos</span>
                    </div>
                </div>
            </div>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#7c3aed',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-shield-fill-check"></i>&nbsp; Sí, crear rol',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            submitForm();
        }
    });
});

function submitForm() {
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Creando rol...';
    submitBtn.disabled = true;
    form.submit();
}

/* ============================================================
   ALERTAS DE SESIÓN
============================================================ */
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '¡Rol creado exitosamente!',
        html: @json(session('success')),
        confirmButtonColor: '#10b981',
        customClass: { popup: 'rounded-4' },
        timer: 3500,
        timerProgressBar: true,
        showConfirmButton: false
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Error',
        html: @json(session('error')),
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
@endif

@if($errors->any())
    Swal.fire({
        icon: 'error',
        title: 'Errores de validación',
        html: `<ul style="text-align:left;color:#64748b;margin:0;padding-left:1.2rem;">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>`,
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-4' }
    });
@endif
</script>
@endsection