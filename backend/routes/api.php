<?php

declare(strict_types=1);

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\WorkOrderController;
use App\Http\Controllers\WorkOrderLineController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function (): void {
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function (): void {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::middleware('auth:api')->group(function (): void {
    Route::get('/customers', [CustomerController::class, 'index']);
    Route::post('/customers', [CustomerController::class, 'store']);
    Route::get('/customers/{id}', [CustomerController::class, 'show']);
    Route::patch('/customers/{id}', [CustomerController::class, 'update']);

    Route::get('/vehicles', [VehicleController::class, 'index']);
    Route::post('/vehicles', [VehicleController::class, 'store']);
    Route::get('/vehicles/{id}', [VehicleController::class, 'show']);
    Route::patch('/vehicles/{id}', [VehicleController::class, 'update']);

    Route::get('/search', SearchController::class);

    Route::get('/work-orders', [WorkOrderController::class, 'index']);
    Route::post('/work-orders', [WorkOrderController::class, 'store']);
    Route::get('/work-orders/{id}', [WorkOrderController::class, 'show']);
    Route::patch('/work-orders/{id}', [WorkOrderController::class, 'update']);

    Route::post('/work-orders/{id}/lines', [WorkOrderLineController::class, 'store']);
    Route::patch('/work-orders/{id}/lines/{lineId}', [WorkOrderLineController::class, 'update']);
    Route::delete('/work-orders/{id}/lines/{lineId}', [WorkOrderLineController::class, 'destroy']);
});
