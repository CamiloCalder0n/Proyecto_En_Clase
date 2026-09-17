{{-- =========================================================
     RUTA:  /product/create           (ProductController@create)
     VISTA: product/create.blade.php  -> Formulario para crear un producto
            Envia por POST a product.store
     ========================================================= --}}

@extends('layout.app')
@section('titulo', 'TechZone | Publicar un producto')

@section('content')
    <main class="principal">
        <div class="contenedor">

            <p class="migas">
                <a href="{{ url('/') }}">Inicio</a> &rsaquo;
                <a href="{{ route('product.index') }}">Productos</a> &rsaquo;
                Publicar producto
            </p>

            <div class="form-wrap">
                <h1>Publicar un nuevo producto</h1>
                <p class="subtitulo">
                    Completa la información del dispositivo que quieres vender en TechZone.
                </p>

                {{-- Resumen de errores: aparece solo si la validacion del ProductRequest fallo --}}
                @if ($errors->any())
                    <div class="aviso aviso-error">
                        <strong>Revisa el formulario:</strong> hay
                        {{ $errors->count() }} {{ $errors->count() === 1 ? 'campo' : 'campos' }} por corregir.
                    </div>
                @endif

                <form action="{{ route('product.store') }}" method="POST">
                    {{-- Token obligatorio: sin el, Laravel aborta con un error 419 --}}
                    @csrf

                    <div class="campo">
                        <label for="name">Nombre del producto</label>
                        <input type="text" id="name" name="name"
                               class="{{ $errors->has('name') ? 'con-error' : '' }}"
                               value="{{ old('name') }}"
                               placeholder="Ej: Audífonos Inalámbricos Noise Cancel Pro" maxlength="255">
                        @error('name')
                            <small class="campo-error">{{ $message }}</small>
                        @else
                            <span class="ayuda">Máximo 255 caracteres. Incluye marca, modelo y capacidad.</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="category_id">Categoría</label>
                        <select id="category_id" name="category_id"
                                class="{{ $errors->has('category_id') ? 'con-error' : '' }}">
                            <option value="">-- Seleccione una categoría --</option>
                            @foreach ($categorias as $categoria)
                                {{-- El value es el id porque es lo que guarda la clave foranea category_id --}}
                                <option value="{{ $categoria->id }}"
                                    {{ old('category_id') == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <small class="campo-error">{{ $message }}</small>
                        @else
                            <span class="ayuda">Ayuda a los compradores a encontrar tu producto.</span>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="description">Descripción</label>
                        <textarea id="description" name="description"
                                  class="{{ $errors->has('description') ? 'con-error' : '' }}"
                                  placeholder="Describe las características principales: pantalla, batería, conectividad, materiales...">{{ old('description') }}</textarea>
                        @error('description')
                            <small class="campo-error">{{ $message }}</small>
                        @else
                            <span class="ayuda">Sé claro y concreto: es lo primero que lee el comprador.</span>
                        @enderror
                    </div>

                    <div class="fila-campos">
                        <div class="campo">
                            <label for="price">Precio (COP)</label>
                            <input type="number" id="price" name="price"
                                   class="{{ $errors->has('price') ? 'con-error' : '' }}"
                                   value="{{ old('price') }}"
                                   placeholder="899000" min="0" step="1000">
                            @error('price')
                                <small class="campo-error">{{ $message }}</small>
                            @else
                                <span class="ayuda">Solo números, sin puntos ni símbolos.</span>
                            @enderror
                        </div>

                        <div class="campo">
                            <label for="stock">Stock disponible</label>
                            <input type="number" id="stock" name="stock"
                                   class="{{ $errors->has('stock') ? 'con-error' : '' }}"
                                   value="{{ old('stock') }}"
                                   placeholder="20" min="0">
                            @error('stock')
                                <small class="campo-error">{{ $message }}</small>
                            @else
                                <span class="ayuda">Cantidad de unidades listas para despachar.</span>
                            @enderror
                        </div>
                    </div>

                    <div class="fila-campos">
                        <div class="campo">
                            <label for="url">URL de la imagen</label>
                            <input type="url" id="url" name="url"
                                   class="{{ $errors->has('url') ? 'con-error' : '' }}"
                                   value="{{ old('url') }}"
                                   placeholder="https://ejemplo.com/imagen-del-producto.jpg">
                            @error('url')
                                <small class="campo-error">{{ $message }}</small>
                            @else
                                <span class="ayuda">Usa una imagen cuadrada de al menos 600x600 píxeles.</span>
                            @enderror
                        </div>

                        <div class="campo">
                            <label for="rating">Calificación inicial (0 a 5)</label>
                            <input type="number" id="rating" name="rating"
                                   class="{{ $errors->has('rating') ? 'con-error' : '' }}"
                                   value="{{ old('rating') }}" min="0" max="5" step="0.1" placeholder="4.5">
                            @error('rating')
                                <small class="campo-error">{{ $message }}</small>
                            @else
                                <span class="ayuda">Opcional. Si lo dejas vacío arranca en 0 estrellas.</span>
                            @enderror
                        </div>
                    </div>

                    <div class="acciones-form">
                        <button type="submit" class="btn btn-primario">Publicar producto</button>
                        <a href="{{ route('product.index') }}" class="btn btn-cancelar">Cancelar</a>
                    </div>

                </form>
            </div>

        </div>
    </main>
@endsection
