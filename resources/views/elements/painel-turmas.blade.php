


<div class="row">
  <!-- Inicio Militares -->
  <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1 box-icones">  <i class="fas fa-users"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">MILITARES</span>
          <span class="info-box-number">
            {{ $militares->count() }}
            <small>cadastrados</small>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    <!-- /.info-box -->
  </div>
  <!-- FIM Militares -->

  <!-- Inicio Positivas -->
  <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box">
        <span class="info-box-icon bg-success elevation-1 box-icones">  <i class="fas fa-thumbs-up"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">POSITIVAS</span>
          <span class="info-box-number">
            <?php
              $positivas = 0;
              foreach ($militares as $m) {
                $positivas += $m->countPositivos();
              }
              echo $positivas;
             ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    <!-- /.info-box -->
  </div>
  <!-- FIM Roles -->

  <!-- Inicio Negativas -->
  <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box">
        <span class="info-box-icon bg-danger elevation-1 box-icones">  <i class="fas fa-thumbs-down"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">NEGATIVAS</span>
          <span class="info-box-number">
            <?php
              $negativas = 0;
              foreach ($militares as $m) {
                $negativas += $m->countNegativos();
              }
              echo $negativas;
             ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    <!-- /.info-box -->
  </div>
  <!-- FIM Permissions -->

  @can('super-user')
  <!-- Inicio Negativas -->
  <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box">
        <span class="info-box-icon bg-secondary elevation-1 box-icones">  <i class="fas fa-list"></i></span>

        <div class="info-box-content">
          <span class="info-box-text">SCORE</span>
          <span class="info-box-number">
            <?php
              echo ($positivas) - ($negativas *2);
             ?>
          </span>
        </div>
        <!-- /.info-box-content -->
      </div>
    <!-- /.info-box -->
  </div>
  <!-- FIM Permissions -->
  @endcan

  <!-- fim row -->
</div>
