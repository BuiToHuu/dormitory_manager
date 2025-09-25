<?php

use Illuminate\Support\Facades\Route;
use Modules\User\app\Http\Controllers\UserController;

Route::middleware(['jwt'])->prefix('v1')->group(function () {
    // Route::apiResource('users', UserController::class)->names('user');
    Route::get('/profile', [UserController::class, 'me']);

});

Route::prefix('v1')->group(function () {
    Route::post('/register', [UserController::class, 'store']);
});