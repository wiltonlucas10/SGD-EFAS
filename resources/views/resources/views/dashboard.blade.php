
@extends('sgd-page')

@section('title', 'Dashboard')

@section('content2')

    @can('painel-administrativo')
      @include('elements.painel-administrativo')
    @endcan




    @can('dashboard-coordenador')
      <!-- Grafico sargentos -->
      <div class="col-12">
        <div class="card card-success">
          <div class="card-header">
            <h3 class="card-title">Hall de Sargentos com maiores lançamentos de CFAs - TOP 10</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
              </button>
              <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
            </div>
          </div>
          <div class="card-body">
            <div class="chart">
              <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
            </div>
          </div>
        </div>
      </div>
      <!-- FIM Gráfico sargentos-->

      <div class="row">
        <div class="col-md-6">
          @include('charts.pie-positivas')
        </div>
        <div class="col-md-6">
          @include('charts.pie-negativas')
        </div>
      </div>
      @include('charts.js')
    @endCan




    <!-- Grafico sargentos -->
    <div class="col-12">
      <div class="card card-success">
        <div class="card-header" >
          <h3 class="card-title">Fatos acadêmicos por turmas (Últimos 30 dias)</h3>

          <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i></button>
          </div>
        </div>
        <div class="card-body">
          <div class="chart">
            <canvas id="barChartTurmas" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
          </div>
        </div>
      </div>
    </div>
    <!-- FIM Gráfico sargentos-->

    <div class="row">
      <!-- Exibe link das turmas -->
      @if($user->militar != null)
        @foreach($user->militar->responsavel_pelotoes as $p)
          <div class="col-lg-3 col-6">
            <div style="margin:0 0px 25px 0px;padding-right:0px;padding-left:0px;box-shadow: 5px 5px 5px #777;">
              <a href="{{ route('turma', [$p->pelotao->id] ) }}">
                <div class="" style=";background-image:url('{{asset('/img/modelo-2.png') }}'); background-repeat: no-repeat;height: 150px; background-position: center;background-size: cover">

                  <span class="" style="position:absolute; margin-top:70px; margin-left:30%">
                    <h3 style="color:white; font-weight:bold;text-shadow: 5px 5px 5px #000;">{{ $p->pelotao->titulo }}<h3>
                  </span>
                </div>
              </a>
            </div>

            <!-- <div class="small-box bg-primary">
              <div class="inner">
                <h3>{{ $p->pelotao->titulo }}</h3>

              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="{{ route('turma', [$p->pelotao_id] ) }}" class="small-box-footer">Visualizar <i class="fas fa-arrow-circle-right"></i></a>
            </div> -->

          </div>
        @endforeach
      <!-- Fim link das turmas -->

      @if($user->militar->responsavel_pelotoes->count() < 28)
      <div class="col-lg-3 col-6">
        <div style="margin:0 0px 25px 0px;padding-right:0px;padding-left:0px;box-shadow: 5px 5px 5px #777;">
          <a href="{{ route('turmas') }}">
            <div class="" style=";background-image:url('{{asset('/img/modelo-3.png') }}'); background-repeat: no-repeat;height: 150px; background-position: center;background-size: cover">

              <span class="" style="position:absolute; margin-top:70px; margin-left:10%">
                <h3 style="color:white; font-weight:bold;text-shadow: 5px 5px 5px #000;">TODAS AS TURMAS<h3>
              </span>
            </div>
          </a>
        </div>
        <!-- small box -->
        <!-- <div class="small-box bg-secondary">
          <div class="inner">
            <h3>TODAS</h3>
          </div>
          <div class="icon">
            <i class="ion ion-bag"></i>
          </div>
          <a href="{{ route('turmas') }}" class="small-box-footer">Visualizar <i class="fas fa-arrow-circle-right"></i></a>
        </div> -->
      </div>
      @endif
    </div>
  @endif

@stop

@section('js')
    <script>
      $(document).ready(function(){
        carregaGraficoSargentos();
        carregaGraficoTurmas();

        function carregaGraficoSargentos() {
          @can('dashboard-coordenador')
          // <!-- Grafico sargentos -->
          $.get('{{ route("chart-monitores") }}').done(function(areaChartData){
            var barChartData = jQuery.extend(true, {}, areaChartData)
            var temp0 = areaChartData.datasets[0]
            var temp1 = areaChartData.datasets[1]
            barChartData.datasets[0] = temp1
            barChartData.datasets[1] = temp0



              var barChartCanvas = $('#barChart').get(0).getContext('2d')
              var barChartData = jQuery.extend(true, {}, areaChartData)
              var temp0 = areaChartData.datasets[0]
              var temp1 = areaChartData.datasets[1]
              barChartData.datasets[0] = temp1
              barChartData.datasets[1] = temp0

              var barChartOptions = {
                responsive              : true,
                maintainAspectRatio     : false,
                datasetFill             : false
              }

              var barChart = new Chart(barChartCanvas, {
                type: 'bar',
                data: barChartData,
                options: barChartOptions
              })
          });
          // <!-- FIM Grafico sargentos -->
          @endCan
        }

        function carregaGraficoTurmas() {
          var pels = [
            @if($user->militar != null)
              @foreach($user->militar->responsavel_pelotoes as $p)
                 {{ $p->pelotao_id }},
              @endforeach
            @endif
          ];
          console.log(pels);
          $.post('{{ route("chart-pelotoes-30d") }}', {
            "_token": "{{ csrf_token() }}",
            "pelotoes" : pels
          }).done(function(areaChartData){
            console.log(areaChartData);
            var barChartData = jQuery.extend(true, {}, areaChartData)
            var temp0 = areaChartData.datasets[0]
            var temp1 = areaChartData.datasets[1]
            barChartData.datasets[0] = temp1
            barChartData.datasets[1] = temp0



              var barChartCanvas = $('#barChartTurmas').get(0).getContext('2d')
              var barChartData = jQuery.extend(true, {}, areaChartData)
              var temp0 = areaChartData.datasets[0]
              var temp1 = areaChartData.datasets[1]
              barChartData.datasets[0] = temp1
              barChartData.datasets[1] = temp0

              var barChartOptions = {
                responsive              : true,
                maintainAspectRatio     : false,
                datasetFill             : false
              }

              var barChart = new Chart(barChartCanvas, {
                type: 'bar',
                data: barChartData,
                options: barChartOptions
              })
          });
        }

      })
    </script>
@stop
