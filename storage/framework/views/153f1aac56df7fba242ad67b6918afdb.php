<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sistema de Actas - EL ALTO'); ?></title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('imagenes/logo.png')); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --sb-w:      285px;
            --speed:     0.32s;
            --ease:      cubic-bezier(0.4, 0, 0.2, 1);
            --ink-950:   #04091a;
            --ink-900:   #060f24;
            --ink-800:   #0d1f4e;
            --blue-600:  #1d4ed8;
            --blue-500:  #2563eb;
            --blue-400:  #3b82f6;
            --gold:      #f59e0b;
            --gold-lt:   #fbbf24;
            --bg-page:   #f0f5fb;
            --surface:   #ffffff;
            --border:    #e2e8f0;
            --muted:     #64748b;
            --text:      #1e293b;
            --contracts-color:  #2563eb;
            --contracts-glow:   rgba(37,99,235,0.35);
            --tramites-color:   #7c3aed;
            --tramites-glow:    rgba(124,58,237,0.35);
            --reports-color:    #10b981;
            --reports-glow:     rgba(16,185,129,0.35);
            --users-color:      #f59e0b;
            --users-glow:       rgba(245,158,11,0.35);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg-page);
            color: var(--text);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sb-w);
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            background: var(--ink-900);
            box-shadow: 6px 0 40px rgba(0,0,0,0.6);
            transition: transform var(--speed) var(--ease);
        }

        .sidebar::-webkit-scrollbar { width: 3px; }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.12);
            border-radius: 4px;
        }

        .sb-photo-zone {
            position: relative;
            width: 100%;
            flex-shrink: 0;
            overflow: hidden;
        }

        .sb-bg-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            transform: scale(1.06);
            transition: transform 10s ease;
            z-index: 0;
        }

        .sidebar:hover .sb-bg-img { transform: scale(1.0); }

        .sb-bg-wash {
            position: absolute;
            inset: 0;
            background: linear-gradient(175deg, rgba(4,9,26,0.42) 0%, rgba(13,31,78,0.58) 35%, rgba(6,15,36,0.82) 70%, rgba(4,9,26,0.97) 100%);
            z-index: 1;
        }

        .sb-bg-glow {
            position: absolute;
            top: -20px; right: -30px;
            width: 180px; height: 180px;
            background: radial-gradient(circle, rgba(251,191,36,0.14) 0%, transparent 65%);
            z-index: 2;
            pointer-events: none;
        }

        .sb-photo-inner {
            position: relative;
            z-index: 3;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            padding: 18px 18px 22px;
        }

        .sb-top-bar {
            display: flex;
            align-items: center;
            gap: 11px;
            width: 100%;
        }

        .sb-escudo {
            width: 50px; height: 50px;
            border-radius: 10px;
            overflow: hidden; flex-shrink: 0;
            border: 2px solid rgba(255,255,255,0.25);
            box-shadow: 0 4px 18px rgba(0,0,0,0.55), 0 0 0 1px rgba(251,191,36,0.28);
            background: white;
        }

        .sb-escudo img { width: 100%; height: 100%; object-fit: contain; }

        .sb-escudo-icon {
            width: 100%; height: 100%;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, var(--gold-lt), var(--gold));
            font-size: 1.5rem; color: white;
        }

        .sb-inst-text { display: flex; flex-direction: column; }

        .sb-city {
            font-size: 1.6rem; font-weight: 900;
            letter-spacing: 1.5px; line-height: 1;
            text-transform: uppercase;
            background: linear-gradient(90deg, #ffffff 0%, #fde68a 50%, var(--gold-lt) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 2px 10px rgba(0,0,0,0.75));
        }

        .sb-gam {
            font-size: 0.58rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.9px;
            color: rgba(255,255,255,0.6); margin-top: 2px;
        }

        .sb-ornament {
            display: flex; align-items: center; gap: 8px;
            width: 100%; margin: 14px 0 12px;
        }

        .sb-orn-line {
            flex: 1; height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(251,191,36,0.5) 100%);
        }

        .sb-orn-line.r {
            background: linear-gradient(90deg, rgba(251,191,36,0.5) 0%, transparent 100%);
        }

        .sb-orn-diamond {
            width: 7px; height: 7px;
            background: var(--gold-lt); transform: rotate(45deg);
            box-shadow: 0 0 10px rgba(251,191,36,0.9);
            flex-shrink: 0;
        }

        .sb-sys-title {
            font-size: 1.1rem; font-weight: 900;
            letter-spacing: 2.5px; text-transform: uppercase;
            color: white; text-align: center;
            text-shadow: 0 2px 14px rgba(0,0,0,0.9), 0 0 30px rgba(37,99,235,0.4);
            line-height: 1.2;
        }

        .sb-sys-sub {
            font-size: 0.65rem; font-weight: 500;
            color: rgba(255,255,255,0.5);
            letter-spacing: 0.4px; margin-top: 3px; text-align: center;
        }

        .sb-avatar-wrap {
            position: relative;
            margin-top: 20px; margin-bottom: 4px;
        }

        .sb-ring {
            position: relative;
            width: 108px; height: 108px;
            cursor: pointer;
        }

        .sb-ring::before {
            content: '';
            position: absolute; inset: -4px;
            border-radius: 50%;
            background: conic-gradient(var(--gold-lt) 0deg, var(--gold) 75deg, var(--blue-400) 175deg, transparent 260deg, var(--gold-lt) 360deg);
            animation: ring-spin 4.5s linear infinite;
            z-index: 0;
        }

        .sb-ring::after {
            content: '';
            position: absolute; inset: 2px;
            border-radius: 50%;
            background: rgba(6,15,36,0.5);
            z-index: 1;
        }

        @keyframes ring-spin { to { transform: rotate(360deg); } }

        .sb-ring-img {
            position: absolute; inset: 4px;
            width: calc(100% - 8px); height: calc(100% - 8px);
            border-radius: 50%;
            object-fit: cover; object-position: top center;
            z-index: 2; transition: filter 0.3s ease;
        }

        .sb-ring-cam {
            position: absolute; inset: 4px;
            width: calc(100% - 8px); height: calc(100% - 8px);
            border-radius: 50%;
            background: rgba(6,15,36,0.72);
            display: flex; align-items: center; justify-content: center;
            z-index: 3; opacity: 0; transition: opacity 0.25s ease;
        }

        .sb-ring:hover .sb-ring-cam { opacity: 1; }
        .sb-ring:hover .sb-ring-img { filter: brightness(0.45); }
        .sb-ring-cam i { font-size: 1.7rem; color: var(--gold-lt); }

        .sb-online {
            position: absolute; bottom: 5px; right: 2px;
            width: 15px; height: 15px;
            background: #22c55e;
            border: 2.5px solid rgba(4,9,26,0.85);
            border-radius: 50%; z-index: 4;
            animation: online-pulse 2.5s ease infinite;
        }

        @keyframes online-pulse {
            0%,100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.22); opacity: 0.72; }
        }

        .sb-uname {
            font-size: 1.05rem; font-weight: 800; color: white;
            text-align: center;
            text-shadow: 0 2px 12px rgba(0,0,0,0.85);
            margin-top: 10px; letter-spacing: 0.2px;
        }

        .sb-urole {
            display: flex; align-items: center; gap: 7px; margin-top: 5px;
        }

        .sb-role-txt { font-size: 0.77rem; color: rgba(255,255,255,0.6); }

        .sb-role-chip {
            background: rgba(245,158,11,0.22); color: var(--gold-lt);
            border: 1px solid rgba(245,158,11,0.4);
            border-radius: 20px; padding: 2px 10px;
            font-size: 0.65rem; font-weight: 800; letter-spacing: 0.4px;
        }

        .sb-account-btn {
            display: flex; align-items: center; gap: 7px;
            margin-top: 12px; padding: 7px 18px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 22px; color: rgba(255,255,255,0.82);
            font-size: 0.78rem; font-weight: 600;
            cursor: pointer; transition: all 0.22s ease;
            backdrop-filter: blur(6px);
        }

        .sb-account-btn:hover {
            background: rgba(255,255,255,0.18);
            border-color: rgba(255,255,255,0.35); color: white;
        }

        .sb-account-btn i { font-size: 0.82rem; transition: transform 0.3s ease; }
        .sb-account-btn.open i { transform: rotate(180deg); }

        .sb-udd {
            overflow: hidden; max-height: 0; width: 100%;
            transition: max-height 0.35s var(--ease);
        }

        .sb-udd.open { max-height: 220px; }

        .sb-udd-inner {
            padding: 8px 16px 4px;
            display: flex; flex-direction: column; gap: 1px;
        }

        .sb-dd-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 9px;
            color: rgba(255,255,255,0.7); text-decoration: none;
            font-size: 0.84rem; font-weight: 500;
            transition: background 0.2s, color 0.2s;
            cursor: pointer; border: none; background: none;
            width: 100%; text-align: left;
        }

        .sb-dd-link:hover { background: rgba(255,255,255,0.08); color: white; }
        .sb-dd-link i { font-size: 1rem; width: 18px; text-align: center; }
        .sb-dd-link.danger { color: #fca5a5; }
        .sb-dd-link.danger:hover { background: rgba(239,68,68,0.15); color: #fecaca; }

        .sb-label {
            padding: 16px 18px 5px;
            font-size: 0.6rem; font-weight: 800;
            letter-spacing: 1.8px; text-transform: uppercase;
            color: rgba(255,255,255,0.28);
            flex-shrink: 0;
            display: flex; align-items: center; gap: 8px;
        }

        .sb-label::after {
            content: ''; flex: 1; height: 1px;
            background: rgba(255,255,255,0.08);
        }

        .sb-nav {
            list-style: none;
            padding: 2px 10px;
            margin: 0; flex-shrink: 0;
        }

        .sb-nav li { margin-bottom: 2px; }

        .sb-nav a {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 11px;
            color: rgba(255,255,255,0.68); text-decoration: none;
            font-size: 0.88rem; font-weight: 500;
            transition: background var(--speed) var(--ease), color var(--speed) var(--ease), transform 0.18s ease;
            position: relative;
        }

        .sb-nav a:hover {
            background: rgba(255,255,255,0.07);
            color: white; transform: translateX(3px);
        }

        .sb-nav a.active {
            background: var(--blue-500); color: white;
            font-weight: 700;
            box-shadow: 0 4px 18px rgba(37,99,235,0.42);
        }

        .sb-nav a.active:hover { transform: none; }

        .sb-nav i { font-size: 1.1rem; width: 22px; text-align: center; flex-shrink: 0; }
        .sb-nav span { flex: 1; }

        .sb-badge {
            background: #ef4444; color: white;
            font-size: 0.64rem; font-weight: 800;
            padding: 2px 8px; border-radius: 20px;
            box-shadow: 0 2px 8px rgba(239,68,68,0.5);
        }

        .sb-module {
            margin: 4px 10px 8px;
            flex-shrink: 0;
        }

        .sb-module-header {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 14px;
            border-radius: 13px;
            cursor: pointer;
            transition: all 0.25s var(--ease);
            border: 1.5px solid transparent;
            position: relative;
            overflow: hidden;
            user-select: none;
        }

        .sb-module-header::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.25s ease;
        }

        .sb-module.mod-contracts .sb-module-header {
            background: rgba(37,99,235,0.12);
            border-color: rgba(37,99,235,0.28);
        }

        .sb-module.mod-contracts .sb-module-header:hover,
        .sb-module.mod-contracts .sb-module-header.open {
            background: rgba(37,99,235,0.20);
            border-color: rgba(59,130,246,0.50);
            box-shadow: 0 4px 20px rgba(37,99,235,0.25);
        }

        .sb-module.mod-contracts .sb-module-header.has-active {
            background: rgba(37,99,235,0.22);
            border-color: rgba(59,130,246,0.55);
            box-shadow: 0 4px 22px rgba(37,99,235,0.32);
        }

        .sb-module.mod-tramites .sb-module-header {
            background: rgba(124,58,237,0.12);
            border-color: rgba(124,58,237,0.28);
        }

        .sb-module.mod-tramites .sb-module-header:hover,
        .sb-module.mod-tramites .sb-module-header.open {
            background: rgba(124,58,237,0.20);
            border-color: rgba(139,92,246,0.50);
            box-shadow: 0 4px 20px rgba(124,58,237,0.25);
        }

        .sb-module.mod-tramites .sb-module-header.has-active {
            background: rgba(124,58,237,0.22);
            border-color: rgba(139,92,246,0.55);
            box-shadow: 0 4px 22px rgba(124,58,237,0.32);
        }

        .sb-module.mod-reports .sb-module-header {
            background: rgba(16,185,129,0.12);
            border-color: rgba(16,185,129,0.28);
        }

        .sb-module.mod-reports .sb-module-header:hover,
        .sb-module.mod-reports .sb-module-header.open {
            background: rgba(16,185,129,0.20);
            border-color: rgba(52,211,153,0.50);
            box-shadow: 0 4px 20px rgba(16,185,129,0.25);
        }

        .sb-module.mod-reports .sb-module-header.has-active {
            background: rgba(16,185,129,0.22);
            border-color: rgba(52,211,153,0.55);
            box-shadow: 0 4px 22px rgba(16,185,129,0.32);
        }

        .sb-module-icon {
            width: 40px; height: 40px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: white; flex-shrink: 0;
            transition: all 0.25s ease;
        }

        .mod-contracts .sb-module-icon {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            box-shadow: 0 4px 14px rgba(37,99,235,0.45);
        }

        .mod-tramites .sb-module-icon {
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            box-shadow: 0 4px 14px rgba(124,58,237,0.45);
        }

        .mod-reports .sb-module-icon {
            background: linear-gradient(135deg, #34d399, #10b981);
            box-shadow: 0 4px 14px rgba(16,185,129,0.45);
        }

        .sb-module-header:hover .sb-module-icon,
        .sb-module-header.open .sb-module-icon {
            transform: scale(1.08) rotate(-4deg);
        }

        .sb-module-texts { flex: 1; min-width: 0; }

        .sb-module-name {
            font-size: 0.88rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: white; line-height: 1.2;
        }

        .sb-module-desc {
            font-size: 0.65rem; color: rgba(255,255,255,0.48);
            font-weight: 500; margin-top: 2px;
        }

        .sb-module-right {
            display: flex; align-items: center; gap: 7px; flex-shrink: 0;
        }

        .sb-module-count {
            display: none;
            width: 20px; height: 20px;
            border-radius: 50%;
            font-size: 0.65rem; font-weight: 800;
            align-items: center; justify-content: center;
        }

        .mod-contracts .sb-module-count {
            background: rgba(59,130,246,0.35); color: #93c5fd;
        }

        .mod-tramites .sb-module-count {
            background: rgba(139,92,246,0.35); color: #c4b5fd;
        }

        .mod-reports .sb-module-count {
            background: rgba(52,211,153,0.35); color: #6ee7b7;
        }

        .sb-module-header.has-active .sb-module-count { display: flex; }

        .sb-module-arrow {
            font-size: 0.78rem;
            color: rgba(255,255,255,0.45);
            transition: transform 0.32s var(--ease), color 0.2s;
        }

        .sb-module-header.open .sb-module-arrow {
            transform: rotate(180deg);
            color: rgba(255,255,255,0.75);
        }

        .sb-module-panel {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.38s var(--ease);
            margin-top: 4px;
        }

        .sb-module-panel.open {
            max-height: 500px;
        }

        .sb-module-panel-inner {
            padding: 4px 0 6px;
            display: flex; flex-direction: column; gap: 2px;
        }

        .sb-module-item {
            display: flex; align-items: center; gap: 11px;
            padding: 10px 12px 10px 16px;
            border-radius: 10px;
            color: rgba(255,255,255,0.60);
            text-decoration: none;
            font-size: 0.85rem; font-weight: 500;
            transition: all 0.22s var(--ease);
            border-left: 3px solid transparent;
            position: relative;
        }

        .sb-module-item:hover {
            color: white;
            transform: translateX(4px);
        }

        .mod-contracts .sb-module-item:hover {
            background: rgba(37,99,235,0.14);
            border-left-color: var(--blue-400);
        }

        .mod-tramites .sb-module-item:hover {
            background: rgba(124,58,237,0.14);
            border-left-color: #a78bfa;
        }

        .mod-reports .sb-module-item:hover {
            background: rgba(16,185,129,0.14);
            border-left-color: #34d399;
        }

        .sb-module-item.active {
            color: white; font-weight: 700;
            transform: translateX(4px);
        }

        .mod-contracts .sb-module-item.active {
            background: rgba(37,99,235,0.22);
            border-left-color: var(--blue-400);
            box-shadow: inset 0 0 0 1px rgba(59,130,246,0.22);
        }

        .mod-tramites .sb-module-item.active {
            background: rgba(124,58,237,0.22);
            border-left-color: #a78bfa;
            box-shadow: inset 0 0 0 1px rgba(139,92,246,0.22);
        }

        .mod-reports .sb-module-item.active {
            background: rgba(16,185,129,0.22);
            border-left-color: #34d399;
            box-shadow: inset 0 0 0 1px rgba(52,211,153,0.22);
        }

        .sb-module-item-icon {
            width: 32px; height: 32px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.95rem; flex-shrink: 0;
            transition: all 0.22s ease;
        }

        .mod-contracts .sb-module-item-icon {
            background: rgba(59,130,246,0.15); color: #93c5fd;
        }

        .mod-contracts .sb-module-item:hover .sb-module-item-icon,
        .mod-contracts .sb-module-item.active .sb-module-item-icon {
            background: rgba(59,130,246,0.30); color: white;
        }

        .mod-tramites .sb-module-item-icon {
            background: rgba(139,92,246,0.15); color: #c4b5fd;
        }

        .mod-tramites .sb-module-item:hover .sb-module-item-icon,
        .mod-tramites .sb-module-item.active .sb-module-item-icon {
            background: rgba(139,92,246,0.30); color: white;
        }

        .mod-reports .sb-module-item-icon {
            background: rgba(52,211,153,0.15); color: #6ee7b7;
        }

        .mod-reports .sb-module-item:hover .sb-module-item-icon,
        .mod-reports .sb-module-item.active .sb-module-item-icon {
            background: rgba(52,211,153,0.30); color: white;
        }

        .sb-module-item-text { flex: 1; }

        .sb-module-item-name {
            display: block; font-size: 0.85rem;
            font-weight: inherit; line-height: 1.3;
        }

        .sb-module-item-sub {
            display: block; font-size: 0.68rem;
            color: rgba(255,255,255,0.35); margin-top: 1px;
            font-weight: 400;
        }

        .sb-module-item-badge {
            background: #ef4444; color: white;
            font-size: 0.62rem; font-weight: 800;
            padding: 2px 7px; border-radius: 12px;
            box-shadow: 0 2px 8px rgba(239,68,68,0.45);
            flex-shrink: 0;
        }

        .sb-module-item-arrow {
            font-size: 0.72rem; color: rgba(255,255,255,0.35);
            opacity: 0; transition: opacity 0.2s;
            flex-shrink: 0;
        }

        .sb-module-item:hover .sb-module-item-arrow,
        .sb-module-item.active .sb-module-item-arrow { opacity: 1; }

        .sb-nav-dropdown-toggle {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 14px; border-radius: 11px;
            color: rgba(255,255,255,0.68); text-decoration: none;
            font-size: 0.88rem; font-weight: 500;
            transition: background var(--speed) var(--ease), color var(--speed) var(--ease);
            position: relative; cursor: pointer;
        }

        .sb-nav-dropdown-toggle:hover {
            background: rgba(255,255,255,0.07); color: white;
        }

        .sb-nav-dropdown-toggle.active {
            background: var(--blue-500); color: white;
            font-weight: 700;
            box-shadow: 0 4px 18px rgba(37,99,235,0.42);
        }

        .sb-dropdown-arrow {
            margin-left: auto; font-size: 0.75rem;
            transition: transform 0.3s var(--ease);
        }

        .sb-nav-dropdown-toggle.open .sb-dropdown-arrow {
            transform: rotate(180deg);
        }

        .sb-submenu {
            list-style: none; padding: 0; margin: 0;
            max-height: 0; overflow: hidden;
            transition: max-height 0.35s var(--ease);
            background: rgba(0,0,0,0.15);
            border-radius: 8px; margin-top: 4px;
        }

        .sb-submenu.open { max-height: 500px; }

        .sb-submenu a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px 9px 42px;
            color: rgba(255,255,255,0.58); text-decoration: none;
            font-size: 0.82rem; font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            margin: 2px 8px; border-radius: 6px;
        }

        .sb-submenu a:hover {
            background: rgba(255,255,255,0.08); color: white;
            border-left-color: var(--blue-400); transform: translateX(3px);
        }

        .sb-submenu a.active {
            background: rgba(37,99,235,0.2); color: white;
            border-left-color: var(--blue-500); font-weight: 600;
        }

        .sb-submenu a i { font-size: 0.95rem; width: 18px; text-align: center; flex-shrink: 0; }

        .sb-help {
            margin: 14px 12px 4px; padding: 14px 15px;
            background: rgba(59,130,246,0.13);
            border: 1px solid rgba(96,165,250,0.22);
            border-radius: 13px;
            display: flex; align-items: center; gap: 12px;
            flex-shrink: 0; cursor: pointer; transition: background 0.2s;
        }

        .sb-help:hover { background: rgba(59,130,246,0.22); }

        .sb-help-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, #38bdf8, var(--blue-500));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.05rem; color: white;
            box-shadow: 0 4px 12px rgba(37,99,235,0.4); flex-shrink: 0;
        }

        .sb-help-text { flex: 1; }
        .sb-help-title { font-size: 0.82rem; font-weight: 700; color: white; }
        .sb-help-sub { font-size: 0.68rem; color: rgba(255,255,255,0.52); }

        .sb-help-arr {
            width: 28px; height: 28px;
            background: rgba(255,255,255,0.1); border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: rgba(255,255,255,0.6); font-size: 0.85rem; flex-shrink: 0;
        }

        .sb-logout-wrap { padding: 10px 12px 0; flex-shrink: 0; }

        .sb-logout {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px;
            background: rgba(239,68,68,0.12);
            border: 1px solid rgba(239,68,68,0.24);
            border-radius: 11px; color: #fca5a5;
            font-size: 0.88rem; font-weight: 600;
            text-decoration: none; cursor: pointer; width: 100%;
            transition: all 0.22s ease;
        }

        .sb-logout:hover {
            background: rgba(239,68,68,0.22);
            border-color: rgba(239,68,68,0.4);
            color: #fecaca; transform: translateX(3px);
        }

        .sb-footer-photo {
            position: relative; width: 100%; height: 130px;
            flex-shrink: 0; margin-top: auto; overflow: hidden;
        }

        .sb-footer-img {
            position: absolute; inset: 0;
            width: 100%; height: 100%;
            object-fit: cover; object-position: center 45%;
        }

        .sb-footer-wash {
            position: absolute; inset: 0;
            background: linear-gradient(180deg, rgba(6,15,36,0.96) 0%, rgba(6,15,36,0.48) 55%, rgba(6,15,36,0.72) 100%);
            z-index: 1;
        }

        .sb-footer-txt {
            position: absolute; bottom: 13px; left: 0; right: 0;
            z-index: 2; text-align: center;
        }

        .sb-footer-copy { font-size: 0.68rem; color: rgba(255,255,255,0.42); }

        .sb-footer-ver {
            display: inline-flex; align-items: center; gap: 5px;
            margin-top: 4px; font-size: 0.61rem;
            color: rgba(255,255,255,0.3); font-weight: 600;
        }

        .sb-ver-dot {
            width: 5px; height: 5px;
            background: #22c55e; border-radius: 50%;
            animation: online-pulse 2.5s ease infinite;
        }

        .av-backdrop {
            position: fixed; inset: 0;
            background: rgba(4,9,26,0.78);
            z-index: 9000;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none;
            transition: opacity 0.28s ease; backdrop-filter: blur(8px);
        }

        .av-backdrop.show { opacity: 1; pointer-events: all; }

        .av-modal {
            background: var(--surface); border-radius: 20px;
            padding: 30px; width: 420px; max-width: 92vw;
            box-shadow: 0 24px 80px rgba(0,0,0,0.45);
            transform: scale(0.9) translateY(20px);
            transition: transform 0.28s var(--ease);
        }

        .av-backdrop.show .av-modal { transform: scale(1) translateY(0); }

        .av-head {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 22px;
        }

        .av-title {
            font-size: 1.05rem; font-weight: 800; color: var(--text);
            display: flex; align-items: center; gap: 8px;
        }

        .av-title i { color: var(--blue-500); font-size: 1.1rem; }

        .av-close {
            width: 34px; height: 34px; border-radius: 9px;
            border: 2px solid var(--border); background: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--muted); font-size: 1rem;
            transition: all 0.2s;
        }

        .av-close:hover { background: #f8fafc; color: var(--text); }

        .av-preview-box { display: flex; justify-content: center; margin-bottom: 22px; }

        .av-preview {
            width: 110px; height: 110px; border-radius: 50%;
            object-fit: cover; object-position: top;
            border: 4px solid var(--blue-500);
            box-shadow: 0 8px 28px rgba(37,99,235,0.25);
        }

        .av-section {
            font-size: 0.72rem; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 10px;
        }

        .av-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin-bottom: 18px; }

        .av-opt {
            aspect-ratio: 1; border-radius: 11px; overflow: hidden;
            border: 2.5px solid transparent; cursor: pointer; transition: all 0.2s;
        }

        .av-opt img { width: 100%; height: 100%; object-fit: cover; object-position: top; }

        .av-opt:hover {
            border-color: var(--blue-400); transform: scale(1.06);
            box-shadow: 0 4px 16px rgba(37,99,235,0.2);
        }

        .av-opt.sel { border-color: var(--blue-500); box-shadow: 0 4px 18px rgba(37,99,235,0.35); }

        .av-upload {
            border: 2px dashed var(--border); border-radius: 11px;
            padding: 15px; text-align: center; cursor: pointer;
            transition: all 0.2s; margin-bottom: 18px;
        }

        .av-upload:hover { border-color: var(--blue-400); background: #f0f7ff; }
        .av-upload i { font-size: 1.7rem; color: var(--blue-400); display: block; margin-bottom: 5px; }
        .av-upload-t { font-size: 0.83rem; font-weight: 600; color: var(--text); }
        .av-upload-s { font-size: 0.72rem; color: var(--muted); margin-top: 1px; }

        #avFileInput { display: none; }

        .av-btns { display: flex; gap: 10px; }

        .av-btn-cancel {
            flex: 1; padding: 11px; border: 2px solid var(--border);
            border-radius: 10px; background: none; color: var(--muted);
            font-size: 0.88rem; font-weight: 600; cursor: pointer; transition: all 0.2s;
        }

        .av-btn-cancel:hover { background: #f8fafc; color: var(--text); }

        .av-btn-save {
            flex: 2; padding: 11px;
            background: linear-gradient(135deg, var(--blue-500), var(--blue-600));
            border: none; border-radius: 10px; color: white;
            font-size: 0.88rem; font-weight: 700; cursor: pointer; transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37,99,235,0.35);
        }

        .av-btn-save:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,0.45); }

        .sb-toast {
            position: fixed; bottom: 26px; right: 26px; z-index: 9999;
            background: var(--text); color: white;
            padding: 13px 20px; border-radius: 12px;
            font-size: 0.88rem; font-weight: 600;
            display: flex; align-items: center; gap: 10px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.28);
            transform: translateY(80px); opacity: 0;
            transition: all 0.3s var(--ease); pointer-events: none;
        }

        .sb-toast.show { transform: translateY(0); opacity: 1; }
        .sb-toast i { font-size: 1.1rem; }
        .sb-toast.success i { color: #22c55e; }
        .sb-toast.error i { color: #ef4444; }

        .main-wrapper {
            margin-left: var(--sb-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
            transition: margin-left var(--speed) var(--ease);
        }

        .top-navbar {
            background: var(--surface);
            padding: 12px 28px;
            box-shadow: 0 1px 12px rgba(0,0,0,0.06);
            position: sticky; top: 0; z-index: 100;
            display: flex; align-items: center;
            justify-content: space-between; gap: 16px;
            flex-shrink: 0;
        }

        .sb-toggler {
            background: var(--surface); border: 2px solid var(--border);
            width: 42px; height: 42px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--ink-800); font-size: 1.2rem;
            transition: all 0.2s; flex-shrink: 0;
        }

        .sb-toggler:hover { background: var(--bg-page); border-color: #cbd5e1; }

        .search-wrap { flex: 1; max-width: 520px; position: relative; }

        .search-wrap input {
            width: 100%; padding: 10px 18px 10px 40px;
            border: 2px solid var(--border); border-radius: 10px;
            font-size: 0.88rem; background: var(--bg-page);
            color: var(--text); font-family: 'Inter', sans-serif;
            transition: all 0.22s;
        }

        .search-wrap input:focus {
            outline: none; border-color: var(--blue-500);
            background: var(--surface);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .search-wrap .si {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; font-size: 0.95rem;
        }

        .top-actions { display: flex; align-items: center; gap: 10px; }

        .top-btn {
            width: 42px; height: 42px; border-radius: 10px;
            border: 2px solid var(--border); background: var(--surface);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--muted); font-size: 1rem;
            position: relative; transition: all 0.2s;
        }

        .top-btn:hover { background: var(--bg-page); color: var(--ink-800); }

        .notif-dot {
            position: absolute; top: -3px; right: -3px;
            background: #ef4444; color: white;
            font-size: 0.62rem; font-weight: 800;
            padding: 1px 5px; border-radius: 10px;
            border: 2px solid white;
        }

        .tb-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            object-fit: cover; object-position: top;
            border: 2px solid var(--blue-400);
            cursor: pointer; transition: all 0.2s;
        }

        .tb-avatar:hover { border-color: var(--blue-600); transform: scale(1.06); }

        .topbar-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            min-width: 320px;
            max-width: 90vw;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.25s var(--ease);
        }

        .topbar-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .dropdown-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--text);
        }

        .dropdown-badge {
            background: var(--blue-500);
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
        }

        .dropdown-list {
            max-height: 400px;
            overflow-y: auto;
            padding: 8px;
        }

        .dropdown-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
            color: inherit;
        }

        .dropdown-item:hover {
            background: var(--bg-page);
        }

        .dropdown-item-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--blue-500);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .dropdown-item-content {
            flex: 1;
            min-width: 0;
        }

        .dropdown-item-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 2px;
        }

        .dropdown-item-text {
            font-size: 0.78rem;
            color: var(--muted);
            line-height: 1.4;
        }

        .dropdown-item-time {
            font-size: 0.7rem;
            color: var(--muted);
            margin-top: 4px;
        }

        .dropdown-empty {
            text-align: center;
            padding: 30px 20px;
            color: var(--muted);
        }

        .dropdown-empty i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            opacity: 0.4;
        }

        .user-dropdown {
            min-width: 280px;
        }

        .user-dropdown-header {
            padding: 18px;
            background: linear-gradient(135deg, var(--blue-500), var(--blue-600));
            color: white;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .user-dropdown-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid rgba(255,255,255,0.3);
        }

        .user-dropdown-info {
            flex: 1;
        }

        .user-dropdown-name {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .user-dropdown-role {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .user-dropdown-menu {
            padding: 8px;
        }

        .user-dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
        }

        .user-dropdown-item:hover {
            background: var(--bg-page);
        }

        .user-dropdown-item i {
            font-size: 1.1rem;
            width: 20px;
            color: var(--blue-500);
        }

        .user-dropdown-item.danger {
            color: #ef4444;
        }

        .user-dropdown-item.danger i {
            color: #ef4444;
        }

        .user-dropdown-item.danger:hover {
            background: rgba(239,68,68,0.1);
        }

        .dropdown-divider {
            height: 1px;
            background: var(--border);
            margin: 6px 8px;
        }

        .content-area { padding: 28px 30px; flex: 1; }

        .loading-overlay {
            position: fixed; inset: 0;
            background: rgba(255,255,255,0.88);
            display: none; align-items: center; justify-content: center;
            z-index: 9999; backdrop-filter: blur(4px);
        }

        .loading-overlay.show { display: flex; }

        .spinner {
            width: 50px; height: 50px;
            border: 4px solid var(--border);
            border-top-color: var(--blue-500);
            border-radius: 50%;
            animation: do-spin 0.85s linear infinite;
        }

        @keyframes do-spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-left: 0; }
            .search-wrap { display: none; }
            .content-area { padding: 16px; }
            .topbar-dropdown {
                position: fixed;
                left: 50%;
                transform: translateX(-50%) translateY(-10px);
                width: 95%;
                max-width: 400px;
            }
            .topbar-dropdown.show {
                transform: translateX(-50%) translateY(0);
            }
        }

        /* ============================================
           GLOBAL ACTION LOADER - NUEVO
           ============================================ */
        #globalActionLoader {
            position: fixed; inset: 0;
            display: flex; align-items: center; justify-content: center;
            padding: 24px;
            background: rgba(3, 7, 18, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            opacity: 0; visibility: hidden; pointer-events: none;
            transition: opacity 0.28s ease, visibility 0.28s ease;
            z-index: 999999;
        }
        #globalActionLoader.is-active {
            opacity: 1; visibility: visible; pointer-events: auto;
        }
        .action-loader-card {
            width: min(92vw, 420px);
            border-radius: 28px;
            padding: 28px 26px 24px;
            background:
                radial-gradient(circle at top, rgba(56, 189, 248, 0.22), transparent 34%),
                linear-gradient(145deg, rgba(10, 16, 28, 0.97), rgba(17, 24, 39, 0.97));
            border: 1px solid rgba(56, 189, 248, 0.14);
            box-shadow:
                0 22px 55px rgba(2, 8, 23, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.04);
            color: #e5f7ff; text-align: center;
            position: relative; overflow: hidden;
        }
        .action-loader-visual {
            width: 146px; height: 146px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: grid; place-items: center;
            position: relative;
            background: radial-gradient(circle at 35% 30%, rgba(56, 189, 248, 0.18), rgba(3, 7, 18, 0.92) 62%);
            box-shadow:
                inset 0 14px 24px rgba(255, 255, 255, 0.03),
                inset 0 -18px 26px rgba(0, 0, 0, 0.4),
                0 10px 30px rgba(0, 0, 0, 0.45);
        }
        .action-loader-ring,
        .action-loader-ring::before,
        .action-loader-ring::after {
            position: absolute; border-radius: 50%;
        }
        .action-loader-ring {
            width: 92px; height: 92px;
            background: conic-gradient(from 180deg, rgba(14, 165, 233, 0.08), rgba(56, 189, 248, 1), rgba(14, 165, 233, 0.1));
            animation: loader-spin 1.15s linear infinite;
            filter: drop-shadow(0 0 14px rgba(34, 211, 238, 0.28));
        }
        .action-loader-ring::before {
            content: ''; inset: 13px;
            background: linear-gradient(145deg, #0a0f1b, #111827);
            box-shadow: inset 0 0 16px rgba(34, 211, 238, 0.12);
        }
        .action-loader-ring::after {
            content: ''; inset: 0;
            border: 6px solid transparent;
            border-top-color: rgba(125, 211, 252, 0.95);
            border-right-color: rgba(56, 189, 248, 0.75);
            animation: loader-spin-reverse 1.8s linear infinite;
        }
        .action-loader-core {
            width: 18px; height: 18px;
            border-radius: 50%;
            background: #67e8f9;
            box-shadow: 0 0 22px rgba(34, 211, 238, 0.8);
            position: relative; z-index: 2;
            animation: loader-pulse 1.3s ease-in-out infinite;
        }
        .action-loader-dots {
            position: absolute; inset: 18px;
            animation: loader-spin 2.4s linear infinite;
        }
        .action-loader-dots span {
            position: absolute; left: 50%; top: 50%;
            width: 10px; height: 10px; margin: -5px;
            border-radius: 50%;
            background: rgba(56, 189, 248, 0.92);
            box-shadow: 0 0 12px rgba(34, 211, 238, 0.42);
            transform:
                rotate(calc(var(--i) * 30deg))
                translateY(-50px)
                scale(calc(0.45 + (var(--i) * 0.05)));
            opacity: calc(0.18 + (var(--i) * 0.06));
        }
        .action-loader-title {
            position: relative; z-index: 1;
            font-size: 1.18rem; font-weight: 700;
            letter-spacing: 0.02em;
            color: #f8fdff; margin-bottom: 8px;
        }
        .action-loader-detail {
            position: relative; z-index: 1;
            color: rgba(203, 236, 255, 0.82);
            font-size: 0.93rem; line-height: 1.55;
            margin-bottom: 14px;
        }
        .action-loader-progress {
            position: relative; z-index: 1;
            width: 100%; height: 6px;
            border-radius: 999px; overflow: hidden;
            background: rgba(148, 163, 184, 0.14);
        }
        .action-loader-progress span {
            display: block; width: 42%; height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, rgba(14, 165, 233, 0.16), #38bdf8, #67e8f9);
            box-shadow: 0 0 14px rgba(56, 189, 248, 0.35);
            animation: loader-progress 1.2s ease-in-out infinite;
        }
        body.action-loader-open { overflow: hidden; cursor: progress; }

        @keyframes loader-spin        { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes loader-spin-reverse{ from { transform: rotate(360deg); } to { transform: rotate(0deg); } }
        @keyframes loader-pulse       { 0%,100% { transform: scale(0.9); opacity: 0.82; } 50% { transform: scale(1.18); opacity: 1; } }
        @keyframes loader-progress    { 0% { transform: translateX(-125%); } 100% { transform: translateX(300%); } }

        @media (max-width: 576px) {
            .action-loader-card   { padding: 24px 20px 20px; border-radius: 24px; }
            .action-loader-visual { width: 124px; height: 124px; }
            .action-loader-ring   { width: 80px; height: 80px; }
            .action-loader-title  { font-size: 1.05rem; }
        }
    </style>

    <?php echo $__env->yieldContent('css'); ?>
</head>
<body>

<?php
    $userFoto = auth()->user()->foto ?? 'AVATAR DE DIGITALIZACION.png';
    $systemAvatars = ['AVATAR DE DIGITALIZACION.png', 'AVATAR_REGISTRO.png'];
    $isSystemAvatar = in_array($userFoto, $systemAvatars);
    $avatarUrl = $isSystemAvatar 
        ? asset('imagenes/avatars/' . $userFoto) 
        : asset('storage/avatars/' . $userFoto);
?>

<nav class="sidebar" id="sidebar">
    <div class="sb-photo-zone">
        <img src="<?php echo e(asset('imagenes/siderbar/CUIDAD DE EL ALTO.jpg')); ?>" alt="Ciudad de El Alto" class="sb-bg-img" onerror="this.style.display='none'">
        <div class="sb-bg-wash"></div>
        <div class="sb-bg-glow"></div>

        <div class="sb-photo-inner">
            <div class="sb-top-bar">
                <div class="sb-escudo">
                    <?php if(file_exists(public_path('imagenes/siderbar/ESCUDO.png'))): ?>
                        <img src="<?php echo e(asset('imagenes/siderbar/ESCUDO.png')); ?>" alt="GAM El Alto">
                    <?php else: ?>
                        <div class="sb-escudo-icon"><i class="bi bi-building-fill"></i></div>
                    <?php endif; ?>
                </div>
                <div class="sb-inst-text">
                    <div class="sb-city">EL ALTO</div>
                    <div class="sb-gam">Gobierno Autónomo Municipal</div>
                </div>
            </div>

            <div class="sb-ornament">
                <div class="sb-orn-line"></div>
                <div class="sb-orn-diamond"></div>
                <div class="sb-orn-line r"></div>
            </div>

            <div class="sb-sys-title">Sistema de Legalización</div>
            <div class="sb-sys-sub">Gestión de Contratos y Trámites</div>

            <div class="sb-avatar-wrap">
                <div class="sb-ring" onclick="openAvatarModal()">
                    <img src="<?php echo e($avatarUrl); ?>" alt="<?php echo e(auth()->user()->name); ?>" class="sb-ring-img" id="sidebarAvatarImg" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name)); ?>&background=1d4ed8&color=fff&size=200&bold=true'">
                    <div class="sb-ring-cam"><i class="bi bi-camera-fill"></i></div>
                </div>
                <div class="sb-online"></div>
            </div>

            <div class="sb-uname"><?php echo e(auth()->user()->name); ?></div>
            <div class="sb-urole">
                <span class="sb-role-txt"><?php echo e(auth()->user()->getRoleNames()->first() ?? 'Usuario'); ?></span>
                <span class="sb-role-chip">Activo</span>
            </div>

            <button class="sb-account-btn" id="accountBtn" onclick="toggleUserDropdown()">
                <span>Opciones de cuenta</span>
                <i class="bi bi-chevron-down"></i>
            </button>

            <div class="sb-udd" id="userDropdown">
                <div class="sb-udd-inner">
                    <a href="<?php echo e(route('profile.edit')); ?>" class="sb-dd-link">
                        <i class="bi bi-person-circle"></i><span>Mi Perfil</span>
                    </a>
                    <a href="#" class="sb-dd-link" onclick="openAvatarModal(); return false;">
                        <i class="bi bi-camera"></i><span>Cambiar Avatar</span>
                    </a>
                    <?php if(Route::has('configuracion')): ?>
                    <a href="<?php echo e(route('configuracion')); ?>" class="sb-dd-link">
                        <i class="bi bi-gear"></i><span>Configuración</span>
                    </a>
                    <?php endif; ?>
                    <a href="#" class="sb-dd-link danger" onclick="event.preventDefault(); confirmLogout();">
                        <i class="bi bi-box-arrow-right"></i><span>Cerrar Sesión</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="sb-label">Menú Principal</div>
    <ul class="sb-nav">
        <li>
            <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-speedometer2"></i>
                <span>PLANTILLA PRINCIPAL</span>
            </a>
        </li>
    </ul>

    <div class="sb-label">Módulos</div>

    <?php
        $contractsActive = request()->routeIs('registros.*') || request()->routeIs('historial.*');
        $tramitesActive = request()->routeIs('tramites.*');
        $reportsActive = request()->routeIs('reportes.*');
    ?>

    <div class="sb-module mod-contracts" id="modContracts">
        <div class="sb-module-header <?php echo e($contractsActive ? 'has-active' : ''); ?>" id="modContractsHeader" onclick="toggleModule('modContracts')">
            <div class="sb-module-icon">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
            <div class="sb-module-texts">
                <span class="sb-module-name">Contratos</span>
                <span class="sb-module-desc">Registro y gestión contractual</span>
            </div>
            <div class="sb-module-right">
                <span class="sb-module-count" id="contractsActiveCount">2</span>
                <i class="bi bi-chevron-down sb-module-arrow"></i>
            </div>
        </div>

        <div class="sb-module-panel" id="modContractsPanel">
            <div class="sb-module-panel-inner">
                <a href="<?php echo e(route('registros.index')); ?>" class="sb-module-item <?php echo e(request()->routeIs('registros.*') ? 'active' : ''); ?>" data-loader-module="contratos">
                    <div class="sb-module-item-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div class="sb-module-item-text">
                        <span class="sb-module-item-name">Contratos</span>
                        <span class="sb-module-item-sub">Registro y consulta</span>
                    </div>
                    <i class="bi bi-arrow-right sb-module-item-arrow"></i>
                </a>

                <a href="<?php echo e(route('historial.index')); ?>" class="sb-module-item <?php echo e(request()->routeIs('historial.*') ? 'active' : ''); ?>" data-loader-module="historial">
                    <div class="sb-module-item-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="sb-module-item-text">
                        <span class="sb-module-item-name">Historial de Contratos</span>
                        <span class="sb-module-item-sub">Registro de actividad</span>
                    </div>
                    <i class="bi bi-arrow-right sb-module-item-arrow"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="sb-module mod-tramites" id="modTramites">
        <?php
            $pendientes = \App\Models\Tramite::where('estado','pendiente')->count();
        ?>

        <div class="sb-module-header <?php echo e($tramitesActive ? 'has-active' : ''); ?>" id="modTramitesHeader" onclick="toggleModule('modTramites')">
            <div class="sb-module-icon">
                <i class="bi bi-folder-symlink-fill"></i>
            </div>
            <div class="sb-module-texts">
                <span class="sb-module-name">Trámites</span>
                <span class="sb-module-desc">Gestión y reportes</span>
            </div>
            <div class="sb-module-right">
                <?php if($pendientes > 0): ?>
                    <span class="sb-module-item-badge" style="font-size:0.6rem; padding:2px 6px;">
                        <?php echo e($pendientes); ?>

                    </span>
                <?php endif; ?>
                <i class="bi bi-chevron-down sb-module-arrow"></i>
            </div>
        </div>

        <div class="sb-module-panel" id="modTramitesPanel">
            <div class="sb-module-panel-inner">
                <a href="<?php echo e(route('tramites.index')); ?>" class="sb-module-item <?php echo e(request()->routeIs('tramites.index') || request()->routeIs('tramites.show') || request()->routeIs('tramites.create*') || request()->routeIs('tramites.store*') ? 'active' : ''); ?>" data-loader-module="tramites">
                    <div class="sb-module-item-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <div class="sb-module-item-text">
                        <span class="sb-module-item-name">Trámites</span>
                        <span class="sb-module-item-sub">Consulta y registro</span>
                    </div>
                    <?php if($pendientes > 0): ?>
                        <span class="sb-module-item-badge"><?php echo e($pendientes); ?></span>
                    <?php endif; ?>
                    <i class="bi bi-arrow-right sb-module-item-arrow"></i>
                </a>

                <a href="<?php echo e(route('tramites.reportes')); ?>" class="sb-module-item <?php echo e(request()->routeIs('tramites.reportes') ? 'active' : ''); ?>" data-loader-module="reportes-tramites">
                    <div class="sb-module-item-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="sb-module-item-text">
                        <span class="sb-module-item-name">Reportes de Trámites</span>
                        <span class="sb-module-item-sub">Estadísticas y análisis</span>
                    </div>
                    <i class="bi bi-arrow-right sb-module-item-arrow"></i>
                </a>
            </div>
        </div>
    </div>

    <?php if(Route::has('reportes.index')): ?>
    <div class="sb-module mod-reports" id="modReports">
        <div class="sb-module-header <?php echo e($reportsActive ? 'has-active' : ''); ?>" id="modReportsHeader" onclick="toggleModule('modReports')">
            <div class="sb-module-icon">
                <i class="bi bi-bar-chart-line-fill"></i>
            </div>
            <div class="sb-module-texts">
                <span class="sb-module-name">Reportes</span>
                <span class="sb-module-desc">Análisis y estadísticas</span>
            </div>
            <div class="sb-module-right">
                <i class="bi bi-chevron-down sb-module-arrow"></i>
            </div>
        </div>

        <div class="sb-module-panel" id="modReportsPanel">
            <div class="sb-module-panel-inner">
                <a href="<?php echo e(route('reportes.index')); ?>" class="sb-module-item <?php echo e(request()->routeIs('reportes.index') ? 'active' : ''); ?>" data-loader-module="reportes">
                    <div class="sb-module-item-icon">
                        <i class="bi bi-file-earmark-bar-graph"></i>
                    </div>
                    <div class="sb-module-item-text">
                        <span class="sb-module-item-name">Reportes Generales</span>
                        <span class="sb-module-item-sub">Vista consolidada</span>
                    </div>
                    <i class="bi bi-arrow-right sb-module-item-arrow"></i>
                </a>

                <a href="<?php echo e(route('reportes.exportar')); ?>" class="sb-module-item <?php echo e(request()->routeIs('reportes.exportar') ? 'active' : ''); ?>" data-loader-module="exportar">
                    <div class="sb-module-item-icon">
                        <i class="bi bi-download"></i>
                    </div>
                    <div class="sb-module-item-text">
                        <span class="sb-module-item-name">Exportar Datos</span>
                        <span class="sb-module-item-sub">Excel, PDF, CSV</span>
                    </div>
                    <i class="bi bi-arrow-right sb-module-item-arrow"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if(auth()->user()->hasRole('admin')): ?>
    <div class="sb-label">Administración</div>
    <ul class="sb-nav">
        <li class="sb-nav-dropdown">
            <a href="#" class="sb-nav-dropdown-toggle <?php echo e(request()->routeIs('users.*') || request()->routeIs('admin.*') ? 'active' : ''); ?>" onclick="toggleSubmenu(event, 'adminSubmenu')">
                <i class="bi bi-people-fill"></i>
                <span>Gestión de Usuarios</span>
                <i class="bi bi-chevron-down sb-dropdown-arrow"></i>
            </a>
            <ul class="sb-submenu" id="adminSubmenu">
                <li>
                    <a href="<?php echo e(route('users.index')); ?>" class="<?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>" data-loader-module="usuarios">
                        <i class="bi bi-person-badge"></i><span>Usuarios</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.roles.index')); ?>" class="<?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>" data-loader-module="roles">
                        <i class="bi bi-shield-lock"></i><span>Roles</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.permissions.index')); ?>" class="<?php echo e(request()->routeIs('admin.permissions.*') ? 'active' : ''); ?>" data-loader-module="permisos">
                        <i class="bi bi-shield-check"></i><span>Permisos</span>
                    </a>
                </li>
                <li>
                    <a href="<?php echo e(route('admin.activities.index')); ?>" class="<?php echo e(request()->routeIs('admin.activities.*') ? 'active' : ''); ?>" data-loader-module="actividades">
                        <i class="bi bi-journal-text"></i><span>Actividades</span>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
    <?php endif; ?>

    <div class="sb-help" onclick="location.href='<?php echo e(route('documentacion.index')); ?>'">
        <div class="sb-help-icon"><i class="bi bi-question-circle"></i></div>
        <div class="sb-help-text">
            <div class="sb-help-title">¿Necesitas ayuda?</div>
            <div class="sb-help-sub">Centro de documentación</div>
        </div>
        <div class="sb-help-arr"><i class="bi bi-arrow-right"></i></div>
    </div>

    <div class="sb-logout-wrap">
        <a href="#" class="sb-logout" onclick="event.preventDefault(); confirmLogout();">
            <i class="bi bi-box-arrow-right"></i>
            <span>Cerrar Sesión</span>
        </a>
        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display:none;">
            <?php echo csrf_field(); ?>
        </form>
    </div>

    <div class="sb-footer-photo">
        <img src="<?php echo e(asset('imagenes/siderbar/imagenlogo.jpg')); ?>" alt="El Alto" class="sb-footer-img" onerror="this.style.display='none'">
        <div class="sb-footer-wash"></div>
        <div class="sb-footer-txt">
            <div class="sb-footer-copy">2026 GAMEA EL ALTO</div>
            <div class="sb-footer-ver">
                <span class="sb-ver-dot"></span>
                <span>Versión 1.0.0 RB</span>
            </div>
        </div>
    </div>
</nav>

<div class="av-backdrop" id="avBackdrop" onclick="closeModalBg(event)">
    <div class="av-modal">
        <div class="av-head">
            <div class="av-title">
                <i class="bi bi-person-bounding-box"></i>
                Cambiar Avatar de Perfil
            </div>
            <button class="av-close" onclick="closeAvatarModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="av-preview-box">
            <img src="<?php echo e($avatarUrl); ?>" alt="Preview" class="av-preview" id="avPreview" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo e(urlencode(auth()->user()->name)); ?>&background=1d4ed8&color=fff&size=200'">
        </div>
        <div class="av-section">Avatares del sistema</div>
        <div class="av-grid">
            <?php
                $avatarList = ['AVATAR DE DIGITALIZACION.png','AVATAR_REGISTRO.png'];
            ?>
            <?php $__currentLoopData = $avatarList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $av): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="av-opt <?php echo e($userFoto === $av ? 'sel' : ''); ?>" onclick="selectAvatar('<?php echo e($av); ?>', this)">
                <img src="<?php echo e(asset('imagenes/avatars/' . $av)); ?>" alt="<?php echo e($av); ?>" onerror="this.parentElement.style.display='none'">
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="av-section">O sube tu propia foto</div>
        <div class="av-upload" onclick="document.getElementById('avFileInput').click()">
            <i class="bi bi-cloud-upload"></i>
            <div class="av-upload-t">Haz clic para subir una imagen</div>
            <div class="av-upload-s">PNG, JPG o WEBP · Máx. 2 MB</div>
        </div>
        <input type="file" id="avFileInput" accept="image/png,image/jpeg,image/webp" onchange="previewFile(event)">
        <div class="av-btns">
            <button class="av-btn-cancel" onclick="closeAvatarModal()">Cancelar</button>
            <button class="av-btn-save" id="avSaveBtn" onclick="saveAvatar()">
                <i class="bi bi-check2-circle" style="margin-right:5px;"></i>Guardar cambios
            </button>
        </div>
    </div>
</div>

<div class="sb-toast" id="sbToast">
    <i class="bi bi-check-circle-fill"></i>
    <span id="sbToastMsg">Operación realizada correctamente</span>
</div>

<div class="main-wrapper" id="mainWrapper">
    <div class="top-navbar">
        <button class="sb-toggler" id="sidebarToggle" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div class="search-wrap">
            <i class="bi bi-search si"></i>
            <input type="text" id="globalSearch" placeholder="Buscar trámites, actas, documentos…" onkeyup="handleSearch(event)">
        </div>
        <div class="top-actions">
            <div style="position: relative;">
                <button class="top-btn" title="Notificaciones" onclick="toggleNotificationsDropdown(event)">
                    <i class="bi bi-bell"></i>
                    <span class="notif-dot" id="notifBadge">3</span>
                </button>
                <div class="topbar-dropdown" id="notificationsDropdown">
                    <div class="dropdown-header">
                        <span class="dropdown-title">Notificaciones</span>
                        <span class="dropdown-badge" id="notifCountBadge">3</span>
                    </div>
                    <div class="dropdown-list" id="notificationsList"></div>
                </div>
            </div>
            
            <button class="top-btn" onclick="toggleDark()" title="Cambiar tema">
                <i class="bi bi-moon" id="darkIcon"></i>
            </button>
            
            <div style="position: relative;">
                <img src="<?php echo e($avatarUrl); ?>" alt="<?php echo e(auth()->user()->name); ?>" class="tb-avatar" id="topbarAvatar" onclick="toggleUserDropdownTopbar(event)" title="Mi Cuenta">
                
                <div class="topbar-dropdown user-dropdown" id="userDropdownTopbar">
                    <div class="user-dropdown-header">
                        <img src="<?php echo e($avatarUrl); ?>" alt="Avatar" class="user-dropdown-avatar">
                        <div class="user-dropdown-info">
                            <div class="user-dropdown-name"><?php echo e(auth()->user()->name); ?></div>
                            <div class="user-dropdown-role"><?php echo e(auth()->user()->getRoleNames()->first() ?? 'Usuario'); ?></div>
                        </div>
                    </div>
                    <div class="user-dropdown-menu">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="user-dropdown-item">
                            <i class="bi bi-person-circle"></i>
                            <span>Mi Perfil</span>
                        </a>
                        <a href="#" class="user-dropdown-item" onclick="openAvatarModal(); return false;">
                            <i class="bi bi-camera"></i>
                            <span>Cambiar Avatar</span>
                        </a>
                        <?php if(Route::has('configuracion')): ?>
                        <a href="<?php echo e(route('configuracion')); ?>" class="user-dropdown-item">
                            <i class="bi bi-gear"></i>
                            <span>Configuración</span>
                        </a>
                        <?php endif; ?>
                        <div class="dropdown-divider"></div>
                        <button class="user-dropdown-item danger" onclick="confirmLogout()">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Cerrar Sesión</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content-area"><?php echo $__env->yieldContent('contenido'); ?></div>
</div>

<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>


<div id="globalActionLoader" aria-hidden="true">
    <div class="action-loader-card" role="status" aria-live="polite" aria-atomic="true">
        <div class="action-loader-visual">
            <div class="action-loader-dots">
                <span style="--i:0"></span><span style="--i:1"></span><span style="--i:2"></span>
                <span style="--i:3"></span><span style="--i:4"></span><span style="--i:5"></span>
                <span style="--i:6"></span><span style="--i:7"></span><span style="--i:8"></span>
                <span style="--i:9"></span><span style="--i:10"></span><span style="--i:11"></span>
            </div>
            <div class="action-loader-ring"></div>
            <div class="action-loader-core"></div>
        </div>
        <div class="action-loader-title" id="globalActionLoaderTitle">Procesando acción</div>
        <div class="action-loader-detail" id="globalActionLoaderDetail">Estamos preparando la operación solicitada.</div>
        <div class="action-loader-progress"><span></span></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script>
let sidebarOpen = true;
let selectedAvatar = '<?php echo e($userFoto); ?>';
let uploadedFile = null;
let darkMode = localStorage.getItem('darkMode') === 'true';

$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    const mw = document.getElementById('mainWrapper');
    if (window.innerWidth > 768) {
        sidebarOpen = !sidebarOpen;
        sb.style.transform = sidebarOpen ? 'translateX(0)' : 'translateX(-100%)';
        mw.style.marginLeft = sidebarOpen ? 'var(--sb-w)' : '0';
    } else {
        sb.classList.toggle('show');
    }
}

document.addEventListener('click', function(e) {
    const sb = document.getElementById('sidebar');
    const btn = document.getElementById('sidebarToggle');
    if (window.innerWidth <= 768 && !sb.contains(e.target) && !btn.contains(e.target)) {
        sb.classList.remove('show');
    }
    
    const notifDropdown = document.getElementById('notificationsDropdown');
    const userDropdown = document.getElementById('userDropdownTopbar');
    const notifBtn = e.target.closest('[onclick*="toggleNotificationsDropdown"]');
    const userBtn = e.target.closest('[onclick*="toggleUserDropdownTopbar"]');
    
    if (!notifBtn && !notifDropdown.contains(e.target)) {
        notifDropdown.classList.remove('show');
    }
    if (!userBtn && !userDropdown.contains(e.target)) {
        userDropdown.classList.remove('show');
    }
});

function toggleModule(moduleId) {
    const header = document.getElementById(moduleId + 'Header');
    const panel = document.getElementById(moduleId + 'Panel');
    const isOpen = panel.classList.contains('open');

    ['modContracts', 'modTramites', 'modReports'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            document.getElementById(id + 'Panel')?.classList.remove('open');
            document.getElementById(id + 'Header')?.classList.remove('open');
        }
    });

    if (!isOpen) {
        panel.classList.add('open');
        header.classList.add('open');
    }
}

function toggleUserDropdown() {
    const dd = document.getElementById('userDropdown');
    const btn = document.getElementById('accountBtn');
    dd.classList.toggle('open');
    btn.classList.toggle('open');
}

function toggleSubmenu(event, submenuId) {
    event.preventDefault();
    const submenu = document.getElementById(submenuId);
    const toggle = event.currentTarget;
    document.querySelectorAll('.sb-submenu.open').forEach(sm => {
        if (sm.id !== submenuId) {
            sm.classList.remove('open');
            sm.previousElementSibling.classList.remove('open');
        }
    });
    submenu.classList.toggle('open');
    toggle.classList.toggle('open');
}

function toggleNotificationsDropdown(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('notificationsDropdown');
    const userDropdown = document.getElementById('userDropdownTopbar');
    
    userDropdown.classList.remove('show');
    dropdown.classList.toggle('show');
    
    if (dropdown.classList.contains('show')) {
        loadNotifications();
    }
}

function toggleUserDropdownTopbar(event) {
    event.stopPropagation();
    const dropdown = document.getElementById('userDropdownTopbar');
    const notifDropdown = document.getElementById('notificationsDropdown');
    
    notifDropdown.classList.remove('show');
    dropdown.classList.toggle('show');
}

function loadNotifications() {
    const list = document.getElementById('notificationsList');
    
    const notifications = [
        {
            icon: 'bi-file-earmark-text',
            title: 'Nuevo contrato registrado',
            text: 'Se ha registrado el contrato N° 003/26',
            time: 'Hace 5 minutos',
            color: '#2563eb'
        },
        {
            icon: 'bi-clock-history',
            title: 'Contrato pendiente',
            text: 'El contrato N° 002/26 requiere aprobación',
            time: 'Hace 2 horas',
            color: '#f59e0b'
        },
        {
            icon: 'bi-folder-symlink',
            title: 'Trámite completado',
            text: 'El trámite #1234 ha sido procesado',
            time: 'Hace 1 día',
            color: '#22c55e'
        }
    ];
    
    if (notifications.length === 0) {
        list.innerHTML = `
            <div class="dropdown-empty">
                <i class="bi bi-bell-slash"></i>
                <div>No hay notificaciones</div>
            </div>
        `;
    } else {
        list.innerHTML = notifications.map(notif => `
            <div class="dropdown-item">
                <div class="dropdown-item-icon" style="background: ${notif.color}">
                    <i class="bi ${notif.icon}"></i>
                </div>
                <div class="dropdown-item-content">
                    <div class="dropdown-item-title">${notif.title}</div>
                    <div class="dropdown-item-text">${notif.text}</div>
                    <div class="dropdown-item-time">${notif.time}</div>
                </div>
            </div>
        `).join('');
    }
}

function confirmLogout() {
    Swal.fire({
        title: '¿Cerrar sesión?',
        text: 'Se cerrará tu sesión actual',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar loader global antes de cerrar sesión
            showGlobalLoader('Cerrando sesión', 'Finalizando tu sesión de forma segura...');
            document.getElementById('logout-form').submit();
        }
    });
}

function openAvatarModal() {
    document.getElementById('userDropdownTopbar')?.classList.remove('show');
    document.getElementById('avBackdrop').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeAvatarModal() {
    document.getElementById('avBackdrop').classList.remove('show');
    document.body.style.overflow = '';
    uploadedFile = null;
}

function closeModalBg(e) {
    if (e.target === document.getElementById('avBackdrop')) closeAvatarModal();
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAvatarModal(); });

function selectAvatar(filename, el) {
    document.querySelectorAll('.av-opt').forEach(o => o.classList.remove('sel'));
    el.classList.add('sel');
    selectedAvatar = filename;
    uploadedFile = null;
    document.getElementById('avPreview').src = '/imagenes/avatars/' + filename;
}

function previewFile(event) {
    const file = event.target.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) { 
        showToast('El archivo supera los 2 MB permitidos', 'error'); 
        return; 
    }
    uploadedFile = file;
    document.querySelectorAll('.av-opt').forEach(o => o.classList.remove('sel'));
    const reader = new FileReader();
    reader.onload = e => { 
        document.getElementById('avPreview').src = e.target.result; 
    };
    reader.readAsDataURL(file);
}

function saveAvatar() {
    const btn = document.getElementById('avSaveBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split" style="margin-right:5px;"></i>Guardando…';
    
    // Mostrar loader global al guardar avatar
    showGlobalLoader('Actualizando avatar', 'Procesando tu nueva imagen de perfil...');
    
    const url = '/profile/avatar';
    const token = document.querySelector('meta[name="csrf-token"]').content;

    if (uploadedFile) {
        const fd = new FormData();
        fd.append('avatar', uploadedFile);
        
        fetch(url, { 
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': token,
                'X-HTTP-Method-Override': 'PATCH'
            }, 
            body: fd 
        })
        .then(r => r.json())
        .then(data => {
            if(data.success || data.foto){ 
                window.location.reload();
            } else {
                hideGlobalLoader();
                showToast(data.message || 'Error al guardar','error'); 
            }
        })
        .catch(err => {
            console.error(err);
            hideGlobalLoader();
            showToast('Error de conexión','error');
        })
        .finally(() => resetSaveBtn(btn));
        
    } else if (selectedAvatar) {
        fetch(url, { 
            method: 'PATCH', 
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            }, 
            body: JSON.stringify({foto: selectedAvatar}) 
        })
        .then(r => r.json())
        .then(data => {
            if(data.success || data.foto){ 
                window.location.reload();
            } else {
                hideGlobalLoader();
                showToast(data.message || 'Error al guardar','error'); 
            }
        })
        .catch(err => {
            console.error(err);
            hideGlobalLoader();
            showToast('Error de conexión','error');
        })
        .finally(() => resetSaveBtn(btn));
        
    } else { 
        hideGlobalLoader();
        resetSaveBtn(btn); 
        showToast('Selecciona un avatar primero','error'); 
    }
}

function resetSaveBtn(btn) {
    btn.disabled = false;
    btn.innerHTML = '<i class="bi bi-check2-circle" style="margin-right:5px;"></i>Guardar cambios';
}

function showToast(msg, type='success') {
    const toast = document.getElementById('sbToast');
    const icon = toast.querySelector('i');
    document.getElementById('sbToastMsg').textContent = msg;
    toast.className = 'sb-toast ' + type;
    icon.className = type === 'success' ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-circle-fill';
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3500);
}

let searchTimer;
function handleSearch(e) {
    clearTimeout(searchTimer);
    const q = e.target.value.trim();
    if(!q) return;
    searchTimer = setTimeout(() => {
        if (q.length >= 3) {
            performSearch(q);
        }
    }, 350);
}

function performSearch(query) {
    console.log('Buscando:', query);
}

function refreshNotifCount() {
    fetch('/notifications/count')
        .then(r => r.json())
        .then(data => {
            const badge = document.getElementById('notifBadge');
            const countBadge = document.getElementById('notifCountBadge');
            if(badge){ 
                badge.textContent = data.count || 0; 
                badge.style.display = data.count > 0 ? 'inline' : 'none'; 
            }
            if(countBadge) {
                countBadge.textContent = data.count || 0;
            }
        })
        .catch(() => {});
}

setInterval(refreshNotifCount, 60000);

function toggleDark() { 
    darkMode = !darkMode; 
    localStorage.setItem('darkMode', darkMode); 
    applyDark(); 
}

function applyDark() {
    const icon = document.getElementById('darkIcon');
    if(darkMode){
        document.documentElement.style.setProperty('--bg-page','#0f172a');
        document.documentElement.style.setProperty('--surface','#1e293b');
        document.documentElement.style.setProperty('--border','#334155');
        document.documentElement.style.setProperty('--text','#f1f5f9');
        document.documentElement.style.setProperty('--muted','#94a3b8');
        if(icon) icon.classList.replace('bi-moon','bi-sun');
    } else {
        document.documentElement.style.setProperty('--bg-page','#f0f5fb');
        document.documentElement.style.setProperty('--surface','#ffffff');
        document.documentElement.style.setProperty('--border','#e2e8f0');
        document.documentElement.style.setProperty('--text','#1e293b');
        document.documentElement.style.setProperty('--muted','#64748b');
        if(icon) icon.classList.replace('bi-sun','bi-moon');
    }
}

applyDark();

function showLoading() { document.getElementById('loadingOverlay').classList.add('show'); }
function hideLoading() { document.getElementById('loadingOverlay').classList.remove('show'); }

// ============================================
// GLOBAL ACTION LOADER - LÓGICA COMPLETA
// ============================================
const globalLoaderOverlay = document.getElementById('globalActionLoader');
const globalLoaderTitle   = document.getElementById('globalActionLoaderTitle');
const globalLoaderDetail  = document.getElementById('globalActionLoaderDetail');
let globalLoaderTimer = null;
const GLOBAL_LOADER_TIMEOUT = 45000;

// Mapa de mensajes por módulo
const moduleMessages = {
    'dashboard': {
        title: 'Cargando Panel Principal',
        detail: 'Preparando el dashboard con la información más reciente.'
    },
    'contratos': {
        title: 'Abriendo Módulo de Contratos',
        detail: 'Cargando el registro y gestión contractual.'
    },
    'historial': {
        title: 'Cargando Historial de Contratos',
        detail: 'Recuperando el registro de actividad contractual.'
    },
    'tramites': {
        title: 'Abriendo Módulo de Trámites',
        detail: 'Cargando la gestión y consulta de trámites.'
    },
    'reportes-tramites': {
        title: 'Cargando Reportes de Trámites',
        detail: 'Preparando estadísticas y análisis de trámites.'
    },
    'reportes': {
        title: 'Abriendo Módulo de Reportes',
        detail: 'Cargando el análisis y las estadísticas del sistema.'
    },
    'exportar': {
        title: 'Preparando Exportación',
        detail: 'Generando el archivo solicitado (Excel, PDF o CSV).'
    },
    'usuarios': {
        title: 'Abriendo Gestión de Usuarios',
        detail: 'Cargando el listado y administración de usuarios.'
    },
    'roles': {
        title: 'Abriendo Gestión de Roles',
        detail: 'Cargando la configuración de roles del sistema.'
    },
    'permisos': {
        title: 'Abriendo Gestión de Permisos',
        detail: 'Cargando la administración de permisos.'
    },
    'actividades': {
        title: 'Cargando Historial de Actividades',
        detail: 'Recuperando el registro de actividades del sistema.'
    },
    'perfil': {
        title: 'Abriendo Mi Perfil',
        detail: 'Cargando la información de tu cuenta.'
    },
    'configuracion': {
        title: 'Abriendo Configuración',
        detail: 'Cargando los ajustes del sistema.'
    },
    'documentacion': {
        title: 'Abriendo Centro de Ayuda',
        detail: 'Cargando la documentación del sistema.'
    },
    'default': {
        title: 'Cargando módulo',
        detail: 'Preparando la información solicitada.'
    }
};

function showGlobalLoader(title, detail) {
    if (!globalLoaderOverlay) return;
    globalLoaderTitle.textContent  = title  || 'Procesando acción';
    globalLoaderDetail.textContent = detail || 'Estamos preparando la operación solicitada.';
    globalLoaderOverlay.classList.add('is-active');
    globalLoaderOverlay.setAttribute('aria-hidden', 'false');
    document.body.classList.add('action-loader-open');

    if (globalLoaderTimer) clearTimeout(globalLoaderTimer);
    globalLoaderTimer = setTimeout(hideGlobalLoader, GLOBAL_LOADER_TIMEOUT);
}

function hideGlobalLoader() {
    if (!globalLoaderOverlay || !globalLoaderOverlay.classList.contains('is-active')) return;
    globalLoaderOverlay.classList.remove('is-active');
    globalLoaderOverlay.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('action-loader-open');
    if (globalLoaderTimer) { clearTimeout(globalLoaderTimer); globalLoaderTimer = null; }
}

// Función para mostrar loader según módulo destino
function showLoaderForModule(moduleKey) {
    const msg = moduleMessages[moduleKey] || moduleMessages['default'];
    showGlobalLoader(msg.title, msg.detail);
}

// Detectar módulo desde URL
function getModuleFromUrl(url) {
    try {
        const path = new URL(url, window.location.origin).pathname.toLowerCase();
        if (path.includes('/dashboard') || path === '/') return 'dashboard';
        if (path.includes('/registros') || path.includes('/contratos')) return 'contratos';
        if (path.includes('/historial')) return 'historial';
        if (path.includes('/tramites/reportes')) return 'reportes-tramites';
        if (path.includes('/tramites')) return 'tramites';
        if (path.includes('/reportes/exportar') || path.includes('/exportar')) return 'exportar';
        if (path.includes('/reportes')) return 'reportes';
        if (path.includes('/users') || path.includes('/usuarios')) return 'usuarios';
        if (path.includes('/roles')) return 'roles';
        if (path.includes('/permissions') || path.includes('/permisos')) return 'permisos';
        if (path.includes('/activities') || path.includes('/actividades')) return 'actividades';
        if (path.includes('/profile')) return 'perfil';
        if (path.includes('/configuracion')) return 'configuracion';
        if (path.includes('/documentacion')) return 'documentacion';
        return 'default';
    } catch {
        return 'default';
    }
}

// Intercepta clicks en links del sidebar y muestra loader con mensaje específico
document.addEventListener('click', function(e) {
    const link = e.target.closest('a[href]');
    if (!link) return;
    
    // Ignorar si es externo, ancla, javascript, mailto, tel, download, target blank, o data-loader-ignore
    if (link.hasAttribute('data-loader-ignore')) return;
    if (link.getAttribute('target') === '_blank') return;
    if (link.hasAttribute('download')) return;
    
    const href = link.getAttribute('href') || '';
    if (!href || href === '#' || href.startsWith('javascript:') || href.startsWith('mailto:') || href.startsWith('tel:')) return;
    if (href.startsWith('#')) return;
    
    // Verificar si es link interno
    try {
        const url = new URL(link.href, window.location.origin);
        if (url.origin !== window.location.origin) return;
        
        // Si es la misma página con ancla, no mostrar loader
        if (url.pathname === window.location.pathname && url.hash) return;
        
        // Si es la misma página sin cambios, no mostrar loader
        if (url.href === window.location.href) return;
        
        // Detectar módulo desde data-loader-module o desde URL
        const moduleKey = link.getAttribute('data-loader-module') || getModuleFromUrl(link.href);
        
        // Mostrar loader con mensaje específico del módulo
        showLoaderForModule(moduleKey);
        
    } catch (err) {
        // Si hay error parseando URL, usar loader genérico
        showGlobalLoader('Cargando...', 'Preparando la página solicitada.');
    }
});

// Intercepta submits de formularios
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (form.hasAttribute('data-loader-ignore')) return;
    if (form.id === 'logout-form') return; // El logout ya tiene su propio loader
    
    showGlobalLoader('Procesando solicitud', 'Enviando información al servidor...');
});

// Limpiar loader al cargar página (por si queda atrapado)
window.addEventListener('pageshow', hideGlobalLoader);
window.addEventListener('load', hideGlobalLoader);
window.addEventListener('beforeunload', function() {
    // No ocultar en beforeunload para que se vea durante la navegación
});
document.addEventListener('visibilitychange', function() {
    if (document.visibilityState === 'visible') {
        // Si la página vuelve a ser visible y el loader lleva mucho tiempo, ocultarlo
        // (esto maneja el caso de navegación cancelada)
    }
});

// API pública para usar desde otros scripts
window.AppActionLoader = {
    show: showGlobalLoader,
    hide: hideGlobalLoader,
    showForModule: showLoaderForModule
};

// ============================================
// FIN GLOBAL ACTION LOADER
// ============================================

document.querySelectorAll('a:not([onclick]):not([href^="#"])').forEach(a => {
    a.addEventListener('click', function(){ 
        if(this.hostname === window.location.hostname) showLoading(); 
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const contractsHasActive = document.querySelector('#modContracts .sb-module-item.active');
    if (contractsHasActive) {
        document.getElementById('modContractsPanel').classList.add('open');
        document.getElementById('modContractsHeader').classList.add('open');
    }

    const tramitesHasActive = document.querySelector('#modTramites .sb-module-item.active');
    if (tramitesHasActive) {
        document.getElementById('modTramitesPanel').classList.add('open');
        document.getElementById('modTramitesHeader').classList.add('open');
    }

    const reportsHasActive = document.querySelector('#modReports .sb-module-item.active');
    if (reportsHasActive) {
        document.getElementById('modReportsPanel').classList.add('open');
        document.getElementById('modReportsHeader').classList.add('open');
    }

    const activeSubmenuLink = document.querySelector('.sb-submenu a.active');
    if (activeSubmenuLink) {
        const submenu = activeSubmenuLink.closest('.sb-submenu');
        const toggle = submenu?.previousElementSibling;
        if (submenu && toggle) { 
            submenu.classList.add('open'); 
            toggle.classList.add('open'); 
        }
    }

    refreshNotifCount();
    
    // Asegurar que el loader global esté oculto al cargar
    hideGlobalLoader();
});
</script>

<?php echo $__env->yieldContent('js'); ?>
</body>
</html><?php /**PATH C:\Users\User\sistema-actas\resources\views/layouts/app-moderno.blade.php ENDPATH**/ ?>