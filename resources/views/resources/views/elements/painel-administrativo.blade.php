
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

  <!-- fim row -->
</div>
