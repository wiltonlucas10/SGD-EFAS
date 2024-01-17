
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
        <h1 class="center bg-dark" id="titulo" style="text-align:center; text-transform:uppercase">AAC
          @if(Carbon\Carbon::parse($aac->data_hora) > Carbon\Carbon::parse(now()))
          @if($aac->status->id == 2)
            Aguardando execução
          @else
            {{ $aac->status->titulo }}
          @endif
        @else
          {{ $aac->status->titulo }}
        @endif</h1>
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

@section('js')
    <script>
      $(document).ready(function(){

        $('.retirar-militar').on('click', function(){
          var matricula_id = $(this).attr('attr-id')

          Swal.fire({
            title: '<i class=\"fas fa-exclamation-triangle fa-3x\" style="color:#ffc107"></i>',
            html: "<h3>Atenção!</h3><br>O militar será removido da lista desta AAC e voltará a dever.",
            showCancelButton: true,
            confirmButtonColor: '#263238',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Remover da lista'
          }).then((result) => {
            if(result.value){
              $.post("{{ route('retirar-militar-aac') }}", {
                "_token": "{{ csrf_token() }}",
                'matricula_id' : matricula_id
              }).done(function(data){
                  location.reload();
              });
            }
          })

        });

        $('.abonar').on('click', function(){
          var matricula_id = $(this).attr('attr-id')
          Swal.fire({
            title: '<i class=\"fas fa-exclamation-triangle fa-3x\" style="color:#ffc107"></i>',
            html: "<h3>Atenção!</h3><br>O militar será removido da lista e a CFA será abonada",
            showCancelButton: true,
            confirmButtonColor: '#263238',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Abonar AAC'
          }).then((result) => {
            if(result.value){
              $.post("{{ route('retirar-abonar-aac', 0) }}", {
                "_token": "{{ csrf_token() }}",
                'matricula_id' : matricula_id
              }).done(function(data){
                  location.reload();
              });
            }
          })
        });

        $('#cancelarACC').on('click', function(){
          Swal.fire({
            title: 'Tem certeza?',
            text: "Os discentes cadastrados nesta AAC voltarão a dever uma ACC, além disso serão enviadas mensagens aos Discentes informando o cancelamento desta ACC!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#263238',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Sim, desejo cancelar AAC e enviar mensagens!',
            preConfirm: function(result) {
                return new Promise(function(resolve, reject) {
                    if (result) {
                        $.get("{{ route('cancelar-aac', [ 'id' => $aac->id ])}}")
                        .then(function(response){

                          Swal.fire(
                                'Concluido',
                                'ACC Cancelada e mensagens enviadas aos Discentes',
                                'success'
                              );
                              $('#table tr td').addClass('deleted');
                              $('#cancelarACC').hide();
                              $('#titulo').text('ACC Cancelada');
                        })
                        .catch(function(error){
                            Swal.fire(
                                'Concluido',
                                'ERRO:'+error.responseJSON.msg,
                                'error'
                              );
                            console.log(error);
                        })
                    }

                });
            },
            allowOutsideClick: () => !this.$swal.isLoading(),
          })
        });

      });
    </script>

@stop
