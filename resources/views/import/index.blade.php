@extends('sgd-page')

@section('content')
  <div class="card" style="background-color:#CCC">
    <div class="card-header" style="background-color:#1b5e20;color:#FFF">
      <div class="card-title">
        Importação de dados
      </div>
    </div>
    <div class="card-body">

      <div class="row">
        <!-- Inicio Turmas -->
        <!-- <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon elevation-1" style="background-color:#1b5e20;color:#FFF"> <i class="fas fa-file-csv"></i></span>

              <div class="info-box-content">
                <strong><span class="info-box-text">Completa</span></strong>
                <small><a href="#"> Baixar Modelo .CSV</a></small><br>
                <small><a href="#"> Importar Dados</a></small>
              </div>
            </div>
        </div> -->
        <!-- FIM Turmas -->

        <!-- Inicio Turmas -->
        <!-- <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon elevation-1" style="background-color:#1b5e20;color:#FFF"> <i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <strong><span class="info-box-text">Turmas / Pelotões</span></strong>
                <small><a href="#"> Baixar Modelo .CSV</a></small><br>
                <small><a href="#"> Importar Dados</a></small>
              </div>
            </div>
        </div> -->
        <!-- FIM Turmas -->

        <!-- Inicio Militares -->
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon elevation-1" style="background-color:#1b5e20;color:#FFF"> <i class="fas fa-user-friends"></i></span>

              <div class="info-box-content">
                <strong><span class="info-box-text">Militares</span></strong>
                <!-- <small><a href="{{ asset(Storage::disk('local')->url('public/import-modelo-militares.csv')) }}"> Baixar Modelo .CSV</a></small><br> -->
                <small><a href="{{ asset('arquivos/import-modelo-militares.csv') }}"> Baixar Modelo .CSV</a></small><br>

                <small><a href="{{ route('import-militares') }}"> Importar Dados</a></small>
              </div>
              <!-- /.info-box-content -->
            </div>
          <!-- /.info-box -->
        </div>
        <!-- FIM Turmas -->


      </div>

    </div>
  </div>
@stop
