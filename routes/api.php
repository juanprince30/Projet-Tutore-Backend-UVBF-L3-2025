<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\PharmaController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:api');
    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('allow.expired.jwt');
    Route::post('token_check', [AuthController::class, 'token_check'])->middleware('auth:api');
    Route::get('user', [AuthController::class, 'user_info'])->middleware('auth:api');
    Route::post('edit_profile', [AuthController::class, 'modif_profile'])->middleware('auth:api');
    Route::get('pharma', [PharmaController::class, 'index'])->middleware('auth:api');
    Route::post('image_search', [PharmaController::class, 'photo_medicament'])->middleware('auth:api');
    Route::post('reservation', [PharmaController::class, 'reservation_drug'])->middleware('auth:api');
});
