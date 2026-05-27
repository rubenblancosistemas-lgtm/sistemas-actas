<style>
    #globalActionLoader {
        position: fixed;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: rgba(3, 7, 18, 0.72);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.28s ease, visibility 0.28s ease;
        z-index: 99999;
    }

    #globalActionLoader.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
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
        color: #e5f7ff;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .action-loader-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at 50% 38%, rgba(34, 211, 238, 0.16), transparent 28%),
            linear-gradient(120deg, transparent 0%, rgba(56, 189, 248, 0.06) 50%, transparent 100%);
        pointer-events: none;
    }

    .action-loader-visual {
        width: 146px;
        height: 146px;
        margin: 0 auto 20px;
        border-radius: 50%;
        display: grid;
        place-items: center;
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
        position: absolute;
        border-radius: 50%;
    }

    .action-loader-ring {
        width: 92px;
        height: 92px;
        background: conic-gradient(from 180deg, rgba(14, 165, 233, 0.08), rgba(56, 189, 248, 1), rgba(14, 165, 233, 0.1));
        animation: loader-spin 1.15s linear infinite;
        filter: drop-shadow(0 0 14px rgba(34, 211, 238, 0.28));
    }

    .action-loader-ring::before {
        content: '';
        inset: 13px;
        background: linear-gradient(145deg, #0a0f1b, #111827);
        box-shadow: inset 0 0 16px rgba(34, 211, 238, 0.12);
    }

    .action-loader-ring::after {
        content: '';
        inset: 0;
        border: 6px solid transparent;
        border-top-color: rgba(125, 211, 252, 0.95);
        border-right-color: rgba(56, 189, 248, 0.75);
        animation: loader-spin-reverse 1.8s linear infinite;
    }

    .action-loader-core {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #67e8f9;
        box-shadow: 0 0 22px rgba(34, 211, 238, 0.8);
        position: relative;
        z-index: 2;
        animation: loader-pulse 1.3s ease-in-out infinite;
    }

    .action-loader-dots {
        position: absolute;
        inset: 18px;
        animation: loader-spin 2.4s linear infinite;
    }

    .action-loader-dots span {
        position: absolute;
        left: 50%;
        top: 50%;
        width: 10px;
        height: 10px;
        margin: -5px;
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
        position: relative;
        z-index: 1;
        font-size: 1.18rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: #f8fdff;
        margin-bottom: 8px;
    }

    .action-loader-detail {
        position: relative;
        z-index: 1;
        color: rgba(203, 236, 255, 0.82);
        font-size: 0.93rem;
        line-height: 1.55;
        margin-bottom: 14px;
    }

    .action-loader-progress {
        position: relative;
        z-index: 1;
        width: 100%;
        height: 6px;
        border-radius: 999px;
        overflow: hidden;
        background: rgba(148, 163, 184, 0.14);
    }

    .action-loader-progress span {
        display: block;
        width: 42%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, rgba(14, 165, 233, 0.16), #38bdf8, #67e8f9);
        box-shadow: 0 0 14px rgba(56, 189, 248, 0.35);
        animation: loader-progress 1.2s ease-in-out infinite;
    }

    body.action-loader-open {
        overflow: hidden;
        cursor: progress;
    }

    @keyframes loader-spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes loader-spin-reverse {
        from { transform: rotate(360deg); }
        to { transform: rotate(0deg); }
    }

    @keyframes loader-pulse {
        0%, 100% { transform: scale(0.9); opacity: 0.82; }
        50% { transform: scale(1.18); opacity: 1; }
    }

    @keyframes loader-progress {
        0% { transform: translateX(-125%); }
        100% { transform: translateX(300%); }
    }

    @media (max-width: 576px) {
        .action-loader-card {
            padding: 24px 20px 20px;
            border-radius: 24px;
        }

        .action-loader-visual {
            width: 124px;
            height: 124px;
        }

        .action-loader-ring {
            width: 80px;
            height: 80px;
        }

        .action-loader-title {
            font-size: 1.05rem;
        }
    }
</style>

<div id="globalActionLoader" aria-hidden="true">
    <div class="action-loader-card" role="status" aria-live="polite" aria-atomic="true">
        <div class="action-loader-visual">
            <div class="action-loader-dots">
                <span style="--i:0"></span>
                <span style="--i:1"></span>
                <span style="--i:2"></span>
                <span style="--i:3"></span>
                <span style="--i:4"></span>
                <span style="--i:5"></span>
                <span style="--i:6"></span>
                <span style="--i:7"></span>
                <span style="--i:8"></span>
                <span style="--i:9"></span>
                <span style="--i:10"></span>
                <span style="--i:11"></span>
            </div>
            <div class="action-loader-ring"></div>
            <div class="action-loader-core"></div>
        </div>
        <div class="action-loader-title" id="globalActionLoaderTitle">Procesando acción</div>
        <div class="action-loader-detail" id="globalActionLoaderDetail">Estamos preparando la operación solicitada.</div>
        <div class="action-loader-progress"><span></span></div>
    </div>
</div>

<script>
    (() => {
        if (window.__actionLoaderInitialized) return;
        window.__actionLoaderInitialized = true;

        const overlay = document.getElementById('globalActionLoader');
        const titleNode = document.getElementById('globalActionLoaderTitle');
        const detailNode = document.getElementById('globalActionLoaderDetail');
        const currentRouteName = @json(optional(request()->route())->getName());
        const routePath = @json('/' . ltrim(request()->path(), '/'));
        let lastTrigger = null;

        const moduleDefinitions = [
            { keys: ['/admin/roles', '/roles'], singular: 'rol', plural: 'roles', module: 'módulo de roles' },
            { keys: ['/admin/permissions', '/admin/permissons', '/permisos', '/permissions'], singular: 'permiso', plural: 'permisos', module: 'módulo de permisos' },
            { keys: ['/admin/activities', '/activities'], singular: 'actividad', plural: 'actividades', module: 'historial de actividades' },
            { keys: ['/users', '/usuarios'], singular: 'usuario', plural: 'usuarios', module: 'módulo de usuarios' },
            { keys: ['/registros', '/contratos'], singular: 'contrato', plural: 'contratos', module: 'módulo de contratos' },
            { keys: ['/actas'], singular: 'acta de entrega', plural: 'actas de entrega', module: 'módulo de actas' },
            { keys: ['/dashboard'], singular: 'panel principal', plural: 'panel principal', module: 'panel principal' },
        ];

        function getTextFromElement(element) {
            if (!element) return '';
            const text = (element.dataset.loaderText || element.getAttribute('aria-label') || element.innerText || element.textContent || '').replace(/\s+/g, ' ').trim();
            return text.toLowerCase();
        }

        function getRouteSubject(pathname) {
            const path = (pathname || routePath || '/').toLowerCase();
            for (const definition of moduleDefinitions) {
                if (definition.keys.some(key => path.includes(key))) {
                    return definition;
                }
            }

            if ((currentRouteName || '').includes('dashboard')) {
                return moduleDefinitions[moduleDefinitions.length - 1];
            }

            return { singular: 'registro', plural: 'registros', module: 'módulo del sistema' };
        }

        function resolveMethod(form) {
            const override = form.querySelector('input[name="_method"]');
            if (override && override.value) {
                return override.value.toUpperCase();
            }
            return (form.getAttribute('method') || 'GET').toUpperCase();
        }

        function showLoader(title, detail) {
            titleNode.textContent = title || 'Procesando acción';
            detailNode.textContent = detail || 'Estamos preparando la operación solicitada.';
            overlay.classList.add('is-active');
            overlay.setAttribute('aria-hidden', 'false');
            document.body.classList.add('action-loader-open');
        }

        function hideLoader() {
            overlay.classList.remove('is-active');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('action-loader-open');
        }

        function resolveFromButtonText(buttonText, subject) {
            if (!buttonText) return null;
            if (/filtrar|buscar/.test(buttonText)) {
                return {
                    title: `Filtrando ${subject.module}`,
                    detail: 'Aplicando criterios y actualizando resultados.'
                };
            }
            if (/exportar|descargar/.test(buttonText)) {
                return {
                    title: `Exportando ${subject.plural}`,
                    detail: 'Preparando el archivo solicitado.'
                };
            }
            if (/imprimir|pdf/.test(buttonText)) {
                return {
                    title: `Preparando impresión de ${subject.singular}`,
                    detail: 'Generando la vista final del documento.'
                };
            }
            if (/guardar|registrar|crear/.test(buttonText)) {
                return {
                    title: `Guardando ${subject.singular}`,
                    detail: 'Validando y registrando la información.'
                };
            }
            if (/actualizar|editar|modificar/.test(buttonText)) {
                return {
                    title: `Actualizando ${subject.singular}`,
                    detail: 'Guardando cambios en el sistema.'
                };
            }
            if (/eliminar|borrar/.test(buttonText)) {
                return {
                    title: `Eliminando ${subject.singular}`,
                    detail: 'Retirando el registro de forma segura.'
                };
            }
            if (/activar|desactivar|habilitar|bloquear|estado/.test(buttonText)) {
                return {
                    title: `Actualizando estado del ${subject.singular}`,
                    detail: 'Aplicando la nueva configuración.'
                };
            }
            return null;
        }

        function resolveFormMessage(form, submitter) {
            const actionUrl = new URL(form.getAttribute('action') || window.location.href, window.location.origin);
            const subject = getRouteSubject(actionUrl.pathname);
            const method = resolveMethod(form);
            const buttonText = getTextFromElement(submitter || document.activeElement);
            const byButton = resolveFromButtonText(buttonText, subject);

            if (byButton) return byButton;

            if (actionUrl.pathname.toLowerCase().includes('toggle-estado')) {
                return {
                    title: 'Actualizando estado del usuario',
                    detail: 'Aplicando cambios de acceso y disponibilidad.'
                };
            }

            if (method === 'GET') {
                return {
                    title: `Cargando ${subject.module}`,
                    detail: 'Consultando información y actualizando la vista.'
                };
            }

            if (method === 'POST' && actionUrl.pathname.toLowerCase().includes('/actas')) {
                return {
                    title: 'Generando acta de entrega',
                    detail: 'Preparando el documento institucional para su emisión.'
                };
            }

            if (method === 'POST') {
                return {
                    title: `Guardando ${subject.singular}`,
                    detail: 'Procesando la información ingresada.'
                };
            }

            if (method === 'PUT' || method === 'PATCH') {
                return {
                    title: `Actualizando ${subject.singular}`,
                    detail: 'Registrando cambios y validando consistencia.'
                };
            }

            if (method === 'DELETE') {
                return {
                    title: `Eliminando ${subject.singular}`,
                    detail: 'Retirando el registro seleccionado del sistema.'
                };
            }

            return {
                title: 'Procesando solicitud',
                detail: 'Ejecutando la acción requerida.'
            };
        }

        function resolveLinkMessage(link) {
            const url = new URL(link.href, window.location.origin);
            const subject = getRouteSubject(url.pathname);
            const linkText = getTextFromElement(link);

            if (url.pathname.toLowerCase().includes('/imprimir') || /imprimir|pdf/.test(linkText)) {
                return {
                    title: `Preparando impresión de ${subject.singular}`,
                    detail: 'Generando la vista lista para impresión.'
                };
            }

            if (url.pathname.toLowerCase().includes('/create') || /nuevo|crear|registrar/.test(linkText)) {
                return {
                    title: `Cargando formulario de ${subject.singular}`,
                    detail: 'Preparando la interfaz para el nuevo registro.'
                };
            }

            if (url.pathname.toLowerCase().includes('/edit') || /editar|modificar/.test(linkText)) {
                return {
                    title: `Cargando edición de ${subject.singular}`,
                    detail: 'Recuperando datos y preparando la actualización.'
                };
            }

            if (url.pathname === window.location.pathname && url.search !== window.location.search) {
                return {
                    title: `Actualizando ${subject.module}`,
                    detail: 'Aplicando parámetros y recargando información.'
                };
            }

            return {
                title: `Abriendo ${subject.module}`,
                detail: 'Cargando datos y preparando la pantalla solicitada.'
            };
        }

        function shouldHandleLink(link) {
            if (!link || !link.href) return false;
            if (link.hasAttribute('data-loader-ignore')) return false;
            if (link.hasAttribute('download')) return false;
            if (link.getAttribute('target') === '_blank') return false;
            if (link.dataset.bsToggle || link.dataset.toggle) return false;

            const rawHref = (link.getAttribute('href') || '').trim();
            if (!rawHref || rawHref.startsWith('#') || rawHref.startsWith('javascript:') || rawHref.startsWith('mailto:') || rawHref.startsWith('tel:')) {
                return false;
            }

            const url = new URL(link.href, window.location.origin);
            return url.origin === window.location.origin;
        }

        document.addEventListener('click', (event) => {
            const clickable = event.target.closest('button, input[type="submit"], input[type="button"]');
            if (clickable) {
                lastTrigger = clickable;

                const subject = getRouteSubject(routePath);
                const onclickCode = (clickable.getAttribute('onclick') || '').toLowerCase();
                const buttonType = (clickable.getAttribute('type') || '').toLowerCase();
                const isManualNavigation = buttonType !== 'submit'
                    && !clickable.form
                    && !clickable.dataset.bsToggle
                    && /location\.reload|location\.href|window\.location|history\.back/.test(onclickCode);

                if (isManualNavigation) {
                    const message = resolveFromButtonText(getTextFromElement(clickable), subject) || {
                        title: `Actualizando ${subject.module}`,
                        detail: 'Recargando la pantalla y preparando informaciÃ³n actualizada.'
                    };
                    showLoader(message.title, message.detail);
                }
            }

            const link = event.target.closest('a');
            if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            if (!shouldHandleLink(link)) return;

            const message = resolveLinkMessage(link);
            showLoader(message.title, message.detail);
        }, true);

        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement)) return;
            if (event.defaultPrevented || form.hasAttribute('data-loader-ignore')) return;

            const message = resolveFormMessage(form, event.submitter || lastTrigger);
            showLoader(message.title, message.detail);
        }, true);

        window.addEventListener('pageshow', hideLoader);
        window.addEventListener('load', hideLoader);

        window.AppActionLoader = {
            show(title, detail) {
                showLoader(title, detail);
            },
            hide() {
                hideLoader();
            },
            showForForm(form, submitter) {
                const message = resolveFormMessage(form, submitter);
                showLoader(message.title, message.detail);
            }
        };
    })();
</script>
