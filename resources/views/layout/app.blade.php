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

   
    @include('layout.header')

    <div class="container">
        {{-- Mensaje de confirmación que dejan store(), update() y destroy() con ->with('success', ...) --}}
        @if (session('success'))
            <div class="contenedor">
                <p class="aviso-exito">{{ session('success') }}</p>
            </div>
        @endif

        @yield('content')
    </div>

    @include('layout.footer')

</body>
</html>
