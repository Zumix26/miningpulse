<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Infrastructure\Http\Controllers\Api\V1\BranchController;
use Infrastructure\Http\Controllers\Api\V1\BuildingController;
use Infrastructure\Http\Controllers\Api\V1\CustomerController;
use Infrastructure\Http\Controllers\Api\V1\DeviceController;
use Infrastructure\Http\Controllers\Api\V1\FloorPlanController;
use Infrastructure\Http\Controllers\Api\V1\GatewayController;
use Infrastructure\Http\Controllers\Api\V1\MouseTrapController;
use Infrastructure\Http\Controllers\Api\V1\PhotoTrapController;
use Infrastructure\Http\Controllers\Api\V1\RodentCatchController;
use Infrastructure\Http\Controllers\Api\V1\TrapSnapshotController;

Route::prefix('v1')->group(function () {
    // Public Gateway endpoints
    Route::get('gateways', [GatewayController::class, 'index']);
    Route::post('gateways', [GatewayController::class, 'create']);

    // Public Trap endpoints
    Route::get('traps', [MouseTrapController::class, 'index']);
    Route::post('traps', [MouseTrapController::class, 'create']);
    Route::delete('traps/{id}', [MouseTrapController::class, 'destroy']);

    // Branch endpoints
    Route::get('branches', [BranchController::class, 'index']);
    Route::post('branches', [BranchController::class, 'store']);
    Route::delete('branches/{id}', [BranchController::class, 'destroy']);

    // Building endpoints
    Route::get('buildings', [BuildingController::class, 'index']);
    Route::post('buildings', [BuildingController::class, 'store']);
    Route::delete('buildings/{id}', [BuildingController::class, 'destroy']);

    // Customer endpoints
    Route::get('customers', [CustomerController::class, 'index']);
    Route::get('customers/{id}', [CustomerController::class, 'show']);
    Route::post('customers', [CustomerController::class, 'store']);

    // Photo Trap endpoints
    Route::get('photo-traps', [PhotoTrapController::class, 'index']);
    Route::post('photo-traps', [PhotoTrapController::class, 'create']);

    // Rodent catch endpoints
    Route::post('rodent-catches', [RodentCatchController::class, 'store']);
    Route::get('traps/{trapId}/events', [RodentCatchController::class, 'index']);
    Route::get('traps/{trapId}/events/stats', [RodentCatchController::class, 'getRodentCatchCountByTrapId']);

    // Trap snapshot endpoints
    Route::post('trap-snapshots', [TrapSnapshotController::class, 'store']);
    Route::get('traps/{trapId}/snapshots', [TrapSnapshotController::class, 'index']);
    Route::get('traps/{trapId}/snapshots/stats', [TrapSnapshotController::class, 'getInsectCountByTrapId']);

    // Floor plan endpoints
    Route::get('buildings/{buildingId}/floor-plans', [FloorPlanController::class, 'index']);
    Route::post('buildings/{buildingId}/floor-plans', [FloorPlanController::class, 'store']);
    Route::delete('floor-plans/{id}', [FloorPlanController::class, 'destroy']);
    Route::get('floor-plans/{id}/image', [FloorPlanController::class, 'showImage']);
    Route::get('floor-plans/{id}/devices', [FloorPlanController::class, 'listDevices']);

    // Device endpoints
    Route::patch('devices/{deviceId}/placement', [DeviceController::class, 'placeOnFloor']);

});
