<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

Route::get('/', HomeController::class ); // MOSTRAR LA PÁGINA PRINCIPAL LANDING ECOMMERCE

// Una sola linea declara las 7 rutas del CRUD y les pone nombre (product.index,
// product.store, product.edit...). Se usa 'product' en singular para conservar
// las URLs que ya tenia el proyecto: /product, /product/create, /product/7
Route::resource('product', ProductController::class);


/* ------------------------------------------------------------------
   RUTAS QUE NECESITA BREEZE
   El instalador sobrescribe este archivo completo. Lo de arriba se
   restauro con git checkout y aqui abajo se volvio a pegar a mano lo
   unico que Breeze si necesita para funcionar.
   ------------------------------------------------------------------ */

// Breeze manda al usuario a la ruta 'dashboard' despues de iniciar sesion o
// registrarse. Sin ella el login truena con RouteNotFoundException. Se deja
// redirigiendo al catalogo, que es la pagina util de este proyecto.
Route::get('/dashboard', fn () => redirect()->route('product.index'))
    ->middleware('auth')
    ->name('dashboard');

// Pantalla de perfil que trae Breeze: editar datos, cambiar clave, borrar cuenta.
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de login, registro, logout y recuperacion de clave.
require __DIR__.'/auth.php';


//todo apuntando al mismo css (crealo) en la carpeta public/css/style.css
