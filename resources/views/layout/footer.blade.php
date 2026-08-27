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
