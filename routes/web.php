<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Trang Dashboard (trang chính)
Route::get('/', [ProductController::class, 'dashboard'])->name('dashboard');

// CRUD Product (tự tạo đầy đủ route)
Route::resource('products', ProductController::class);