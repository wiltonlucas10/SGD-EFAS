@extends('sgd-page')
@section('css2')
    <style media="screen">
      .card-body .row{

      }
      table{
        background-color: #FFF;
        border-color: #FFF;
        border-bottom-width: medium;
      }
      table tbody tr td{
        font-family: Arial, Helvetica, sans-serif;
        border: 4px solid;
        background-color: #FFF;
        border-color: #FFF;
        color: #AAAAAA;
        text-align:center;
        font-size: 12px;
      }
      table thead tr th{
        border: 4px solid #FFF;
        background-color: #555555;
        color: white;
        padding-top: 3px;
        text-align: center;
        text-transform: uppercase;
      }
      .headerData{
        background-color: #555555;
        color: white;
        padding-top: 3px;
        text-align: center;
        text-transform: lowercase;
      }
    </style>
@stop
@section('title', 'Dashboard')

@section('content_header')
    <div class="row">
      <div class="col-12">
        <h1 class="center bg-dark" id="titulo" style="text-align:center; text-transform:uppercase">AAC cancelada</h1>
      </div>
    </div>
@stop

@section('content')

    <div class="card">
      <div class="card-body">

        <div class="row">
          <div class="col-11" style="text-align:center; text-decoration:underline">
              <strong style="font-family: Arial, Helvetica, sans-serif;">ESCALA AAC - CANCELADA</strong>
          </div>



        </div>
          <table class="col-12" id="table">
            <thead>
              <tr>
                <th colspan="8" class="headerData" style="text-transform:capitalize"> {{ $aac->data_hora->format('d/m/Y')}} {{ $aac->data_hora->formatLocalized('- %A')}}</th>
                <th  style="background-color:white"></th>
              </tr>
              <tr>
                <th>ord</th>
                <th>chamada</th>
                <th>funçao</th>
                <th>T.</th>
                <th>n° PM</th>
                <th>Grad.</th>
                <th>Discente</th>
                <th>Corpo de Alunos</th>
                <th style="background-color:white"></th>
              </tr>
            </thead>
            <tbody>
                @forelse($militaresEscalados as $m)
                  <tr>
                    <td>{{ $count++ }}</td>
                    <td>{{ $aac->data_hora->format('H\Hi') }}</td>
                    <td>AAC - EFAS </input></td>
                    <td>{{ str_replace('PELOTÃO', '',$m->pelotao->titulo) }}</td>
                    <td>{{ $m->user->nro_policia }}</td>
                    <td>{{ $m->pgrad->sigla }} PM</td>
                    <td>{{ $m->nome_completo }}</td>
                    <td></td>
                    <td style="background-color:white">
                    </td>
                  </tr>
                @empty
                <tr>
                  <td colspan="9">Todos os militares foram removidos ao cancelar esta ACAc</td>
                  </td>
                </tr>
                @endforelse
            </tbody>
          </table>
      </div>
    </div>
@stop

@section('js')
    <script>
      $(document).ready(function(){

        // $('#cancelarACC').on('click', function(){
        //
        // });


      });
    </script>

@stop
