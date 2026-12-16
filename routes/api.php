<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DocumentRequestController as Docs;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('requests', Docs::class)
        ->parameters(['requests' => 'doc'])
        ->names('api.requests');
});