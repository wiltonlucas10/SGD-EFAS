@extends('sgd-page')

@section('content_header')
    <h1>{{ $adpe->titulo}}</h1>
    <div class="row">
      <div class="col-sm-12 col-md-10">
      </div>
      <div class="col-sm-12 col-md-2 ">
        <a class="btn btn-primary float-right" href="{{ route('adpes') }}">Voltar</a>
      </div>
    </div>
@stop
@section('content')

    <div class="row">

      <div class="col-md-9">

        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              @include('charts.itens-avaliados')
            </div>
          </div>
        </div>

        <div class="col-md-12">
          <div class="card d-none">
            <div class="card-body">
              @include('charts.grupos-itens-avaliados')
            </div>
          </div>
        </div>

      </div>
      <div class="col-md-3">
        <div class="col-md-12">
          <div class="small-box bg-success">
              <div class="inner">
                <h3>911<sup style="font-size: 20px"></sup></h3>

                <p>Discentes avaliados</p>
              </div>
              <div class="icon">
                <i class="fas fa-user-friends"></i>
              </div>
              <a href="{{ route('adpe-discentes', $adpe->id) }}" class="small-box-footer">Mais informações <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

          <div class="col-md-12">
            <div class="small-box bg-primary">
                <div class="inner">
                  <h3>28<sup style="font-size: 20px"></sup></h3>

                  <p>Turmas</p>
                </div>
                <div class="icon">
                  <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('adpe-turmas', $adpe->id) }}" class="small-box-footer">Mais informações <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

            <div class="col-md-12">
              <div class="small-box bg-secondary">
                  <div class="inner">
                    <h3>2<sup style="font-size: 20px"></sup></h3>

                    <p>Corpo de Alunos</p>
                  </div>
                  <div class="icon">
                    <i class="fas fa-flag"></i>
                  </div>
                  <a href="{{ route('adpe-cas', $adpe->id ) }}" class="small-box-footer">Mais informações <i class="fas fa-arrow-circle-right"></i></a>
              </div>
            </div>
      </div>


    </div>
@stop

@section('js')
  <script type="text/javascript">
    @include('charts.itens-avaliados-js')
    @include('charts.grupos-itens-avaliados-js')
  </script>
@stop
