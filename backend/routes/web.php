<?php

use App\Http\Controllers\TelemetryWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TelemetryWebController::class, 'index'])->name('telemetry.index');
Route::post('/telemetry', [TelemetryWebController::class, 'store'])->name('telemetry.store');
