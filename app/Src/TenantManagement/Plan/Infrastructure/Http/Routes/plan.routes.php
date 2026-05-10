<?php

declare(strict_types=1);

use App\TenantManagement\Plan\Infrastructure\Http\Controllers\PlanController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/plans', [PlanController::class, 'index']);
    Route::get('/plans/{id}', [PlanController::class, 'show']);
});

Route::prefix('v1/admin')->middleware(['auth:sanctum', 'role:super_admin'])->group(function (): void {
    Route::post('/plans', [PlanController::class, 'store']);
    Route::patch('/plans/{id}', [PlanController::class, 'update']);
    Route::post('/plans/{id}/activate', [PlanController::class, 'activate']);
    Route::post('/plans/{id}/deprecate', [PlanController::class, 'deprecate']);
    Route::post('/plans/{id}/archive', [PlanController::class, 'archive']);
    Route::post('/plans/{id}/pricing', [PlanController::class, 'addPricing']);
    Route::delete('/plans/{id}/pricing/{pricingId}', [PlanController::class, 'removePricing']);
});
