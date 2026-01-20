<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CashierController; // Add this import

Route::get('/', function () {
    return view('welcome');
});

// Product Management
Route::get('/products', [ProductController::class, 'ProductManagement']);
Route::post('/add-product', [ProductController::class, 'AddProduct']);
Route::post('/edit-product', [ProductController::class, 'EditProduct']);
Route::post('/delete-product', [ProductController::class, 'ProductDelete']);

// Cashier Management (add these new routes)
Route::get('/cashier', [CashierController::class, 'cashierManagement']); // View for management (optional, if you create a view)
Route::post('/cash-in', [CashierController::class, 'cashIn']);
Route::post('/cash-out', [CashierController::class, 'cashOut']);



