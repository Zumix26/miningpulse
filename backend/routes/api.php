<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Infrastructure\Http\Controllers\Api\V1\CustomerController;
use Infrastructure\Http\Controllers\Api\V1\DeviceController;
use Infrastructure\Http\Controllers\Api\V1\FacilityController;
use Infrastructure\Http\Controllers\Api\V1\GatewayController;
use Infrastructure\Http\Controllers\Api\V1\IncidentEventController;
use Infrastructure\Http\Controllers\Api\V1\RackLayoutController;
use Infrastructure\Http\Controllers\Api\V1\RackSensorNodeController;
use Infrastructure\Http\Controllers\Api\V1\SiteController;
use Infrastructure\Http\Controllers\Api\V1\VisionCaptureController;
use Infrastructure\Http\Controllers\Api\V1\VisionNodeController;

Route::prefix('v1')->group(function () {
    // Public Gateway endpoints
    Route::get('gateways', [GatewayController::class, 'index']);
    Route::post('gateways', [GatewayController::class, 'create']);

    // Rack sensor node endpoints
    Route::get('rack-sensor-nodes', [RackSensorNodeController::class, 'index']);
    Route::post('rack-sensor-nodes', [RackSensorNodeController::class, 'create'])->middleware('gateway.signature');
    Route::delete('rack-sensor-nodes/{id}', [RackSensorNodeController::class, 'destroy']);

    // Site endpoints
    Route::get('sites', [SiteController::class, 'index']);
    Route::post('sites', [SiteController::class, 'store']);
    Route::delete('sites/{id}', [SiteController::class, 'destroy']);

    // Facility endpoints
    Route::get('facilities', [FacilityController::class, 'index']);
    Route::post('facilities', [FacilityController::class, 'store']);
    Route::delete('facilities/{id}', [FacilityController::class, 'destroy']);

    // Customer endpoints
    Route::get('customers', [CustomerController::class, 'index']);
    Route::get('customers/{id}', [CustomerController::class, 'show']);
    Route::post('customers', [CustomerController::class, 'store']);

    // Vision node endpoints
    Route::get('vision-nodes', [VisionNodeController::class, 'index']);
    Route::post('vision-nodes', [VisionNodeController::class, 'create'])->middleware('gateway.signature');

    // Incident event endpoints
    Route::post('incident-events', [IncidentEventController::class, 'store'])->middleware('gateway.signature');
    Route::get('rack-sensor-nodes/{sensorId}/incidents', [IncidentEventController::class, 'index']);
    Route::get('rack-sensor-nodes/{sensorId}/incidents/stats', [IncidentEventController::class, 'getIncidentCountBySensorId']);

    // Vision capture endpoints
    Route::post('vision-captures', [VisionCaptureController::class, 'store'])->middleware('gateway.signature');
    Route::get('vision-nodes/{visionNodeId}/captures', [VisionCaptureController::class, 'index']);
    Route::get('vision-nodes/{visionNodeId}/captures/stats', [VisionCaptureController::class, 'getDetectionCountByVisionNodeId']);

    // Rack layout endpoints
    Route::get('facilities/{facilityId}/rack-layouts', [RackLayoutController::class, 'index']);
    Route::post('facilities/{facilityId}/rack-layouts', [RackLayoutController::class, 'store']);
    Route::delete('rack-layouts/{id}', [RackLayoutController::class, 'destroy']);
    Route::get('rack-layouts/{id}/image', [RackLayoutController::class, 'showImage']);
    Route::get('rack-layouts/{id}/devices', [RackLayoutController::class, 'listDevices']);

    // Device endpoints
    Route::patch('devices/{deviceId}/placement', [DeviceController::class, 'placeInRackLayout']);

});
