@section('navbar-nav-right')
    <!-- User Menu -->
    <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" class="user-image img-circle elevation0" alt="{{ Auth::user()->name }}">
            <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <li class="user-footer">
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>
            <li class="user-footer" style="border-top: 1px solid rgba(0,0,0,0.1); padding-top: 10px;">
                <a href="#" id="themeToggle" class="theme-toggle-link" title="Cambiar tema">
                    <i class="bi bi-moon-fill"></i> Modo Oscuro
                </a>
            </li>
        </ul>
    </li>
@endsection

<style>
    /* Estilo del toggle en dropdown */
    .theme-toggle-link {
        font-size: 1rem !important;
        transition: all 0.3s ease !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: inherit !important;
        text-decoration: none;
        width: 100%;
        padding: 0.5rem 1rem;
    }
    
    .theme-toggle-link:hover {
        opacity: 0.7;
        text-decoration: none;
        background: rgba(59, 130, 246, 0.1);
    }
    
    body.dark-mode .theme-toggle-link {
        color: #f1f5f9 !important;
    }
</style>
