@extends('layouts.app')

{{-- @section('content')
    <div class="container">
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
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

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
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                        name="password" required autocomplete="current-password">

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
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                            {{ old('remember') ? 'checked' : '' }}>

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
    </div>
@endsection --}}

@section('content')
    <div class="container-fluid h-100">
        <div class="row justify-content-center h-100 align-items-center">
            {{-- Columna iniciar sesion --}}
            <div class="col-12 col-lg-7 me-lg-4">
                {{-- Bienvenido --}}
                <div class="row pb-lg-5 mb-5">
                    <div class="col-12 col-lg-6">
                        <h1>Bienvenido de nuevo.</h1>
                    </div>
                    <div class="col-12 col-lg-6 text-lg-end my-lg-auto">
                        <a class="text-dark" href="{{ route('register') }}">
                            ¡Soy nuevo y me tengo que registrar!
                        </a>
                    </div>
                </div>
                {{-- Iniciar sesion por API --}}
                <div class="row social-auth pb-2">
                    <div class="col-6">
                        <div class="social-auth">
                            <button class="button button-facebook">Inicia sesión con Facebook</button>
                        </div>
                    </div>
                    <div class="col-6">
                        <button class="button button-twitter">Inicia sesión con Twitter</button>
                    </div>
                </div>
                {{-- Linea rara --}}
                <div class="row my-lg-5 my-4">
                    <div class="col">
                        <hr>
                    </div>
                </div>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    {{-- Insertar correo electronico --}}
                    <div class="row mb-4">
                        <div class="col-12">
                            <fieldset>
                                <legend>
                                    <label for="email" class="">Correo electrónico</label>
                                </legend>
                                <input type="email" value="{{ old('email') }}" class="@error('email') is-invalid @enderror" required
                                    autocomplete="email" autofocus id="email" name="email" placeholder="">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </fieldset>
                        </div>
                    </div>
                    {{-- Insertar contraseña --}}
                    <div class="row mb-5">
                        <div class="col-12">
                            <fieldset>
                                <legend>
                                    <label for="password">Contraseña</label>
                                </legend>
                                <input id="password" type="password" class="@error('password') is-invalid @enderror" name="password" placeholder=""
                                    required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </fieldset>
                        </div>
                    </div>
                    {{-- Boton iniciar sesion --}}
                    <div class="row">
                        <div class="col social-auth">
                            <button type="submit" class="button">Iniciar sesión</button>
                            @if (Route::has('password.request'))
                                <a class="text-dark" href="{{ route('password.request') }}">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
            {{-- Columna imagen --}}
            <div class="d-none d-lg-block col-lg-4 bg-danger h-100">
                img
            </div>
        </div>
    </div>
@endsection
