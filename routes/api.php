<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;

// AUTH ROUTES
Route::prefix('auth')->group(function () {

    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');

    Route::middleware('auth:api')->group(function () {
        Route::get('profile', [AuthController::class, 'profile']);
        Route::post('logout', [AuthController::class, 'logout']); // 
    });
});


// BOOK ROUTES (PROTECTED)
Route::middleware('auth:api')->group(function () {

    Route::prefix('books')->group(function () {

        Route::post('/', [BookController::class, 'store']);
        Route::get('/', [BookController::class, 'index']);
        Route::get('{id}', [BookController::class, 'show']);
        Route::put('{id}', [BookController::class, 'update']);
        Route::delete('{id}', [BookController::class, 'destroy']);

    });

});