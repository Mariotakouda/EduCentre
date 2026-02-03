<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register/student', [AuthController::class, 'registerStudent']);

Route::middleware('auth:sanctum')->group(function () {

    Route::middleware('admin')->group(function () {
        Route::apiResource('teachers', TeacherController::class);
    });
});
