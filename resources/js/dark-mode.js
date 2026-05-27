/**
 * ==================== DARK MODE MANAGER ====================
 * Sistema completo de modo oscuro para Sistema Actas UAC
 * 
 * Características:
 * - Sincronización entre múltiples toggles
 * - Persistencia en localStorage
 * - Detección de preferencia del sistema
 * - Transiciones suaves
 * - Actualización de iconos en tiempo real
 */

class DarkModeManager {
    constructor(options = {}) {
        this.options = {
            storageKey: 'sistema-actas-darkmode',
            bodyClass: 'dark-mode',
            toggleSelectors: ['#toggleDarkMode', '#themeToggle'],
            iconSelectors: ['#darkModeIcon', '.theme-toggle-link i'],
            lightIcon: 'bi-moon-fill',
            darkIcon: 'bi-sun-fill',
            ...options
        };

        this.isInitialized = false;
        this.isDarkMode = false;

        this.init();
    }

    /**
     * Inicializa el gestor de modo oscuro
     */
    init() {
        if (this.isInitialized) return;

        this.loadSavedTheme();
        this.setupEventListeners();
        this.detectSystemPreference();
        this.isInitialized = true;

        // Emit custom event
        window.dispatchEvent(new CustomEvent('darkModeReady', { 
            detail: { isDarkMode: this.isDarkMode } 
        }));
    }

    /**
     * Carga el tema guardado desde localStorage
     */
    loadSavedTheme() {
        const saved = localStorage.getItem(this.options.storageKey);

        if (saved === 'dark') {
            this.enableDarkMode();
        } else if (saved === 'light') {
            this.disableDarkMode();
        } else {
            // Si no hay preferencia guardada, usar la del sistema
            const prefersDark = this.getSystemPreference();
            this.applyTheme(prefersDark);
        }
    }

    /**
     * Configura los listeners de eventos para todos los toggles
     */
    setupEventListeners() {
        this.options.toggleSelectors.forEach(selector => {
            const element = document.querySelector(selector);
            if (element) {
                element.addEventListener('click', (e) => this.handleToggle(e));
            }
        });
    }

    /**
     * Detecta cambios en la preferencia del sistema
     */
    detectSystemPreference() {
        if (!window.matchMedia) return;

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            // Solo aplicar si no hay preferencia guardada
            if (!localStorage.getItem(this.options.storageKey)) {
                this.applyTheme(e.matches);
            }
        });
    }

    /**
     * Obtiene la preferencia del sistema
     */
    getSystemPreference() {
        if (!window.matchMedia) return false;
        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    }

    /**
     * Maneja el click en el toggle
     */
    handleToggle(e) {
        e.preventDefault();
        this.toggle();
    }

    /**
     * Alterna entre modo claro y oscuro
     */
    toggle() {
        if (this.isDarkMode) {
            this.disableDarkMode();
        } else {
            this.enableDarkMode();
        }
    }

    /**
     * Habilita el modo oscuro
     */
    enableDarkMode() {
        document.documentElement.classList.add(this.options.bodyClass);
        document.body.classList.add(this.options.bodyClass);
        document.documentElement.setAttribute('data-theme', 'dark');
        
        this.updateIcons(true);
        localStorage.setItem(this.options.storageKey, 'dark');
        this.isDarkMode = true;

        this.emitThemeChange('dark');
    }

    /**
     * Deshabilita el modo oscuro
     */
    disableDarkMode() {
        document.documentElement.classList.remove(this.options.bodyClass);
        document.body.classList.remove(this.options.bodyClass);
        document.documentElement.setAttribute('data-theme', 'light');
        
        this.updateIcons(false);
        localStorage.setItem(this.options.storageKey, 'light');
        this.isDarkMode = false;

        this.emitThemeChange('light');
    }

    /**
     * Aplica un tema específico
     */
    applyTheme(isDark) {
        if (isDark) {
            this.enableDarkMode();
        } else {
            this.disableDarkMode();
        }
    }

    /**
     * Actualiza los iconos de todos los toggles
     */
    updateIcons(isDark) {
        this.options.iconSelectors.forEach(selector => {
            const elements = document.querySelectorAll(selector);
            elements.forEach(element => {
                if (isDark) {
                    element.classList.remove(this.options.lightIcon);
                    element.classList.add(this.options.darkIcon);
                } else {
                    element.classList.remove(this.options.darkIcon);
                    element.classList.add(this.options.lightIcon);
                }
            });
        });
    }

    /**
     * Emite un evento personalizado cuando el tema cambia
     */
    emitThemeChange(theme) {
        window.dispatchEvent(new CustomEvent('themeChanged', { 
            detail: { theme, isDarkMode: theme === 'dark' } 
        }));
    }

    /**
     * Obtiene el estado actual
     */
    getCurrentTheme() {
        return this.isDarkMode ? 'dark' : 'light';
    }

    /**
     * Obtiene si está en modo oscuro
     */
    isDark() {
        return this.isDarkMode;
    }

    /**
     * Establece el tema manualmente
     */
    setTheme(theme) {
        if (theme === 'dark') {
            this.enableDarkMode();
        } else if (theme === 'light') {
            this.disableDarkMode();
        } else {
            const prefersDark = this.getSystemPreference();
            this.applyTheme(prefersDark);
        }
    }

    /**
     * Limpia y reinicializa
     */
    destroy() {
        this.options.toggleSelectors.forEach(selector => {
            const element = document.querySelector(selector);
            if (element) {
                element.removeEventListener('click', (e) => this.handleToggle(e));
            }
        });
        this.isInitialized = false;
    }
}

// Inicializar automáticamente cuando el DOM esté listo
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.darkModeManager = new DarkModeManager();
    });
} else {
    window.darkModeManager = new DarkModeManager();
}

// Exportar para uso en módulos
if (typeof module !== 'undefined' && module.exports) {
    module.exports = DarkModeManager;
}
