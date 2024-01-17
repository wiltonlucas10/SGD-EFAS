@extends('adminlte::master')

@section('adminlte_css_pre')
    <link rel="stylesheet" href="{{ asset('vendor/icheck-bootstrap/icheck-bootstrap.min.css') }}">

    <style media="screen">
      .login-page2,
      .register-page {
        align-items: center;
        background: #F4F5F5;
        background-image: url("{{ asset('img/alferes_heralticas.png') }}");
        background-size: 97%;
        background-position: right bottom; /* Center the image */
        background-repeat: no-repeat; /* Do not repeat the image */
        display: flex;
        flex-direction: column;
        height: 65vh;
        justify-content: center;
      }.card-header{
        background-color: #28689F !important;
        color:white;
      }
      .card{
        background-color: rgba(255,255,255,.2) !important;
      }
      .login-box{
        margin: -49px;
      }
      .login-card-body{
        background-color: rgba(255,255,255,.2) !important;
      }
      .container-header{
        display: block;
        height: 80vh;
        background-color: #467CAA;
        width: 100%;
      }
      .cores{
        padding-top: 50px;
        display: block;
        height: 100vh;
        width: 100%;
        opacity: 0.5;
        background-repeat: no-repeat;
        background-position: bottom right;
        background-image: url("{{ asset('img/cores.png') }}")
      }
      .esquerda {
          -moz-transform: scaleX(-1);
          -o-transform: scaleX(-1);
          -webkit-transform: scaleX(-1);
          transform: scaleX(-1);
      }
    </style>
@stop

@section('adminlte_css')
    @stack('css')
    @yield('css')


@stop

<!-- login-page -->
@section('classes_body', 'login-page2')


@php( $login_url = View::getSection('login_url') ?? config('adminlte.login_url', 'login') )
@php( $register_url = View::getSection('register_url') ?? config('adminlte.register_url', 'register') )
@php( $password_reset_url = View::getSection('password_reset_url') ?? config('adminlte.password_reset_url', 'password/reset') )
@php( $dashboard_url = View::getSection('dashboard_url') ?? config('adminlte.dashboard_url', 'home') )

@if (config('adminlte.use_route_url', false))
    @php( $login_url = $login_url ? route($login_url) : '' )
    @php( $register_url = $register_url ? route($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? route($password_reset_url) : '' )
    @php( $dashboard_url = $dashboard_url ? route($dashboard_url) : '' )
@else
    @php( $login_url = $login_url ? url($login_url) : '' )
    @php( $register_url = $register_url ? url($register_url) : '' )
    @php( $password_reset_url = $password_reset_url ? url($password_reset_url) : '' )
    @php( $dashboard_url = $dashboard_url ? url($dashboard_url) : '' )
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


    <div class="login-box">
        <div class="card">
          <div class="card-header" style="text-align:center; text-transform:UPPERCASE;">
            <strong>Sistema de Gestão de Discentes - EFSD</strong>
          </div>
            <div class="card-body login-card-body">

                  <!-- <div class="login-logo">
                      <a href="{{ $dashboard_url }}">{!! config('adminlte.logo', '<b>Admin</b>LTE') !!}</a>
                  </div> -->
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
                    <div class="row">
                      <div class="col-12" style="color:#000">
                        <i class="fas fa-bullseye"></i>
                          @switch(rand ( 1 , 3 ))
                            @case(1)
                              <strong style="text-align:left; font-size:14px">Missão</strong>
                                <p style="text-align:justify; font-size:14px">
                                    Promover a policia ostensiva e a preservação da ordem publica, valorizando as pessoas, contribuindo para a garantia de um ambiente seguro para se viver, trabalhar e empreender em Minas Gerais.
                                </p>
                            @break

                            @case(2)
                            <strong style="text-align:left; font-size:14px">Visão</strong>
                              <p style="text-align:justify; font-size:14px">
                                Ser uma instituição de Estado reconhecida pela excelência em gestão e inovação, exemplo de sustentabilidade e efetividade na prestação de serviços em segurança publica.
                              </p>
                            @break

                            @case(3)
                            <strong style="text-align:left; font-size:14px">Valores</strong>
                              <p style="text-align:justify; font-size:14px">
                                representatividade, respeito, lealdade, disciplina, ética, justiça e hierarquia.
                              </p>
                            @break
                          @endswitch
                      </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


@stop

@section('adminlte_js')
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
    @stack('js')
    @yield('js')
@stop
