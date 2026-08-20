{{-- =========================================================
     RUTA:  /product                 (ProductController@index)
     VISTA: product/index.blade.php  -> Listado de productos
     ========================================================= --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Evita que el navegador sirva una versión vieja mientras desarrollas --}}
    <meta http-equiv="Cache-Control" content="no-store">
    <title>TechZone | Todos los productos</title>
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
        <a href="{{ url('/product') }}" class="activo">Catálogo</a>
        <a href="{{ url('/product/create') }}">Vender</a>
        <span class="subnav-envio">Envío gratis desde $150.000 &middot; Entrega en 24 h</span>
    </nav>

    {{-- ================= CONTENIDO PROPIO DEL LISTADO ================= --}}
    <main class="principal">
        <div class="contenedor">

            {{-- Barra superior de resultados y orden --}}
            <div class="barra-resultados">
                <p class="conteo-resultados">
                    <strong>{{ count($products) }} resultados</strong> para "tecnología"
                </p>
                <div class="orden">
                    <label for="orden">Ordenar por:</label>
                    <select id="orden">
                        <option>Destacados</option>
                        <option>Precio: de menor a mayor</option>
                        <option>Precio: de mayor a menor</option>
                        <option>Mejor calificados</option>
                        <option>Novedades</option>
                    </select>
                    <a href="{{ url('/product/create') }}" class="btn btn-primario" style="padding:8px 18px;font-size:13px;">
                        + Agregar producto
                    </a>
                </div>
            </div>

            <div class="layout-listado">

                {{-- Sidebar de filtros (visual) --}}
                <aside class="filtros">
                    <h3>Filtros</h3>

                    <div class="filtro-grupo">
                        <h4>Categoría</h4>
                        @foreach ($categorias as $categoria)
                            <label><input type="checkbox"> {{ $categoria }}</label>
                        @endforeach
                    </div>

                    <div class="filtro-grupo">
                        <h4>Precio</h4>
                        <label><input type="radio" name="precio"> Hasta $500.000</label>
                        <label><input type="radio" name="precio"> $500.000 - $1.500.000</label>
                        <label><input type="radio" name="precio"> $1.500.000 - $4.000.000</label>
                        <label><input type="radio" name="precio"> Más de $4.000.000</label>
                    </div>

                    <div class="filtro-grupo">
                        <h4>Calificación</h4>
                        <label><input type="checkbox"> ★★★★★ 5 estrellas</label>
                        <label><input type="checkbox"> ★★★★☆ 4 o más</label>
                        <label><input type="checkbox"> ★★★☆☆ 3 o más</label>
                    </div>

                    <div class="filtro-grupo">
                        <h4>Disponibilidad</h4>
                        <label><input type="checkbox"> Solo productos en stock</label>
                        <label><input type="checkbox"> Envío gratis</label>
                    </div>
                </aside>

                {{-- Grid con todos los productos --}}
                <section>
                    <div class="grid-productos">
                        @foreach ($products as $producto)
                            <article class="card-producto">
                                @if ($producto['stock'] === 0)
                                    <span class="badge-descuento">Agotado</span>
                                @elseif ($producto['stock'] <= 5)
                                    <span class="badge-descuento">¡Últimas unidades!</span>
                                @endif

                                <a href="{{ url('/product/'.$producto['id']) }}" class="foto">
                                    <img src="{{ $producto['url'] }}"
                                         alt="{{ $producto['name'] }}"
                                         onerror="this.src='https://placehold.co/600x600/1c1435/ccff4d?text=TechZone'">
                                </a>

                                <span class="categoria-tag">{{ $producto['category'] }}</span>

                                <a href="{{ url('/product/'.$producto['id']) }}">
                                    <h3>{{ $producto['name'] }}</h3>
                                </a>

                                <div class="estrellas">
                                    @for ($i = 1; $i <= 5; $i++){{ $i <= round($producto['rating']) ? '★' : '☆' }}@endfor
                                    <span class="conteo">{{ $producto['rating'] }}</span>
                                </div>

                                <p class="descripcion">{{ $producto['description'] }}</p>

                                <p class="precio"><small>$</small>{{ number_format($producto['price'], 0, ',', '.') }}</p>
                                <p class="envio"><strong>Envío GRATIS</strong> el martes</p>

                                @if ($producto['stock'] === 0)
                                    <p class="stock-no">No disponible por ahora</p>
                                @elseif ($producto['stock'] <= 5)
                                    <p class="stock-bajo">Solo quedan {{ $producto['stock'] }} unidades</p>
                                @else
                                    <p class="stock-ok">En stock ({{ $producto['stock'] }} disponibles)</p>
                                @endif

                                <a href="{{ url('/product/'.$producto['id']) }}">
                                    <button class="btn-card" type="button" style="margin-top:10px;">Ver detalle</button>
                                </a>
                            </article>
                        @endforeach
                    </div>

                    {{-- Paginación decorativa --}}
                    <div class="paginacion">
                        <span>&laquo;</span>
                        <span class="actual">1</span>
                        <a href="{{ url('/product') }}">2</a>
                        <a href="{{ url('/product') }}">3</a>
                        <a href="{{ url('/product') }}">&raquo;</a>
                    </div>
                </section>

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
