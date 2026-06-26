@extends('layouts.app-moderno')

@section('title', 'Nuevo Trámite — GAMEA El Alto')

@section('css')
<style>
/* ================================================================
   TOKENS — SISTEMA INSTITUCIONAL GAMEA
================================================================ */
:root {
    --indigo-600: #4f46e5;
    --indigo-500: #6366f1;
    --indigo-400: #818cf8;
    --teal-600:   #0d9488;
    --teal-500:   #14b8a6;
    --teal-400:   #2dd4bf;
    --gold-500:   #f59e0b;
    --gold-300:   #fcd34d;

    --dark-950: #020817;
    --dark-900: #0a0f1e;
    --dark-800: #0f172a;
    --dark-700: #1e293b;

    --glass:        rgba(255,255,255,0.07);
    --glass-border: rgba(255,255,255,0.14);
    --glass-hover:  rgba(255,255,255,0.12);
    --text-hi:      #f8fafc;
    --text-lo:      rgba(255,255,255,0.55);

    --rad-xl: 24px;
    --rad-lg: 18px;
    --rad-md: 12px;
    --ease:   cubic-bezier(0.4,0,0.2,1);
    --ease-b: cubic-bezier(0.68,-0.55,0.265,1.55);
}

/* ================================================================
   RAÍZ — FONDO_CONTRACT.jpg como base global
================================================================ */
.nt-root {
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
    padding: 0 0 3rem 0;
}

/* Imagen FONDO_CONTRACT.jpg fija */
.nt-root::before {
    content: '';
    position: fixed; inset: 0;
    background-image: url("{{ asset('imagenes/MODULOS/FONDO_CONTRACT.jpg') }}");
    background-size: cover;
    background-position: center 30%;
    background-repeat: no-repeat;
    z-index: 0;
    transition: opacity 0.5s;
}

/* Overlay oscuro institucional bicapa */
.nt-root::after {
    content: '';
    position: fixed; inset: 0;
    background:
        linear-gradient(135deg,
            rgba(2,8,23,0.92)   0%,
            rgba(10,15,30,0.85) 35%,
            rgba(79,70,229,0.30) 68%,
            rgba(13,148,136,0.20) 100%
        );
    z-index: 0;
}

.nt-root > * { position: relative; z-index: 1; }

/* ── Cuadrícula tecnológica ── */
.nt-grid {
    position: fixed; inset: 0;
    background-image:
        linear-gradient(rgba(99,102,241,0.055) 1px, transparent 1px),
        linear-gradient(90deg, rgba(99,102,241,0.055) 1px, transparent 1px);
    background-size: 58px 58px;
    z-index: 0;
    pointer-events: none;
    animation: gridScroll 32s linear infinite;
}

@keyframes gridScroll {
    from { transform: translate(0,0); }
    to   { transform: translate(58px,58px); }
}

/* ── Orbes de luz ── */
.nt-orbs {
    position: fixed; inset: 0;
    pointer-events: none; z-index: 0; overflow: hidden;
}

.nt-orb {
    position: absolute; border-radius: 50%;
    filter: blur(90px);
    animation: orbFloat 22s ease-in-out infinite;
}

.nt-orb-1 {
    width:550px; height:550px;
    background: radial-gradient(circle, rgba(99,102,241,0.35) 0%, transparent 65%);
    top:-180px; left:-180px; animation-delay:0s;
}

.nt-orb-2 {
    width:480px; height:480px;
    background: radial-gradient(circle, rgba(20,184,166,0.28) 0%, transparent 65%);
    bottom:-140px; right:-140px; animation-delay:6s;
}

.nt-orb-3 {
    width:360px; height:360px;
    background: radial-gradient(circle, rgba(139,92,246,0.22) 0%, transparent 65%);
    top:50%; left:50%; transform:translate(-50%,-50%); animation-delay:12s;
}

@keyframes orbFloat {
    0%,100% { opacity:.25; transform: translate(0,0) scale(1); }
    25%      { opacity:.35; transform: translate(25px,-25px) scale(1.08); }
    50%      { opacity:.40; transform: translate(-18px,18px) scale(1.15); }
    75%      { opacity:.30; transform: translate(18px,25px) scale(1.06); }
}

/* ── Partículas flotantes ── */
.nt-particles {
    position: fixed; inset: 0;
    pointer-events: none; z-index: 0; overflow: hidden;
}

.nt-p {
    position: absolute;
    background: rgba(99,102,241,0.7);
    border-radius: 50%;
    box-shadow: 0 0 8px rgba(99,102,241,0.6);
    animation: ptFloat var(--dur,18s) ease-in-out infinite var(--del,0s);
}

@keyframes ptFloat {
    0%,100% { opacity:var(--op,.35); transform:translate3d(0,0,0) scale(1); }
    30%     { opacity:calc(var(--op,.35)*0.5); transform:translate3d(var(--x1,20px),var(--y1,-30px),0) scale(.9); }
    60%     { opacity:calc(var(--op,.35)*0.8); transform:translate3d(var(--x2,-18px),var(--y2,18px),0) scale(1.1); }
}

/* ================================================================
   HERO BANNER — TRAMITES.png decorativa
================================================================ */
.nt-hero {
    position: relative;
    overflow: hidden;
    min-height: 185px;
    display: flex; align-items: flex-end;
    border-radius: 0 0 var(--rad-xl) var(--rad-xl);
    margin-bottom: 2rem;
}

/* TRAMITES.png como imagen del hero */
.nt-hero-img {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover; object-position: center 30%;
    opacity: 0.25; z-index: 0;
    transform: scale(1.04);
    transition: transform 12s ease;
}

.nt-hero:hover .nt-hero-img { transform: scale(1.0); }

.nt-hero-ov {
    position: absolute; inset: 0;
    background: linear-gradient(
        125deg,
        rgba(2,8,23,0.90)   0%,
        rgba(79,70,229,0.65) 50%,
        rgba(13,148,136,0.35) 85%,
        transparent 100%
    );
    z-index: 1;
}

.nt-hero-glow {
    position: absolute; top:-50px; right:-50px;
    width:320px; height:320px; border-radius:50%;
    background: radial-gradient(circle, rgba(168,85,247,0.28) 0%, transparent 65%);
    z-index:1; pointer-events:none;
    animation: orbFloat 12s ease-in-out infinite;
}

/* Arco SVG inferior */
.nt-hero-arc {
    position: absolute; bottom:-2px; left:0; right:0;
    z-index:2; pointer-events:none;
}

/* Círculos orbitales en hero */
.nt-hero-c {
    position: absolute; border-radius:50%; pointer-events:none; z-index:1;
}

.nt-hero-c1 { width:200px;height:200px; border:1.5px solid rgba(99,102,241,0.20); top:-80px; right:220px; }
.nt-hero-c2 { width:350px;height:350px; border:1px solid rgba(255,255,255,0.06); top:-160px; right:80px; }

.nt-hero-inner {
    position: relative; z-index:3;
    display: flex; align-items: flex-end; justify-content: space-between;
    width: 100%; padding: 2rem 2.2rem 2.5rem;
    gap: 1.5rem; flex-wrap: wrap;
}

.nt-hero-left { display:flex; align-items:center; gap:1rem; }

.nt-hero-icon {
    width:66px; height:66px; border-radius:18px;
    background: var(--glass);
    border: 2px solid var(--glass-border);
    backdrop-filter: blur(12px);
    display:flex; align-items:center; justify-content:center;
    font-size:1.9rem; flex-shrink:0;
    box-shadow: 0 8px 28px rgba(0,0,0,0.3), 0 0 0 1px rgba(99,102,241,0.2);
    transition: transform 0.3s var(--ease-b);
    position: relative; overflow: hidden;
}

.nt-hero-icon::before {
    content:'';
    position: absolute; inset:0;
    background: linear-gradient(135deg, transparent, rgba(255,255,255,0.28), transparent);
    transform: translateX(-100%);
    animation: shimmer 3s infinite;
}

@keyframes shimmer { from{transform:translateX(-100%);} to{transform:translateX(100%);} }

.nt-hero-icon:hover { transform: scale(1.1) rotate(-5deg); }

.nt-hero-text { display:flex; flex-direction:column; gap:5px; }

.nt-hero-eyebrow {
    display:inline-flex; align-items:center; gap:6px;
    background: rgba(99,102,241,0.18);
    border: 1px solid rgba(99,102,241,0.32);
    backdrop-filter: blur(8px); border-radius:30px;
    padding: 3px 14px;
    font-size:0.63rem; font-weight:700;
    letter-spacing:1.3px; text-transform:uppercase;
    color: var(--indigo-400); width:fit-content;
}

.nt-hero-title {
    font-size: clamp(1.5rem,4vw,2rem);
    font-weight:900; color:white; line-height:1.1;
    letter-spacing:-0.5px;
    text-shadow: 0 2px 18px rgba(0,0,0,0.5);
    background: linear-gradient(135deg, #fff 0%, var(--indigo-400) 55%, #c4b5fd 100%);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    animation: titleGlow 3s ease-in-out infinite alternate;
    margin: 0;
}

@keyframes titleGlow {
    from { filter: drop-shadow(0 0 16px rgba(99,102,241,0.5)); }
    to   { filter: drop-shadow(0 0 28px rgba(168,85,247,0.5)); }
}

.nt-hero-sub {
    font-size:0.8rem; color:var(--text-lo);
    display:flex; align-items:center; gap:6px;
}

.nt-hero-sub i { color: var(--gold-300); }

/* Breadcrumb hero */
.nt-breadcrumb {
    display:inline-flex; align-items:center; gap:6px;
    background: var(--glass);
    border: 1px solid var(--glass-border);
    border-radius:30px; padding:4px 14px;
    font-size:0.7rem; font-weight:600;
    color: var(--indigo-400); width:fit-content;
}

.nt-breadcrumb a {
    color: var(--indigo-400); text-decoration:none;
    display:flex; align-items:center; gap:4px;
    transition: color 0.2s;
}

.nt-breadcrumb a:hover { color:white; }
.nt-breadcrumb i { font-size:0.65rem; opacity:0.5; }

/* Botón hero */
.nt-hero-btn {
    display:inline-flex; align-items:center; gap:7px;
    padding:0.58rem 1.25rem; border-radius:30px;
    font-size:0.8rem; font-weight:700;
    text-decoration:none; color:white;
    background: var(--glass);
    border: 1.5px solid var(--glass-border);
    backdrop-filter: blur(8px);
    transition: all 0.25s var(--ease);
    white-space:nowrap;
}

.nt-hero-btn:hover {
    background: var(--glass-hover); color:white;
    transform: translateY(-2px);
    border-color: rgba(255,255,255,0.28);
}

/* ================================================================
   CARDS GRID — 2 columnas
================================================================ */
.nt-section { padding: 0 1.5rem 2rem; }

.nt-cards-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 2rem;
    max-width: 1100px;
    margin: 0 auto;
}

/* ── Tarjeta de tipo ── */
.nt-card {
    display: block;
    text-decoration: none;
    border-radius: var(--rad-xl);
    padding: 2.8rem 2.5rem;
    position: relative; overflow: hidden;
    transition: all 0.35s var(--ease);
    cursor: pointer;
    will-change: transform;
    border: 2px solid;
    background: rgba(15,23,42,0.65);
    backdrop-filter: blur(28px) saturate(160%);
    box-shadow: 0 10px 44px rgba(0,0,0,0.35);
}

/* Efecto de brillo siguiendo el cursor */
.nt-card::before {
    content: '';
    position: absolute; inset:0;
    background: radial-gradient(
        circle at var(--mx,50%) var(--my,50%),
        rgba(255,255,255,0.12), transparent 55%
    );
    opacity: 0;
    transition: opacity 0.3s;
    pointer-events: none;
}

/* Shimmer sweep */
.nt-card::after {
    content: '';
    position: absolute; inset:0;
    background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.06) 50%, transparent 100%);
    opacity: 0;
    transition: opacity 0.3s;
}

.nt-card:hover::before,
.nt-card:hover::after { opacity: 1; }

/* ── Variante Vías (indigo) ── */
.nt-card.v-vias {
    border-color: rgba(99,102,241,0.38);
    box-shadow:
        0 0 60px rgba(99,102,241,0.22),
        0 10px 44px rgba(0,0,0,0.35),
        inset 0 0 60px rgba(99,102,241,0.06);
}

.nt-card.v-vias:hover {
    border-color: rgba(99,102,241,0.75);
    transform: translateY(-14px) scale(1.02);
    box-shadow:
        0 0 100px rgba(99,102,241,0.55),
        0 22px 65px rgba(0,0,0,0.45),
        inset 0 0 60px rgba(99,102,241,0.12);
}

/* ── Variante Dirigido (teal) ── */
.nt-card.v-dir {
    border-color: rgba(20,184,166,0.38);
    box-shadow:
        0 0 60px rgba(20,184,166,0.20),
        0 10px 44px rgba(0,0,0,0.35),
        inset 0 0 60px rgba(20,184,166,0.06);
}

.nt-card.v-dir:hover {
    border-color: rgba(20,184,166,0.75);
    transform: translateY(-14px) scale(1.02);
    box-shadow:
        0 0 100px rgba(20,184,166,0.50),
        0 22px 65px rgba(0,0,0,0.45),
        inset 0 0 60px rgba(20,184,166,0.12);
}

/* ── Ícono central animado ── */
.nt-card-icon {
    width: 130px; height: 130px;
    border-radius: 50%;
    display: flex; align-items:center; justify-content:center;
    margin: 0 auto 2rem;
    position: relative;
    transition: transform 0.45s var(--ease-b);
    font-size: 3.8rem; color: white;
}

.nt-card-icon::before {
    content: '';
    position: absolute; inset: -14px;
    border-radius: 50%;
    background: inherit;
    filter: blur(36px);
    opacity: 0.55;
    animation: iconPulse 3s ease-in-out infinite;
}

@keyframes iconPulse {
    0%,100% { transform:scale(1); opacity:.5; }
    50%      { transform:scale(1.18); opacity:.28; }
}

.nt-card:hover .nt-card-icon { transform: scale(1.1) rotate(6deg); }

.nt-card-icon.ci-vias {
    background: linear-gradient(135deg, var(--indigo-600), #7c3aed);
    box-shadow: 0 0 70px rgba(99,102,241,0.55);
}

.nt-card-icon.ci-dir {
    background: linear-gradient(135deg, var(--teal-600), var(--teal-400));
    box-shadow: 0 0 70px rgba(20,184,166,0.50);
}

/* ── Badge de tipo ── */
.nt-card-badge {
    display: block; text-align:center;
    margin-bottom: 1.2rem;
}

.nt-card-badge span {
    display: inline-block;
    padding: 0.55rem 1.6rem;
    border-radius: 30px;
    font-size: 0.75rem; font-weight:800;
    text-transform: uppercase; letter-spacing:2px;
    border: 2px solid;
    position: relative; overflow:hidden;
    transition: all 0.25s;
}

.nt-card-badge span::before {
    content:'';
    position:absolute; inset:0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
    transform: translateX(-100%);
    transition: transform 0.6s;
}

.nt-card:hover .nt-card-badge span::before { transform: translateX(100%); }

.nt-card.v-vias .nt-card-badge span {
    background: rgba(99,102,241,0.18);
    color: var(--indigo-400);
    border-color: rgba(99,102,241,0.55);
    box-shadow: 0 0 22px rgba(99,102,241,0.35);
}

.nt-card.v-dir .nt-card-badge span {
    background: rgba(20,184,166,0.18);
    color: var(--teal-400);
    border-color: rgba(20,184,166,0.55);
    box-shadow: 0 0 22px rgba(20,184,166,0.35);
}

/* ── Título y descripción ── */
.nt-card-title {
    font-size: clamp(1.6rem,3.5vw,2.2rem);
    font-weight:900; color:white;
    text-align:center; margin-bottom:0.9rem;
    letter-spacing:-0.02em;
    text-shadow: 0 2px 14px rgba(0,0,0,0.4);
}

.nt-card-desc {
    color: var(--text-lo);
    font-size:0.95rem; line-height:1.75;
    text-align:center; margin-bottom:1.8rem;
}

/* ── Features list ── */
.nt-features {
    list-style:none; padding:0; margin:0 0 2rem 0;
    display:flex; flex-direction:column; gap:0.7rem;
}

.nt-features li {
    display:flex; align-items:center; gap:0.9rem;
    padding: 0.85rem 1.1rem;
    background: var(--glass);
    border: 1.5px solid var(--glass-border);
    border-radius: var(--rad-md);
    color: var(--text-hi);
    font-size:0.9rem;
    transition: all 0.22s var(--ease);
    position: relative; overflow:hidden;
}

.nt-features li::before {
    content:'';
    position: absolute; left:0; top:0; bottom:0;
    width:3.5px; border-radius:3px;
    opacity: 0; transition: opacity 0.2s;
}

.v-vias .nt-features li::before { background: var(--indigo-400); }
.v-dir  .nt-features li::before { background: var(--teal-400); }

.nt-features li:hover {
    background: var(--glass-hover);
    transform: translateX(8px);
    border-color: rgba(255,255,255,0.22);
}

.nt-features li:hover::before { opacity: 1; }

.nt-features li .ficon {
    width:30px; height:30px; border-radius:8px;
    display:flex; align-items:center; justify-content:center;
    font-size:0.85rem; flex-shrink:0;
    transition: transform 0.3s var(--ease-b);
    border: 1.5px solid;
}

.nt-features li:hover .ficon { transform: scale(1.25) rotate(12deg); }

.v-vias .nt-features li .ficon {
    background: rgba(99,102,241,0.18);
    color: var(--indigo-400);
    border-color: rgba(99,102,241,0.45);
}

.v-dir .nt-features li .ficon {
    background: rgba(20,184,166,0.18);
    color: var(--teal-400);
    border-color: rgba(20,184,166,0.45);
}

/* ── Botón de selección ── */
.nt-card-cta {
    display: block; width:100%;
    padding: 1.2rem 2rem;
    border-radius: var(--rad-md);
    font-size:1rem; font-weight:800;
    text-align:center;
    text-transform: uppercase; letter-spacing:1px;
    color: white; border: none; cursor:pointer;
    transition: all 0.3s var(--ease);
    position: relative; overflow:hidden;
}

.nt-card-cta::before {
    content:'';
    position: absolute; top:0; left:-100%;
    width:100%; height:100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.38), transparent);
    transition: left 0.6s;
}

.nt-card:hover .nt-card-cta::before { left:100%; }

.v-vias .nt-card-cta {
    background: linear-gradient(135deg, var(--indigo-600), #7c3aed);
    box-shadow: 0 8px 28px rgba(99,102,241,0.5);
    border: 2px solid rgba(255,255,255,0.15);
}

.v-vias .nt-card-cta:hover {
    box-shadow: 0 12px 40px rgba(99,102,241,0.65);
    transform: translateY(-4px);
}

.v-dir .nt-card-cta {
    background: linear-gradient(135deg, var(--teal-600), var(--teal-400));
    box-shadow: 0 8px 28px rgba(20,184,166,0.45);
    border: 2px solid rgba(255,255,255,0.15);
}

.v-dir .nt-card-cta:hover {
    box-shadow: 0 12px 40px rgba(20,184,166,0.60);
    transform: translateY(-4px);
}

/* ── Flecha animada en el CTA ── */
.nt-card-cta .arrow {
    display: inline-block;
    transition: transform 0.28s var(--ease);
    margin-left: 8px;
}

.nt-card:hover .nt-card-cta .arrow { transform: translateX(8px); }

/* ================================================================
   FOOTER — Feature cards
================================================================ */
.nt-footer-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.2rem;
    max-width: 1100px;
    margin: 0 auto;
}

.nt-fcard {
    background: var(--glass);
    backdrop-filter: blur(18px);
    border: 1.5px solid var(--glass-border);
    border-radius: var(--rad-lg);
    padding: 1.6rem 1.4rem;
    display:flex; align-items:flex-start; gap:1rem;
    transition: all 0.28s var(--ease);
}

.nt-fcard:hover {
    transform: translateY(-8px);
    background: var(--glass-hover);
    border-color: rgba(255,255,255,0.22);
    box-shadow: 0 14px 40px rgba(99,102,241,0.20);
}

.nt-fcard-icon {
    width:52px; height:52px; border-radius:14px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.5rem; color:white;
    flex-shrink:0;
    border: 1.5px solid rgba(255,255,255,0.18);
    transition: transform 0.3s var(--ease-b);
}

.nt-fcard:hover .nt-fcard-icon { transform: scale(1.15) rotate(8deg); }

.nt-fcard-icon.fi-sec    { background: linear-gradient(135deg,#3b82f6,#1d4ed8); box-shadow:0 0 24px rgba(59,130,246,0.45); }
.nt-fcard-icon.fi-speed  { background: linear-gradient(135deg,#8b5cf6,#6d28d9); box-shadow:0 0 24px rgba(139,92,246,0.45); }
.nt-fcard-icon.fi-ctrl   { background: linear-gradient(135deg,#10b981,#059669); box-shadow:0 0 24px rgba(16,185,129,0.45); }
.nt-fcard-icon.fi-cloud  { background: linear-gradient(135deg,#06b6d4,#0891b2); box-shadow:0 0 24px rgba(6,182,212,0.45); }

.nt-fcard-body h4 {
    font-size:0.92rem; font-weight:800; color:white;
    margin:0 0 4px 0; letter-spacing:-0.01em;
}

.nt-fcard-body p {
    font-size:0.78rem; color:var(--text-lo);
    margin:0; line-height:1.55;
}

/* ================================================================
   ANIMACIONES DE ENTRADA
================================================================ */
.fade-up {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 0.58s var(--ease), transform 0.58s var(--ease);
}

.fade-up.visible {
    opacity: 1;
    transform: translateY(0);
}

/* ================================================================
   RESPONSIVE
================================================================ */
@media (max-width: 900px) {
    .nt-cards-grid  { grid-template-columns: 1fr; max-width: 560px; }
    .nt-footer-grid { grid-template-columns: repeat(2,1fr); }
}

@media (max-width: 600px) {
    .nt-hero-inner  { padding:1.25rem 1rem 1.5rem; }
    .nt-hero-title  { font-size:1.4rem; }
    .nt-section     { padding:0 0.75rem 1.5rem; }
    .nt-card        { padding:2rem 1.5rem; }
    .nt-footer-grid { grid-template-columns: 1fr; }
    .nt-fcard       { padding:1.2rem 1rem; }
}

/* Accesibilidad */
@media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
        animation-duration:0.01ms !important;
        transition-duration:0.01ms !important;
    }
}
</style>
@endsection


@section('contenido')
<div class="nt-root">

    {{-- ── Capas de fondo ── --}}
    <div class="nt-grid"  aria-hidden="true"></div>
    <div class="nt-orbs"  aria-hidden="true">
        <div class="nt-orb nt-orb-1"></div>
        <div class="nt-orb nt-orb-2"></div>
        <div class="nt-orb nt-orb-3"></div>
    </div>
    <div class="nt-particles" id="ntPart" aria-hidden="true"></div>


    {{-- ════ HERO BANNER — TRAMITES.png ════ --}}
    <div class="nt-hero">
        <img
            src="{{ asset('imagenes/MODULOS/TRAMITES.png') }}"
            alt="Sistema de Trámites GAMEA"
            class="nt-hero-img"
            onerror="this.style.display='none'"
        >
        <div class="nt-hero-ov"></div>
        <div class="nt-hero-glow"></div>
        <div class="nt-hero-c nt-hero-c1"></div>
        <div class="nt-hero-c nt-hero-c2"></div>

        <svg class="nt-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            <defs>
                <linearGradient id="arcGrad" x1="0" x2="1" y1="0" y2="0">
                    <stop offset="0%"   stop-color="rgba(10,15,30,0)"/>
                    <stop offset="50%"  stop-color="rgba(10,15,30,0)"/>
                    <stop offset="100%" stop-color="rgba(10,15,30,0)"/>
                </linearGradient>
            </defs>
            <path fill="url(#arcGrad)" d="M0,22 C360,46 1080,46 1440,22 L1440,40 L0,40 Z"/>
        </svg>

        <div class="nt-hero-inner">
            <div class="nt-hero-left">
                <div class="nt-hero-icon">📋</div>
                <div class="nt-hero-text">
                    <div class="nt-breadcrumb">
                        <a href="{{ route('dashboard') }}">
                            <i class="bi bi-house-door-fill"></i> Dashboard
                        </a>
                        <i class="bi bi-chevron-right"></i>
                        <span>Sistema Documental</span>
                    </div>
                    <h1 class="nt-hero-title">Nuevo Trámite Documental</h1>
                    <div class="nt-hero-sub">
                        <i class="bi bi-shield-check-fill"></i>
                        GAMEA · Unidad de Archivo Central · Gestión {{ date('Y') }}
                    </div>
                </div>
            </div>
            <a href="{{ route('tramites.index') }}" class="nt-hero-btn">
                <i class="bi bi-arrow-left"></i> Ver Trámites
            </a>
        </div>
    </div>


    {{-- ════ TARJETAS DE TIPO ════ --}}
    <div class="nt-section">

        {{-- Subtítulo --}}
        <div style="text-align:center; margin-bottom:2rem;" class="fade-up">
            <p style="color:var(--text-lo); font-size:1rem; letter-spacing:0.3px;">
                Seleccione el tipo de trámite que desea registrar
            </p>
        </div>

        <div class="nt-cards-grid">

            {{-- ── TARJETA 1: POR VÍAS ── --}}
            <a
                href="{{ route('tramites.create-vias') }}"
                class="nt-card v-vias fade-up"
                id="cardVias"
                aria-label="Crear trámite por vías — Hoja de ruta con múltiples destinatarios"
            >
                {{-- Ícono central --}}
                <div class="nt-card-icon ci-vias" aria-hidden="true">
                    <i class="bi bi-diagram-3"></i>
                </div>

                {{-- Badge --}}
                <div class="nt-card-badge">
                    <span>Hoja de Ruta</span>
                </div>

                {{-- Título y descripción --}}
                <h2 class="nt-card-title">Crear por Vías</h2>
                <p class="nt-card-desc">
                    Trámite con hoja de ruta que pasa por múltiples destinatarios intermedios
                    antes de llegar al destinatario final. Ideal para flujos institucionales.
                </p>

                {{-- Features --}}
                <ul class="nt-features" aria-label="Características">
                    <li>
                        <div class="ficon"><i class="bi bi-person-check-fill"></i></div>
                        <span>Destinatario Final definido</span>
                    </li>
                    <li>
                        <div class="ficon"><i class="bi bi-diagram-3-fill"></i></div>
                        <span>Múltiples Vías Intermedias</span>
                    </li>
                    <li>
                        <div class="ficon"><i class="bi bi-arrow-right-circle-fill"></i></div>
                        <span>Hoja de ruta secuencial</span>
                    </li>
                    <li>
                        <div class="ficon"><i class="bi bi-shield-check"></i></div>
                        <span>Control de flujo documental</span>
                    </li>
                </ul>

                {{-- CTA --}}
                <div class="nt-card-cta" role="button">
                    <span>Seleccionar esta opción</span>
                    <span class="arrow"><i class="bi bi-arrow-right"></i></span>
                </div>
            </a>


            {{-- ── TARJETA 2: DIRIGIDO ── --}}
            <a
                href="{{ route('tramites.create-dirigido') }}"
                class="nt-card v-dir fade-up"
                id="cardDirigido"
                aria-label="Crear trámite dirigido — Respuesta directa sin vías intermedias"
            >
                {{-- Ícono central --}}
                <div class="nt-card-icon ci-dir" aria-hidden="true">
                    <i class="bi bi-envelope-open"></i>
                </div>

                {{-- Badge --}}
                <div class="nt-card-badge">
                    <span>Respuesta Directa</span>
                </div>

                {{-- Título y descripción --}}
                <h2 class="nt-card-title">Crear Dirigido</h2>
                <p class="nt-card-desc">
                    Trámite dirigido directamente a un destinatario específico, sin vías
                    intermedias. Perfecto para respuestas directas a notas o solicitudes.
                </p>

                {{-- Features --}}
                <ul class="nt-features" aria-label="Características">
                    <li>
                        <div class="ficon"><i class="bi bi-person-fill"></i></div>
                        <span>Destinatario Directo único</span>
                    </li>
                    <li>
                        <div class="ficon"><i class="bi bi-x-circle-fill"></i></div>
                        <span>Sin Vías Intermedias</span>
                    </li>
                    <li>
                        <div class="ficon"><i class="bi bi-reply-fill"></i></div>
                        <span>Respuesta a Hoja de Ruta</span>
                    </li>
                    <li>
                        <div class="ficon"><i class="bi bi-lightning-charge-fill"></i></div>
                        <span>Proceso simplificado y rápido</span>
                    </li>
                </ul>

                {{-- CTA --}}
                <div class="nt-card-cta" role="button">
                    <span>Seleccionar esta opción</span>
                    <span class="arrow"><i class="bi bi-arrow-right"></i></span>
                </div>
            </a>

        </div>
    </div>


    {{-- ════ FOOTER — Feature cards ════ --}}
    <div class="nt-section">
        <div class="nt-footer-grid">
            <div class="nt-fcard fade-up">
                <div class="nt-fcard-icon fi-sec" aria-hidden="true">
                    <i class="bi bi-shield-check"></i>
                </div>
                <div class="nt-fcard-body">
                    <h4>Seguro y Confiable</h4>
                    <p>Tus documentos protegidos con los más altos estándares institucionales.</p>
                </div>
            </div>
            <div class="nt-fcard fade-up">
                <div class="nt-fcard-icon fi-speed" aria-hidden="true">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="nt-fcard-body">
                    <h4>Procesos Eficientes</h4>
                    <p>Optimiza tiempos de respuesta y seguimiento de trámites documentales.</p>
                </div>
            </div>
            <div class="nt-fcard fade-up">
                <div class="nt-fcard-icon fi-ctrl" aria-hidden="true">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>
                <div class="nt-fcard-body">
                    <h4>Control Total</h4>
                    <p>Monitorea cada paso del proceso documental en tiempo real.</p>
                </div>
            </div>
            <div class="nt-fcard fade-up">
                <div class="nt-fcard-icon fi-cloud" aria-hidden="true">
                    <i class="bi bi-cloud-check"></i>
                </div>
                <div class="nt-fcard-body">
                    <h4>Acceso Digital</h4>
                    <p>Gestiona la información institucional desde cualquier dispositivo.</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection


@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ════ 1. PARTÍCULAS FLOTANTES ════ */
    const pc = document.getElementById('ntPart');
    if (pc) {
        const frag = document.createDocumentFragment();
        for (let i = 0; i < 55; i++) {
            const p = document.createElement('div');
            p.className = 'nt-p';
            const sz = Math.random() * 3.5 + 1;
            p.style.cssText = `
                --dur:  ${Math.random() * 12 + 14}s;
                --del:  ${Math.random() * 6}s;
                --op:   ${Math.random() * 0.45 + 0.15};
                --x1:   ${Math.random() * 40 - 20}px;
                --y1:   ${Math.random() * -38 - 10}px;
                --x2:   ${Math.random() * 40 - 20}px;
                --y2:   ${Math.random() * 38 - 18}px;
                width:  ${sz}px;
                height: ${sz}px;
                left:   ${Math.random() * 100}%;
                top:    ${Math.random() * 100}%;
            `;
            frag.appendChild(p);
        }
        pc.appendChild(frag);
    }

    /* ════ 2. EFECTO CURSOR EN TARJETAS ════ */
    document.querySelectorAll('.nt-card').forEach(card => {
        card.addEventListener('mousemove', e => {
            const r  = card.getBoundingClientRect();
            const mx = ((e.clientX - r.left) / r.width)  * 100;
            const my = ((e.clientY - r.top)  / r.height) * 100;
            requestAnimationFrame(() => {
                card.style.setProperty('--mx', `${mx}%`);
                card.style.setProperty('--my', `${my}%`);
            });
        });

        card.addEventListener('mouseleave', () => {
            card.style.setProperty('--mx', '50%');
            card.style.setProperty('--my', '50%');
        });
    });

    /* ════ 3. ANIMACIÓN DE ENTRADA — IntersectionObserver ════ */
    const io = new IntersectionObserver(entries => {
        entries.forEach((en, idx) => {
            if (en.isIntersecting) {
                setTimeout(() => en.target.classList.add('visible'), idx * 120);
                io.unobserve(en.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.fade-up').forEach(el => io.observe(el));

    /* ════ 4. ATAJOS DE TECLADO ════ */
    document.addEventListener('keydown', e => {
        if (e.key === '1') document.getElementById('cardVias')?.click();
        if (e.key === '2') document.getElementById('cardDirigido')?.click();
    });
});
</script>
@endsection