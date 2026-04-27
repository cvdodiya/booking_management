<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TreatmentController;
use App\Http\Controllers\Api\DoctorSlotController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\AvailableSlotController;

Route::post('/login', [AuthController::class, 'login']);

// Public APIs
Route::get('/users', [UserController::class, 'index']);
Route::get('/treatments', [TreatmentController::class, 'index']);
Route::get('/available-slots', [AvailableSlotController::class, 'index']);
Route::post('/bookings', [BookingController::class, 'store']);

// Authenticated APIs
Route::middleware('auth:sanctum')->group(function () {
    Route::put('/users/me', [UserController::class, 'update']);

    Route::get('/bookings', [BookingController::class, 'index']);

    Route::middleware('role:admin')->group(function () {
        Route::post('/users', [UserController::class, 'store']);
        Route::post('/treatments', [TreatmentController::class, 'store']);
        Route::put('/treatments/{treatment}', [TreatmentController::class, 'update']);
        Route::delete('/treatments/{treatment}', [TreatmentController::class, 'destroy']);
    });

    Route::middleware('role:doctor')->group(function () {
        Route::post('/doctor-slots', [DoctorSlotController::class, 'store']);
        Route::get('/doctor-slots', [DoctorSlotController::class, 'index']);
        Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    });
});