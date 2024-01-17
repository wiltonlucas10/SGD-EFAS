@extends('sgd-page')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <style media="screen">
       .card-body, .col-sm-12{
        padding: 15px;
      }
    </style>
@stop

@section('content')
<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('viagens') }}">Voltar</a>
  </div>
</div>


<div class="card">
  <div class="card-header bg-warning">
    <span class="card-title"><strong>Dados da Viagem</strong></span>
    <a data-toggle="tooltip" data-placement="top" title="Gerar PDF" href="{{ route( 'pdf-viagem', $v->id )}}" target="_blank" class="btn btn-default btn-sm float-right"><i class="fas fa-file-pdf text-danger"></i></a>

  </div>
  <div class="card-body">

    <div class="row">
      <div class="col-sm-12 col-md-6">
        <strong>Solicitante:</strong> N° PM {{ $v->militar->user->nro_policia }}, {{ $v->militar->pgrad->sigla }} {!! \App\Util::negritoFuncional($v->militar->nome_completo, $v->militar->user->nome) !!}
      </div>
      <div class="col-sm-12 col-md-6">
        <strong>Data solicitação:</strong> {{ $v->created_at->format(' d/m/Y H:i')}}
      </div>
      <div class="col-sm-12 col-md-6">
        <strong>Destino: </strong>{{ $v->destino }}
      </div>
      <div class="col-sm-12 col-md-6">
        <strong>Status: </strong>
        @switch($v->status->id)
          @case(1)
          <!-- Solicitada -->
            <i  data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}">{{ $v->status->titulo }}</i>
          @break
          @case(2)
          <!-- Autorizada -->
            <i class=" text-success " data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}">{{ $v->status->titulo }}</i>
          @break
          @case(3)
          <!-- No destino -->
            <i class="" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}"> {{ $v->status->titulo }}</i>
          @break
          @case(4)
          <!-- Na APM -->
            <i class="text-success" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}">{{ $v->status->titulo }}</i>
          @break
          @case(9)
          <!-- Não Autorizada -->
            <i class="text-danger" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}">{{ $v->status->titulo }}</i>
          @break

          @default
          <!-- Não Autorizada -->
            <i class="text-dark" data-toggle="tooltip" data-placement="top" title="{{ $v->status->descricao }}">{{ $v->status->titulo }}</i>
          @break
        @endswitch
      </div>
      <div class="col-sm-12 col-md-6">
        <strong>Data Saida:</strong> {{ $v->data_ida->format('d/m/Y') }}
      </div>
      <div class="col-sm-12 col-md-6">
        <strong>Data Retorno:</strong> {{ $v->data_volta->format('d/m/Y') }}
      </div>
      @if($v->despachante != null)
      <div class="col-sm-12 col-md-6">
        <strong>Despachante:</strong>  {{ $v->despachante->pgrad->sigla }} {!! \App\Util::negritoFuncional($v->despachante->nome_completo, $v->despachante->user->nome) !!}
      </div>
      <div class="col-sm-12 col-md-6">
        <strong>Data despacho:</strong> {{ $v->data_despacho->format('d/m/Y H:i') }}
      </div>
      @endif

      @if( $v->status_viagem_id == 2 || $v->status_viagem_id == 3 || $v->status_viagem_id == 4 )
      <div class="col-sm-12">
        <table class="table table-hover">
          <thead>
            <tr>
              <th></th>
              <th>Destino</th>
              <th>Retorno</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th>Data Chegada:</th>
              <td>{!! $v->data_destino != null?$v->data_destino->format('d/m/Y')." ".$v->hora_destino:'<a href="'.route('destino-viagem', $v->id).'" class="btn btn-primary">Informar destino</a>' !!}</td>
              <td>{!! $v->data_retorno_apm != null?$v->data_retorno_apm->format('d/m/Y')." ".$v->hora_retorno_apm:'<a href="'.route('retorno-viagem', $v->id).'" class="btn btn-primary '.($v->data_destino == null?'disabled':'').'">Informar Retorno</a>' !!}</td>
            </tr>
            <tr>
              <th>Militar Ciente:</th>
              <td>@if($v->data_destino != null)N° PM {{ $v->nro_militar_destino }}, {{ $v->nome_militar_destino }} @endif</td>
              <td>@if($v->data_retorno_apm != null)N° PM {{ $v->nro_militar_apm }}, {{ $v->nome_militar_apm }} @endif</td>
            </tr>
          </tbody>
        </table>
      </div>
      @endif
    </div>


  </div>
</div>
@endsection

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {

        $('[data-toggle="tooltip"]').tooltip();
    });
    </script>
@stop
