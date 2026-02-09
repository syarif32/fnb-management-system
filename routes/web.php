<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Api\ProductController; 
use App\Http\Controllers\Api\TransactionController;
use Inertia\Inertia;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Inventory & Products
    // Kita arahkan /inventory ke method index milik ProductController yang ada di Api
    Route::get('/inventory', [ProductController::class, 'index'])->name('inventory');
Route::post('/categories', [App\Http\Controllers\Api\CategoryController::class, 'store'])->name('categories.store');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::post('/products/{product}', [ProductController::class, 'update'])->name('products.update'); // Gunakan POST untuk update dengan file
    Route::post('/products/{product}/stock', [ProductController::class, 'updateStock'])->name('products.updateStock');
    Route::get('/pos', [TransactionController::class, 'index'])->name('pos');
    // Page Placeholders (Agar Sidebar tidak error)
    // Route::get('/pos', fn () => Inertia::render('Transaction/POS'))->name('pos');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/attendance', fn () => Inertia::render('Attendance/Index'))->name('attendance.index');
    Route::get('/reports', fn () => Inertia::render('Report/Index'))->name('reports.index');
    Route::get('/settings', fn () => Inertia::render('Settings/Index'))->name('settings.index');
    Route::post('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])
    ->name('products.adjust-stock');
Route::put('/stores/{store}', [App\Http\Controllers\Api\StoreController::class, 'update'])->name('stores.update');
});

require __DIR__.'/auth.php';