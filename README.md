# TechZone — E-commerce con Laravel

<img src="public/img/perfil.jpg" alt="Foto de perfil de Camilo Calderón" width="180" align="right">

**Autor:** Camilo Calderón
**Asignatura:** Desarrollo Backend
**Docente:** Fabián Enrique Suárez Carvajal
**Universidad Autónoma de Bucaramanga** — Facultad de Ingeniería
**Última actualización:** 17 de septiembre de 2026

<br clear="right">

---

## 📖 Descripción

Aplicación web construida con **Laravel 13**: una tienda de tecnología —celulares, audio,
gafas inteligentes, micrófonos y laptops— con **CRUD completo de productos**,
**autenticación de usuarios** y **seguridad por capas**.

El diseño es **CSS puro**, escrito desde cero: sin Bootstrap, sin Tailwind y sin ningún
framework de estilos. La identidad visual es propia — **índigo profundo, violeta eléctrico
y lima neón**, con tipografía de titular condensada, tarjetas elevadas e iconografía
**SVG dibujada a mano** (sin emojis ni librerías de iconos, para que se vea igual en
cualquier sistema operativo).

El proyecto se construyó por talleres:

| Taller | Qué se agregó |
|---|---|
| Rutas y controladores | Las 4 rutas, las vistas Blade y la hoja de estilos |
| Base de datos | Migraciones, modelos, relaciones, factories y seeder |
| **CRUD y autenticación** | Validación, CRUD completo, login/registro y protección de rutas |

---

## 🗂️ Rutas del proyecto

### Productos

| Método | Ruta | Nombre | Acceso |
|---|---|---|---|
| GET | `/` | — | 🌐 Público |
| GET | `/product` | `product.index` | 🌐 Público |
| GET | `/product/{product}` | `product.show` | 🌐 Público |
| GET | `/product/create` | `product.create` | 🔒 Requiere sesión |
| POST | `/product` | `product.store` | 🔒 Requiere sesión |
| GET | `/product/{product}/edit` | `product.edit` | 🔒 Requiere sesión |
| PUT | `/product/{product}` | `product.update` | 🔒 Requiere sesión |
| DELETE | `/product/{product}` | `product.destroy` | 🔒 Requiere sesión |

Las 7 rutas del CRUD se declaran con **`Route::resource`**, partido en dos bloques:
uno público con `->only(['index', 'show'])` y otro con `->except([...])` dentro de
`Route::middleware('auth')`.

> ⚠️ **El orden de los bloques importa.** El bloque protegido va **arriba** porque es el
> que registra `/product/create`. Si fuera al revés, `/product/{product}` se declararía
> primero y Laravel leería la palabra `create` como el id de un producto, devolviendo
> un **404** en lugar de mandar al login.

Se usa **`product` en singular** para que las URLs sigan siendo las mismas de los
talleres anteriores y no se rompa ningún enlace del navbar ni del footer.

### Autenticación

Las provee **Laravel Breeze**: `/login`, `/register`, `/logout`, más recuperación de
contraseña. `/dashboard` y `/profile` también quedan protegidas.

---

## ⚙️ Requisitos del sistema

- **PHP** 8.3 o superior
- **Composer** 2.x
- **MySQL** 5.7+ / MariaDB (por ejemplo con XAMPP, Laragon o Herd)
- **Node.js** y **npm** — necesarios desde que se instaló Breeze
- **Git**

---

## 🚀 Instalación

**1. Clonar el repositorio**

```bash
git clone https://github.com/CamiloCalder0n/Proyecto_En_Clase.git
cd Proyecto_En_Clase
```

**2. Instalar dependencias**

```bash
composer install
npm install && npm run build
```

**3. Archivo de entorno y clave de la aplicación**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Crear la base de datos**

Crear una base llamada `db_ecommerce` (desde phpMyAdmin o por consola) y ajustar el `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_ecommerce
DB_USERNAME=root
DB_PASSWORD=

APP_LOCALE=es
APP_FALLBACK_LOCALE=en
```

> `APP_LOCALE=es` es lo que hace que los mensajes de validación salgan en español.
> El `FALLBACK` en inglés evita que aparezca una clave cruda si falta alguna traducción.

**5. Migrar y sembrar datos de prueba**

```bash
php artisan migrate --seed
```

Esto crea las tablas y llena la base con **1002 categorías** y **100 productos**
generados con factories, más un usuario de prueba.

---

## ▶️ Ejecución

```bash
php artisan serve
```

| URL | Página |
|---|---|
| http://localhost:8000/ | Landing principal |
| http://localhost:8000/product | Catálogo (paginado de 12 en 12) |
| http://localhost:8000/product/1 | Detalle del producto 1 |
| http://localhost:8000/register | Crear una cuenta |
| http://localhost:8000/login | Iniciar sesión |

Para publicar, editar o eliminar productos **hay que iniciar sesión**. Regístrate en
`/register` y el navbar cambiará: aparecen "Vender", "+ Agregar producto" y los botones
de **Editar** y **Eliminar** en cada tarjeta.

---

## 🗃️ Base de datos

Las tablas del dominio llevan el prefijo **`table_`**, así que cada modelo declara su
`$table` a mano.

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
| stock | integer (default 0) |
| url | string |
| rating | decimal(2,1) (default 0) |
| category_id | FK → `table_categories.id`, cascade |
| timestamps | |

### `table_cart_items`
| Columna | Tipo |
|---|---|
| id | bigint PK |
| quantity | integer |
| user_id | FK → `users.id`, cascade |
| product_id | FK → `table_products.id`, cascade |
| timestamps | |

### Relaciones

```
Category  1 ──── N  Product        Category::products()  /  Product::category()
User      1 ──── N  CartItem       User::cartItems()     /  CartItem::user()
Product   1 ──── N  CartItem                                CartItem::product()
```

---

## 🔐 Cómo funciona la seguridad

La protección está en **dos capas**, y solo una de ellas es real:

**1. Servidor (la que protege).** El middleware `auth` sobre las rutas de escritura.
Aunque alguien escriba `/product/5/edit` a mano o mande un POST con un token CSRF
válido, si no hay sesión el servidor lo devuelve al login.

**2. Interfaz (la que ordena).** Las directivas `@auth` y `@guest` esconden los botones
de administrar y cambian el navbar según el estado de la sesión. Esto es **solo
cosmético**: sin el middleware, ocultar un botón no impediría nada.

---

## ✅ Validación

Las reglas viven centralizadas en `app/Http/Requests/ProductRequest.php`, fuera del
controlador:

| Campo | Regla |
|---|---|
| `name` | required, string, max 255 |
| `description` | required, string |
| `price` | required, numeric, min 0 |
| `stock` | required, integer, min 0 |
| `url` | required, url, max 255 |
| `rating` | nullable, numeric, entre 0 y 5 |
| `category_id` | required, **exists:table_categories,id** |

> La regla de existencia apunta a **`table_categories`**, no a `categories`: la tabla
> lleva prefijo. Con el nombre por defecto la validación fallaría siempre.

El controlador recibe los datos ya limpios con `$request->validated()`, que entrega
**solo** los campos que pasaron las reglas — nada de lo que venga de más en el formulario.

Si la validación falla, el formulario vuelve con los mensajes en rojo bajo cada campo y
conserva lo escrito gracias a `old()`.

---

## 📁 Estructura relevante

```
Proyecto_En_Clase/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                     # Login, registro, contraseñas (Breeze)
│   │   │   ├── HomeController.php        # Landing (__invoke)
│   │   │   ├── ProductController.php     # CRUD completo
│   │   │   └── ProfileController.php     # Perfil (Breeze)
│   │   └── Requests/
│   │       └── ProductRequest.php        # Reglas de validación
│   └── Models/                           # Product, Category, CartItem, User
├── database/
│   ├── factories/                        # CategoryFactory, ProductFactory
│   ├── migrations/                       # table_categories, table_products, table_cart_items
│   └── seeders/DatabaseSeeder.php
├── docs/
│   └── taller-crud-productos.md          # Enunciado del taller
├── lang/es/                              # Mensajes de validación en español
├── public/css/style.css                  # Hoja de estilos propia (sin frameworks)
├── resources/views/
│   ├── auth/                             # login y register con el diseño de TechZone
│   ├── layout/                           # app, header y footer
│   ├── product/                          # index, create, edit, show
│   ├── vendor/pagination/techzone.blade  # Paginador con el CSS del proyecto
│   └── welcome.blade.php
├── routes/
│   ├── auth.php                          # Rutas de Breeze
│   └── web.php                           # Rutas públicas y protegidas
└── CLAUDE.md                             # Contexto técnico del proyecto
```

---

## 🧭 Proceso de desarrollo

Un **commit independiente por cada avance**, para que el historial refleje el proceso.

### Taller de CRUD y autenticación

| # | Commit | Paso del taller | Qué se hizo |
|---|---|---|---|
| 1 | `bfa8a01` | — | Enunciado del taller y contexto del proyecto |
| 2 | `9102613` | Paso 1 | `ProductRequest`, `$fillable` y relaciones faltantes |
| 3 | `75397fb` | Paso 2 | `Route::resource` y los 7 métodos del controlador |
| 4 | `a2acd82` | Paso 3 | Formularios de crear y editar, eliminar y paginación real |
| 5 | `c745407` | Paso 4 | Laravel Breeze, con login y registro restilizados |
| 6 | `1921dd9` | Paso 5 | Middleware `auth` y directivas `@auth` / `@guest` |

### Decisiones que vale la pena explicar

**Asignación masiva.** `Product::create()` fallaba con `MassAssignmentException` hasta
declarar `$fillable`. Eloquent bloquea por defecto llenar un modelo con un arreglo
completo, justamente para que un campo de más en el formulario no llegue a la base.

**Carga ansiosa.** `index()` usa `Product::with('category')`. Sin eso, mostrar la
categoría dentro del bucle lanzaría una consulta por producto — 101 consultas en vez
de 2. Es el problema **N+1**.

**Route Model Binding.** `show(Product $product)` recibe el modelo ya resuelto: Laravel
lo busca por el id de la URL y lanza un 404 solo si no existe.

**Paginación propia.** `$products->links()` trae por defecto una plantilla pensada para
Tailwind. Como aquí el CSS es propio, se escribió
`resources/views/vendor/pagination/techzone.blade.php` reutilizando la clase
`.paginacion` que ya existía.

**Breeze sobrescribe archivos.** El instalador reemplaza `routes/web.php` completo. La
forma segura de instalarlo es dejar el árbol de git limpio, correr el instalador,
restaurar con `git checkout routes/web.php` y volver a pegar solo lo que Breeze
necesita: la ruta `dashboard` (sin ella el login truena con `RouteNotFoundException`),
las rutas de perfil y el `require __DIR__.'/auth.php'`.

---

## 🩺 Solución de problemas

| Problema | Causa | Solución |
|---|---|---|
| `No application encryption key has been specified` | Falta la clave | `php artisan key:generate` |
| `SQLSTATE[HY000] [1049] Unknown database` | No existe `db_ecommerce` | Crearla en phpMyAdmin y correr `php artisan migrate --seed` |
| `MassAssignmentException` | Falta `$fillable` en el modelo | Verificar `app/Models/Product.php` |
| `Vite manifest not found` | Faltan los assets de Breeze | `npm install && npm run build` |
| Error **419** al enviar un formulario | Falta el token CSRF | Verificar que el `<form>` tenga `@csrf` |
| Los mensajes de error salen en inglés | Falta el idioma | Poner `APP_LOCALE=es` en el `.env` |
| `/product/create` devuelve 404 | Las rutas quedaron en mal orden | El bloque con `auth` va **antes** del público en `web.php` |
| La página se ve sin estilos | Caché del navegador | Recargar con `Cmd + Shift + R` |
| Cambié un Blade y no se refleja | Vistas compiladas | `php artisan view:clear` |
| Las fotos no cargan | Las URLs de prueba son externas | Es normal: cada imagen cae a un placeholder con `onerror` |

---

## 👤 Autor

**Camilo Calderón**
Estudiante de Ingeniería — Universidad Autónoma de Bucaramanga
GitHub: [@CamiloCalder0n](https://github.com/CamiloCalder0n)
