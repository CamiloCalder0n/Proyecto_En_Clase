{{-- =========================================================
     RUTA:  /product/create           (ProductController@create)
     VISTA: product/create.blade.php  -> Formulario para crear un producto
            Campos: id, name, description, price, stock, url
     ========================================================= --}}

@extends('layout.app')
@section('titulo', 'TechZone | Publicar un producto')

@section('content')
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
@endsection
