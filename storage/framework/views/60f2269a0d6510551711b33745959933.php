

<?php $__env->startSection('title', 'Crear Trámite por Vías — GAMEA El Alto'); ?>

<?php $__env->startSection('css'); ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

<style>
    :root {
        --vias-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --vias-gradient-light: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
        --vias-primary: #667eea;
        --vias-secondary: #764ba2;
        --vias-glow: rgba(102, 126, 234, 0.4);
        --neon-purple: #b794f6;
        --neon-blue: #00c6ff;
    }

    .content-area {
        position: relative;
        background: 
            url("<?php echo e(asset('imagenes/MODULOS/FONDO_CONTRACT.jpg')); ?>") center/cover fixed,
            linear-gradient(135deg, var(--bg-page) 0%, var(--surface) 100%);
    }

    .content-area::before {
        content: '';
        position: fixed;
        inset: 0;
        background: 
            url("<?php echo e(asset('imagenes/MODULOS/TRAMITES.png')); ?>") right bottom/40% auto no-repeat,
            radial-gradient(circle at 20% 30%, rgba(102, 126, 234, 0.08) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(118, 75, 162, 0.06) 0%, transparent 50%);
        opacity: 0.15;
        z-index: 0;
        pointer-events: none;
        animation: textureShift 30s ease infinite;
    }

    @keyframes textureShift {
        0%, 100% { background-position: right bottom, 0% 50%; }
        50% { background-position: right bottom, 100% 50%; }
    }

    .tv-wrapper {
        position: relative;
        z-index: 1;
        max-width: 1600px;
        margin: 0 auto;
    }

    .tv-page-header {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
        backdrop-filter: blur(20px) saturate(180%);
        border-radius: 18px;
        padding: 1.8rem 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        position: relative;
        overflow: hidden;
        border: 2px solid rgba(255,255,255,0.2);
    }

    .tv-page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 8s ease-in-out infinite;
    }

    .tv-page-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: 20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
        animation: float 10s ease-in-out infinite reverse;
        animation-delay: 2s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-25px) scale(1.05); }
    }

    .tv-header-content {
        position: relative;
        z-index: 1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .tv-header-left h2 {
        color: white;
        font-size: 1.8rem;
        font-weight: 900;
        margin: 0 0 0.3rem 0;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        text-shadow: 0 2px 15px rgba(0,0,0,0.3);
    }

    .tv-header-left p {
        color: rgba(255,255,255,0.9);
        margin: 0;
        font-size: 0.95rem;
    }

    .tv-badge {
        background: rgba(255,255,255,0.25);
        color: white;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.3);
    }

    .tv-header-actions {
        display: flex;
        gap: 0.8rem;
        align-items: center;
    }

    .tv-btn-header {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.7rem 1.4rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid transparent;
        cursor: pointer;
        font-size: 0.9rem;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        backdrop-filter: blur(10px);
    }

    .tv-btn-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }

    .tv-btn-header:hover::before { left: 100%; }

    .tv-btn-print {
        background: rgba(255,255,255,0.95);
        color: #667eea;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }

    .tv-btn-print:hover {
        background: white;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .tv-btn-back {
        background: rgba(255,255,255,0.15);
        color: white;
        border-color: rgba(255,255,255,0.3);
    }

    .tv-btn-back:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-3px);
        border-color: rgba(255,255,255,0.5);
    }

    .tv-main-container {
        display: grid;
        grid-template-columns: 1fr 550px;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .tv-form-panel {
        background: var(--surface);
        backdrop-filter: blur(20px);
        border-radius: 18px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid var(--border);
    }

    .tv-form-panel:hover {
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        border-color: rgba(102, 126, 234, 0.3);
    }

    .tv-form-panel .card-header {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-bottom: 2px solid var(--border);
        padding: 1.4rem;
        font-weight: 700;
        color: var(--text);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .tv-form-panel .card-body { 
        padding: 2.2rem; 
        position: relative; 
    }

    .tv-save-indicator {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-size: 0.85rem;
        color: var(--muted);
        transition: all 0.15s ease-in-out;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        background: rgba(102, 126, 234, 0.08);
    }

    .tv-save-indicator.saving { 
        color: #f59e0b;
        background: rgba(245, 158, 11, 0.1);
        animation: pulse 2s infinite;
    }
    
    .tv-save-indicator.saved { 
        color: #10b981;
        background: rgba(16, 185, 129, 0.1);
    }
    
    .tv-save-indicator.unsaved {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.1);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    .tv-preview-panel {
        position: sticky;
        top: 20px;
        height: calc(100vh - 150px);
        display: flex;
        flex-direction: column;
    }

    .tv-preview-container {
        background: var(--surface);
        backdrop-filter: blur(20px);
        border-radius: 18px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid var(--border);
    }

    .tv-preview-container.fullscreen {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        z-index: 9999;
        height: 100vh;
        border-radius: 0;
    }

    .tv-preview-header {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%);
        color: white;
        padding: 1.1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid rgba(255,255,255,0.1);
    }

    .tv-preview-title { 
        font-weight: 800; 
        display: flex; 
        align-items: center; 
        gap: 0.6rem;
        text-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .tv-badge-live {
        background: linear-gradient(135deg, var(--neon-blue), #00ff88);
        color: #0a0e27;
        padding: 0.25rem 0.7rem;
        border-radius: 12px;
        font-size: 0.7rem;
        font-weight: 800;
        animation: pulse-live 2s infinite;
        box-shadow: 0 0 15px rgba(0, 198, 255, 0.5);
    }

    @keyframes pulse-live {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.8; transform: scale(1.05); }
    }

    .tv-preview-controls { display: flex; gap: 0.5rem; }

    .tv-preview-zoom {
        background: rgba(255,255,255,0.15); 
        border: 1px solid rgba(255,255,255,0.2); 
        color: white;
        width: 36px; 
        height: 36px; 
        border-radius: 8px; 
        cursor: pointer; 
        transition: all 0.15s ease-in-out;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }

    .tv-preview-zoom:hover { 
        background: rgba(255,255,255,0.25); 
        transform: scale(1.1);
        border-color: rgba(255,255,255,0.4);
    }

    .tv-preview-scroll-area {
        flex: 1; 
        overflow-y: auto; 
        padding: 1.2rem; 
        background: var(--bg-page);
        scroll-behavior: smooth;
    }

    .tv-preview-scroll-area::-webkit-scrollbar { width: 10px; }
    .tv-preview-scroll-area::-webkit-scrollbar-track { 
        background: var(--border); 
        border-radius: 5px; 
    }
    .tv-preview-scroll-area::-webkit-scrollbar-thumb { 
        background: var(--vias-gradient); 
        border-radius: 5px; 
    }

    .tv-page-indicator {
        text-align: center; 
        padding: 0.7rem; 
        background: linear-gradient(135deg, rgba(254,243,199,0.95) 0%, rgba(252,211,77,0.95) 100%);
        font-size: 0.85rem; 
        font-weight: 700; 
        color: #92400e; 
        border-bottom: 2px solid rgba(251,191,36,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.6rem;
    }

    .tv-page-indicator.warning { 
        animation: shake 0.5s ease-in-out;
        background: linear-gradient(135deg, rgba(254,202,202,0.95) 0%, rgba(252,165,165,0.95) 100%);
        color: #991b1b;
        border-color: rgba(239,68,68,0.5);
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-6px); }
        75% { transform: translateX(6px); }
    }

    .tv-document-preview {
        width: 100%; 
        margin: 0 auto; 
        transform-origin: top center; 
        transition: transform 0.2s ease;
    }

    .tv-page-carta {
        width: 215.9mm;
        min-height: 279.4mm;
        background: white;
        padding: 5mm 20mm 5mm 20mm;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        font-family: 'Times New Roman', Times, serif;
        font-size: 11pt;
        line-height: 1.6;
        transition: all 0.3s ease;
        position: relative;
        border-radius: 4px;
    }

    .tv-page-carta::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        pointer-events: none;
        box-shadow: inset 0 0 30px rgba(0,0,0,0.03);
        border-radius: 4px;
    }

    .tv-doc-header-img {
        width: 100%;
        height: auto;
        max-height: 90px;
        object-fit: contain;
        margin-bottom: 0.6rem;
    }

    .tv-doc-footer-img {
        width: 100%;
        height: auto;
        max-height: 50px;
        object-fit: contain;
        margin-top: 2.5rem;
    }

    .tv-doc-meta { 
        text-align: right; 
        margin: 1.2rem 0; 
        font-size: 10pt;
        color: #475569;
    }
    
    .tv-doc-recipients { margin: 1.8rem 0; }
    
    .tv-doc-recipient-row { 
        margin-bottom: 0.9rem; 
        display: flex;
        padding: 0.8rem;
        background: rgba(102, 126, 234, 0.05);
        border-left: 4px solid #667eea;
        border-radius: 8px;
    }
    
    .tv-doc-recipient-row.via {
        background: rgba(118, 75, 162, 0.05);
        border-left-color: #764ba2;
    }
    
    .tv-doc-recipient-label { 
        width: 55px; 
        font-weight: bold; 
        flex-shrink: 0;
        color: #1e293b;
        font-size: 11pt;
    }
    
    .tv-doc-recipient-info { 
        flex: 1; 
        line-height: 1.5;
        color: #334155;
        font-size: 11pt;
    }
    
    .tv-doc-recipient-info strong {
        color: #0f172a;
    }
    
    .tv-doc-reference {
        text-align: right;
        font-weight: bold;
        text-decoration: underline;
        margin: 1.8rem 0;
        font-size: 11pt;
        padding: 0.6rem 1rem;
        background: rgba(102, 126, 234, 0.08);
        border-radius: 8px;
        display: inline-block;
        float: right;
    }

    .tv-doc-body { 
        text-align: justify; 
        margin: 1.8rem 0;
        color: #1e293b;
    }
    
    .tv-doc-body p { 
        margin-bottom: 0.9rem; 
        text-indent: 2em; 
    }
    
    .tv-doc-body p:first-of-type { text-indent: 0; }

    .tv-form-label { 
        font-weight: 700; 
        color: var(--text); 
        margin-bottom: 0.5rem; 
        font-size: 0.9rem; 
        display: flex; 
        align-items: center; 
        gap: 0.4rem;
        cursor: help;
    }

    .tv-form-label:hover { color: var(--vias-primary); }

    .tv-form-control, .tv-form-select { 
        border-radius: 10px; 
        border: 2px solid var(--border); 
        padding: 0.7rem 0.9rem; 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.95rem;
        background: var(--surface);
        color: var(--text);
        width: 100%;
    }

    .tv-form-control:focus, .tv-form-select:focus { 
        border-color: var(--vias-primary); 
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15); 
        background: var(--surface);
        outline: none;
    }

    .tv-form-control[readonly] { 
        background: var(--bg-page); 
        cursor: not-allowed;
        opacity: 0.7;
    }

    .tv-section-title {
        font-weight: 800; 
        color: var(--text); 
        margin: 1.8rem 0 1.2rem 0;
        padding: 1rem 1.2rem;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
        border-radius: 12px;
        border-left: 5px solid var(--vias-primary);
        display: flex; 
        align-items: center; 
        gap: 0.6rem;
        cursor: pointer;
        user-select: none;
        transition: all 0.15s ease-in-out;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .tv-section-title:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15) 0%, rgba(118, 75, 162, 0.15) 100%);
        transform: translateX(5px);
        border-left-color: var(--vias-secondary);
    }

    .tv-section-title.collapsed .bi-chevron-down {
        transform: rotate(-90deg);
        transition: all 0.15s ease-in-out;
    }

    .tv-section-content {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        padding: 0 0.5rem;
    }

    .tv-section-content.collapsed {
        max-height: 0;
        padding: 0;
        margin: 0;
        opacity: 0;
    }

    .tv-alert {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.2rem;
        margin-bottom: 1.2rem;
    }

    .tv-alert-info {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15));
        color: #4c51bf;
        border-left: 4px solid var(--vias-primary);
    }

    .tv-via-item {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
        border: 2px solid rgba(102, 126, 234, 0.3);
        border-radius: 14px;
        padding: 1.3rem;
        margin-bottom: 1.2rem;
        animation: slideIn 0.4s ease;
        position: relative;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateX(-25px); }
        to { opacity: 1; transform: translateX(0); }
    }

    .tv-via-item.removing {
        animation: slideOut 0.4s ease forwards;
    }

    @keyframes slideOut {
        from { opacity: 1; transform: translateX(0); }
        to { opacity: 0; transform: translateX(25px); }
    }

    .tv-via-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
        padding-bottom: 0.8rem;
        border-bottom: 2px solid rgba(102, 126, 234, 0.2);
    }

    .tv-via-title {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: 800;
        color: var(--vias-primary);
        font-size: 1rem;
    }

    .tv-via-number {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--vias-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        font-weight: 800;
        box-shadow: 0 4px 12px var(--vias-glow);
    }

    .tv-btn-remove-via {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(220, 38, 38, 0.15));
        border: none;
        color: #ef4444;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .tv-btn-remove-via:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        transform: scale(1.05);
        box-shadow: 0 5px 20px rgba(239, 68, 68, 0.4);
    }

    .tv-btn-add-via {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15));
        border: 2px dashed rgba(102, 126, 234, 0.4);
        color: var(--vias-primary);
        padding: 0.9rem 1.2rem;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: 700;
        width: 100%;
        justify-content: center;
    }

    .tv-btn-add-via:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.25), rgba(118, 75, 162, 0.25));
        border-color: var(--vias-primary);
        color: var(--vias-secondary);
        transform: translateY(-2px);
        box-shadow: 0 5px 20px var(--vias-glow);
    }

    .tv-documentos-container { margin-bottom: 1.2rem; }

    .tv-documento-item {
        display: flex;
        gap: 0.6rem;
        margin-bottom: 0.9rem;
        align-items: center;
        animation: slideIn 0.4s ease;
        background: rgba(102, 126, 234, 0.08);
        padding: 0.8rem;
        border-radius: 10px;
        border: 2px solid rgba(102, 126, 234, 0.2);
    }

    .tv-documento-item.removing {
        animation: slideOut 0.4s ease forwards;
    }

    .tv-btn-add-documento {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.15), rgba(118, 75, 162, 0.15));
        border: 2px dashed rgba(102, 126, 234, 0.4);
        color: var(--vias-primary);
        padding: 0.9rem 1.2rem;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        font-weight: 700;
        width: 100%;
        justify-content: center;
    }

    .tv-btn-add-documento:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.25), rgba(118, 75, 162, 0.25));
        border-color: var(--vias-primary);
        transform: translateY(-2px);
        box-shadow: 0 5px 20px var(--vias-glow);
    }

    .tv-btn-remove-documento {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(220, 38, 38, 0.15));
        border: none;
        color: #ef4444;
        width: 42px;
        height: 42px;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .tv-btn-remove-documento:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
        transform: scale(1.15) rotate(5deg);
        box-shadow: 0 5px 20px rgba(239, 68, 68, 0.4);
    }

    .tv-btn-gradient {
        background: var(--vias-gradient); 
        border: none; 
        color: white; 
        padding: 0.7rem 1.8rem;
        border-radius: 10px; 
        font-weight: 700; 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px var(--vias-glow);
    }

    .tv-btn-gradient::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.6s;
    }

    .tv-btn-gradient:hover::before { left: 100%; }
    
    .tv-btn-gradient:hover { 
        transform: translateY(-3px); 
        box-shadow: 0 8px 25px var(--vias-glow); 
        color: white; 
    }

    .tv-btn-secondary {
        background: var(--bg-page); 
        border: 2px solid var(--border); 
        color: var(--muted); 
        padding: 0.7rem 1.8rem;
        border-radius: 10px; 
        font-weight: 700; 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
    }

    .tv-btn-secondary:hover { 
        background: var(--border); 
        color: var(--text);
        transform: translateY(-3px);
    }

    .tv-page-size-selector {
        background: var(--surface); 
        border-radius: 10px; 
        padding: 0.6rem 1.2rem;
        margin: 0.6rem; 
        border: 2px solid var(--border); 
        font-weight: 700; 
        color: var(--vias-primary);
        cursor: pointer;
        transition: all 0.15s ease-in-out;
    }

    .tv-page-size-selector:hover { 
        border-color: var(--vias-primary);
    }

    @media (max-width: 1200px) {
        .tv-main-container { 
            grid-template-columns: 1fr; 
            gap: 1.5rem;
        }
        .tv-preview-panel { 
            position: static; 
            height: auto; 
        }
        .tv-page-carta { 
            width: 100%; 
            padding: 15mm; 
        }
    }

    @media (max-width: 768px) {
        .tv-page-header {
            padding: 1.2rem;
        }
        .tv-header-content {
            flex-direction: column;
            align-items: flex-start;
        }
        .tv-header-actions {
            width: 100%;
            flex-direction: column;
        }
        .tv-btn-header {
            width: 100%;
            justify-content: center;
        }
        .tv-form-panel .card-body {
            padding: 1.5rem;
        }
    }

    @media print {
        @page {
            size: letter;
            margin: 15mm;
        }
        
        body {
            background: white;
        }
        
        .tv-form-panel, 
        .tv-preview-controls, 
        .tv-section-title, 
        .tv-btn-gradient, 
        .tv-btn-secondary,
        .tv-page-header,
        .tv-header-actions,
        .tv-save-indicator,
        .tv-page-size-selector,
        .tv-page-indicator { 
            display: none !important; 
        }
        
        .tv-main-container { 
            display: block; 
            margin: 0;
            padding: 0;
        }
        
        .tv-preview-panel {
            position: static;
            height: auto;
            width: 100%;
        }
        
        .tv-preview-container {
            box-shadow: none;
            border-radius: 0;
            background: white;
        }
        
        .tv-preview-scroll-area { 
            overflow: visible;
            padding: 0;
            background: white;
        }
        
        .tv-document-preview {
            transform: none !important;
            width: 100%;
        }
        
        .tv-page-carta { 
            box-shadow: none; 
            margin: 0; 
            padding: 0;
            width: 100%;
            min-height: auto;
        }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('contenido'); ?>
<div class="tv-wrapper">
    
    <div class="tv-page-header">
        <div class="tv-header-content">
            <div class="tv-header-left">
                <h2>
                    <i class="bi bi-diagram-3"></i>
                    Crear Trámite por Vías
                    <span class="tv-badge">HOJA DE RUTA</span>
                </h2>
                <p>Trámite con múltiples destinatarios - Hoja de ruta secuencial</p>
            </div>
            
            <div class="tv-header-actions">
                <button type="button" class="tv-btn-header tv-btn-print" onclick="imprimirDocumento()" title="Imprimir documento (Ctrl+P)">
                    <i class="bi bi-printer"></i>
                    <span>Imprimir</span>
                </button>
                <a href="<?php echo e(route('tramites.choose-type')); ?>" class="tv-btn-header tv-btn-back" title="Volver al listado">
                    <i class="bi bi-arrow-left"></i>
                    <span>Volver</span>
                </a>
            </div>
        </div>
    </div>

    <div class="tv-main-container">
        
        <div class="tv-form-panel">
            <div class="card-header">
                <div>
                    <i class="bi bi-pencil-square me-2"></i>
                    Nuevo Trámite por Vías
                </div>
                <div class="tv-save-indicator" id="saveIndicator">
                    <i class="bi bi-circle"></i>
                    <span>Borrador</span>
                </div>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('tramites.store-vias')); ?>" method="POST" enctype="multipart/form-data" id="formTramite" novalidate>
                    <?php echo csrf_field(); ?>
                    
                    <h6 class="tv-section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-info-circle"></i>
                        Datos Generales del Trámite
                        <small class="ms-auto" style="color: var(--muted); font-weight: 500;">Obligatorio</small>
                    </h6>
                    <div class="tv-section-content">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="tv-form-label">
                                    <i class="bi bi-hash"></i> Número CITE *
                                </label>
                                <input type="text" name="numero_cite" id="numero_cite" 
                                       class="tv-form-control" 
                                       value="<?php echo e(old('numero_cite', $numeroCite)); ?>" readonly>
                                <small style="color: var(--muted);">Generado automáticamente</small>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="tv-form-label">
                                    <i class="bi bi-calendar3"></i> Fecha de Emisión *
                                </label>
                                <input type="date" name="fecha_emision" id="fecha_emision" 
                                       class="tv-form-control" 
                                       value="<?php echo e(old('fecha_emision', date('Y-m-d'))); ?>" required>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label class="tv-form-label">
                                    <i class="bi bi-link-45deg"></i> Atención CITE (Ref.)
                                </label>
                                <input type="text" name="referencia" id="referencia" 
                                       class="tv-form-control" 
                                       value="<?php echo e(old('referencia')); ?>" 
                                       placeholder="Ej: SADM-3/LQM/032/2026">
                                <small style="color: var(--muted);">CITE de la nota anterior</small>
                            </div>
                        </div>
                    </div>

                    <h6 class="tv-section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-diagram-3"></i>
                        Hoja de Ruta y Destinatarios
                        <small class="ms-auto" style="color: var(--muted); font-weight: 500;">Obligatorio</small>
                    </h6>
                    <div class="tv-section-content">
                        <div class="tv-alert tv-alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Nota:</strong> Configure el destinatario final y las vías intermedias por las que pasará el trámite.
                        </div>

                        <div class="mb-4">
                            <label class="tv-form-label">
                                <i class="bi bi-person-check"></i> Destinatario Final (A:) *
                            </label>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="tv-form-label" style="font-size: 0.85rem;">Nombre Completo *</label>
                                    <input type="text" name="vias[final][nombre]" id="input_destinatario" 
                                           class="tv-form-control" placeholder="Ej: Abg. Freddy Morales" required>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="tv-form-label" style="font-size: 0.85rem;">Cargo *</label>
                                    <select name="vias[final][cargo]" id="input_cargo" class="tv-form-select" required>
                                        <option value="">Seleccione cargo...</option>
                                        <?php if(isset($cargos) && $cargos->count() > 0): ?>
                                            <?php $__currentLoopData = $cargos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cargo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e(strtoupper($cargo->nombre)); ?>">
                                                    <?php echo e(strtoupper($cargo->nombre)); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <option value="ALCALDE(SA)">ALCALDE(SA)</option>
                                            <option value="SECRETARIO(A) MUNICIPAL">SECRETARIO(A) MUNICIPAL</option>
                                            <option value="DIRECTOR(A)">DIRECTOR(A)</option>
                                            <option value="JEFE DE UNIDAD">JEFE DE UNIDAD</option>
                                            <option value="RESPONSABLE DE UNIDAD">RESPONSABLE DE UNIDAD</option>
                                            <option value="TÉCNICO(A)">TÉCNICO(A)</option>
                                            <option value="ANALISTA">ANALISTA</option>
                                            <option value="ADMINISTRATIVO(A)">ADMINISTRATIVO(A)</option>
                                        <?php endif; ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="tv-form-label" style="font-size: 0.85rem;">Unidad *</label>
                                    <select name="vias[final][unidad]" id="input_unidad" class="tv-form-select" required>
                                        <option value="">Seleccione unidad...</option>
                                        <optgroup label="SECRETARÍAS MUNICIPALES">
                                            <option value="SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS">SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</option>
                                            <option value="SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA">SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA</option>
                                            <option value="SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL">SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL</option>
                                            <option value="SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO">SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO</option>
                                            <option value="SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL">SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL</option>
                                        </optgroup>
                                        <optgroup label="DIRECCIONES">
                                            <option value="DIRECCIÓN DE CONTRATACIONES">DIRECCIÓN DE CONTRATACIONES</option>
                                            <option value="DIRECCIÓN ADMINISTRATIVA">DIRECCIÓN ADMINISTRATIVA</option>
                                            <option value="DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL">DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL</option>
                                            <option value="DIRECCIÓN DEL TESORO MUNICIPAL">DIRECCIÓN DEL TESORO MUNICIPAL</option>
                                            <option value="DIRECCIÓN DE TALENTO HUMANO">DIRECCIÓN DE TALENTO HUMANO</option>
                                            <option value="DIRECCIÓN DE ATENCIÓN CIUDADANA">DIRECCIÓN DE ATENCIÓN CIUDADANA</option>
                                            <option value="UNIDAD DE ARCHIVO CENTRAL">UNIDAD DE ARCHIVO CENTRAL</option>
                                        </optgroup>
                                        <optgroup label="SUB ALCALDÍAS">
                                            <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 1">SUB ALCALDÍA DISTRITO MUNICIPAL 1</option>
                                            <option value="SUB ALCALDÍA DISTRITO MUNICIPAL 2">SUB ALCALDÍA DISTRITO MUNICIPAL 2</option>
                                        </optgroup>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="tv-form-label mb-0">
                                    <i class="bi bi-arrow-right-circle"></i> VÍAS Intermedias
                                </label>
                                <button type="button" class="tv-btn-add-via" onclick="agregarVia()" style="width: auto; padding: 0.6rem 1.2rem;">
                                    <i class="bi bi-plus-circle"></i> Agregar VÍA
                                </button>
                            </div>
                            <div id="contenedor-vias">
                                <!-- Las VÍAS se agregan dinámicamente -->
                            </div>
                            <small style="color: var(--muted); margin-top: 0.5rem; display: block;">
                                <i class="bi bi-info-circle me-1"></i>
                                Las vías intermedias son opcionales. El trámite pasará por cada vía en orden secuencial antes de llegar al destinatario final.
                            </small>
                        </div>
                    </div>

                    <h6 class="tv-section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-card-text"></i>
                        Contenido del Documento
                        <small class="ms-auto" style="color: var(--muted); font-weight: 500;">Obligatorio</small>
                    </h6>
                    <div class="tv-section-content">
                        <div class="mb-3">
                            <label class="tv-form-label">
                                <i class="bi bi-subject"></i> Asunto *
                            </label>
                            <input type="text" name="asunto" id="asunto" 
                                   class="tv-form-control" 
                                   placeholder="Descripción breve del trámite" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="tv-form-label">
                                <i class="bi bi-text-paragraph"></i> Cuerpo del Documento *
                            </label>
                            <textarea name="cuerpo_documento" id="cuerpo_documento" 
                                      class="tv-form-control summernote" rows="10" required></textarea>
                            <small style="color: var(--muted);">
                                <i class="bi bi-info-circle me-1"></i>
                                Usa el editor para agregar tablas, negritas, listas, etc. • Ctrl+S para guardar
                            </small>
                        </div>
                    </div>

                    <h6 class="tv-section-title" onclick="toggleSection(this)">
                        <i class="bi bi-chevron-down"></i>
                        <i class="bi bi-paperclip"></i>
                        Documentos Solicitados
                        <small class="ms-auto" style="color: var(--muted); font-weight: 500;">Obligatorio</small>
                    </h6>
                    <div class="tv-section-content">
                        <div class="mb-3">
                            <label class="tv-form-label">
                                <i class="bi bi-list-check"></i> Lista de Documentos
                            </label>
                            <div id="documentos-container" class="tv-documentos-container">
                                <div class="tv-documento-item">
                                    <input type="text" name="documentos_solicitados[]" class="tv-form-control" 
                                           placeholder="Descripción del documento requerido" required>
                                    <button type="button" class="tv-btn-remove-documento" onclick="eliminarDocumento(this)" title="Eliminar documento">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="button" class="tv-btn-add-documento" onclick="agregarDocumento()">
                                <i class="bi bi-plus-circle"></i>
                                Agregar Documento
                            </button>
                        </div>

                        <div class="mb-4 mt-4">
                            <label class="tv-form-label">
                                <i class="bi bi-file-earmark-contract"></i> Contrato Relacionado
                            </label>
                            <select name="registro_id" class="tv-form-select">
                                <option value="">Seleccione un contrato...</option>
                                <?php $__currentLoopData = $registros; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $registro): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($registro->id); ?>" 
                                            <?php echo e(old('registro_id') == $registro->id ? 'selected' : ''); ?>>
                                        <?php echo e($registro->numero_contrato); ?> - <?php echo e($registro->empresa->nombre ?? 'Sin Empresa'); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <small style="color: var(--muted); margin-top: 0.4rem; display: block;">
                                <i class="bi bi-info-circle me-1"></i>
                                Seleccione el contrato al que está vinculado este trámite (opcional)
                            </small>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-3 pt-3" style="border-top: 2px solid var(--border);">
                        <a href="<?php echo e(route('tramites.choose-type')); ?>" class="tv-btn-secondary">
                            <i class="bi bi-x-circle"></i>
                            <span>Cancelar</span>
                        </a>
                        <button type="submit" class="tv-btn-gradient" id="btnSubmit">
                            <i class="bi bi-check-circle"></i>
                            <span>Registrar Trámite</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="tv-preview-panel">
            <div class="tv-preview-container" id="previewContainer">
                <div class="tv-preview-header">
                    <div class="tv-preview-title">
                        <i class="bi bi-eye"></i>
                        Vista Previa
                        <span class="tv-badge-live">En vivo</span>
                    </div>
                    <div class="tv-preview-controls">
                        <button class="tv-preview-zoom" onclick="zoomPreview(-10)" title="Alejar (Ctrl+-)">
                            <i class="bi bi-zoom-out"></i>
                        </button>
                        <button class="tv-preview-zoom" onclick="resetZoom()" title="Reset (Ctrl+0)">
                            <i class="bi bi-fullscreen"></i>
                        </button>
                        <button class="tv-preview-zoom" onclick="zoomPreview(10)" title="Acercar (Ctrl++)">
                            <i class="bi bi-zoom-in"></i>
                        </button>
                        <button class="tv-preview-zoom" onclick="toggleFullscreen()" title="Pantalla completa (F11)">
                            <i class="bi bi-arrows-fullscreen"></i>
                        </button>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between align-items-center p-2" style="background: var(--bg-page); border-bottom: 2px solid var(--border);">
                    <label class="mb-0 fw-bold ms-2" style="color: var(--vias-primary);">
                        <i class="bi bi-file-earmark-text me-1"></i> Tamaño:
                    </label>
                    <select id="pageSizeSelector" class="tv-page-size-selector" onchange="changePageSize()">
                        <option value="carta" selected>📄 Carta</option>
                        <option value="oficio">📄 Oficio</option>
                        <option value="a4">📄 A4</option>
                    </select>
                </div>
                
                <div class="tv-page-indicator" id="pageIndicator">
                    <i class="bi bi-file-earmark"></i>
                    <span id="pageCount">Página 1 de 1</span>
                </div>
                
                <div class="tv-preview-scroll-area">
                    <div class="tv-document-preview" id="documentPreviewContainer">
                        <div class="tv-page-carta" id="pageA4">
                            
                            <img src="/imagenes/ENCABEZADO_ARIBA.png" 
                                 class="tv-doc-header-img" 
                                 alt="Encabezado Oficial GAMEA"
                                 onerror="this.parentElement.innerHTML='<div class=\'text-center py-3 text-muted\'>📋 Encabezado</div>'">
                            
                            <div class="tv-doc-meta">
                                <div>El Alto, <span id="preview_fecha"><?php echo e(now()->isoFormat('DD [de] MMMM [de] YYYY')); ?></span></div>
                                <div><strong>CITE: <span id="preview_cite"><?php echo e($numeroCite); ?></span></strong></div>
                            </div>
                            
                            <div class="tv-doc-recipients">
                                <div class="tv-doc-recipient-row">
                                    <div class="tv-doc-recipient-label">A:</div>
                                    <div class="tv-doc-recipient-info">
                                        <strong id="preview_destinatario_nombre">NOMBRE DEL DESTINATARIO</strong><br>
                                        <span id="preview_destinatario_cargo">CARGO</span><br>
                                        <strong id="preview_destinatario_unidad">UNIDAD</strong><br>
                                        GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO
                                    </div>
                                </div>
                                
                                <div id="preview-vias-container">
                                    <!-- Se llena dinámicamente -->
                                </div>
                            </div>
                            
                            <div class="tv-doc-reference" id="preview_ref_block" style="display: none;">
                                REF.: EN ATENCIÓN A NOTA CON CITE: <span id="preview_referencia"></span>
                            </div>
                            
                            <div class="tv-doc-body">
                                <p><strong>De mi mayor consideración:</strong></p>
                                <div id="preview_cuerpo">
                                    <p>El contenido del documento aparecerá aquí en tiempo real mientras lo escribe en el formulario...</p>
                                </div>
                                <p>Sin otro particular, me despido de usted atentamente.</p>
                            </div>
                            
                            <div style="height: 150px; margin-top: 2rem;"></div>
                            
                            <img src="/imagenes/ENCABEZADO_BAJA.png" 
                                 class="tv-doc-footer-img" 
                                 alt="Pie de página Oficial GAMEA"
                                 onerror="this.parentElement.innerHTML='<div class=\'text-center py-2 text-muted small\'>🏛️ GAMEA - Archivo Central</div>'">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('js'); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

<script>
let currentZoom = 75;
let hasUnsavedChanges = false;
let autoSaveTimer = null;
let isFullscreen = false;
let viaCount = 0;
let previewUpdateTimeout = null;

$(document).ready(function() {
    $('.summernote').summernote({
        height: 350,
        lang: 'es-ES',
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph', 'height']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'hr']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            onChange: function(contents, $editable) {
                markAsUnsaved();
                debouncedUpdatePreview();
                syncSummernoteToTextarea();
            },
            onInit: function() {
                updatePreview();
            }
        }
    });
    
    updatePreview();
    setupKeyboardShortcuts();
    setupChangeDetection();
    loadSectionPreferences();
    loadPreviewPreferences();
    
    document.getElementById('fecha_emision').addEventListener('change', function() {
        updatePreview();
        markAsUnsaved();
    });
    
    document.getElementById('input_destinatario').addEventListener('input', function() {
        updatePreview();
        markAsUnsaved();
    });
    
    document.getElementById('input_cargo').addEventListener('change', function() {
        updatePreview();
        markAsUnsaved();
    });
    
    document.getElementById('input_unidad').addEventListener('change', function() {
        updatePreview();
        markAsUnsaved();
    });
    
    document.getElementById('referencia').addEventListener('input', function() {
        updatePreview();
        markAsUnsaved();
    });
    
    document.getElementById('asunto').addEventListener('input', function() {
        markAsUnsaved();
    });
});

function syncSummernoteToTextarea() {
    var code = $('.summernote').summernote('code');
    $('#cuerpo_documento').val(code);
}

function toggleSection(element) {
    const content = element.nextElementSibling;
    const icon = element.querySelector('.bi-chevron-down');
    
    content.classList.toggle('collapsed');
    element.classList.toggle('collapsed');
    
    if (icon) {
        if (content.classList.contains('collapsed')) {
            icon.style.transform = 'rotate(-90deg)';
        } else {
            icon.style.transform = 'rotate(0deg)';
        }
    }
    
    const sectionIndex = Array.from(document.querySelectorAll('.tv-section-title')).indexOf(element);
    const isCollapsed = content.classList.contains('collapsed');
    localStorage.setItem('vias_section_state_' + sectionIndex, isCollapsed ? 'collapsed' : 'expanded');
}

function loadSectionPreferences() {
    document.querySelectorAll('.tv-section-title').forEach(function(title, index) {
        const saved = localStorage.getItem('vias_section_state_' + index);
        if (saved === 'collapsed') {
            title.click();
        }
    });
}

function updatePreview() {
    const fechaInput = document.getElementById('fecha_emision').value;
    if (fechaInput) {
        const partes = fechaInput.split('-');
        const fecha = new Date(partes[0], partes[1] - 1, partes[2]);
        const meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 
                       'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
        const fechaFormateada = fecha.getDate() + ' de ' + meses[fecha.getMonth()] + ' de ' + fecha.getFullYear();
        document.getElementById('preview_fecha').textContent = fechaFormateada;
    }
    
    const cite = document.getElementById('numero_cite').value;
    if (cite) {
        document.getElementById('preview_cite').textContent = cite;
    }
    
    const nombre = document.getElementById('input_destinatario').value.trim();
    const cargo = document.getElementById('input_cargo').value;
    const unidad = document.getElementById('input_unidad').value;
    
    if (nombre) {
        document.getElementById('preview_destinatario_nombre').textContent = nombre.toUpperCase();
    } else {
        document.getElementById('preview_destinatario_nombre').textContent = 'NOMBRE DEL DESTINATARIO';
    }
    
    if (cargo) {
        document.getElementById('preview_destinatario_cargo').textContent = cargo;
    } else {
        document.getElementById('preview_destinatario_cargo').textContent = 'CARGO';
    }
    
    if (unidad) {
        document.getElementById('preview_destinatario_unidad').textContent = unidad;
    } else {
        document.getElementById('preview_destinatario_unidad').textContent = 'UNIDAD';
    }
    
    const referencia = document.getElementById('referencia').value.trim();
    const refBlock = document.getElementById('preview_ref_block');
    if (referencia) {
        document.getElementById('preview_referencia').textContent = referencia.toUpperCase();
        refBlock.style.display = 'inline-block';
    } else {
        refBlock.style.display = 'none';
    }
    
    const cuerpoContent = $('.summernote').summernote('code');
    const previewCuerpo = document.getElementById('preview_cuerpo');
    
    if (cuerpoContent && cuerpoContent !== '<p><br></p>' && cuerpoContent.trim() !== '') {
        previewCuerpo.innerHTML = cuerpoContent;
    } else {
        previewCuerpo.innerHTML = '<p>El contenido del documento aparecerá aquí en tiempo real mientras lo escribe en el formulario...</p>';
    }
    
    updateViasPreview();
    
    setTimeout(function() {
        calcularPaginas();
    }, 100);
}

function updateViasPreview() {
    const container = document.getElementById('preview-vias-container');
    container.innerHTML = '';
    
    const vias = document.querySelectorAll('.tv-via-item');
    vias.forEach(function(via) {
        const nombreInput = via.querySelector('input[name*="[nombre]"]');
        const cargoSelect = via.querySelector('select[name*="[cargo]"]');
        const unidadSelect = via.querySelector('select[name*="[unidad]"]');
        
        const nombre = nombreInput ? nombreInput.value.trim() : '';
        const cargo = cargoSelect ? cargoSelect.value : '';
        const unidad = unidadSelect ? unidadSelect.value : '';
        
        if (nombre || cargo || unidad) {
            const viaHTML = 
                '<div class="tv-doc-recipient-row via">' +
                    '<div class="tv-doc-recipient-label">VÍA:</div>' +
                    '<div class="tv-doc-recipient-info">' +
                        '<strong>' + (nombre ? nombre.toUpperCase() : 'NOMBRE') + '</strong><br>' +
                        (cargo || 'CARGO') + '<br>' +
                        (unidad || 'UNIDAD') + '<br>' +
                        'GOBIERNO AUTÓNOMO MUNICIPAL DE EL ALTO' +
                    '</div>' +
                '</div>';
            container.insertAdjacentHTML('beforeend', viaHTML);
        }
    });
}

function debouncedUpdatePreview() {
    if (previewUpdateTimeout) {
        clearTimeout(previewUpdateTimeout);
    }
    previewUpdateTimeout = setTimeout(function() {
        updatePreview();
    }, 300);
}

function calcularPaginas() {
    const page = document.getElementById('pageA4');
    if (!page) return;
    
    const contentHeight = page.scrollHeight;
    const pageSize = document.getElementById('pageSizeSelector').value;
    
    let pageHeight = 0;
    if (pageSize === 'carta') {
        pageHeight = 279.4 * 3.78;
    } else if (pageSize === 'oficio') {
        pageHeight = 355.6 * 3.78;
    } else if (pageSize === 'a4') {
        pageHeight = 297 * 3.78;
    }
    
    const numPaginas = Math.max(1, Math.ceil(contentHeight / pageHeight));
    const pageCount = document.getElementById('pageCount');
    const indicator = document.getElementById('pageIndicator');
    
    if (numPaginas > 1) {
        pageCount.textContent = 'Página 1 de ' + numPaginas;
        indicator.classList.add('warning');
    } else {
        pageCount.textContent = 'Página 1 de 1';
        indicator.classList.remove('warning');
    }
}

function changePageSize() {
    const pageSize = document.getElementById('pageSizeSelector').value;
    const page = document.getElementById('pageA4');
    
    localStorage.setItem('vias_preferredPageSize', pageSize);
    
    if (pageSize === 'carta') {
        page.style.width = '215.9mm';
        page.style.minHeight = '279.4mm';
    } else if (pageSize === 'oficio') {
        page.style.width = '215.9mm';
        page.style.minHeight = '355.6mm';
    } else if (pageSize === 'a4') {
        page.style.width = '210mm';
        page.style.minHeight = '297mm';
    }
    
    setTimeout(function() {
        calcularPaginas();
    }, 100);
}

function zoomPreview(delta) {
    currentZoom = Math.max(50, Math.min(120, currentZoom + delta));
    const page = document.getElementById('pageA4');
    page.style.transform = 'scale(' + (currentZoom / 100) + ')';
    
    localStorage.setItem('vias_previewZoom', currentZoom);
}

function resetZoom() {
    currentZoom = 75;
    const page = document.getElementById('pageA4');
    page.style.transform = 'scale(' + (currentZoom / 100) + ')';
    localStorage.setItem('vias_previewZoom', currentZoom);
}

function toggleFullscreen() {
    const container = document.getElementById('previewContainer');
    const btn = container.querySelector('.tv-preview-zoom[onclick="toggleFullscreen()"]');
    
    isFullscreen = !isFullscreen;
    container.classList.toggle('fullscreen', isFullscreen);
    
    if (btn) {
        btn.innerHTML = isFullscreen ? '<i class="bi bi-arrows-angle-contract"></i>' : '<i class="bi bi-arrows-fullscreen"></i>';
    }
}

function imprimirDocumento() {
    Swal.fire({
        title: '¿Imprimir documento?',
        text: 'Se abrirá el diálogo de impresión del navegador',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-printer"></i> Imprimir',
        cancelButtonText: 'Cancelar'
    }).then(function(result) {
        if (result.isConfirmed) {
            window.print();
        }
    });
}

function agregarVia() {
    viaCount++;
    const container = document.getElementById('contenedor-vias');
    
    const viaHTML = 
    '<div class="tv-via-item" id="via-' + viaCount + '">' +
        '<div class="tv-via-header">' +
            '<div class="tv-via-title">' +
                '<span class="tv-via-number">' + viaCount + '</span>' +
                'VÍA ' + viaCount +
            '</div>' +
            '<button type="button" class="tv-btn-remove-via" onclick="eliminarVia(' + viaCount + ')">' +
                '<i class="bi bi-trash"></i> Eliminar' +
            '</button>' +
        '</div>' +
        '<div class="row">' +
            '<div class="col-md-4 mb-2">' +
                '<label class="tv-form-label small">Nombre Completo *</label>' +
                '<input type="text" name="vias[' + viaCount + '][nombre]" class="tv-form-control via-input" placeholder="Ej: Abg. Freddy Morales">' +
            '</div>' +
            '<div class="col-md-4 mb-2">' +
                '<label class="tv-form-label small">Cargo *</label>' +
                '<select name="vias[' + viaCount + '][cargo]" class="tv-form-select via-input">' +
                    '<option value="">Seleccione cargo...</option>' +
                    '<option value="ALCALDE(SA)">ALCALDE(SA)</option>' +
                    '<option value="SECRETARIO(A) MUNICIPAL">SECRETARIO(A) MUNICIPAL</option>' +
                    '<option value="DIRECTOR(A)">DIRECTOR(A)</option>' +
                    '<option value="JEFE DE UNIDAD">JEFE DE UNIDAD</option>' +
                    '<option value="RESPONSABLE DE UNIDAD">RESPONSABLE DE UNIDAD</option>' +
                    '<option value="TÉCNICO(A)">TÉCNICO(A)</option>' +
                    '<option value="ANALISTA">ANALISTA</option>' +
                    '<option value="ADMINISTRATIVO(A)">ADMINISTRATIVO(A)</option>' +
                '</select>' +
            '</div>' +
            '<div class="col-md-4 mb-2">' +
                '<label class="tv-form-label small">Unidad *</label>' +
                '<select name="vias[' + viaCount + '][unidad]" class="tv-form-select via-input">' +
                    '<option value="">Seleccione unidad...</option>' +
                    '<optgroup label="SECRETARÍAS MUNICIPALES">' +
                        '<option value="SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS">SECRETARÍA MUNICIPAL DE ADMINISTRACIÓN Y FINANZAS</option>' +
                        '<option value="SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA">SECRETARÍA MUNICIPAL DE INFRAESTRUCTURA PÚBLICA</option>' +
                        '<option value="SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL">SECRETARÍA MUNICIPAL DE GESTIÓN INSTITUCIONAL</option>' +
                        '<option value="SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO">SECRETARÍA MUNICIPAL DE DESARROLLO ECONÓMICO</option>' +
                        '<option value="SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL">SECRETARÍA MUNICIPAL DE DESARROLLO HUMANO Y SOCIAL INTEGRAL</option>' +
                    '</optgroup>' +
                    '<optgroup label="DIRECCIONES">' +
                        '<option value="DIRECCIÓN DE CONTRATACIONES">DIRECCIÓN DE CONTRATACIONES</option>' +
                        '<option value="DIRECCIÓN ADMINISTRATIVA">DIRECCIÓN ADMINISTRATIVA</option>' +
                        '<option value="DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL">DIRECCIÓN DE ADMINISTRACIÓN TRIBUTARIA MUNICIPAL</option>' +
                        '<option value="DIRECCIÓN DEL TESORO MUNICIPAL">DIRECCIÓN DEL TESORO MUNICIPAL</option>' +
                        '<option value="DIRECCIÓN DE TALENTO HUMANO">DIRECCIÓN DE TALENTO HUMANO</option>' +
                        '<option value="DIRECCIÓN DE ATENCIÓN CIUDADANA">DIRECCIÓN DE ATENCIÓN CIUDADANA</option>' +
                        '<option value="UNIDAD DE ARCHIVO CENTRAL">UNIDAD DE ARCHIVO CENTRAL</option>' +
                    '</optgroup>' +
                    '<optgroup label="SUB ALCALDÍAS">' +
                        '<option value="SUB ALCALDÍA DISTRITO MUNICIPAL 1">SUB ALCALDÍA DISTRITO MUNICIPAL 1</option>' +
                        '<option value="SUB ALCALDÍA DISTRITO MUNICIPAL 2">SUB ALCALDÍA DISTRITO MUNICIPAL 2</option>' +
                    '</optgroup>' +
                '</select>' +
            '</div>' +
        '</div>' +
    '</div>';
    
    container.insertAdjacentHTML('beforeend', viaHTML);
    
    const viaElement = document.getElementById('via-' + viaCount);
    viaElement.querySelectorAll('.via-input').forEach(function(input) {
        input.addEventListener('input', function() {
            updatePreview();
            markAsUnsaved();
        });
        input.addEventListener('change', function() {
            updatePreview();
            markAsUnsaved();
        });
    });
    
    markAsUnsaved();
    
    Swal.fire({
        icon: 'success',
        title: 'VÍA agregada',
        text: 'Complete los datos de la VÍA ' + viaCount,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000
    });
}

function eliminarVia(id) {
    const via = document.getElementById('via-' + id);
    if (!via) return;
    
    const nombreInput = via.querySelector('input[name*="[nombre]"]');
    const nombre = nombreInput ? nombreInput.value.trim() : '';
    
    Swal.fire({
        title: '¿Eliminar VÍA?',
        text: nombre ? '¿Está seguro de eliminar la VÍA de "' + nombre + '"?' : '¿Está seguro de eliminar esta VÍA?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i>Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then(function(result) {
        if (result.isConfirmed) {
            via.classList.add('removing');
            setTimeout(function() {
                via.remove();
                updatePreview();
                markAsUnsaved();
                
                Swal.fire({
                    icon: 'success',
                    title: 'VÍA eliminada',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1500
                });
            }, 400);
        }
    });
}

function agregarDocumento() {
    const container = document.getElementById('documentos-container');
    const div = document.createElement('div');
    div.className = 'tv-documento-item';
    div.innerHTML = 
        '<input type="text" name="documentos_solicitados[]" class="tv-form-control" ' +
               'placeholder="Descripción del documento requerido" required>' +
        '<button type="button" class="tv-btn-remove-documento" onclick="eliminarDocumento(this)" title="Eliminar documento">' +
            '<i class="bi bi-trash"></i>' +
        '</button>';
    container.appendChild(div);
    
    div.querySelector('input').addEventListener('input', function() {
        markAsUnsaved();
    });
    
    markAsUnsaved();
}

function eliminarDocumento(button) {
    const items = document.querySelectorAll('.tv-documento-item');
    
    if (items.length <= 1) {
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: 'Debe haber al menos un documento solicitado',
            confirmButtonColor: '#667eea'
        });
        return;
    }
    
    const item = button.closest('.tv-documento-item');
    
    Swal.fire({
        title: '¿Eliminar documento?',
        text: '¿Está seguro de eliminar este documento de la lista?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-trash me-1"></i>Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then(function(result) {
        if (result.isConfirmed) {
            item.classList.add('removing');
            setTimeout(function() {
                item.remove();
                markAsUnsaved();
            }, 400);
        }
    });
}

function markAsUnsaved() {
    hasUnsavedChanges = true;
    updateSaveIndicator('unsaved');
    
    if (autoSaveTimer) {
        clearTimeout(autoSaveTimer);
    }
    autoSaveTimer = setTimeout(autoSave, 30000);
}

function markAsSaved() {
    hasUnsavedChanges = false;
    updateSaveIndicator('saved');
}

function updateSaveIndicator(state) {
    const indicator = document.getElementById('saveIndicator');
    if (!indicator) return;
    
    const icon = indicator.querySelector('i');
    const text = indicator.querySelector('span');
    
    indicator.className = 'tv-save-indicator';
    
    switch(state) {
        case 'saving':
            indicator.classList.add('saving');
            icon.className = 'bi bi-hourglass-split';
            text.textContent = 'Guardando...';
            break;
        case 'saved':
            indicator.classList.add('saved');
            icon.className = 'bi bi-check-circle-fill';
            text.textContent = 'Guardado';
            break;
        case 'unsaved':
            indicator.classList.add('unsaved');
            icon.className = 'bi bi-circle';
            text.textContent = 'Sin guardar';
            break;
        default:
            icon.className = 'bi bi-circle';
            text.textContent = 'Borrador';
    }
}

function autoSave() {
    if (!hasUnsavedChanges) return;
    
    updateSaveIndicator('saving');
    
    setTimeout(function() {
        markAsSaved();
        Swal.fire({
            icon: 'success',
            title: 'Guardado automático',
            text: 'Los cambios se han guardado localmente',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2000
        });
    }, 1000);
}

function setupChangeDetection() {
    const form = document.getElementById('formTramite');
    if (form) {
        form.addEventListener('input', function() {
            markAsUnsaved();
        });
        form.addEventListener('change', function() {
            markAsUnsaved();
        });
    }
    
    window.addEventListener('beforeunload', function(e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
}

function setupKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            if (hasUnsavedChanges) {
                autoSave();
            }
            return false;
        }
        
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            imprimirDocumento();
            return false;
        }
        
        if ((e.ctrlKey || e.metaKey) && e.key === '0') {
            e.preventDefault();
            resetZoom();
            return false;
        }
        
        if ((e.ctrlKey || e.metaKey) && (e.key === '+' || e.key === '=')) {
            e.preventDefault();
            zoomPreview(10);
            return false;
        }
        
        if ((e.ctrlKey || e.metaKey) && e.key === '-') {
            e.preventDefault();
            zoomPreview(-10);
            return false;
        }
        
        if (e.key === 'F11') {
            e.preventDefault();
            toggleFullscreen();
            return false;
        }
        
        if (e.key === 'Escape' && isFullscreen) {
            toggleFullscreen();
        }
    });
}

function loadPreviewPreferences() {
    const savedZoom = localStorage.getItem('vias_previewZoom');
    const savedSize = localStorage.getItem('vias_preferredPageSize');
    
    if (savedZoom) {
        currentZoom = parseInt(savedZoom);
        const page = document.getElementById('pageA4');
        if (page) {
            page.style.transform = 'scale(' + (currentZoom / 100) + ')';
        }
    }
    
    if (savedSize) {
        const selector = document.getElementById('pageSizeSelector');
        if (selector) {
            selector.value = savedSize;
            changePageSize();
        }
    }
}

function validarFormulario() {
    const numeroCite = document.getElementById('numero_cite').value.trim();
    const fechaEmision = document.getElementById('fecha_emision').value;
    const destinatarioNombre = document.getElementById('input_destinatario').value.trim();
    const destinatarioCargo = document.getElementById('input_cargo').value;
    const destinatarioUnidad = document.getElementById('input_unidad').value;
    const asunto = document.getElementById('asunto').value.trim();
    
    syncSummernoteToTextarea();
    const cuerpoDocumento = $('#cuerpo_documento').val();
    
    if (!numeroCite) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'El número CITE es obligatorio', 
            confirmButtonColor: '#667eea' 
        });
        document.getElementById('numero_cite').focus();
        return false;
    }
    
    if (!fechaEmision) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'La fecha de emisión es obligatoria', 
            confirmButtonColor: '#667eea' 
        });
        document.getElementById('fecha_emision').focus();
        return false;
    }
    
    if (!destinatarioNombre) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'El nombre del destinatario final es obligatorio', 
            confirmButtonColor: '#667eea' 
        });
        document.getElementById('input_destinatario').focus();
        return false;
    }
    
    if (!destinatarioCargo) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'El cargo del destinatario final es obligatorio', 
            confirmButtonColor: '#667eea' 
        });
        document.getElementById('input_cargo').focus();
        return false;
    }
    
    if (!destinatarioUnidad) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'La unidad del destinatario final es obligatoria', 
            confirmButtonColor: '#667eea' 
        });
        document.getElementById('input_unidad').focus();
        return false;
    }
    
    const vias = document.querySelectorAll('.tv-via-item');
    for (let i = 0; i < vias.length; i++) {
        const via = vias[i];
        const nombreInput = via.querySelector('input[name*="[nombre]"]');
        const cargoSelect = via.querySelector('select[name*="[cargo]"]');
        const unidadSelect = via.querySelector('select[name*="[unidad]"]');
        
        const nombre = nombreInput ? nombreInput.value.trim() : '';
        const cargo = cargoSelect ? cargoSelect.value : '';
        const unidad = unidadSelect ? unidadSelect.value : '';
        
        if (nombre || cargo || unidad) {
            if (!nombre) {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'VÍA Incompleta', 
                    text: 'La VÍA ' + (i + 1) + ' requiere el nombre completo', 
                    confirmButtonColor: '#667eea' 
                });
                if (nombreInput) nombreInput.focus();
                return false;
            }
            if (!cargo) {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'VÍA Incompleta', 
                    text: 'La VÍA ' + (i + 1) + ' requiere seleccionar un cargo', 
                    confirmButtonColor: '#667eea' 
                });
                if (cargoSelect) cargoSelect.focus();
                return false;
            }
            if (!unidad) {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'VÍA Incompleta', 
                    text: 'La VÍA ' + (i + 1) + ' requiere seleccionar una unidad', 
                    confirmButtonColor: '#667eea' 
                });
                if (unidadSelect) unidadSelect.focus();
                return false;
            }
        }
    }
    
    if (!asunto) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'El asunto es obligatorio', 
            confirmButtonColor: '#667eea' 
        });
        document.getElementById('asunto').focus();
        return false;
    }
    
    if (!cuerpoDocumento || cuerpoDocumento === '<p><br></p>' || cuerpoDocumento.trim() === '' || cuerpoDocumento.trim().length < 10) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'El cuerpo del documento es obligatorio y debe tener contenido válido', 
            confirmButtonColor: '#667eea' 
        });
        $('.summernote').summernote('focus');
        return false;
    }
    
    const documentos = document.querySelectorAll('input[name="documentos_solicitados[]"]');
    let tieneDocumentoValido = false;
    documentos.forEach(function(doc) {
        if (doc.value.trim()) {
            tieneDocumentoValido = true;
        }
    });
    
    if (!tieneDocumentoValido) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Campo Requerido', 
            text: 'Debe agregar al menos un documento solicitado con descripción', 
            confirmButtonColor: '#667eea' 
        });
        documentos[0].focus();
        return false;
    }
    
    return true;
}

document.getElementById('formTramite').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!validarFormulario()) {
        return false;
    }
    
    const numeroCite = document.getElementById('numero_cite').value.trim();
    const destinatarioNombre = document.getElementById('input_destinatario').value.trim();
    const asunto = document.getElementById('asunto').value.trim();
    const viasCount = document.querySelectorAll('.tv-via-item').length;
    const documentosCount = document.querySelectorAll('input[name="documentos_solicitados[]"]').length;
    
    Swal.fire({
        title: '¿Confirmar registro del trámite?',
        html: 
            '<div class="text-start">' +
                '<p><strong>CITE:</strong> ' + numeroCite + '</p>' +
                '<p><strong>Destinatario Final:</strong> ' + destinatarioNombre.toUpperCase() + '</p>' +
                '<p><strong>VÍAS Intermedias:</strong> ' + viasCount + '</p>' +
                '<p><strong>Asunto:</strong> ' + asunto + '</p>' +
                '<p><strong>Documentos:</strong> ' + documentosCount + '</p>' +
            '</div>',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#667eea',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="bi bi-check-circle me-1"></i>Sí, registrar trámite',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    }).then(function(result) {
        if (result.isConfirmed) {
            const btn = document.getElementById('btnSubmit');
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Registrando...';
            
            Swal.fire({
                title: 'Registrando trámite...',
                text: 'Por favor espere un momento',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });
            
            hasUnsavedChanges = false;
            
            document.getElementById('formTramite').submit();
        }
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app-moderno', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\User\sistema-actas\resources\views/tramites/create.blade.php ENDPATH**/ ?>