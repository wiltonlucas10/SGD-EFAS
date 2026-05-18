@extends('adminlte::master')

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>

    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: fadeIn 0.7s ease forwards;
        }

        .login-top {
            background-color: #a08f63;
            padding: 25px;
            text-align: center;
            border-bottom: 12px solid #474648;
        }

        .login-top img {
            width: 100px;
            height: 100px;
        }

        .login-bottom {
            background-color: #121212;
            padding: 30px;
            text-align: center;
        }

        .login-bottom h4 {
            color: #ffffff;
            margin-top: 10px;
            font-weight: bold;
        }

        .login-bottom .input-group {
            border: 1px solid #ffffff;
            border-radius: 5px;
            overflow: hidden;
        }

        .login-bottom .input-group-text {
            background-color: #121212;
            color: #ffffff;
            border: none;
        }

        .login-bottom .form-control {
        background-color: #121212 !important;
        color: #ffffff !important;
        border: none !important;
        box-shadow: none !important;
    }

    .login-bottom .form-control:focus {
        background-color: #121212 !important;
        color: #ffffff !important;
        border: none !important;
        box-shadow: none !important;
    }
        .login-bottom .form-control::placeholder {
            color: #dddddd;
        }

        .btn-primary {
            background-color: #a08f63 !important;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            color: #a08f63;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #a08f63 !important;
            color: #121212 !important;
        }

        button,
        .btn-primary,
        button:focus,
        .btn-primary:focus,
        .btn-primary:focus-visible,
        .btn-primary:active,
        button:focus-visible {
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
        }

    

        .alert {
            margin-bottom: 20px;
        }

        @keyframes fadeIn {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
@stop

@section('adminlte_css')
    @stack('css')
    @yield('css')
@stop

@section('classes_body', 'login-page2')

@php($login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login'))

@if (config('adminlte.use_route_url', false))
    @php($login_url = $login_url ? route($login_url) : '')
@else
    @php($login_url = $login_url ? url($login_url) : '')
@endif

@section('body')
    <div class="login-container">
        <div class="login-top">
            <img src="{{ asset('img/escudo_2025.png') }}" alt="Escudo">
        </div>

        <div class="login-bottom">
            <h4>Sistema de Gestão - Modo Evoluçã</h4>
            <br>

            {{-- Mensagens de erro --}}
            @if ($errors->any())
                <div class="alert alert-danger text-left">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Mensagem de sucesso --}}
            @if(session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ $login_url }}" method="POST">
                @csrf

                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                        </div>
                        <input type="text" id="nro_policia" name="nro_policia"
                               class="form-control {{ $errors->has('nro_policia') ? 'is-invalid' : '' }}"
                               value="{{ old('nro_policia') }}"
                               placeholder="Número PM" required autofocus>
                    </div>
                    @if ($errors->has('nro_policia'))
                        <div class="invalid-feedback d-block">
                            {{ $errors->first('nro_policia') }}
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                        <input type="password" id="password" name="password"
                               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="Senha" required>
                    </div>
                    @if ($errors->has('password'))
                        <div class="invalid-feedback d-block">
                            {{ $errors->first('password') }}
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Entrar</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imagensDeFundo = [
                '{{ asset('img/eng1.png') }}',
                '{{ asset('img/eng2.png') }}',
                '{{ asset('img/eng3.png') }}',
                '{{ asset('img/eng4.png') }}'
            ];
            const aleatorio = Math.floor(Math.random() * imagensDeFundo.length);
            document.body.style.backgroundImage = `url("${imagensDeFundo[aleatorio]}")`;
        });
    </script>
@stop

@section('adminlte_js')
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
    @stack('js')
    @yield('js')
@stop

