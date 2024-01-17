
<div class="container-fluid">
  <div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0 text-dark">Painel do administrador</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">

    </div><!-- /.col -->
  </div><!-- /.row -->
</div>

<div class="row">
  <!-- Inicio Militares -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('users') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1">  <i class="fas fa-users"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Militares</span>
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
        <span class="info-box-icon bg-warning elevation-1">  <i class="fas fa-toolbox"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Função PM</span>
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
        <span class="info-box-icon bg-info elevation-1">  <i class="fas fa-key"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Permissões</span>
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
        <span class="info-box-icon bg-danger elevation-1">  <i class="far fa-times-circle"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">AAC abonadas</span>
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
        <span class="info-box-icon elevation-1" style="background-color:#e65100;color:#FFF">  <i class="fas fa-exclamation-triangle"></i></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Notificações</span>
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
        <span class="info-box-icon elevation-1" style="background-color:#1b5e20;color:#FFF"> <i class="fas fa-upload"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Imports</span>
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
        <span class="info-box-icon elevation-1" style="background-color:#28689F;color:#FFF"> <i class="fas fa-book-open"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Cursos</span>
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
        <span class="info-box-icon elevation-1 " style="background-color:#28689F; color:#FFF"> <i class="fas fa-users"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Turmas</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Turmas -->



  <!-- Inicio CAS -->
  <!-- <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('busca-habilidades') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 " style="background-color:#28689F; color:#FFF"> <i class="fas fa-search"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Busca Habilidades</span>
        </div>
      </div>
    </a>
  </div> -->
  <!-- FIM CAS -->

  <!-- Inicio DOC -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ asset('arquivos/documentacao_sgd_2020.pdf' )}}" target="_blank">
      <div class="info-box">
        <span class="info-box-icon elevation-1 " style="background-color:#28689F; color:#FFF"> <i class="fas fa-book"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Documentação do sistema</span>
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
        <span class="info-box-icon elevation-1 " style="background-color:#28689F; color:#FFF"> <i class="fas fa-search"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Busca Habilidades</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Turmas -->
  @endcan

</div>
