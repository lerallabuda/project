<?php

use App\Http\Controllers\Api\Admin\ClassController as ApiAdminClassController;
use App\Http\Controllers\Api\AuthController as ApiAuthController;
use App\Http\Controllers\Api\BookingController as ApiBookingController;
use App\Http\Controllers\Api\ClassController as ApiClassController;
use App\Http\Controllers\Api\ContactController as ApiContactController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {
    // публичные
    Route::post('auth/register', [ApiAuthController::class, 'register'])->middleware('throttle:api-auth');
    Route::post('auth/login', [ApiAuthController::class, 'login'])->middleware('throttle:api-auth');

    Route::get('classes', [ApiClassController::class, 'index']);
    Route::get('classes/{yogaClass}', [ApiClassController::class, 'show']);

    Route::post('contact', [ApiContactController::class, 'store'])->middleware('throttle:5,1');

    // нужен токен
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('me', [ApiAuthController::class, 'me']);
        Route::post('auth/logout', [ApiAuthController::class, 'logout']);

        Route::get('bookings', [ApiBookingController::class, 'index']);
        Route::post('bookings', [ApiBookingController::class, 'store']);
        Route::delete('bookings/{booking}', [ApiBookingController::class, 'destroy']);

        // токен + роль admin
        Route::middleware('admin')->prefix('admin')->group(function () {
            Route::post('classes', [ApiAdminClassController::class, 'store']);
            Route::put('classes/{yogaClass}', [ApiAdminClassController::class, 'update']);
            Route::delete('classes/{yogaClass}', [ApiAdminClassController::class, 'destroy']);
        });
    });
});
