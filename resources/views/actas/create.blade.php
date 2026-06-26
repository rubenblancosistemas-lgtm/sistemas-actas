@extends('layouts.app-moderno')

@section('title', 'Nueva Acta de Entrega — GAMEA El Alto')

@section('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
/* ================================================
   VARIABLES GLOBALES 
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
.aa-root {
    min-height: 100vh;
    padding: 0 0 3rem 0;
    position: relative;
    overflow-x: hidden;
}

/* CAPA 1: IMAGEN PRINCIPAL (FONDO_CONTRACT.jpg) */
.aa-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("{{ asset('imagenes/MODULOS/FONDO_CONTRACT.jpg') }}");
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    opacity: 0.10;
    z-index: 0;
    pointer-events: none;
    filter: saturate(0.85) brightness(0.92);
}

/* CAPA 2: IMAGEN SECUNDARIA (TRAMITES.png) */
.aa-root::after {
    content: '';
    position: fixed;
    inset: 0;
    background-image: url("{{ asset('imagenes/MODULOS/TRAMITES.png') }}");
    background-size: contain;
    background-position: right bottom;
    background-repeat: no-repeat;
    opacity: 0.05;
    z-index: 0;
    pointer-events: none;
    filter: grayscale(1) brightness(1.2);
}

/* CAPA 3: OVERLAY DE COLOR */
.aa-overlay {
    position: fixed;
    inset: 0;
    background: 
        radial-gradient(ellipse 80% 50% at 0% 0%, rgba(37,99,235,0.06) 0%, transparent 55%),
        radial-gradient(ellipse 60% 45% at 100% 100%, rgba(245,158,11,0.05) 0%, transparent 55%),
        linear-gradient(160deg, rgba(240,244,255,0.90) 0%, rgba(232,237,248,0.92) 40%, rgba(245,247,252,0.94) 100%);
    z-index: 0;
    pointer-events: none;
}

.aa-root > * { position: relative; z-index: 1; }

/* ================================================
   HERO SECTION PREMIUM
=============================================== */
.aa-hero {
    position: relative;
    border-radius: 0 0 var(--r-xl) var(--r-xl);
    overflow: hidden;
    min-height: 260px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 2.5rem;
    background: linear-gradient(135deg, 
        rgba(14, 124, 110, 0.85) 0%, 
        rgba(27, 192, 170, 0.664) 35%, 
        rgba(172, 214, 17, 0.65) 70%, 
        rgba(43, 133, 21, 0.55) 100%);
    backdrop-filter: blur(4px);
    box-shadow: 0 12px 40px rgba(0,0,0,0.18);
}

.aa-hero-img {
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

.aa-hero-tex {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='32' height='32' viewBox='0 0 32 32' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='16' cy='16' r='1.2' fill='%23ffffff' fill-opacity='0.04'/%3E%3C/svg%3E");
    z-index: 1;
    pointer-events: none;
}

.aa-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}

.aa-orb-1 {
    width: 260px; height: 260px;
    border: 2px solid rgba(245,158,11,0.25);
    top: -110px; right: 200px;
    animation: float 8s ease-in-out infinite;
}

.aa-orb-2 {
    width: 380px; height: 380px;
    border: 1.5px solid rgba(255,255,255,0.10);
    top: -180px; right: 100px;
    animation: float 12s ease-in-out infinite reverse;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-20px); }
}

.aa-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    z-index: 2;
    pointer-events: none;
}

.aa-hero-inner {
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

.aa-hero-left {
    display: flex;
    align-items: center;
    gap: 1.3rem;
}

.aa-hero-icon {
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

.aa-hero-icon:hover {
    transform: scale(1.08) rotate(-5deg);
}

.aa-hero-text {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.aa-hero-eyebrow {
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

.aa-hero-title {
    font-size: 2.2rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 4px 24px rgba(0,0,0,0.52);
    margin: 0;
}

.aa-hero-title em {
    font-style: normal;
    background: linear-gradient(90deg, var(--gold-200), var(--gold-300));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.aa-hero-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.72);
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 4px;
}

.aa-hero-sub i { color: var(--gold-300); }

.aa-hero-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.aa-btn {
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

.aa-btn-gold {
    background: linear-gradient(135deg, var(--gold-300), var(--gold-400));
    color: var(--navy-900);
    box-shadow: 0 6px 24px rgba(245,158,11,0.42);
}

.aa-btn-gold:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 36px rgba(245,158,11,0.55);
    color: var(--navy-950);
}

.aa-btn-ghost {
    background: rgba(255,255,255,0.16);
    color: white;
    border: 2.2px solid rgba(255,255,255,0.34);
    backdrop-filter: blur(12px);
}

.aa-btn-ghost:hover {
    background: rgba(255,255,255,0.26);
    border-color: rgba(255,255,255,0.52);
    color: white;
}

/* ================================================
   INFO BAR - DATOS DEL CONTRATO
=============================================== */
.aa-info-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin: 0 2rem 2rem;
}

.aa-info-item {
    background: rgba(255,255,255,0.96);
    backdrop-filter: blur(16px);
    border-radius: var(--r-md);
    padding: 1rem 1.3rem;
    box-shadow: var(--sh);
    border: 1.5px solid rgba(203,213,225,0.65);
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s var(--ease);
}

.aa-info-item:hover {
    transform: translateY(-3px);
    box-shadow: var(--sh-md);
}

.aa-info-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--r-sm);
    background: linear-gradient(135deg, var(--navy-400), var(--navy-600));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
    box-shadow: 0 5px 14px rgba(37,99,235,0.35);
}

.aa-info-label {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--slate-500);
    margin-bottom: 2px;
}

.aa-info-value {
    font-size: 0.92rem;
    font-weight: 800;
    color: var(--slate-900);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ================================================
   FORMULARIO PRINCIPAL
=============================================== */
.aa-form {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 1.5rem;
}

/* ================================================
   TARJETAS PREMIUM
=============================================== */
.aa-card {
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

.aa-card:nth-child(1) { animation-delay: 0.1s; }
.aa-card:nth-child(2) { animation-delay: 0.2s; }
.aa-card:nth-child(3) { animation-delay: 0.3s; }

@keyframes cardIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.aa-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--sh-lg);
}

.aa-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--navy-500), var(--navy-400));
}

.aa-card.c-green::before { background: linear-gradient(90deg, #16a34a, #22c55e); }
.aa-card.c-amber::before { background: linear-gradient(90deg, var(--gold-400), var(--gold-300)); }
.aa-card.c-purple::before { background: linear-gradient(90deg, var(--c-purple), #a78bfa); }

.aa-card-header {
    padding: 1.2rem 1.6rem;
    background: linear-gradient(135deg, rgba(240,244,255,0.96) 0%, rgba(248,250,252,0.90) 100%);
    border-bottom: 1.5px solid var(--slate-100);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 13px;
}

.aa-card-header-left {
    display: flex;
    align-items: center;
    gap: 13px;
}

.aa-card-icon {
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

.aa-card.c-blue .aa-card-icon { background: linear-gradient(135deg, var(--navy-400), var(--navy-600)); }
.aa-card.c-green .aa-card-icon { background: linear-gradient(135deg, #4ade80, #16a34a); }
.aa-card.c-amber .aa-card-icon { background: linear-gradient(135deg, var(--gold-300), var(--gold-500)); }
.aa-card.c-purple .aa-card-icon { background: linear-gradient(135deg, #a78bfa, #7c3aed); }

.aa-card-title {
    font-size: 0.98rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
    letter-spacing: -0.3px;
}

.aa-card-subtitle {
    font-size: 0.73rem;
    color: var(--slate-500);
    margin: 2px 0 0 0;
    font-weight: 500;
}

.aa-card-body {
    padding: 1.6rem;
}

/* Botón agregar documento */
.aa-btn-add {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 0.55rem 1.1rem;
    border-radius: 30px;
    background: linear-gradient(135deg, var(--c-green), #22c55e);
    color: white;
    font-size: 0.82rem;
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: all 0.28s var(--ease);
    box-shadow: 0 4px 14px rgba(22,163,74,0.35);
}

.aa-btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(22,163,74,0.45);
}

/* ================================================
   CAMPOS DEL FORMULARIO
=============================================== */
.aa-field {
    margin-bottom: 1.3rem;
    position: relative;
}

.aa-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.76rem;
    font-weight: 700;
    color: var(--slate-700);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.6rem;
}

.aa-label i {
    font-size: 0.88rem;
    color: var(--navy-500);
}

.aa-label .required {
    color: var(--c-red);
    font-weight: 900;
    font-size: 0.88rem;
}

.aa-input-wrap {
    position: relative;
}

.aa-input-icon {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--slate-400);
    font-size: 0.98rem;
    pointer-events: none;
    z-index: 2;
    transition: color 0.25s;
}

.aa-input,
.aa-select {
    width: 100%;
    padding: 0.82rem 1rem 0.82rem 2.7rem;
    border: 2px solid var(--slate-200);
    border-radius: var(--r-md);
    font-size: 0.90rem;
    font-family: 'Inter', sans-serif;
    background: white;
    color: var(--slate-900);
    outline: none;
    transition: all 0.25s var(--ease);
}

.aa-select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 11px center;
    padding-right: 2.4rem;
    cursor: pointer;
}

.aa-input:focus,
.aa-select:focus {
    border-color: var(--navy-500);
    box-shadow: 0 0 0 4px rgba(37,99,235,0.11), 0 5px 18px rgba(0,0,0,0.07);
}

.aa-input:focus ~ .aa-input-icon,
.aa-select:focus ~ .aa-input-icon {
    color: var(--navy-500);
}

.aa-input::placeholder {
    color: var(--slate-400);
}

.aa-hint {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.70rem;
    color: var(--slate-500);
    margin-top: 6px;
    padding-left: 4px;
}

.aa-hint i {
    color: var(--navy-400);
    font-size: 0.83rem;
}

/* Validación */
.aa-input.is-valid,
.aa-select.is-valid {
    border-color: var(--c-green);
    background: linear-gradient(135deg, rgba(22,163,74,0.02), rgba(34,197,94,0.03));
}

.aa-input.is-valid ~ .aa-input-icon,
.aa-select.is-valid ~ .aa-input-icon {
    color: var(--c-green);
}

.aa-input.is-invalid,
.aa-select.is-invalid {
    border-color: var(--c-red);
    background: linear-gradient(135deg, rgba(220,38,38,0.02), rgba(220,38,38,0.03));
    animation: shake 0.4s ease;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

/* ================================================
   DOCUMENTO ITEM - TARJETA DINÁMICA
=============================================== */
.aa-doc-item {
    background: rgba(248,250,252,0.85);
    border: 2px solid var(--slate-200);
    border-radius: var(--r-md);
    padding: 1.3rem;
    margin-bottom: 1rem;
    position: relative;
    transition: all 0.3s var(--ease);
    animation: docIn 0.4s var(--ease);
}

@keyframes docIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.aa-doc-item:hover {
    border-color: var(--navy-300);
    background: rgba(240,244,255,0.85);
}

.aa-doc-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 1rem;
    padding-bottom: 0.8rem;
    border-bottom: 1.5px dashed var(--slate-200);
}

.aa-doc-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 0.92rem;
    font-weight: 800;
    color: var(--slate-900);
    margin: 0;
}

.aa-doc-number {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    font-size: 0.88rem;
    font-weight: 800;
    box-shadow: 0 4px 12px rgba(37,99,235,0.35);
}

.aa-doc-remove {
    width: 36px;
    height: 36px;
    border-radius: var(--r-sm);
    background: rgba(220,38,38,0.10);
    color: var(--c-red);
    border: 1.5px solid rgba(220,38,38,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.25s var(--ease);
}

.aa-doc-remove:hover {
    background: var(--c-red);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(220,38,38,0.35);
}

/* ================================================
   PANEL LATERAL - DESTINATARIO
=============================================== */
.aa-sidebar {
    position: sticky;
    top: 20px;
}

.aa-dest-card {
    background: linear-gradient(135deg, rgba(254,243,199,0.96) 0%, rgba(252,211,77,0.96) 100%);
    backdrop-filter: blur(16px);
    border-radius: var(--r-lg);
    box-shadow: var(--sh-md);
    border: 1.8px solid rgba(245,158,11,0.28);
    overflow: hidden;
    margin-bottom: 1.5rem;
    animation: cardIn 0.6s var(--ease) 0.3s backwards;
}

.aa-dest-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 5px;
    background: linear-gradient(90deg, var(--gold-400), var(--gold-300));
}

.aa-dest-header {
    padding: 1.15rem 1.4rem;
    background: linear-gradient(135deg, rgba(255,255,255,0.38) 0%, rgba(255,255,255,0.18) 100%);
    border-bottom: 1.8px solid rgba(245,158,11,0.18);
    display: flex;
    align-items: center;
    gap: 11px;
}

.aa-dest-icon {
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

.aa-dest-title {
    font-size: 0.96rem;
    font-weight: 800;
    color: var(--gold-600);
    margin: 0;
    letter-spacing: -0.3px;
}

.aa-dest-subtitle {
    font-size: 0.70rem;
    color: var(--gold-600);
    opacity: 0.73;
    margin: 2px 0 0 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.aa-dest-body {
    padding: 1.4rem;
}

.aa-dest-card .aa-label {
    color: var(--gold-600);
}

.aa-dest-card .aa-label i {
    color: var(--gold-500);
}

.aa-dest-card .aa-input {
    background: rgba(255,255,255,0.83);
    border-color: rgba(245,158,11,0.28);
}

.aa-dest-card .aa-input:focus {
    border-color: var(--gold-500);
    box-shadow: 0 0 0 4px rgba(245,158,11,0.13);
    background: white;
}

/* Info del contrato asociado */
.aa-contract-card {
    background: linear-gradient(135deg, var(--navy-800) 0%, var(--navy-600) 55%, var(--gold-500) 130%);
    border-radius: var(--r-lg);
    padding: 1.5rem 1.6rem;
    box-shadow: 0 16px 48px rgba(15,32,68,0.38);
    position: relative;
    overflow: hidden;
    border: 1.8px solid rgba(255,255,255,0.15);
    animation: cardIn 0.6s var(--ease) 0.4s backwards;
}

.aa-contract-card::before {
    content: '';
    position: absolute;
    top: -70px; right: -50px;
    width: 240px; height: 240px;
    border-radius: 50%;
    background: rgba(255,255,255,0.10);
    pointer-events: none;
}

.aa-contract-header {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 1.2rem;
    position: relative;
    z-index: 1;
}

.aa-contract-icon {
    width: 44px;
    height: 44px;
    border-radius: var(--r-md);
    background: rgba(255,255,255,0.22);
    border: 2px solid rgba(255,255,255,0.32);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.3rem;
    backdrop-filter: blur(10px);
    flex-shrink: 0;
}

.aa-contract-title {
    font-size: 0.92rem;
    font-weight: 800;
    color: white;
    margin: 0;
    letter-spacing: -0.3px;
}

.aa-contract-subtitle {
    font-size: 0.68rem;
    color: rgba(255,255,255,0.75);
    margin: 2px 0 0 0;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.aa-contract-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    position: relative;
    z-index: 1;
}

.aa-contract-item {
    background: rgba(255,255,255,0.95);
    border-radius: var(--r-sm);
    padding: 0.75rem 0.95rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    transition: all 0.25s;
}

.aa-contract-item:hover {
    background: white;
    transform: translateX(3px);
}

.aa-contract-item-label {
    font-size: 0.70rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--slate-500);
    display: flex;
    align-items: center;
    gap: 6px;
}

.aa-contract-item-label i {
    color: var(--navy-500);
    font-size: 0.85rem;
}

.aa-contract-item-value {
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--slate-900);
    text-align: right;
    max-width: 60%;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.aa-contract-item-value.monto {
    color: var(--c-green);
    font-family: 'JetBrains Mono', monospace;
}

/* ================================================
   BOTONES DE ACCIÓN
=============================================== */
.aa-actions {
    display: flex;
    gap: 11px;
    justify-content: flex-end;
    padding: 1.2rem 1.4rem;
    background: linear-gradient(135deg, rgba(248,250,252,0.94) 0%, rgba(241,245,249,0.94) 100%);
    border-radius: var(--r-lg);
    box-shadow: var(--sh);
    border: 1.3px solid rgba(203,213,225,0.63);
    margin-top: 0.95rem;
    animation: cardIn 0.6s var(--ease) 0.5s backwards;
}

.aa-btn-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 0.88rem 2rem;
    border-radius: 50px;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.28s var(--ease);
    text-decoration: none;
    white-space: nowrap;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    min-width: 155px;
}

.aa-btn-save {
    background: linear-gradient(135deg, var(--c-green), #22c55e);
    color: white;
    box-shadow: 0 6px 22px rgba(22,163,74,0.40);
}

.aa-btn-save:hover {
    transform: translateY(-3px);
    box-shadow: 0 11px 34px rgba(22,163,74,0.53);
    color: white;
}

.aa-btn-cancel {
    background: white;
    color: var(--slate-600);
    border: 2px solid var(--slate-300);
}

.aa-btn-cancel:hover {
    background: var(--slate-100);
    color: var(--slate-900);
    border-color: var(--slate-400);
    transform: translateY(-2px);
}

/* ================================================
   CONTADOR DE DOCUMENTOS
=============================================== */
.aa-doc-counter {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    background: linear-gradient(135deg, var(--navy-500), var(--navy-600));
    color: white;
    border-radius: 30px;
    font-size: 0.78rem;
    font-weight: 700;
    box-shadow: 0 4px 14px rgba(37,99,235,0.35);
}

.aa-doc-counter i {
    font-size: 0.9rem;
}

/* ================================================
   RESPONSIVE
=============================================== */
@media (max-width: 1200px) {
    .aa-info-bar { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 992px) {
    .aa-hero-inner { padding: 1.7rem 1.4rem 2rem; }
    .aa-hero-title { font-size: 1.6rem; }
    .aa-sidebar { position: static; }
}

@media (max-width: 768px) {
    .aa-info-bar { grid-template-columns: 1fr; margin: 0 0.95rem 1.5rem; }
    .aa-form { padding: 0 0.73rem; }
    .aa-card-body { padding: 1.15rem; }
    .aa-actions { flex-direction: column; }
    .aa-btn-action { width: 100%; justify-content: center; }
}

/* ================================================
   MODO OSCURO
=============================================== */
[data-dark="true"] .aa-root::before,
body.dark-mode .aa-root::before {
    opacity: 0.07;
    filter: saturate(0.63) brightness(0.53);
}

body.dark-mode .aa-card,
body.dark-mode .aa-actions,
body.dark-mode .aa-info-item {
    background: rgba(30,41,59,0.96) !important;
    border-color: var(--border);
}

body.dark-mode .aa-card-header {
    background: rgba(15,23,42,0.96) !important;
    border-bottom-color: var(--border);
}

body.dark-mode .aa-input,
body.dark-mode .aa-select {
    background: rgba(15,23,42,0.58);
    border-color: var(--border);
    color: var(--text);
}

body.dark-mode .aa-input:focus,
body.dark-mode .aa-select:focus {
    background: rgba(15,23,42,0.78);
    border-color: var(--navy-500);
}

body.dark-mode .aa-doc-item {
    background: rgba(15,23,42,0.5) !important;
    border-color: var(--border);
}

body.dark-mode .aa-dest-card {
    background: linear-gradient(135deg, rgba(120,80,0,0.28) 0%, rgba(146,64,14,0.28) 100%) !important;
    border-color: rgba(245,158,11,0.38);
}

body.dark-mode .aa-dest-header {
    background: rgba(0,0,0,0.18) !important;
}

body.dark-mode .aa-label {
    color: var(--slate-300);
}

body.dark-mode .aa-card-title {
    color: white;
}
</style>
@endsection

@section('contenido')
<div class="aa-root">
    <div class="aa-overlay"></div>

    <!-- ==========================================
         HERO SECTION
    =========================================== -->
    <div class="aa-hero">
        <img src="{{ asset('imagenes/MODULOS/TRAMITES.png') }}" 
             alt="Nueva Acta de Entrega" 
             class="aa-hero-img" 
             onerror="this.style.display='none'">
        <div class="aa-hero-tex"></div>
        <div class="aa-orb aa-orb-1"></div>
        <div class="aa-orb aa-orb-2"></div>

        <svg class="aa-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            <path fill="#f0f4ff" d="M0,20 C360,42 1080,42 1440,20 L1440,40 L0,40 Z"/>
        </svg>

        <div class="aa-hero-inner">
            <div class="aa-hero-left">
                <div class="aa-hero-icon">📋</div>
                <div class="aa-hero-text">
                    <div class="aa-hero-eyebrow">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Archivo Central · {{ date('Y') }}
                    </div>
                    <h2 class="aa-hero-title">
                        Nueva <em>Acta de Entrega</em>
                    </h2>
                    <div class="aa-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        Registro formal de entrega de documentación
                    </div>
                </div>
            </div>

            <div class="aa-hero-actions">
                <a href="{{ route('registros.show', $registro) }}" class="aa-btn aa-btn-ghost">
                    <i class="bi bi-arrow-left"></i> Volver al Contrato
                </a>
            </div>
        </div>
    </div>

    <!-- ==========================================
         INFO BAR - DATOS DEL CONTRATO
    =========================================== -->
    <div class="aa-info-bar">
        <div class="aa-info-item">
            <div class="aa-info-icon">
                <i class="bi bi-file-earmark-text"></i>
            </div>
            <div style="min-width:0; flex:1;">
                <div class="aa-info-label">N° Contrato</div>
                <div class="aa-info-value">{{ $registro->numero_contrato }}</div>
            </div>
        </div>

        <div class="aa-info-item">
            <div class="aa-info-icon" style="background: linear-gradient(135deg, #4ade80, #16a34a);">
                <i class="bi bi-building"></i>
            </div>
            <div style="min-width:0; flex:1;">
                <div class="aa-info-label">Empresa</div>
                <div class="aa-info-value">{{ Str::limit($registro->empresa->nombre ?? 'N/A', 25) }}</div>
            </div>
        </div>

        <div class="aa-info-item">
            <div class="aa-info-icon" style="background: linear-gradient(135deg, var(--gold-300), var(--gold-500));">
                <i class="bi bi-cash-stack"></i>
            </div>
            <div style="min-width:0; flex:1;">
                <div class="aa-info-label">Monto</div>
                <div class="aa-info-value" style="color: var(--c-green);">Bs. {{ number_format($registro->monto, 2) }}</div>
            </div>
        </div>

        <div class="aa-info-item">
            <div class="aa-info-icon" style="background: linear-gradient(135deg, #a78bfa, #7c3aed);">
                <i class="bi bi-code-slash"></i>
            </div>
            <div style="min-width:0; flex:1;">
                <div class="aa-info-label">Código</div>
                <div class="aa-info-value">{{ Str::limit($registro->codigo_identificacion, 25) }}</div>
            </div>
        </div>
    </div>

    <!-- ==========================================
         FORMULARIO PRINCIPAL
    =========================================== -->
    <form id="formActa" action="{{ route('actas.store', $registro) }}" method="POST" novalidate class="aa-form">
        @csrf
        
        <div class="row g-4">
            <!-- ==========================================
                 COLUMNA PRINCIPAL
            =========================================== -->
            <div class="col-lg-8">
                
                <!-- 🔵 TARJETA 1: DATOS DEL ACTA -->
                <div class="aa-card c-blue">
                    <div class="aa-card-header">
                        <div class="aa-card-header-left">
                            <div class="aa-card-icon">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>
                            <div>
                                <h3 class="aa-card-title">Datos del Acta</h3>
                                <p class="aa-card-subtitle">Información principal del documento</p>
                            </div>
                        </div>
                    </div>
                    <div class="aa-card-body">
                        <div class="row g-3">
                            <!-- N° de Acta -->
                            <div class="col-md-4">
                                <div class="aa-field">
                                    <label class="aa-label" for="numero_acta">
                                        <i class="bi bi-hash"></i>
                                        N° de Acta
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <input type="text" 
                                               name="numero_acta" 
                                               id="numero_acta" 
                                               class="aa-input @error('numero_acta') is-invalid @enderror"
                                               placeholder="001" 
                                               value="{{ old('numero_acta') }}" 
                                               required
                                               maxlength="20">
                                        <i class="bi bi-hash aa-input-icon"></i>
                                    </div>
                                    @error('numero_acta')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Código Interno -->
                            <div class="col-md-8">
                                <div class="aa-field">
                                    <label class="aa-label" for="codigo_interno">
                                        <i class="bi bi-code-slash"></i>
                                        Código Interno
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <input type="text" 
                                               name="codigo_interno" 
                                               id="codigo_interno" 
                                               class="aa-input @error('codigo_interno') is-invalid @enderror"
                                               placeholder="UAC/AL/Nº 001/GAMEA-71514-2025" 
                                               value="{{ old('codigo_interno') }}" 
                                               required
                                               maxlength="100">
                                        <i class="bi bi-upc-scan aa-input-icon"></i>
                                    </div>
                                    <div class="aa-hint">
                                        <i class="bi bi-info-circle"></i>
                                        Código único del acta de entrega
                                    </div>
                                    @error('codigo_interno')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Hoja de Ruta -->
                            <div class="col-md-6">
                                <div class="aa-field">
                                    <label class="aa-label" for="hoja_ruta">
                                        <i class="bi bi-signpost-split"></i>
                                        Hoja de Ruta
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <input type="text" 
                                               name="hoja_ruta" 
                                               id="hoja_ruta" 
                                               class="aa-input @error('hoja_ruta') is-invalid @enderror"
                                               placeholder="GAMEA-71514-2025" 
                                               value="{{ old('hoja_ruta') }}" 
                                               required
                                               maxlength="100">
                                        <i class="bi bi-signpost-split aa-input-icon"></i>
                                    </div>
                                    @error('hoja_ruta')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Ciudad -->
                            <div class="col-md-6">
                                <div class="aa-field">
                                    <label class="aa-label" for="ciudad">
                                        <i class="bi bi-geo-alt"></i>
                                        Ciudad
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <input type="text" 
                                               name="ciudad" 
                                               id="ciudad" 
                                               class="aa-input @error('ciudad') is-invalid @enderror"
                                               value="{{ old('ciudad', 'El Alto') }}" 
                                               required
                                               maxlength="100">
                                        <i class="bi bi-geo-alt aa-input-icon"></i>
                                    </div>
                                    @error('ciudad')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🟢 TARJETA 2: FECHA Y HORA -->
                <div class="aa-card c-green">
                    <div class="aa-card-header">
                        <div class="aa-card-header-left">
                            <div class="aa-card-icon">
                                <i class="bi bi-clock-fill"></i>
                            </div>
                            <div>
                                <h3 class="aa-card-title">Fecha y Hora de Entrega</h3>
                                <p class="aa-card-subtitle">Momento exacto de la entrega</p>
                            </div>
                        </div>
                    </div>
                    <div class="aa-card-body">
                        <div class="row g-3">
                            <!-- Hora -->
                            <div class="col-md-3">
                                <div class="aa-field">
                                    <label class="aa-label" for="hora_entrega">
                                        <i class="bi bi-clock"></i>
                                        Hora
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <input type="time" 
                                               name="hora_entrega" 
                                               id="hora_entrega" 
                                               class="aa-input @error('hora_entrega') is-invalid @enderror"
                                               value="{{ old('hora_entrega') }}" 
                                               required>
                                        <i class="bi bi-clock aa-input-icon"></i>
                                    </div>
                                    @error('hora_entrega')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Día -->
                            <div class="col-md-3">
                                <div class="aa-field">
                                    <label class="aa-label" for="dia_entrega">
                                        <i class="bi bi-calendar-day"></i>
                                        Día
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <input type="number" 
                                               name="dia_entrega" 
                                               id="dia_entrega" 
                                               class="aa-input @error('dia_entrega') is-invalid @enderror"
                                               placeholder="14" 
                                               min="1" 
                                               max="31" 
                                               value="{{ old('dia_entrega') }}" 
                                               required>
                                        <i class="bi bi-calendar-day aa-input-icon"></i>
                                    </div>
                                    @error('dia_entrega')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Mes -->
                            <div class="col-md-3">
                                <div class="aa-field">
                                    <label class="aa-label" for="mes_entrega">
                                        <i class="bi bi-calendar-month"></i>
                                        Mes
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <select name="mes_entrega" 
                                                id="mes_entrega" 
                                                class="aa-select @error('mes_entrega') is-invalid @enderror" 
                                                required>
                                            <option value="">Seleccione</option>
                                            @php
                                                $meses = ['ENERO','FEBRERO','MARZO','ABRIL','MAYO','JUNIO',
                                                          'JULIO','AGOSTO','SEPTIEMBRE','OCTUBRE','NOVIEMBRE','DICIEMBRE'];
                                            @endphp
                                            @foreach($meses as $mes)
                                                <option value="{{ $mes }}" {{ old('mes_entrega') == $mes ? 'selected' : '' }}>
                                                    {{ ucfirst(strtolower($mes)) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <i class="bi bi-calendar-month aa-input-icon"></i>
                                    </div>
                                    @error('mes_entrega')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Año -->
                            <div class="col-md-3">
                                <div class="aa-field">
                                    <label class="aa-label" for="anio_entrega">
                                        <i class="bi bi-calendar3"></i>
                                        Año
                                        <span class="required">*</span>
                                    </label>
                                    <div class="aa-input-wrap">
                                        <input type="number" 
                                               name="anio_entrega" 
                                               id="anio_entrega" 
                                               class="aa-input @error('anio_entrega') is-invalid @enderror"
                                               placeholder="2025" 
                                               min="2020" 
                                               max="2030" 
                                               value="{{ old('anio_entrega', date('Y')) }}" 
                                               required>
                                        <i class="bi bi-calendar3 aa-input-icon"></i>
                                    </div>
                                    @error('anio_entrega')
                                        <div class="aa-hint" style="color: var(--c-red);">
                                            <i class="bi bi-exclamation-circle-fill"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 🟣 TARJETA 3: DOCUMENTOS ENTREGADOS -->
                <div class="aa-card c-purple">
                    <div class="aa-card-header">
                        <div class="aa-card-header-left">
                            <div class="aa-card-icon">
                                <i class="bi bi-files"></i>
                            </div>
                            <div>
                                <h3 class="aa-card-title">Documentos Entregados</h3>
                                <p class="aa-card-subtitle">Listado de documentos incluidos en el acta</p>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div class="aa-doc-counter">
                                <i class="bi bi-stack"></i>
                                <span id="docCount">1</span> documento(s)
                            </div>
                            <button type="button" class="aa-btn-add" onclick="agregarDocumento()">
                                <i class="bi bi-plus-lg"></i>
                                Agregar
                            </button>
                        </div>
                    </div>
                    <div class="aa-card-body">
                        <div id="documentos-container">
                            @if(old('documentos'))
                                @foreach(old('documentos') as $index => $doc)
                                    @include('actas.documento_field', ['index' => $index, 'doc' => $doc])
                                @endforeach
                            @else
                                <!-- Documento por defecto -->
                                <div class="aa-doc-item" data-doc-index="0">
                                    <div class="aa-doc-header">
                                        <h6 class="aa-doc-title">
                                            <span class="aa-doc-number">1</span>
                                            Documento Principal
                                        </h6>
                                        <button type="button" class="aa-doc-remove" onclick="eliminarDocumento(this)" title="Eliminar documento">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="aa-field">
                                                <label class="aa-label">
                                                    <i class="bi bi-file-earmark"></i>
                                                    Tipo de Documento
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="aa-input-wrap">
                                                    <select name="documentos[0][tipo_documento]" class="aa-select" required>
                                                        <option value="">Seleccione</option>
                                                        <option value="CONTRATO ADMINISTRATIVO" selected>Contrato Administrativo</option>
                                                        <option value="CONTRATO MODIFICATORIO">Contrato Modificatorio</option>
                                                        <option value="RESOLUCION">Resolución</option>
                                                        <option value="INFORME">Informe</option>
                                                        <option value="EXPEDIENTE">Expediente</option>
                                                        <option value="LEY MUNICIPAL">Ley Municipal</option>
                                                        <option value="MEMORANDUM">Memorándum</option>
                                                        <option value="NOTA">Nota</option>
                                                    </select>
                                                    <i class="bi bi-file-earmark aa-input-icon"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="aa-field">
                                                <label class="aa-label">
                                                    <i class="bi bi-card-heading"></i>
                                                    Nombre del Documento
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="aa-input-wrap">
                                                    <input type="text" 
                                                           name="documentos[0][nombre_documento]" 
                                                           class="aa-input" 
                                                           value="DE OBRA" 
                                                           required>
                                                    <i class="bi bi-card-heading aa-input-icon"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="aa-field">
                                                <label class="aa-label">
                                                    <i class="bi bi-hash"></i>
                                                    Número de Documento
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="aa-input-wrap">
                                                    <input type="text" 
                                                           name="documentos[0][numero_documento]" 
                                                           class="aa-input" 
                                                           value="{{ $registro->numero_contrato }}" 
                                                           required>
                                                    <i class="bi bi-hash aa-input-icon"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="aa-field">
                                                <label class="aa-label">
                                                    <i class="bi bi-upc-scan"></i>
                                                    Código Adicional
                                                </label>
                                                <div class="aa-input-wrap">
                                                    <input type="text" 
                                                           name="documentos[0][codigo_adicional]" 
                                                           class="aa-input" 
                                                           value="{{ $registro->codigo_identificacion }}">
                                                    <i class="bi bi-upc-scan aa-input-icon"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="aa-field">
                                                <label class="aa-label">
                                                    <i class="bi bi-layers"></i>
                                                    Ejemplares
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="aa-input-wrap">
                                                    <input type="number" 
                                                           name="documentos[0][cantidad_ejemplares]" 
                                                           class="aa-input" 
                                                           min="1" 
                                                           value="1" 
                                                           required>
                                                    <i class="bi bi-layers aa-input-icon"></i>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <div class="aa-field">
                                                <label class="aa-label">
                                                    <i class="bi bi-copy"></i>
                                                    Tipo Copia
                                                    <span class="required">*</span>
                                                </label>
                                                <div class="aa-input-wrap">
                                                    <select name="documentos[0][tipo_copia]" class="aa-select" required>
                                                        <option value="Fotostática legalizada" selected>Legalizada</option>
                                                        <option value="Copia simple">Simple</option>
                                                    </select>
                                                    <i class="bi bi-copy aa-input-icon"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==========================================
                 COLUMNA LATERAL - DESTINATARIO
            =========================================== -->
            <div class="col-lg-4">
                <div class="aa-sidebar">
                    
                    <!-- 🟡 PANEL DESTINATARIO -->
                    <div class="aa-dest-card">
                        <div class="aa-dest-header">
                            <div class="aa-dest-icon">
                                <i class="bi bi-person-fill"></i>
                            </div>
                            <div>
                                <h3 class="aa-dest-title">Destinatario</h3>
                                <p class="aa-dest-subtitle">Persona que recibe</p>
                            </div>
                        </div>
                        <div class="aa-dest-body">
                            
                            <!-- Nombre Completo -->
                            <div class="aa-field">
                                <label class="aa-label" for="nombre_destinatario">
                                    <i class="bi bi-person"></i>
                                    Nombre Completo
                                    <span class="required">*</span>
                                </label>
                                <div class="aa-input-wrap">
                                    <input type="text" 
                                           name="nombre_destinatario" 
                                           id="nombre_destinatario" 
                                           class="aa-input @error('nombre_destinatario') is-invalid @enderror"
                                           placeholder="JUAN CARLOS MAMANI FLORES" 
                                           value="{{ old('nombre_destinatario') }}" 
                                           required
                                           maxlength="255"
                                           style="text-transform: uppercase;">
                                    <i class="bi bi-person aa-input-icon"></i>
                                </div>
                                <div class="aa-hint">
                                    <i class="bi bi-info-circle"></i>
                                    Se convertirá a mayúsculas automáticamente
                                </div>
                                @error('nombre_destinatario')
                                    <div class="aa-hint" style="color: var(--c-red);">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- CI -->
                            <div class="aa-field">
                                <label class="aa-label" for="ci_destinatario">
                                    <i class="bi bi-person-badge"></i>
                                    C.I. (Carnet de Identidad)
                                    <span class="required">*</span>
                                </label>
                                <div class="aa-input-wrap">
                                    <input type="text" 
                                           name="ci_destinatario" 
                                           id="ci_destinatario" 
                                           class="aa-input @error('ci_destinatario') is-invalid @enderror"
                                           placeholder="1234567" 
                                           value="{{ old('ci_destinatario') }}" 
                                           required
                                           maxlength="20"
                                           pattern="[0-9]+">
                                    <i class="bi bi-person-badge aa-input-icon"></i>
                                </div>
                                <div class="aa-hint">
                                    <i class="bi bi-info-circle"></i>
                                    Solo números, sin puntos ni guiones
                                </div>
                                @error('ci_destinatario')
                                    <div class="aa-hint" style="color: var(--c-red);">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- 🔵 CONTRATO ASOCIADO -->
                    <div class="aa-contract-card">
                        <div class="aa-contract-header">
                            <div class="aa-contract-icon">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div>
                                <h3 class="aa-contract-title">Contrato Asociado</h3>
                                <p class="aa-contract-subtitle">Información vinculada</p>
                            </div>
                        </div>
                        <div class="aa-contract-list">
                            <div class="aa-contract-item">
                                <div class="aa-contract-item-label">
                                    <i class="bi bi-hash"></i> N° Contrato
                                </div>
                                <div class="aa-contract-item-value">{{ $registro->numero_contrato }}</div>
                            </div>
                            <div class="aa-contract-item">
                                <div class="aa-contract-item-label">
                                    <i class="bi bi-building"></i> Empresa
                                </div>
                                <div class="aa-contract-item-value" title="{{ $registro->empresa->nombre ?? 'N/A' }}">
                                    {{ Str::limit($registro->empresa->nombre ?? 'N/A', 25) }}
                                </div>
                            </div>
                            <div class="aa-contract-item">
                                <div class="aa-contract-item-label">
                                    <i class="bi bi-cash-stack"></i> Monto
                                </div>
                                <div class="aa-contract-item-value monto">
                                    Bs. {{ number_format($registro->monto, 2) }}
                                </div>
                            </div>
                            <div class="aa-contract-item">
                                <div class="aa-contract-item-label">
                                    <i class="bi bi-code-slash"></i> Código
                                </div>
                                <div class="aa-contract-item-value" title="{{ $registro->codigo_identificacion }}">
                                    {{ Str::limit($registro->codigo_identificacion, 20) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="aa-actions">
                        <a href="{{ route('registros.show', $registro) }}" class="aa-btn-action aa-btn-cancel">
                            <i class="bi bi-x-lg"></i>
                            Cancelar
                        </a>
                        <button type="submit" class="aa-btn-action aa-btn-save">
                            <i class="bi bi-check-circle-fill"></i>
                            Registrar Acta
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </form>

</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    let documentoIndex = {{ old('documentos') ? count(old('documentos')) : 1 }};
    
    // ==========================================
    // AGREGAR DOCUMENTO
    // ==========================================
    window.agregarDocumento = function() {
        const container = document.getElementById('documentos-container');
        const index = documentoIndex++;
        
        const html = `
            <div class="aa-doc-item" data-doc-index="${index}">
                <div class="aa-doc-header">
                    <h6 class="aa-doc-title">
                        <span class="aa-doc-number">${index + 1}</span>
                        Documento Adicional
                    </h6>
                    <button type="button" class="aa-doc-remove" onclick="eliminarDocumento(this)" title="Eliminar documento">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="aa-field">
                            <label class="aa-label">
                                <i class="bi bi-file-earmark"></i>
                                Tipo de Documento
                                <span class="required">*</span>
                            </label>
                            <div class="aa-input-wrap">
                                <select name="documentos[${index}][tipo_documento]" class="aa-select" required>
                                    <option value="">Seleccione</option>
                                    <option value="CONTRATO ADMINISTRATIVO">Contrato Administrativo</option>
                                    <option value="CONTRATO MODIFICATORIO">Contrato Modificatorio</option>
                                    <option value="RESOLUCION">Resolución</option>
                                    <option value="INFORME">Informe</option>
                                    <option value="EXPEDIENTE">Expediente</option>
                                    <option value="LEY MUNICIPAL">Ley Municipal</option>
                                    <option value="MEMORANDUM">Memorándum</option>
                                    <option value="NOTA">Nota</option>
                                </select>
                                <i class="bi bi-file-earmark aa-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="aa-field">
                            <label class="aa-label">
                                <i class="bi bi-card-heading"></i>
                                Nombre del Documento
                                <span class="required">*</span>
                            </label>
                            <div class="aa-input-wrap">
                                <input type="text" 
                                       name="documentos[${index}][nombre_documento]" 
                                       class="aa-input" 
                                       placeholder="Ej: DE OBRA" 
                                       required>
                                <i class="bi bi-card-heading aa-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="aa-field">
                            <label class="aa-label">
                                <i class="bi bi-hash"></i>
                                Número de Documento
                                <span class="required">*</span>
                            </label>
                            <div class="aa-input-wrap">
                                <input type="text" 
                                       name="documentos[${index}][numero_documento]" 
                                       class="aa-input" 
                                       placeholder="Ej: 555/25" 
                                       required>
                                <i class="bi bi-hash aa-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="aa-field">
                            <label class="aa-label">
                                <i class="bi bi-upc-scan"></i>
                                Código Adicional
                            </label>
                            <div class="aa-input-wrap">
                                <input type="text" 
                                       name="documentos[${index}][codigo_adicional]" 
                                       class="aa-input" 
                                       placeholder="Ej: ANPE/SADM-8/O/065/25">
                                <i class="bi bi-upc-scan aa-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="aa-field">
                            <label class="aa-label">
                                <i class="bi bi-layers"></i>
                                Ejemplares
                                <span class="required">*</span>
                            </label>
                            <div class="aa-input-wrap">
                                <input type="number" 
                                       name="documentos[${index}][cantidad_ejemplares]" 
                                       class="aa-input" 
                                       min="1" 
                                       value="1" 
                                       required>
                                <i class="bi bi-layers aa-input-icon"></i>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="aa-field">
                            <label class="aa-label">
                                <i class="bi bi-copy"></i>
                                Tipo Copia
                                <span class="required">*</span>
                            </label>
                            <div class="aa-input-wrap">
                                <select name="documentos[${index}][tipo_copia]" class="aa-select" required>
                                    <option value="Fotostática legalizada">Legalizada</option>
                                    <option value="Copia simple">Simple</option>
                                </select>
                                <i class="bi bi-copy aa-input-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', html);
        actualizarContadorDocumentos();
        
        // Scroll al nuevo documento
        const newItem = container.lastElementChild;
        newItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Animación de entrada
        newItem.style.animation = 'docIn 0.4s var(--ease)';
    };
    
    // ==========================================
    // ELIMINAR DOCUMENTO
    // ==========================================
    window.eliminarDocumento = function(button) {
        const items = document.querySelectorAll('.aa-doc-item');
        if (items.length > 1) {
            Swal.fire({
                title: '¿Eliminar documento?',
                text: 'Este documento será removido del acta',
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
                    const item = button.closest('.aa-doc-item');
                    item.style.animation = 'docOut 0.3s var(--ease)';
                    setTimeout(() => {
                        item.remove();
                        actualizarNumeros();
                        actualizarContadorDocumentos();
                    }, 280);
                }
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Mínimo un documento',
                text: 'Debe haber al menos un documento en el acta',
                confirmButtonColor: '#d97706',
                customClass: { popup: 'rounded-4' }
            });
        }
    };
    
    // ==========================================
    // ACTUALIZAR NÚMEROS Y CONTADOR
    // ==========================================
    function actualizarNumeros() {
        const items = document.querySelectorAll('.aa-doc-item');
        items.forEach((item, index) => {
            const num = item.querySelector('.aa-doc-number');
            if (num) num.textContent = index + 1;
        });
    }
    
    function actualizarContadorDocumentos() {
        const count = document.querySelectorAll('.aa-doc-item').length;
        const counter = document.getElementById('docCount');
        if (counter) counter.textContent = count;
    }
    
    // ==========================================
    // CONVERSIÓN AUTOMÁTICA A MAYÚSCULAS
    // ==========================================
    const nombreDestinatario = document.getElementById('nombre_destinatario');
    if (nombreDestinatario) {
        nombreDestinatario.addEventListener('input', function() {
            const pos = this.selectionStart;
            this.value = this.value.toUpperCase();
            this.setSelectionRange(pos, pos);
        });
    }
    
    // Solo números para CI
    const ciDestinatario = document.getElementById('ci_destinatario');
    if (ciDestinatario) {
        ciDestinatario.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    }
    
    // ==========================================
    // VALIDACIÓN AL ENVIAR
    // ==========================================
    document.getElementById('formActa').addEventListener('submit', function(e) {
        const documentos = document.querySelectorAll('.aa-doc-item');
        if (documentos.length === 0) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Sin documentos',
                text: 'Debe agregar al menos un documento al acta',
                confirmButtonColor: '#d97706',
                customClass: { popup: 'rounded-4' }
            });
            return false;
        }
        
        // Mostrar loading
        Swal.fire({
            title: 'Registrando acta...',
            html: 'Espere un momento mientras procesamos su solicitud',
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => { Swal.showLoading(); }
        });
    });
    
    // ==========================================
    // MENSAJES SWEETALERT2
    // ==========================================
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '✅ ¡Acta Registrada!',
            html: '{!! session('success') !!}',
            confirmButtonColor: '#16a34a',
            customClass: { popup: 'rounded-4' },
            timer: 4000,
            timerProgressBar: true
        });
    @endif
    
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: ' Error al registrar',
            html: '{{ session('error') }}',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-4' }
        });
    @endif
    
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: '⚠️ Error de Validación',
            html: '<ul style="text-align:left;color:#64748b;margin-top:10px;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-4' }
        });
    @endif
    
    // Inicializar contador
    actualizarContadorDocumentos();
});

// Animación de salida para documentos
const style = document.createElement('style');
style.textContent = `
    @keyframes docOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateX(20px); }
    }
`;
document.head.appendChild(style);
</script>
@endsection