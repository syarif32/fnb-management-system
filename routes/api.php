<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StoreController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\AttendanceController;

Route::middleware('auth:sanctum')->group(function () {
    // Store Management
    Route::apiResource('stores', StoreController::class);
    Route::post('stores/{store}/settings', [StoreController::class, 'updateSettings']);

    // Product & Stock
    Route::apiResource('products', ProductController::class);
    Route::post('products/{product}/stock', [ProductController::class, 'updateStock']);

    // Transactions (POS)
    Route::post('transactions', [TransactionController::class, 'store']);

    // Attendance (GPS & Face)
    Route::post('attendance/check-in', [AttendanceController::class, 'checkIn']);
    Route::post('attendance/check-out/{id}', [AttendanceController::class, 'checkOut']);
    Route::get('attendance/history', [AttendanceController::class, 'history']);
});