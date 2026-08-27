<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Evita que el navegador sirva una versión vieja mientras desarrollas --}}
    <meta http-equiv="Cache-Control" content="no-store">
    {{-- Cada vista define su propio titulo con @section('titulo', '...') --}}
    <title>@yield('titulo', 'TechZone')</title>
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
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'activo' : '' }}">Inicio</a>
        <a href="{{ url('/product') }}" class="{{ request()->is('product') || request()->is('product/*') && ! request()->is('product/create') ? 'activo' : '' }}">Catálogo</a>
        <a href="{{ url('/product/create') }}" class="{{ request()->is('product/create') ? 'activo' : '' }}">Vender</a>
        <span class="subnav-envio">Envío gratis desde $150.000 &middot; Entrega en 24 h</span>
    </nav>

    {{-- ================= CONTENIDO PROPIO DE CADA RUTA ================= --}}
    @yield('content')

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
