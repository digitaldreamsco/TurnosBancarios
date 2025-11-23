<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AppointmentController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\DisplayController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\TenantSettingsController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;

// Rutas del instalador (sin middleware de tenant, usa sesiones de archivo)
Route::prefix('installer')->name('installer.')->middleware(['installer'])->withoutMiddleware([\App\Http\Middleware\TenantMiddleware::class])->group(function () {
    Route::get('/welcome', [InstallerController::class, 'welcome'])->name('welcome');
    Route::get('/requirements', [InstallerController::class, 'requirements'])->name('requirements');
    Route::get('/database', [InstallerController::class, 'database'])->name('database');
    Route::post('/database/test', [InstallerController::class, 'testDatabase'])->name('database.test');
    Route::post('/database/save', [InstallerController::class, 'saveDatabase'])->name('database.save');
    Route::get('/tenant', [InstallerController::class, 'tenant'])->name('tenant');
    Route::post('/tenant/create', [InstallerController::class, 'createTenant'])->name('tenant.create');
    Route::get('/complete', [InstallerController::class, 'complete'])->name('complete');
});

// Rutas de Super Admin (sin middleware de tenant)
Route::prefix('superadmin')->name('superadmin.')->middleware(['web'])->withoutMiddleware([\App\Http\Middleware\TenantMiddleware::class])->group(function () {
    Route::get('/', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/tenants', [SuperAdminController::class, 'tenants'])->name('tenants');
    Route::get('/tenants/create', [SuperAdminController::class, 'createTenant'])->name('tenants.create');
    Route::post('/tenants', [SuperAdminController::class, 'storeTenant'])->name('tenants.store');
    Route::get('/tenants/{tenant}', [SuperAdminController::class, 'showTenant'])->name('tenants.show');
    Route::get('/tenants/{tenant}/edit', [SuperAdminController::class, 'editTenant'])->name('tenants.edit');
    Route::put('/tenants/{tenant}', [SuperAdminController::class, 'updateTenant'])->name('tenants.update');
    Route::delete('/tenants/{tenant}', [SuperAdminController::class, 'destroyTenant'])->name('tenants.destroy');
    Route::post('/tenants/{tenant}/suspend', [SuperAdminController::class, 'suspendTenant'])->name('tenants.suspend');
    Route::post('/tenants/{tenant}/activate', [SuperAdminController::class, 'activateTenant'])->name('tenants.activate');
    Route::get('/analytics', [SuperAdminController::class, 'analytics'])->name('analytics');
    Route::get('/settings', [SuperAdminController::class, 'settings'])->name('settings');
});

// Página principal - Redirigir a crear cita
Route::middleware([\App\Http\Middleware\TenantMiddleware::class])->group(function () {
    Route::get('/', [AppointmentController::class, 'create'])->name('home');

    // Ruta del dashboard administrativo
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Rutas de citas
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/create', [AppointmentController::class, 'create'])->name('create');
        Route::post('/store', [AppointmentController::class, 'store'])->name('store');
        Route::get('/success/{id}', [AppointmentController::class, 'success'])->name('success');
        Route::get('/search', [AppointmentController::class, 'search'])->name('search');
        Route::post('/find', [AppointmentController::class, 'find'])->name('find');
        
        // AJAX endpoints
        Route::get('/branch/{id}/data', [AppointmentController::class, 'getBranchData'])->name('branch.data');
        Route::get('/branch/{id}/today', [AppointmentController::class, 'getTodayAppointments'])->name('branch.today');
    });

    // Rutas de encuestas
    Route::prefix('surveys')->name('surveys.')->group(function () {
        Route::get('/{appointment}', [SurveyController::class, 'show'])->name('show');
        Route::post('/{appointment}', [SurveyController::class, 'store'])->name('store');
        Route::get('/quick/{appointment}', [SurveyController::class, 'quickSurvey'])->name('quick');
        Route::post('/quick/{appointment}', [SurveyController::class, 'storeQuickSurvey'])->name('quick.store');
    });

    // Rutas de administración
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
        Route::get('/branches', [AdminController::class, 'branches'])->name('branches');
        Route::get('/services', [AdminController::class, 'services'])->name('services');
        Route::get('/configurations', [AdminController::class, 'configurations'])->name('configurations');
        Route::post('/configurations', [AdminController::class, 'updateConfigurations'])->name('configurations.update');
        Route::post('/test-smtp', [AdminController::class, 'testSMTP'])->name('test.smtp');
        Route::get('/queue', [AdminController::class, 'queue'])->name('queue');
        Route::get('/staff', [AdminController::class, 'staff'])->name('staff');
        Route::get('/manual', [AdminController::class, 'manual'])->name('manual');
        Route::get('/analytics', [SurveyController::class, 'analytics'])->name('analytics');
        
        // Rutas de personalización del tenant
        Route::get('/tenant-settings', [TenantSettingsController::class, 'index'])->name('tenant.settings');
        Route::post('/tenant-settings', [TenantSettingsController::class, 'update'])->name('tenant.settings.update');
        Route::delete('/tenant-settings/logo', [TenantSettingsController::class, 'deleteLogo'])->name('tenant.settings.logo.delete');
    });

    // Rutas de pantalla de visualización
    Route::prefix('display')->name('display.')->group(function () {
        Route::get('/screen', [DisplayController::class, 'screen'])->name('screen');
    });
});
