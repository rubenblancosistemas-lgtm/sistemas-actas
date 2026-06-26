@extends('adminlte::page')

@section('title', 'Sistema Actas UAC')

@include('layouts.navbar')

@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark-mode.css') }}">
    
    <!-- 🎨 ESTILOS ESPECÍFICOS DE ADMINLTE -->
    <style>
        /* ==================== SIDEBAR STYLES ==================== */
        
        /* Fondo oscuro del sidebar */
        .main-sidebar {
            background: #0f172a !important;
            border-right: none !important;
        }

        /* Header del sidebar (Logo) */
        .brand-link {
            background: #0f172a !important;
            border-bottom: 1px solid rgba(255,255,255,0.05) !important;
            padding: 20px 15px !important;
            height: 75px !important;
        }
        .brand-text {
            color: #fff !important;
            font-weight: 700 !important;
            font-size: 1.1rem !important;
            letter-spacing: 0.5px !important;
        }
        .brand-image {
            width: 40px !important;
            height: 40px !important;
            border-radius: 10px !important;
            background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
            box-shadow: 0 4px 12px rgba(59,130,246,0.4) !important;
        }

        /* Items del menú */
        .nav-sidebar .nav-item .nav-link {
            color: #94a3b8 !important;
            border-radius: 12px !important;
            margin: 4px 10px !important;
            padding: 10px 14px !important;
            transition: all 0.2s ease !important;
            font-weight: 500 !important;
        }
        .nav-sidebar .nav-item .nav-link:hover {
            background: rgba(255,255,255,0.08) !important;
            color: #fff !important;
            transform: translateX(4px) !important;
        }
        .nav-sidebar .nav-item.menu-open > .nav-link,
        .nav-sidebar .nav-item > .nav-link.active {
            background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(59,130,246,0.4) !important;
        }
        .nav-sidebar .nav-link > .nav-icon {
            font-size: 1.2rem !important;
            margin-right: 12px !important;
            color: inherit !important;
        }
        .nav-sidebar .nav-link p {
            margin: 0 !important;
            font-size: 0.9rem !important;
        }

        /* Secciones / Headers del menú */
        .nav-sidebar .nav-header {
            color: #64748b !important;
            font-size: 0.7rem !important;
            text-transform: uppercase !important;
            letter-spacing: 1.2px !important;
            padding: 15px 20px 5px !important;
            font-weight: 600 !important;
            margin-top: 10px !important;
        }

        /* Submenús (treeview) */
        .nav-treeview .nav-link {
            padding-left: 30px !important;
            border-radius: 8px !important;
            font-size: 0.85rem !important;
        }

        /* Panel de usuario inferior */
        .user-panel {
            background: rgba(0,0,0,0.2) !important;
            border-top: 1px solid rgba(255,255,255,0.05) !important;
            padding: 15px !important;
        }
        .user-panel .image img {
            border-radius: 50% !important;
            border: 2px solid rgba(255,255,255,0.2) !important;
        }
        .user-panel .info a {
            color: #fff !important;
            font-weight: 600 !important;
        }
        .user-panel .info span, .user-panel .info small {
            color: #94a3b8 !important;
        }
        .user-panel a.btn {
            color: #f87171 !important;
            background: rgba(239,68,68,0.15) !important;
            border: 1px solid rgba(239,68,68,0.3) !important;
            border-radius: 8px !important;
            width: 100% !important;
            text-align: center !important;
            margin-top: 10px !important;
            padding: 8px !important;
        }
        .user-panel a.btn:hover {
            background: rgba(239,68,68,0.25) !important;
            color: #ef4444 !important;
        }

        /* ==================== DARK MODE BUTTON ==================== */
        #toggleDarkMode {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            background: rgba(59, 130, 246, 0.1) !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            margin: 4px 10px !important;
            transition: all 0.3s ease !important;
            cursor: pointer !important;
            text-decoration: none !important;
            color: #94a3b8 !important;
        }

        #toggleDarkMode:hover {
            background: rgba(59, 130, 246, 0.2) !important;
            color: #fff !important;
            transform: translateX(4px) !important;
        }

        #toggleDarkMode p {
            margin: 0 !important;
            font-size: 0.9rem !important;
            font-weight: 500 !important;
        }

        #darkModeIcon {
            font-size: 1.2rem !important;
            margin-right: 12px !important;
            color: inherit !important;
        }

        /* Dark mode state */
        body.dark-mode #toggleDarkMode {
            background: rgba(101, 163, 255, 0.15) !important;
            color: #60a5fa !important;
        }

        body.dark-mode #toggleDarkMode:hover {
            background: rgba(101, 163, 255, 0.25) !important;
            color: #93c5fd !important;
        }

        /* ==================== SWEETALERT2 CUSTOM ==================== */
        .swal2-popup {
            font-size: 0.95rem !important;
            border-radius: 16px !important;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3) !important;
        }

        .swal2-toast {
            border-radius: 12px !important;
            padding: 12px 16px !important;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15) !important;
            font-size: 0.9rem !important;
        }

        .swal2-title {
            font-weight: 700 !important;
            font-size: 1.2rem !important;
            margin-bottom: 10px !important;
        }

        .swal2-html-container {
            font-size: 0.95rem !important;
        }

        .swal2-confirm {
            border-radius: 8px !important;
            padding: 10px 24px !important;
            font-weight: 600 !important;
            margin: 0 8px !important;
        }

        .swal2-cancel {
            border-radius: 8px !important;
            padding: 10px 24px !important;
            font-weight: 600 !important;
            margin: 0 8px !important;
        }

        .swal2-icon {
            margin: 24px auto !important;
        }
        .dataTables_wrapper .dadtaTable_filter input{
            border-radius: 8px !important;
            border: 1px solid #dee2e6 !important;
            padding: 0.375rem 0.75rem !important;
            width: 100% !important;
            max-width: 200px !important;
         }
        .dataTables_wrapper .dataTables_length select{
            border-radius: 8px !important;
            border: 1px solid #dee2e6 !important;
            padding: 0.375rem 2rem 0.375rem !important;
         }
        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 252, 0.05) !important;
            cursor: pointer !important;
        }
        .badge-priority {
            font-size: 0.7rem !important;
            padding: 0.25rem 0.5rem !important;
        }
        .progress-tramite {
            height: 6px !important;
            border-radius: 3px !important;
            margin-top: 4px !important;
        }
        /* vista de targesta en ele movil*/
        @media(max-width: 768px) {
            .table-responsive-stack tr {
                display: flex !important;
                flex-direction: column !important;
                margin-bottom: 1rem !important;
                border: 1px solid #dee2e6 !important;
                border-radius: 8px !important;
                padding: 1rem !important;
            }
            .table-responsive-stack td {
                display: flex !important;
                justify-content: space-between !important;
                padding: 0.5rem 0 !important;
                border: none !important;
            }
            .table-responsive-stack td::before {
                content: attr(data-label) !important;
                font-weight: 600 !important;
                color: #6c757d !important;
            }
            .table-responsive-stack thead {
                display: none !important;
            }
        }


    </style>
@stop

@section('sidebar')
    <div class="sidebar">
        <!-- Panel de Usuario -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" class="img-circle elevation-2" alt="User">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ Auth::user()->name }}</a>
                <small>{{ Auth::user()->email }}</small>
            </div>
        </div>

        <!-- Menú Principal -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                
                <li class="nav-header">Sistema Archivo</li>
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Plantilla Principal</p>
                    </a>
                </li>

                <li class="nav-header">Gestión de Contratos</li>
                <li class="nav-item">
                    <a href="{{ route('registros.index') }}" class="nav-link {{ request()->routeIs('registros.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-file-earmark-text"></i>
                        <p>Registro de Contratos</p>
                    </a>
                </li>

                <li class="nav-header">Sistemas</li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Gestión de Usuarios</p>
                    </a>
                </li>
                
                <!-- ✅ MODO OSCURO - Toggle -->
                <li class="nav-item">
                    <a href="#" class="nav-link" id="toggleDarkMode">
                        <i class="nav-icon bi bi-moon-fill" id="darkModeIcon"></i>
                        <p>Modo Oscuro</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-shield-lock-fill"></i>
                        <p>Roles y Permisos</p>
                        <i class="right bi bi-chevron-down"></i>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-circle nav-icon"></i><p>Ver Roles</p></a></li>
                        <li class="nav-item"><a href="#" class="nav-link"><i class="bi bi-circle nav-icon"></i><p>Asignar Permisos</p></a></li>
                    </ul>
                </li>

                <li class="nav-header">Reportes</li>
                <li class="nav-item">
                    <a href="{{ route('tramites.reportes') }}" class="nav-link {{ request()->routeIs('tramites.reportes') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-graph-up"></i>
                        <p>Estadísticas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('historial.index') }}" class="nav-link {{ request()->routeIs('historial.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-bar-chart-line-fill"></i>
                        <p>Historial de Impresiones</p>
                    </a>
                </li>

                <li class="nav-header">Trámites Documentales</li>
                <li class="nav-item">
                    <a href="{{ route('tramites.reportes') }}" class="nav-link {{ request()->routeIs('tramites.*') && !request()->routeIs('tramites.create') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-journal-text"></i>
                        <p>Listado de Trámites</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('tramites.choose-type') }}" class="nav-link {{ request()->routeIs('tramites.choose-type') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-plus-circle"></i>
                        <p>Registrar Nuevo Trámite</p>
                    </a>
                </li>
                 
            </ul>
        </nav>
    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/dark-mode.js') }}"></script>
    <script>
        // ============================================
        //  CONFIGURACIÓN GLOBAL DE SWEETALERT2
        // ============================================
        const SwalMixin = Swal.mixin({
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#6b7280',
            buttonsStyling: true,
            customClass: {
                confirmButton: 'btn btn-primary mx-2',
                cancelButton: 'btn btn-secondary mx-2'
            }
        });

        // ============================================
        // 🔔 FUNCIONES HELPER PARA NOTIFICACIONES
        // ============================================
        
        // Toast notification (esquina superior derecha)
        function showToast(message, type = 'success') {
            const Toast = SwalMixin.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            const icons = {
                success: 'success',
                error: 'error',
                warning: 'warning',
                info: 'info'
            };

            Toast.fire({
                icon: icons[type] || 'success',
                title: message,
                customClass: {
                    popup: `swal2-toast-${type}`
                }
            });
        }

        // Alerta simple
        function showAlert(message, title = 'Información', type = 'info') {
            SwalMixin.fire({
                title: title,
                text: message,
                icon: type,
                confirmButtonText: 'Entendido'
            });
        }

        // Confirmación
        function confirmAction(message = '¿Estás seguro?', confirmText = 'Sí, continuar') {
            return SwalMixin.fire({
                title: 'Confirmar acción',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: confirmText,
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            });
        }

        // Confirmar eliminación
        function confirmDelete(itemName = 'este elemento') {
            return SwalMixin.fire({
                title: '¿Eliminar registro?',
                html: `¿Estás seguro de eliminar <strong>${itemName}</strong>?<br><br>
                       <span class="text-danger">⚠️ Esta acción no se puede deshacer.</span>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="bi bi-trash me-2"></i>Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            });
        }

        // ============================================
        // 🚨 ALERTAS DE SESIÓN (LARAVEL)
        // ============================================
        document.addEventListener('DOMContentLoaded', () => {
            @if(session('success'))
                showToast('{{ session('success') }}', 'success');
            @endif

            @if(session('error'))
                SwalMixin.fire({
                    title: 'Error',
                    text: '{{ session('error') }}',
                    icon: 'error',
                    confirmButtonColor: '#dc2626'
                });
            @endif

            @if(session('warning'))
                SwalMixin.fire({
                    title: 'Advertencia',
                    text: '{{ session('warning') }}',
                    icon: 'warning',
                    confirmButtonColor: '#f59e0b'
                });
            @endif

            @if(session('info'))
                showToast('{{ session('info') }}', 'info');
            @endif

            // Mostrar errores de validación
            @if($errors->any())
                let errorMessage = '<ul class="mb-0 mt-2">';
                @foreach($errors->all() as $error)
                    errorMessage += '<li>{{ $error }}</li>';
                @endforeach
                errorMessage += '</ul>';

                SwalMixin.fire({
                    title: '⚠️ Error de validación',
                    html: errorMessage,
                    icon: 'warning',
                    confirmButtonColor: '#f59e0b'
                });
            @endif
        });

        // ============================================
        // 🗑️ CONFIRMAR ELIMINACIÓN (Global)
        // ============================================
        function confirmarEliminar(url, itemName = 'este registro') {
            confirmDelete(itemName).then((result) => {
                if (result.isConfirmed) {
                    // Buscar formulario con la URL
                    let form = document.querySelector(`form[action="${url}"]`);
                    
                    if (!form) {
                        // Crear formulario dinámicamente si no existe
                        form = document.createElement('form');
                        form.method = 'POST';
                        form.action = url;
                        form.innerHTML = `
                            @csrf
                            @method('DELETE')
                        `;
                        document.body.appendChild(form);
                    }
                    
                    form.submit();
                }
            });
        }

        // ============================================
        // ✅ VALIDACIÓN DE FORMULARIOS
        // ============================================
        function validateForm(formId, requiredFields = []) {
            const form = document.getElementById(formId);
            if (!form) return true;

            let isValid = true;
            let messages = [];

            requiredFields.forEach(field => {
                const element = form.querySelector(`[name="${field.name}"]`);
                if (!element || !element.value.trim()) {
                    isValid = false;
                    messages.push(`• ${field.label} es obligatorio`);
                }
            });

            if (!isValid) {
                SwalMixin.fire({
                    title: 'Campos requeridos',
                    html: `Por favor complete los siguientes campos:<br><br>${messages.join('<br>')}`,
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
            }

            return isValid;
        }

        // ============================================
        // 💾 CONFIRMAR GUARDADO
        // ============================================
        function confirmSave(message = '¿Desea guardar los cambios?') {
            return SwalMixin.fire({
                title: 'Confirmar guardado',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22c55e',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="bi bi-check-circle me-2"></i>Sí, guardar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            });
        }

        // ============================================
        // 📋 COPIAR AL PORTAPAPELES
        // ============================================
        function copyToClipboard(text, message = 'Copiado al portapapeles') {
            navigator.clipboard.writeText(text).then(() => {
                showToast(message, 'success');
            }).catch(() => {
                showToast('Error al copiar', 'error');
            });
        }

        // ============================================
        // 🔄 CARGANDO / PROGRESO
        // ============================================
        function showLoading(title = 'Procesando...', text = '') {
            SwalMixin.fire({
                title: title,
                text: text,
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }

        function closeLoading() {
            Swal.close();
        }

        //==========================================================
        // DATA TABLES 
        //========================================================

        // Inicializar DataTable en una tabla específica
        function initDataTable(tableId, options = {}) {
            const defaultOptions = {
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
                },
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                order: [[0, 'desc']],
                dom: "<'row'<'col-sm-12'tr>>" +
                     "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'lp>>",
                ...options
            };
            
            return $(tableId).DataTable(defaultOptions);
        }
        
        // Exportar selección a Excel
        function exportSelectionToExcel(tableId, filename = 'export') {
            const table = $(tableId).DataTable();
            table.button('.buttons-excel').trigger();
        }
        
        // Actualizar contador de selección
        function updateSelectionCount(selector = '.check-item', counterId = 'countSeleccionados') {
            const count = document.querySelectorAll(`${selector}:checked`).length;
            const counter = document.getElementById(counterId);
            if (counter) counter.textContent = count;
            return count;
        }

    </script>
@stop

@section('content')
    @yield('contenido')
@stop