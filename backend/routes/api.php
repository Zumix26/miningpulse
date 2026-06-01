<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Infrastructure\Http\Controllers\Api\V1\CustomerController;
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

    // Customer endpoints
    Route::get('customers', [CustomerController::class, 'index']);
    Route::post('customers', [CustomerController::class, 'store']);

    // Photo Trap endpoints
    Route::get('photo-traps', [PhotoTrapController::class, 'index']);
    Route::post('photo-traps', [PhotoTrapController::class, 'create']);

    // Rodent catch endpoints
    Route::post('rodent-catches', [RodentCatchController::class, 'store']);
    Route::get('traps/{trapId}/events', [RodentCatchController::class, 'index']);
    Route::get('traps/{trapId}/events/stats', [RodentCatchController::class, 'stats']);

    // Trap snapshot endpoints
    Route::post('trap-snapshots', [TrapSnapshotController::class, 'store']);
    Route::get('traps/{trapId}/snapshots', [TrapSnapshotController::class, 'index']);
    Route::get('traps/{trapId}/snapshots/stats', [TrapSnapshotController::class, 'stats']);
    Route::get('trap-snapshots/{id}/image', [TrapSnapshotController::class, 'serve']);

});
