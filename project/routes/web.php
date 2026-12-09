<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ApplicationController;

// Редирект с главной на дашборд
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Гостевые маршруты (Вход/Регистрация)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Защищенные маршруты (Только для авторизованных)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Ресурсные маршруты (CRUD)
    Route::resource('applicants', ApplicantController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('applications', ApplicationController::class);

    // Только для Админа (Управление пользователями)
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});