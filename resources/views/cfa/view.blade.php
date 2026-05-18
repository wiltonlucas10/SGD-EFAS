@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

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
  <br>
  <div class="row d-flex justify-content-between mx-1">
    <div>
      <a href="{{ url()->previous() }}" >
        <button class="btn btn-primary font-weight-bold">
          <i class="fa fa-arrow-left mr-2"></i> Voltar
        </button>
      </a>
    </div>
    <div>
      @can('editar-cfa-despachada') 
        <a 
          href="{{ route('edit-fato', $fato->id ) }}" 
          class="btn btn-primary font-weight-bold"
        >
          <i class="fas fa-edit mr-2"></i> Editar
        </a> 
      @endcan 
    </div>  
  </div>
@stop



@section('content')
  <div class="card">
    <div 
      class="
        card-header

        {{ 
          $fato->tipo_fato_id == 1 
            ? 'bg-success' 
            : ($fato->tipo_fato_id == 2?'bg-danger':'bg-secondary ')
        }}
      ">
      <h4 class="text-center text-uppercase font-weight-bold">
        Fato acadêmico - {{ $fato->tipo_fato->titulo }}
      </h4>
    </div>
    <div class="card-body">
      <div class="row d-flex flex-column justify-content-center ml-3 mt-3">
          
        <div class="row mb-3">
          <div class="form-group">
            <span 
              class="
                text-uppercase  
                border border-secondary 
                rounded 
                p-2 pr-3 mr-2
              "
            >
              <span class="font-weight-bold">data do fato:</span>
              {{ $fato->data_hora->format('d/m/Y - H:i') }}
            </span>
          </div>
        </div>

        <div class="row mb-2">
          <div class="form-group d-flex align-items-center">
            <span 
              class="
                text-uppercase  
                border border-secondary rounded 
                p-2 pr-3 mr-2
              "
            >
              <span class="font-weight-bold">comunicado:</span>
              {{ $militarComunicado }}
              <span class="font-weight-bold ml-4 mr-1">número pm: </span>
              @php
                $nro = str_pad(
                  $fato->comunicado->user->nro_policia, 7, '0', STR_PAD_LEFT
                );
                $formatado = substr($nro, 0, 3) . 
                  '.' . substr($nro, 3, 3) . '-' . substr($nro, 6, 1);
              @endphp
              {{ $formatado }}
            </span>
          </div>
        </div>
        <div class="row">
          <div class="form-group d-flex align-items-center">
            <span 
              class="
                text-uppercase
                border border-secondary rounded 
                p-2 mr-2
              "
            >
              <span class="font-weight-bold">comunicante:</span>
              {{ $militarComunicante }}
              <span class="font-weight-bold ml-4 mr-1">número pm: </span>
              @php
                $nro = str_pad(
                  $fato->comunicante->user->nro_policia, 7, '0', STR_PAD_LEFT
                );
                $formatado = substr($nro, 0, 3) . 
                  '.' . substr($nro, 3, 3) . '-' . substr($nro, 6, 1);
              @endphp
              {{ $formatado }}
            </span>
          </div>
        </div>
      </div>
      <div 
        class="
          row 
          d-flex justify-content-center
          p-3
        "
      >
        <div class="col">
          <div 
            class="
              card 
              d-flex flex-column justify-content-center 
              mr-3
            "
          >
            <div class="card-header" style="background: rgb(160, 143, 99);">
              <h5
                class="text-dark text-center text-uppercase font-weight-bold"
              >
                descrição do fato
              </h5>
            </div>
            <div class="card-body p-0 h-100">
              <textarea 
                class="form-control w-100 h-100 bg-white text-justify text-uppercase rounded-0 p-4"
                rows="8" 
                disabled
              >{{ preg_replace('/[\t\n\r]+/', ' ', trim($fato->descricao)) }}
              </textarea>
            </div>
          </div>
        </div>
        @if(($fato->tipo_fato_id == 2))
          <div class="col">
            <div 
              class="
                card 
                d-flex flex-column justify-content-center 
                mr-3
              "
            >
              <div class="card-header" style="background: rgb(160, 143, 99); color: rgb(55, 52,53)">
                <h5
                  class="text-dark text-center text-uppercase font-weight-bold"
                >
                  justificativa do discente
                </h5>
              </div>
              <div class="card-body p-0 h-100">
                @if(
                  ($fato->tipo_fato_id == 2) && 
                  (auth()->user()->nro_policia == $fato->comunicado->user->nro_policia)
                )
                  <form method="POST" action="/fato/justificativa">
                    @csrf
                  
                    <div hidden>
                      <input 
                        type="text" 
                        value="{{ request()->segment(3) }}" 
                        name="id"
                      />
                    </div>
                    <textarea 
                      class="
                        form-control 
                        w-100 h-100 
                        bg-white 
                        text-justify text-uppercase 
                        rounded-0 p-4
                      "
                      name="justificativa"
                      rows="8" 
                    >{{ preg_replace('/[\t\n\r]+/', ' ', trim($fato->justificativa_comunicado)) }}</textarea>
                    <button 
                      class="
                        btn btn-primary 
                        w-100 h-100 
                        rounded-0
                        text-uppercase
                        text-center
                        font-weight-bold
                      "
                    >
                      enviar justificativa
                    </button>
                  </form>
                @endif
                @if(
                  ($fato->tipo_fato_id == 2) && 
                  (auth()->user()->nro_policia != $fato->comunicado->user->nro_policia)
                )
                  <div hidden>
                    <input type="text" value="{{ request()->segment(3) }}" name="id">
                  </div>
                  <textarea 
                    class="
                      form-control 
                      w-100 h-100 
                      bg-white 
                      text-justify text-uppercase 
                      rounded-0 p-4
                    " 
                    name="justificativa"
                    rows="8"
                    disabled 
                  >{{ preg_replace('/[\t\n\r]+/', ' ', trim($fato->justificativa_comunicado)) }}
                  </textarea>
                @endif
              </div>
            </div>
          </div>
        @endif
      </div>
        <!-- FIM DO TESTE DAS TEXTAREAS NOVAS -->
      @if($fato->observacoes)
        <div class="row d-flex justify-content-center mt-1 px-3">
          <div class="col">
            <div 
              class="
                card 
                d-flex flex-column justify-content-center 
                mr-3
              "
            >
              <div class="card-header" style="background: rgb(160, 143, 99);">
                <h5
                  class="text-dark text-center text-uppercase font-weight-bold"
                >
                  observações
                </h5>
              </div>
              <div class="card-body p-0 h-100">
                <textarea 
                  class="form-control w-100 h-100 bg-white text-justify text-uppercase rounded-0 p-4"
                  rows="4" 
                  disabled
                >{{ preg_replace('/[\t\n\r]+/', ' ', trim($fato->observacoes)) }}
                </textarea>
              </div>
            </div>
          </div>
        </div>
      @endif

      <hr>
      <div class="row d-flex flex-column justify-content-center ml-3 mt-4">
        <div class="row mb-2">
          <div class="form-group">
            <span 
              class="
                d-flex
                flex-row
                text-uppercase
                border border-secondary 
                rounded 
                p-2 pr-3 mr-2
              "
            >
              <span class="font-weight-bold mr-1">status:</span>
        
              {{ $fato->status->titulo }}
              @if(
                $fato->status->id == 6 && $fato->matricula_aac != null && 
                Carbon\Carbon::parse($fato->matricula_aac->aac->data_hora) < 
                Carbon\Carbon::parse(now())
              )
            
                paga &nbsp;
                @can('read-aac')
                  <a 
                    href="
                      {{ route('edit-aac', [$fato->matricula_aac->aac->id]) }}
                    "
                  >
                    {{ 
                      $fato->matricula_aac->aac->data_hora->format('d/m/Y H:i') 
                    }} 
                  </a>
                @endcan
              @endif
              @can('abonar-aac')
                @if($fato->status->id == 6 && $fato->matricula_aac == null)
                  <form action="{{ route('abonar-aac', $fato->id)}}" method="post">
                    @csrf
                    @method('POST')
                    <a href="#" class="btn-abonar ml-2" type="submit">
                      Abonar ACAc
                    </a>
                  </form>
                @endif
              @endcan
            </span>
          </div>
        </div>

        @if( $fato->testemunha != null)
          <div class="row mb-2">
            <div class="form-group">
              <span 
                class="
                  text-uppercase
                  border border-secondary 
                  rounded 
                  p-2 pr-3 mr-2
                "
              >
                <span class="font-weight-bold">testemunha:</span>
                {{ $fato->testemunha->user->nome }}, 
                {{ $fato->testemunha->pgrad->sigla }}
              </span>
            </div>
          </div>
        @endif

        @if($fato->despachante != null)
          <div class="row mb-2">
            <div class="form-group">
              <span 
                class="
                  text-uppercase 
                  border border-secondary 
                  rounded 
                  p-2 pr-3 mr-2
                "
              >
                <span class="font-weight-bold">despachante:</span>
                {{ $fato->despachante->user->nome }}, 
                {{ $fato->despachante->pgrad->sigla }}
              </span>
            </div>
            <div class="form-group">
              <span 
                class="
                  text-uppercase
                  border border-secondary 
                  rounded 
                  p-2 pr-3 mr-2
                "
              >
                <span class="font-weight-bold mr-1">data despacho:</span>
                {{ $fato->data_despacho->format('d/m/Y H:i') }}
              </span>
            </div>
          </div>
        @endif

        @if($fato->pergunta_comunicante != null)
          <div class="row mb-5">
            <div class="form-group">
              <div 
                class="
                  text-uppercase 
                  border border-secondary 
                  rounded 
                  p-2 pr-3 mr-2
                "
              >
                <span class="font-weight-bold">pergunta comunicante: </span>
                {{ $fato->pergunta_comunicante }}<br><br>
                <span class="font-weight-bold">resposta comunicante: </span>
                {{ $fato->resposta_comunicante }}
              </div>
              
            </div>
          </div>
        @endif
        @if($fato->pergunta_comunicado != null)
          <div class="row mb-5">
            <div class="form-group">
              <div 
                class="
                  text-uppercase 
                  border border-secondary 
                  rounded 
                  p-2 pr-3 mr-2
                "
              >
                <span class="font-weight-bold">pergunta comunicado: </span>
                {{ $fato->pergunta_comunicado }}<br><br>
                <span class="font-weight-bold">resposta comunicado: </span>
                {{ $fato->resposta_comunicado }}
              </div>
            </div>
          </div>
        @endif
        @if($historico->isNotEmpty())
          @can('historico-fato')
            <div class="row d-flex justify-content-center">
              <table class="table col-10 ">
              <thead 
                class="text-center text-uppercase text-dark font-weight-bold align-middle" 
                style="background: rgb(160, 143, 99);"
              >
                <tr>
                  <th colspan="6" class="text-center" style="font-size: 1.2rem;">
                    Histórico de Alterações
                  </th>
                </tr>
                <tr>
                  <th scope="col">campo</th>
                  <th scope="col">de</th>
                  <th scope="col">para</th>
                  <th scope="col">quem</th>
                  <th scope="col">quando</th>
                  <th scope="col">motivo</th>
                </tr>
              </thead>
              <tbody>
                @forelse($historico as $row)
                  <tr class="text-center text-uppercase">
                    <td class="align-middle">{{ $row->campo }}</td>
                    
                    <td class="align-middle">
                        {{ isset($row->statusAntigo) ? $row->statusAntigo->titulo : '-' }}
                    </td>
                    <td class="align-middle">
                        {{ isset($row->statusNovo) ? $row->statusNovo->titulo : '-' }}
                    </td>

                    
                    <td class="align-middle">
                      {{ $row->quem->militar->pgrad->sigla }} 
                      {{ $row->quem->nome }}
                    </td>
                    <td class="align-middle">
                      {{ $row->quando->format('d/m/Y H:i') }}
                    </td>
                    <td class="align-middle">{{ $row->justificativa }}</td>
                  </tr>
                  @empty
                @endforelse
              </tbody>
            </table>
            </div>
          @endcan
        @endif  
      </div>
    </div>
  </div>
@stop

@section('js')
  <script>
    $('.btn-abonar').click(function(e){
      e.preventDefault() // Don't post the form, unless confirmed
      if (confirm('Tem certeza que quer abonar este AAC?')) {
        // Post the form
        $(e.target).closest('form').submit() // Post the surrounding form
      }
    });
  </script>
@stop
