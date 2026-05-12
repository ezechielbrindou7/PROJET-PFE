<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\DensiteController;
use App\Http\Controllers\TrajetController;
use App\Http\Controllers\ApiExterneController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::get('/zones',       [ZoneController::class, 'index']);
Route::get('/zones/{id}',  [ZoneController::class, 'show']);
Route::get('/densites',    [DensiteController::class, 'index']);
Route::get('/traffic',     [ApiExterneController::class, 'traffic']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/zones',        [ZoneController::class, 'store']);
    Route::put('/zones/{id}',    [ZoneController::class, 'update']);
    Route::delete('/zones/{id}', [ZoneController::class, 'destroy']);
    Route::post('/densites',     [DensiteController::class, 'store']);
    Route::get('/trajets',       [TrajetController::class, 'index']);
    Route::post('/trajets',      [TrajetController::class, 'store']);
});