<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

// كل هالروابط بتبلش بـ /api  (مثلاً: http://127.0.0.1:8000/api/login)

// ===== بدون تسجيل دخول =====
Route::post('/register', [Api\AuthController::class, 'register']);
Route::post('/login', [Api\AuthController::class, 'login']);
Route::get('/room-types', [Api\RoomController::class, 'types']);
Route::get('/rooms/available', [Api\RoomController::class, 'available']);
Route::get('/room-types/{roomType}', [Api\RoomController::class, 'show'])->whereNumber('roomType');
Route::get('/menu', [Api\MenuController::class, 'index']);
Route::get('/info', [Api\InfoController::class, 'show']);
Route::post('/reservations', [Api\ReservationController::class, 'store'])->middleware('throttle:5,1');
Route::post('/contact', [Api\ContactController::class, 'store'])->middleware('throttle:5,1');

// ===== لازم Token =====
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [Api\AuthController::class, 'logout']);
    Route::get('/me', [Api\AuthController::class, 'me']);
    Route::put('/me', [Api\AuthController::class, 'updateProfile']);

    Route::get('/bookings', [Api\BookingController::class, 'index']);
    Route::post('/bookings', [Api\BookingController::class, 'store']);
    Route::get('/bookings/{booking}', [Api\BookingController::class, 'show']);
    Route::post('/bookings/{booking}/cancel', [Api\BookingController::class, 'cancel']);

    Route::get('/orders', [Api\OrderController::class, 'index']);
    Route::get('/reservations', [Api\ReservationController::class, 'index']);
    Route::post('/orders', [Api\OrderController::class, 'store']);
});
