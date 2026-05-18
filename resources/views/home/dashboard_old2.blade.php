@extends('sgd-page')

@section('title', 'Dashboard')

<style>
  body {
    font-family: 'Teko', sans-serif;
  }

  h1 {
    margin-top: 10px !important; 
    margin-bottom: 20px;
    font-size: 2rem;
  }

  .btn-painel {
    border-radius: 2rem !important;
    width: 65px !important;
  }

  .info-box {
    border-radius: 2rem !important;
    border-bottom: 8px solid;
    border-right: 5px solid;
  }

  .menu-tile {
    background: #ffffff;
    border: 1px solid #ccc;
    border-radius: 10px;
    text-align: center;
    padding: 1.2rem 0.8rem;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    cursor: pointer;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
  }

  .menu-tile:hover {
    background: #f8f9fa;
    transform: translateY(-4px);
  }

  .menu-icon {
    height: 60px;
    width: 60px;
    margin: 0 auto 10px auto;
  }

  .menu-title {
    font-weight: 600;
    font-size: 15px;
    text-transform: uppercase;
    color: #333;
    line-height: 1.2;
  }

  .info-box-number {
    font-size: 0.9rem;
    color: #555;
    margin-top: 4px;
  }

  /* Ajuste das margens e espaçamentos */
  .row.px-3.pb-4 {
    padding: 0.5rem 0.8rem !important;
  }

  .col.m-2 {
    margin: 0.5rem !important;
  }

  @media (max-width: 576px) {
    .menu-icon {
      height: 50px;
      width: 50px;
    }
    .menu-title {
      font-size: 14px;
    }
  }
</style>

@section('content2')

  <div class="row px-3 pb-4 w-100">
    
    {{-- CADASTRO E GESTÃO --}}
    <div class="col m-2">
      <div class="card h-100">
        <div class="card-header text-center" style="background: rgb(160,143,99)">
          <span class="text-white text-uppercase font-weight-bold" style="font-size: 18px">cadastro e gestão</span>
        </div>

        <div class="card-body" style="border: 3px solid rgb(160,143,99); background: #E9E9E9">
          <div class="row mb-3 d-flex flex-row flex-wrap">
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('users') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/militar.png') }}" alt="icone de policial" class="menu-icon"/>
                  <span class="menu-title">Militares</span>
                  <span class="info-box-number text-uppercase"><small>{{ \App\Militar::count() }} cadastrados</small></span>
                </div>
              </a>
            </div>
            @endcan

            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('imports') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/file-import.png') }}" alt="icon file-import" class="menu-icon"/>
                  <span class="menu-title">Importar Militares</span> 
                </div>
              </a>
            </div>
            @endcan

            @can('busca-habilidades')
            <div class="col-6 mb-2">
              <a href="{{ route('busca-habilidades') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/search.png') }}" alt="icon search" class="menu-icon"/>
                  <span class="menu-title">busca habilidades</span> 
                </div>
              </a>
            </div>
            @endcan

            <div class="col-6 mb-2">
              <a href="{{ route('graficos-adm') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/chart.png') }}" alt="icon chart" class="menu-icon mb-2"/>
                  <span class="menu-title">gráficos</span> 
                </div>
              </a>
            </div>
            
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('notifications') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/notification.png') }}" alt="icone de policial" class="menu-icon"/>
                  <span class="menu-title">notificações</span>
                  <span class="info-box-number text-uppercase"><small>{{ \App\Notification::count() }} mensagens</small></span>
                </div>
              </a>
            </div>
            @endcan
          </div>
        </div>
      </div>
    </div>

    {{-- FORMAÇÃO E CURSO --}}
    <div class="col m-2">
      <div class="card h-100"> 
        <div class="card-header text-center text-white" style="background: rgb(55,52,53)">
          <span class="text-uppercase font-weight-bold" style="font-size: 18px">formação e curso</span>
        </div>
        <div class="card-body" style="border: 3px solid rgb(55,52,53); background: #E9E9E9">
          <div class="row mb-3 d-flex flex-row flex-wrap">
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('admin-turmas') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/academy.png') }}" alt="icon academy" class="menu-icon mb-2"/>
                  <span class="menu-title">Grupos de usuários</span> 
                </div>
              </a>
            </div>
            @endcan

            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('cursos') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/courses.png') }}" alt="icon courses" class="menu-icon mb-2"/>
                  <span class="menu-title">cursos</span>  
                </div>
              </a>
            </div>
            @endcan

            @can('ver-todas-turmas')
            <div class="col-6 mb-2">
              <a href="{{ route('turmas') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/platoon.png') }}" alt="icon platoon" class="menu-icon mb-2"/>
                  <span class="menu-title">pelotões</span>  
                </div>
              </a>
            </div>
            @endcan
          </div>
        </div>
      </div>
    </div>
    
    {{-- CONFIGURAÇÕES --}}
    <div class="col m-2">
      <div class="card h-100">      
        <div class="card-header text-center" style="background: rgb(189,53,57)">
          <span class="text-uppercase text-white font-weight-bold" style="font-size: 18px">configurações</span>
        </div>
        <div class="card-body" style="border: 3px solid rgb(189,53,57); background: #E9E9E9;">
          <div class="row mb-3 d-flex flex-row flex-wrap">
            <div class="col-6 mb-2">
              <a href="{{ asset('arquivos/documentacao_sgd_2020.pdf')}}">
                <div class="menu-tile">
                  <img src="{{ asset('img/documentation.png') }}" alt="icon documentation" class="menu-icon mb-2"/>
                  <span class="menu-title">documentação do sistema</span>  
                </div>
              </a>
            </div>
            
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('permissions') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/key.png') }}" alt="icone permissões" class="menu-icon mb-2"/>
                  <span class="menu-title">permissões</span>
                  <span class="info-box-number text-uppercase"><small><strong>{{ \App\Permission::count() }}</strong> cadastradas</small></span>
                </div>
              </a>
            </div>
            @endcan

            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('roles') }}">
                <div class="menu-tile">
                  <img src="{{ asset('img/permission.png') }}" alt="icone roles" class="menu-icon mb-2"/>
                  <span class="menu-title">local-função</span>
                  <span class="info-box-number text-uppercase"><small><strong>{{ \App\Role::count() }}</strong> cadastradas</small></span>
                </div>
              </a>
            </div>
            @endcan
          </div>
        </div>
      </div>
    </div>
  </div>

  @if($notification != null)
    @include('notification.message')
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
