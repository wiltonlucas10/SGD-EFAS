@extends('sgd-page')

@section('title', 'Dashboard')

<style>
  .btn-painel {
    border-radius: 2rem !important;
    width: 65px !important;
  }

  .info-box {
    border-radius: 2rem !important;
    border-bottom: 8px solid;
    border-right: 5px solid;
  }
</style>

@section('content2')

<div style="text-align: center; margin-bottom: 2em;" class="container-fluid">
  <h1 class="m-0 text-dark" style="font-weight:bold">PAINEL PRINCIPAL DO SGD</h1>
</div>

<div class="row paineladm">
  @can('painel-administrativo')
  <!-- Inicio Militares -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('users') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-address-book"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">MILITARES</span>
          <span class="info-box-number">
            {{ \App\Militar::count() }}
            <small>cadastrados</small>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Militares -->
  @endcan

  @can('painel-administrativo')
  <!-- Inicio Roles -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('roles') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-toolbox"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">FUNÇÃO PM</span>
          <span class="info-box-number">
            {{ \App\Role::count() }}
            <small>cadastradas</small>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Roles -->
  @endcan

  @can('painel-administrativo')
  <!-- Inicio Permissions -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('permissions') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-key"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">PERMISSÕES</span>
          <span class="info-box-number">
            {{ \App\Permission::count() }}
            <small>cadastrados</small>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Permissions -->
  @endcan

  @can('painel-administrativo')
  <!-- Inicio Permissions -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('lista-abonadas-aac') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i
            class="far fa-times-circle"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">AAC ABONADAS</span>
          <span class="info-box-number">
            {{ \App\Fato::where('status_fato_id', 7)->count() }}
            <small>cadastrados</small>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Permissions -->
  @endcan

  @can('painel-administrativo')
  <!-- Inicio Notificações -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('notifications') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i
            class="fas fa-exclamation-triangle"></i></i></span>

        <div class="info-box-content">
          <span class="info-box-text">NOTIFICAÇÕES</span>
          <span class="info-box-number">
            {{ \App\Notification::count() }}
            <small>cadastradas</small>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Notificações -->
  @endcan


  @can('painel-administrativo')
  <!-- Inicio Imports -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('imports') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-upload"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">IMPORTAR MILITARES</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Imports -->
  @endcan

  @can('painel-administrativo')
  <!-- Inicio Cursos -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('cursos') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> 
          <i class="fas fa-book-open"></i>
        </span>
        <div class="info-box-content">
          <span class="info-box-text">CURSOS</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Cursos -->
  @endcan

  @can('painel-administrativo')
  <!-- Inicio Turmas -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin-turmas') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-globe"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">RMBH/INTERIOR</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Turmas -->
  @endcan

  <!-- Inicio Gráficos -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('graficos-adm') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i
            class="fas fa-chart-bar"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">GRÁFICOS ADM</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- Fim Gráficos -->

  @can('painel-administrativo')
  <!-- Inicio DOC -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ asset('arquivos/documentacao_sgd_2020.pdf' )}}" target="_blank">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-book"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">DOCUMENTAÇÃO DO SISTEMA</span>
        </div>
      </div>
    </a>
  </div>
  <!-- FIM DOC -->
  @endcan

  @can('busca-habilidades')
  <!-- Inicio Turmas -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('busca-habilidades') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-search"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">BUSCAR HABILIDADES</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Turmas -->
  @endcan

  @can('ver-todas-turmas')
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('turmas') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-users"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">TODAS AS TURMAS</span>
        </div>
      </div>
    </a>
  </div>
  @endcan
</div>

@if($notification != null)
@include('notification.message')
@endif

<div style="margin-top: 2rem;" class="row">
  <!-- Exibe link das turmas -->
  @if($user->militar != null)
  @foreach($user->militar->responsavel_pelotoes as $p)
  <div class="col-lg-3 col-6">
    <div style="margin:0 0px 25px 0px;padding-right:0px;padding-left:0px;box-shadow: 5px 5px 5px #777;">
      <a href="{{ route('turma', [$p->pelotao->id] ) }}">
        <div class=""
          style=";background-image:url('{{asset('/img/modelo-2.png') }}'); background-repeat: no-repeat;height: 150px; background-position: center;background-size: cover">

          <span class="" style="position:absolute; margin-top:70px; margin-left:30%">
            <h3 style="color:white; font-weight:bold;text-shadow: 5px 5px 5px #000;">{{ $p->pelotao->titulo }}<h3>
          </span>
        </div>
      </a>
    </div>

  </div>
  @endforeach
  <!-- Fim link das turmas -->
</div>
@endif

@stop

@section('js')
<script>
      $(document).ready(function(){
        @if($notification != null)
          showMessage();
        @endif
      });
</script>
@stop