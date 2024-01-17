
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
        <h1 class="center bg-dark" style="text-align:center; text-transform:uppercase">Reavalição da escala - AAC</h1>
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
        </div>
          <table class="col-12">
            <thead>
              <tr>
                <th colspan="8" class="headerData" style="text-transform:capitalize"> {{ $aac->data_hora->formatLocalized('%d %B %Y - %A')}}</th>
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
                  <tr>
                    <td>{{ $count++ }}</td>
                    <td>{{ $aac->data_hora->format('H\Hi') }}</td>
                    <td>AAC - EFSD </input></td>
                    <td>{{ str_replace('TURMA', '',$m->pelotao->titulo) }}</td>
                    <td>{{ $m->user->nro_policia }}</td>
                    <td>{{ $m->pgrad->sigla }} PM</td>
                    <td>{!! \App\Util::negritoFuncional($m->nome_completo,$m->user->nome ) !!}</td>
                    <td>@if($m->fato_id != null) <a href="{{ route('view-fato', $m->fato_id) }}"> {{ $m->fato_id }} </a> @endif</td>
                    <td style="background-color:white">
                      <a href="#" attr-id="{{ $m->matricula_id }}" class="btn btn-default btn-sm xerife
                        @if($m->funcao_pm == 'xerife') bg-danger @endif
                        ">Xerife</a>
                      <!-- <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a> -->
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
          <div class="col-12">
            <a href="{{ route('abrir-aac', [ 'id' => $aac->id ])}}" class="btn btn-primary">Editar AAC</a>
            <a href="javascript:void(0)" class="btn btn-success" id="fecharACC">Fechar AAC</a>
          </div>
      </div>
    </div>
@stop

@section('js')
    <script>
      $(document).ready(function(){
        $('#fecharACC').on('click', function(){
          Swal.fire({
            title: 'Tem certeza?',
            text: "Serão enviadas mensagens aos Discentes Cadastrados nesta ACC!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#263238',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Sim, desejo fechar AAC e enviar mensagens!'
          }).then((result) => {
            if (result.value) {
              Swal.fire(
                'Concluido',
                'As mensagens foram enviadas aos Discentes',
                'success'
              )
              window.location.href = "{{ route('fechar-aac', [ 'id' => $aac->id ])}}";
            }
          })

        });

        $('.xerife').on('click', function(){
          var matricula_id = $(this).attr('attr-id')
          var link = $(this);
          $.post("{{ route('funcao-aac') }}", {
            "_token": "{{ csrf_token() }}",
            'matricula_id' : matricula_id,
            'funcao_pm': 'xerife'}).done(function(data){
              console.log(data);
              $('.xerife').removeClass('bg-danger');
              link.addClass('bg-danger');
          });
        });

      });
    </script>

@stop
