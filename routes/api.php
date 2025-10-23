<?php
// routes/api.php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Endpoint untuk Registrasi dan Login (Publik)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Endpoint yang memerlukan autentikasi (Private/Hanya untuk User Terautentikasi)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', function (Request $request) {
        // Benar, karena menggunakan variabel $request yang di-inject
        return $request->user(); // INI PERBAIKANNYA
    });

    Route::post('logout', [AuthController::class, 'logout']);
});