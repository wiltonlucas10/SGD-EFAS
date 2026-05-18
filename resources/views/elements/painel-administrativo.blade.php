<style>
 .btn-painel{
  border-radius: 2rem !important;
  width: 65px !important;
 }

 .info-box{
  border-radius: 2rem !important;
  border-bottom: 8px solid;
  border-right: 5px solid;
 }
</style>

<div style="text-align: center; margin-bottom: 2em;" class="container-fluid">
  <h1 class="m-0 text-dark" style="font-weight:bold">PAINEL PRINCIPAL DO SGD</h1>
</div>

<div class="row paineladm">
  <!-- Inicio Militares -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('users') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel">  <i class="fas fa-users"></i></span>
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

  <!-- Inicio Roles -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('roles') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel">  <i class="fas fa-toolbox"></i></span>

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

  <!-- Inicio Permissions -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('permissions') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel">  <i class="fas fa-key"></i></span>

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

  <!-- Inicio Permissions -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('lista-abonadas-aac') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel">  <i class="far fa-times-circle"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">ACACs ABONADAS</span>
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

  <!-- Inicio Notificações -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('notifications') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel">  <i class="fas fa-exclamation-triangle"></i></i></span>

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


  <!-- Inicio Cursos -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('cursos') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-book-open"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">CURSOS</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Cursos -->


  <!-- Inicio Turmas -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin-turmas') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-users"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">PELOTÕES</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Turmas -->

    <!-- Inicio Gráficos -->
    <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('graficos-adm') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones btn-painel"> <i class="fas fa-chart-bar"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">GRÁFICOS ADM</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- Fim Gráficos -->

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

</div>
