# CLAUDE.md — Contexto del proyecto TechZone

> Archivo de contexto para Claude Code. Describe el estado real del proyecto a
> **17 de septiembre de 2026**. Si algo cambia (rutas, modelos, esquema),
> actualiza este archivo.

---

## 1. Qué es esto

**TechZone** — e-commerce de tecnología hecho en Laravel para la asignatura
**Desarrollo Backend** (Universidad Autónoma de Bucaramanga, docente Fabián
Enrique Suárez Carvajal). Autor: **Camilo Calderón** (`@CamiloCalder0n`).

Es un **proyecto de clase que crece taller a taller**: empezó con rutas y
vistas estáticas, luego migraciones/modelos/factories, y ahora las vistas ya
leen de la base de datos. Cada taller se entrega con commits pequeños y
descriptivos.

Repo: `https://github.com/CamiloCalder0n/Proyecto_En_Clase`
Rama de trabajo: **`mi-trabajo`** (la principal es `main`).

**Último taller (terminado 17/09/2026):** CRUD de productos + autenticación.
El enunciado del docente está en `docs/taller-crud-productos.md`. ⚠️ Está escrito para
un proyecto en blanco (tablas `categories`/`products`, rutas `products.*`, layout
`layouts/app`), así que **no se copia literal**: la traducción está en la sección 11.

---

## 2. Stack

| Cosa | Versión / valor |
|---|---|
| Laravel | **13.26.1** |
| PHP | ^8.3 |
| Base de datos | **MySQL** — `db_ecommerce` en `127.0.0.1:3306`, user `root`, sin password |
| Frontend | **CSS puro** en `public/css/style.css` (~1560 líneas). Sin Bootstrap ni Tailwind en las páginas propias |
| Autenticación | **Laravel Breeze** ^2.4 (stack blade) |
| Node / npm | **Sí se usa desde Breeze**: `npm install && npm run build` genera los assets de las vistas de Breeze. Las páginas propias del sitio no usan `@vite` |
| Idioma | `APP_LOCALE=es` con `lang/es/` traducido; `APP_FALLBACK_LOCALE=en` |
| phpMyAdmin | El usuario inspecciona la BD ahí (`localhost/phpmyadmin`) |

Arrancar: `php artisan serve` → `http://127.0.0.1:8000`

⚠️ Existe un `database/database.sqlite` residual de cuando el proyecto usaba
SQLite. **No se usa**: el `.env` apunta a MySQL. No lo tomes como fuente de datos.

---

## 3. Base de datos

Las tablas de dominio llevan el prefijo **`table_`** (decisión del docente), así
que **todos los modelos declaran `$table` a mano**. Ojo con esto: Eloquent por
convención buscaría `products`, no `table_products`.

### `table_categories`
| Columna | Tipo |
|---|---|
| id | bigint PK |
| name | string |
| description | text |
| timestamps | |

### `table_products`
| Columna | Tipo |
|---|---|
| id | bigint PK |
| name | string |
| description | text |
| price | decimal(12,2) |
| stock | integer, default 0 |
| url | string (URL de la imagen) |
| rating | decimal(2,1), default 0 |
| category_id | FK → `table_categories.id`, `onDelete('cascade')` |
| timestamps | |

### `table_cart_items`
| Columna | Tipo |
|---|---|
| id | bigint PK |
| quantity | integer |
| user_id | FK → `users.id`, cascade |
| product_id | FK → `table_products.id`, cascade |
| timestamps | |

`users`, `cache` y `jobs` son las migraciones por defecto de Laravel (sin tocar).

### Datos actuales (sembrados con `db:seed`)
- **1002 categorías** (2 a mano: "Tecnologia" y "Ropa" + 1000 del factory)
- **100 productos**
- **1 usuario** (`test@example.com`)

`DatabaseSeeder` crea las categorías **antes** que los productos, porque
`ProductFactory` hace `Category::inRandomOrder()->value('id')` — si no hay
categorías, `category_id` queda `null` y la FK revienta.

---

## 4. Modelos (`app/Models/`)

| Modelo | Tabla | Relaciones |
|---|---|---|
| `Product` | `table_products` | `category()` → `belongsTo(Category)` |
| `Category` | `table_categories` | `products()` → `hasMany(Product)` |
| `CartItem` | `table_cart_items` | `user()`, `product()` → `belongsTo` |
| `User` | `users` | `cartItems()` → `hasMany(CartItem)` |

Todos los modelos de dominio declaran `$fillable`. El de `Product` es:
`name, description, price, stock, url, rating, category_id`.
Sin esa lista, `Product::create()` lanza `MassAssignmentException`.

---

## 5. Rutas (`routes/web.php`)

```php
Route::get('/', HomeController::class);

// PROTEGIDO primero (registra /product/create)
Route::middleware('auth')->group(function () {
    Route::resource('product', ProductController::class)->except(['index', 'show']);
});

// PUBLICO despues
Route::resource('product', ProductController::class)->only(['index', 'show']);

Route::get('/dashboard', fn () => redirect()->route('product.index'))
    ->middleware('auth')->name('dashboard');
Route::middleware('auth')->group(function () { /* profile.edit/update/destroy */ });
require __DIR__.'/auth.php';   // login, register, logout, contraseñas (Breeze)
```

Nombres: `product.index`, `product.create`, `product.store`, `product.show`,
`product.edit`, `product.update`, `product.destroy`. Singular, para conservar las
URLs originales.

⚠️ **El orden de los dos bloques es crítico.** El protegido va **arriba** porque
registra `/product/create`. Al revés, `/product/{product}` se declara primero y
Laravel lee `create` como un id → **404 en lugar de redirigir al login**. Ya pasó
una vez; está comentado en el archivo.

---

## 6. Controladores (`app/Http/Controllers/`)

### `ProductController`
Siete métodos. Usa `ProductRequest` en `store()` y `update()`.
- `index()` → `Product::with('category')->latest('id')->paginate(12)` como **`$products`**
- `create()` → **`$categorias`** (`Category::orderBy('name')->get()`, son objetos)
- `store(ProductRequest $r)` → `Product::create($r->validated())` + redirect con `success`
- `show(Product $product)` → **Route Model Binding**; pasa `$product` y `$relacionados`
- `edit(Product $product)` → **`$product`** y **`$categorias`**
- `update(ProductRequest $r, Product $p)` / `destroy(Product $p)` → redirect con `success`

`with('category')` **no es opcional**: las vistas hacen `$producto->category->name`
dentro del `@foreach`. Sin eager loading son 101 consultas en vez de 2 (N+1).

### `HomeController`
Es **invocable** (`__invoke`). Todavía **no usa la base de datos**: tiene dos
arreglos PHP hardcodeados, `$categorias` (6 con imágenes de Unsplash) y
`$destacados` (8 productos). Migrarlo a Eloquent es trabajo pendiente natural.

---

## 7. Vistas (`resources/views/`)

```
layout/app.blade.php      → <html>, @yield, @include header/footer, link al CSS
                             con ?v={{ filemtime(...) }}, y el bloque de
                             mensaje flash session('success')
layout/header.blade.php   → navbar con @auth / @guest + subnav
layout/footer.blade.php   → footer de 4 columnas
welcome.blade.php         → ruta /
product/index.blade.php   → catálogo, tarjetas, acciones @auth, paginador
product/create.blade.php  → formulario POST a product.store
product/edit.blade.php    → formulario PUT a product.update
product/show.blade.php    → ficha de detalle
auth/login|register       → reescritas con el layout y el CSS del proyecto
auth/(las otras 4)        → como las dejó Breeze, con Tailwind
vendor/pagination/techzone.blade.php → paginador propio con la clase .paginacion
```

Patrón: `@extends('layout.app')` + `@section('titulo', ...)` + `@section('content')`.

### Variables que espera cada vista (¡crítico!)
| Vista | Variables |
|---|---|
| `welcome` | `$categorias` (arreglos), `$destacados` |
| `product/index` | `$products` (paginador) |
| `product/create` | `$categorias` (modelos Category) |
| `product/edit` | `$product`, `$categorias` |
| `product/show` | `$product`, `$relacionados` |

### Clases propias añadidas al CSS en el taller
`.aviso-exito`, `.aviso-error`, `.campo-error`, `.con-error`, `.acciones-card`,
`.btn-accion`, `.btn-accion-borrar`, `.form-angosto`, `.campo-inline`,
`.enlace-suave`, `.nav-boton`, `.paginacion .deshabilitado`.

---

## 8. Convenciones del proyecto

- **Idioma mezclado, y así se queda**: las columnas y los modelos van en inglés
  (`name`, `price`, `stock`), las variables de las vistas y los comentarios van
  en español (`$categorias`, `$relacionados`, `$siguienteId`). Respeta lo que ya
  existe en cada archivo.
- **Comentarios cortos, en español, sin tildes dentro del código PHP.** El
  código de clase está comentado para explicar el *porqué*, no el *qué*.
- **CSS**: todo en `public/css/style.css`, organizado en secciones numeradas con
  variables CSS. Paleta: índigo `#0f0a1e`, violeta `#7b5cfa`, lima `#ccff4d`.
  Iconos **SVG en línea**, nunca emojis ni librerías de iconos.
- **Imágenes**: siempre con `onerror="this.src='https://placehold.co/...'"` como
  respaldo, porque las URLs de Unsplash/Faker fallan sin red.
- **Commits**: mensajes cortos en español, uno por avance ("Modelos", "Factory de
  Product con 100 registros"). **Este repo NO lleva el trailer
  `Co-Authored-By`** — es una entrega académica del estudiante.

---

## 9. Errores ya resueltos (no repetirlos)

### `Undefined variable $products` en el `@foreach` (17/09/2026)
`ProductController@index` mandaba `compact('listaDeproductos')` pero la vista
pedía `$products`. **El nombre dentro de `compact()` es literalmente el nombre de
la variable en el Blade.** Lo mismo pasaba en `create` y `show`, que no mandaban
nada. Arreglado haciendo que el controlador use los nombres que la vista espera.

**Cómo diagnosticar rápido esto:** cuando un `@foreach` falla, el problema casi
nunca está en el Blade — compara el `compact()` del controlador con la variable
del `@foreach`.

### `/product/create` devolvía 404 en vez de redirigir al login (17/09/2026)
Al partir `Route::resource` en un bloque público y uno protegido, el público quedó
primero, así que `GET /product/{product}` se registró **antes** que `/product/create`
y Laravel leyó `create` como el id de un producto → `findOrFail('create')` → 404.
**Regla:** en `web.php` el bloque con `middleware('auth')` va **arriba**, porque es
el que declara `/product/create`.

### Breeze sobrescribe archivos al instalarse (17/09/2026)
`php artisan breeze:install blade` reemplaza `routes/web.php` **completo** y toca
`welcome.blade.php`, `package.json`, `vite.config.js`, `resources/css/app.css` y
`resources/js/app.js`. Se sobrevivió porque el árbol de git estaba limpio:
`git checkout routes/web.php resources/views/welcome.blade.php` y luego se volvió a
pegar a mano lo que Breeze sí necesita (ruta `dashboard`, rutas de perfil y el
`require __DIR__.'/auth.php'`). Sin la ruta `dashboard` el login truena con
`RouteNotFoundException`.

### La validación del navegador puede tapar la del servidor (17/09/2026)
Los inputs `type="number"` con `min`/`max` bloquean el envío antes de llegar a PHP.
Para probar de verdad el `ProductRequest` hay que desactivarla:
`form.noValidate = true` desde la consola o el script de pruebas.

### Mezcla de sintaxis array/objeto en las vistas
Las vistas usan `$producto['name']` y `$producto->category->name` indistintamente.
Funciona porque los modelos Eloquent implementan `ArrayAccess`. No es un error,
pero si se toca una vista conviene ir hacia `->`.

⚠️ Hay comparaciones estrictas tipo `$product['stock'] === 0` y
`@disabled($product['stock'] === 0)`. Con MySQL `stock` llega como `int` y
funciona, pero si alguna vez se castea a string dejarían de funcionar en silencio.
Si se toca esa zona, pasar a `== 0` o agregar `protected $casts`.

---

## 10. Estado y trabajo pendiente

**Taller de CRUD + autenticación: TERMINADO** (17/09/2026, 6 commits, `bfa8a01`..`1921dd9`)

✅ Migraciones, modelos, factories y seeder
✅ Las 4 vistas con `@extends` del layout
✅ `$fillable` y todas las relaciones (`Category::products()`, `CartItem::user()`, `::product()`)
✅ `ProductRequest` con las reglas centralizadas y mensajes en español
✅ `Route::resource('product')` — 7 rutas con nombre, URLs intactas
✅ CRUD completo: `store`, `edit`, `update`, `destroy` + Route Model Binding
✅ Formularios de crear y editar con `@csrf`, `old()` y `@error`
✅ Paginación real de 12 en 12 con plantilla propia (`vendor/pagination/techzone`)
✅ Laravel Breeze: login, registro, logout, recuperación de contraseña
✅ Login y registro reescritos con el CSS del proyecto
✅ Middleware `auth` en las rutas de escritura + `@auth` / `@guest` en las vistas
✅ Mensajes de validación en español (`lang/es/`, `APP_LOCALE=es`)
✅ README actualizado

⬜ `HomeController` sigue con arreglos hardcodeados, no usa Eloquent
⬜ Los filtros del sidebar y el `<select>` de orden en `/product` son decorativos
⬜ El buscador del navbar es decorativo
⬜ El carrito no existe: `CartItem` solo tiene su modelo y sus relaciones
⬜ Las vistas de Breeze que no se restilizaron (recuperar contraseña, perfil,
   `layouts/app`) siguen con Tailwind; nada del sitio enlaza a ellas salvo el
   "¿Olvidaste tu contraseña?" del login

---

## 11. Traducción del taller CRUD → este proyecto

Diferencias entre `docs/taller-crud-productos.md` y lo que aplica aquí:

| El taller dice | Aquí va | Por qué |
|---|---|---|
| `exists:categories,id` | `exists:table_categories,id` | La tabla lleva prefijo `table_` |
| `Route::resource('products', ...)` | `Route::resource('product', ...)` | Conserva las URLs actuales y los enlaces del header/footer |
| `products.index`, `products.store` | `product.index`, `product.store` | Consecuencia de lo anterior |
| `views/products/` | `views/product/` | Carpeta existente |
| `layouts/app.blade.php` | `layout/app.blade.php` | Layout existente (singular) |
| `<table border="1">` | Grilla `.card-producto` | El catálogo ya está diseñado |
| `paginate(10)` | `paginate(12)` + paginador propio | 12 cuadra con la grilla; `links()` por defecto usa clases de Tailwind |
| Valida `name, description, price, category_id` | + `stock`, `url`, `rating` | En `table_products` son NOT NULL y `url` no tiene default |
| Formulario con campo `id` | Sin campo `id` | Es autoincremental |
| `<select name="category">` con nombres | `<select name="category_id">` con ids | La FK necesita el id |

⚠️ El bloque del `ProductRequest` en el documento original del docente traía HTML
pegado dentro de la clase PHP (`@yield('content')`, `</main>`, `</body>`, `</html>`):
es un error de copiar/pegar del enunciado y no se transcribe.

---

## 12. Comandos útiles

```bash
php artisan serve                 # levantar en :8000
php artisan migrate:fresh --seed  # recrear BD y resembrar (¡borra todo!)
php artisan route:list --path=product
php artisan view:clear            # si un cambio en Blade no se refleja
php artisan tinker                # inspeccionar modelos
tail -f storage/logs/laravel.log  # ver el error real detrás de un 500
```

Para probar que las rutas renderizan sin abrir el navegador, montar un script en
el scratchpad que haga `require vendor/autoload.php`, `bootstrap/app.php` y
`$kernel->handle(Request::create('/product'))`, e imprimir el status code.
