{{-- <x-guest-layout>
    <x-auth-card>
        <x-slot name="logo">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </x-slot>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />

                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" name="remember">
                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                @if (Route::has('password.request'))
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ml-3">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </x-auth-card>
</x-guest-layout> --}}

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
<<<<<<< HEAD
@endsection
=======
</x-guest-layout>
>>>>>>> breeze
