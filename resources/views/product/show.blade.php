{{-- =========================================================
     RUTA:  /product/{idProduct}    (ProductController@show)
     VISTA: product/show.blade.php  -> Detalle de un producto
     ========================================================= --}}

@extends('layout.app')
@section('titulo', 'TechZone | '.$product['name'])

@section('content')
    <main class="principal">
        <div class="contenedor">

            {{-- Migas de pan --}}
            <p class="migas">
                <a href="{{ url('/') }}">Inicio</a> &rsaquo;
                <a href="{{ url('/product') }}">Productos</a> &rsaquo;
                <a href="{{ url('/product') }}">{{ $product->category->name }}</a> &rsaquo;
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
                    <a href="{{ url('/product') }}" class="marca">Visita la tienda de {{ $product->category->name }}</a>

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
                            <td>{{ $product->category->name }}</td>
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

                                <span class="categoria-tag">{{ $relacionado->category->name }}</span>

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

            <div class="acciones-form" style="margin-top:26px;border-top:none;padding-top:0;">
                <a href="{{ route('product.index') }}" class="btn btn-primario">&larr; Volver al catálogo</a>

                {{-- Administrar este producto: solo con sesión iniciada --}}
                @auth
                    <a href="{{ route('product.edit', $product) }}" class="btn btn-cancelar">Editar producto</a>

                    <form action="{{ route('product.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('¿Eliminar &quot;{{ $product->name }}&quot;? Esta acción no se puede deshacer.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-cancelar">Eliminar producto</button>
                    </form>
                @endauth
            </div>

        </div>
    </main>
@endsection
