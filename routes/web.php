<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/products/', [App\Http\Controllers\HomeController::class, 'products'])->name('products');

Route::get('/cart/' ,[App\Http\Controllers\HomeController::class, 'cart'])->name('cart');

Auth::routes();
Route::get('/admin/', [App\Http\Controllers\AdminController::class, 'admin'])->name('admin');



