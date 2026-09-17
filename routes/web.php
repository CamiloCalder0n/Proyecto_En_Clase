<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/', HomeController::class ); // MOSTRAR LA PÁGINA PRINCIPAL LANDING ECOMMERCE

// Una sola linea declara las 7 rutas del CRUD y les pone nombre (product.index,
// product.store, product.edit...). Se usa 'product' en singular para conservar
// las URLs que ya tenia el proyecto: /product, /product/create, /product/7
Route::resource('product', ProductController::class);



//todo apuntando al mismo css (crealo) en la carpeta public/css/style.css
