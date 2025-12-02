<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::resource('users', UserController::class);

Route::get('inventory', [ProductController::class, 'inventory'])->name('inventory');

Route::get('/', function () {
    return view('welcome');
});
