@extends('adpe.adpe-page')

@section('css2')
  <style media="screen">
    table thead tr th{
      text-transform: uppercase;
    }
    table tbody tr td{
      text-align: left;
      height: 10px !important;
      padding: 0px !important;
    }
  </style>
@stop


@section('content')
@if($adpe->status == 'revisao')
  @include('adpe.revisao')
@endif
<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('adpe', $adpe->id) }}">Voltar</a>
  </div>
</div>
<br>
  <div class="row  justify-content-md-center">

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


    <div class="row  justify-content-md-center">

      <div class="col-md-12">
        <div class="card">
          <div class="card-body">
            <table class=" table">
              <thead>
                <tr>
                  <th>Campos Avaliados</th>
                  <th>Alfa</th>
                  <th>Bravo</th>
                  <!-- <th>Charlie</th> -->
                </tr>
              </thead>
              <tbody>
                @foreach($camposAvaliados as $ca)
                  <tr>
                    <td>{{ $ca->campo->titulo }}</td>
                    <td><a href="{{ route('adpe-cas-itens-avaliados', array( $adpe->id , 1, $camposAvaliadosAlfa->where('id', $ca->campo->id)->first()->id) ) }}">{{ $camposAvaliadosAlfa->where('id', $ca->campo->id)->first()->qtd }}</a></td>
                    <td><a href="{{ route('adpe-cas-itens-avaliados', array( $adpe->id , 2, $camposAvaliadosBravo->where('id', $ca->campo->id)->first()->id) ) }}">{{ $camposAvaliadosBravo->where('id', $ca->campo->id)->first()->qtd }}</a></td>
                    <!-- <td><a href="{{ route('adpe-cas-itens-avaliados', array( $adpe->id , 3, $camposAvaliadosCharlie->where('id', $ca->campo->id)->first()->id) ) }}">{{ $camposAvaliadosCharlie->where('id', $ca->campo->id)->first()->qtd }}</a></td> -->
                  </tr>
                @endforeach
              </tbody>
            </table>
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
