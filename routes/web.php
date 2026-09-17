<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

Route::get('/', HomeController::class ); // MOSTRAR LA PÁGINA PRINCIPAL LANDING ECOMMERCE

/* ------------------------------------------------------------------
   PRODUCTOS: acceso publico vs acceso restringido
   Se usa 'product' en singular para conservar las URLs que ya tenia el
   proyecto: /product, /product/create, /product/7
   ------------------------------------------------------------------ */

// --- ACCESO RESTRINGIDO (requiere iniciar sesion) ---
// Todo lo que crea, modifica o borra queda detras del middleware auth.
// Esta es la proteccion de verdad: aunque alguien escriba la URL a mano,
// el servidor lo devuelve al login. El @auth de las vistas solo esconde
// los botones, no protege nada.
//
// OJO CON EL ORDEN: este bloque va ARRIBA del publico a proposito, porque
// registra /product/create. Si fuera al reves, /product/{product} se
// declararia primero y Laravel leeria "create" como el id de un producto,
// devolviendo un 404 en vez de mandar al login.
Route::middleware('auth')->group(function () {
    Route::resource('product', ProductController::class)
        ->except(['index', 'show']);
});

// --- ACCESO PUBLICO (solo consulta) ---
// Cualquier visitante puede ver el catalogo y el detalle de un producto.
Route::resource('product', ProductController::class)
    ->only(['index', 'show']);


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
