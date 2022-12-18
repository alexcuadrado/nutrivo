<x-guest-layout>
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
</x-guest-layout>
