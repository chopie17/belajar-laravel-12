<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LaporanController;

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);

    Route::middleware('auth:sanctum', 'role:admin')->group(function() {
        Route::post('/', [LaporanController::class, 'store']);
        Route::put('/{id}', [LaporanController::class, 'update']);
        Route::get('/{id}', [LaporanController::class, 'show']);
        Route::delete('/{id}', [LaporanController::class, 'destroy']);
    });
});

Route::prefix('auth')->group(function() {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function() {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
}); 

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

