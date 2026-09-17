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

**Taller en curso:** CRUD de productos + autenticación. El enunciado del docente está
en `docs/taller-crud-productos.md`. ⚠️ Está escrito para un proyecto en blanco (tablas
`categories`/`products`, rutas `products.*`, layout `layouts/app`), así que **no se
copia literal**: la traducción a este proyecto está en la sección 11.

---

## 2. Stack

| Cosa | Versión / valor |
|---|---|
| Laravel | **13.26.1** |
| PHP | ^8.3 |
| Base de datos | **MySQL** — `db_ecommerce` en `127.0.0.1:3306`, user `root`, sin password |
| Frontend | **CSS puro** en `public/css/style.css` (1450 líneas). Sin Bootstrap, sin Tailwind, sin Vite |
| Node / npm | **No se usa.** Ninguna vista tiene `@vite` |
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

| Modelo | Tabla | Relaciones definidas |
|---|---|---|
| `Product` | `table_products` | `category()` → `belongsTo(Category)` |
| `Category` | `table_categories` | **ninguna** |
| `CartItem` | `table_cart_items` | **ninguna** |
| `User` | `users` | `cartItems()` → `hasMany(CartItem)` |

**Faltantes conocidos** (probable material del próximo taller):
- `Category::products()` → `hasMany(Product)`
- `CartItem::user()` y `CartItem::product()` → `belongsTo`
- **Ningún modelo de dominio tiene `$fillable` ni `$guarded`.** En cuanto se
  intente `Product::create($request->all())` va a lanzar
  `MassAssignmentException`. Hay que agregar `$fillable` primero.

---

## 5. Rutas (`routes/web.php`)

```php
Route::get('/', HomeController::class);                 // __invoke

Route::prefix('product')->controller(ProductController::class)->group(function () {
    Route::get('/',           'index');
    Route::get('/create',     'create');
    Route::get('/{idProduct}', 'show');
});
```

**Solo hay rutas GET.** No existen `store`, `edit`, `update` ni `destroy`.

⚠️ El orden importa: `/product/create` va **antes** que `/product/{idProduct}`,
si no Laravel leería `create` como un id.

---

## 6. Controladores (`app/Http/Controllers/`)

### `ProductController`
- `index()` → `Product::with('category')->get()` como **`$products`**
- `create()` → **`$categorias`** (`Category::pluck('name')`, son strings, la
  vista imprime `{{ $categoria }}` directo) y **`$siguienteId`** (`max('id')+1`)
- `show($idProduct)` → **`$product`** (`findOrFail`, da 404 limpio) y
  **`$relacionados`** (misma categoría, excluye el actual, `take(4)`)

`with('category')` **no es opcional**: las vistas hacen `$producto->category->name`
dentro del `@foreach`. Sin eager loading son 101 consultas en vez de 2 (N+1).

### `HomeController`
Es **invocable** (`__invoke`). Todavía **no usa la base de datos**: tiene dos
arreglos PHP hardcodeados, `$categorias` (6 con imágenes de Unsplash) y
`$destacados` (8 productos). Migrarlo a Eloquent es trabajo pendiente natural.

---

## 7. Vistas (`resources/views/`)

**Las 4 vistas ya usan el layout** (esto cambió; no quedan blades independientes):

```
layout/app.blade.php      → <html>, @yield('titulo'), @yield('content'),
                             @include header y footer, link al CSS con
                             ?v={{ filemtime(...) }} para romper caché
layout/header.blade.php   → navbar + subnav (marca la ruta activa con request()->is())
layout/footer.blade.php   → footer de 4 columnas + legal
welcome.blade.php         → ruta /
product/index.blade.php   → ruta /product
product/create.blade.php  → ruta /product/create
product/show.blade.php    → ruta /product/{idProduct}
```

Patrón de cada vista:
```blade
@extends('layout.app')
@section('titulo', 'TechZone | ...')
@section('content')
    ...
@endsection
```

### Variables que espera cada vista (¡crítico!)
| Vista | Variables |
|---|---|
| `welcome` | `$categorias`, `$destacados` |
| `product/index` | `$products` |
| `product/create` | `$categorias`, `$siguienteId` |
| `product/show` | `$product`, `$relacionados` |

### El formulario de `create` todavía es decorativo
`<form onsubmit="return false;">` — **sin `action`, sin `method="POST"`, sin
`@csrf`**. Los campos existen (`id`, `category`, `name`, `description`, `price`,
`stock`, `url`) pero no envían nada. Es el punto de partida obvio para el taller
de CRUD.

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

✅ Migraciones, modelos, factories y seeder funcionando
✅ Las 4 vistas migradas al layout con `@extends`
✅ Catálogo y detalle leyendo de MySQL (los 3 endpoints responden 200)

⬜ `HomeController` sigue con arreglos hardcodeados, no usa Eloquent
⬜ No hay `$fillable` en `Product` / `Category` / `CartItem`
⬜ El formulario de `create` no envía nada (falta `action`, `POST`, `@csrf`)
⬜ No hay rutas ni métodos `store`, `edit`, `update`, `destroy`
⬜ No hay validación (`$request->validate()` / Form Request)
⬜ Faltan relaciones: `Category::products()`, `CartItem::user()`, `CartItem::product()`
⬜ El catálogo trae los 100 productos de golpe, sin `paginate()`
⬜ Los filtros del sidebar y el `<select>` de orden en `/product` son decorativos
⬜ El buscador del navbar es decorativo
⬜ **El `README.md` está desactualizado**: dice que los productos viven en un
   arreglo PHP, que la BD es SQLite y que las vistas no usan `@extends`. Nada de
   eso sigue siendo cierto. Actualizarlo es tarea pendiente.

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
