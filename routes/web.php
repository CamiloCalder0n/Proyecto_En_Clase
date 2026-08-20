<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/', HomeController::class ); // MOSTRAR LA PÁGINA PRINCIPAL LANDING ECOMMERCE

Route::prefix('product')->controller(ProductController::class)->group(function() {
    Route::get('/', 'index');// MOSTRAR EL LISTADO DE PRODUCTOS
    Route::get('/create', 'create');// MOSTRAR EL FORMULARIO PARA CREAR UN NUEVO PRODUCTO
    Route::get('/{idProduct}', 'show');// MOSTRAR EL DETALLE DE UN PRODUCTO
});



//todo apuntando al mismo css (crealo) en la carpeta public/css/style.css