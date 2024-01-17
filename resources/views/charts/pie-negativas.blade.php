<div class="card card-danger">
  <div class="card-header">
    <h3 class="card-title">Fatos Negativos por CA</h3>

    <div class="card-tools">
      <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
      </button>
      <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
    </div>
  </div>
  <div class="card-body"><div class="chartjs-size-monitor"><div class="chartjs-size-monitor-expand"><div class=""></div></div><div class="chartjs-size-monitor-shrink"><div class=""></div></div></div>
    <canvas id="chart-pie-negativas-cas" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%; display: block; width: 533px;" width="533" height="250" class="chartjs-render-monitor"></canvas>
    <span>TOTAL: {{ \App\Fato::join('militars', 'militars.id', '=', 'fatos.comunicado_id')->where('militars.curso_id', is_null($user->militar)?'%':$user->militar->curso_id)->where('tipo_fato_id', 2)->where('status_fato_id','<>', 3)->where('status_fato_id', '<>', 1)->count() }}</span>

  </div>
  <!-- /.card-body -->
</div>
