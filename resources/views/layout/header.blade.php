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

        {{-- Visible SOLO para quien ya inició sesión --}}
        @auth
            <a href="{{ route('profile.edit') }}" class="nav-item">
                <small>Hola, {{ Auth::user()->name }}</small>
                <strong>Mi cuenta</strong>
            </a>

            {{-- El logout es POST, así que va en un formulario con su token --}}
            <form method="POST" action="{{ route('logout') }}" class="form-logout">
                @csrf
                <button type="submit" class="nav-item nav-boton">
                    <small>¿No eres tú?</small>
                    <strong>Cerrar sesión</strong>
                </button>
            </form>
        @endauth

        {{-- Visible SOLO para visitantes sin sesión --}}
        @guest
            <a href="{{ route('login') }}" class="nav-item">
                <small>Hola, identifícate</small>
                <strong>Iniciar sesión</strong>
            </a>

            <a href="{{ route('register') }}" class="nav-item">
                <small>¿Eres nuevo?</small>
                <strong>Registrarse</strong>
            </a>
        @endguest

        <a href="{{ url('/product') }}" class="nav-carrito" aria-label="Carrito de compras">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2.2l2.3 11.2a1.2 1.2 0 0 0 1.2 1h8.6a1.2 1.2 0 0 0 1.2-1L20 8H6.3"/><circle cx="10" cy="19.6" r="1.3"/><circle cx="17" cy="19.6" r="1.3"/></svg>
            <span class="contador">0</span>
        </a>
    </header>

    {{-- ================= SUBNAV (igual en las 4 rutas) ================= --}}
    <nav class="subnav">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'activo' : '' }}">Inicio</a>
        <a href="{{ url('/product') }}" class="{{ request()->is('product') || request()->is('product/*') && ! request()->is('product/create') ? 'activo' : '' }}">Catálogo</a>

        {{-- Publicar exige sesión: si no la hay, no tiene sentido mostrar el enlace --}}
        @auth
            <a href="{{ url('/product/create') }}" class="{{ request()->is('product/create') ? 'activo' : '' }}">Vender</a>
        @endauth
        <span class="subnav-envio">Envío gratis desde $150.000 &middot; Entrega en 24 h</span>
    </nav>
