{{-- =========================================================
     RUTA:  /register                 (Auth\RegisteredUserController)
     VISTA: auth/register.blade.php   -> Crear una cuenta
     Breeze la genera con componentes de Tailwind; aqui se reescribio
     con el layout y el CSS propios del proyecto.
     ========================================================= --}}

@extends('layout.app')
@section('titulo', 'TechZone | Crear una cuenta')

@section('content')
    <main class="principal">
        <div class="contenedor">

            <p class="migas">
                <a href="{{ url('/') }}">Inicio</a> &rsaquo;
                Crear cuenta
            </p>

            <div class="form-wrap form-angosto">
                <h1>Crear una cuenta</h1>
                <p class="subtitulo">
                    Regístrate para vender en TechZone y administrar tu catálogo.
                </p>

                @if ($errors->any())
                    <div class="aviso aviso-error">
                        <strong>Revisa el formulario:</strong> hay
                        {{ $errors->count() }} {{ $errors->count() === 1 ? 'campo' : 'campos' }} por corregir.
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="campo">
                        <label for="name">Nombre completo</label>
                        <input type="text" id="name" name="name"
                               class="{{ $errors->has('name') ? 'con-error' : '' }}"
                               value="{{ old('name') }}"
                               placeholder="Ej: Camilo Calderón"
                               required autofocus autocomplete="name">
                        @error('name')
                            <small class="campo-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="campo">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email"
                               class="{{ $errors->has('email') ? 'con-error' : '' }}"
                               value="{{ old('email') }}"
                               placeholder="tucorreo@ejemplo.com"
                               required autocomplete="username">
                        @error('email')
                            <small class="campo-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fila-campos">
                        <div class="campo">
                            <label for="password">Contraseña</label>
                            <input type="password" id="password" name="password"
                                   class="{{ $errors->has('password') ? 'con-error' : '' }}"
                                   required autocomplete="new-password">
                            @error('password')
                                <small class="campo-error">{{ $message }}</small>
                            @else
                                <span class="ayuda">Mínimo 8 caracteres.</span>
                            @enderror
                        </div>

                        <div class="campo">
                            <label for="password_confirmation">Confirmar contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="{{ $errors->has('password_confirmation') ? 'con-error' : '' }}"
                                   required autocomplete="new-password">
                            @error('password_confirmation')
                                <small class="campo-error">{{ $message }}</small>
                            @else
                                <span class="ayuda">Escríbela otra vez.</span>
                            @enderror
                        </div>
                    </div>

                    <div class="acciones-form">
                        <button type="submit" class="btn btn-primario">Registrarme</button>
                        <a href="{{ route('login') }}" class="btn btn-cancelar">Ya tengo cuenta</a>
                    </div>

                </form>
            </div>

        </div>
    </main>
@endsection
