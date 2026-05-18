
@extends('sgd-page')
@section('title', 'Dashboard')


@section('content')
  <div class="card">
    @can('read-relatorios')
      <div class="card-header bg-titulo text-center text-uppercase" >
        <h3>Relatório de fatos acadêmicos por discentes</h3>
      </div>

      <div class="card-body">

        {{-- <form 
          class="form d-flex justify-content-center bg-warning" 
          action="{{ route('relatorio-fatos-discente') }}" 
          method="post"
        >
          @csrf
            
            <div class="col-2">
              <label for="data_inicio">N° PM: </label>
              <input 
                class="form-control" 
                type="number" 
                name="nro_policia" 
                value="{{ $discente != null?$discente->user->nro_policia:'' }}"
              />
            </div>
           

           
            <div class="col-2">
              <label for="data_inicio">Data inicial: </label>
              <input 
                class="form-control" 
                type="date" 
                name="data_inicio" 
                value="{{ $data_inicio }}"
              />
            </div>
          

            
            <div class="col-2">
              <label for="data_final">Data final: </label>
              <input 
                class="form-control" 
                type="date" 
                name="data_final" 
                value="{{ $data_final }}"
              />
            </div>
            
            <div class="form-group col-3 mt-2">
              <br>
                <button type="submit" href="#" class="btn btn-primary">
                  Gerar relatório
                </button>
            </div>

        </form> --}}
        <form 
          class="form d-flex justify-content-center align-items-end flex-wrap p-3" 
          action="{{ route('relatorio-fatos-discente') }}" 
          method="post"
        >
          @csrf

          <div class="form-group mx-2">
            <label for="nro_policia">N° PM: </label>
            <input 
              class="form-control" 
              type="number" 
              name="nro_policia" 
              value="{{ $discente != null ? $discente->user->nro_policia : '' }}"
            />
          </div>

          <div class="form-group mx-2">
            <label for="data_inicio">Data inicial: </label>
            <input 
              class="form-control" 
              type="date" 
              name="data_inicio" 
              value="{{ $data_inicio }}"
            />
          </div>

          <div class="form-group mx-2">
            <label for="data_final">Data final: </label>
            <input 
              class="form-control" 
              type="date" 
              name="data_final" 
              value="{{ $data_final }}"
            />
          </div>

          <div class="form-group mx-2 align-self-end">
            <button type="submit" class="btn btn-primary">
               <i class="fa fa-filter" aria-hidden="true"></i>
            </button>
          </div>
        </form>

        <hr>
        @if($discente != null)
          <div class="row d-flex justify-content-around text-center">
            <div class="col align-middle">
              <img class="profile-user-img img-fluid img-circle"
                id="foto"
                style="margin:0 auto;"
                src="{{ $discente->getUrlFoto() }}"
                alt="User profile picture"
              />
            </div>

            <div 
              class="col d-flex justify-content-center align-items-center" 
              style="height: 100px; font-size: 16px"
            >
              <div class="text-center">
                <span class="font-weight-bold text-uppercase mr-1">Discente:</span> 
                {{ $discente->pgrad->sigla }} 
                {!! 
                  \App\Util::negritoFuncional(
                    $discente->nome_completo, 
                    $discente->user->nome
                  ) 
                !!}
              </div>
            </div>


            <div
              class="col d-flex justify-content-center align-items-center" 
              style="height: 100px; font-size: 20px"
            >
              <span class="font-weight-bold text-uppercase mr-1">Função atual: </span> 
              {{ $discente->dados->funcao_pm}}
            </div>
            
            <div 
              class="col d-flex justify-content-center align-items-center" 
              style="height: 100px; font-size: 16px"
            >
              <form 
                class="form float-right" 
                action="{{ route('pdf-relatorio-fatos-discente') }}" 
                method="post"
                target="_blank"  
              >
                @csrf
                <input 
                  class="form-control" 
                  type="hidden" 
                  name="militar_id" 
                  value="{{ $discente->id }}"
                />
                <input 
                  class="form-control" 
                  type="hidden" 
                  name="nro_policia" 
                  value="{{ $discente->user->nro_policia }}"
                  />
                <input 
                  class="form-control" 
                  type="hidden" 
                  name="data_inicio" 
                  value="{{ $data_inicio }}"
                />
                <input 
                  class="form-control" 
                  type="hidden" 
                  name="data_final" 
                  value="{{ $data_final }}"
                />
                <input 
                  class="form-control" 
                  type="hidden" 
                  name="limit" 
                  value="{{ $limit }}"
                />
                <button 
                  type="submit" 
                  
                  data-toggle="tooltip" 
                  data-placement="top" 
                  title="Gerar PDF"
                  class="btn btn-default"
                >
                  <i class="fas fa-file-pdf text-danger"></i>
                </button>
              </form>
            </div>

            
          </div>

          <div class="table-responsive mt-3" style="max-height: 70vh; overflow-y: auto;">
            <table class="table table-striped">
            <thead
              class="bg-dark text-uppercase text-white text-center align-middle" 
              style="
                position: sticky; 
                top: 0; 
                z-index: 1
              "  
            >
              <tr class="text-center text-uppercase">
                <th class="align-middle">#</th>
                <th width="10%" class="align-middle">Data</th>
                <th width="24%" class="align-middle">Comunicante</th>
                <th width="50%" class="align-middle">Descricao do fato</th>
                <th width="6%" class="align-middle">Tipo fato</th>
                <th width="10%" class="align-middle">status fato</th>
              </tr>
            </thead>
            <tbody>
              @forelse($fatos as $f)
              <tr class="text-center text-uppercase">
                <th class="align-middle">{{ $count++ }}</th>
                <td class="align-middle">{{ $f->data_hora->format('d/m/Y H:i') }}</td>
                <td class="align-middle">
                  {{ $f->comunicante->pgrad->sigla }} 
                  {!! 
                    \App\Util::negritoFuncional(
                      $f->comunicante->nome_completo, $f->comunicante->user->nome
                    ) 
                  !!}
                </td>
                <td class="align-middle" style="text-align: justify;">{{ $f->descricao }}</td>
                <td class="align-middle">{{ $f->tipo_fato->titulo }}</td>
                <td class="align-middle">{{ $f->status->titulo }}</td>
              </tr>
              @empty
              @endforelse
            </tbody>
            </table>
          </div>
        @endif
      </div>
      @if($discente != null)
        <div class="card-footer d-flex justify-content-around">
          <div class="col text-center text-uppercase font-weight-bold text-success">
            <span class="mr-1">Fatos positivos: </span>
            <span style="font-size: 20px">
              {{ 
                $discente->fatos
                  ->where('data_hora', '>', $data_inicio)
                  ->where('data_hora', '<', $data_final)
                  ->where('tipo_fato_id', 1)
                  ->where('status_fato_id', '<>', 1)
                  ->count() 
              }}
            </span>
          </div>
          <div class="col text-center text-uppercase font-weight-bold text-danger">
            <span class="mr-1">Fatos negativos: </span>
            <span style="font-size: 20px">
              {{ 
              $discente->fatos
                ->where('data_hora', '>', $data_inicio)
                ->where('data_hora', '<', $data_final)
                ->where('tipo_fato_id', 2)
                ->where('status_fato_id', '<>', 1)
                ->count() 
              }}  
            </span> 
            
          </div>
          <div class="col text-center text-uppercase font-weight-bold">
            <span class="mr-1">Fatos neutros: </span>
            <span style="font-size: 20px"> 
              {{ 
                $discente->fatos
                  ->where('data_hora', '>', $data_inicio)
                  ->where('data_hora', '<', $data_final)
                  ->where('tipo_fato_id', 3)
                  ->where('status_fato_id', '<>', 1)
                  ->count() 
              }}
            </span>
          </div>
        </div>
      @endif
    @endcan
  </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
