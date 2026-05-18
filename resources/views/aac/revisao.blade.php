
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
      /* Modifica a ordem dos botões */
      .swal2-actions {
          display: flex;
          justify-content: center; /* Centraliza os botões */
      }

      /* Altera a ordem dos botões, com o 'Cancelar' à esquerda, 'Negar' no meio e 'Confirmar' à direita */
      .swal2-actions .swal2-cancel {
          order: 3; /* Cancelar à esquerda */
      }

      .swal2-actions .swal2-deny {
          order: 2; /* Negar no meio */
      }

      .swal2-actions .swal2-confirm {
          order: 1; /* Confirmar à direita */
      }

      /* Caso queira adicionar algum espaçamento entre os botões, use: */
      .swal2-actions button {
          margin: 0 10px; /* Adiciona margem entre os botões */
      }

    </style>
@stop
@section('title', 'Dashboard')

@section('content_header')
    <div class="row">
      <div class="col-12">
        <h1 
          class="center bg-dark" 
          style="
            text-align:center; 
            text-transform:uppercase
          "
        >
          Reavalição da escala - ACAc
        </h1>
      </div>
    </div>
@stop

@section('content')
  <div class="card">
    <div class="card-body">
      <div class="row">
        <div 
          class="col-11" 
          style="
            text-align:center; 
            text-decoration:underline
          "
        >
          <strong 
            style="
              font-family: Arial, Helvetica, sans-serif;
            "
          >
            ESCALA ACAc - {{ $militaresEscalados[0]->pelotao->curso->titulo }}
          </strong>
        </div>
      </div>
      <table class="col-12">
        <thead>
          <tr>
            <th
              class="headerData" 
              colspan="8" 
              style="text-transform:capitalize"
            > 
              {{ $aac->data_hora->formatLocalized('%d %B %Y - %A')}}
            </th>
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
                <td>ACAc - EFAS</td>
                <td>
                  {{ str_replace('PELOTÃO', '',$m->pelotao->titulo) }}
                </td>
                <td>{{ $m->user->nro_policia }}</td>
                <td>{{ $m->pgrad->sigla }} PM</td>
                <td>
                  {!! \App\Util::negritoFuncional($m->nome_completo,$m->user->nome ) !!}
                </td>
                <td>
                  @if($m->fato_id != null) 
                    <a href="{{ route('view-fato', $m->fato_id) }}"> 
                      {{ $m->fato_id }} 
                    </a> 
                  @endif
                </td>
                <td style="background-color:white">
                  <a 
                    href="#" 
                    attr-id="{{ $m->matricula_id }}" 
                    class="
                      btn 
                      btn-default 
                      btn-sm 
                      xerife
                      @if($m->funcao_pm == 'xerife') 
                        bg-danger 
                      @endif
                    "
                  >
                    Xerife
                  </a>
                  <!-- <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a> -->
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="9">Nenhum militar cadastrado para esta ACAc.</td>
                </td>
              </tr>
            @endforelse
        </tbody>
      </table>
      <div class="col-12">
        <a 
          href="
            {{ route('abrir-aac', [ 'id' => $aac->id ])}}
          " 
          class="btn btn-primary"
        >
          Editar ACAc
        </a>
        <a 
          href="javascript:void(0)" 
          class="btn btn-success" 
          id="fecharACC"
        >
          Fechar ACAc
        </a>
      </div>
    </div>
  </div>
@stop

@section('js')
    <script>
      $(document).ready(function(){
        $('#fecharACC').on('click', function(){
          let envioMensagens = false;
          
          Swal.fire({
            title: 'Lista de ACAc gerada!',
            // text: "Serão enviadas mensagens aos Discentes Cadastrados nesta ACAc!",
            text: "Gostaria de notificar os discentes?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#14A44D',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar Operação',
            confirmButtonText: 'Sim',
            showDenyButton: true,  
            denyButtonText: 'Não',
            denyButtonColor: '#3B71CA'
          }).then((result) => {
            if (result.isConfirmed) {
              // O usuário clicou em "Confirmar"
              envioMensagens = true; // O usuário optou por enviar mensagens
              Swal.fire({
                title: 'Concluído',
                text: 'As mensagens foram enviadas aos Discentes',
                icon: 'success',
                showConfirmButton: true,  // Exibe o botão de "Ok" para o usuário fechar o alerta
                confirmButtonText: 'Ok',
                timer: 3000, // Desabilita o fechamento automático
                didClose: () => {
                // Redireciona após o fechamento do alerta
                  window.location.href = "{{ route('fechar-aac', [ 'id' => $aac->id, 'envio' => 1]) }}"; 
                } 
              });
            } else if (result.isDenied) {
              // O usuário clicou em "Negar"
              envioMensagens = false; // O usuário optou por não enviar mensagens
              Swal.fire({
                title: 'Concluído',
                text: 'A AAC foi gerada sem enviar mensagens aos Discentes',
                icon: 'info',
                showConfirmButton: true,  // Exibe o botão de "Ok" para o usuário fechar o alerta
                confirmButtonText: 'Ok',
                timer: 3000, // Desabilita o fechamento automático
                didClose: () => {
                  window.location.href = "{{ route('fechar-aac', [ 'id' => $aac->id, 'envio' => 0 ]) }}"; 
                } 
              });
               // Envia para a rota com envio=0
            } else {
              // O usuário clicou em "Cancelar" (Não fez nada)
              Swal.fire(
                  'Cancelado',
                  'A operação foi cancelada',
                  'error'
              );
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
