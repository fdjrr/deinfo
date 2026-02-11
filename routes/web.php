<?php

use App\Http\Controllers\DeviceInfoController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/device-info', [DeviceInfoController::class, 'index'])
    ->name('device-info.index');
Route::get('/device-info/{deviceInfo}', [DeviceInfoController::class, 'show'])
    ->name('device-info.show');
