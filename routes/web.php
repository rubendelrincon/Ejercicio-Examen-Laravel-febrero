<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// Redirigir la home a productos
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Rutas CRUD de productos
Route::resource('products', ProductController::class);
