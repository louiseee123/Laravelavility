<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
Route::get('/ping', fn() => 'pong');


Route::get('/products', [ProductController::class, 'getAllProducts']);

Route::get('/product-info/{id}', [ProductController::class, 'getProductsById']);

Route::post('/create', [ProductController::class, 'createProduct']);

Route::put('/update/{id}', [ProductController::class, 'updateProduct']);

Route::delete('/delete/{id}', [ProductController::class, 'deleteProduct']);
