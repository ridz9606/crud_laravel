<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Website routes
Route::get('/', [ProductController::class, 'index']);
Route::get('/dashboard', [ProductController::class, 'index']);
Route::get('/delete_product/{id}', [ProductController::class, 'destroy']);
Route::get('add_product', [ProductController::class, 'create']);
Route::post('add_product', [ProductController::class, 'store']);
Route::get('edit_product/{id}', [ProductController::class, 'edit']);
Route::post('edit_product/{id}', [ProductController::class, 'update']);