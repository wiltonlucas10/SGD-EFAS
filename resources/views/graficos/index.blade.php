@extends('sgd-page')

@section('title', 'Gráficos ADM')

@section('content2')
    @can('dashboard-coordenador')
      <!-- Grafico sargentos -->
      <div style="text-align:end; margin-bottom: 1em; margin-right: 7px;">
        <a href="{{ route ('home') }}" ><button class="btn btn-primary">Voltar</button></a>  
      </div>

      <div class="col-12">
        <div class="card card-success">
          <div class="card-header">
            <h3 class="card-title">MAIORES LANÇAMENTOS DE CFAS - TOP 10</h3>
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
      @can('manutencao')
        <div class="col-md-6">
          @include('charts.pie-positivas')
        </div>
        @endCan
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
          <h3 class="card-title">FATOS ACADÊMICOS POR TURMAS (ÚLTIMOS 30 DIAS)</h3>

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
      });
    </script>
@stop
