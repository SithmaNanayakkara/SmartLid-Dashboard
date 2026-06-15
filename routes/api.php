<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FallDetectionController;

Route::post('/fall-detection', [FallDetectionController::class, 'receiveAlert']);
Route::get('/falls', [FallDetectionController::class, 'index']);

use App\Http\Controllers\SensorDataController;

Route::post('/sensor-data', [SensorDataController::class, 'store']);