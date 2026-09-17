# Taller Práctico: CRUD de Productos y Protección Final con Autenticación

> Enunciado original del taller, tal como lo entregó el docente.
> La adaptación a este proyecto (tablas con prefijo `table_`, rutas en singular,
> layout y CSS propios) está documentada en `CLAUDE.md`.

**Flujo Construcción Interactiva (Bottom-Up)**

Desarrollo paso a paso: primero construimos toda la funcionalidad del CRUD y, como paso final, aplicamos la capa de seguridad y bloqueo de accesos.

## 1. Estrategia de Aprendizaje

Construiremos el proyecto mediante un enfoque incremental de 5 pasos:

1. **Paso 1**: Reglas de validación para proteger la integridad de los datos.
2. **Paso 2**: Lógica del controlador (Crear, Leer, Editar, Eliminar).
3. **Paso 3**: Interfaz gráfica en Blade (Vistas y Formularios funcionales sin restricciones).
4. **Paso 4**: Instalación del módulo de autenticación (Laravel Breeze).
5. **Paso 5 (Cierre de Seguridad)**: Agrupación de rutas con Middleware auth y protección visual con directivas @auth de Blade.

## 2. Paso a Paso Guiado

### PASO 1: Centralizar la Validación con FormRequest

Genera la clase de validación en la terminal:

```bash
php artisan make:request ProductRequest
```

Edita `app/Http/Requests/ProductRequest.php`:

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'          => 'required|string|max:255',
            'description'   => 'required|string',
            'price'         => 'required|numeric|min:0',
            'category_id'   => 'required|exists:categories,id',
        ];
    }
}
```

#### ¿Para qué sirve esto estratégicamente?

- **Separación de Responsabilidades**: Mantiene el controlador limpio de reglas de validación.
- **Seguridad de Base de Datos**: La regla `exists:categories,id` previene errores de clave foránea en la base de datos al validar que la categoría elegida existe realmente.

---

### PASO 2: Construir el Controlador de Recursos (ProductController)

Crea el controlador con los métodos del CRUD:

```bash
php artisan make:controller ProductController --model=Product
```

Implementa la lógica en `app/Http/Controllers/ProductController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    public function index()
    {
        // Carga ansiosa para evitar el problema de rendimiento N+1
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        Product::create($request->validated());
        return redirect()->route('products.index')->with('success', 'Producto creado correctamente.');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Producto eliminado correctamente.');
    }
}
```

#### ¿Para qué sirve esto estratégicamente?

- **Route Model Binding** (`Product $product`): Laravel busca automáticamente en la BD el registro por su ID y lanza un error 404 si el producto no existe.
- **Asignación Masiva Segura** (`$request->validated()`): Inyecta de forma limpia y segura solo los campos que superaron las reglas del ProductRequest.

---

### PASO 3: Construir las Vistas Blade del CRUD

Diseñaremos las plantillas para listar, crear y editar productos. Las rutas base en `routes/web.php` deben estar declaradas para permitir el funcionamiento de las vistas:

```php
// Declaración inicial de rutas en routes/web.php para probar la interfaz
use App\Http\Controllers\ProductController;

Route::resource('products', ProductController::class);
```

#### A. Layout Base (`resources/views/layouts/app.blade.php`)

```html
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
</head>
<body>
    <nav>
        <a href="{{ route('products.index') }}">Catálogo</a>
        <a href="{{ route('products.create') }}">+ Crear Producto</a>
    </nav>

    <main>
        @if(session('success'))
            <div style="background: #d1e7dd; color: #0f5132; padding: 10px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
```

#### B. Tabla de Productos (`resources/views/products/index.blade.php`)

```blade
@extends('layouts.app')

@section('content')
<h1>Lista de Productos</h1>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>
                    <a href="{{ route('products.show', $product) }}">Ver</a>
                    <a href="{{ route('products.edit', $product) }}">Editar</a>

                    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('¿Eliminar producto?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $products->links() }}
@endsection
```

#### C. Formulario de Creación (`resources/views/products/create.blade.php`)

```blade
@extends('layouts.app')

@section('content')
<h1>Nuevo Producto</h1>

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <div>
        <label>Nombre:</label><br>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name') <br><small style="color:red;">{{ $message }}</small>@enderror
    </div><br>

    <div>
        <label>Categoría:</label><br>
        <select name="category_id">
            <option value="">-- Seleccione --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <br><small style="color:red;">{{ $message }}</small>@enderror
    </div><br>

    <div>
        <label>Precio:</label><br>
        <input type="number" step="0.01" name="price" value="{{ old('price') }}">
        @error('price') <br><small style="color:red;">{{ $message }}</small>@enderror
    </div><br>

    <div>
        <label>Descripción:</label><br>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description') <br><small style="color:red;">{{ $message }}</small>@enderror
    </div><br>

    <button type="submit">Guardar Producto</button>
</form>
@endsection
```

#### ¿Para qué sirve esto estratégicamente?

- **@csrf**: Protege la aplicación contra ataques de falsificación de petición en sitios cruzados. Sin el token, Laravel aborta la acción con un error 419.
- **old('campo')**: Mantiene los datos rellenados por el usuario si la validación falla, evitando tener que escribir todo de nuevo.

---

### PASO 4: Instalar la Autenticación del Sistema

Una vez comprobado que el CRUD funciona perfectamente, instalamos la estructura de Login/Registro oficial con Laravel Breeze:

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
php artisan migrate
npm install && npm run dev
```

---

### PASO 5 (FINAL): Asegurar el Sistema con Middleware y Directivas Blade

Ahora "cerraremos el candado" aplicando seguridad tanto en el backend (servidor) como en el frontend (vista).

#### 1. Protección de Servidor en `routes/web.php`

Reemplaza la definición básica del recurso por la separación explícita entre rutas públicas y restringidas:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// --- ACCESO PÚBLICO (Solo consulta) ---
Route::get('/', [ProductController::class, 'index']);
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// --- ACCESO RESTRINGIDO (Requiere iniciar sesión) ---
Route::middleware(['auth'])->group(function () {
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
});

require __DIR__.'/auth.php';
```

#### 2. Protección Visual en Blade

Actualiza la barra de navegación en `resources/views/layouts/app.blade.php` usando las directivas @auth y @guest:

```blade
<nav>
    <a href="{{ route('products.index') }}">Catálogo</a>

    {{-- Visible ÚNICAMENTE para usuarios autenticados --}}
    @auth
        <span>Hola, {{ Auth::user()->name }}</span>
        <a href="{{ route('products.create') }}">+ Crear Producto</a>

        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit">Cerrar Sesión</button>
        </form>
    @endauth

    {{-- Visible ÚNICAMENTE para visitantes no autenticados --}}
    @guest
        <a href="{{ route('login') }}">Iniciar Sesión</a>
        <a href="{{ route('register') }}">Registrarse</a>
    @endguest
</nav>
```

Oculta los botones de modificación en la tabla (`resources/views/products/index.blade.php`):

```blade
<td>
    <a href="{{ route('products.show', $product) }}">Ver</a>

    {{-- Opciones administrativas ocultas para visitantes --}}
    @auth
        <a href="{{ route('products.edit', $product) }}">Editar</a>

        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('¿Eliminar?')">Eliminar</button>
        </form>
    @endauth
</td>
```

#### ¿Por qué es estratégico este paso final?

- **Doble Capa de Protección**: La directiva @auth oculta la interfaz visualmente para mejorar la experiencia de usuario (UX). Sin embargo, la seguridad real la otorga el middleware(['auth']) en el servidor, impidiendo el paso incluso si alguien intenta forzar la URL manualmente.

---

## 3. Conclusión de Aprendizaje

Al finalizar el taller, los estudiantes habrán experimentado cómo construir una solución funcional completa antes de asegurar sus accesos, aplicando las mejores prácticas de validación, arquitectura de controladores y seguridad por capas en Laravel.
