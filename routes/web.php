<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;


/* Route::get('/', function () {
    return view('list_products');
});

*/

Route::get('/', [ProductController::class, 'list_products']);

Route::get('/list_products', [ProductController::class, 'list_products']);



Route::get('/add_products', [ProductController::class, 'add_products']);

Route::post('/save_products', [ProductController::class, 'save_products'])
    ->name('save_products');

    
    Route::post('/update_products', [ProductController::class, 'update_products'])
    ->name('update_products');


Route::get('/edit_products/{id}', [ProductController::class, 'edit_products']);

Route::delete('/products/{id}', [ProductController::class, 'destroy'])
    ->name('products.destroy');


Route::get('/view_products/{id}', [ProductController::class, 'view_products']);
