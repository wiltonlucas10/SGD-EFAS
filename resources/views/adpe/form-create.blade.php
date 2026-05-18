@extends('adpe.adpe-page')

@section('content')

  {{-- 
    Se adpe não for vazia, quer dizer que está sendo alterada. 
    Se for uma nova, não pode ter outra em aberto 
  --}}
  @if(!empty($adpe) || !\App\AdpeAvaliacao::isOpen() )
      <div class="card">
        <div class="card-header bg-titulo text-uppercase text-center">
          <h3>
            {{ empty($adpe)?'Nova GDE':'Edição de GDE' }}
          </h3>
          </div>
        <div class="card-body">
          <form 
            class="" 
            action="{{ empty($adpe)?route('adpe-store'):route('adpe-update') }}" 
            method="post"
          >
            @csrf
            <input 
              type="hidden" 
              name="id" 
              value="{{ empty($adpe) ? '' : $adpe->id }}"
            />
            <div class="row justify-content-md-center">
              <div class="col-md-12">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Titulo:</label>
                  <div class="input-group">
                    <input
                      class="form-control" 
                      name="titulo" 
                      value="{{ empty($adpe) ? '' : $adpe->titulo }}" 
                      type="text" 
                      autocomplete="false" 
                      data-inputmask-alias="datetime" 
                      data-inputmask-inputformat="dd/mm/yyyy" 
                      data-mask
                      required
                    />
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>

              <div class="col-md-6">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Data Inicio:</label>
                  <div class="input-group">
                    <input 
                      class="form-control" 
                      name="data_inicio"
                      value="{{ empty($adpe)?'':$adpe->data_inicio->format('Y-m-d') }}" 
                      type="date" 
                      autocomplete="false" 
                      data-inputmask-alias="datetime" 
                      data-inputmask-inputformat="dd/mm/yyyy" 
                      data-mask
                      required 
                    />
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>

              <div class="col-md-6">
                <!-- Date dd/mm/yyyy -->
                <div class="form-group">
                  <label>Data Final:</label>
                  <div class="input-group">
                    <input 
                      class="form-control" 
                      value="
                        {{ 
                          empty($adpe) ? '' : $adpe->data_final->format('Y-m-d') 
                        }}
                      " 
                      name="data_final" 
                      type="date" 
                      autocomplete="false" 
                      data-inputmask-alias="datetime" 
                      data-inputmask-inputformat="dd/mm/yyyy" 
                      data-mask
                      required 
                    />
                  </div>
                  <!-- /.input group -->
                </div>
                <!-- /.form group -->
              </div>

              <div class="col-md-12 ml-2">
                <button 
                  class="btn btn-salvar float-left" 
                  name="button"
                  type="submit" 
                >
                  <span class="font-weight-bold">Salvar</span>
                </button>
                <a 
                  class="btn btn-cancelar float-left ml-1" 
                  href="{{ URL::previous() }}"
                >
                  <span class="font-weight-bold">Cancelar</span>
              </a>
            </div>
          </form>
        </div>
      </div>
  @else

  @extends('adpe.adpe-page')

    @section('content')


      <div class="card">
        <div class="card-header bg-titulo text-uppercase text-center">
          <h3>Não é possível criar uma GDE com outra em aberto</h3>
        </div>

        <div class="card-body text-center">
          <p class="mb-2" style="font-size: 1.1rem;">
              Não é possível criar uma nova GDE enquanto houver uma GDE em aberto.
          </p>
          <p class="text-muted mb-2">
              Para adicionar uma nova GDE, você deve primeiro finalizar ou fechar a GDE atual.
          </p>
          <p class="text-muted mb-2">
              Volte para a página anterior e clique no ícone <i class="fas fa-folder"></i> "Fechar GDE" correspondente à GDE em aberto.
          </p>
          <p class="text-muted">
              Somente após fechar a GDE existente será possível criar uma nova.
          </p>
          <a href="{{ URL::previous() }}" class="btn btn-primary mt-3">
              <i class="fa fa-arrow-left mr-2"></i> Voltar
          </a>
        </div>
      </div>

    @stop
  @endif
</div>

@stop
