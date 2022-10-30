@extends('layouts.app')

@section('content')

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Dashboard') }}</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        {{ __('You are logged in!') }}
                    </div>

                    <h1>Bienvenido de nuevo.</h1>

                    <div class="social-auth">
                        <button class="button button-facebook">Inicia sesión con
                            Facebook</button>
                        <button class="button button-twitter">Inicia sesión con
                            Twitter</button>
                        <button class="button">Siguiente</button>
                        <button class="button primario">Botón primario</button>
                    </div>

                    <br>

                    <div>
                        <fieldset>
                            <legend>
                                <label class="">Nombre</label>
                            </legend>
                            <input autocomplete="name" id="name"
                                name="user[name]"
                                placeholder="Seudónimo, nombre de la organización o nombre completo"
                                type="text">
                        </fieldset>
                    </div>

                    <br>

                    <fieldset>
                        <label for="termsandconditions">
                            <input id="termsandconditions"
                                name="user[termsandconditions]" role="switch"
                                type="checkbox" value="1">
                            Acepto el trato de datos personales, política de
                            privacidad y cookies
                        </label>
                    </fieldset>
                </div>
            </div>
        </div>
    </div>
@endsection
