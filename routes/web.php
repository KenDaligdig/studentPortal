<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentRequestController as Docs;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,web-login');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1,web-register');
});

Route::middleware('auth')->group(function () {
    Route::redirect('/dashboard', '/requests')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('requests', Docs::class)
        ->except('show')
        ->parameters(['requests' => 'doc'])
        ->middlewareFor('store', 'throttle:5,1,web-request-create')
        ->middlewareFor(['update', 'destroy'], 'throttle:10,1,web-request-mutate');
    Route::patch('/requests/{doc}/status', [Docs::class, 'status'])
        ->middleware('throttle:30,1,web-request-review')
        ->name('requests.status');
    Route::get('/requests/{doc}/file', [Docs::class, 'file'])->name('requests.file');
});
