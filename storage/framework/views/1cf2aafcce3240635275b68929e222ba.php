

<?php $__env->startSection('title', 'Centro de Ayuda'); ?>

<?php $__env->startSection('css'); ?>
<style>
/* ═══════════════════════════════════════════════════
   DESIGN SYSTEM
═══════════════════════════════════════════════════ */
:root {
    --p5:#6366f1;--p6:#4f46e5;--p7:#4338ca;--p8:#3730a3;
    --v5:#8b5cf6;--v6:#7c3aed;--v7:#6d28d9;
    --b4:#60a5fa;--b5:#3b82f6;--b6:#2563eb;
    --g4:#34d399;--g5:#10b981;--g6:#059669;
    --o4:#fb923c;--o5:#f97316;--o6:#ea580c;
    --r4:#f87171;--r5:#ef4444;--r6:#dc2626;
    --pk5:#ec4899;--pk6:#db2777;
    --cy5:#06b6d4;--cy6:#0891b2;
    --am5:#f59e0b;--am6:#d97706;

    --ink:#0f172a;--ink2:#1e293b;--ink3:#334155;
    --ink4:#475569;--ink5:#64748b;--ink6:#94a3b8;--ink7:#cbd5e1;
    --w:#ffffff;--s1:#fafbff;--s2:#f8fafc;--s3:#f1f5f9;--s4:#e2e8f0;

    --r6px:6px;--r8:8px;--r10:10px;--r12:12px;--r16:16px;--r20:20px;--r28:28px;--r999:999px;

    --sh1:0 1px 2px rgba(0,0,0,.04);
    --sh2:0 2px 8px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
    --sh3:0 4px 16px rgba(0,0,0,.08),0 2px 4px rgba(0,0,0,.04);
    --sh4:0 8px 24px rgba(0,0,0,.10),0 3px 6px rgba(0,0,0,.06);
    --sh5:0 16px 40px rgba(0,0,0,.12),0 6px 12px rgba(0,0,0,.06);
    --sh-p:0 4px 16px rgba(79,70,229,.3);
    --sh-g:0 4px 16px rgba(5,150,105,.25);
    --sh-r:0 4px 16px rgba(220,38,38,.24);
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

/* ═══ PAGE WRAPPER ═══ */
.hcw {
    width:100%;min-height:100vh;
    background:var(--s2);
    font-family:'Inter',system-ui,-apple-system,sans-serif;
    -webkit-font-smoothing:antialiased;
    color:var(--ink);
}

/* ═══════════════════════════════════════════════════
   HERO
═══════════════════════════════════════════════════ */
.hcw-hero {
    position:relative;overflow:hidden;
    min-height:300px;display:flex;align-items:center;
    padding:3rem 2.5rem 3.5rem;
    background:
        radial-gradient(ellipse 70% 140% at 15% 60%,rgba(79,70,229,.32) 0%,transparent 55%),
        radial-gradient(ellipse 50% 100% at 85% 10%,rgba(139,92,246,.24) 0%,transparent 55%),
        radial-gradient(ellipse 60% 60% at 95% 90%,rgba(6,182,212,.14) 0%,transparent 55%),
        linear-gradient(150deg,#08051e 0%,#150e3d 40%,#1a0635 70%,#0e0520 100%);
}
.hero-grid {
    position:absolute;inset:0;pointer-events:none;
    background-image:radial-gradient(rgba(255,255,255,.042) 1px,transparent 1px);
    background-size:28px 28px;
}
.hero-orb {
    position:absolute;border-radius:50%;filter:blur(72px);pointer-events:none;
    animation:orb-float var(--dur,9s) ease-in-out infinite var(--delay,0s);
}
@keyframes orb-float{0%,100%{transform:translateY(0) scale(1);}50%{transform:translateY(-22px) scale(1.06);}}
.hero-orb.o1{width:420px;height:420px;background:rgba(79,70,229,.2);top:-150px;right:24%;--dur:8s;}
.hero-orb.o2{width:280px;height:280px;background:rgba(139,92,246,.18);bottom:-90px;left:6%;--dur:11s;--delay:1.5s;}
.hero-orb.o3{width:200px;height:200px;background:rgba(6,182,212,.13);top:20%;right:6%;--dur:13s;--delay:3s;}

.hero-back {
    position:absolute;top:1.25rem;right:1.5rem;z-index:10;
    display:inline-flex;align-items:center;gap:7px;
    background:rgba(255,255,255,.1);backdrop-filter:blur(10px);
    border:1px solid rgba(255,255,255,.18);border-radius:var(--r10);
    color:rgba(255,255,255,.82);font-size:.775rem;font-weight:600;
    padding:7px 16px;text-decoration:none;transition:all .18s;
}
.hero-back:hover{background:rgba(255,255,255,.18);color:#fff;}

.hero-inner {
    position:relative;z-index:2;width:100%;
    display:grid;grid-template-columns:1fr 240px;
    gap:3rem;align-items:center;
}
.hero-eyebrow {
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.08);backdrop-filter:blur(8px);
    border:1px solid rgba(255,255,255,.16);border-radius:var(--r999);
    padding:5px 14px;color:rgba(255,255,255,.8);
    font-size:.7rem;font-weight:700;letter-spacing:.08em;
    text-transform:uppercase;margin-bottom:1rem;
}
.eyebrow-dot {
    width:7px;height:7px;border-radius:50%;background:#34d399;
    animation:blink-pulse 2s ease-in-out infinite;
}
@keyframes blink-pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.4;transform:scale(.75)}}

.hero-left h1 {
    font-size:clamp(2rem,4vw,3rem);
    font-weight:900;color:#fff;line-height:1.04;
    letter-spacing:-.04em;margin-bottom:.875rem;
}
.hero-left h1 em {
    font-style:normal;
    background:linear-gradient(130deg,#a5b4fc 0%,#c4b5fd 45%,#7dd3fc 100%);
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
}
.hero-desc {
    font-size:.9rem;color:rgba(255,255,255,.58);
    line-height:1.72;margin-bottom:1.5rem;max-width:440px;
}
.hero-search {
    display:flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.1);backdrop-filter:blur(16px);
    border:1.5px solid rgba(255,255,255,.2);border-radius:var(--r12);
    padding:6px 6px 6px 18px;max-width:420px;
    transition:border-color .2s,background .2s;
}
.hero-search:focus-within {
    border-color:rgba(165,180,252,.55);
    background:rgba(255,255,255,.14);
    box-shadow:0 0 0 4px rgba(99,102,241,.15);
}
.hero-search i{color:rgba(255,255,255,.4);font-size:15px;flex-shrink:0;}
.hero-search input {
    flex:1;background:none;border:none;outline:none;
    color:#fff;font-size:.875rem;font-family:inherit;min-width:0;
}
.hero-search input::placeholder{color:rgba(255,255,255,.33);}
.hero-search-btn {
    background:linear-gradient(135deg,var(--p6),var(--v6));
    color:#fff;border:none;padding:9px 20px;border-radius:var(--r10);
    font-size:.8rem;font-weight:700;cursor:pointer;
    display:flex;align-items:center;gap:6px;font-family:inherit;
    box-shadow:0 4px 14px rgba(79,70,229,.45);
    transition:opacity .18s,transform .15s;
}
.hero-search-btn:hover{opacity:.9;transform:translateY(-1px);}

.hero-right {
    display:flex;flex-direction:column;gap:10px;align-items:stretch;
}
.hero-img-wrap {
    background:rgba(255,255,255,.07);backdrop-filter:blur(16px);
    border:1px solid rgba(255,255,255,.13);border-radius:var(--r20);
    padding:14px;position:relative;overflow:hidden;
}
.hero-img-wrap::before {
    content:'';position:absolute;top:0;left:0;right:0;height:1px;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.35),transparent);
}
.hero-img-wrap img {
    width:100%;border-radius:var(--r12);display:block;
    filter:drop-shadow(0 10px 24px rgba(0,0,0,.35));
    animation:img-bob 5s ease-in-out infinite;
}
@keyframes img-bob{0%,100%{transform:translateY(0)}50%{transform:translateY(-6px)}}

.hero-cta-box {
    background:rgba(255,255,255,.09);backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,.16);border-radius:var(--r16);
    padding:14px 16px;text-align:center;
}
.hero-cta-box strong{color:rgba(255,255,255,.92);font-size:.8rem;display:block;margin-bottom:2px;}
.hero-cta-box small{color:rgba(255,255,255,.46);font-size:.68rem;display:block;margin-bottom:10px;}
.hero-cta-link {
    display:flex;align-items:center;justify-content:center;gap:7px;
    background:#fff;color:var(--p7);border-radius:var(--r10);
    padding:9px;font-size:.775rem;font-weight:800;text-decoration:none;
    box-shadow:0 2px 8px rgba(0,0,0,.14);transition:all .18s;
}
.hero-cta-link:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(0,0,0,.22);}

/* ═══════════════════════════════════════════════════
   STATS STRIP
═══════════════════════════════════════════════════ */
.hcw-stats {
    background:var(--w);
    border-bottom:1px solid var(--s4);
    display:grid;grid-template-columns:repeat(5,1fr);
}
.stat-cell {
    display:flex;align-items:center;gap:13px;
    padding:17px 20px;border-right:1px solid var(--s4);
    cursor:pointer;transition:background .16s;
    position:relative;overflow:hidden;
}
.stat-cell::after {
    content:'';position:absolute;bottom:0;left:0;right:0;
    height:2.5px;transform:scaleX(0);
    transition:transform .25s cubic-bezier(.4,0,.2,1);
    transform-origin:left;
}
.stat-cell:hover{background:var(--s2);}
.stat-cell:hover::after{transform:scaleX(1);}
.stat-cell:last-child{border-right:none;}
.stat-cell.sc-b::after{background:linear-gradient(90deg,var(--b5),var(--b4));}
.stat-cell.sc-r::after{background:linear-gradient(90deg,var(--r5),var(--r4));}
.stat-cell.sc-p::after{background:linear-gradient(90deg,var(--p6),var(--v5));}
.stat-cell.sc-g::after{background:linear-gradient(90deg,var(--g5),var(--g4));}
.stat-cell.sc-o::after{background:linear-gradient(90deg,var(--o5),var(--o4));}
.stat-ico {
    width:42px;height:42px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;
    font-size:1.125rem;flex-shrink:0;
    transition:transform .22s cubic-bezier(.34,1.56,.64,1);
}
.stat-cell:hover .stat-ico{transform:scale(1.12) rotate(-5deg);}
.sc-b .stat-ico{background:#dbeafe;color:var(--b6);}
.sc-r .stat-ico{background:#fee2e2;color:var(--r6);}
.sc-p .stat-ico{background:#ede9fe;color:var(--p6);}
.sc-g .stat-ico{background:#d1fae5;color:var(--g6);}
.sc-o .stat-ico{background:#ffedd5;color:var(--o6);}
.stat-body{min-width:0;flex:1;}
.stat-lbl{font-size:.67rem;color:var(--ink5);font-weight:500;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-bottom:1px;}
.stat-val{font-size:1.5rem;font-weight:900;color:var(--ink);letter-spacing:-.03em;line-height:1;}
.stat-val.online{font-size:.9rem;color:var(--g6);font-weight:700;letter-spacing:0;}
.stat-sub{font-size:.64rem;color:var(--ink6);margin-top:2px;}
.stat-arr{font-size:13px;color:var(--ink7);transition:transform .18s,opacity .18s;opacity:0;}
.stat-cell:hover .stat-arr{opacity:1;transform:translateX(3px);}

/* ═══════════════════════════════════════════════════
   MAIN BODY — 2 col
═══════════════════════════════════════════════════ */
.hcw-body {
    display:grid;grid-template-columns:1fr 340px;
    align-items:start;
}
.hcw-left {
    padding:24px 26px;min-width:0;
    border-right:1px solid var(--s4);
}
.hcw-right {
    padding:22px 20px;background:var(--w);
    position:sticky;top:0;
    max-height:100vh;overflow-y:auto;
    scrollbar-width:thin;scrollbar-color:var(--s4) transparent;
}
.hcw-right::-webkit-scrollbar{width:3px;}
.hcw-right::-webkit-scrollbar-thumb{background:var(--s4);border-radius:3px;}

/* Section head */
.sh {
    display:flex;align-items:center;gap:8px;
    margin-bottom:16px;
}
.sh i{font-size:17px;}
.sh h2{font-size:.9375rem;font-weight:800;color:var(--ink);}
.sh-link {
    margin-left:auto;font-size:.73rem;font-weight:700;
    color:var(--p6);text-decoration:none;
    display:inline-flex;align-items:center;gap:4px;
    transition:gap .15s,opacity .15s;
}
.sh-link:hover{opacity:.75;gap:7px;}

/* ═══════════════════════════════════════════════════
   FILTER TABS
═══════════════════════════════════════════════════ */
.hcw-tabs {
    display:flex;gap:5px;flex-wrap:wrap;margin-bottom:18px;
}
.hcw-tab {
    display:inline-flex;align-items:center;gap:5px;
    padding:5px 14px;border-radius:var(--r999);
    font-size:.74rem;font-weight:600;
    border:1.5px solid var(--s4);
    background:var(--w);color:var(--ink4);
    cursor:pointer;text-decoration:none;transition:all .17s;
}
.hcw-tab i{font-size:12px;}
.hcw-tab:hover{border-color:var(--p5);color:var(--p6);background:#eef2ff;}
.hcw-tab.on {
    background:linear-gradient(135deg,var(--p6),var(--v6));
    border-color:transparent;color:#fff;
    box-shadow:0 3px 12px rgba(79,70,229,.3);
}

/* ═══════════════════════════════════════════════════
   CATEGORY CARDS — Estilo pantalla original
═══════════════════════════════════════════════════ */
.cat-grid {
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:10px;
    margin-bottom:30px;
}

.cat-card {
    background:var(--w);
    border:1.5px solid var(--s4);
    border-radius:16px;
    padding:18px 12px 14px;
    display:flex;flex-direction:column;align-items:center;
    text-align:center;cursor:pointer;text-decoration:none;
    transition:border-color .2s,box-shadow .2s,
               transform .22s cubic-bezier(.34,1.56,.64,1);
    position:relative;overflow:hidden;
}
.cat-card:hover {
    border-color:var(--cat-color);
    box-shadow:0 6px 22px rgba(0,0,0,.09);
    transform:translateY(-3px);
}

/* barra top al hover */
.cat-card::before {
    content:'';position:absolute;top:0;left:0;right:0;height:3px;
    background:var(--cat-color);border-radius:16px 16px 0 0;
    transform:scaleX(0);transform-origin:left;
    transition:transform .22s cubic-bezier(.4,0,.2,1);
}
.cat-card:hover::before{transform:scaleX(1);}

.cat-ico-wrap {
    width:52px;height:52px;border-radius:14px;
    display:flex;align-items:center;justify-content:center;
    font-size:22px;margin-bottom:10px;
    background:var(--cat-bg);color:var(--cat-color);
    transition:transform .25s cubic-bezier(.34,1.56,.64,1);
    flex-shrink:0;
}
.cat-card:hover .cat-ico-wrap{transform:scale(1.12) rotate(-6deg);}

.cat-name {
    font-size:12px;font-weight:700;color:var(--ink);
    margin-bottom:5px;line-height:1.3;
}
.cat-desc {
    font-size:10px;color:var(--ink5);line-height:1.45;
    margin-bottom:12px;flex:1;
}
.cat-btn {
    width:32px;height:32px;border-radius:50%;
    display:flex;align-items:center;justify-content:center;
    font-size:13px;
    background:var(--cat-bg);color:var(--cat-color);
    transition:background .18s,color .18s,transform .18s;
    margin-top:auto;
}
.cat-card:hover .cat-btn {
    background:var(--cat-color);color:#fff;
    transform:translateX(2px);
}

/* ── colores por categoría ── */
.cat-card[data-c=contratos]    {--cat-color:#2563eb;--cat-bg:#eff6ff;}
.cat-card[data-c=tramites]     {--cat-color:#059669;--cat-bg:#ecfdf5;}
.cat-card[data-c=actas]        {--cat-color:#ea580c;--cat-bg:#fff7ed;}
.cat-card[data-c=reportes]     {--cat-color:#db2777;--cat-bg:#fdf2f8;}
.cat-card[data-c=usuarios]     {--cat-color:#7c3aed;--cat-bg:#f5f3ff;}
.cat-card[data-c=configuracion]{--cat-color:#0891b2;--cat-bg:#ecfeff;}
.cat-card[data-c=general]      {--cat-color:#475569;--cat-bg:#f8fafc;}

/* ═══════════════════════════════════════════════════
   RESOURCE CARDS — scroll horizontal
═══════════════════════════════════════════════════ */
.rec-scroll {
    display:flex;gap:11px;overflow-x:auto;padding-bottom:8px;
    scrollbar-width:thin;scrollbar-color:var(--s4) transparent;
}
.rec-scroll::-webkit-scrollbar{height:3px;}
.rec-scroll::-webkit-scrollbar-thumb{background:var(--s4);border-radius:3px;}

.rec-card {
    flex:0 0 175px;background:var(--w);
    border:1px solid var(--s4);border-radius:var(--r16);
    overflow:hidden;cursor:pointer;transition:all .22s;
    box-shadow:var(--sh1);
}
.rec-card:hover{transform:translateY(-3px);box-shadow:var(--sh4);border-color:var(--ink7);}
.rec-thumb {
    height:98px;display:flex;align-items:center;
    justify-content:center;font-size:2rem;
    position:relative;overflow:hidden;
}
.rec-thumb i{transition:transform .3s cubic-bezier(.34,1.56,.64,1);}
.rec-card:hover .rec-thumb i{transform:scale(1.18);}
.rec-thumb.t-manual  {background:linear-gradient(140deg,#eff6ff,#bfdbfe);color:#2563eb;}
.rec-thumb.t-video   {background:linear-gradient(140deg,#fff1f2,#fecaca);color:#dc2626;}
.rec-thumb.t-tutorial{background:linear-gradient(140deg,#f0fdf4,#a7f3d0);color:#059669;}
.rec-thumb.t-faq     {background:linear-gradient(140deg,#fffbeb,#fde68a);color:#d97706;}
.rec-badge {
    position:absolute;top:7px;left:7px;
    padding:3px 8px;border-radius:var(--r999);
    font-size:9px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;
    backdrop-filter:blur(6px);
}
.rec-badge.manual  {background:rgba(37,99,235,.13);color:#2563eb;}
.rec-badge.video   {background:rgba(220,38,38,.13);color:#dc2626;}
.rec-badge.tutorial{background:rgba(5,150,105,.12);color:#059669;}
.rec-badge.faq     {background:rgba(217,119,6,.12);color:#d97706;}
.rec-body{padding:10px 11px;}
.rec-title{font-size:.775rem;font-weight:700;color:var(--ink);line-height:1.35;margin-bottom:8px;}
.rec-foot{display:flex;align-items:center;justify-content:space-between;}
.rec-tag{font-size:.6rem;font-weight:800;padding:2px 7px;border-radius:var(--r6px);text-transform:uppercase;letter-spacing:.05em;}
.rec-tag.pdf  {background:#fee2e2;color:#dc2626;}
.rec-tag.nuevo{background:#dcfce7;color:#16a34a;}
.rec-tag.video{background:#fef9c3;color:#ca8a04;}
.rec-views{font-size:.67rem;color:var(--ink5);display:flex;align-items:center;gap:3px;}

.scr-btns{display:flex;gap:5px;margin-left:auto;}
.scr-btn{
    width:27px;height:27px;border-radius:50%;
    border:1.5px solid var(--s4);background:var(--w);
    color:var(--ink4);cursor:pointer;font-size:12px;
    display:flex;align-items:center;justify-content:center;
    transition:all .17s;
}
.scr-btn:hover{background:var(--p6);border-color:var(--p6);color:#fff;box-shadow:var(--sh-p);}

.hcw-empty{
    text-align:center;padding:2.75rem 2rem;width:100%;
    background:var(--w);border:1.5px dashed var(--ink7);
    border-radius:var(--r20);
}
.hcw-empty i{font-size:2.25rem;color:var(--ink7);display:block;margin-bottom:.75rem;}
.hcw-empty h3{font-size:.9rem;font-weight:700;color:var(--ink3);}
.hcw-empty p{font-size:.78rem;color:var(--ink5);margin-top:.25rem;}

/* ═══════════════════════════════════════════════════
   RIGHT PANEL — Lista de documentos
═══════════════════════════════════════════════════ */
.rp-filters {
    display:flex;gap:5px;flex-wrap:wrap;margin-bottom:14px;
}
.rp-filter {
    display:inline-flex;align-items:center;gap:4px;
    padding:4px 11px;border-radius:var(--r999);
    font-size:.7rem;font-weight:600;cursor:pointer;
    border:1.5px solid var(--s4);background:var(--w);color:var(--ink4);
    text-decoration:none;transition:all .16s;
}
.rp-filter i{font-size:11px;}
.rp-filter:hover{border-color:var(--p5);color:var(--p6);background:#eef2ff;}
.rp-filter.on{
    background:linear-gradient(135deg,var(--p6),var(--v6));
    border-color:transparent;color:#fff;
}

.doc-list{display:flex;flex-direction:column;gap:0;}

.doc-item {
    display:flex;align-items:center;gap:11px;
    padding:10px 0;
    border-bottom:1px solid var(--s4);
    text-decoration:none;
    transition:background .12s;
}
.doc-item:last-child{border-bottom:none;}
.doc-item:hover .doc-title{color:var(--p6);}

.doc-type-ico {
    width:40px;height:40px;border-radius:11px;flex-shrink:0;
    display:flex;align-items:center;justify-content:center;
    font-size:.95rem;transition:transform .2s;
}
.doc-item:hover .doc-type-ico{transform:scale(1.1);}
.doc-type-ico.manual      {background:#dbeafe;color:#2563eb;}
.doc-type-ico.video       {background:#fee2e2;color:#dc2626;}
.doc-type-ico.tutorial    {background:#d1fae5;color:#059669;}
.doc-type-ico.faq         {background:#ffedd5;color:#ea580c;}
.doc-type-ico.configuracion{background:#cffafe;color:#0891b2;}

.doc-body{min-width:0;flex:1;}
.doc-title{
    font-size:.78rem;font-weight:700;color:var(--ink2);
    line-height:1.35;margin-bottom:3px;
    transition:color .15s;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.doc-meta{
    display:flex;align-items:center;gap:7px;
    font-size:.64rem;color:var(--ink5);
}
.doc-meta-pill {
    display:inline-flex;align-items:center;gap:3px;
    padding:1px 7px;border-radius:var(--r999);
    font-size:.6rem;font-weight:700;
}
.doc-meta-pill.manual      {background:#dbeafe;color:#1d4ed8;}
.doc-meta-pill.video       {background:#fee2e2;color:#dc2626;}
.doc-meta-pill.tutorial    {background:#dcfce7;color:#15803d;}
.doc-meta-pill.faq         {background:#ffedd5;color:#c2410c;}
.doc-meta-pill.configuracion{background:#cffafe;color:#155e75;}

.doc-arrow{
    font-size:13px;color:var(--ink7);flex-shrink:0;
    transition:transform .18s,color .18s;
}
.doc-item:hover .doc-arrow{transform:translateX(3px);color:var(--p6);}

/* Support card */
.support-card{
    background:linear-gradient(135deg,var(--p6) 0%,var(--v6) 100%);
    border-radius:var(--r16);padding:18px;
    position:relative;overflow:hidden;
    margin:18px 0;box-shadow:var(--sh-p);
}
.support-card::before{
    content:'';position:absolute;top:-35px;right:-35px;
    width:120px;height:120px;border-radius:50%;
    background:rgba(255,255,255,.09);
}
.support-card::after{
    content:'';position:absolute;bottom:-20px;left:-20px;
    width:80px;height:80px;border-radius:50%;
    background:rgba(255,255,255,.06);
}
.sc-z{position:relative;z-index:1;}
.support-card h3{font-size:.875rem;font-weight:900;color:#fff;margin-bottom:4px;}
.support-card p{font-size:.72rem;color:rgba(255,255,255,.7);line-height:1.55;margin-bottom:12px;}
.support-btn{
    display:inline-flex;align-items:center;gap:7px;
    background:#fff;color:var(--p7);
    padding:9px 16px;border-radius:var(--r10);
    font-size:.75rem;font-weight:800;text-decoration:none;
    box-shadow:0 2px 8px rgba(0,0,0,.15);transition:all .18s;
}
.support-btn:hover{transform:translateY(-2px);box-shadow:0 6px 18px rgba(0,0,0,.22);}
.support-illus{
    position:absolute;bottom:-4px;right:14px;
    font-size:3rem;opacity:.2;line-height:1;pointer-events:none;
}

.rp-empty{text-align:center;padding:2rem 1rem;}
.rp-empty i{font-size:2rem;color:var(--ink7);display:block;margin-bottom:.5rem;}
.rp-empty p{font-size:.76rem;color:var(--ink5);}

/* ═══════════════════════════════════════════════════
   FAB + MODAL
═══════════════════════════════════════════════════ */
.hcw-fab{
    position:fixed;bottom:1.75rem;right:1.75rem;z-index:600;
    width:54px;height:54px;border-radius:50%;
    background:linear-gradient(135deg,var(--p6),var(--v6));
    color:#fff;border:none;font-size:1.4rem;
    cursor:pointer;display:flex;align-items:center;justify-content:center;
    box-shadow:0 6px 24px rgba(79,70,229,.45),0 2px 6px rgba(79,70,229,.3);
    transition:transform .25s cubic-bezier(.34,1.56,.64,1),box-shadow .2s;
}
.hcw-fab:hover{transform:scale(1.14) rotate(90deg);box-shadow:0 10px 32px rgba(79,70,229,.55);}
.hcw-fab::before{
    content:'';position:absolute;inset:0;border-radius:50%;
    border:2px solid rgba(99,102,241,.4);
    animation:fab-ring 2s ease-out infinite;
}
@keyframes fab-ring{0%{transform:scale(1);opacity:.7;}100%{transform:scale(1.6);opacity:0;}}

.hcw-overlay{
    position:fixed;inset:0;background:rgba(15,23,42,.6);
    z-index:700;display:none;align-items:center;justify-content:center;
    backdrop-filter:blur(8px);
}
.hcw-overlay.on{display:flex;}
.hcw-modal{
    background:var(--w);border-radius:var(--r20);
    width:90%;max-width:520px;max-height:88vh;overflow-y:auto;
    box-shadow:0 24px 64px rgba(0,0,0,.28);
    animation:modal-pop .22s cubic-bezier(.34,1.56,.64,1);
}
@keyframes modal-pop{from{opacity:0;transform:scale(.9)}to{opacity:1;transform:scale(1)}}
.modal-head{
    padding:20px 24px;border-bottom:1px solid var(--s4);
    display:flex;align-items:center;justify-content:space-between;
}
.modal-head h3{font-size:1rem;font-weight:800;color:var(--ink);display:flex;align-items:center;gap:8px;}
.modal-close{
    width:32px;height:32px;border-radius:50%;
    border:none;background:var(--s3);color:var(--ink4);
    cursor:pointer;display:flex;align-items:center;justify-content:center;
    font-size:14px;transition:all .15s;
}
.modal-close:hover{background:#fee2e2;color:var(--r6);}
.modal-body{padding:22px 24px;}
.modal-foot{
    padding:14px 24px;border-top:1px solid var(--s4);
    display:flex;justify-content:flex-end;gap:9px;
}
.mbtn{padding:8px 18px;border-radius:var(--r10);font-size:.825rem;font-weight:700;cursor:pointer;border:none;font-family:inherit;transition:all .15s;}
.mbtn-sec{background:var(--s2);color:var(--ink4);border:1.5px solid var(--s4);}
.mbtn-sec:hover{background:var(--s3);}
.mbtn-pri{background:linear-gradient(135deg,var(--p6),var(--v6));color:#fff;box-shadow:var(--sh-p);}
.mbtn-pri:hover{opacity:.9;transform:translateY(-1px);}

/* ═══════════════════════════════════════════════════
   FOOTER
═══════════════════════════════════════════════════ */
.hcw-footer{
    background:var(--w);border-top:1px solid var(--s4);
    padding:11px 26px;
    display:flex;align-items:center;justify-content:space-between;
    font-size:.68rem;color:var(--ink5);
}

/* Ripple */
.ripple{
    position:absolute;border-radius:50%;
    background:rgba(99,102,241,.15);
    transform:scale(0);animation:ripple-anim .55s ease-out forwards;
    pointer-events:none;
}
@keyframes ripple-anim{to{transform:scale(1);opacity:0;}}

/* ═══════════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════════ */
@media(max-width:1200px){
    .cat-grid{grid-template-columns:repeat(4,1fr);}
}
@media(max-width:1100px){
    .hcw-body{grid-template-columns:1fr;}
    .hcw-right{position:static;max-height:none;border-top:1px solid var(--s4);}
    .hero-inner{grid-template-columns:1fr;}
    .hero-right{display:none;}
    .cat-grid{grid-template-columns:repeat(4,1fr);}
}
@media(max-width:820px){
    .hcw-stats{grid-template-columns:repeat(2,1fr);}
    .stat-cell:nth-child(2n){border-right:none;}
    .cat-grid{grid-template-columns:repeat(3,1fr);}
}
@media(max-width:520px){
    .hcw-stats{grid-template-columns:1fr;}
    .stat-cell{border-right:none!important;border-bottom:1px solid var(--s4);}
    .cat-grid{grid-template-columns:repeat(2,1fr);}
    .hero-left h1{font-size:1.875rem;}
    .hcw-hero{padding:2rem 1.25rem 2.5rem;}
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<div class="hcw">


<div class="hcw-hero">
    <div class="hero-grid"></div>
    <div class="hero-orb o1"></div>
    <div class="hero-orb o2"></div>
    <div class="hero-orb o3"></div>

    <a href="<?php echo e(route('dashboard')); ?>" class="hero-back">
        <i class="bi bi-arrow-left"></i> Volver al Sistema
    </a>

    <div class="hero-inner">
        <div class="hero-left">
            <div class="hero-eyebrow">
                <span class="eyebrow-dot"></span>
                Base de conocimiento actualizada
            </div>
            <h1>Centro de <em>Ayuda</em></h1>
            <p class="hero-desc">
                Encuentra manuales, tutoriales en video y guías paso a paso
                para cada módulo del sistema.
            </p>
            <div class="hero-search">
                <i class="bi bi-search"></i>
                <input type="text" id="heroSearch"
                       placeholder="¿Qué necesitas aprender hoy?"
                       value="<?php echo e($busqueda); ?>">
                <button class="hero-search-btn" onclick="hcSearch('heroSearch')">
                    <i class="bi bi-search"></i> Buscar
                </button>
            </div>
        </div>

        <div class="hero-right">
            <div class="hero-img-wrap">
                <img src="<?php echo e(asset('imagenes/DOCUMENTACION_GUIA/DOCUMENTACIONGUIA.png')); ?>"
                     alt="Documentación"
                     onerror="this.closest('.hero-img-wrap').style.display='none'">
            </div>
            <div class="hero-cta-box">
                <strong>¿Nuevo en el sistema?</strong>
                <small>Explora nuestras guías para comenzar.</small>
                <a href="#" class="hero-cta-link"
                   onclick="hcFilterCat('general');return false;">
                    <i class="bi bi-rocket-takeoff"></i> Comenzar Guía
                </a>
            </div>
        </div>
    </div>
</div>


<div class="hcw-stats">
    <div class="stat-cell sc-b" onclick="hcFilterType('manual')">
        <div class="stat-ico"><i class="bi bi-book"></i></div>
        <div class="stat-body">
            <div class="stat-lbl">Manuales Disponibles</div>
            <div class="stat-val"><?php echo e($totalManuales); ?></div>
            <div class="stat-sub">Documentación completa</div>
        </div>
        <i class="bi bi-arrow-right stat-arr"></i>
    </div>
    <div class="stat-cell sc-r" onclick="hcFilterType('video')">
        <div class="stat-ico"><i class="bi bi-play-circle"></i></div>
        <div class="stat-body">
            <div class="stat-lbl">Videos Tutoriales</div>
            <div class="stat-val"><?php echo e($totalVideos); ?></div>
            <div class="stat-sub">Aprende paso a paso</div>
        </div>
        <i class="bi bi-arrow-right stat-arr"></i>
    </div>
    <div class="stat-cell sc-p" onclick="hcFilterType('faq')">
        <div class="stat-ico"><i class="bi bi-question-circle"></i></div>
        <div class="stat-body">
            <div class="stat-lbl">Preguntas Frecuentes</div>
            <div class="stat-val"><?php echo e($totalFaqs ?? ($totalTutoriales ?? 0)); ?></div>
            <div class="stat-sub">Respuestas rápidas</div>
        </div>
        <i class="bi bi-arrow-right stat-arr"></i>
    </div>
    <div class="stat-cell sc-g">
        <div class="stat-ico"><i class="bi bi-headset"></i></div>
        <div class="stat-body">
            <div class="stat-lbl">Soporte Técnico</div>
            <div class="stat-val online">En línea</div>
            <div class="stat-sub">Tiempo real</div>
        </div>
        <i class="bi bi-arrow-right stat-arr"></i>
    </div>
    <div class="stat-cell sc-o">
        <div class="stat-ico"><i class="bi bi-download"></i></div>
        <div class="stat-body">
            <div class="stat-lbl">Recursos</div>
            <div class="stat-val"><?php echo e($totalDocumentos); ?></div>
            <div class="stat-sub">Plantillas y formatos</div>
        </div>
        <i class="bi bi-arrow-right stat-arr"></i>
    </div>
</div>


<div class="hcw-body">

    
    <div class="hcw-left">

        
        <div class="sh">
            <i class="bi bi-star-fill" style="color:#f59e0b;"></i>
            <h2>Explora por Categorías</h2>
        </div>

        
        <div class="hcw-tabs">
            <a class="hcw-tab <?php echo e((!$categoriaSeleccionada || $categoriaSeleccionada==='all') ? 'on' : ''); ?>"
               onclick="hcFilterCat('all')">
                <i class="bi bi-grid-3x3-gap"></i> Todas
            </a>
            <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="hcw-tab <?php echo e($categoriaSeleccionada === $key ? 'on' : ''); ?>"
               onclick="hcFilterCat('<?php echo e($key); ?>')">
                <?php switch($key):
                    case ('contratos'): ?><i class="bi bi-file-earmark-text"></i><?php break; ?>
                    <?php case ('tramites'): ?> <i class="bi bi-arrow-repeat"></i><?php break; ?>
                    <?php case ('actas'): ?>    <i class="bi bi-clipboard-check"></i><?php break; ?>
                    <?php case ('reportes'): ?> <i class="bi bi-graph-up"></i><?php break; ?>
                    <?php case ('usuarios'): ?> <i class="bi bi-people"></i><?php break; ?>
                    <?php case ('configuracion'): ?><i class="bi bi-gear"></i><?php break; ?>
                    <?php default: ?>          <i class="bi bi-folder"></i>
                <?php endswitch; ?>
                <?php echo e($label); ?>

            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="sh">
            <i class="bi bi-hand-thumbs-up-fill" style="color:var(--p6);"></i>
            <h2>Recursos Recomendados</h2>
            <div class="scr-btns">
                <button class="scr-btn" onclick="hcScroll(-1)">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="scr-btn" onclick="hcScroll(1)">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>
        </div>

        <div class="rec-scroll" id="hcRec">
            <?php $__empty_1 = true; $__currentLoopData = $documentacion; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="rec-card"
                 onclick="location.href='<?php echo e(route('documentacion.show', $doc)); ?>'">
                <div class="rec-thumb t-<?php echo e($doc->tipo); ?>">
                    <?php switch($doc->tipo):
                        case ('video'): ?>   <i class="bi bi-play-circle-fill"></i><?php break; ?>
                        <?php case ('manual'): ?>  <i class="bi bi-file-text-fill"></i><?php break; ?>
                        <?php case ('tutorial'): ?><i class="bi bi-journal-bookmark-fill"></i><?php break; ?>
                        <?php default: ?>         <i class="bi bi-question-circle-fill"></i>
                    <?php endswitch; ?>
                    <span class="rec-badge <?php echo e($doc->tipo); ?>">
                        <?php echo e($doc->tipo_label ?? $doc->tipo); ?>

                    </span>
                </div>
                <div class="rec-body">
                    <div class="rec-title"><?php echo e(Str::limit($doc->titulo, 42)); ?></div>
                    <div class="rec-foot">
                        <?php if($doc->tipo === 'video'): ?>
                            <span class="rec-tag video">VIDEO</span>
                        <?php elseif($doc->tipo === 'manual'): ?>
                            <span class="rec-tag pdf">PDF</span>
                        <?php else: ?>
                            <span class="rec-tag nuevo">NUEVO</span>
                        <?php endif; ?>
                        <span class="rec-views">
                            <i class="bi bi-eye"></i>
                            <?php echo e(number_format($doc->vistas)); ?>

                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="hcw-empty">
                <i class="bi bi-inbox"></i>
                <h3>Sin recursos disponibles</h3>
                <p>Prueba otros filtros o contacta al administrador</p>
            </div>
            <?php endif; ?>
        </div>

        <?php if($documentacion->hasPages()): ?>
        <div style="margin-top:20px;">
            <?php echo e($documentacion->appends(request()->query())->links()); ?>

        </div>
        <?php endif; ?>

    </div>

    
    <div class="hcw-right">

        <div class="sh" style="margin-bottom:10px;">
            <i class="bi bi-collection-fill" style="color:var(--p6);font-size:17px;"></i>
            <h2>Documentos</h2>
            <a href="<?php echo e(route('documentacion.index')); ?>" class="sh-link">
                Ver todos <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        
        <div class="rp-filters">
            <a class="rp-filter <?php echo e(!request('tipo') ? 'on' : ''); ?>"
               href="<?php echo e(route('documentacion.index', array_merge(request()->except('tipo','page'), []))); ?>">
                <i class="bi bi-grid"></i> Todos
            </a>
            <a class="rp-filter <?php echo e(request('tipo')==='manual' ? 'on' : ''); ?>"
               href="<?php echo e(route('documentacion.index', array_merge(request()->except('tipo','page'), ['tipo'=>'manual']))); ?>">
                <i class="bi bi-book"></i> Manuales
            </a>
            <a class="rp-filter <?php echo e(request('tipo')==='video' ? 'on' : ''); ?>"
               href="<?php echo e(route('documentacion.index', array_merge(request()->except('tipo','page'), ['tipo'=>'video']))); ?>">
                <i class="bi bi-play-circle"></i> Videos
            </a>
            <a class="rp-filter <?php echo e(request('tipo')==='tutorial' ? 'on' : ''); ?>"
               href="<?php echo e(route('documentacion.index', array_merge(request()->except('tipo','page'), ['tipo'=>'tutorial']))); ?>">
                <i class="bi bi-journal-bookmark"></i> Tutoriales
            </a>
            <a class="rp-filter <?php echo e(request('tipo')==='faq' ? 'on' : ''); ?>"
               href="<?php echo e(route('documentacion.index', array_merge(request()->except('tipo','page'), ['tipo'=>'faq']))); ?>">
                <i class="bi bi-question-circle"></i> FAQ
            </a>
        </div>

        
        <?php
            $docsPanel = \App\Models\Documentacion::activos()
                ->paraRol(auth()->user()->getRoleNames()->first() ?? 'user')
                ->when(request('tipo'), fn($q) => $q->where('tipo', request('tipo')))
                ->orderByDesc('vistas')
                ->limit(15)
                ->get();
        ?>

        <?php if($docsPanel->count() > 0): ?>
        <div class="doc-list">
            <?php $__currentLoopData = $docsPanel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="doc-item" href="<?php echo e(route('documentacion.show', $doc)); ?>">
                <div class="doc-type-ico <?php echo e($doc->tipo); ?>">
                    <?php switch($doc->tipo):
                        case ('video'): ?>   <i class="bi bi-play-circle-fill"></i><?php break; ?>
                        <?php case ('manual'): ?>  <i class="bi bi-file-text-fill"></i><?php break; ?>
                        <?php case ('tutorial'): ?><i class="bi bi-journal-bookmark-fill"></i><?php break; ?>
                        <?php case ('faq'): ?>     <i class="bi bi-question-circle-fill"></i><?php break; ?>
                        <?php default: ?>         <i class="bi bi-file-fill"></i>
                    <?php endswitch; ?>
                </div>
                <div class="doc-body">
                    <div class="doc-title"><?php echo e(Str::limit($doc->titulo, 44)); ?></div>
                    <div class="doc-meta">
                        <span class="doc-meta-pill <?php echo e($doc->tipo); ?>">
                            <?php echo e($doc->tipo_label ?? ucfirst($doc->tipo)); ?>

                        </span>
                        <span><?php echo e(ucfirst($doc->categoria)); ?></span>
                        <span style="margin-left:auto;display:flex;align-items:center;gap:3px;">
                            <i class="bi bi-eye" style="font-size:10px;"></i>
                            <?php echo e(number_format($doc->vistas)); ?>

                        </span>
                    </div>
                </div>
                <i class="bi bi-chevron-right doc-arrow"></i>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php else: ?>
        <div class="rp-empty">
            <i class="bi bi-inbox"></i>
            <p>No hay documentos disponibles con este filtro.</p>
        </div>
        <?php endif; ?>

        
        <div class="support-card">
            <div class="sc-z">
                <h3>¿No encuentras lo que buscas?</h3>
                <p>Nuestro equipo te ayudará lo antes posible.</p>
                <a href="mailto:soporte@gamea.gob.bo" class="support-btn">
                    <i class="bi bi-ticket-perforated"></i> Abrir Ticket
                </a>
            </div>
            <div class="support-illus">🎧</div>
        </div>

    </div>

</div>


<div class="hcw-footer">
    <span>© <?php echo e(date('Y')); ?> GAMEA El Alto &middot; Centro de Ayuda &middot; V 1.0.0 RB</span>
    <span>Hecho con <i class="bi bi-heart-fill" style="color:var(--r5);font-size:10px;"></i> para tu equipo</span>
</div>

</div>


<?php if(auth()->user()->hasRole('admin')): ?>
<button class="hcw-fab" onclick="openModal()" title="Nueva documentación">
    <i class="bi bi-plus-lg"></i>
</button>

<div class="hcw-overlay" id="hcModal">
    <div class="hcw-modal">
        <div class="modal-head">
            <h3>
                <i class="bi bi-plus-circle" style="color:var(--p6);"></i>
                Nueva Documentación
            </h3>
            <button class="modal-close" onclick="closeModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="modal-body">
            <p style="color:var(--ink5);font-size:.875rem;margin-bottom:16px;">
                Accede al panel de administración para crear nueva documentación.
            </p>
            <a href="<?php echo e(route('admin.documentacion.create')); ?>"
               class="mbtn mbtn-pri"
               style="display:inline-flex;align-items:center;gap:8px;">
                <i class="bi bi-plus-lg"></i> Ir a Crear Documentación
            </a>
        </div>
        <div class="modal-foot">
            <button class="mbtn mbtn-sec" onclick="closeModal()">Cerrar</button>
        </div>
    </div>
</div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script>
function hcSearch(id) {
    var q = (document.getElementById(id) || {}).value || '';
    var u = new URL(window.location);
    u.searchParams.set('busqueda', q.trim());
    window.location = u;
}
function hcFilterCat(c) {
    var u = new URL(window.location);
    c === 'all'
        ? u.searchParams.delete('categoria')
        : u.searchParams.set('categoria', c);
    u.searchParams.delete('tipo');
    window.location = u;
}
function hcFilterType(t) {
    var u = new URL(window.location);
    u.searchParams.set('tipo', t);
    u.searchParams.delete('categoria');
    window.location = u;
}
function hcScroll(d) {
    var el = document.getElementById('hcRec');
    if (el) el.scrollBy({ left: d * 185, behavior: 'smooth' });
}
function openModal() {
    var m = document.getElementById('hcModal');
    if (m) m.classList.add('on');
}
function closeModal() {
    var m = document.getElementById('hcModal');
    if (m) m.classList.remove('on');
}

document.addEventListener('DOMContentLoaded', function () {

    /* Enter para buscar */
    var inp = document.getElementById('heroSearch');
    if (inp) inp.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') hcSearch('heroSearch');
    });

    /* Cerrar modal con backdrop */
    var modal = document.getElementById('hcModal');
    if (modal) modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    /* Ripple en cat-cards */
    document.querySelectorAll('.cat-card').forEach(function (card) {
        card.addEventListener('click', function (e) {
            var r    = card.getBoundingClientRect();
            var size = Math.max(r.width, r.height) * 1.8;
            var rip  = document.createElement('span');
            rip.className  = 'ripple';
            rip.style.cssText =
                'width:'  + size + 'px;height:' + size + 'px;' +
                'left:'   + (e.clientX - r.left - size / 2) + 'px;' +
                'top:'    + (e.clientY - r.top  - size / 2) + 'px;';
            card.appendChild(rip);
            setTimeout(function () { rip.remove(); }, 560);
        });
    });

    /* Auto-dismiss alerts */
    document.querySelectorAll('.alert').forEach(function (a) {
        setTimeout(function () {
            a.style.transition = 'opacity .3s';
            a.style.opacity    = '0';
            setTimeout(function () { a.remove(); }, 300);
        }, 4500);
    });

    /* Contador animado en stats */
    var nums = document.querySelectorAll('.stat-val:not(.online)');
    var obs  = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;
            var el     = entry.target;
            var target = parseInt(el.textContent) || 0;
            if (target === 0) return;
            var start = 0, step = 800 / 60;
            var timer = setInterval(function () {
                start += target / 60;
                el.textContent = Math.min(Math.round(start), target);
                if (start >= target) {
                    el.textContent = target;
                    clearInterval(timer);
                }
            }, step);
            obs.unobserve(el);
        });
    }, { threshold: .5 });
    nums.forEach(function (el) { obs.observe(el); });
});

window.openModal    = openModal;
window.closeModal   = closeModal;
window.hcSearch     = hcSearch;
window.hcFilterCat  = hcFilterCat;
window.hcFilterType = hcFilterType;
window.hcScroll     = hcScroll;
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/documentacion/index.blade.php ENDPATH**/ ?>