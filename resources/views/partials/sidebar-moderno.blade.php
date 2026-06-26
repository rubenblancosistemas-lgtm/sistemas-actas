<nav class="sidebar-modern" id="sidebar">
    <!-- Header con Logo -->
    <div class="sidebar-header">
        <a href="{{ route('dashboard') }}" class="brand-logo">
            <div class="brand-icon-box">
                <i class="bi bi-grid-fill"></i>
            </div>
            <div class="brand-text">
                <h5>UACGAMEA</h5>
                <small>Panel Administrativo</small>
            </div>
        </a>
        <button class="sidebar-toggle-btn" id="sidebarToggle">
            <i class="bi bi-chevron-double-left"></i>
        </button>
    </div>

    <!-- Cuerpo del Menú -->
    <div class="sidebar-body">
        
        <!-- Sección: Sistema Archivo -->
        <div class="menu-section-title">Sistema Archivo</div>
        <a href="{{ route('dashboard') }}" class="sidebar-menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 menu-icon"></i>
            <span class="menu-text">Plantilla Principal</span>
            <i class="bi bi-grid-3x3-gap-fill menu-arrow"></i>
        </a>

        <!-- Sección: Gestión de Contratos -->
        <div class="menu-section-title">Gestión de Contratos</div>
        <a href="{{ route('registros.index') }}" class="sidebar-menu-item {{ request()->routeIs('registros.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text menu-icon"></i>
            <span class="menu-text">Registro de Contratos</span>
            <i class="bi bi-chevron-right menu-arrow"></i>
        </a>

        <!-- Sección: Sistemas -->
        <div class="menu-section-title">Sistemas</div>
        
        <!-- Menú con Desplegable: Gestión de Usuarios -->
        <a href="{{ route('users.index') }}" class="sidebar-menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill menu-icon"></i>
            <span class="menu-text">Gestión de Usuarios</span>
        </a>

        <!-- Menú con Desplegable: Roles y Permisos -->
        <a href="#submenuRoles" data-bs-toggle="collapse" class="sidebar-menu-item" aria-expanded="false">
            <i class="bi bi-shield-lock-fill menu-icon"></i>
            <span class="menu-text">Roles y Permisos</span>
            <i class="bi bi-chevron-down menu-arrow"></i>
        </a>
        <div class="collapse" id="submenuRoles">
            <ul class="submenu-list">
                <li><a href="#" class="submenu-item">Ver Roles</a></li>
                <li><a href="#" class="submenu-item">Asignar Permisos</a></li>
            </ul>
        </div>

        <!-- Sección: Reportes -->
        <div class="menu-section-title">Reportes</div>
        <a href="{{ route('historial.index') }}" class="sidebar-menu-item {{ request()->routeIs('historial.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill menu-icon"></i>
            <span class="menu-text">Historial de Impresiones</span>
            <i class="bi bi-chevron-right menu-arrow"></i>
        </a>

        <!-- SECCION: LISTADO DE TRAMITES -->
        <div class="menu-section-title">Listado de Tramites</div>
        <a href="{{ route('tramites.index') }}" class="sidebar-menu-item {{ request()->routeIs('tramites.*') ? 'active' : '' }}">
            <i class="bi bi-card-list menu-icon"></i>
            <span class="menu-text">Listado de Tramites</span>
            <i class="bi bi-chevron-right menu-arrow"></i>
        </a>

    </div>

    <!-- Footer con Perfil de Usuario -->
    <div class="sidebar-footer">
        <div class="user-profile">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="User" class="user-avatar">
            <div class="user-info">
                <h6>{{ Auth::user()->name }}</h6>
                <small>{{ Auth::user()->email }}</small>
            </div>
        </div>
        
        <a href="{{ route('logout') }}" class="btn-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-left"></i> Cerrar sesión
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>
</nav>