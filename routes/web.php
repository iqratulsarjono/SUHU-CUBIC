<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PowerMeterDashboardController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/dashboard-data', [
    DashboardController::class,
    'data'
]);

Route::get('/dashboard-data/{sensor}/history', [
    DashboardController::class,
    'history'
]);

Route::get('/export-sensor-readings', [
    ExportController::class,
    'sensorReadings'
])
    ->middleware(['auth', 'admin'])
    ->name('sensor.export');

Route::put('/sensors/{sensor}/thresholds', [
    DashboardController::class,
    'updateThresholds'
])
    ->middleware(['auth', 'admin'])
    ->name('sensor.thresholds.update');

Route::get('/login', [
    AuthController::class,
    'showLogin'
])
    ->name('login');

Route::post('/login', [
    AuthController::class,
    'login'
])
    ->name('login.submit');

Route::post('/logout', [
    AuthController::class,
    'logout'
])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'superadmin'])->group(function () {

    Route::resource('users', UserController::class)
        ->except(['show']);

});

Route::get('/power-meter', [
    PowerMeterDashboardController::class,
    'index'
])->name('power-meter.index');

Route::get('/power-meter/data', [
    PowerMeterDashboardController::class,
    'data'
])->name('power-meter.data');

Route::get('/power-meter/export', [
    ExportController::class,
    'powerMeterReadings'
])->name('power-meter.export');