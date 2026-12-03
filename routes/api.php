<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Endpoint publik (tidak perlu token)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Endpoint terproteksi (wajib mengirim Bearer Token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/barangs', [BarangController::class, 'index']);
    Route::post('/barangs', [BarangController::class, 'store']);
    Route::get('/barangs/{id}', [BarangController::class, 'show']);
    Route::put('/barangs/{id}', [BarangController::class, 'update']);
    Route::delete('/barangs/{id}', [BarangController::class, 'destroy']);
});
