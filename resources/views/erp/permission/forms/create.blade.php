
@extends('sgd-page')

@section('content_header')
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div>
  @endif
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
  <div class="row d-flex justify-content-center">
    <div class="card w-50">
      <div class="card-header bg-primary">
        <h3 class="text-center text-uppercase font-weight-bold">
          adicionar nova permissão
        </h3>
      </div>
    
      <div class="card-body">
        <form 
          id="form_nova_permissao" 
          method="POST" 
          action="{{ route('store-permission') }}"
        >
          @method('POST')
          @csrf
          <div class="form-group">
            <label for="input_titulo" class="text-uppercase font-weight-bold mb-0">
              título
            </label>
            <input 
              class="form-control" 
              id="input_titulo" 
              name="label"
              type="text"  
            />
            <small id="info_titulo" class="form-text text-muted">
              Digite o título da permissão.
            </small>

          </div>

          <div class="form-group">
            <label for="input_permissao" class="text-uppercase font-weight-bold mb-0">
              permissão
            </label>
            <input
              class="form-control"
              id="input_permissao"  
              name="name" 
              type="nome" 
            />
            <small id="info_permissao" class="form-text text-muted">
              Digite o nome da permissão.
            </small>
          </div>

          <div class="form-group">
            <label for="nome" class="text-uppercase font-weight-bold mb-0">
              Descrição
            </label>
            <input
              class="form-control"
              id="input_descricao" 
              name="descricao"  
              type="nome" 
            />
            <small id="info_descricao" class="form-text text-muted">
              Digite a descrição da permissão.
            </small>
          </div>
        </form>
      </div>
      <div class="card-footer d-flex justify-content-center">
        {{-- <a href="{{ route('permissions') }}" class="btn btn-primary">Cancelar</a> --}}
        <button class="btn btn-primary px-5" form="form_nova_permissao" type="submit">
          Salvar
        </button>
      </div>
    
    </div>
  </div>

@stop

@section('js')
<script type="text/javascript">
$(document).ready(function() {

});
</script>
@stop
