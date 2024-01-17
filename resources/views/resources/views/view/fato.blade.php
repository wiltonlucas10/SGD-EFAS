
@extends('sgd-page')
@section('css')

    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    <style >
      .text{
        line-height: 40px;
      }
    </style>
@stop
@section('title', 'Dashboard')

@section('content_header')
  <div class="row">
    <div class="col-sm-12 col-md-10">
      <h1>Fato acadêmico</h1>
    </div>
    <div class="col-sm-12 col-md-2 ">
      <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
    </div>
  </div>
@stop

@section('content')
    <div class="card">

        <div class="card-header {{ $fato->tipo_fato_id == 1?'bg-success':($fato->tipo_fato_id == 2?'bg-danger':'bg-secondary ')}}"><strong>{{ $fato->tipo_fato->titulo }}</strong></div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 col-s-12 text"><strong>Data:</strong> {{ $fato->data_hora->format('d/m/Y H:i') }}</div>
              <div class="col-md-6 col-s-12 text"><strong>Tipo de Fato:</strong> <span>{{ $fato->tipo_fato->titulo }}</span></div>
            </div>
            <div class="row">
              <div class="col-md-6 col-s-12 text"><strong>Comunicado:</strong> {{ $fato->comunicado->nome_completo }}, {{ $fato->comunicado->pgrad->sigla }} </div>
              <div class="col-md-6 col-s-12 text"><strong>N° PM:</strong> {{ $fato->comunicado->user->nro_policia }} </div>
            </div>
            <div class="row">
              <div class="col-md-6 col-s-12 text"><strong>Comunicante:</strong> {{ $fato->comunicante->nome_completo }}, {{ $fato->comunicante->pgrad->sigla }} </div>
              <div class="col-md-6 col-s-12 text"><strong>N° PM:</strong> {{ $fato->comunicante->user->nro_policia }} </div>
            </div>
            <div class="row">
              <div class="col-md-12 col-s-12 text"><hr> </div>
              <div class="col-md-12 col-s-12 text"><strong>Descrição do Fato:</strong><br><textarea style="background-color:white" disabled class="col-12">{{ $fato->descricao }}</textarea></div>
            </div>

            @if($fato->observacoes)
            <div class="row">
              <div class="col-md-12 col-s-12 text"><hr> </div>
              <div class="col-md-12 col-s-12 text"><strong>Observações:</strong><br><textarea style="background-color:white" disabled class="col-12">{{ $fato->observacoes }}</textarea></div>
            </div>
            @endif

            <div class="row">
              <div class="col-md-12 col-s-12 text"><hr> </div>
              <div class="col-md-6 col-s-12 text"><strong>Status: </strong>{{ $fato->status->titulo }} @if($fato->status->id == 6 && $fato->matricula_aac != null) paga @endif</div>
              @if( $fato->testemunha != null)
                <div class="col-md-6 col-s-12 text">
                  <strong>Testemunha: </strong>{{ $fato->testemunha->user->nome }}, {{ $fato->testemunha->pgrad->sigla }}
                </div>
              @endif

              @if($fato->despachante != null)
              <div class="col-md-6 col-s-12 text"><strong>Despachante: </strong>{{ $fato->despachante->user->nome }}, {{ $fato->despachante->pgrad->sigla }}</div>
              <div class="col-md-6 col-s-12 text"><strong>Data despacho: </strong>{{ $fato->data_despacho->format('d/m/Y H:i') }}</div>
              @endif
              @if($fato->pergunta_comunicante != null)
                <div class="col-md-6 col-s-12 text"><strong>Pergunta comunicante: </strong>{{ $fato->pergunta_comunicante }}</div>
                <div class="col-md-6 col-s-12 text"><strong>Resposta ao comunicante: </strong>{{ $fato->resposta_comunicante }}</div>

              @endif

              @if($fato->pergunta_comunicado != null)
                <div class="col-md-6 col-s-12 text"><strong>Pergunta comunicado: </strong>{{ $fato->pergunta_comunicado }}</div>
                <div class="col-md-6 col-s-12 text"><strong>Resposta ao comunicado: </strong>{{ $fato->resposta_comunicado }}</div>
              @endif
            </div>


            @can('manager')
            <div class="row">
              <div class="col-md-12 col-s-12 text"><hr> </div>

              <div class="col-md-12 col-s-12 text"><strong>Histórico: </strong</div>
            </div>
            @endcan

          </div>

    </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
