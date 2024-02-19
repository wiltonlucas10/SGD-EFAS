
<div class="container-fluid">
  <div class="row mb-2">
    <div class="col-sm-6">
      <h1 class="m-0 text-dark">Painel de administração</h1>
    </div><!-- /.col -->
    <div class="col-sm-6">

    </div><!-- /.col -->
  </div><!-- /.row -->
</div>

<div class="row">


  <!-- Inicio Notificações -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('adpe-campos') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 box-icones" style="background-color:#1b5e20;color:#FFF">  <i class="fas fa-list"></i></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Itens Avaliados</span>
          <span class="info-box-number">
            {{ \App\AdpeCampo::count() }}
            <small>cadastrados</small>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Notificações -->

  <!-- Inicio Parametros -->
  <div class="col-12 col-sm-6 col-md-3">
    <a href="{{ route('adpe-settings') }}">
      <div class="info-box">
        <span class="info-box-icon elevation-1 box-icones" style="background-color:#616161 ;color:#FFF">  <i class="fas fa-cog"></i></i></span>

        <div class="info-box-content">
          <span class="info-box-text">Configurações</span>
        </div>
        <!-- /.info-box-content -->
      </div>
    </a>
    <!-- /.info-box -->
  </div>
  <!-- FIM Notificações -->

</div>
