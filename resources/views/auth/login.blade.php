{{-- =========================================================
     RUTA:  /login                 (Auth\AuthenticatedSessionController)
     VISTA: auth/login.blade.php   -> Iniciar sesion
     Breeze la genera con componentes de Tailwind; aqui se reescribio
     con el layout y el CSS propios del proyecto.
     ========================================================= --}}

@extends('layout.app')
@section('titulo', 'TechZone | Iniciar sesión')

@section('content')
    <main class="principal">
        <div class="contenedor">

            <p class="migas">
                <a href="{{ url('/') }}">Inicio</a> &rsaquo;
                Iniciar sesión
            </p>

            <div class="form-wrap form-angosto">
                <h1>Iniciar sesión</h1>
                <p class="subtitulo">
                    Entra a tu cuenta para publicar y administrar productos.
                </p>

                {{-- Mensaje de estado, por ejemplo tras pedir el enlace de recuperacion --}}
                @if (session('status'))
                    <div class="aviso">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="aviso aviso-error">
                        <strong>No pudimos iniciar tu sesión.</strong>
                        Revisa el correo y la contraseña.
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="campo">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email"
                               class="{{ $errors->has('email') ? 'con-error' : '' }}"
                               value="{{ old('email') }}"
                               placeholder="tucorreo@ejemplo.com"
                               required autofocus autocomplete="username">
                        @error('email')
                            <small class="campo-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password"
                               class="{{ $errors->has('password') ? 'con-error' : '' }}"
                               required autocomplete="current-password">
                        @error('password')
                            <small class="campo-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="campo campo-inline">
                        <label for="remember_me">
                            <input type="checkbox" id="remember_me" name="remember">
                            Mantener la sesión iniciada
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="enlace-suave">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <div class="acciones-form">
                        <button type="submit" class="btn btn-primario">Entrar</button>
                        <a href="{{ route('register') }}" class="btn btn-cancelar">Crear una cuenta</a>
                    </div>

                </form>
            </div>

        </div>
    </main>
@endsection
