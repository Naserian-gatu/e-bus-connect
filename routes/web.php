<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\DepartureController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\UserAreaController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::view('/about', 'public.about')->name('about');
Route::view('/contact', 'public.contact')->name('contact');

Route::get('/routes', [RouteController::class, 'index'])->name('routes.index');
Route::get('/routes/{id}', [RouteController::class, 'show'])->whereNumber('id')->name('routes.show');
Route::get('/departures', [DepartureController::class, 'index'])->name('departures');

// Authentication (guests only)
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

// Signed-in users
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::prefix('account')->name('user.')->group(function () {
        Route::get('/dashboard', [UserAreaController::class, 'dashboard'])->name('dashboard');
        Route::get('/saved-routes', [UserAreaController::class, 'savedRoutes'])->name('saved-routes');
        Route::view('/bookings', 'user.booking-history')->name('bookings');
    });
});

// Administrators only
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->controller(AdminController::class)->group(function () {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/buses', 'buses')->name('buses');
    Route::get('/routes', 'routes')->name('routes');
    Route::get('/departures', 'departures')->name('departures');
    Route::get('/users', 'users')->name('users');
    Route::get('/services', 'services')->name('services');
});
