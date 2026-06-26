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
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\DocumentacionController;

Auth::routes(['register' => false]);

Route::get('/', fn() => redirect()->route('login'))->name('home');

Route::middleware(['auth', 'institutional'])->group(function () {

    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::get('/registros/buscar-ajax', [RegistroController::class, 'buscarAjax'])
        ->name('registros.buscar-ajax');

    Route::middleware(['role:admin,archivista,operador'])->group(function () {
        
        Route::resource('registros', RegistroController::class);
        
        Route::post('registros/{registro}/actas', [ActaController::class, 'store'])->name('actas.store');
        Route::get('registros/{registro}/actas/create', [ActaController::class, 'create'])->name('actas.create');
        Route::get('actas/{acta}/imprimir', [ActaController::class, 'imprimir'])->name('actas.imprimir');
        Route::get('actas/{acta}/edit', [ActaController::class, 'edit'])->name('actas.edit');
        Route::put('actas/{acta}', [ActaController::class, 'update'])->name('actas.update');
        Route::delete('actas/{acta}', [ActaController::class, 'destroy'])->name('actas.destroy');
        Route::get('/historial', [HistorialImpresionController::class, 'index'])->name('historial.index');
    });

    Route::get('/actas/{acta}/edit', [ActaController::class, 'edit'])->name('actas.edit');
    Route::put('/actas/{acta}', [ActaController::class, 'update'])->name('actas.update');
    Route::put('/actas/{acta}/update-pdf', [ActaController::class, 'updatePdf'])->name('actas.update-pdf');

    Route::middleware(['role:admin'])->group(function () {
        
        Route::resource('users', UserController::class);
        Route::patch('users/{user}/toggle-estado', [UserController::class, 'toggleEstado'])
            ->name('users.toggle-estado');
        
        Route::prefix('admin')->name('admin.')->group(function () {
    
            Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
            Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
            Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
            Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
            Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
            Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    
            Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
            Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
            Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
            Route::post('/permissions/assign', [PermissionController::class, 'assign'])->name('permissions.assign');
            Route::post('/permissions/assign-bulk', [PermissionController::class, 'assignBulk'])->name('permissions.assign-bulk');

            Route::get('/activities', [ActivityLogController::class, 'index'])->name('activities.index');
            Route::get('/activities/{activity}', [ActivityLogController::class, 'show'])->name('activities.show');

            Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
            Route::post('/settings/theme', [SettingsController::class, 'updateTheme'])->name('settings.updateTheme');
        });
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        
        Route::patch('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
        Route::get('/notifications/count', [ProfileController::class, 'notificationsCount'])->name('notifications.count');
    });

    Route::resource('empresas', EmpresaController::class);
    Route::post('/empresas/crear-ajax', [EmpresaController::class, 'crearAjax'])->name('empresas.crear-ajax');
    Route::get('/empresas/buscar-ajax', [EmpresaController::class, 'buscarAjax'])->name('empresas.buscar-ajax');

    Route::get('/configuracion', function () {
        return view('configuracion.index');
    })->name('configuracion');

    Route::prefix('tramites')->name('tramites.')->group(function () {
        
        Route::get('/choose-type', [TramiteController::class, 'chooseType'])->name('choose-type');
        Route::get('/create-vias', [TramiteController::class, 'createVias'])->name('create-vias');
        Route::get('/create-dirigido', [TramiteController::class, 'createDirigido'])->name('create-dirigido');
        Route::post('/store-vias', [TramiteController::class, 'storeVias'])->name('store-vias');
        Route::post('/store-dirigido', [TramiteController::class, 'storeDirigido'])->name('store-dirigido');
        Route::get('/{tramite}/imprimir', [TramiteController::class, 'imprimir'])->name('imprimir');
        Route::get('/buscar', [TramiteController::class, 'buscar'])->name('buscar');
        Route::get('/export', [TramiteController::class, 'export'])->name('export');
        Route::get('/reportes', [TramiteController::class, 'reportes'])->name('reportes');
        Route::post('/{tramite}/enviar-email', [TramiteController::class, 'enviarEmail'])->name('email');
        Route::get('/{tramite}/pdf', [TramiteController::class, 'generarPDF'])->name('pdf');
        Route::post('/{tramite}/recepcion', [TramiteController::class, 'registrarRecepcion'])->name('recepcion');
        
        Route::prefix('{tramite}')->group(function () {
            Route::post('/archivo', [TramiteController::class, 'subirArchivo'])->name('archivo');
            Route::get('/archivo/{id}/descargar', [TramiteController::class, 'descargarArchivo'])->name('archivo.descargar');
            Route::delete('/archivo/{id}', [TramiteController::class, 'eliminarArchivo'])->name('archivo.eliminar');
        });
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/centro-ayuda', [DocumentacionController::class, 'index'])->name('documentacion.index');
        Route::get('/centro-ayuda/{documentacion}', [DocumentacionController::class, 'show'])->name('documentacion.show');
        Route::get('/centro-ayuda/buscar', [DocumentacionController::class, 'buscar'])->name('documentacion.buscar');
        
        Route::middleware(['role:admin'])->prefix('admin/documentacion')->name('admin.documentacion.')->group(function () {
            Route::get('/create', [DocumentacionController::class, 'create'])->name('create');
            Route::post('/store', [DocumentacionController::class, 'store'])->name('store');
            Route::get('/{documentacion}/edit', [DocumentacionController::class, 'edit'])->name('edit');
            Route::put('/{documentacion}', [DocumentacionController::class, 'update'])->name('update');
            Route::delete('/{documentacion}', [DocumentacionController::class, 'destroy'])->name('destroy');
        });
    });

    Route::resource('tramites', TramiteController::class)->except(['create', 'store']);
});