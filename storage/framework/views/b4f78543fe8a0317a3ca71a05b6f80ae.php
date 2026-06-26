

<?php $__env->startSection('title', 'Dashboard — Sistema de Legalización GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<style>
:root {
    --or-900:  #7c2d12;
    --or-700:  #c2410c;
    --or-600:  #ea580c;
    --or-500:  #f97316;
    --or-400:  #fb923c;
    --or-300:  #fdba74;
    --or-200:  #fed7aa;
    --or-100:  #ffedd5;
    --or-50:   #fff7ed;

    --c-teal:    #14b8a6;
    --c-green:   #22c55e;
    --c-green-d: #16a34a;
    --c-amber:   #f59e0b;
    --c-sky:     #0ea5e9;
    --c-purple:  #8b5cf6;
    --c-rose:    #f43f5e;
    --c-indigo:  #6366f1;

    --d-bg:      #fff7ed;
    --d-surface: #ffffff;
    --d-border:  rgba(253,186,116,0.35);
    --d-text:    #1c1917;
    --d-muted:   #78716c;
    --d-ease:    cubic-bezier(0.4,0,0.2,1);

    --d-rad-xl:  22px;
    --d-rad-lg:  16px;
    --d-rad-md:  11px;
    --d-rad-sm:  7px;

    --d-shadow:    0 2px 16px rgba(249,115,22,0.08);
    --d-shadow-md: 0 6px 28px rgba(249,115,22,0.13);
    --d-shadow-lg: 0 14px 50px rgba(249,115,22,0.18);
}

.d-root {
    min-height: 100vh;
    padding: 0 0 2rem 0;
    position: relative;
    background:
        radial-gradient(ellipse 90% 55% at 5%  0%,   rgba(253,186,116,0.38) 0%, transparent 55%),
        radial-gradient(ellipse 65% 50% at 95% 100%,  rgba(251,146,60,0.22)  0%, transparent 55%),
        radial-gradient(ellipse 50% 60% at 50% 50%,   rgba(255,237,213,0.45) 0%, transparent 70%),
        linear-gradient(160deg, #fff7ed 0%, #ffedd5 45%, #fff5eb 100%);
    overflow-x: hidden;
}

.d-root::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
        radial-gradient(circle 3px at 8%  20%, rgba(249,115,22,0.20) 0%, transparent 100%),
        radial-gradient(circle 2px at 92% 12%, rgba(251,146,60,0.15) 0%, transparent 100%),
        radial-gradient(circle 4px at 70% 80%, rgba(253,186,116,0.18) 0%, transparent 100%),
        radial-gradient(circle 2px at 25% 90%, rgba(249,115,22,0.12) 0%, transparent 100%),
        radial-gradient(circle 3px at 50% 5%,  rgba(251,146,60,0.14) 0%, transparent 100%);
    pointer-events: none;
    z-index: 0;
}

.d-root > * { position: relative; z-index: 1; }

.d-hero {
    position: relative;
    border-radius: 0 0 var(--d-rad-xl) var(--d-rad-xl);
    overflow: hidden;
    min-height: 200px;
    display: flex;
    align-items: flex-end;
    margin-bottom: 1.5rem;
}

.d-hero-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center 25%;
    z-index: 0;
    transform: scale(1.04);
    transition: transform 12s ease;
}

.d-hero:hover .d-hero-img { transform: scale(1.0); }

.d-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(
        135deg,
        rgba(124,45,18,0.78)  0%,
        rgba(234,88,12,0.68)  30%,
        rgba(249,115,22,0.52) 60%,
        rgba(253,186,116,0.18) 100%
    );
    z-index: 1;
}

.d-hero-texture {
    position: absolute;
    inset: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Ccircle cx='20' cy='20' r='1.5'/%3E%3C/g%3E%3C/svg%3E");
    z-index: 2;
    pointer-events: none;
}

.d-hero-arc {
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    z-index: 3;
    pointer-events: none;
}

.d-hero-orb {
    position: absolute;
    border-radius: 50%;
    z-index: 2;
    pointer-events: none;
}

.d-hero-orb-1 {
    width: 260px; height: 260px;
    border: 1.5px solid rgba(255,255,255,0.12);
    top: -80px; right: 80px;
}

.d-hero-orb-2 {
    width: 400px; height: 400px;
    border: 1px solid rgba(255,255,255,0.07);
    top: -160px; right: 0px;
}

.d-hero-orb-3 {
    width: 120px; height: 120px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(2px);
    bottom: 20px; right: 12%;
}

.d-hero-inner {
    position: relative;
    z-index: 4;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    width: 100%;
    padding: 2rem 2.2rem 2.4rem;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.d-hero-left { display: flex; align-items: center; gap: 1.1rem; }

.d-hero-avatar {
    width: 68px; height: 68px;
    border-radius: 18px;
    background: rgba(255,255,255,0.15);
    border: 2px solid rgba(255,255,255,0.3);
    backdrop-filter: blur(12px);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem;
    flex-shrink: 0;
    box-shadow: 0 8px 28px rgba(0,0,0,0.2), 0 0 0 1px rgba(255,255,255,0.1);
    transition: transform 0.3s var(--d-ease);
}

.d-hero-avatar:hover { transform: scale(1.06) rotate(-3deg); }

.d-hero-text { display: flex; flex-direction: column; gap: 4px; }

.d-hero-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.25);
    backdrop-filter: blur(8px);
    border-radius: 30px;
    padding: 3px 12px;
    font-size: 0.65rem;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.82);
    width: fit-content;
}

.d-hero-tag i { color: var(--or-300); font-size: 0.7rem; }

.d-hero-title {
    font-size: 1.75rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 16px rgba(0,0,0,0.35);
    margin: 0;
}

.d-hero-title em {
    font-style: normal;
    color: var(--or-300);
}

.d-hero-date {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    color: rgba(255,255,255,0.65);
    margin-top: 2px;
}

.d-hero-date i { color: var(--or-300); font-size: 0.72rem; }

.d-hero-kpis {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    align-items: flex-end;
}

.d-hero-kpi {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0.55rem 1rem;
    background: rgba(255,255,255,0.13);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: var(--d-rad-md);
    backdrop-filter: blur(10px);
    min-width: 72px;
    transition: background 0.2s;
}

.d-hero-kpi:hover { background: rgba(255,255,255,0.2); }

.d-hero-kpi-val {
    font-size: 1.35rem;
    font-weight: 900;
    color: white;
    line-height: 1;
    text-shadow: 0 1px 8px rgba(0,0,0,0.2);
}

.d-hero-kpi-lbl {
    font-size: 0.58rem;
    font-weight: 700;
    color: rgba(255,255,255,0.6);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 2px;
}

.d-hero-actions {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 8px;
}

.d-hero-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 0.58rem 1.2rem;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
    border: none;
    transition: all 0.25s var(--d-ease);
    text-decoration: none;
    white-space: nowrap;
}

.d-hero-btn-white {
    background: white;
    color: var(--or-600);
    box-shadow: 0 4px 18px rgba(0,0,0,0.18);
}

.d-hero-btn-white:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(0,0,0,0.22);
    color: var(--or-700);
}

.d-hero-btn-ghost {
    background: rgba(255,255,255,0.14);
    color: white;
    border: 1.5px solid rgba(255,255,255,0.28);
    backdrop-filter: blur(8px);
}

.d-hero-btn-ghost:hover {
    background: rgba(255,255,255,0.24);
    color: white;
    border-color: rgba(255,255,255,0.45);
    transform: translateY(-1px);
}

.d-hero-btn-row { display: flex; gap: 8px; }

.d-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
    margin: 0 1rem 1.25rem;
}

.d-scard {
    background: var(--d-surface);
    border-radius: var(--d-rad-lg);
    padding: 1.2rem 1.3rem 1rem;
    box-shadow: var(--d-shadow);
    border: 1px solid var(--d-border);
    transition: all 0.28s var(--d-ease);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.d-scard::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3.5px;
    border-radius: var(--d-rad-lg) var(--d-rad-lg) 0 0;
}

.d-scard::after {
    content: '';
    position: absolute;
    top: -40px; right: -25px;
    width: 110px; height: 110px;
    border-radius: 50%;
    opacity: 0.06;
    pointer-events: none;
    transition: opacity 0.3s;
}

.d-scard:hover { transform: translateY(-5px); box-shadow: var(--d-shadow-lg); }
.d-scard:hover::after { opacity: 0.1; }

.d-scard.c-teal::before  { background: linear-gradient(90deg,#2dd4bf,#14b8a6); }
.d-scard.c-green::before { background: linear-gradient(90deg,#4ade80,#22c55e); }
.d-scard.c-amber::before { background: linear-gradient(90deg,#fcd34d,#f59e0b); }
.d-scard.c-sky::before   { background: linear-gradient(90deg,#38bdf8,#0ea5e9); }

.d-scard.c-teal::after   { background: var(--c-teal); }
.d-scard.c-green::after  { background: var(--c-green); }
.d-scard.c-amber::after  { background: var(--c-amber); }
.d-scard.c-sky::after    { background: var(--c-sky); }

.d-scard-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 0.8rem;
}

.d-scard-icon {
    width: 50px; height: 50px;
    border-radius: var(--d-rad-md);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.35rem; color: white; flex-shrink: 0;
}

.d-scard-icon.c-teal  { background: linear-gradient(135deg,#2dd4bf,#0891b2); box-shadow: 0 6px 18px rgba(20,184,166,0.38); }
.d-scard-icon.c-green { background: linear-gradient(135deg,#4ade80,#16a34a); box-shadow: 0 6px 18px rgba(34,197,94,0.38); }
.d-scard-icon.c-amber { background: linear-gradient(135deg,#fcd34d,#d97706); box-shadow: 0 6px 18px rgba(245,158,11,0.38); }
.d-scard-icon.c-sky   { background: linear-gradient(135deg,#38bdf8,#0284c7); box-shadow: 0 6px 18px rgba(14,165,233,0.38); }

.d-spark { opacity: 0.55; display: block; }

.d-scard-val {
    font-size: 2.1rem;
    font-weight: 900;
    color: var(--d-text);
    line-height: 1;
    letter-spacing: -1px;
    margin-bottom: 2px;
}

.d-scard-lbl {
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: var(--d-muted);
    margin-bottom: 0.7rem;
}

.d-scard-foot {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    font-weight: 600;
    border-top: 1px solid rgba(253,186,116,0.22);
    padding-top: 0.6rem;
    margin-top: auto;
}

.up   { color: var(--c-green-d); }
.flat { color: var(--d-muted); }
.down { color: var(--c-rose); }
.d-scard-foot .per { color: var(--d-muted); font-weight: 400; }

.d-section { padding: 0 1rem; margin-bottom: 1.25rem; }

.d-charts-grid {
    display: grid;
    grid-template-columns: 8fr 5fr;
    gap: 1rem;
}

.d-card {
    background: var(--d-surface);
    border-radius: var(--d-rad-lg);
    border: 1px solid var(--d-border);
    box-shadow: var(--d-shadow);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.d-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.9rem 1.25rem 0.75rem;
    border-bottom: 1px solid rgba(253,186,116,0.18);
    background: linear-gradient(90deg, rgba(255,247,237,0.95) 0%, rgba(255,237,213,0.5) 100%);
    flex-shrink: 0;
}

.d-card-title {
    font-size: 0.88rem;
    font-weight: 800;
    color: var(--d-text);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 7px;
}

.d-card-title i { color: var(--or-500); font-size: 1rem; }

.d-card-body { padding: 1rem 1.25rem; flex: 1; }

.d-pills { display: flex; gap: 4px; }

.d-pill {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 700;
    cursor: pointer;
    border: 1.5px solid var(--or-200);
    background: transparent;
    color: var(--d-muted);
    transition: all 0.18s;
}

.d-pill.active, .d-pill:hover {
    background: linear-gradient(135deg, var(--or-500), var(--or-400));
    border-color: var(--or-500);
    color: white;
    box-shadow: 0 3px 10px rgba(249,115,22,0.28);
}

.d-chart-wrap    { position: relative; height: 210px; }
.d-chart-wrap-sm { position: relative; height: 175px; }

.d-dnut-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 0.65rem;
}

.d-dnut-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.7rem;
    font-weight: 600;
    color: var(--d-muted);
}

.d-dnut-dot {
    width: 9px; height: 9px;
    border-radius: 3px;
    flex-shrink: 0;
}

.d-section-hdr {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 0.85rem;
}

.d-section-hdr-title {
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: var(--or-600);
    display: flex;
    align-items: center;
    gap: 7px;
}

.d-section-hdr-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, var(--or-200), transparent);
}

.d-waves-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1rem;
}

.d-wcard {
    border-radius: var(--d-rad-lg);
    padding: 1.15rem 1.1rem 1rem;
    position: relative;
    overflow: hidden;
    transition: all 0.28s var(--d-ease);
    box-shadow: 0 6px 26px rgba(0,0,0,0.13);
    display: flex;
    flex-direction: column;
}

.d-wcard:hover {
    transform: translateY(-6px) scale(1.01);
    box-shadow: 0 16px 44px rgba(0,0,0,0.2);
}

.d-wcard-wave {
    position: absolute;
    bottom: 0; left: 0;
    width: 100%; height: 58px;
    opacity: 0.2;
    pointer-events: none;
}

.d-wcard-circle {
    position: absolute;
    top: -28px; right: -28px;
    width: 90px; height: 90px;
    border-radius: 50%;
    background: rgba(255,255,255,0.12);
    pointer-events: none;
}

.d-wcard-content { position: relative; z-index: 1; flex: 1; display: flex; flex-direction: column; }

.d-wcard-icon {
    width: 42px; height: 42px;
    border-radius: 11px;
    background: rgba(255,255,255,0.2);
    border: 1.5px solid rgba(255,255,255,0.32);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; color: white;
    margin-bottom: 0.8rem;
    backdrop-filter: blur(6px);
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
}

.d-wcard-tipo {
    font-size: 0.6rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.9px;
    color: rgba(255,255,255,0.72);
    margin-bottom: 3px;
}

.d-wcard-val {
    font-size: 1.4rem;
    font-weight: 900;
    color: white;
    line-height: 1;
    margin-bottom: 2px;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.d-wcard-sub {
    font-size: 0.63rem;
    color: rgba(255,255,255,0.65);
    font-weight: 500;
    margin-bottom: 0.7rem;
}

.d-wcard-hr {
    border: none;
    border-top: 1px solid rgba(255,255,255,0.2);
    margin: 0 0 0.6rem 0;
}

.d-wcard-foot {
    display: flex;
    justify-content: space-between;
    font-size: 0.63rem;
    color: rgba(255,255,255,0.88);
    font-weight: 600;
    margin-bottom: 0.65rem;
}

.d-wcard-btn {
    display: block;
    width: 100%;
    padding: 6px 0;
    text-align: center;
    background: rgba(255,255,255,0.92);
    border-radius: 9px;
    font-size: 0.7rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.2s;
    border: none;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-top: auto;
}

.d-wcard-btn:hover {
    background: white;
    box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    transform: translateY(-1px);
}

.d-bottom-grid {
    display: grid;
    grid-template-columns: 8fr 5fr;
    gap: 1rem;
}

.d-table { width: 100%; border-collapse: collapse; }

.d-table thead th {
    padding: 0.72rem 1rem;
    font-size: 0.67rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: var(--or-700);
    background: rgba(255,247,237,0.9);
    border-bottom: 2px solid rgba(253,186,116,0.3);
    white-space: nowrap;
}

.d-table tbody tr {
    border-bottom: 1px solid rgba(253,186,116,0.12);
    transition: background 0.15s;
}

.d-table tbody tr:hover { background: rgba(255,247,237,0.65); }
.d-table tbody tr:last-child { border-bottom: none; }

.d-table tbody td {
    padding: 0.75rem 1rem;
    font-size: 0.82rem;
    color: var(--d-text);
    vertical-align: middle;
}

.d-num {
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
    font-weight: 800;
    color: var(--or-600);
    font-size: 0.82rem;
}

.d-empresa { font-weight: 600; font-size: 0.82rem; color: var(--d-text); }

.d-tbadge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 20px;
    font-size: 0.68rem;
    font-weight: 700;
    background: linear-gradient(135deg,rgba(249,115,22,0.1),rgba(251,146,60,0.08));
    color: var(--or-600);
    border: 1px solid rgba(249,115,22,0.18);
}

.d-monto { font-weight: 800; color: var(--c-green-d); font-family: monospace; font-size: 0.83rem; }
.d-fecha { font-size: 0.74rem; color: var(--d-muted); }

.d-link-all {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 700;
    background: linear-gradient(135deg, var(--or-500), var(--or-400));
    color: white;
    text-decoration: none;
    transition: all 0.22s;
    box-shadow: 0 3px 12px rgba(249,115,22,0.3);
}

.d-link-all:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(249,115,22,0.42);
    color: white;
}

.d-activity { display: flex; flex-direction: column; }

.d-act-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 0.65rem 0;
    border-bottom: 1px solid rgba(253,186,116,0.12);
    transition: background 0.15s;
}

.d-act-item:last-child { border-bottom: none; }
.d-act-item:hover { background: rgba(255,247,237,0.5); border-radius: 8px; padding-left: 4px; padding-right: 4px; }

.d-act-icon {
    width: 34px; height: 34px;
    border-radius: 9px;
    background: linear-gradient(135deg, var(--or-400), var(--or-500));
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 0.82rem; flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(249,115,22,0.3);
}

.d-act-body { flex: 1; min-width: 0; }
.d-act-user { font-size: 0.8rem; font-weight: 700; color: var(--d-text); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.d-act-desc { font-size: 0.7rem; color: var(--d-muted); margin-top: 1px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.d-act-time { font-size: 0.65rem; color: var(--or-500); font-weight: 700; white-space: nowrap; flex-shrink: 0; }

.d-empty { display: flex; flex-direction: column; align-items: center; padding: 2.5rem 1rem; gap: 0.5rem; color: var(--d-muted); text-align: center; }
.d-empty i { font-size: 2.5rem; opacity: 0.25; color: var(--or-400); }
.d-empty p { font-size: 0.8rem; margin: 0; }

.d-export-loading {
    display: none;
    align-items: center;
    gap: 6px;
    font-size: 0.75rem;
    color: rgba(255,255,255,0.8);
}

.d-export-loading.show { display: flex; }

@media (max-width: 1280px) {
    .d-stats        { grid-template-columns: repeat(2,1fr); }
    .d-waves-grid   { grid-template-columns: repeat(2,1fr); }
}

@media (max-width: 960px) {
    .d-charts-grid  { grid-template-columns: 1fr; }
    .d-bottom-grid  { grid-template-columns: 1fr; }
}

@media (max-width: 640px) {
    .d-stats        { grid-template-columns: 1fr; margin: 0 0.5rem 1rem; }
    .d-waves-grid   { grid-template-columns: 1fr; }
    .d-section      { padding: 0 0.5rem; }
    .d-hero-inner   { padding: 1.25rem 1rem 1.5rem; }
    .d-hero-title   { font-size: 1.3rem; }
    .d-hero-kpis    { display: none; }
}
</style>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('contenido'); ?>
<?php
    $totalContratos  = \App\Models\Registro::count();
    $totalActas      = \App\Models\Acta::count();
    $totalEmpresas   = \App\Models\Empresa::count();
    $montoTotal      = \App\Models\Registro::sum('monto') ?? 0;

    $mesActual       = (int) date('m');
    $anioActual      = (int) date('Y');
    $mesAnterior     = $mesActual === 1 ? 12 : $mesActual - 1;
    $anioAnterior    = $mesActual === 1 ? $anioActual - 1 : $anioActual;

    $contratosEsteMes   = \App\Models\Registro::whereMonth('created_at', $mesActual)
                            ->whereYear('created_at', $anioActual)->count();
    $contratosMesAnt    = \App\Models\Registro::whereMonth('created_at', $mesAnterior)
                            ->whereYear('created_at', $anioAnterior)->count();
    $actasEsteMes       = \App\Models\Acta::whereMonth('created_at', $mesActual)
                            ->whereYear('created_at', $anioActual)->count();
    $actasMesAnt        = \App\Models\Acta::whereMonth('created_at', $mesAnterior)
                            ->whereYear('created_at', $anioAnterior)->count();

    $diffContratos = $contratosMesAnt > 0
        ? round((($contratosEsteMes - $contratosMesAnt) / $contratosMesAnt) * 100)
        : ($contratosEsteMes > 0 ? 100 : 0);

    $diffActas = $actasMesAnt > 0
        ? round((($actasEsteMes - $actasMesAnt) / $actasMesAnt) * 100)
        : ($actasEsteMes > 0 ? 100 : 0);

    $montoAnioAnt  = \App\Models\Registro::whereYear('created_at', $anioActual - 1)->sum('monto') ?? 0;
    $diffMonto = $montoAnioAnt > 0
        ? round((($montoTotal - $montoAnioAnt) / $montoAnioAnt) * 100)
        : ($montoTotal > 0 ? 100 : 0);

    $mesesData = [];
    for ($i = 1; $i <= 12; $i++) {
        $mesesData[] = \App\Models\Registro::whereMonth('created_at', $i)
                        ->whereYear('created_at', $anioActual)->count();
    }

    $tiposContratoChart = \App\Models\TipoContrato::withCount('registros')
                            ->having('registros_count', '>', 0)
                            ->get();
    $tiposChartData     = $tiposContratoChart->pluck('registros_count')->toArray();
    $tiposChartLabels   = $tiposContratoChart->pluck('nombre')->toArray();

    $tiposContrato = \App\Models\TipoContrato::with(['registros'])->get();

    $waveColors = [
        ['gradient'=>'linear-gradient(135deg,#667eea,#764ba2)', 'icon'=>'bi-hammer',        'btn'=>'#667eea'],
        ['gradient'=>'linear-gradient(135deg,#f5576c,#f093fb)', 'icon'=>'bi-briefcase-fill', 'btn'=>'#f5576c'],
        ['gradient'=>'linear-gradient(135deg,#0ea5e9,#4facfe)', 'icon'=>'bi-box-seam-fill',  'btn'=>'#0ea5e9'],
        ['gradient'=>'linear-gradient(135deg,#10b981,#43e97b)', 'icon'=>'bi-pencil-fill',    'btn'=>'#10b981'],
    ];

    $chartColors = ['#667eea','#f5576c','#4facfe','#43e97b','#f59e0b','#8b5cf6'];
?>

<div class="d-root">

    <div class="d-hero">
        <img
            src="<?php echo e(asset('imagenes/ARCHIVOCENTRAL.png')); ?>"
            alt="Archivo Central GAMEA"
            class="d-hero-img"
            onerror="this.style.display='none'"
        >
        <div class="d-hero-overlay"></div>
        <div class="d-hero-texture"></div>

        <div class="d-hero-orb d-hero-orb-1"></div>
        <div class="d-hero-orb d-hero-orb-2"></div>
        <div class="d-hero-orb d-hero-orb-3"></div>

        <svg class="d-hero-arc" viewBox="0 0 1440 40" preserveAspectRatio="none" height="40">
            <path fill="var(--d-bg)" d="M0,20 C360,42 1080,42 1440,20 L1440,40 L0,40 Z"/>
        </svg>

        <div class="d-hero-inner">

            <div class="d-hero-left">
                <div class="d-hero-avatar">🏛️</div>
                <div class="d-hero-text">
                    <div class="d-hero-tag">
                        <i class="bi bi-building-fill"></i>
                        GAMEA · Sistema de Legalización
                    </div>
                    <h2 class="d-hero-title">
                        Hola, <em><?php echo e(Auth::user()->name); ?></em> 👋
                    </h2>
                    <div class="d-hero-date">
                        <i class="bi bi-calendar3-week-fill"></i>
                        <?php echo e(now()->isoFormat('dddd, D [de] MMMM [de] YYYY')); ?>

                    </div>
                </div>
            </div>

            <div class="d-hero-kpis">
                <div class="d-hero-kpi">
                    <span class="d-hero-kpi-val"><?php echo e($totalContratos); ?></span>
                    <span class="d-hero-kpi-lbl">Contratos</span>
                </div>
                <div class="d-hero-kpi">
                    <span class="d-hero-kpi-val"><?php echo e($totalActas); ?></span>
                    <span class="d-hero-kpi-lbl">Actas</span>
                </div>
                <div class="d-hero-kpi">
                    <span class="d-hero-kpi-val"><?php echo e($totalEmpresas); ?></span>
                    <span class="d-hero-kpi-lbl">Empresas</span>
                </div>
                <div class="d-hero-kpi">
                    <span class="d-hero-kpi-val">Bs.<?php echo e(number_format($montoTotal/1000,0)); ?>K</span>
                    <span class="d-hero-kpi-lbl">Monto</span>
                </div>
            </div>

            <div class="d-hero-actions">
                <button class="d-hero-btn d-hero-btn-white" id="btnExportar" onclick="descargarReporte()">
                    <i class="bi bi-download"></i> Exportar Reporte
                </button>
                <div class="d-hero-btn-row">
                    <a href="<?php echo e(route('registros.index')); ?>" class="d-hero-btn d-hero-btn-ghost">
                        <i class="bi bi-file-earmark-text"></i> Contratos
                    </a>
                    <button class="d-hero-btn d-hero-btn-ghost" onclick="window.print()">
                        <i class="bi bi-printer"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>


    <div class="d-stats">

        <div class="d-scard c-teal">
            <div class="d-scard-head">
                <div class="d-scard-icon c-teal"><i class="bi bi-file-earmark-text-fill"></i></div>
                <svg class="d-spark" width="72" height="30" viewBox="0 0 72 30">
                    <polyline points="0,24 12,18 24,21 36,9 48,13 60,5 72,9"
                        fill="none" stroke="#14b8a6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,24 12,18 24,21 36,9 48,13 60,5 72,9 72,30 0,30"
                        fill="rgba(20,184,166,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="d-scard-val"><?php echo e(str_pad($totalContratos, 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="d-scard-lbl">Total Contratos</div>
            <div class="d-scard-foot">
                <?php if($diffContratos > 0): ?>
                    <i class="bi bi-arrow-up-short up"></i>
                    <span class="up">+<?php echo e($diffContratos); ?>%</span>
                <?php elseif($diffContratos < 0): ?>
                    <i class="bi bi-arrow-down-short down"></i>
                    <span class="down"><?php echo e($diffContratos); ?>%</span>
                <?php else: ?>
                    <i class="bi bi-dash flat"></i>
                    <span class="flat">0%</span>
                <?php endif; ?>
                <span class="per">vs mes anterior</span>
            </div>
        </div>

        <div class="d-scard c-green">
            <div class="d-scard-head">
                <div class="d-scard-icon c-green"><i class="bi bi-clipboard-check-fill"></i></div>
                <svg class="d-spark" width="72" height="30" viewBox="0 0 72 30">
                    <polyline points="0,22 12,15 24,18 36,7 48,11 60,3 72,8"
                        fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,22 12,15 24,18 36,7 48,11 60,3 72,8 72,30 0,30"
                        fill="rgba(34,197,94,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="d-scard-val"><?php echo e(str_pad($totalActas, 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="d-scard-lbl">Actas Generadas</div>
            <div class="d-scard-foot">
                <?php if($diffActas > 0): ?>
                    <i class="bi bi-arrow-up-short up"></i>
                    <span class="up">+<?php echo e($diffActas); ?>%</span>
                <?php elseif($diffActas < 0): ?>
                    <i class="bi bi-arrow-down-short down"></i>
                    <span class="down"><?php echo e($diffActas); ?>%</span>
                <?php else: ?>
                    <i class="bi bi-dash flat"></i>
                    <span class="flat">0%</span>
                <?php endif; ?>
                <span class="per">vs mes anterior</span>
            </div>
        </div>

        <div class="d-scard c-amber">
            <div class="d-scard-head">
                <div class="d-scard-icon c-amber"><i class="bi bi-cash-stack"></i></div>
                <svg class="d-spark" width="72" height="30" viewBox="0 0 72 30">
                    <polyline points="0,20 12,24 24,15 36,17 48,8 60,13 72,6"
                        fill="none" stroke="#f59e0b" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <polygon points="0,20 12,24 24,15 36,17 48,8 60,13 72,6 72,30 0,30"
                        fill="rgba(245,158,11,0.10)" stroke="none"/>
                </svg>
            </div>
            <div class="d-scard-val" style="font-size:1.45rem;">
                Bs.<?php echo e(number_format($montoTotal / 1000, 1)); ?>K
            </div>
            <div class="d-scard-lbl">Monto Acumulado</div>
            <div class="d-scard-foot">
                <?php if($diffMonto > 0): ?>
                    <i class="bi bi-arrow-up-short up"></i>
                    <span class="up">+<?php echo e($diffMonto); ?>%</span>
                <?php elseif($diffMonto < 0): ?>
                    <i class="bi bi-arrow-down-short down"></i>
                    <span class="down"><?php echo e($diffMonto); ?>%</span>
                <?php else: ?>
                    <i class="bi bi-dash flat"></i>
                    <span class="flat">Sin variación</span>
                <?php endif; ?>
                <span class="per">vs año anterior</span>
            </div>
        </div>

        <div class="d-scard c-sky">
            <div class="d-scard-head">
                <div class="d-scard-icon c-sky"><i class="bi bi-building-fill"></i></div>
                <svg class="d-spark" width="72" height="30" viewBox="0 0 72 30">
                    <polyline points="0,15 12,15 24,11 36,15 48,9 60,13 72,7"
                        fill="none" stroke="#0ea5e9" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"
                        stroke-dasharray="5 2"/>
                </svg>
            </div>
            <div class="d-scard-val"><?php echo e(str_pad($totalEmpresas, 2, '0', STR_PAD_LEFT)); ?></div>
            <div class="d-scard-lbl">Empresas Registradas</div>
            <div class="d-scard-foot">
                <i class="bi bi-dash flat"></i>
                <span class="flat">Estable</span>
                <span class="per">sin cambios</span>
            </div>
        </div>

    </div>


    <div class="d-section">
        <div class="d-charts-grid">

            <div class="d-card">
                <div class="d-card-head">
                    <h6 class="d-card-title">
                        <i class="bi bi-graph-up-arrow"></i>
                        Contratos Registrados · <?php echo e(date('Y')); ?>

                    </h6>
                    <div class="d-pills">
                        <button class="d-pill active" id="pillMensual" onclick="switchPeriod('mensual', this)">Mensual</button>
                        <button class="d-pill" id="pillTrimestral" onclick="switchPeriod('trimestral', this)">Trimestral</button>
                        <button class="d-pill" onclick="descargarGrafico('chartLine')" title="Descargar PNG">
                            <i class="bi bi-download"></i>
                        </button>
                    </div>
                </div>
                <div class="d-card-body">
                    <div class="d-chart-wrap">
                        <canvas id="chartLine"></canvas>
                    </div>
                </div>
            </div>

            <div class="d-card">
                <div class="d-card-head">
                    <h6 class="d-card-title">
                        <i class="bi bi-pie-chart-fill"></i>
                        Distribución por Tipo
                    </h6>
                    <button class="d-pill" onclick="descargarGrafico('chartDnut')" title="Descargar PNG">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
                <div class="d-card-body">
                    <?php if(count($tiposChartData) > 0): ?>
                    <div class="d-chart-wrap-sm">
                        <canvas id="chartDnut"></canvas>
                    </div>
                    <div class="d-dnut-legend" id="dnutLegend"></div>
                    <?php else: ?>
                    <div class="d-empty">
                        <i class="bi bi-pie-chart"></i>
                        <p>Sin datos de tipos de contrato</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>


    <div class="d-section">
        <div class="d-section-hdr">
            <div class="d-section-hdr-title">
                <i class="bi bi-layers-fill" style="color:var(--or-500);"></i>
                Promedios por tipo de contrato
            </div>
            <div class="d-section-hdr-line"></div>
        </div>

        <div class="d-waves-grid">
            <?php $__empty_1 = true; $__currentLoopData = $tiposContrato; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $tipo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $cnt   = $tipo->registros->count();
                $prom  = $cnt > 0 ? $tipo->registros->sum('monto') / $cnt : 0;
                $total = $tipo->registros->sum('monto');
                $wc    = $waveColors[$idx % count($waveColors)];
            ?>
            <div class="d-wcard" style="background:<?php echo e($wc['gradient']); ?>;">

                <div class="d-wcard-circle"></div>

                <svg class="d-wcard-wave" viewBox="0 0 400 58" preserveAspectRatio="none">
                    <path fill="white"
                        d="M0,28 C80,52 160,4 240,28 C320,52 360,12 400,22 L400,58 L0,58 Z"/>
                </svg>

                <div class="d-wcard-content">
                    <div class="d-wcard-icon">
                        <i class="bi <?php echo e($wc['icon']); ?>"></i>
                    </div>
                    <div class="d-wcard-tipo"><?php echo e($tipo->nombre); ?></div>
                    <div class="d-wcard-val">Bs. <?php echo e(number_format($prom, 0)); ?></div>
                    <div class="d-wcard-sub">
                        <i class="bi bi-bar-chart-line me-1"></i>Promedio por contrato
                    </div>
                    <hr class="d-wcard-hr">
                    <div class="d-wcard-foot">
                        <span><i class="bi bi-file-earmark me-1"></i><?php echo e($cnt); ?> contratos</span>
                        <span>Bs.<?php echo e(number_format($total / 1000, 1)); ?>K acum.</span>
                    </div>
                    <a href="<?php echo e(route('registros.index', ['tipo' => $tipo->id])); ?>"
                       class="d-wcard-btn"
                       style="color:<?php echo e($wc['btn']); ?>;">
                        <i class="bi bi-arrow-right-circle-fill me-1"></i>Ver detalles
                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="d-empty" style="grid-column:1/-1;">
                <i class="bi bi-inbox-fill"></i>
                <p>No hay tipos de contrato registrados</p>
            </div>
            <?php endif; ?>
        </div>
    </div>


    <div class="d-section">
        <div class="d-section-hdr">
            <div class="d-section-hdr-title">
                <i class="bi bi-table" style="color:var(--or-500);"></i>
                Actividad del sistema
            </div>
            <div class="d-section-hdr-line"></div>
        </div>

        <div class="d-bottom-grid">

            <div class="d-card">
                <div class="d-card-head">
                    <h6 class="d-card-title">
                        <i class="bi bi-file-earmark-text-fill"></i>
                        Últimos Contratos Registrados
                    </h6>
                    <a href="<?php echo e(route('registros.index')); ?>" class="d-link-all">
                        Ver todos <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div style="overflow-x:auto;">
                    <table class="d-table">
                        <thead>
                            <tr>
                                <th>Nº Contrato</th>
                                <th>Empresa</th>
                                <th>Tipo</th>
                                <th style="text-align:right;">Monto (Bs.)</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = \App\Models\Registro::with(['empresa','tipoContrato'])->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><span class="d-num"><?php echo e($c->numero_contrato); ?></span></td>
                                <td><span class="d-empresa"><?php echo e(Str::limit($c->empresa->nombre ?? '—', 24)); ?></span></td>
                                <td>
                                    <span class="d-tbadge">
                                        <i class="bi bi-tag-fill"></i>
                                        <?php echo e($c->tipoContrato->nombre ?? '—'); ?>

                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <span class="d-monto"><?php echo e(number_format($c->monto, 0, ',', '.')); ?></span>
                                </td>
                                <td><span class="d-fecha"><?php echo e($c->created_at->format('d/m/Y')); ?></span></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5">
                                    <div class="d-empty">
                                        <i class="bi bi-file-earmark-x"></i>
                                        <p>Sin contratos registrados</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-card">
                <div class="d-card-head">
                    <h6 class="d-card-title">
                        <i class="bi bi-clock-history"></i>
                        Actividad Reciente
                    </h6>
                    <span style="font-size:0.7rem;color:var(--d-muted);">Últimas acciones</span>
                </div>
                <div class="d-card-body" style="padding:0.6rem 0.9rem;">
                    <?php
                        $actividades = \App\Models\HistorialImpresion::with(['user','registro'])
                                        ->latest()->take(6)->get();
                    ?>
                    <div class="d-activity">
                        <?php $__empty_1 = true; $__currentLoopData = $actividades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="d-act-item">
                            <div class="d-act-icon">
                                <i class="bi bi-printer-fill"></i>
                            </div>
                            <div class="d-act-body">
                                <div class="d-act-user">
                                    <?php echo e(Str::limit($h->user->name ?? 'Usuario', 18)); ?>

                                </div>
                                <div class="d-act-desc">
                                    <i class="bi bi-file-earmark me-1"></i>
                                    <?php echo e($h->registro->numero_contrato ?? '—'); ?>

                                </div>
                            </div>
                            <div class="d-act-time">
                                <?php echo e($h->fecha_impresion->diffForHumans(null, true)); ?>

                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="d-empty">
                            <i class="bi bi-inbox-fill"></i>
                            <p>Sin actividad reciente</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.color       = '#78716c';

    const OR500  = '#f97316';
    const OR400  = '#fb923c';
    const OR300  = '#fdba74';
    const COLORS = <?php echo json_encode($chartColors, 15, 512) ?>;
    const MESES  = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
    const dataLine = <?php echo json_encode($mesesData, 15, 512) ?>;

    let currentPeriod = 'mensual';

    const ctxLine = document.getElementById('chartLine');

    if (ctxLine) {
        const grd = ctxLine.getContext('2d').createLinearGradient(0, 0, 0, 210);
        grd.addColorStop(0,    'rgba(249,115,22,0.38)');
        grd.addColorStop(0.55, 'rgba(249,115,22,0.10)');
        grd.addColorStop(1,    'rgba(249,115,22,0.00)');

        window.chartLine = new Chart(ctxLine, {
            type: 'line',
            data: {
                labels: MESES,
                datasets: [{
                    label: 'Contratos',
                    data: dataLine,
                    borderColor: OR500,
                    backgroundColor: grd,
                    borderWidth: 2.5,
                    tension: 0.44,
                    fill: true,
                    pointBackgroundColor: OR500,
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2.5,
                    pointRadius: 4.5,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: OR400,
                    pointHoverBorderColor: '#fff',
                    pointHoverBorderWidth: 2.5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(28,25,23,0.9)',
                        titleColor: OR300,
                        bodyColor: '#e7e5e4',
                        borderColor: OR500,
                        borderWidth: 1,
                        cornerRadius: 12,
                        padding: 12,
                        callbacks: {
                            title: function(ctx) {
                                return '\uD83D\uDCC5 ' + ctx[0].label + ' ' + new Date().getFullYear();
                            },
                            label: function(ctx) {
                                return '  \uD83D\uDCC4 Contratos: ' + ctx.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { size: 10 },
                            color: '#a8a29e',
                            padding: 6,
                            callback: function(value) {
                                return Number.isInteger(value) ? value : null;
                            }
                        },
                        grid: { color: 'rgba(253,186,116,0.14)', drawBorder: false },
                        border: { dash: [4, 4] }
                    },
                    x: {
                        ticks: { font: { size: 10 }, color: '#a8a29e', padding: 4 },
                        grid: { display: false }
                    }
                }
            }
        });
    }

    const tData   = <?php echo json_encode($tiposChartData, 15, 512) ?>;
    const tLabels = <?php echo json_encode($tiposChartLabels, 15, 512) ?>;
    const ctxD    = document.getElementById('chartDnut');

    if (ctxD && tData.length > 0) {

        const totalDnut = tData.reduce(function(a, b) { return a + b; }, 0);

        window.chartDnut = new Chart(ctxD, {
            type: 'doughnut',
            data: {
                labels: tLabels,
                datasets: [{
                    data: tData,
                    backgroundColor: COLORS,
                    borderWidth: 3,
                    borderColor: '#fff',
                    hoverBorderWidth: 4,
                    hoverOffset: 10,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '74%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(28,25,23,0.9)',
                        titleColor: OR300,
                        bodyColor: '#e7e5e4',
                        borderColor: OR500,
                        borderWidth: 1,
                        cornerRadius: 12,
                        padding: 12,
                        callbacks: {
                            label: function(ctx) {
                                const pct = totalDnut > 0
                                    ? Math.round((ctx.parsed / totalDnut) * 100)
                                    : 0;
                                return '  ' + ctx.label + ': ' + ctx.parsed + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            },
            plugins: [{
                id: 'centerLabel',
                afterDraw: function(chart) {
                    const ca   = chart.chartArea;
                    const ctx2 = chart.ctx;
                    const cx   = (ca.left + ca.right) / 2;
                    const cy   = (ca.top  + ca.bottom) / 2;
                    const tot  = chart.data.datasets[0].data.reduce(function(a, b) { return a + b; }, 0);

                    ctx2.save();
                    ctx2.textAlign    = 'center';
                    ctx2.textBaseline = 'middle';
                    ctx2.font         = '900 24px Inter, system-ui, sans-serif';
                    ctx2.fillStyle    = '#1c1917';
                    ctx2.fillText(tot, cx, cy - 7);
                    ctx2.font      = '600 10px Inter, system-ui, sans-serif';
                    ctx2.fillStyle = '#78716c';
                    ctx2.fillText('contratos', cx, cy + 10);
                    ctx2.restore();
                }
            }]
        });

        const leg = document.getElementById('dnutLegend');
        if (leg) {
            tLabels.forEach(function(lbl, i) {
                const pct = totalDnut > 0 ? Math.round((tData[i] / totalDnut) * 100) : 0;
                const d   = document.createElement('div');
                d.className   = 'd-dnut-item';
                d.innerHTML   =
                    '<span class="d-dnut-dot" style="background:' + COLORS[i] + '"></span>' +
                    lbl + ' <span style="color:' + COLORS[i] + ';font-weight:800;margin-left:2px;">' + pct + '%</span>';
                leg.appendChild(d);
            });
        }
    }

    window.switchPeriod = function(mode, btn) {
        if (!window.chartLine) return;
        if (currentPeriod === mode) return;
        currentPeriod = mode;

        document.querySelectorAll('#pillMensual, #pillTrimestral').forEach(function(p) {
            p.classList.remove('active');
        });
        btn.classList.add('active');

        if (mode === 'trimestral') {
            const d = dataLine;
            window.chartLine.data.labels = ['Q1 (Ene–Mar)', 'Q2 (Abr–Jun)', 'Q3 (Jul–Sep)', 'Q4 (Oct–Dic)'];
            window.chartLine.data.datasets[0].data = [
                d[0] + d[1] + d[2],
                d[3] + d[4] + d[5],
                d[6] + d[7] + d[8],
                d[9] + d[10] + d[11]
            ];
        } else {
            window.chartLine.data.labels = MESES;
            window.chartLine.data.datasets[0].data = dataLine;
        }
        window.chartLine.update('active');
    };

    window.descargarGrafico = function(canvasId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;

        const tmpCanvas  = document.createElement('canvas');
        tmpCanvas.width  = canvas.width;
        tmpCanvas.height = canvas.height;
        const tmpCtx     = tmpCanvas.getContext('2d');

        tmpCtx.fillStyle = '#ffffff';
        tmpCtx.fillRect(0, 0, tmpCanvas.width, tmpCanvas.height);
        tmpCtx.drawImage(canvas, 0, 0);

        const a      = document.createElement('a');
        a.href       = tmpCanvas.toDataURL('image/png');
        a.download   = 'grafico-' + canvasId + '-' + new Date().toISOString().slice(0,10) + '.png';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    };

    window.descargarReporte = function() {
        const btn  = document.getElementById('btnExportar');
        const orig = btn.innerHTML;

        btn.innerHTML  = '<i class="bi bi-hourglass-split"></i> Generando...';
        btn.disabled   = true;

        const datos = {
            totalContratos: <?php echo json_encode($totalContratos, 15, 512) ?>,
            totalActas:     <?php echo json_encode($totalActas, 15, 512) ?>,
            totalEmpresas:  <?php echo json_encode($totalEmpresas, 15, 512) ?>,
            montoTotal:     <?php echo json_encode($montoTotal, 15, 512) ?>,
            mesesData:      <?php echo json_encode($mesesData, 15, 512) ?>,
            tiposLabels:    <?php echo json_encode($tiposChartLabels, 15, 512) ?>,
            tiposData:      <?php echo json_encode($tiposChartData, 15, 512) ?>,
            fechaReporte:   new Date().toLocaleDateString('es-BO', { year:'numeric', month:'long', day:'numeric' })
        };

        const rows = datos.mesesData.map(function(v, i) {
            return '<tr><td>' + MESES[i] + '</td><td style="text-align:right;">' + v + '</td></tr>';
        }).join('');

        const tiposRows = datos.tiposLabels.map(function(lbl, i) {
            return '<tr><td>' + lbl + '</td><td style="text-align:right;">' + datos.tiposData[i] + '</td></tr>';
        }).join('');

        const html = [
            '<!DOCTYPE html><html lang="es"><head>',
            '<meta charset="UTF-8">',
            '<title>Reporte Dashboard GAMEA</title>',
            '<style>',
            'body{font-family:Arial,sans-serif;margin:2cm;color:#1c1917;}',
            'h1{color:#ea580c;border-bottom:3px solid #ea580c;padding-bottom:8px;}',
            'h2{color:#c2410c;margin-top:24px;font-size:1rem;}',
            'table{width:100%;border-collapse:collapse;margin-top:8px;}',
            'th{background:#fff7ed;color:#c2410c;padding:8px;text-align:left;border:1px solid #fed7aa;font-size:0.85rem;}',
            'td{padding:7px 8px;border:1px solid #fed7aa;font-size:0.85rem;}',
            'tr:nth-child(even){background:#fff7ed;}',
            '.kpi-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px;margin:12px 0;}',
            '.kpi{background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:12px;}',
            '.kpi-val{font-size:1.6rem;font-weight:900;color:#ea580c;}',
            '.kpi-lbl{font-size:0.75rem;color:#78716c;text-transform:uppercase;}',
            '.footer{margin-top:32px;font-size:0.75rem;color:#78716c;border-top:1px solid #fed7aa;padding-top:8px;}',
            '</style></head><body>',
            '<h1>Reporte Dashboard — GAMEA El Alto</h1>',
            '<p style="color:#78716c;font-size:0.85rem;">Generado el ' + datos.fechaReporte + '</p>',
            '<h2>Resumen General</h2>',
            '<div class="kpi-grid">',
            '<div class="kpi"><div class="kpi-val">' + datos.totalContratos + '</div><div class="kpi-lbl">Total Contratos</div></div>',
            '<div class="kpi"><div class="kpi-val">' + datos.totalActas + '</div><div class="kpi-lbl">Total Actas</div></div>',
            '<div class="kpi"><div class="kpi-val">' + datos.totalEmpresas + '</div><div class="kpi-lbl">Empresas Registradas</div></div>',
            '<div class="kpi"><div class="kpi-val">Bs.' + (datos.montoTotal/1000).toFixed(1) + 'K</div><div class="kpi-lbl">Monto Acumulado</div></div>',
            '</div>',
            '<h2>Contratos por Mes — ' + new Date().getFullYear() + '</h2>',
            '<table><thead><tr><th>Mes</th><th style="text-align:right;">Contratos</th></tr></thead><tbody>' + rows + '</tbody></table>',
            datos.tiposLabels.length > 0
                ? '<h2>Distribución por Tipo de Contrato</h2><table><thead><tr><th>Tipo</th><th style="text-align:right;">Cantidad</th></tr></thead><tbody>' + tiposRows + '</tbody></table>'
                : '',
            '<div class="footer">Sistema de Legalización GAMEA El Alto &mdash; Reporte generado automáticamente</div>',
            '</body></html>'
        ].join('');

        const blob = new Blob([html], { type: 'text/html;charset=utf-8' });
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href     = url;
        a.download = 'reporte-dashboard-gamea-' + new Date().toISOString().slice(0,10) + '.html';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);

        setTimeout(function() {
            btn.innerHTML = orig;
            btn.disabled  = false;
        }, 1200);
    };

});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/dashboard.blade.php ENDPATH**/ ?>