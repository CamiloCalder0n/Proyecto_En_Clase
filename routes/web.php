<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/', HomeController::class );

Route::get('/product', [ProductController::class, 'index']);// MOSTRAR EL LISTADO DE PRODUCTOS

Route::get('/product/create', [ProductController::class, 'create']);// MOSTRAR EL FORMULARIO PARA CREAR UN NUEVO PRODUCTO

Route::get('/product/{idProduct}', [ProductController::class, 'show']);// MOSTRAR EL DETALLE DE UN PRODUCTO



