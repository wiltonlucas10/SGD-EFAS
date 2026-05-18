
@extends('sgd-page')

@section('title', 'ERP')

@section('content_header')
  {{-- <h1>Permissão <small>{{$permission->name}}</small></h1> --}}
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
          editar permissão - <small>{{$permission->name}}</small>
        </h3>
      </div>
    
      <div class="card-body">
        <form 
          id="form_nova_permissao" 
          method="POST" 
          action="{{ route('update-permission', $permission->id) }}"
        >
          @method('PATCH')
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
              value="{{ $permission->label }}"  
            />
            {{-- <small id="info_titulo" class="form-text text-muted">
              Digite o título da permissão.
            </small> --}}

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
              value="{{ $permission->name }}" 
            />
            {{-- <small id="info_permissao" class="form-text text-muted">
              Digite o nome da permissão.
            </small> --}}
          </div>

          <div class="form-group">
            <label for="nome" class="text-uppercase font-weight-bold mb-0">
              Descrição
            </label>
            <input
              class="form-control"
              id="input_descricao" 
              name="description"  
              type="nome"
              value="{{ $permission->description }}" 
            />
            {{-- <small id="info_descricao" class="form-text text-muted">
              Digite a descrição da permissão.
            </small> --}}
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








{{-- ----------------------------------------------- --}}
  {{-- <div class="box">
    <div class="box-header">
      Dados da permissão
      @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
          </ul>
        </div><br />
      @endif
    </div>
    <form method="post" action="{{ route('update-permission', $permission->id) }}">
        @method('PATCH')
        @csrf
        <div class="box-body">
          <div class="form-group col-md-8">
            <label for="name" class="col-sm-2 control-label">Label</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" name="label" placeholder="Label" value="{{ $permission->label }}">
            </div>
          </div>

          <div class="form-group col-md-8">
            <label for="label" class="col-sm-2 control-label">Name</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" name="name" placeholder="Ex: read-permission" value="{{ $permission->name }}">
            </div>
          </div>

          <div class="form-group col-md-8">
            <label for="description" class="col-sm-2 control-label">Description</label>
            <div class="col-sm-10">
              <input 
                type="text" 
                class="form-control" 
                name="description" 
                placeholder="Breve descrição" 
                value="{{ $permission->description }}"
              >
            </div>
          </div>
        </div>
        <div class="box-footer">


          <a href="{{ route('permissions') }}" class="btn btn-default">Cancelar</a>
          <button type="submit" class="btn btn-default">Salvar</button>

        </div>
    </form> --}}

    {{-- @can('delete-permission')
    <form id="delete" action="{{ route('delete-permission', $permission->id)}}" method="post">
      @csrf
      @method('DELETE')
      <a class="btn btn-danger delete"><span class="fas fa-trash fa-lg"></span></a>
    </form>
    @endcan  --}}

  </div>

@stop

@section('js')
<script>
$(document).ready(function() {

  $('.delete').click(function(e){
        e.preventDefault() // Don't post the form, unless confirmed
        if (confirm('Tem certeza que quer excluir esta permissão?')) {
            // Post the form
            $(e.target).closest('form').submit() // Post the surrounding form
        }
    });

});
</script>
@stop
