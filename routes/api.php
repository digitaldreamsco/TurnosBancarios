<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BranchController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\ConfigurationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas públicas (sin autenticación)
Route::prefix('v1')->group(function () {
    // Sucursales
    Route::apiResource('branches', BranchController::class)->only(['index', 'show']);
    
    // Servicios
    Route::apiResource('services', ServiceController::class)->only(['index', 'show']);
    
    // Citas
    Route::post('appointments', [AppointmentController::class, 'store']);
    Route::get('appointments/turn/{turnCode}', [AppointmentController::class, 'findByTurnCode']);
    Route::get('appointments/today/{branchId}', [AppointmentController::class, 'todayByBranch']);
    
    // Configuraciones públicas (sin datos sensibles)
    Route::get('configurations/public', [ConfigurationController::class, 'index']);
});

// Rutas protegidas (requieren autenticación)
Route::middleware('auth:sanctum')->prefix('v1/admin')->group(function () {
    // Sucursales (administración)
    Route::apiResource('branches', BranchController::class)->except(['index', 'show']);
    
    // Servicios (administración)
    Route::apiResource('services', ServiceController::class)->except(['index', 'show']);
    
    // Citas (administración)
    Route::apiResource('appointments', AppointmentController::class)->except(['store']);
    
    // Configuraciones (administración)
    Route::apiResource('configurations', ConfigurationController::class);
    Route::get('configurations/smtp', [ConfigurationController::class, 'smtp']);
    Route::put('configurations/smtp', [ConfigurationController::class, 'updateSmtp']);
});
