<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.dashboard');
});

Route::get('/dashboard', function () {
    return view('page.dashboard');
});


Route::controller(ProductController::class)->group(function() {
    Route::get('/view-product', 'viewProduct')->name('view'); 
    Route::get('/show-form-product', 'showForm')->name('showForm');
    Route::post('/addProduct', 'addProduct')->name('addProduct');

    Route::get('/products/{id}/edit', 'edit')->name('edit'); 
    Route::put('/products/{id}', 'update')->name('update'); 

    Route::delete('/products/{id}', 'destroy')->name('destroy');
});


