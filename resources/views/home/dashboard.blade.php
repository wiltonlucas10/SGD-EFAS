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

  .bg-grafico-icon{
    background: rgb(181,73,73);
    background: 
      linear-gradient(
        90deg, 
        rgba(181,73,73,1) 26%, 
        rgba(242,237,47,1) 48%, 
        rgba(70,156,251,1) 76%
      );
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

/*Botão de teste*/
.teste{
  background: #EF2B2F;
  color:#fff;
  font-size: clamp(14px, 4vw, 18px);
  border:none;
  position:relative;
  height:60px;
  font-size:1.4em;
  padding:0 2em;
  cursor:pointer;
  transition:800ms ease all;
  outline:none;
  text-transform: uppercase;
  justify-content: center; 
  align-items: center;     
  overflow: hidden;        
  box-sizing: border-box;  
  width: 100%;             
  max-width: 100%;                 
}

.teste:hover{
  background:#E9E9E9;
  color:#EF2B2F;
}
.teste:before,.teste:after{
  content:'';
  position:absolute;
  top:0;
  right:0;
  height:2px;
  width:0;
  background: #EF2B2F;
  transition:400ms ease all;
}
.teste:after{
  right:inherit;
  top:inherit;
  left:0;
  bottom:0;
}
.teste:hover:before,.teste:hover:after{
  width:100%;
  transition:800ms ease all;
}

.teste a {
 text-decoration: none; 
  color: #fff; 
  display: block; 
  height: 100%; 
  line-height: 60px; 
  transition: color 0.3s ease;
  font-size: 0.9em; 
}

.teste a:hover {
  color: #EF2B2F;
  transition: color 0.3s ease;
 
}
/*fim do botão de teste*/

.menu-tile {
  background: #ffffff;
  border: 1px solid gray;
  border-radius: 10px;
  text-align: center;
  padding: 2rem 1rem;
  transition: all 0.3s ease-in-out;
  box-shadow: 0 3px 10px rgba(0,0,0,0.08);
  cursor: pointer;
  height: 100%;
  display: flex;
  flex-direction: column;
  justify-content: center;

}

.menu-tile:hover {
  background: #f8f9fa;
  transform: translateY(-5px);
}

.menu-icon {
  height: 75px;
  width: 75px;
  margin: 0 auto;
  /*background: gray;*/
}

.menu-title {
  font-weight: 600;
  font-size: 16px;
  text-transform: uppercase;
  color: #333;
  line-height: 1.2;
}

@media (max-width: 576px) {
  .menu-icon {
    font-size: 2rem;
  }
}

</style>

@section('content2')
  <div style="text-align: center; margin-bottom: 2em;" class="container-fluid">
    <h1 class="m-0 text-uppercase font-weight-bold">
      Deus é bom o tempo todo
    </h1>
  </div>

  <div class="row px-3 pb-4 w-100">
    
    {{-- CADASTRO E GESTÃO --}}
    <div class="col m-2">
      <div class="card h-100">
        <div class="card-header text-center" style="background: rgb(160,143,99)">
          <span 
            class="text-white text-uppercase font-weight-bold"
            style="font-size: 18px" 
          >
            cadastro e gestão
          </span>
        </div>

        <div 
          class="card-body"
          style="border: 3px solid rgb(160,143,99); background: #E9E9E9"
        >
          @can('painel-administrativo')
            <!-- Inicio Militares ORIGINAL-->
            <!-- <div class="">
              <a href="{{ route('users') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  >
                  <img src="{{ asset('img/brasao_pmmg.png') }}" alt="Brasão PMMG">
                  </span>
                  <div class="info-box-content">
                    <span class="info-box-text">MILITARES</span>
                    <span class="info-box-number">
                      {{ \App\Militar::count() }}
                      <small>cadastrados</small>
                    </span>
                  </div>
                </div>
              </a>
            </div> -->
          @endcan

          <div class="row mb-3 d-flex flex-row flex-wrap">
            
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('users') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/militar.png') }}" 
                    alt="icone de policial" 
                    class="menu-icon"
                  />
                  <span class="menu-title">Militares</span>
                  <br>
                  <span class="info-box-number text-uppercase">
                    <small>
                      {{ \App\Militar::count() }} cadastrados
                    </small>
                  </span>
                </div>
              </a>
            </div>
            @endcan

            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('imports') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/file-import.png') }}" 
                    alt="icon file-import" 
                    class="menu-icon"
                  />
                  <span class="menu-title">Importar Militares</span> 
                </div>
              </a>
            </div>
            @endcan

            @can('busca-habilidades')
            <div class="col-6 mb-2">
              <a href="{{ route('busca-habilidades') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/search.png') }}" 
                    alt="icon search" 
                    class="menu-icon"
                  />
                  <br>
                  <span class="menu-title">busca habilidades</span> 
                </div>
              </a>
            </div>
            @endcan

            <div class="col-6 mb-2">
              <a href="{{ route('graficos-adm') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/chart.png') }}" 
                    alt="icon chart" 
                    class="menu-icon mb-2"
                  />
                  <span class="menu-title">gráficos</span> 
                </div>
              </a>
            </div>
            
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('notifications') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/notification.png') }}" 
                    alt="icone de policial" 
                    class="menu-icon"
                  />
                  <span class="menu-title">notificações</span>
                  <br>
                  <span class="info-box-number text-uppercase">
                    <small>
                      {{ \App\Notification::count() }} mensagens
                    </small>
                  </span>
                </div>
              </a>
            </div>
            @endcan
          </div>
          
          @can('painel-administrativo')
            <!-- Inicio Imports ORIGINAL-->
            <!-- <div class="">
              <a href="{{ route('imports') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#8FBC8F;" class="fas fa-upload"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">IMPORTAR MILITARES</span>
                  </div>
                </div>
              </a>
            </div> -->
            <!-- FIM Imports -->
          @endcan
          
          @can('busca-habilidades')
            <!-- Inicio Turmas ORIGINAL-->
            <!-- <div class="">
              <a href="{{ route('busca-habilidades') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#F0E68C;" class="fas fa-search"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">BUSCAR HABILIDADES</span>
                  </div>
                </div>
              </a>
            </div> -->
            <!-- FIM Turmas -->
          @endcan
          
          <!-- BOTÃO COMENTADO, PARA ANÁLISE FUTURA DE CONVENIÊNCIA -->
          @can('painel-administrativo')
            <!-- Inicio Permissions -->
            <!-- <div class="">
              <a href="{{ route('lista-abonadas-aac') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                  <i style="color:#B22222;" class="far fa-times-circle"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">ACAC ABONADAS</span>
                    <span class="info-box-number">
                      {{ \App\Fato::where('status_fato_id', 7)->count() }}
                      <small>cadastrados</small>
                    </span>
                  </div>
                </div>
              </a>
            </div> -->
            <!-- FIM Permissions -->
          @endcan
          
          <!-- Inicio Gráficos ORIGINAL-->
  <!--         <div class="">
            <a href="{{ route('graficos-adm') }}">
              <div class="info-box">
                <span 
                  class="
                    info-box-icon 
                    bg-primary 
                    elevation-1 
                    box-icones 
                    btn-painel
                  "
                > 
                  <i class="bg-grafico-icon fas fa-chart-bar"></i>
                </span>

                <div class="info-box-content">
                  <span class="info-box-text">GRÁFICOS ADM</span>
                </div>
              </div>
            </a>
          </div> -->
          <!-- Fim Gráficos -->
          
          @can('painel-administrativo')
            <!-- Inicio Notificações ORIGINAL-->
            <!-- <div class="">
              <a href="{{ route('notifications') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  >
                    <i style="color:#FFD700;" class="fas fa-exclamation-triangle"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">NOTIFICAÇÕES</span>
                    <span class="info-box-number">
                      {{ \App\Notification::count() }}
                      <small>cadastradas</small>
                    </span>
                  </div>
                </div>
              </a>
            </div> -->
            <!-- FIM Notificações -->
          @endcan

        </div>
      </div>
    </div>
    {{-- Formação e Curso --}}
    <div class="col m-2">
      <div class="card h-100"> 
        <div class="card-header text-center text-white" style="background: rgb(55,52,53)">
          <span 
            class="text-uppercase font-weight-bold"
            style="font-size: 18px" 
          >
            formação e curso
          </span>
        </div>
        <div class="card-body" style="border: 3px solid rgb(55,52,53); background: #E9E9E9">

          <div class="row mb-3 d-flex flex-row flex-wrap">
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('admin-turmas') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/academy.png') }}" 
                    alt="icon search" 
                    class="menu-icon mb-2"
                  />
                  <span class="menu-title">Grupos de usuários</span>
                </div>
              </a>
            </div>
            @endcan

            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('cursos') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/courses.png') }}" 
                    alt="icon search" 
                    class="menu-icon mb-2"
                  />
                  <br>
                  <span class="menu-title">cursos</span>  
                </div>
              </a>
            </div>
            @endcan

            @can('ver-todas-turmas')
            <div class="col-6 mb-2">
              <a href="{{ route('turmas') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/platoon.png') }}" 
                    alt="icon search" 
                    class="menu-icon mb-2"
                  />
                  <br>
                  <span class="menu-title">pelotões</span>  
                </div>
              </a>
            </div>
            @endcan

          </div>

          @can('painel-administrativo')
            <!-- Inicio Turmas ORIGINAL-->
            <!-- <div class="">
              <a href="{{ route('admin-turmas') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#00BFFF;" class="fas fa-globe"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">RMBH/INTERIOR</span>
                  </div>
                </div>
              </a>
            </div> -->
            <!-- FIM Turmas -->
          @endcan

          @can('painel-administrativo')
            <!-- Inicio Cursos ORIGINAL-->
            <!-- <div class="">
              <a href="{{ route('cursos') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#BDB76B;" class="fas fa-folder-open"></i>
                  </span>
                  <div class="info-box-content">
                    <span class="info-box-text">CURSOS</span>
                  </div>
                </div>
              </a>
            </div> -->
            <!-- FIM Cursos -->
          @endcan
          
          @can('ver-todas-turmas')
            <!-- <div class="">
              <a href="{{ route('turmas') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#BDB76B;" class="fas fa-users"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">TODOS OS PELOTÕES</span>
                  </div>
                </div>
              </a>
            </div> -->
          @endcan
          <!-- 
            BOTÃO COMENTADO PARA ANÁLISE FUTURA DE CONVENIÊNCIA
            SUGIRO UMA REVISÃO DETALHADA DO BACK-END
          -->
          <!-- Minhas Turmas -->
          <!-- @if($user->militar != null)
            <div class="">
              <a href="{{ route('minhas-turmas') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#5F9EA0;" class="fas fa-graduation-cap"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">MEUS PELOTÕES</span>
                  </div>
                </div>
              </a>
            </div>
          @endif -->
          <!-- Fim --> 
        </div>
      </div>
    </div>
    
    {{-- Configurações --}}
    <div class="col m-2">
      <div class="card h-100">      
        <div class="card-header text-center" style="background: rgb(189,53,57)">
          <span 
            class="text-uppercase text-white font-weight-bold"
            style="font-size: 18px" 
          >
            configurações
          </span>
        </div>
        <div 
          class="card-body" 
          style="
            border: 3px solid rgb(189,53,57); 
            background: #E9E9E9;
          "
        >
          <div class="row mb-3 d-flex flex-row flex-wrap">
            <div class="col-6 mb-2">
              <a href="{{ route('documentacao') }}">  
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/documentation.png') }}" 
                    alt="icon search" 
                    class="menu-icon mb-2"
                  />
                  <br>
                  <span class="menu-title">documentação do sistema</span>  
                </div>
              </a>
            </div>

            
            
            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('permissions') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/key.png') }}" 
                    alt="icone de policial" 
                    class="menu-icon mb-2"
                  />
                  <span class="menu-title">permissões</span>
                  <br>
                  <span class="info-box-number text-uppercase">
                    <small>
                      <strong>{{ \App\Permission::count() }}</strong> cadastradas
                    </small>
                  </span>
                </div>
              </a>
            </div>
            @endcan

            @can('painel-administrativo')
            <div class="col-6 mb-2">
              <a href="{{ route('roles') }}">
                <div class="menu-tile">
                  <img 
                    src="{{ asset('img/permission.png') }}" 
                    alt="icone de policial" 
                    class="menu-icon mb-2"
                  />
                  <br>
                  <span class="menu-title">local-função</span>
                  <br>
                  <span class="info-box-number text-uppercase">
                    <small>
                      <strong>{{ \App\Role::count() }}</strong> cadastradas
                    </small>
                  </span>
                </div>
              </a>
            </div>
            @endcan

          </div>
         <!--  <button class="teste">
            <a 
              href="{{ asset('arquivos/documentacao_sgd_2020.pdf')}}" 
              target="_blank"
            >
              documentação do sistema
            </a>
            </button> -->
          
          <!-- Início Documentação -->
          @can('painel-administrativo')
            <!-- <div class="">
              <a 
                href="{{ asset('arquivos/documentacao_sgd_2020.pdf')}}" 
                target="_blank"
              >
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#DEB887;" class="fas fa-scroll"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">DOCUMENTAÇÃO DO SISTEMA</span>
                  </div>
                </div>
              </a>
            </div> -->
          @endcan
          <!-- Fim Documentação -->
          
          <!-- Inicio Permissions ORIGINAL-->
          @can('painel-administrativo')
            <!-- <div class="">
              <a href="{{ route('permissions') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  >
                    <i style="color:#FFA500;" class="fas fa-key"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">PERMISSÕES</span>
                    <span class="info-box-number">
                      {{ \App\Permission::count() }}
                      <small>cadastrados</small>
                    </span>
                  </div>
                </div>
              </a>
            </div> -->
          @endcan
          <!-- FIM Permissions -->
          <!-- Inicio Roles -->
          @can('painel-administrativo')
            <!-- <div class="">
              <a href="{{ route('roles') }}">
                <div class="info-box">
                  <span 
                    class="
                      info-box-icon 
                      bg-primary 
                      elevation-1 
                      box-icones 
                      btn-painel
                    "
                  > 
                    <i style="color:#DAA520;" class="fas fa-toolbox"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">FUNÇÃO PM</span>
                    <span class="info-box-number">
                      {{ \App\Role::count() }}
                      <small>cadastradas</small>
                    </span>
                  </div>
                </div>
              </a>
            </div> -->
          @endcan
          <!-- FIM Roles --> 
          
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