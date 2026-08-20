{{-- =========================================================
     RUTA:  /product/create           (ProductController@create)
     VISTA: product/create.blade.php  -> Formulario para crear un producto
            Campos: id, name, description, price, stock, url
     ========================================================= --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Evita que el navegador sirva una versión vieja mientras desarrollas --}}
    <meta http-equiv="Cache-Control" content="no-store">
    <title>TechZone | Publicar un producto</title>
    {{-- Hoja de estilos única compartida por las 4 rutas --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>

    {{-- ================= NAVBAR (igual en las 4 rutas) ================= --}}
    <header class="nav">
        <a href="{{ url('/') }}" class="nav-logo">
            <span class="marca" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.6 2 4 13.4h5.9L9.4 22 20 10.3h-6.1z"/></svg>
            </span>
            <span class="nombre">TechZone</span>
        </a>

        <form class="buscador" onsubmit="return false;">
            <input type="text" placeholder="Buscar celulares, audio, gafas, micrófonos...">
            <button type="submit" aria-label="Buscar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
            </button>
        </form>

        <a href="{{ url('/') }}" class="nav-item">
            <small>Hola</small>
            <strong>Mi cuenta</strong>
        </a>

        <a href="{{ url('/product') }}" class="nav-carrito" aria-label="Carrito de compras">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2.2l2.3 11.2a1.2 1.2 0 0 0 1.2 1h8.6a1.2 1.2 0 0 0 1.2-1L20 8H6.3"/><circle cx="10" cy="19.6" r="1.3"/><circle cx="17" cy="19.6" r="1.3"/></svg>
            <span class="contador">0</span>
        </a>
    </header>

    {{-- ================= SUBNAV (igual en las 4 rutas) ================= --}}
    <nav class="subnav">
        <a href="{{ url('/') }}">Inicio</a>
        <a href="{{ url('/product') }}">Catálogo</a>
        <a href="{{ url('/product/create') }}" class="activo">Vender</a>
        <span class="subnav-envio">Envío gratis desde $150.000 &middot; Entrega en 24 h</span>
    </nav>

    {{-- ================= CONTENIDO PROPIO DEL FORMULARIO ================= --}}
    <main class="principal">
        <div class="contenedor">

            <p class="migas">
                <a href="{{ url('/') }}">Inicio</a> &rsaquo;
                <a href="{{ url('/product') }}">Productos</a> &rsaquo;
                Publicar producto
            </p>

            <div class="form-wrap">
                <h1>Publicar un nuevo producto</h1>
                <p class="subtitulo">
                    Completa la información del dispositivo que quieres vender en TechZone.
                </p>

                <div class="aviso">
                    <strong>Nota:</strong> este formulario es solo la vista.
                    En <code>routes/web.php</code> todavía no existe una ruta <code>POST</code>
                    para guardar el producto, por eso el formulario no envía datos aún.
                </div>

                {{-- Formulario visual: sin action porque no hay ruta POST definida --}}
                <form onsubmit="return false;">

                    <div class="fila-campos">
                        <div class="campo">
                            <label for="id">ID del producto</label>
                            <input type="number" id="id" name="id" value="{{ $siguienteId }}" min="1">
                            <span class="ayuda">Identificador único dentro del catálogo.</span>
                        </div>

                        <div class="campo">
                            <label for="category">Categoría</label>
                            <select id="category" name="category">
                                @foreach ($categorias as $categoria)
                                    <option>{{ $categoria }}</option>
                                @endforeach
                            </select>
                            <span class="ayuda">Ayuda a los compradores a encontrar tu producto.</span>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="name">Nombre del producto</label>
                        <input type="text" id="name" name="name"
                               placeholder="Ej: Audífonos Inalámbricos Noise Cancel Pro" maxlength="120">
                        <span class="ayuda">Máximo 120 caracteres. Incluye marca, modelo y capacidad.</span>
                    </div>

                    <div class="campo">
                        <label for="description">Descripción</label>
                        <textarea id="description" name="description"
                                  placeholder="Describe las características principales: pantalla, batería, conectividad, materiales..."></textarea>
                        <span class="ayuda">Sé claro y concreto: es lo primero que lee el comprador.</span>
                    </div>

                    <div class="fila-campos">
                        <div class="campo">
                            <label for="price">Precio (COP)</label>
                            <input type="number" id="price" name="price" placeholder="899000" min="0" step="1000">
                            <span class="ayuda">Solo números, sin puntos ni símbolos.</span>
                        </div>

                        <div class="campo">
                            <label for="stock">Stock disponible</label>
                            <input type="number" id="stock" name="stock" placeholder="20" min="0">
                            <span class="ayuda">Cantidad de unidades listas para despachar.</span>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="url">URL de la imagen</label>
                        <input type="url" id="url" name="url" placeholder="https://ejemplo.com/imagen-del-producto.jpg">
                        <span class="ayuda">Usa una imagen cuadrada de al menos 600x600 píxeles.</span>
                    </div>

                    <div class="acciones-form">
                        <button type="submit" class="btn btn-primario">Publicar producto</button>
                        <a href="{{ url('/product') }}" class="btn btn-cancelar">Cancelar</a>
                    </div>

                </form>
            </div>

        </div>
    </main>

    {{-- ================= FOOTER (igual en las 4 rutas) ================= --}}
    <a href="#" class="volver-arriba">Volver arriba</a>

    <footer class="footer">
        <div class="footer-cols">
            <div>
                <h4>Conócenos</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Sobre TechZone</a></li>
                    <li><a href="{{ url('/') }}">Trabaja con nosotros</a></li>
                    <li><a href="{{ url('/') }}">Sostenibilidad</a></li>
                </ul>
            </div>
            <div>
                <h4>Gana dinero</h4>
                <ul>
                    <li><a href="{{ url('/product/create') }}">Vende con nosotros</a></li>
                    <li><a href="{{ url('/product/create') }}">Publica un producto</a></li>
                    <li><a href="{{ url('/product') }}">Programa de afiliados</a></li>
                </ul>
            </div>
            <div>
                <h4>Ayuda</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Envíos y entregas</a></li>
                    <li><a href="{{ url('/') }}">Devoluciones</a></li>
                    <li><a href="{{ url('/') }}">Centro de soporte</a></li>
                </ul>
            </div>
            <div>
                <h4>Productos</h4>
                <ul>
                    <li><a href="{{ url('/product') }}">Ver catálogo</a></li>
                    <li><a href="{{ url('/product') }}">Novedades</a></li>
                    <li><a href="{{ url('/product/create') }}">Vender en TechZone</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <div class="footer-legal">
        <div class="logo-mini">Tech<span>Zone</span>.co</div>
        &copy; {{ date('Y') }} TechZone Colombia &nbsp;|&nbsp; Condiciones de uso &nbsp;|&nbsp; Aviso de privacidad
    </div>

</body>
</html>
