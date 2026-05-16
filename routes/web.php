<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return redirect('/products');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/products', [ProductController::class, 'index']);

    Route::middleware(['admin'])->group(function () {

        Route::get('/admin/products/create', [ProductController::class, 'create']);

        Route::post('/admin/products', [ProductController::class, 'store']);

        Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit']);

        Route::put('/admin/products/{product}', [ProductController::class, 'update']);

        Route::delete('/admin/products/{product}', [ProductController::class, 'destroy']);
    });
});

require __DIR__.'/auth.php';