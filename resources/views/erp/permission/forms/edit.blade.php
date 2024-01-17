
@extends('sgd-page')

@section('title', 'ERP')

@section('content_header')
    <h1>Permissão <small>{{$permission->name}}</small></h1>
@stop

@section('content')
  <div class="box">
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
              <input type="text" class="form-control" name="description" placeholder="Breve descrição" value="{{ $permission->description }}">
            </div>
          </div>
        </div>
        <div class="box-footer">


          <a href="{{ route('permissions') }}" class="btn btn-default">Cancelar</a>
          <button type="submit" class="btn btn-default">Salvar</button>

        </div>
    </form>

    <!-- @can('delete-permission')
    <form id="delete" action="{{ route('delete-permission', $permission->id)}}" method="post">
      @csrf
      @method('DELETE')
      <a class="btn btn-danger delete"><span class="fas fa-trash fa-lg"></span></a>
    </form>
    @endcan -->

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
