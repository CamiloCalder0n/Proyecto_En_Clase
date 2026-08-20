{{-- =========================================================
     RUTA:  /product/{idProduct}    (ProductController@show)
     VISTA: product/show.blade.php  -> Detalle de un producto
     ========================================================= --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Evita que el navegador sirva una versión vieja mientras desarrollas --}}
    <meta http-equiv="Cache-Control" content="no-store">
    <title>TechZone | {{ $product['name'] }}</title>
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

    {{-- ================= CONTENIDO PROPIO DEL DETALLE ================= --}}
    <main class="principal">
        <div class="contenedor">

            {{-- Migas de pan --}}
            <p class="migas">
                <a href="{{ url('/') }}">Inicio</a> &rsaquo;
                <a href="{{ url('/product') }}">Productos</a> &rsaquo;
                <a href="{{ url('/product') }}">{{ $product['category'] }}</a> &rsaquo;
                {{ $product['name'] }}
            </p>

            <section class="detalle">

                {{-- Columna 1: galería --}}
                <div class="galeria">
                    <img class="foto-grande"
                         src="{{ $product['url'] }}"
                         alt="{{ $product['name'] }}"
                         onerror="this.src='https://placehold.co/800x800/1c1435/ccff4d?text=TechZone'">
                    <div class="miniaturas">
                        @for ($i = 0; $i < 4; $i++)
                            <img src="{{ $product['url'] }}"
                                 alt="Vista {{ $i + 1 }} de {{ $product['name'] }}"
                                 onerror="this.src='https://placehold.co/200x200/1c1435/ccff4d?text=TZ'">
                        @endfor
                    </div>
                </div>

                {{-- Columna 2: información --}}
                <div class="info-producto">
                    <h1>{{ $product['name'] }}</h1>
                    <a href="{{ url('/product') }}" class="marca">Visita la tienda de {{ $product['category'] }}</a>

                    <div class="estrellas">
                        @for ($i = 1; $i <= 5; $i++){{ $i <= round($product['rating']) ? '★' : '☆' }}@endfor
                        <span class="conteo">{{ $product['rating'] }} de 5 &middot; 1.284 calificaciones</span>
                    </div>

                    <div class="separador"></div>

                    <p class="precio-grande"><small>$</small>{{ number_format($product['price'], 0, ',', '.') }}</p>
                    <p class="envio"><strong>Envío GRATIS</strong> &middot; Entrega estimada en 24 a 48 horas</p>

                    <div class="separador"></div>

                    <h3 class="titulo-seccion" style="font-size:17px;">Acerca de este producto</h3>
                    <p class="texto-descripcion">{{ $product['description'] }}</p>

                    <ul class="lista-check">
                        <li>Producto 100% original con garantía oficial de 12 meses.</li>
                        <li>Incluye caja, manual y accesorios del fabricante.</li>
                        <li>30 días para devolución sin costo si no te convence.</li>
                        <li>Soporte técnico especializado por chat y teléfono.</li>
                    </ul>

                    <div class="separador"></div>

                    <h3 class="titulo-seccion" style="font-size:17px;">Especificaciones</h3>
                    <table class="tabla-specs">
                        <tr>
                            <th>Código del producto</th>
                            <td>TZ-{{ str_pad($product['id'], 4, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <th>Categoría</th>
                            <td>{{ $product['category'] }}</td>
                        </tr>
                        <tr>
                            <th>Precio</th>
                            <td>$ {{ number_format($product['price'], 0, ',', '.') }} COP</td>
                        </tr>
                        <tr>
                            <th>Unidades en inventario</th>
                            <td>{{ $product['stock'] }}</td>
                        </tr>
                        <tr>
                            <th>Calificación promedio</th>
                            <td>{{ $product['rating'] }} / 5</td>
                        </tr>
                        <tr>
                            <th>Garantía</th>
                            <td>12 meses con el fabricante</td>
                        </tr>
                    </table>
                </div>

                {{-- Columna 3: caja de compra --}}
                <aside class="buy-box">
                    <p class="precio-grande"><small>$</small>{{ number_format($product['price'], 0, ',', '.') }}</p>

                    <p class="entrega">
                        Entrega <strong>GRATIS</strong> el martes.<br>
                        Pedidos antes de las 6:00 p.m.
                    </p>

                    @if ($product['stock'] === 0)
                        <p class="stock-no">Agotado temporalmente</p>
                    @elseif ($product['stock'] <= 5)
                        <p class="stock-bajo">¡Solo quedan {{ $product['stock'] }} unidades!</p>
                    @else
                        <p class="stock-ok">En stock ({{ $product['stock'] }} disponibles)</p>
                    @endif

                    <select aria-label="Cantidad" @disabled($product['stock'] === 0)>
                        @for ($i = 1; $i <= min(max($product['stock'], 1), 10); $i++)
                            <option>Cantidad: {{ $i }}</option>
                        @endfor
                    </select>

                    <button class="btn-bloque btn-carrito" type="button" @disabled($product['stock'] === 0)>
                        Agregar al carrito
                    </button>
                    <button class="btn-bloque btn-comprar" type="button" @disabled($product['stock'] === 0)>
                        Comprar ahora
                    </button>

                    <p class="seguridad">
                        Transacción segura<br>
                        Vendido y enviado por <strong>TechZone.co</strong><br>
                        Devolución gratis dentro de 30 días
                    </p>
                </aside>

            </section>

            {{-- Productos relacionados --}}
            @if (count($relacionados) > 0)
                <section class="bloque">
                    <h2 class="titulo-seccion">También te puede interesar</h2>
                    <div class="grid-productos">
                        @foreach ($relacionados as $relacionado)
                            <article class="card-producto">
                                <a href="{{ url('/product/'.$relacionado['id']) }}" class="foto">
                                    <img src="{{ $relacionado['url'] }}"
                                         alt="{{ $relacionado['name'] }}"
                                         onerror="this.src='https://placehold.co/600x600/1c1435/ccff4d?text=TechZone'">
                                </a>

                                <span class="categoria-tag">{{ $relacionado['category'] }}</span>

                                <a href="{{ url('/product/'.$relacionado['id']) }}">
                                    <h3>{{ $relacionado['name'] }}</h3>
                                </a>

                                <div class="estrellas">
                                    @for ($i = 1; $i <= 5; $i++){{ $i <= round($relacionado['rating']) ? '★' : '☆' }}@endfor
                                    <span class="conteo">{{ $relacionado['rating'] }}</span>
                                </div>

                                <p class="precio"><small>$</small>{{ number_format($relacionado['price'], 0, ',', '.') }}</p>
                                <p class="envio"><strong>Envío GRATIS</strong> el martes</p>

                                <a href="{{ url('/product/'.$relacionado['id']) }}">
                                    <button class="btn-card" type="button">Ver producto</button>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <p style="margin-top:26px;">
                <a href="{{ url('/product') }}" class="btn btn-primario">&larr; Volver al catálogo</a>
            </p>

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
