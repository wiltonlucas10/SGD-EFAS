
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
        background-color: #CCCCCC;
        border-color: #FFF;
        text-align:center;
        font-size: 12px;
      }
      .deleted{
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
        <h1 class="center bg-dark" id="titulo" style="text-align:center; text-transform:uppercase">Ata</h1>
      </div>
    </div>
@stop

@section('content')

    <div class="card">
      <div class="card-body">

        <div class="row">
          <div class="col-11" style="text-align:center; text-decoration:underline">
              <strong style="font-family: Arial, Helvetica, sans-serif;">ESCALA AAC - {{ $militaresEscalados[0]->pelotao->curso->titulo }}</strong>
          </div>


          @if(Carbon\Carbon::parse($aac->data_hora) > Carbon\Carbon::parse(now()))
          <div class="alert alert-danger col-12">
            <ul>
                <li>Você tem até as {{ $aac->data_hora->format('H') }} horas e {{ $aac->data_hora->format('i') }} minutos para cancelar esta ACC &nbsp;&nbsp;
                  <a href="javascript:void(0)" class="btn btn-default " style="color:#000; margin: 0 auto;" id="cancelarACC">Cancelar AAC</a>
                </li>
            </ul>
          </div>
          @endif
          @can('super-user')
            <a href="javascript:void(0)" class="btn btn-default float-right" style="color:#000" id="cancelarACC">Cancelar AAC</a>
          @endcan


          <div class="col-12">
            <a href="{{ route('pdf-aac', [$aac->id])}}" target="_blank" style="margin-left:10px;margin-right:15px" class="btn btn-default float-right" id="gerarPDF"><i class="fas fa-file-pdf" class="color:red"></i></a>


            <br>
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
                <th>CFA</th>
                <th style="background-color:white"></th>
              </tr>
            </thead>
            <tbody>
                @forelse($militaresEscalados as $m)
                  <tr >
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $count++ }}</td>
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $aac->data_hora->format('H\Hi') }}</td>
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">AAC - EFSD @if($m->funcao_pm == 'xerife')- XERIFE @endif</input></td>
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ str_replace('TURMA', '',$m->pelotao->titulo) }}</td>
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $m->user->nro_policia }}</td>
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $m->pgrad->sigla }} PM</td>
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">{{ $m->nome_completo }}</td>
                    <td class="@if($m->funcao_pm == 'xerife')bg-danger @endif">@if($m->fato_id != null) <a href="{{ route('view-fato', $m->fato_id) }}"> {{ $m->fato_id }} </a> @endif</td>
                    <td style="background-color:white">
                      @can('super-user')
                        <a href="javascript:void(0)" attr-id="{{ $m->matricula_id }}" class="btn btn-default btn-sm bg-danger retirar-militar">Remover da Lista</a>
                        <a href="javascript:void(0)" attr-id="{{ $m->matricula_id }}" class="btn btn-default btn-sm bg-primary abonar">Abonar</a>
                      @endcan
                    </td>
                  </tr>
                @empty
                <tr>
                  <td colspan="9">Nenhum militar cadastrado para esta ACC.</td>
                  </td>
                </tr>
                @endforelse
            </tbody>
          </table>
      </div>
    </div>
@stop
