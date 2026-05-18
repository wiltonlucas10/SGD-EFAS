
@extends('sgd-page')
@section('title', 'Dashboard')

@section('content_header')
  <br>
  <div class="d-flex justify-content-between">
    <div>
      <a href="{{ route('home') }}" >
        <button class="btn btn-primary font-weight-bold">
          <i class="fa fa-arrow-left mr-2"></i> Voltar
        </button>
      </a>  
    </div>
  </div>
@stop

@section('content2')

    <div class="card">

      <div class="card-header bg-titulo">
        <h4 class="text-center text-uppercase font-weight-bold">
          BUSCAR HABILIDADES
        </h4>
      </div>

      <form 
        class="form" 
        action="{{ route('busca-habilidades') }}" 
        method="get"
      >
        <div class="form-group mt-4 ml-4 d-flex justify-content-center">
          <div class="input-group input-group-sm col-4" >
            <input 
              type="text"

              class="form-control" 
              id="search" 
              name="search" 
              placeholder="Digite a habilidade" 
              target-npm="true" 
              value="{{ $search }}"
            />
            <span class="input-group-append">
              <button 
                type="submit" 
                class="btn btn-primary btn-lg" 
                data-toggle="modal" 
                data-target="#buscaOnpm"
              >
                Buscar
              </button>
            </span>
            
          </div>
        </div>
        <span>
          <p class="text-center text-uppercase font-weight-bold">
            {{ 
              $result->count()>0
                ? $result->count().' resultados encontrados'
                : (empty($search) 
                  ? ''
                  :'Nenhum resultado encontrado') 
            }}
          </p> 
          <hr>
        </span>

        @if($result->count()>0)
        <div class="card-body">
          <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
            <table 
              class="table table-striped table-hover" 
              width="100%"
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
                  <th scope="col" class="text-center text-uppercase">
                    Foto
                  </th>
                  <th scope="col" class="text-center text-uppercase">
                    Nome
                  </th>
                  <th scope="col" class="text-center text-uppercase">
                    Turma
                  </th>
                  <th scope="col" class="text-center text-uppercase">
                    Formação
                  </th>
                  <th scope="col" class="text-center text-uppercase">
                    Habilidades
                  </th>
                  <th scope="col" class="text-center text-uppercase">
                    Perfil
                  </th>
                </tr>
              </thead>
              <tbody>
                @forelse($result as $row)
                <tr>
                  <td class="d-flex justify-content-center align-middle">
                    <img 
                      id="foto-testemunha" 
                      class="img-circle img-bordered-sm"  
                      src="{{ $row->militar->getUrlFoto() }}" 
                      style="width: 75px; height: 75px;"
                      alt="User Image"
                    />
                  </td>
                  <td class="text-center align-middle"> 
                    <!-- <a href="{{ route('profile-id', $row->militar->user->id) }}"> -->
                      {{ $row->militar->pgrad->sigla }} 
                      {!! 
                        \App\Util::negritoFuncional(
                          $row->militar->nome_completo, $row->militar->user->nome
                        ) 
                      !!}
                    <!-- </a>  -->
                  </td>
                  <td 
                    class="text-uppercase text-center align-middle" 
                    style="font-size: 14px"
                  >
                    {{ $row->militar->pelotao->titulo }}
                  </td>
                  <td 
                    class="text-uppercase text-center align-middle" 
                    style="font-size: 14px"
                  >
                    {{ $row->formacao_academica }}
                  </td>
                  <td 
                    class="text-uppercase text-center align-middle" 
                    style="font-size: 14px"
                  >
                    {{ $row->habilidades }}
                  </td>
                  
                  <td class="text-center align-middle">
                    <a 
                      href="{{ route('profile-id', $row->militar->user->id) }}" 
                      class="btn btn-default"
                      data-toggle="tooltip" 
                      data-placement="top" 
                      title="Editar Perfil" 
                    >
                      <i class="fa fa-eye"></i>
                    </a>
                  </td>
                </tr>
                @empty

                @endforelse
              </tbody>
            </table>
          </div>
        </div>
        @endif
      </form>
    </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
