
<div class="container-fluid">
  <div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0 text-dark">Painel do controlador SGD</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">

    </div><!-- /.col -->
  </div><!-- /.row -->
</div>

<div class="row">
  @can('militar-manager')
  <!-- Inicio Militares -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('militars') }}">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones">  <i class="fas fa-users"></i></span>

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

  @can('roles-manager')
  <!-- Inicio Roles -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('roles') }}">
      <div class="info-box">
        <span class="info-box-icon bg-warning elevation-1 box-icones">  <i class="fas fa-toolbox"></i></span>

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
  @endcan

  @can('cfa-manager')
  <!-- Inicio Permissions -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('fatos') }}">
      <div class="info-box">
        <span class="info-box-icon bg-danger elevation-1 box-icones">  <i class="fas fa-exclamation"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">CFAs</span>
          <span class="info-box-number">
            {{ \App\Fato::count() }}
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

  @can('permission-manager')
  <!-- Inicio Permissions -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('permissions') }}">
      <div class="info-box">
        <span class="info-box-icon bg-info elevation-1 box-icones">  <i class="fas fa-key"></i></span>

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

  @can('aac-manager')
  <!-- Inicio Permissions -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('lista-abonadas-aac') }}">
      <div class="info-box">
        <span class="info-box-icon bg-danger elevation-1 box-icones">  <i class="far fa-times-circle"></i></span>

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

  @can('notification-manager')
  <!-- Inicio Notificações -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('notifications') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 box-icones" style="background-color:#e65100;color:#FFF">  <i class="fas fa-exclamation-triangle"></i></i></span>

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

  @can('import-dados')
  <!-- Inicio Imports -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('imports') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 box-icones" style="background-color:#1b5e20;color:#FFF"> <i class="fas fa-upload"></i></span>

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


  @can('curso-manager')
  <!-- Inicio Cursos -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('cursos') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 box-icones" style="background-color:#28689F;color:#FFF"> <i class="fas fa-book-open"></i></span>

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

  @can('turma-manager')
  <!-- Inicio Turmas -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('admin-turmas') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 box-icones" style="background-color:#28689F; color:#FFF"> <i class="fas fa-users"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">PELOTÕES</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Turmas -->
  @endcan

  @can('busca-habilidades')
  <!-- Inicio Turmas -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('busca-habilidades') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 box-icones" style="background-color:#28689F; color:#FFF"> <i class="fas fa-search"></i></span>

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
