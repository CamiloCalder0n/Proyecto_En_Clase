{{-- =========================================================
     RUTA:  /product                 (ProductController@index)
     VISTA: product/index.blade.php  -> Listado de productos
     ========================================================= --}}




@extends('layout.app')
@section('titulo', 'TechZone | Todos los productos')

@section('content')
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

                                <span class="categoria-tag">{{ $producto->category->name }}</span>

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
@endsection
