<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema Actas UAC')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    @yield('css')
    
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-width: 280px;
            --sidebar-item-bg: rgba(255, 255, 255, 0.03);
            --sidebar-item-hover: rgba(255, 255, 255, 0.08);
            --sidebar-active-bg: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            --text-primary: #ffffff;
            --text-secondary: #94a3b8;
            --transition-speed: 0.3s;
        }

        .sidebar-modern {
            width: var(--sidebar-width);
            height: 100vh;
            background-color: var(--sidebar-bg);
            color: var(--text-primary);
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            transition: all var(--transition-speed) ease;
            z-index: 1000;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.2);
            overflow-y: auto;
        }

        .sidebar-modern::-webkit-scrollbar { width: 6px; }
        .sidebar-modern::-webkit-scrollbar-track { background: transparent; }
        .sidebar-modern::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 3px; }

        .sidebar-header {
            padding: 25px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
        }

        .brand-icon-box {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .brand-text h5 { margin: 0; font-size: 1.1rem; font-weight: 700; letter-spacing: 0.5px; }
        .brand-text small { font-size: 0.75rem; color: var(--text-secondary); opacity: 0.8; }

        .sidebar-toggle-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle-btn:hover { background: rgba(255, 255, 255, 0.2); }

        .sidebar-body { flex: 1; padding: 20px 15px; overflow-y: auto; }

        .menu-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--text-secondary);
            margin-bottom: 12px;
            margin-top: 25px;
            font-weight: 600;
            padding-left: 10px;
        }
        
        .menu-section-title:first-child { margin-top: 0; }

        .sidebar-menu-item {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-secondary);
            transition: all 0.2s ease;
            position: relative;
            background: transparent;
            border: 1px solid transparent;
        }

        .sidebar-menu-item:hover {
            background: var(--sidebar-item-hover);
            color: white;
            transform: translateX(4px);
        }

        .sidebar-menu-item.active {
            background: var(--sidebar-active-bg);
            color: white;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .menu-icon { font-size: 1.2rem; margin-right: 15px; width: 24px; text-align: center; }
        .menu-text { font-size: 0.9rem; font-weight: 500; flex: 1; }
        .menu-arrow { font-size: 0.8rem; transition: transform 0.2s; }
        .sidebar-menu-item[aria-expanded="true"] .menu-arrow { transform: rotate(180deg); }

        .submenu-list { list-style: none; padding: 0; margin: 5px 0 10px 0; }
        .submenu-item {
            display: block;
            padding: 8px 15px 8px 54px;
            color: var(--text-secondary);
            font-size: 0.85rem;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.2s;
        }
        .submenu-item:hover { color: white; background: rgba(255, 255, 255, 0.05); }
        .submenu-item.active { color: #60a5fa; }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            background: rgba(0, 0, 0, 0.2);
        }

        .user-profile { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255, 255, 255, 0.2); }
        .user-info h6 { margin: 0; font-size: 0.9rem; font-weight: 600; color: white; }
        .user-info small { font-size: 0.75rem; color: var(--text-secondary); }

        .btn-logout {
            width: 100%;
            padding: 10px;
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: 0.2s;
        }
        .btn-logout:hover { background: rgba(239, 68, 68, 0.25); color: #ef4444; }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 0;
            transition: margin-left var(--transition-speed) ease;
            min-height: 100vh;
        }

        @media (max-width: 768px) {
            .sidebar-modern { margin-left: calc(-1 * var(--sidebar-width)); }
            .sidebar-modern.show { margin-left: 0; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

    @include('partials.sidebar-moderno')

    <div class="main-content">
        @yield('contenido')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            const overlay = document.getElementById('sidebarOverlay');

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    if (overlay) overlay.classList.toggle('show');
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                });
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            @if(session('success'))
                Swal.fire({ title: '¡Éxito!', text: '{{ session('success') }}', icon: 'success', confirmButtonColor: '#2563eb' });
            @endif
            @if(session('error'))
                Swal.fire({ title: 'Error', text: '{{ session('error') }}', icon: 'error', confirmButtonColor: '#2563eb' });
            @endif
            @if($errors->any())
                Swal.fire({ title: 'Validación', text: '{{ $errors->first() }}', icon: 'warning', confirmButtonColor: '#2563eb' });
            @endif
        });
    </script>
    
    @yield('js')
    
    <div id="sidebarOverlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999;"></div>
</body>
</html>