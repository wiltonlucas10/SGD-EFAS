@extends('adminlte::master')

@section('adminlte_css_pre')
  <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">

  <style media="screen">
    .login-page2 {
      display: flex;
      height: 100vh;
    }

    .login-page2 .left-section,
    .login-page2 .right-section {
      background-size: cover;
      background-repeat: no-repeat;
      background-position: center;
    }

    .login-page2 .left-section {
      flex: 0.75;
      background-image: url("{{ asset('img/esquerdaLogin.png') }}");
      background-size: cover;
      background-repeat: no-repeat;
      background-position: bottom;
    }

    .login-page2 .right-section {
      align-items: center;
      justify-content: center;
      display: flex;
      flex: 0.25;
      background-image: url("{{ asset('img/direitaLogin.png') }}");
      background-size: contain;
      background-repeat: no-repeat;
      background-position: center;
    }

    .login-box {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-card-body {
      background-color: rgba(255, 255, 255, 0.8);
      padding: 20px;
      border-radius: 5px;
    }

    .container-header {
      position: absolute;
      top: 10px;
      right: 10px;
      z-index: 1;
    }

    .card{
      box-shadow: none !important;
    }
  </style>
@stop

@section('adminlte_css')
  @stack('css')
  @yield('css')
@stop

@section('classes_body', 'login-page2')

@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )

@if (config('adminlte.use_route_url', false))
  @php( $login_url = $login_url ? route($login_url) : '' )
@else
  @php( $login_url = $login_url ? url($login_url) : '' )
@endif

@section('body')
  <div class="container-header">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
        </ul>
      </div><br />
    @endif
    @if(session()->get('success'))
      <div class="alert alert-success">
        {{ session()->get('success') }}
      </div><br />
    @endif
  </div>

  <div class="left-section">

  </div>

  <div class="right-section">
    <div class="login-box">
      <div class="card">
        <div class="card-body login-card-body">
          <form action="{{ $login_url }}" method="post">
            {{ csrf_field() }}
            <div class="input-group mb-3">
                <input type="text" name="nro_policia" class="form-control {{ $errors->has('nro_policia') ? 'is-invalid' : '' }}" value="{{ old('nro_policia') }}" placeholder="Número PM" autofocus>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-user "></span>
                    </div>
                </div>
                @if ($errors->has('nro_policia'))
                    <div class="invalid-feedback">
                        {{ $errors->first('nro_policia') }}
                    </div>
                @endif
            </div>
            <div class="input-group mb-3">
                <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Senha">
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-lock "></span>
                    </div>
                </div>
                @if ($errors->has('password'))
                    <div class="invalid-feedback">
                        {{ $errors->first('password') }}
                    </div>
                @endif
            </div>
            <div class="row justify-content-md-center">
                <div class="col-6">
                    <button type="submit" class="btn btn-primary btn-block btn-flat">
                        Entrar
                    </button>
                </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@stop

@section('adminlte_js')
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
    @stack('js')
    @yield('js')
@stop
