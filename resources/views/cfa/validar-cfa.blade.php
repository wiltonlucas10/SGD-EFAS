
@extends('sgd-page')

@section('content_header')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br />
  @endif
  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div><br />
  @endif
@stop

@section('content')
<div class="card" >
  

  <div class="card-header bg-primary">
    <h4 class="text-center text-uppercase font-weight-bold">
      @can('validar-fatos')
        Validação de fatos acadêmicos
      @else
        CFAs aguardando validação, somente visualização.
      @endcan
    </h4>
  </div>
  <div class="card-body">
    @can('validar-fato')
      <form 
        action="{{ route($route) }}" 
        method="get"
      >
        @csrf
        <div class="row d-flex justify-content-center align-middle">
          
          <div class="form-group col-2">
            <select class="form-control" name="search_pelotao_id">
            <option value="">PELOTÕES</option>
              @forelse($pelotoes as $p)
                <option 
                  value="{{ $p->id }}" 
                  @if($search_pelotao_id == $p->id) 
                    selected 
                  @endif
                >
                  {{ $p->titulo }}
                </option>
                @empty
                  <option value="" disabled>
                    Nenhuma turma disponível
                  </option>
              @endforelse
            </select>
          </div>

          <div class="form-group col-3">
            <input 
              class="form-control" 
              type="text" 
              placeholder="Nome funcional sem P/Grad" 
              name="search_militar" 
              value="{{ $search_militar != '' ? $search_militar : '' }}"
            />
          </div>
          <div class="form-group col-2">
            <select class="form-control" name="search_tipo_fato_id">
              <option value="">TIPO FATO</option>
              @forelse(\App\TipoFato::where('id', '<', 4)->get() as $p)
                <option 
                  value="{{ $p->id }}" 
                  @if(
                    $search_tipo_fato_id != null && 
                    $search_tipo_fato_id == $p->id
                  ) 
                    selected 
                  @endif
                >
                  {{ $p->titulo }}
                </option>
              @empty
                <option value="" disabled>Nenhum tipo disponível</option>
              @endforelse
            </select>
          </div>
          <div class="form-group">
            <button 
              class="btn btn-primary h-100" 
              name="button"
              type="submit"
            >
              <i class="fa fa-filter" aria-hidden="true"></i>
            </button>
          </div>
        </div>
      </form>
    @endcan


    <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
      <table 
        id="table-fatos" 
        class="table table-hover table-striped" 
        width="100%" 
        style="margin-bottom: 30px;"
      >
        <thead
          class="bg-dark text-uppercase text-white text-center align-middle"
          style="
            position: sticky; 
            top: 0; 
            z-index: 1
          "
        >
          <tr class="text-center text-uppercase align-middle">
            <th class="align-middle">
              foto
            </th>
            <th class="align-middle">
              ficha militar
            </th>
            <th class="align-middle">
              pelotão
            </th>
            <th class="align-middle">
              comunicado
            </th>
            <th class="align-middle">
              comunicante
            </th>
            <th class="align-middle">
              tipo de fato
            </th>
            <th class="align-middle" style="width: 5%">
              fato resumido
            </th>
            <th class="align-middle" style="width: 5%">
              fato completo
            </th>
            <th class="align-middle">
              data do fato
            </th>
            <th class="align-middle">
              decisão
            </th>
            
           
          </tr>
        </thead>
        <tbody>
            @forelse($fatos as $fato)
              <tr 
                style="font-size:13px;" 
                class="
                  @if ($fato->tipo_fato->id == 1)
                      bg-success text-white
                  @elseif ($fato->tipo_fato->id == 2)
                      bg-danger text-white
                  @else
                      bg-default text-dark
                  @endif
                  text-center text-uppercase font-weight-bold align-middle
                "
              >
                <td class="align-middle">
                  <img 
                    class="img-circle img-bordered-sm center" 
                    src="{{ $fato->getUrlFoto() }}" 
                    style="height:75px;" 
                    alt="User Image"
                  >
                </td>
                <td class="align-middle">
                  <a  
                    class="btn btn-default"           
                    href="{{ route('profile-id', $fato->comunicado->user_id) }}"
                  >
                    <i class="fa fa-id-card " aria-hidden="true"></i>
                  </a>
                </td>
                <td class="align-middle">
                  {{ $fato->comunicado->pelotao->titulo }}
                </td>
                <td class="align-middle">
                  {{ $fato->comunicado->pgrad->sigla }} 
                  {{ $fato->comunicado->user->nome }}  
                </td>
                <td class="align-middle">
                  {{ $fato->comunicante->pgrad->sigla }} 
                  {{ $fato->comunicante->user->nome }}
                </td>
                <td class="align-middle">
                  {{ $fato->tipo_fato->titulo }}
                </td>
                <td class="align-middle">
                  <a 
                    href="javascript:void(0)" 
                    class="info btn btn-default" 
                    fato-id="{{ $fato->id }}"
                  >
                  <i class="fa fa-window-restore" aria-hidden="true"></i>
                </a>
                </td>
                <td class="align-middle">
                  <a 
                    href="{{ route('view-fato', [$fato->id]) }}" 
                    class="button btn btn-default"
                  >
                    </span>
                    <i class="fas fa-eye"></i>
                  </a>
                </td>
                <td class="align-middle">
                  {{ $fato->data_hora->format('d/m/Y H:i') }}
                </td>
                @can('validar-fato')
                
                  <td class="align-middle">
                    <form 
                      action="{{ route('save-validar-fato')}}" 
                      method="post" 
                      class="d-flex justify-content-around align-middle w-100 mt-3" 
                    >
                      @csrf
                      @method('POST')
                      
                      <input type="hidden" name="fato_id" value="{{ $fato->id }}">
                      
                      <select name="decisao_id" class="form-control form-control-sm text-center mr-1" style="flex: 1; max-width: 150px;">
                        @forelse($decisoes as $d)
                          @if(
                            (
                              $fato->tipo_fato->titulo == 'Positivo' || 
                              $fato->tipo_fato->titulo == 'Neutro'
                            ) && 
                            ($d->titulo == 'ACAC/ACC' || $d->titulo == 'Comunicar')
                          )
                            {{-- pula essa opção --}}
                          @else
                            <option value="{{ $d->id }}">{{ $d->titulo }}</option>
                          @endif
                        @empty
                          <option disabled> Nenhuma Decisão cadastrada.</option>
                        @endforelse
                      </select>

                      <button type="submit" class="validar btn btn-default">
                        <i class="fa fa-check text-dark" aria-hidden="true"></i>
                      </button>
                    </form>
                  </td>
                @endcan
              </tr>
            @empty
              <p> Nenhuma CFA aguardando validação.</p>
            @endforelse
          </tbody>
        </table>
      </div>
      <br>
      {{ $fatos->withQueryString()->links() }}
  </div>
</div>
@stop

<!-- Alert information button -->
<div class="modal fade" tabindex="-1" role="dialog" id="modal-info">
  <div class="modal-dialog modal-lg"  role="document">
    <div class="modal-content">
      <div 
        class="
          modal-header  
          bg-dark
          text-uppercase
          text-white
          d-flex
          justify-content-center
          font-weight-bold 
          align-middle
        "
      >
        <h4 
          class="
            modal-title 
            text-center"
        >
          resumo do fato
        </h4>
        {{--
          <button 
          type="button" 
          class="close" 
          data-dismiss="modal" 
          aria-label="Fechar"
          >
            <span aria-hidden="true">&times;</span>
          </button>
        --}}
      </div>
      
      
      <div class="modal-body">
        {{--Descrição do comunicante--}}
        

        <div class="row text-justify px-5">
          <div class="col-sm-12" id="info-descricao"></div>
        </div>

        {{--Descrição do comunicado / caso seja negativa--}}
       
        
        <div class="mt-4" id="div-positiva" style="display: none;">
          <h4 class="text-center border border-dark mx-5">
            Justificativa do Discente
          </h4>
        
          <div class="row text-justify px-5">
            <div class="col-sm-12 pt-2" id="info-justificativa">
              
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">
          Fechar
        </button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">

    $(document).ready(function() {

      $(".info").on('click', function(){
        buscarFato($(this).attr('fato-id'));
        $('#modal-info').modal('toggle');
      });

      function buscarFato(id){

        $("#modal-info-overlay").show();
        $.post( "{{ route('json-fato') }}", { "_token": "{{ csrf_token() }}", 'id':+id })
            .done(function( data ) {
              console.log(data);
              $('#info-descricao').html(data.descricao);


              let justificativa = data.justificativa_comunicado;
              if (!justificativa || justificativa.trim() === "") {
                justificativa = "O discente ainda não postou uma justificativa...";
              }

              $('#info-justificativa').html(justificativa);
              
              // Verifica o tipo do fato
              if (data.tipo_fato_id == 2) {
                $('#div-positiva').show();
              } else {
                $('#div-positiva').hide();
              }

              $("#modal-info-overlay").fadeOut();
            });
        }

        $('.validar').click(function(e){
          e.preventDefault()
          $(e.target).closest('form').submit();
        });
    });
    </script>
@stop
