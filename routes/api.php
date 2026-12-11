<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SensorController;
use App\Http\Controllers\Api\PowerMeterController;


Route::post(
    '/sensors/{sensor}/readings',
    [SensorController::class, 'store']
);

Route::post('/power-meter/readings', [
    PowerMeterController::class,
    'store'
]);