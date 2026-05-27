# 🌙 Sistema de Modo Oscuro - Sistema Actas UAC

## Descripción General

Se ha implementado un sistema completo de **modo oscuro** (dark mode) en la aplicación Sistema Actas UAC con las siguientes características:

### ✨ Características Principales

1. **Sincronización automática** - Los toggles en la navbar y sidebar funcionan juntos
2. **Persistencia en localStorage** - La preferencia se guarda automáticamente
3. **Detección de preferencia del sistema** - Detecta si el usuario prefiere modo oscuro en su SO
4. **Transiciones suaves** - Cambios elegantes entre temas
5. **Cobertura completa** - Todos los componentes de Bootstrap y AdminLTE incluidos
6. **Eventos personalizados** - Permite a otros scripts reaccionar a cambios de tema

---

## 📁 Estructura de Archivos

```
resources/
├── css/
│   └── dark-mode.css              # Estilos globales del modo oscuro
├── js/
│   └── dark-mode.js               # Gestor de modo oscuro (DarkModeManager)
└── views/
    └── layouts/
        ├── app.blade.php          # Layout principal
        └── navbar.blade.php       # Navbar con toggle
```

---

## 🎨 Estructura de Colores

### Modo Claro
```
--primary-bg: #f8fafc (Fondo principal)
--primary-text: #0f172a (Texto principal)
--navbar-bg: #ffffff (Fondo navbar)
--card-bg: #ffffff (Fondo tarjetas)
--border-color: #e2e8f0 (Color bordes)
```

### Modo Oscuro
```
--primary-bg: #0f172a (Fondo principal)
--primary-text: #f1f5f9 (Texto principal)
--navbar-bg: #1e293b (Fondo navbar)
--card-bg: #1e293b (Fondo tarjetas)
--border-color: #334155 (Color bordes)
```

---

## 🚀 Cómo Usar

### Para Usuarios

1. **Desde la Navbar (superior derecha)**
   - Haz clic en el icono de luna (🌙) o sol (☀️) en la esquina superior derecha

2. **Desde el Sidebar (menú izquierdo)**
   - Haz clic en "Modo Oscuro" en la sección de Sistemas

### Para Desarrolladores

#### Acceder al gestor desde otros scripts

```javascript
// Verificar si está en modo oscuro
if (window.darkModeManager.isDark()) {
    console.log('Modo oscuro habilitado');
}

// Obtener el tema actual
const theme = window.darkModeManager.getCurrentTheme(); // 'dark' o 'light'

// Cambiar tema manualmente
window.darkModeManager.setTheme('dark');   // Habilitar
window.darkModeManager.setTheme('light');  // Deshabilitar
window.darkModeManager.setTheme('auto');   // Auto detectar

// Escuchar cambios de tema
window.addEventListener('themeChanged', (e) => {
    console.log('Tema cambiado a:', e.detail.theme);
    // Aquí puedes ejecutar código cuando el tema cambie
});

// Escuchar cuando el sistema esté listo
window.addEventListener('darkModeReady', (e) => {
    console.log('Dark mode iniciado:', e.detail.isDarkMode);
});
```

---

## 🎯 Componentes Soportados

El sistema de modo oscuro incluye estilos para:

- ✅ Barras de navegación y sidebars
- ✅ Tarjetas (cards)
- ✅ Tablas
- ✅ Formularios y inputs
- ✅ Botones
- ✅ Alertas (success, danger, warning, info)
- ✅ Modales
- ✅ Dropdowns
- ✅ Tabs
- ✅ Pagination
- ✅ Badges
- ✅ Breadcrumbs
- ✅ Accordions
- ✅ Progress bars
- ✅ Listas de grupo
- ✅ Y más...

---

## 📝 Personalización

### Cambiar Colores

Edita `/resources/css/dark-mode.css` y modifica las variables CSS:

```css
body.dark-mode {
    --primary-bg: #0f172a;      /* Cambiar este valor */
    --primary-text: #f1f5f9;    /* Cambiar este valor */
    /* ... más variables */
}
```

### Agregar Estilos Personalizados

En cualquier vista blade, puedes agregar estilos específicos para modo oscuro:

```html
<style>
    .mi-elemento {
        color: #0f172a;
    }
    
    body.dark-mode .mi-elemento {
        color: #f1f5f9;
    }
</style>
```

---

## 🔧 API del DarkModeManager

### Métodos Públicos

| Método | Descripción | Ejemplo |
|--------|-------------|---------|
| `isDark()` | Retorna true si está en modo oscuro | `darkModeManager.isDark()` |
| `getCurrentTheme()` | Obtiene el tema actual ('dark' o 'light') | `darkModeManager.getCurrentTheme()` |
| `setTheme(theme)` | Cambia el tema ('dark', 'light', 'auto') | `darkModeManager.setTheme('dark')` |
| `enableDarkMode()` | Habilita modo oscuro | `darkModeManager.enableDarkMode()` |
| `disableDarkMode()` | Deshabilita modo oscuro | `darkModeManager.disableDarkMode()` |
| `toggle()` | Alterna entre claro y oscuro | `darkModeManager.toggle()` |

### Eventos Personalizados

```javascript
// Se dispara cuando el tema cambia
window.addEventListener('themeChanged', (e) => {
    console.log(e.detail.theme);      // 'dark' o 'light'
    console.log(e.detail.isDarkMode); // true o false
});

// Se dispara cuando el sistema está listo
window.addEventListener('darkModeReady', (e) => {
    console.log(e.detail.isDarkMode); // true o false
});
```

---

## 🌐 Compatibilidad

- ✅ Chrome/Edge 76+
- ✅ Firefox 67+
- ✅ Safari 13+
- ✅ Opera 63+

---

## 📦 Archivos Incluidos

| Archivo | Descripción |
|---------|-------------|
| `resources/css/dark-mode.css` | Estilos CSS del modo oscuro |
| `resources/js/dark-mode.js` | Gestor JavaScript del modo oscuro |
| `resources/views/layouts/app.blade.php` | Layout principal |
| `resources/views/layouts/navbar.blade.php` | Navbar con toggle |

---

## ⚙️ Opciones de Configuración

El `DarkModeManager` acepta opciones personalizadas:

```javascript
// Ejemplo de inicialización con opciones personalizadas
new DarkModeManager({
    storageKey: 'mi-tema-custom',        // Clave de localStorage
    bodyClass: 'dark-mode',               // Clase CSS a aplicar
    toggleSelectors: ['#miToggle'],       // Selectores de botones
    iconSelectors: ['#miIcono i'],        // Selectores de iconos
    lightIcon: 'bi-moon-fill',            // Icono para modo claro
    darkIcon: 'bi-sun-fill'               // Icono para modo oscuro
});
```

---

## 🐛 Troubleshooting

### El tema no se guarda
- Verifica que localStorage esté habilitado en el navegador
- Comprueba la consola del navegador para errores

### Los estilos no se aplican
- Verifica que `dark-mode.css` esté siendo cargado correctamente
- Inspecciona el elemento y verifica que tenga la clase `dark-mode`

### El icono no cambia
- Verifica que los selectores en `dark-mode.js` sean correctos
- Comprueba que Bootstrap Icons esté cargado

---

## 📚 Referencias

- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [CSS Variables (Custom Properties)](https://developer.mozilla.org/es/docs/Web/CSS/--*)
- [localStorage API](https://developer.mozilla.org/es/docs/Web/API/Window/localStorage)

---

## 📄 Licencia

Este sistema de modo oscuro es parte de Sistema Actas UAC.

---

**Última actualización:** Mayo 7, 2026
