<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SalesController;

// Root
Route::redirect('/', '/home');

//Home
Route::get('/home', [HomeController::class, 'index']);

//Products
Route::prefix('category')->group(function () {
    Route::get('/food-beverage', [ProductController::class, 'index']);
    Route::get('/beauty-health', [ProductController::class, 'beautyHealth']);
    Route::get('/home-care', [ProductController::class, 'homeCare']);
    Route::get('/baby-care', [ProductController::class, 'babyCare']);
});

//User (Route parameter)
Route::get('/user/{id}/{name}', [UserController::class, 'profile']);

//Sales
Route::get('/sales', [SalesController::class, 'index']);

