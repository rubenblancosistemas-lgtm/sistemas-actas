@extends('layouts.app-moderno')

@section('title', 'Editar Usuario — ' . strtoupper($user->name))

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
/* ============================================================
   TOKENS DE DISEÑO (coherentes con crear usuario)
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
   FONDO INSTITUCIONAL
============================================================ */
.u-page-root {
    position: relative;
    max-width: 100%;
    padding: 0;
}

.u-page-root::before {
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
}

.u-page-root > * {
    position: relative;
    z-index: 1;
}

/* ============================================================
   HERO BANNER — TEMA NARANJA (diferencia de "crear")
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

.u-hero-wash {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        105deg,
        rgba(120,53,15,0.88)  0%,
        rgba(217,119,6,0.68) 45%,
        rgba(120,53,15,0.20)  100%
    );
    z-index: 1;
}

.u-hero-deco {
    position: absolute;
    right: 0; top: 0; bottom: 0;
    width: 38%;
    background: linear-gradient(
        270deg,
        rgba(245,158,11,0.25) 0%,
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

.u-hero-left {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}

.u-hero-eyebrow {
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

.u-hero-eyebrow i { font-size: 0.8rem; color: #fde68a; }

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
    background: linear-gradient(90deg, #fde68a, #fdba74);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.u-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.65);
    margin: 0;
}

.u-hero-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    align-items: flex-end;
}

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

/* ============================================================
   INDICADOR DE PROGRESO
============================================================ */
.u-progress-bar {
    background: rgba(255,255,255,0.92);
    backdrop-filter: blur(10px);
    border: 1px solid var(--border);
    border-radius: var(--u-rad-lg);
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: var(--u-shadow);
}

.u-progress-steps {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.u-progress-step {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 0.75rem;
    border-radius: var(--u-rad-md);
    transition: all 0.3s var(--u-ease);
    cursor: pointer;
}

.u-progress-step:hover {
    background: rgba(245,158,11,0.05);
}

.u-progress-step.active {
    background: linear-gradient(135deg, rgba(245,158,11,0.08), rgba(217,119,6,0.05));
    border: 1px solid rgba(245,158,11,0.2);
}

.u-progress-step.completed {
    background: rgba(16,185,129,0.08);
    border: 1px solid rgba(16,185,129,0.25);
}

.u-progress-num {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--bg-page);
    border: 2px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--muted);
    flex-shrink: 0;
    transition: all 0.3s var(--u-ease);
}

.u-progress-step.active .u-progress-num {
    background: linear-gradient(135deg, var(--u-amber-lt), var(--u-amber));
    border-color: var(--u-amber);
    color: white;
    box-shadow: 0 4px 12px rgba(245,158,11,0.35);
}

.u-progress-step.completed .u-progress-num {
    background: linear-gradient(135deg, var(--u-emerald), var(--u-green));
    border-color: var(--u-emerald);
    color: white;
    box-shadow: 0 4px 12px rgba(16,185,129,0.35);
}

.u-progress-info {
    display: flex;
    flex-direction: column;
    gap: 1px;
    min-width: 0;
}

.u-progress-label {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--text);
}

.u-progress-desc {
    font-size: 0.68rem;
    color: var(--muted);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.u-progress-connector {
    flex: 0 0 auto;
    width: 30px;
    height: 2px;
    background: var(--border);
    border-radius: 2px;
    position: relative;
    overflow: hidden;
}

.u-progress-connector.completed::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, var(--u-emerald), var(--u-green));
    animation: u-fill 0.5s ease forwards;
}

@keyframes u-fill {
    from { width: 0; }
    to { width: 100%; }
}

/* ============================================================
   LAYOUT PRINCIPAL
============================================================ */
.u-form-layout {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 1.5rem;
    margin-bottom: 100px;
}

.u-form-main {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.u-form-sidebar {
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
.u-form-card {
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(12px);
    border: 1px solid var(--border);
    border-radius: var(--u-rad-xl);
    overflow: hidden;
    box-shadow: var(--u-shadow);
    transition: all 0.3s var(--u-ease);
}

.u-form-card:hover {
    box-shadow: var(--u-shadow-lg);
}

.u-form-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.1rem 1.5rem;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(90deg, var(--bg-page) 0%, var(--surface) 100%);
}

.u-form-card-header-left {
    display: flex;
    align-items: center;
    gap: 12px;
}

.u-form-card-icon {
    width: 42px;
    height: 42px;
    border-radius: var(--u-rad-md);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    color: white;
    flex-shrink: 0;
}

.u-form-card-icon.c-blue   { background: linear-gradient(135deg, var(--u-blue-lt), var(--u-blue)); box-shadow: 0 4px 14px rgba(37,99,235,0.35); }
.u-form-card-icon.c-green  { background: linear-gradient(135deg, var(--u-emerald), var(--u-green)); box-shadow: 0 4px 14px rgba(16,185,129,0.35); }
.u-form-card-icon.c-amber  { background: linear-gradient(135deg, var(--u-amber-lt), var(--u-amber)); box-shadow: 0 4px 14px rgba(245,158,11,0.35); }
.u-form-card-icon.c-purple { background: linear-gradient(135deg, #a78bfa, var(--u-purple)); box-shadow: 0 4px 14px rgba(124,58,237,0.35); }

.u-form-card-title {
    font-size: 0.97rem;
    font-weight: 800;
    color: var(--text);
    margin: 0;
}

.u-form-card-subtitle {
    font-size: 0.72rem;
    color: var(--muted);
    margin: 2px 0 0 0;
}

.u-form-card-body {
    padding: 1.5rem;
}

/* ============================================================
   INPUTS PREMIUM
============================================================ */
.u-field {
    margin-bottom: 1.1rem;
}

.u-field:last-child { margin-bottom: 0; }

.u-field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.u-label {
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

.u-label i { color: var(--u-amber); font-size: 0.82rem; }
.u-label .required { color: var(--u-red-lt); font-weight: 800; }
.u-label .optional {
    color: var(--u-slate);
    font-weight: 500;
    text-transform: none;
    font-size: 0.72rem;
    margin-left: 4px;
}

.u-input-wrap {
    position: relative;
}

.u-input-wrap i.u-input-icon {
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

.u-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.6rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--u-rad-md);
    font-size: 0.88rem;
    color: var(--text);
    font-family: 'Inter', sans-serif;
    outline: none;
    transition: all 0.22s var(--u-ease);
}

.u-input:focus {
    border-color: var(--u-amber);
    box-shadow: 0 0 0 3px rgba(245,158,11,0.1);
    background: var(--surface);
}

.u-input-wrap:focus-within i.u-input-icon {
    color: var(--u-amber);
}

.u-input::placeholder {
    color: var(--muted);
    font-size: 0.84rem;
}

.u-input.is-valid {
    border-color: var(--u-emerald);
    background: rgba(16,185,129,0.02);
}

.u-input.is-valid:focus {
    box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
}

.u-input.is-invalid {
    border-color: var(--u-red-lt);
    background: rgba(239,68,68,0.02);
}

.u-input.is-invalid:focus {
    box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
}

/* Validación indicator */
.u-validation-indicator {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1rem;
    opacity: 0;
    transition: opacity 0.2s;
}

.u-input.is-valid ~ .u-validation-indicator.valid,
.u-input.is-invalid ~ .u-validation-indicator.invalid {
    opacity: 1;
}

.u-validation-indicator.valid { color: var(--u-emerald); }
.u-validation-indicator.invalid { color: var(--u-red-lt); }

/* Toggle password */
.u-input-toggle {
    position: absolute;
    right: 40px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--muted);
    cursor: pointer;
    padding: 4px;
    font-size: 0.95rem;
    transition: color 0.2s;
    z-index: 2;
}

.u-input-toggle:hover { color: var(--u-amber); }

/* Hint y mensajes */
.u-hint {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    color: var(--muted);
    margin-top: 0.4rem;
}

.u-hint i { color: var(--u-amber); font-size: 0.75rem; }

.u-validation-msg {
    font-size: 0.72rem;
    margin-top: 0.35rem;
    display: none;
    align-items: center;
    gap: 5px;
    font-weight: 600;
}

.u-validation-msg.show { display: flex; }
.u-validation-msg.error { color: var(--u-red-lt); }
.u-validation-msg.success { color: var(--u-emerald); }

/* ============================================================
   MEDIDOR DE FORTALEZA (solo visible al escribir)
============================================================ */
.u-strength-wrap {
    margin-top: 0.6rem;
    display: none;
}

.u-strength-wrap.visible { display: block; }

.u-strength-bar {
    height: 5px;
    background: var(--border);
    border-radius: 3px;
    overflow: hidden;
}

.u-strength-fill {
    height: 100%;
    width: 0%;
    border-radius: 3px;
    transition: all 0.4s var(--u-ease);
    background: var(--border);
}

.u-strength-fill.weak   { background: linear-gradient(90deg, #ef4444, #f87171); width: 25%; }
.u-strength-fill.fair   { background: linear-gradient(90deg, #f59e0b, #fbbf24); width: 50%; }
.u-strength-fill.good   { background: linear-gradient(90deg, #3b82f6, #60a5fa); width: 75%; }
.u-strength-fill.strong { background: linear-gradient(90deg, #10b981, #34d399); width: 100%; }

.u-strength-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
}

.u-strength-label { text-transform: uppercase; letter-spacing: 0.5px; }
.u-strength-label.weak   { color: var(--u-red-lt); }
.u-strength-label.fair   { color: var(--u-amber-lt); }
.u-strength-label.good   { color: var(--u-blue-lt); }
.u-strength-label.strong { color: var(--u-emerald); }

.u-strength-checks {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.u-strength-check {
    display: inline-flex;
    align-items: center;
    gap: 3px;
    font-size: 0.68rem;
    color: var(--muted);
    font-weight: 500;
    transition: color 0.2s;
}

.u-strength-check.pass { color: var(--u-emerald); }
.u-strength-check i { font-size: 0.7rem; }

/* ============================================================
   AVATAR PREVIEW
============================================================ */
.u-avatar-preview {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.5rem;
    background: linear-gradient(135deg, rgba(245,158,11,0.06), rgba(217,119,6,0.04));
    border-radius: var(--u-rad-lg);
    margin-bottom: 1rem;
}

.u-avatar-circle {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--u-amber-lt), var(--u-amber));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    font-weight: 900;
    color: white;
    letter-spacing: 1px;
    box-shadow: 0 8px 24px rgba(245,158,11,0.35);
    position: relative;
    transition: all 0.3s var(--u-ease);
}

.u-avatar-circle::after {
    content: '';
    position: absolute;
    inset: -4px;
    border-radius: 50%;
    border: 2px dashed rgba(245,158,11,0.3);
    animation: u-rotate 20s linear infinite;
}

@keyframes u-rotate {
    to { transform: rotate(360deg); }
}

.u-avatar-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--text);
    text-align: center;
    word-break: break-word;
}

.u-avatar-email {
    font-size: 0.72rem;
    color: var(--muted);
    text-align: center;
    word-break: break-all;
}

.u-avatar-role {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    background: rgba(245,158,11,0.12);
    color: var(--u-amber);
    border: 1px solid rgba(245,158,11,0.25);
}

/* ============================================================
   INFO CARD DE LA CUENTA (metadatos)
============================================================ */
.u-account-info {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
    padding: 0.75rem 1rem;
    background: var(--bg-page);
    border-radius: var(--u-rad-md);
    border: 1px solid var(--border);
    margin-bottom: 1rem;
}

.u-account-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 0.75rem;
}

.u-account-info-row .label {
    color: var(--muted);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
}

.u-account-info-row .label i {
    color: var(--u-amber);
    font-size: 0.75rem;
}

.u-account-info-row .value {
    color: var(--text);
    font-weight: 700;
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.72rem;
}

/* ============================================================
   TOGGLE SWITCH PREMIUM (estado)
============================================================ */
.u-toggle-wrap {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.25rem 1.25rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--u-rad-lg);
    transition: all 0.3s var(--u-ease);
    position: relative;
    overflow: hidden;
}

.u-toggle-wrap::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 4px;
    background: var(--u-red-lt);
    transition: background 0.3s;
}

.u-toggle-wrap.active {
    border-color: var(--u-emerald);
    background: rgba(16,185,129,0.04);
}

.u-toggle-wrap.active::before {
    background: linear-gradient(180deg, var(--u-emerald), var(--u-green));
}

.u-toggle-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.u-toggle-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: white;
    background: linear-gradient(135deg, var(--u-red-lt), var(--u-red));
    box-shadow: 0 4px 12px rgba(239,68,68,0.3);
    transition: all 0.3s var(--u-ease);
}

.u-toggle-wrap.active .u-toggle-icon {
    background: linear-gradient(135deg, var(--u-emerald), var(--u-green));
    box-shadow: 0 4px 12px rgba(16,185,129,0.35);
}

.u-toggle-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.u-toggle-title {
    font-size: 0.95rem;
    font-weight: 800;
    color: var(--u-red);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: color 0.3s;
}

.u-toggle-wrap.active .u-toggle-title {
    color: var(--u-green);
}

.u-toggle-desc {
    font-size: 0.72rem;
    color: var(--muted);
}

/* Switch */
.u-switch {
    position: relative;
    width: 56px;
    height: 30px;
    flex-shrink: 0;
}

.u-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.u-switch-slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background: var(--border);
    border-radius: 30px;
    transition: all 0.3s var(--u-ease);
    border: 2px solid var(--border);
}

.u-switch-slider::before {
    content: '';
    position: absolute;
    height: 20px;
    width: 20px;
    left: 3px;
    top: 50%;
    transform: translateY(-50%);
    background: white;
    border-radius: 50%;
    transition: all 0.3s var(--u-ease);
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.u-switch input:checked + .u-switch-slider {
    background: linear-gradient(135deg, var(--u-emerald), var(--u-green));
    border-color: var(--u-emerald);
}

.u-switch input:checked + .u-switch-slider::before {
    transform: translateY(-50%) translateX(26px);
}

/* ============================================================
   ROLES PREMIUM
============================================================ */
.u-roles-list {
    display: flex;
    flex-direction: column;
    gap: 0.6rem;
}

.u-role-option {
    position: relative;
    cursor: pointer;
}

.u-role-option input[type="checkbox"] {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.u-role-card {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 0.85rem 1rem;
    background: var(--surface);
    border: 2px solid var(--border);
    border-radius: var(--u-rad-md);
    transition: all 0.22s var(--u-ease);
    position: relative;
    overflow: hidden;
}

.u-role-card::before {
    content: '';
    position: absolute;
    left: 0; top: 0; bottom: 0;
    width: 3px;
    background: var(--border);
    transition: background 0.22s;
}

.u-role-card:hover {
    border-color: var(--u-amber-lt);
    transform: translateX(2px);
}

.u-role-check {
    width: 22px;
    height: 22px;
    border-radius: 6px;
    border: 2px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.22s;
    color: transparent;
    font-size: 0.75rem;
}

.u-role-icon {
    width: 38px;
    height: 38px;
    border-radius: var(--u-rad-sm);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: white;
    flex-shrink: 0;
}

.u-role-icon.admin       { background: linear-gradient(135deg, #f87171, #dc2626); box-shadow: 0 4px 12px rgba(239,68,68,0.3); }
.u-role-icon.archivista  { background: linear-gradient(135deg, #60a5fa, #2563eb); box-shadow: 0 4px 12px rgba(37,99,235,0.3); }
.u-role-icon.operador    { background: linear-gradient(135deg, #34d399, #059669); box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
.u-role-icon.visualizador{ background: linear-gradient(135deg, #a78bfa, #7c3aed); box-shadow: 0 4px 12px rgba(124,58,237,0.3); }

.u-role-info {
    flex: 1;
    min-width: 0;
}

.u-role-name {
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--text);
    display: block;
}

.u-role-desc {
    font-size: 0.7rem;
    color: var(--muted);
    display: block;
    margin-top: 1px;
    line-height: 1.3;
}

.u-role-badge {
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 0.65rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    flex-shrink: 0;
}

.u-role-badge.total { background: rgba(239,68,68,0.1); color: var(--u-red); border: 1px solid rgba(239,68,68,0.25); }
.u-role-badge.alto  { background: rgba(245,158,11,0.1); color: var(--u-amber); border: 1px solid rgba(245,158,11,0.25); }
.u-role-badge.medio { background: rgba(59,130,246,0.1); color: var(--u-blue); border: 1px solid rgba(59,130,246,0.25); }
.u-role-badge.bajo  { background: rgba(124,58,237,0.1); color: var(--u-purple); border: 1px solid rgba(124,58,237,0.25); }

/* Checked states */
.u-role-option input:checked + .u-role-card {
    border-color: var(--u-amber);
    background: rgba(245,158,11,0.04);
    box-shadow: 0 4px 16px rgba(245,158,11,0.12);
}

.u-role-option input:checked + .u-role-card::before {
    background: linear-gradient(180deg, var(--u-amber-lt), var(--u-amber));
}

.u-role-option input:checked + .u-role-card .u-role-check {
    background: linear-gradient(135deg, var(--u-amber-lt), var(--u-amber));
    border-color: var(--u-amber);
    color: white;
    box-shadow: 0 3px 10px rgba(245,158,11,0.35);
}

/* ============================================================
   INFO CARDS
============================================================ */
.u-info-card {
    background: linear-gradient(135deg, rgba(245,158,11,0.06), rgba(217,119,6,0.04));
    border: 1px solid rgba(245,158,11,0.18);
    border-radius: var(--u-rad-md);
    padding: 0.85rem 1rem;
    display: flex;
    gap: 10px;
    font-size: 0.78rem;
    color: var(--text);
    line-height: 1.5;
}

.u-info-card i {
    color: var(--u-amber);
    font-size: 1rem;
    flex-shrink: 0;
    margin-top: 1px;
}

.u-info-card.warning {
    background: linear-gradient(135deg, rgba(239,68,68,0.06), rgba(220,38,38,0.04));
    border-color: rgba(239,68,68,0.22);
}

.u-info-card.warning i { color: var(--u-red-lt); }

.u-info-card.info {
    background: linear-gradient(135deg, rgba(37,99,235,0.06), rgba(79,70,229,0.04));
    border-color: rgba(37,99,235,0.18);
}

.u-info-card.info i { color: var(--u-blue); }

/* ============================================================
   BARRA DE ACCIONES FIJA
============================================================ */
.u-actions-bar {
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

.u-actions-left {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.82rem;
    color: var(--muted);
}

.u-actions-left i { color: var(--u-amber); font-size: 1rem; }

.u-actions-right {
    display: flex;
    gap: 0.75rem;
}

.u-btn-form {
    padding: 0.75rem 1.5rem;
    border-radius: var(--u-rad-md);
    font-weight: 700;
    font-size: 0.88rem;
    cursor: pointer;
    transition: all 0.25s var(--u-ease);
    border: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.u-btn-form.secondary {
    background: var(--surface);
    color: var(--text);
    border: 2px solid var(--border);
}

.u-btn-form.secondary:hover {
    background: var(--bg-page);
    border-color: var(--u-amber-lt);
    color: var(--u-amber);
}

.u-btn-form.primary {
    background: linear-gradient(135deg, var(--u-amber-lt), var(--u-amber));
    color: white;
    box-shadow: 0 4px 16px rgba(245,158,11,0.35);
}

.u-btn-form.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(245,158,11,0.45);
    color: white;
}

.u-btn-form.primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

/* ============================================================
   RESPONSIVE
============================================================ */
@media (max-width: 1100px) {
    .u-form-layout { grid-template-columns: 1fr; }
    .u-form-sidebar { position: static; }
    .u-progress-steps { flex-wrap: wrap; }
    .u-progress-connector { display: none; }
}

@media (max-width: 768px) {
    .u-hero-inner { padding: 1.5rem; }
    .u-hero-title { font-size: 1.5rem; }
    .u-field-row { grid-template-columns: 1fr; }
    .u-actions-bar {
        left: 0;
        flex-direction: column;
        padding: 1rem;
    }
    .u-actions-right {
        width: 100%;
        flex-direction: column;
    }
    .u-btn-form {
        width: 100%;
        justify-content: center;
    }
    .u-progress-step { flex: 1 1 calc(50% - 0.5rem); }
}

/* ============================================================
   MODO OSCURO
============================================================ */
[data-dark="true"] .u-hero-wash,
body.dark-mode .u-hero-wash {
    background: linear-gradient(
        105deg,
        rgba(69,29,15,0.92) 0%,
        rgba(120,53,15,0.78) 50%,
        rgba(69,29,15,0.30) 100%
    );
}

body.dark-mode .u-page-root::before {
    opacity: 0.06;
    filter: brightness(0.4);
}

body.dark-mode .u-form-card,
body.dark-mode .u-progress-bar,
body.dark-mode .u-actions-bar {
    background: rgba(30, 41, 59, 0.95) !important;
}

body.dark-mode .u-form-card-header {
    background: linear-gradient(90deg, rgba(15,23,42,0.95), rgba(30,41,59,0.95)) !important;
}

body.dark-mode .u-input {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .u-input:focus {
    background: rgba(15, 23, 42, 0.8);
    border-color: var(--u-amber);
}

body.dark-mode .u-role-card,
body.dark-mode .u-toggle-wrap {
    background: rgba(15, 23, 42, 0.6);
    border-color: var(--border);
}

body.dark-mode .u-role-option input:checked + .u-role-card {
    background: rgba(245,158,11,0.08);
}

body.dark-mode .u-toggle-wrap.active {
    background: rgba(16,185,129,0.08);
}
</style>
@endsection


@section('contenido')
@php
    $userRole = $user->roles->first();
    $roleName = $userRole?->name ?? 'sinrol';
    $roleClass = in_array($roleName, ['admin','archivista','operador','visualizador']) ? $roleName : 'default';
    $initials = collect(explode(' ', trim($user->name)))
        ->filter(fn($p) => strlen($p) > 0)
        ->take(2)
        ->map(fn($p) => strtoupper($p[0]))
        ->join('');
@endphp

<div class="u-page-root">

    <!-- ══════════════════════════════════════
         HERO BANNER — TEMA NARANJA
    ══════════════════════════════════════ -->
    <div class="u-hero">
        <img
            src="{{ asset('imagenes/MODULOS/FONDO_USUARIOS.png') }}"
            alt="Fondo Usuarios"
            class="u-hero-bg"
            onerror="this.style.display='none'"
        >
        <div class="u-hero-wash"></div>
        <div class="u-hero-deco"></div>

        <div class="u-hero-inner">
            <div class="u-hero-left">
                <div class="u-hero-eyebrow">
                    <i class="bi bi-pencil-square"></i>
                    Edición de Usuario · GAMEA El Alto
                </div>
                <h1 class="u-hero-title">
                    Editar <span>{{ strtoupper($user->name) }}</span>
                </h1>
                <p class="u-hero-sub">
                    Modifique la información, credenciales y permisos del usuario
                </p>
            </div>

            <div class="u-hero-actions">
                <a href="{{ route('users.index') }}" class="u-btn u-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Volver al listado
                </a>
            </div>
        </div>
    </div>


    <!-- ══════════════════════════════════════
         INDICADOR DE PROGRESO
    ══════════════════════════════════════ -->
    <div class="u-progress-bar">
        <div class="u-progress-steps">
            <div class="u-progress-step active" data-step="1" onclick="scrollToSection('section-personal')">
                <div class="u-progress-num">1</div>
                <div class="u-progress-info">
                    <span class="u-progress-label">Datos Personales</span>
                    <span class="u-progress-desc">Nombre, cargo y unidad</span>
                </div>
            </div>
            <div class="u-progress-connector" id="conn1"></div>
            <div class="u-progress-step" data-step="2" onclick="scrollToSection('section-credentials')">
                <div class="u-progress-num">2</div>
                <div class="u-progress-info">
                    <span class="u-progress-label">Credenciales</span>
                    <span class="u-progress-desc">Email y contraseña</span>
                </div>
            </div>
            <div class="u-progress-connector" id="conn2"></div>
            <div class="u-progress-step" data-step="3" onclick="scrollToSection('section-state')">
                <div class="u-progress-num">3</div>
                <div class="u-progress-info">
                    <span class="u-progress-label">Estado</span>
                    <span class="u-progress-desc">Activar o desactivar</span>
                </div>
            </div>
            <div class="u-progress-connector" id="conn3"></div>
            <div class="u-progress-step" data-step="4" onclick="scrollToSection('section-roles')">
                <div class="u-progress-num">4</div>
                <div class="u-progress-info">
                    <span class="u-progress-label">Roles</span>
                    <span class="u-progress-desc">Permisos de acceso</span>
                </div>
            </div>
        </div>
    </div>


    <form action="{{ route('users.update', $user) }}" method="POST" id="userForm" novalidate>
        @csrf
        @method('PUT')

        <div class="u-form-layout">

            <!-- ══════════════════════════════════════
                 COLUMNA PRINCIPAL
            ══════════════════════════════════════ -->
            <div class="u-form-main">

                <!-- INFORMACIÓN PERSONAL -->
                <div class="u-form-card" id="section-personal">
                    <div class="u-form-card-header">
                        <div class="u-form-card-header-left">
                            <div class="u-form-card-icon c-blue">
                                <i class="bi bi-person-vcard-fill"></i>
                            </div>
                            <div>
                                <h3 class="u-form-card-title">Información Personal</h3>
                                <p class="u-form-card-subtitle">Datos básicos del usuario</p>
                            </div>
                        </div>
                    </div>
                    <div class="u-form-card-body">

                        <div class="u-field">
                            <label class="u-label" for="name">
                                <i class="bi bi-person-fill"></i>
                                Nombre Completo <span class="required">*</span>
                            </label>
                            <div class="u-input-wrap">
                                <input type="text" name="name" id="name" class="u-input @error('name') is-invalid @enderror"
                                       placeholder="Ej: JUAN CARLOS MAMANI FLORES" value="{{ old('name', $user->name) }}" required>
                                <i class="bi bi-person-fill u-input-icon"></i>
                                <span class="u-validation-indicator valid"><i class="bi bi-check-circle-fill"></i></span>
                                <span class="u-validation-indicator invalid"><i class="bi bi-exclamation-circle-fill"></i></span>
                            </div>
                            <div class="u-validation-msg error" id="nameError"><i class="bi bi-exclamation-circle-fill"></i> <span></span></div>
                            <div class="u-hint"><i class="bi bi-info-circle-fill"></i> Solo letras, espacios y tildes. Se convertirá a mayúsculas.</div>
                        </div>

                        <div class="u-field-row">
                            <div class="u-field">
                                <label class="u-label" for="cargo">
                                    <i class="bi bi-briefcase-fill"></i>
                                    Cargo
                                </label>
                                <div class="u-input-wrap">
                                    <input type="text" name="cargo" id="cargo" class="u-input"
                                           placeholder="Ej: JEFE DE UNIDAD" value="{{ old('cargo', $user->cargo) }}">
                                    <i class="bi bi-briefcase-fill u-input-icon"></i>
                                    <span class="u-validation-indicator valid"><i class="bi bi-check-circle-fill"></i></span>
                                    <span class="u-validation-indicator invalid"><i class="bi bi-exclamation-circle-fill"></i></span>
                                </div>
                                <div class="u-validation-msg error" id="cargoError"><i class="bi bi-exclamation-circle-fill"></i> <span></span></div>
                            </div>

                            <div class="u-field">
                                <label class="u-label" for="unidad">
                                    <i class="bi bi-building"></i>
                                    Unidad / Departamento
                                </label>
                                <div class="u-input-wrap">
                                    <input type="text" name="unidad" id="unidad" class="u-input"
                                           placeholder="Ej: ARCHIVO CENTRAL" value="{{ old('unidad', $user->unidad) }}">
                                    <i class="bi bi-building u-input-icon"></i>
                                    <span class="u-validation-indicator valid"><i class="bi bi-check-circle-fill"></i></span>
                                    <span class="u-validation-indicator invalid"><i class="bi bi-exclamation-circle-fill"></i></span>
                                </div>
                                <div class="u-validation-msg error" id="unidadError"><i class="bi bi-exclamation-circle-fill"></i> <span></span></div>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- CREDENCIALES -->
                <div class="u-form-card" id="section-credentials">
                    <div class="u-form-card-header">
                        <div class="u-form-card-header-left">
                            <div class="u-form-card-icon c-green">
                                <i class="bi bi-key-fill"></i>
                            </div>
                            <div>
                                <h3 class="u-form-card-title">Credenciales de Acceso</h3>
                                <p class="u-form-card-subtitle">Email institucional y nueva contraseña (opcional)</p>
                            </div>
                        </div>
                    </div>
                    <div class="u-form-card-body">

                        <div class="u-info-card info" style="margin-bottom: 1.25rem;">
                            <i class="bi bi-shield-lock-fill"></i>
                            <div>
                                <strong>Contraseña opcional:</strong> deje los campos en blanco para mantener la contraseña actual del usuario.
                            </div>
                        </div>

                        <div class="u-field">
                            <label class="u-label" for="email">
                                <i class="bi bi-envelope-fill"></i>
                                Correo Institucional <span class="required">*</span>
                            </label>
                            <div class="u-input-wrap">
                                <input type="email" name="email" id="email" class="u-input @error('email') is-invalid @enderror"
                                       placeholder="usuario@elalto.gob.bo" value="{{ old('email', $user->email) }}" required>
                                <i class="bi bi-envelope-fill u-input-icon"></i>
                                <span class="u-validation-indicator valid"><i class="bi bi-check-circle-fill"></i></span>
                                <span class="u-validation-indicator invalid"><i class="bi bi-exclamation-circle-fill"></i></span>
                            </div>
                            <div class="u-validation-msg error" id="emailError"><i class="bi bi-exclamation-circle-fill"></i> <span></span></div>
                            <div class="u-hint"><i class="bi bi-shield-lock-fill"></i> Debe ser del dominio <strong>@elalto.gob.bo</strong></div>
                        </div>

                        <div class="u-field-row">
                            <div class="u-field">
                                <label class="u-label" for="password">
                                    <i class="bi bi-lock-fill"></i>
                                    Nueva Contraseña
                                    <span class="optional">(opcional)</span>
                                </label>
                                <div class="u-input-wrap">
                                    <input type="password" name="password" id="password" class="u-input @error('password') is-invalid @enderror"
                                           placeholder="Dejar en blanco para no cambiar">
                                    <i class="bi bi-lock-fill u-input-icon"></i>
                                    <button type="button" class="u-input-toggle" onclick="togglePassword('password', this)" title="Mostrar/Ocultar">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <span class="u-validation-indicator valid"><i class="bi bi-check-circle-fill"></i></span>
                                    <span class="u-validation-indicator invalid"><i class="bi bi-exclamation-circle-fill"></i></span>
                                </div>

                                {{-- Medidor de fortaleza (oculto hasta escribir) --}}
                                <div class="u-strength-wrap" id="strengthWrap">
                                    <div class="u-strength-bar">
                                        <div class="u-strength-fill" id="strengthFill"></div>
                                    </div>
                                    <div class="u-strength-info">
                                        <span class="u-strength-label" id="strengthLabel">Sin contraseña</span>
                                        <div class="u-strength-checks">
                                            <span class="u-strength-check" id="chk-len"><i class="bi bi-circle"></i> 8+</span>
                                            <span class="u-strength-check" id="chk-up"><i class="bi bi-circle"></i> Mayús</span>
                                            <span class="u-strength-check" id="chk-num"><i class="bi bi-circle"></i> Núm</span>
                                            <span class="u-strength-check" id="chk-sym"><i class="bi bi-circle"></i> Símb</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="u-validation-msg error" id="passwordError"><i class="bi bi-exclamation-circle-fill"></i> <span></span></div>
                            </div>

                            <div class="u-field">
                                <label class="u-label" for="confirmPassword">
                                    <i class="bi bi-shield-lock-fill"></i>
                                    Confirmar Contraseña
                                    <span class="optional">(opcional)</span>
                                </label>
                                <div class="u-input-wrap">
                                    <input type="password" name="password_confirmation" id="confirmPassword" class="u-input"
                                           placeholder="Repita la nueva contraseña">
                                    <i class="bi bi-shield-lock-fill u-input-icon"></i>
                                    <button type="button" class="u-input-toggle" onclick="togglePassword('confirmPassword', this)" title="Mostrar/Ocultar">
                                        <i class="bi bi-eye-fill"></i>
                                    </button>
                                    <span class="u-validation-indicator valid"><i class="bi bi-check-circle-fill"></i></span>
                                    <span class="u-validation-indicator invalid"><i class="bi bi-exclamation-circle-fill"></i></span>
                                </div>
                                <div class="u-validation-msg error" id="confirmPasswordError"><i class="bi bi-exclamation-circle-fill"></i> <span></span></div>
                                <div class="u-validation-msg success" id="matchSuccess"><i class="bi bi-check-circle-fill"></i> Las contraseñas coinciden</div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>


            <!-- ══════════════════════════════════════
                 SIDEBAR
            ══════════════════════════════════════ -->
            <div class="u-form-sidebar">

                <!-- AVATAR PREVIEW + INFO DE CUENTA -->
                <div class="u-form-card">
                    <div class="u-form-card-header">
                        <div class="u-form-card-header-left">
                            <div class="u-form-card-icon c-purple">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <div>
                                <h3 class="u-form-card-title">Perfil del Usuario</h3>
                                <p class="u-form-card-subtitle">Información actual</p>
                            </div>
                        </div>
                    </div>
                    <div class="u-form-card-body">
                        <div class="u-avatar-preview">
                            <div class="u-avatar-circle" id="avatarCircle">
                                {{ $initials ?: 'U' }}
                            </div>
                            <div class="u-avatar-name" id="avatarName">{{ strtoupper($user->name) }}</div>
                            <div class="u-avatar-email" id="avatarEmail">{{ $user->email }}</div>
                            <span class="u-avatar-role">
                                <i class="bi bi-{{ $roleClass === 'admin' ? 'shield-lock-fill' : ($roleClass === 'archivista' ? 'folder-fill' : ($roleClass === 'operador' ? 'gear-fill' : ($roleClass === 'visualizador' ? 'eye-fill' : 'person-fill'))) }}"></i>
                                {{ ucfirst($roleName) }}
                            </span>
                        </div>

                        {{-- Metadatos de la cuenta --}}
                        <div class="u-account-info">
                            <div class="u-account-info-row">
                                <span class="label"><i class="bi bi-hash"></i> ID Usuario</span>
                                <span class="value">#{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="u-account-info-row">
                                <span class="label"><i class="bi bi-calendar-event"></i> Registrado</span>
                                <span class="value">{{ $user->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="u-account-info-row">
                                <span class="label"><i class="bi bi-clock-history"></i> Última edición</span>
                                <span class="value">{{ $user->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- ESTADO -->
                <div class="u-form-card" id="section-state">
                    <div class="u-form-card-header">
                        <div class="u-form-card-header-left">
                            <div class="u-form-card-icon c-green">
                                <i class="bi bi-toggle-on"></i>
                            </div>
                            <div>
                                <h3 class="u-form-card-title">Estado de la Cuenta</h3>
                                <p class="u-form-card-subtitle">¿Puede acceder al sistema?</p>
                            </div>
                        </div>
                    </div>
                    <div class="u-form-card-body">
                        <div class="u-toggle-wrap {{ old('estado', $user->estado) === 'activo' ? 'active' : '' }}" id="toggleWrap">
                            <div class="u-toggle-info">
                                <div class="u-toggle-icon">
                                    <i class="bi bi-{{ old('estado', $user->estado) === 'activo' ? 'check-circle-fill' : 'x-circle-fill' }}" id="toggleIcon"></i>
                                </div>
                                <div class="u-toggle-text">
                                    <span class="u-toggle-title" id="toggleTitle">
                                        {{ old('estado', $user->estado) === 'activo' ? 'Cuenta Activa' : 'Cuenta Inactiva' }}
                                    </span>
                                    <span class="u-toggle-desc" id="toggleDesc">
                                        {{ old('estado', $user->estado) === 'activo' ? 'El usuario puede acceder al sistema' : 'El usuario NO puede acceder' }}
                                    </span>
                                </div>
                            </div>
                            <label class="u-switch">
                                <input type="checkbox" name="estado" id="estado" value="activo"
                                    {{ old('estado', $user->estado) === 'activo' ? 'checked' : '' }}>
                                <span class="u-switch-slider"></span>
                            </label>
                        </div>
                    </div>
                </div>


                <!-- ROLES -->
                <div class="u-form-card" id="section-roles">
                    <div class="u-form-card-header">
                        <div class="u-form-card-header-left">
                            <div class="u-form-card-icon c-amber">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div>
                                <h3 class="u-form-card-title">Roles y Permisos</h3>
                                <p class="u-form-card-subtitle">Niveles de acceso</p>
                            </div>
                        </div>
                    </div>
                    <div class="u-form-card-body">

                        <div class="u-info-card" style="margin-bottom: 1rem;">
                            <i class="bi bi-info-circle-fill"></i>
                            <div>Seleccione <strong>al menos un rol</strong> para el usuario. Puede asignar múltiples roles.</div>
                        </div>

                        <div class="u-roles-list">

                            <div class="u-role-option">
                                <input type="checkbox" name="roles[]" id="role_admin" value="admin"
                                    {{ $user->hasRole('admin') ? 'checked' : '' }}>
                                <label class="u-role-card" for="role_admin">
                                    <div class="u-role-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="u-role-icon admin"><i class="bi bi-shield-lock-fill"></i></div>
                                    <div class="u-role-info">
                                        <span class="u-role-name">Administrador</span>
                                        <span class="u-role-desc">Acceso total: gestión y configuración</span>
                                    </div>
                                    <span class="u-role-badge total">Total</span>
                                </label>
                            </div>

                            <div class="u-role-option">
                                <input type="checkbox" name="roles[]" id="role_archivista" value="archivista"
                                    {{ $user->hasRole('archivista') ? 'checked' : '' }}>
                                <label class="u-role-card" for="role_archivista">
                                    <div class="u-role-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="u-role-icon archivista"><i class="bi bi-folder-fill"></i></div>
                                    <div class="u-role-info">
                                        <span class="u-role-name">Archivista</span>
                                        <span class="u-role-desc">Gestión de contratos y actas</span>
                                    </div>
                                    <span class="u-role-badge alto">Alto</span>
                                </label>
                            </div>

                            <div class="u-role-option">
                                <input type="checkbox" name="roles[]" id="role_operador" value="operador"
                                    {{ $user->hasRole('operador') ? 'checked' : '' }}>
                                <label class="u-role-card" for="role_operador">
                                    <div class="u-role-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="u-role-icon operador"><i class="bi bi-gear-fill"></i></div>
                                    <div class="u-role-info">
                                        <span class="u-role-name">Operador</span>
                                        <span class="u-role-desc">Registro y generación de actas</span>
                                    </div>
                                    <span class="u-role-badge medio">Medio</span>
                                </label>
                            </div>

                            <div class="u-role-option">
                                <input type="checkbox" name="roles[]" id="role_visualizador" value="visualizador"
                                    {{ $user->hasRole('visualizador') ? 'checked' : '' }}>
                                <label class="u-role-card" for="role_visualizador">
                                    <div class="u-role-check"><i class="bi bi-check-lg"></i></div>
                                    <div class="u-role-icon visualizador"><i class="bi bi-eye-fill"></i></div>
                                    <div class="u-role-info">
                                        <span class="u-role-name">Visualizador</span>
                                        <span class="u-role-desc">Solo consulta y visualización</span>
                                    </div>
                                    <span class="u-role-badge bajo">Bajo</span>
                                </label>
                            </div>

                        </div>

                        <div class="u-validation-msg error" id="rolesError" style="margin-top:0.75rem;"><i class="bi bi-exclamation-circle-fill"></i> Debe seleccionar al menos un rol</div>

                        @error('roles')
                            <div style="color: var(--u-red-lt); font-size: 0.75rem; margin-top: 0.5rem; display:flex; align-items:center; gap:5px;">
                                <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

            </div>

        </div>
    </form>

</div>


<!-- ══════════════════════════════════════
     BARRA DE ACCIONES FIJA
══════════════════════════════════════ -->
<div class="u-actions-bar">
    <div class="u-actions-left">
        <i class="bi bi-shield-fill-check"></i>
        <span>Formulario protegido · ID #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</span>
    </div>
    <div class="u-actions-right">
        <a href="{{ route('users.index') }}" class="u-btn-form secondary">
            <i class="bi bi-x-circle"></i> Cancelar
        </a>
        <button type="submit" form="userForm" class="u-btn-form primary" id="submitBtn">
            <i class="bi bi-check-circle-fill"></i> Actualizar Usuario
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
const form            = document.getElementById('userForm');
const submitBtn       = document.getElementById('submitBtn');
const nameInput       = document.getElementById('name');
const cargoInput      = document.getElementById('cargo');
const unidadInput     = document.getElementById('unidad');
const emailInput      = document.getElementById('email');
const password        = document.getElementById('password');
const confirmPassword = document.getElementById('confirmPassword');
const avatarCircle    = document.getElementById('avatarCircle');
const avatarName      = document.getElementById('avatarName');
const avatarEmail     = document.getElementById('avatarEmail');
const estadoCheckbox  = document.getElementById('estado');
const toggleWrap      = document.getElementById('toggleWrap');
const toggleTitle     = document.getElementById('toggleTitle');
const toggleDesc      = document.getElementById('toggleDesc');
const toggleIcon      = document.getElementById('toggleIcon');
const strengthWrap    = document.getElementById('strengthWrap');

/* ============================================================
   SCROLL A SECCIÓN
============================================================ */
function scrollToSection(id) {
    const el = document.getElementById(id);
    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/* ============================================================
   ACTUALIZAR PROGRESO
============================================================ */
function updateProgress(completedSteps) {
    const steps = document.querySelectorAll('.u-progress-step');
    const connectors = document.querySelectorAll('.u-progress-connector');

    steps.forEach((step, idx) => {
        const stepNum = idx + 1;
        step.classList.remove('active', 'completed');

        if (completedSteps.includes(stepNum)) {
            step.classList.add('completed');
        } else if (!completedSteps.includes(stepNum) && (completedSteps.length === 0 || stepNum === Math.max(...completedSteps) + 1)) {
            step.classList.add('active');
        }
    });

    connectors.forEach((conn, idx) => {
        conn.classList.toggle('completed', completedSteps.includes(idx + 1));
    });
}

/* ============================================================
   ACTUALIZAR AVATAR
============================================================ */
function updateAvatar() {
    const name = nameInput.value.trim();
    const email = emailInput.value.trim();

    if (name.length >= 2) {
        const parts = name.split(' ').filter(p => p.length > 0);
        const initials = (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
        avatarCircle.textContent = initials;
        avatarName.textContent = name;
    } else {
        avatarCircle.textContent = 'U';
        avatarName.textContent = 'Nombre del Usuario';
    }

    avatarEmail.textContent = email || 'correo@elalto.gob.bo';
}

/* ============================================================
   VALIDACIÓN GENÉRICA
============================================================ */
function setFieldState(input, state, errorId, errorMsg) {
    const errorDiv = document.getElementById(errorId);
    input.classList.remove('is-valid', 'is-invalid');

    if (state === 'valid') {
        input.classList.add('is-valid');
        if (errorDiv) errorDiv.classList.remove('show');
    } else if (state === 'invalid') {
        input.classList.add('is-invalid');
        if (errorDiv && errorMsg) {
            errorDiv.classList.add('show');
            const span = errorDiv.querySelector('span');
            if (span) span.textContent = errorMsg;
        }
    } else {
        if (errorDiv) errorDiv.classList.remove('show');
    }
}

/* ============================================================
   VALIDACIÓN DE NOMBRE
============================================================ */
nameInput.addEventListener('input', function() {
    this.value = this.value.toUpperCase();
    const value = this.value;

    updateAvatar();

    if (value.length === 0) {
        setFieldState(this, 'neutral', 'nameError');
        return;
    }

    const regex = /^[A-ZÁÉÍÓÚÑ\s]*$/;

    if (!regex.test(value)) {
        setFieldState(this, 'invalid', 'nameError', 'Solo letras, espacios y tildes');
    } else if (value.length < 3) {
        setFieldState(this, 'invalid', 'nameError', 'Mínimo 3 caracteres');
    } else {
        setFieldState(this, 'valid', 'nameError');
    }

    checkProgress();
});

/* ============================================================
   VALIDACIÓN DE CARGO
============================================================ */
cargoInput.addEventListener('input', function() {
    const value = this.value;
    if (value.length === 0) { setFieldState(this, 'neutral', 'cargoError'); return; }

    const regex = /^[A-Za-z0-9\s.,]*$/;
    if (!regex.test(value)) {
        setFieldState(this, 'invalid', 'cargoError', 'Solo letras, números, puntos y comas');
    } else {
        setFieldState(this, 'valid', 'cargoError');
    }
});

/* ============================================================
   VALIDACIÓN DE UNIDAD
============================================================ */
unidadInput.addEventListener('input', function() {
    const value = this.value;
    if (value.length === 0) { setFieldState(this, 'neutral', 'unidadError'); return; }

    const regex = /^[A-Za-z0-9\s.,-]*$/;
    if (!regex.test(value)) {
        setFieldState(this, 'invalid', 'unidadError', 'Solo letras, números, puntos, comas y guiones');
    } else {
        setFieldState(this, 'valid', 'unidadError');
    }
});

/* ============================================================
   VALIDACIÓN DE EMAIL
============================================================ */
emailInput.addEventListener('input', function() {
    const value = this.value;
    updateAvatar();

    if (value.length === 0) { setFieldState(this, 'neutral', 'emailError'); return; }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(value)) {
        setFieldState(this, 'invalid', 'emailError', 'Correo electrónico inválido');
    } else if (!value.endsWith('@elalto.gob.bo')) {
        setFieldState(this, 'invalid', 'emailError', 'Debe ser del dominio @elalto.gob.bo');
    } else {
        setFieldState(this, 'valid', 'emailError');
    }

    checkProgress();
});

/* ============================================================
   MEDIDOR DE FORTALEZA (solo si se escribe contraseña)
============================================================ */
password.addEventListener('input', function() {
    const val = this.value;
    const fill = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');

    // Mostrar/ocultar medidor
    if (val.length === 0) {
        strengthWrap.classList.remove('visible');
        setFieldState(this, 'neutral', 'passwordError');
        if (confirmPassword.value) validatePasswordMatch();
        checkProgress();
        return;
    }

    strengthWrap.classList.add('visible');

    const hasLen = val.length >= 8;
    const hasUp  = /[A-Z]/.test(val);
    const hasNum = /[0-9]/.test(val);
    const hasSym = /[^a-zA-Z0-9]/.test(val);

    updateCheck('chk-len', hasLen);
    updateCheck('chk-up', hasUp);
    updateCheck('chk-num', hasNum);
    updateCheck('chk-sym', hasSym);

    const score = [hasLen, hasUp, hasNum, hasSym].filter(Boolean).length;

    fill.className = 'u-strength-fill';
    label.className = 'u-strength-label';

    if (score <= 1) {
        fill.classList.add('weak');
        label.classList.add('weak');
        label.textContent = 'Débil';
        setFieldState(this, 'invalid', 'passwordError', 'Use mayúsculas, números y símbolos');
    } else if (score === 2) {
        fill.classList.add('fair');
        label.classList.add('fair');
        label.textContent = 'Aceptable';
        setFieldState(this, 'valid', 'passwordError');
    } else if (score === 3) {
        fill.classList.add('good');
        label.classList.add('good');
        label.textContent = 'Buena';
        setFieldState(this, 'valid', 'passwordError');
    } else {
        fill.classList.add('strong');
        label.classList.add('strong');
        label.textContent = 'Fuerte';
        setFieldState(this, 'valid', 'passwordError');
    }

    if (confirmPassword.value) validatePasswordMatch();
    checkProgress();
});

function updateCheck(id, pass) {
    const el = document.getElementById(id);
    if (pass) {
        el.classList.add('pass');
        el.innerHTML = '<i class="bi bi-check-circle-fill"></i> ' + el.textContent.trim().replace('✓ ', '');
    } else {
        el.classList.remove('pass');
        el.innerHTML = '<i class="bi bi-circle"></i> ' + el.textContent.trim().replace('✓ ', '');
    }
}

/* ============================================================
   COINCIDENCIA DE CONTRASEÑAS
============================================================ */
confirmPassword.addEventListener('input', validatePasswordMatch);

function validatePasswordMatch() {
    const val = confirmPassword.value;
    const errDiv = document.getElementById('confirmPasswordError');
    const okDiv  = document.getElementById('matchSuccess');

    if (val.length === 0) {
        setFieldState(confirmPassword, 'neutral', 'confirmPasswordError');
        okDiv.classList.remove('show');
        return;
    }

    if (val === password.value) {
        setFieldState(confirmPassword, 'valid', 'confirmPasswordError');
        errDiv.classList.remove('show');
        okDiv.classList.add('show');
    } else {
        setFieldState(confirmPassword, 'invalid', 'confirmPasswordError', 'Las contraseñas no coinciden');
        okDiv.classList.remove('show');
    }

    checkProgress();
}

/* ============================================================
   VALIDACIÓN DE ROLES
============================================================ */
document.querySelectorAll('input[name="roles[]"]').forEach(cb => {
    cb.addEventListener('change', () => {
        const checked = document.querySelectorAll('input[name="roles[]"]:checked').length;
        const errDiv = document.getElementById('rolesError');
        errDiv.classList.toggle('show', checked === 0);
        checkProgress();
    });
});

/* ============================================================
   TOGGLE DE ESTADO
============================================================ */
estadoCheckbox.addEventListener('change', function() {
    const isActive = this.checked;
    toggleWrap.classList.toggle('active', isActive);
    toggleTitle.textContent = isActive ? 'Cuenta Activa' : 'Cuenta Inactiva';
    toggleDesc.textContent = isActive ? 'El usuario puede acceder al sistema' : 'El usuario NO puede acceder';
    toggleIcon.className = 'bi bi-' + (isActive ? 'check-circle-fill' : 'x-circle-fill');
});

/* ============================================================
   VERIFICAR PROGRESO
============================================================ */
function checkProgress() {
    const completed = [];

    if (nameInput.classList.contains('is-valid')) completed.push(1);
    if (emailInput.classList.contains('is-valid') &&
        (password.value === '' || password.classList.contains('is-valid')) &&
        (confirmPassword.value === '' || confirmPassword.classList.contains('is-valid'))) {
        completed.push(2);
    }
    completed.push(3);
    const rolesChecked = document.querySelectorAll('input[name="roles[]"]:checked').length;
    if (rolesChecked > 0) completed.push(4);

    updateProgress(completed);
}

/* ============================================================
   TOGGLE PASSWORD
============================================================ */
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash-fill';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-fill';
    }
}

/* ============================================================
   ENVÍO DEL FORMULARIO
============================================================ */
form.addEventListener('submit', function(e) {
    let isValid = true;
    let errors = [];

    if (!nameInput.classList.contains('is-valid')) {
        isValid = false;
        errors.push('• Nombre inválido o muy corto');
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(emailInput.value) || !emailInput.value.endsWith('@elalto.gob.bo')) {
        isValid = false;
        errors.push('• Correo institucional inválido');
    }

    // Validación de contraseña solo si se está cambiando
    if (password.value.length > 0) {
        if (password.value.length < 8) {
            isValid = false;
            errors.push('• La contraseña debe tener al menos 8 caracteres');
        }
        if (password.value !== confirmPassword.value) {
            isValid = false;
            errors.push('• Las contraseñas no coinciden');
        }
    } else if (confirmPassword.value.length > 0) {
        isValid = false;
        errors.push('• Debe ingresar la contraseña nueva primero');
    }

    const checkedRoles = document.querySelectorAll('input[name="roles[]"]:checked').length;
    if (checkedRoles === 0) {
        isValid = false;
        errors.push('• Debe seleccionar al menos un rol');
        document.getElementById('rolesError').classList.add('show');
    }

    if (!isValid) {
        e.preventDefault();
        Swal.fire({
            icon: 'error',
            title: 'Campos Inválidos',
            html: `<div style="text-align:left; color:#64748b; font-size:0.88rem; line-height:1.8;">${errors.join('<br>')}</div>`,
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-4' }
        });
        return false;
    }

    // Confirmación antes de enviar
    Swal.fire({
        title: '¿Confirmar actualización?',
        html: `<p style="color:#64748b;">Se actualizarán los datos del usuario <strong style="color:#1e293b;">${nameInput.value}</strong></p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#d97706',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-check-circle-fill"></i>&nbsp; Sí, actualizar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-4' }
    }).then((result) => {
        if (result.isConfirmed) {
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Actualizando...';
            submitBtn.disabled = true;
            form.submit();
        }
    });

    e.preventDefault();
});

/* ============================================================
   INICIALIZACIÓN
============================================================ */
checkProgress();

/* ============================================================
   ALERTAS DE SESIÓN
============================================================ */
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: '¡Operación exitosa!',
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