{{-- =========================================================
     RUTA:  /                     (HomeController::__invoke)
     VISTA: welcome.blade.php     -> Página principal del landing
     ========================================================= --}}

@extends('layout.app')
@section('titulo', 'TechZone | Tecnología para tu vida diaria')

@section('content')
    <main class="principal">

        {{-- Hero principal --}}
        <section class="hero">
            <div class="contenedor hero-grid">
                <div>
                    <span class="hero-badge">Nueva temporada tech</span>
                    <h1>La tecnología que usas todos los días, <em>sin vueltas</em>.</h1>
                    <p>
                        Celulares, audio, gafas inteligentes y micrófonos de estudio.
                        Producto original, garantía de 12 meses y entrega en 24 horas.
                    </p>
                    <div class="hero-acciones">
                        <a href="{{ url('/product') }}" class="btn btn-primario">Explorar catálogo</a>
                        <a href="{{ url('/product/create') }}" class="btn btn-linea">Vender en TechZone</a>
                    </div>

                    {{-- Métricas que dan respaldo a la marca --}}
                    <div class="hero-datos">
                        <div>
                            <strong>12.400+</strong>
                            <span>pedidos entregados</span>
                        </div>
                        <div>
                            <strong>4.7/5</strong>
                            <span>calificación promedio</span>
                        </div>
                        <div>
                            <strong>24 h</strong>
                            <span>entrega en ciudades principales</span>
                        </div>
                    </div>
                </div>
                <div class="hero-imagen">
                    <img src="https://images.unsplash.com/photo-1468495244123-6c6c332eeece?w=1000&q=80"
                         alt="Dispositivos tecnológicos"
                         onerror="this.src='https://placehold.co/1000x680/1c1435/ccff4d?text=TechZone'">
                </div>
            </div>
        </section>

        <div class="contenedor">

            {{-- Tarjetas que se montan sobre el hero --}}
            <section class="tarjetas-flotantes">
                <article class="tarjeta-flotante">
                    <h3>Lo más vendido</h3>
                    <img src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=500&q=80"
                         alt="Celulares"
                         onerror="this.src='https://placehold.co/500x300/1c1435/ccff4d?text=TechZone'">
                    <a href="{{ url('/product/2') }}" class="enlace">Ver el iPhone Pro Max &rsaquo;</a>
                </article>

                <article class="tarjeta-flotante">
                    <h3>Audio sin cables</h3>
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&q=80"
                         alt="Audífonos"
                         onerror="this.src='https://placehold.co/500x300/1c1435/ccff4d?text=TechZone'">
                    <a href="{{ url('/product/3') }}" class="enlace">Descubre la cancelación de ruido &rsaquo;</a>
                </article>

                <article class="tarjeta-flotante">
                    <h3>Crea tu estudio</h3>
                    <img src="https://images.unsplash.com/photo-1590602847861-f357a9332bbc?w=500&q=80"
                         alt="Micrófonos"
                         onerror="this.src='https://placehold.co/500x300/1c1435/ccff4d?text=TechZone'">
                    <a href="{{ url('/product/5') }}" class="enlace">Micrófonos desde $389.000 &rsaquo;</a>
                </article>

                <article class="tarjeta-flotante">
                    <h3>Trabaja donde sea</h3>
                    <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=500&q=80"
                         alt="Laptops"
                         onerror="this.src='https://placehold.co/500x300/1c1435/ccff4d?text=TechZone'">
                    <a href="{{ url('/product/6') }}" class="enlace">Laptops de alto rendimiento &rsaquo;</a>
                </article>
            </section>

            {{-- Franja de categorías --}}
            <section class="bloque">
                <h2 class="titulo-seccion">Compra por categoría</h2>
                <div class="grid-categorias">
                    @foreach ($categorias as $categoria)
                        <a href="{{ url('/product') }}" class="categoria">
                            <img src="{{ $categoria['url'] }}"
                                 alt="{{ $categoria['nombre'] }}"
                                 onerror="this.src='https://placehold.co/500x300/1c1435/ccff4d?text=TechZone'">
                            <span>{{ $categoria['nombre'] }}</span>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- Productos destacados --}}
            <section class="bloque">
                <h2 class="titulo-seccion">Destacados de la semana</h2>
                <div class="grid-productos">
                    @foreach ($destacados as $producto)
                        <article class="card-producto">
                            @if ($producto['rating'] >= 4.7)
                                <span class="badge-descuento">Más vendido</span>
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

                            <a href="{{ url('/product/'.$producto['id']) }}">
                                <button class="btn-card" type="button">Ver producto</button>
                            </a>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- Banner de ofertas --}}
            <section class="banner-oferta">
                <div>
                    <h2>Semana Tech: hasta 40% de descuento</h2>
                    <p>Solo por tiempo limitado en celulares, audio y accesorios seleccionados.</p>
                </div>
                <a href="{{ url('/product') }}" class="btn">Ver todas las ofertas</a>
            </section>

            {{-- Beneficios --}}
            <section class="beneficios">
                <div class="beneficio">
                    <span class="icono" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 6.5h11v9h-11z"/><path d="M13.5 9.5h3.6l2.9 3v3h-6.5"/><circle cx="6.5" cy="17.5" r="1.7"/><circle cx="16.8" cy="17.5" r="1.7"/></svg>
                    </span>
                    <div>
                        <h4>Envío gratis en 24 horas</h4>
                        <p>En pedidos superiores a $150.000 a las principales ciudades del país.</p>
                    </div>
                </div>
                <div class="beneficio">
                    <span class="icono" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.8 4.8 5.6v5.2c0 4.2 3 8 7.2 9.1 4.2-1.1 7.2-4.9 7.2-9.1V5.6z"/><path d="m9.2 11.8 2 2 3.6-3.9"/></svg>
                    </span>
                    <div>
                        <h4>Garantía oficial de 12 meses</h4>
                        <p>Todos nuestros productos son originales y con respaldo del fabricante.</p>
                    </div>
                </div>
                <div class="beneficio">
                    <span class="icono" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="4.2" y="10" width="15.6" height="10.4" rx="2.2"/><path d="M8 10V7.2a4 4 0 0 1 8 0V10"/></svg>
                    </span>
                    <div>
                        <h4>Pago 100% seguro</h4>
                        <p>Tarjetas, PSE y pago contra entrega con cifrado de extremo a extremo.</p>
                    </div>
                </div>
            </section>

        </div>
    </main>
@endsection
