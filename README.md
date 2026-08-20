# TechZone — Landing Page E-commerce con Laravel

<img src="public/img/perfil.jpg" alt="Foto de perfil de Camilo Calderón" width="180" align="right">

**Autor:** Camilo Calderón
**Asignatura:** Desarrollo Backend
**Docente:** Fabián Enrique Suárez Carvajal
**Universidad Autónoma de Bucaramanga** — Facultad de Ingeniería
**Fecha:** 20 de agosto de 2026

<br clear="right">

---

## 📖 Descripción

Aplicación web desarrollada con **Laravel 13** como parte del taller de rutas y controladores. El proyecto es una **landing page de e-commerce de tecnología** —celulares, audio, gafas inteligentes, micrófonos y laptops— construida sobre cuatro rutas, cada una con su vista **Blade** y un diseño propio en **CSS puro** (sin Bootstrap, sin Tailwind y sin ningún framework de estilos).

La dirección visual tiene identidad propia: **índigo profundo, violeta eléctrico y lima neón**, con tipografía de titular condensada, tarjetas de producto elevadas e iconografía **SVG dibujada a mano** (sin emojis ni librerías de iconos, para que se vea igual en cualquier sistema operativo).

Todavía **no hay base de datos de productos**: el catálogo vive como un arreglo de PHP dentro de los controladores, que es justo el alcance del taller.

---

## 🗂️ Rutas del proyecto

| Ruta | Controlador | Vista | Contenido |
|---|---|---|---|
| `/` | `HomeController::__invoke` | `welcome.blade.php` | Landing: hero, categorías y destacados |
| `/product` | `ProductController@index` | `product/index.blade.php` | Catálogo con filtros y 12 productos |
| `/product/create` | `ProductController@create` | `product/create.blade.php` | Formulario para publicar un producto |
| `/product/{idProduct}` | `ProductController@show` | `product/show.blade.php` | Detalle del producto |

Las rutas de `product` están agrupadas con `Route::prefix('product')->controller(ProductController::class)`. El orden importa: `/product/create` se declara **antes** que `/product/{idProduct}`, porque si no, Laravel interpretaría la palabra `create` como un id.

Las cuatro vistas son documentos HTML completos e independientes (sin `@extends`), comparten el mismo navbar y footer, y apuntan todas a la misma hoja de estilos `public/css/style.css`.

---

## ⚙️ Requisitos del sistema

- **PHP** 8.3 o superior
- **Composer** 2.x
- **Git**
- Un servidor local (XAMPP, Laragon, Herd o el servidor integrado de Laravel)

> No hace falta **Node.js ni npm**. Ninguna de las cuatro vistas usa `@vite`: el CSS es un archivo plano en `public/css/`, así que no hay assets que compilar.

---

## 🚀 Instrucciones de instalación

**1. Clonar el repositorio**

```bash
git clone https://github.com/CamiloCalder0n/Proyecto_En_Clase.git
cd Proyecto_En_Clase
```

**2. Instalar las dependencias de PHP**

```bash
composer install
```

**3. Crear el archivo de entorno y generar la clave de la aplicación**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Preparar la base de datos**

El proyecto usa **SQLite**, así que no hay que configurar ningún motor externo:

```bash
touch database/database.sqlite
php artisan migrate
```

> ⚠️ Este paso es **obligatorio** aunque los productos no vengan de la base de datos. El archivo `.env` trae `SESSION_DRIVER=database` y `CACHE_STORE=database`, así que Laravel necesita las tablas de sesiones y caché para poder responder cualquier petición.

---

## ▶️ Cómo ejecutar el proyecto

```bash
php artisan serve
```

Una vez iniciado, la aplicación queda disponible en **http://localhost:8000**:

| URL | Página |
|---|---|
| http://localhost:8000/ | Landing principal |
| http://localhost:8000/product | Catálogo de productos |
| http://localhost:8000/product/create | Publicar un producto |
| http://localhost:8000/product/3 | Detalle del producto 3 |

Los ids válidos van del **1 al 12**. Cualquier otro id devuelve un **404**, controlado con `abort(404)` en el controlador.

Para detener el servidor, presiona `Ctrl + C` en la terminal.

---

## 🩺 Solución de problemas

| Problema | Causa | Solución |
|---|---|---|
| `No application encryption key has been specified` | Falta la clave de la aplicación | Ejecutar `php artisan key:generate` |
| `database file does not exist` | No existe el archivo SQLite | Ejecutar `touch database/database.sqlite` y luego `php artisan migrate` |
| `Table 'sessions' not found` | Faltan las migraciones | Ejecutar `php artisan migrate` |
| La página se ve sin estilos | El navegador guardó una versión vieja | Recargar con `Cmd + Shift + R` (macOS) o `Ctrl + F5` |
| Cambié un Blade y no se refleja | Vistas compiladas en caché | Ejecutar `php artisan view:clear` |
| Las fotos de producto no cargan | Sin conexión a internet | Es normal: las imágenes vienen de Unsplash y cada una cae a un placeholder mediante `onerror` |

---

## 📁 Estructura relevante

```
Proyecto_En_Clase/
├── app/
│   └── Http/
│       └── Controllers/
│           ├── HomeController.php       # Landing (__invoke)
│           └── ProductController.php    # Catálogo: arreglo de 12 productos
├── public/
│   ├── css/
│   │   └── style.css                    # Hoja de estilos propia (sin frameworks)
│   └── img/
│       └── perfil.jpg                   # Foto de perfil
├── resources/
│   └── views/
│       ├── welcome.blade.php            # Ruta /
│       └── product/
│           ├── index.blade.php          # Ruta /product
│           ├── create.blade.php         # Ruta /product/create
│           └── show.blade.php           # Ruta /product/{idProduct}
└── routes/
    └── web.php                          # Definición de las 4 rutas
```

---

## 🧭 Proceso de desarrollo

El proyecto se construyó de forma incremental, dejando un **commit independiente por cada avance significativo**, de modo que el historial refleje el proceso completo y no un único volcado final.

```mermaid
gitGraph
   commit id: "1 · Instalación Laravel"
   commit id: "2 · Rutas básicas"
   commit id: "3 · Grupo de rutas"
   commit id: "4 · Vistas y CSS"
   commit id: "5 · README final"
```

### Historial de commits

| # | Commit | Descripción | Qué se hizo |
|---|---|---|---|
| 1 | `4f14391` | Commit Inicial | Instalación del framework y primer commit del esqueleto |
| 2 | `1fc3870` | Rutas Basicas | Creación de `HomeController` y `ProductController` y sus rutas en `web.php` |
| 3 | `2deb4a5` | Grupo De Rutas | Refactor de las rutas de producto con `prefix()` y `controller()` |
| 4 | `5c8be4a` | Mis Rutas Personalizadas | Las 4 vistas Blade, el catálogo de 12 productos y `public/css/style.css` |
| 5 | — | README final | Documentación del proyecto, foto de perfil y proceso |

### Etapas del trabajo

**1. Configuración del entorno.** Instalación de Laravel 13, arranque del servidor con `php artisan serve` e inicialización del repositorio Git.

**2. Definición de rutas.** Se creó `HomeController` como controlador invocable (`__invoke`) para la raíz, y `ProductController` con los métodos `index`, `create` y `show`. Al principio las rutas se declararon sueltas y luego se agruparon con `prefix()` y `controller()` para no repetir el prefijo ni el nombre de la clase.

**3. Catálogo de datos.** Como el taller no incluye base de datos, el catálogo se resolvió con un arreglo privado de 12 productos dentro de `ProductController`, con las llaves `id`, `name`, `description`, `price`, `stock` y `url`. El método `show` busca el producto con `firstWhere` y lanza `abort(404)` si el id no existe.

**4. Construcción de las vistas.** Se creó una vista Blade por ruta, cada una como documento HTML completo y con el mismo navbar y footer, enlazando la hoja de estilos con el helper `asset()`.

**5. Diseño con CSS propio.** Se implementó `public/css/style.css` desde cero, organizado en diez secciones numeradas y apoyado en variables CSS para la paleta, los radios y las sombras.

**6. Refinamiento visual.** Se le dio identidad propia a la marca, se reemplazaron todos los emojis por iconos SVG en línea y se ajustó el comportamiento responsive.

**7. Documentación.** Redacción de este README con los requisitos, la instalación, la ejecución y el registro del proceso.

---

## 🎨 Detalles del diseño

La hoja de estilos está organizada en secciones numeradas y construida sobre variables CSS:

- **Paleta propia** en tres colores: índigo `#0f0a1e`, violeta eléctrico `#7b5cfa` y lima neón `#ccff4d`, este último reservado solo para acentos puntuales
- **Navbar y footer idénticos** en las cuatro rutas, con la ruta activa marcada en una pastilla violeta
- **Iconos SVG en línea** (rayo, lupa, carrito, camión, escudo y candado) dibujados con `currentColor`, sin emojis ni librerías externas
- **Tarjetas de producto** con `min-height` en título y descripción, para que precios y botones queden alineados entre todas las tarjetas de una misma fila
- **Imágenes con respaldo**: cada foto viene de Unsplash y lleva un `onerror` que carga un placeholder si falla la red
- **Diseño responsive** con puntos de quiebre en 1200 px, 1024 px, 768 px y 640 px
- **Sin caché obsoleta**: el enlace al CSS lleva `?v={{ filemtime(...) }}`, así el navegador vuelve a bajarlo cada vez que el archivo cambia

---

## 👤 Autor

**Camilo Calderón**
Estudiante de Ingeniería — Universidad Autónoma de Bucaramanga
GitHub: [@CamiloCalder0n](https://github.com/CamiloCalder0n)

Agosto de 2026
