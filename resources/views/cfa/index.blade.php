
@extends('sgd-page')
@section('title', 'Militares')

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
    </div><br/>
  @endif

 
  <div class="d-flex justify-content-between">
    <div>
      <a href="{{ route('home') }}" >
        <button 
          class="btn btn-primary font-weight-bold" 
        >
          <i class="fa fa-arrow-left mr-2"></i> Voltar
        </button>
      </a>  
    </div>
      
    <div>
      @can('create-fato')
        <a 
          class="btn btn-adicionar" 
          href="{{ route('new-fato') }}"
          style="justify-content: flex-end;" 
        >
          Adicionar nova CFA
        </a>
      @endcan
    </div>
  </div>
@stop

@section('content')
<div class="card" >
  <div class="card-header bg-titulo">
    <h3 
      class="
        text-white 
        text-center
        text-uppercase
        font-weight-bold
      "
    >
      lista de fatos acadêmicos
    </h3>
  </div>
  

  <div class="card-body" >
    <div class="d-flex justify-content-center">
      <form 
        action="{{ route('fatos') }}" 
        method="get"
      >
        <input type="hidden" name="search" value="buscar"/>
        
        <div class="row d-flex justify-content-center align-middle">
          <div class="form-group col">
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
        
          <div class="form-group col">
            <input 
              class="form-control" 
              type="text" 
              placeholder="Comunicado" 
              name="search_comunicado" 
              value="{{ $search_comunicado != ''?$search_comunicado:'' }}"
            />
          </div>
          
          <div class="form-group col">
            @can('super-user')
              <input 
                class="form-control" 
                type="text" 
                placeholder="Comunicante" 
                name="search_comunicante" 
                {{-- value="
                  {{ 
                    $search_comunicante != '' 
                      ? $search_comunicante 
                      : '' 
                  }}
                " --}}
              />
            @endcan
          </div>
        
          <div class="form-group col">
            <select class="form-control" name="search_tipo_fato_id">
              <option value="">TIPO FATO</option>
              @forelse($tipos_fato as $f)
                <option 
                  value="{{ $f->id }}" 
                  @if($search_tipo_fato_id == $f->id) 
                    selected 
                  @endif
                >
                  {{ $f->titulo }}
                </option>
              @empty
                <option value="" disabled>
                  Nenhuma tipo de fato disponível
                </option>
              @endforelse
            </select>
          </div>

          {{-- CORRIGIR A PESQUISA POR DATA --}}
          {{-- <div class="form-group col">
            <input 
              class="form-control" 
              type="hidden" 
              placeholder="Data" 
              name="search_data" 
              value="{{ $search_data != '' ? $search_data : '' }}"
            />
          </div> --}}
        
          <div class="form-group col">
            <select class="form-control" name="search_status_fato_id">
              <option value="">STATUS FATO</option>
              @forelse($status_fatos as $sf)
                <option 
                  value="{{ $sf->id }}" 
                  @if($search_status_fato_id == $sf->id) selected @endif
                >
                  {{ $sf->titulo }}
                </option>
              @empty
                <option value="" disabled>
                  Nenhuma status disponível
                </option>
              @endforelse
            </select>
          </div>
        
          <div class="form-group col">
            <button 
              class="btn btn-primary" 
              name="button"
              type="submit"
              {{-- style="background: rgb(160,143,99)" --}}
            >
              <i class="fa fa-filter" aria-hidden="true"></i>
            </button>
          </div>
        </div>
      </form>
    </div>
   
    
    <div class="table-responsive mb-3" style="max-height: 70vh; overflow-y: auto;">
      <table 
        id="table-fatos" 
        class="table table-hover table-striped w-100" 
        {{-- width="100%"  --}}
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
          <tr>
            <th>
              Pelotão
            </th>
            <th>
              Comunicado
            </th>
            <th>
              Comunicante
            </th>
            <th>
              Tipo de Fato
            </th>
            <th>
              Data do fato
            </th>
            <th>
              status do fato
            </th>
            <th width="130px"></th>
          </tr>
          
        </thead>
        <tbody>
          @forelse($fatos as $fato)
            <tr class="text-uppercase text-center" style="font-size:16px">
              <td class=" align-middle">
                {{ $fato->comunicado->pelotao->titulo }}
              </td>
              <td class=" align-middle">
                {{ $fato->comunicado->pgrad->sigla }} 
                {{ $fato->comunicado->user->nome }}
              </td>
              <td class=" align-middle">
                {{ $fato->comunicante->pgrad->sigla }} 
                {{ $fato->comunicante->user->nome }}
              </td>
              <td class=" align-middle">
                {{ $fato->tipo_fato->titulo }}
              </td>
              <td class=" align-middle">
                {{ $fato->data_hora->format('d/m/Y H:i') }}
              </td>
              <td class=" align-middle">
                {{ $fato->status->titulo }}
              </td>
              {{-- BOTÕES --}}
              <td class="align-middle">
                <div class="d-flex justify-content-center align-items-center">
                  <a 
                    href="{{ route('view-fato', [$fato->id]) }}" 
                    class="btn btn-default"
                    data-toggle="tooltip" 
                    data-placement="top" 
                    title="Visualizar CFA"
                  >
                    <span class="fas fa-eye"></span>
                  </a>
                  &nbsp
                  &nbsp
                  @if($fato->status_fato_id == 1)
                    @can('edit-fato')
                      <a 
                        href="{{ route('edit-fato', [$fato->id]) }}" 
                        class="btn btn-default"
                        data-toggle="tooltip" 
                        data-placement="top" 
                        title="Editar CFA"
                      >
                        <span class="fas fa-edit"></span>
                      </a>
                      &nbsp
                    @endcan
                    &nbsp
                    @can('excluir-fato')
                      <form 
                        action="{{ route('delete-fato', $fato->id)}}" 
                        method="post"
                      >
                        @csrf
                        @method('DELETE')
                        <a 
                          type="submit" 
                          class="btn btn-default delete text-danger"
                          data-toggle="tooltip" 
                          data-placement="top" 
                          title="Deletar CFA"
                        >
                          <span class="fas fa-trash"></span>
                        </a>
                      </form>
                      &nbsp
                    @endcan
                  @endif
                </div>
              </td>
            </tr>
            @empty
              <p> Nenhuma CFA cadastrado.</p>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $fatos->withQueryString()->links() }}
  </div>
</div>
@stop

@section('plugins.Datatables', true)
@section('js')
  <script type="text/javascript">
    $(document).ready(function() {

      $('.delete').click(function(e){
        e.preventDefault();
        if (confirm('Tem certeza que quer excluir este fato?')) {
          $(e.target).closest('form').submit();
        }
      });

    });
  </script>
@stop
