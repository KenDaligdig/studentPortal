<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DocumentRequestController as Docs;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,api-login');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1,api-register');

Route::middleware(['auth:sanctum', 'throttle:60,1,api'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::patch('/requests/{doc}/status', [Docs::class, 'status'])
        ->middleware('throttle:30,1,api-request-review');
    Route::apiResource('requests', Docs::class)
        ->parameters(['requests' => 'doc'])
        ->names('api.requests')
        ->middlewareFor('store', 'throttle:5,1,api-request-create')
        ->middlewareFor(['update', 'destroy'], 'throttle:10,1,api-request-mutate');
});
