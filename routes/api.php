<?php

use App\Http\Controllers\DeviceController;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'IntelliGate API is running',
    ]);
});

Route::middleware('device.auth')->group(function () {
    Route::post('/device/sensor-update', [DeviceController::class, 'sensorUpdate']);
    Route::post('/device/heartbeat', [DeviceController::class, 'heartbeat']);
    Route::post('/device/guest-entry', [DeviceController::class, 'guestEntry']);
    Route::post('/device/rfid-scan', [DeviceController::class, 'rfidScan']);
    Route::get('/device/commands', [DeviceController::class, 'nextCommand']);
    Route::post('/device/commands/{commandId}/ack', [DeviceController::class, 'acknowledgeCommand']);
    Route::get('/device/test', function (\Illuminate\Http\Request $request) {
        $device = $request->attributes->get('authenticated_device');

        return response()->json([
            'success' => true,
            'message' => 'Device authentication successful',
            'device' => $device->device_code,
        ]);
    });
});