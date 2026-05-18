@extends('sgd-page')

  @section('content_header')

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
        </ul>
      </div><br/>
    @endif

    @if(session()->get('success'))
      <div class="alert alert-success">
        {{ session()->get('success') }}
      </div><br/>
    @endif

   
    <br>
    <div class="d-flex justify-content-between">
      <div>
        <a href="{{ url()->previous() }}" >
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
        </a>  
      </div>
    </div>
  @stop

@section('content')

<div class="row justify-content-md-center">
  <div class="card w-50" >
    <div 
      class="
        card-header 
        bg-primary 
        text-uppercase 
        d-flex justify-content-center
      "
      >
      <h3 class="m-0">Solicitação de Viagem</h3>
    </div>
  <div class="card-body">

      <form 
        action="{{ route('store-viagem') }}" 
        id="solicitacao-viagem" 
        method="post"
      >
        @method('POST')
        @csrf

        <div class="row justify-content-md-center">
          <div class="col-md-6">
            <!-- Date dd/mm/yyyy -->
            <div class="form-group">
              <label>Data Ida:</label>
              <div class="input-group">
                <input 
                  required 
                  name="data_ida" 
                  type="date" 
                  class="form-control" 
                  autocomplete="false" 
                  data-inputmask-alias="datetime" 
                  data-inputmask-inputformat="dd/mm/yyyy" 
                  data-mask
                />
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label>Data Volta:</label>
              <div class="input-group">
                <input 
                  required 
                  name="data_volta" 
                  type="date" 
                  class="form-control" 
                  autocomplete="false" 
                  data-inputmask-alias="datetime" 
                  data-inputmask-inputformat="dd/mm/yyyy" 
                  data-mask
                >
              </div>
            </div>
          </div>
        </div>

        <div class="row justify-content-md-center">
          <div class="col-md-8">
            <div class="form-group">
              <label>Endereço:</label>
              <div class="input-group">
                <input 
                  required 
                  name="endereco" 
                  type="text" 
                  class="form-control" 
                  autocomplete="false" 
                  placeholder="Digite o logradouro, n°"
                />
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>Bairro:</label>
              <div class="input-group">
                <input 
                  required 
                  name="bairro" 
                  type="text" 
                  class="form-control" 
                  autocomplete="false" 
                  placeholder="Digite o Bairro"
                />
              </div>
            </div>
          </div>
        </div>

        <div class="row justify-content-md-center">
          <div class="col-sm-12 col-md-6">
            <div class="form-group">
              <label>Estado:</label>
              <div class="input-group">
                <select class="custom-select" id="estados" name="estado_id">
                  @forelse($estados as $estado)
                    <option 
                      value="{{$estado->id}}" 
                      @if($estado->id == 11) 
                        selected 
                      @endif
                    >
                      {{ $estado->nome }}
                    </option>
                  @empty
                    <option value="0">Nenhum estado disponível</option>
                  @endforelse
                  </select>
                </div>
              </div>
            </div>
            <div class="col-sm-12 col-md-6">
              <div class="form-group">
                <label>Cidade:</label>
                <div class="input-group">
                  <select 
                    class="custom-select" 
                    id="cidades" 
                    name="cidade_id" 
                    required
                  >
                    <option value="0" disabled selected>
                      Selecione a cidade
                    </option>
                    @forelse($cidades as $cidade)
                      <option 
                        value="{{$cidade->id}}" 
                          @if($cidade->id == 11) 
                            selected 
                          @endif
                      >
                        {{ $cidade->nome }}
                      </option>
                    @empty
                      <option value="0" selected>
                        Nenhum estado disponível
                      </option>
                    @endforelse
                  </select>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="row justify-content-md-center">
          <div class="col-md-4 col-sm-12">
            <button 
              type="submit" 
              class="btn btn-primary mb-2" 
              style="min-width:100%" 
              name="solicitar"
            >
              Solicitar
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('js')
  <script type="text/javascript">
    $(document).ready(function(){
      $(function($){
        $('#solicitacao-viagem').submit(function(e){
          if(
            $("#estados option:selected").val() == 0 || 
            $("#cidades option:selected").val() == 0
          ){
            e.preventDefault();
            return false;
          }
          console.log("fail");
          return true;
        });

        $('#estados').on('change', function(){
          $.post('{{ route("json-cidades") }}', {
            "_token": "{{ csrf_token() }}",
            'estado_id': $("#estados option:selected").val()
          }, function(retorno){
            var json = JSON.parse(retorno);
            var select = "";
            $(json).each(function(item, key){
              console.log(key);
              select += "<option value=\""+key.id+"\">"+key.nome+"</option>";
            });
            select += "<option value=\"0\">Selecione a cidade...</option>";
            $('#cidades').html(select);
          }, 'html');
        });
      });
    })
  </script>
@stop
