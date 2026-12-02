@extends('layouts.app')

@section('imports')
    @vite(['resources/js/login.js'])
@endsection

@section('content')
    {{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}
    <div class="gw-card" data-aos="fade-left">
        <!-- Cabecera -->
        <header class="gw-card-head">
            <div class="gw-card-brand d-lg-none">
                <span class="gw-brand-mark sm">
                    <span class="gw-brand-dot"></span>
                </span>
                <span class="gw-brand-text sm">
                    <strong>GIJAC</strong>
                    <span>WEB</span>
                </span>
            </div>
            <h2 class="gw-card-title">Panel Administrativo</h2>
            <p class="gw-card-sub">Acceso seguro para administradores</p>
        </header>

        <!-- Formulario -->
        <form id="loginForm" class="gw-form" novalidate>
            <div class="gw-field">
                <label for="email">Correo electrónico</label>
                <div class="gw-input">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email" autocomplete="email"
                        placeholder="tucorreo@empresa.com" required>
                </div>
                <span class="gw-error" data-for="email"></span>
            </div>

            <div class="gw-field">
                <label for="password">Contraseña</label>
                <div class="gw-input">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password" autocomplete="current-password"
                        placeholder="••••••••" required minlength="6">
                    <button type="button" class="gw-toggle" id="togglePass" aria-label="Mostrar contraseña">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <span class="gw-error" data-for="password"></span>
            </div>

            <div class="gw-row-between">
                <label class="gw-check">
                    <input type="checkbox" id="remember">
                    <span class="gw-check-box"></span>
                    <span>Recordar sesión</span>
                </label>
                <a href="#" class="gw-link">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit" class="gw-submit" id="btnLogin">
                <span class="gw-submit-label">Iniciar sesión</span>
                <span class="gw-submit-spinner" aria-hidden="true"></span>
                <span class="gw-submit-glow"></span>
            </button>

            <div class="gw-sep">
                <span>O continuar con</span>
            </div>

            <!-- Google Sign-In oficial -->
            <div id="g_id_onload" data-client_id="79023057067-p3gofdgk3ro5h1517956toh7a8vvb9it.apps.googleusercontent.com"
                data-context="signin" data-ux_mode="popup" data-callback="handleGoogleCredential"
                data-auto_select="false" data-itp_support="true">
            </div>
            <div class="g_id_signin gw-google-wrap" data-type="standard" data-shape="pill"
                data-theme="filled_black" data-text="signin_with" data-size="large"
                data-logo_alignment="left" data-locale="es" data-width="320">
            </div>

            <!-- Indicadores de seguridad -->
            <ul class="gw-security" aria-label="Seguridad">
                <li>
                    <i class="bi bi-lock-fill"></i> Conexión cifrada
                </li>
                <li>
                    <i class="bi bi-shield-check"></i> Autenticación segura
                </li>
                <li>
                    <i class="bi bi-shield-lock"></i> HTTPS
                </li>
                <li>
                    <i class="bi bi-phone"></i> Soporte 2FA
                </li>
            </ul>
        </form>

        <!-- Enlaces inferiores -->
        <footer class="gw-card-foot">
            <a href="{{ url('/') }}">
                <i class="bi bi-arrow-left"></i>
                Volver al sitio
            </a>
            <span class="gw-dot">•</span>
            <a href="#">Privacidad</a>
            <span class="gw-dot">•</span>
            <a href="#">Términos</a>
        </footer>
    </div>
@endsection
