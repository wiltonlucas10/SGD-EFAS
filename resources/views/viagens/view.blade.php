@extends('sgd-page')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_custom.css') }}">
    {{-- <style media="screen">
       .card-body, .col-sm-12{
        padding: 15px;
      }
    </style> --}}
  <style>
    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0; }
    }

    .blink-icon {
      animation: blink 2s infinite;
      /* border: 2px solid white;  */
      border-radius: 50%;
      padding: 6px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 30px;
      height: 30px;
    }
  </style>
@stop

@section('content')

<div class="row d-flex justify-content-center">
  <div class="card w-75">
    <div class="card-header bg-primary">
      <div class="d-flex justify-content-between align-items-center">
        <h3 
          class="text-center font-weight-bold text-uppercase m-0 flex-grow-1"
          style="padding-left: 9%"
        >
          dados da viagem
        </h3>

        <div class="d-flex align-items-center">
          <form
            class="form mr-2"
            action="{{ route('pdf-relatorio-positivas') }}"
            method="post"
          >
            @csrf
            <a
              type="submit"
              data-toggle="tooltip"
              data-placement="top"
              title="Gerar PDF"
              class="btn btn-default"
              href="{{ route( 'pdf-viagem', $v->id )}}" 
            >
              <i class="fas fa-file-pdf fa-lg text-danger"></i>
            </a>
          </form>
        </div>
      </div>
    </div>
    <div class="card-body">

      <div class="row">
        
        <div class="col-sm-12 col-md-6">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span 
                class="input-group-text font-weight-bold" 
                id="inputGroup-sizing-default"
              >
                Solicitante
              </span>
            </div>

            <div 
              class="form-control bg-white" 
              style="
                white-space: nowrap; 
                overflow-x: auto; 
                overflow-y: hidden; 
                min-height: 38px; 
                width: 1%; 
                flex: 1 1 auto;
              "
            >
              {!! \App\Util::negritoFuncional(
                  $v->militar->user->nro_policia . ', ' . 
                  $v->militar->pgrad->sigla . ' ' . 
                  $v->militar->nome_completo,
                  $v->militar->user->nome
              ) !!}
            </div>

          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span 
                class="input-group-text font-weight-bold" 
                id="inputGroup-sizing-default"
              >
                Data Solicitação
              </span>
            </div>
            <div class="form-control bg-white" readonly>
              {{ $v->created_at->format(' d/m/Y H:i')}}
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span 
                class="input-group-text font-weight-bold" 
                id="inputGroup-sizing-default"
              >
                Destino
              </span>
            </div>
            <div 
              class="form-control bg-white" 
              style="
                white-space: nowrap; 
                overflow-x: auto; 
                overflow-y: hidden; 
                min-height: 38px; 
                width: 1%; 
                flex: 1 1 auto;
              "
            >
              {{ $v->destino }}
            </div>
          </div>

        </div>

        <div class="col-sm-12 col-md-6">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span 
                class="input-group-text font-weight-bold" 
                id="inputGroup-sizing-default"
              >
                Status
              </span>
            </div>
            <div class="form-control bg-white" readonly>
              {{ $v->status->titulo }}
            </div>
          </div>
        </div>

        <div class="col-sm-12 col-md-6">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span 
                class="input-group-text font-weight-bold" 
                id="inputGroup-sizing-default"
              >
                Data Saída
              </span>
            </div>
            <div class="form-control bg-white" readonly>
              {{ $v->data_ida->format('d/m/Y') }}
            </div>
          </div>
        </div>

        
        <div class="col-sm-12 col-md-6">
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span 
                class="input-group-text font-weight-bold" 
                id="inputGroup-sizing-default"
              >
                Data Retorno
              </span>
            </div>
            <div class="form-control bg-white" readonly>
              {{ $v->data_volta->format('d/m/Y') }}
            </div>
          </div>
        </div>

        @if($v->despachante != null)
          <div class="col-sm-12 col-md-6">
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span 
                  class="input-group-text font-weight-bold" 
                  id="inputGroup-sizing-default"
                >
                  Despachante
                </span>
              </div>

              <div class="form-control bg-white" readonly>
                {{ $v->despachante->pgrad->sigla }} 
                {!! 
                  \App\Util::negritoFuncional(
                    $v->despachante->nome_completo, $v->despachante->user->nome
                  ) 
                !!}
              </div>
            </div>
          </div>


          <div class="col-sm-12 col-md-6">
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span 
                  class="input-group-text font-weight-bold" 
                  id="inputGroup-sizing-default"
                >
                  Data Despacho
                </span>
              </div>
              <div class="form-control bg-white" readonly>
                {{ $v->data_despacho->format('d/m/Y H:i') }}
              </div>
            </div>
          </div>


        @endif
        
        <div class="col-12 d-flex justify-content-center my-3">
          <span class="text-uppercase bg-warning p-2 rounded-pill">
            <strong>
              <i 
                class="fa fa-exclamation-triangle mr-2 blink-icon" 
                aria-hidden="true"
              ></i>
              A autorização não isenta o militar de conferir as escalas publicadas!
              <i 
                class="fa fa-exclamation-triangle ml-2 blink-icon" 
                aria-hidden="true"
              ></i>
            </strong>
          </span>
        </div>
        
        {{-- Pensar em adaptar uma forma do código abaixo servir para EFSD e EFAS --}}
        {{-- @if( 
          $v->status_viagem_id == 2 || 
          $v->status_viagem_id == 3 || 
          $v->status_viagem_id == 4 
        )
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
                  <td>
                    {!! 
                      $v->data_destino != null 
                        ? $v->data_destino->format('d/m/Y') . " " . $v->hora_destino
                        : '<a href="'. route('destino-viagem', $v->id) . 
                          '" class="btn btn-primary">Informar destino</a>' 
                    !!}
                  </td>
                  <td>
                    {!! 
                      $v->data_retorno_apm != null
                        ? $v->data_retorno_apm->format('d/m/Y') . 
                          " " . $v->hora_retorno_apm
                        : '<a href="'.route('retorno-viagem', $v->id) . 
                          '" class="btn btn-primary '. 
                          ($v->data_destino == null ? 'disabled' : '') .
                          '">Informar Retorno</a>' 
                    !!}
                  </td>
                </tr>
                <tr>
                  <th>Militar Ciente:</th>
                  <td>
                    @if($v->data_destino != null)
                      N° PM {{ $v->nro_militar_destino }}, 
                      {{ $v->nome_militar_destino }} 
                    @endif
                  </td>
                  <td>
                    @if($v->data_retorno_apm != null)
                      N° PM {{ $v->nro_militar_apm }}, 
                      {{ $v->nome_militar_apm }} 
                    @endif
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        @endif --}}
      </div>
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
