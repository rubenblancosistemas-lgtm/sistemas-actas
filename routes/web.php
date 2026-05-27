<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActaController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\HistorialImpresionController;
use App\Http\Controllers\TramiteController;
use App\Http\Controllers\SettingsController;

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación
|--------------------------------------------------------------------------
*/
Auth::routes();

/*
|--------------------------------------------------------------------------
| Rutas Públicas
|--------------------------------------------------------------------------
*/
// Redirección inicial al login
Route::get('/', fn() => redirect()->route('login'))->name('home');

/*
|--------------------------------------------------------------------------
| Rutas con Autenticación y Middleware Institucional
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'institutional'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Búsqueda AJAX (fuera del grupo de roles para mayor flexibilidad)
    |--------------------------------------------------------------------------
    */
    Route::get('/registros/buscar-ajax', [RegistroController::class, 'buscarAjax'])
        ->name('registros.buscar-ajax');

    /*
    |--------------------------------------------------------------------------
    | Grupo: Admin, Archivista, Operador
    | Acceso a Contratos y Actas
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin,archivista,operador'])->group(function () {
        
        // 📋 Contratos (CRUD completo)
        Route::resource('registros', RegistroController::class);
        
        // 📄 Actas de Entrega
        Route::get('/registros/{registro}/actas/create', [ActaController::class, 'create'])->name('actas.create');
        Route::post('/registros/{registro}/actas', [ActaController::class, 'store'])->name('actas.store');
        Route::get('/actas/{acta}/imprimir', [ActaController::class, 'imprimir'])->name('actas.imprimir');

        // Historial de Impresiones
        Route::get('/historial', [HistorialImpresionController::class, 'index'])->name('historial.index');
    });

    // Actas - Editar y Actualizar
    Route::get('/actas/{acta}/edit', [ActaController::class, 'edit'])->name('actas.edit');
    Route::put('/actas/{acta}', [ActaController::class, 'update'])->name('actas.update');
    Route::put('/actas/{acta}/update-pdf', [ActaController::class, 'updatePdf'])->name('actas.update-pdf');

    /*
    |--------------------------------------------------------------------------
    | Grupo: Solo Administrador
    | Gestión de Usuarios, Roles y Permisos
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {
        
        // 👥 Gestión de Usuarios
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-estado', [UserController::class, 'toggleEstado'])
            ->name('users.toggle-estado');
        
        // 🔐 Roles y Permisos + Historial
        Route::prefix('admin')->name('admin.')->group(function () {
            
            // Roles
            Route::get('/roles', [RoleController::class, 'index'])->name('admin.roles.index');
            Route::get('/roles/create', [RoleController::class, 'create'])->name('admin.roles.create');
            Route::post('/roles', [RoleController::class, 'store'])->name('admin.roles.store');
            Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('admin.roles.edit');
            Route::put('/roles/{role}', [RoleController::class, 'update'])->name('admin.roles.update');
            Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('admin.roles.destroy');
            
            // Permisos
            Route::get('/permissions', [PermissionController::class, 'index'])->name('admin.permissions.index');
            Route::post('/permissions', [PermissionController::class, 'store'])->name('admin.permissions.store');
            Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('admin.permissions.destroy');

            // 📜 Historial de Actividades
            Route::get('/activities', [ActivityLogController::class, 'index'])->name('admin.activities.index');
            Route::get('/activities/{activity}', [ActivityLogController::class, 'show'])->name('admin.activities.show');

            // ⚙️ Configuración del Sistema
            Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
            Route::post('/settings/theme', [SettingsController::class, 'updateTheme'])->name('settings.updateTheme');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | TRÁMITES DOCUMENTALES - RUTAS ESPECIALES PRIMERO
    | (Deben ir ANTES del resource para evitar conflictos)
    |--------------------------------------------------------------------------
    */
    
    // ✅ Búsqueda avanzada
    Route::get('tramites/buscar', [TramiteController::class, 'buscar'])
        ->name('tramites.buscar');
    
    // ✅ Exportar a Excel
    Route::get('tramites/export', [App\Http\Controllers\TramiteController::class, 'export'])
        ->name('tramites.export');
    
    // ✅ Vista de Impresión Oficial (CORREGIDO: {tramite} en singular)
    Route::get('tramites/{tramite}/imprimir', [TramiteController::class, 'imprimir'])
        ->name('tramites.imprimir');
    
    // ✅ Enviar por Email
    Route::post('tramites/{tramite}/enviar-email', [TramiteController::class, 'enviarEmail'])
        ->name('tramites.email');  // ← Usar este nombre  
    
    // ✅ Adjuntos - Subir archivo
    Route::post('tramites/{tramite}/archivo', [TramiteController::class, 'subirArchivo'])
        ->name('tramites.archivo');
    
    // ✅ Adjuntos - Descargar archivo
    Route::get('tramites/archivo/{id}/descargar', [TramiteController::class, 'descargarArchivo'])
        ->name('tramites.archivo.descargar');
    
    // ✅ Adjuntos - Eliminar archivo
    Route::delete('tramites/archivo/{id}', [TramiteController::class, 'eliminarArchivo'])
        ->name('tramites.archivo.eliminar');
    
    // ✅ PDF del trámite
    Route::get('tramites/{tramite}/pdf', [TramiteController::class, 'generarPDF'])
        ->name('tramites.pdf');
    
    // ✅ Registrar recepción
    Route::post('tramites/{tramite}/recepcion', [TramiteController::class, 'registrarRecepcion'])
        ->name('tramites.recepcion');
    
    // ✅ Reportes Estadísticos (única definición)
    Route::get('tramites/reportes', [TramiteController::class, 'reportes'])
        ->name('tramites.reportes');

    // ✅ Resource (CRUD estándar - DEBE IR AL FINAL)
    Route::resource('tramites', TramiteController::class);



});