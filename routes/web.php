<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentRequestController as Docs;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('requests', Docs::class)->except('show')->parameters(['requests' => 'doc']);
    Route::patch('/requests/{doc}/status', [Docs::class, 'status'])->name('requests.status');
    Route::get('/requests/{doc}/file', [Docs::class, 'file'])->name('requests.file');
});