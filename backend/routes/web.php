<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guest;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Kitchen\KitchenController;
use Illuminate\Support\Facades\Route;

// ===== صفحات عامة =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/menu', [Guest\OrderController::class, 'menu'])->name('menu');

// ===== تسجيل الدخول =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== النزيل =====
Route::middleware('auth')->group(function () {
    Route::get('/my/bookings', [Guest\BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [Guest\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my/bookings/{booking}', [Guest\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/my/bookings/{booking}/cancel', [Guest\BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::post('/orders', [Guest\OrderController::class, 'store'])->name('orders.store');
    Route::get('/my/orders', [Guest\OrderController::class, 'index'])->name('orders.index');
});

// ===== الإدارة والاستقبال =====
Route::middleware(['auth', 'role:admin,receptionist'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/bookings', [Admin\BookingController::class, 'index'])->name('bookings');
    Route::get('/bookings/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/check-in', [Admin\BookingController::class, 'checkIn'])->name('bookings.checkin');
    Route::post('/bookings/{booking}/check-out', [Admin\BookingController::class, 'checkOut'])->name('bookings.checkout');
    Route::get('/rooms', [Admin\RoomController::class, 'index'])->name('rooms');
    Route::post('/rooms/{room}/status', [Admin\RoomController::class, 'updateStatus'])->name('rooms.status');
});

// إدارة المنيو: للمدير بس
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/menu', [Admin\MenuController::class, 'index'])->name('menu');
    Route::post('/menu', [Admin\MenuController::class, 'store'])->name('menu.store');
    Route::post('/menu/{item}/toggle', [Admin\MenuController::class, 'toggle'])->name('menu.toggle');
});

// ===== المطبخ =====
Route::middleware(['auth', 'role:chef,admin'])->prefix('kitchen')->name('kitchen.')->group(function () {
    Route::get('/', [KitchenController::class, 'index'])->name('index');
    Route::get('/orders', [KitchenController::class, 'orders'])->name('orders');
    Route::post('/orders/{order}/status', [KitchenController::class, 'updateStatus'])->name('status');
});
