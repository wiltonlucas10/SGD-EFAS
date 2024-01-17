
@extends('sgd-page')

@section('content_header')
    <h1>Função <small>{{$role->name}}</small></h1>
@stop

@section('content')
  <div class="box">
    <div class="box-header">
      Dados da função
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
    <form method="post" action="{{ route('update-role', $role->id) }}">
        @method('PATCH')
        @csrf
        <div class="box-body">
          <div class="form-group col-md-8">
            <label for="label" class="col-sm-2 control-label">Label</label>
            <div class="col-sm-10">
              <input type="text" class="form-control"name="label" placeholder="label" value="{{ $role->label }}">
            </div>
          </div>

          <div class="form-group col-md-8">
            <label for="description" class="col-sm-2 control-label">Descrição</label>
            <div class="col-sm-10">
              <input type="text" class="form-control"name="description" placeholder="description" value="{{ $role->description }}">
            </div>
          </div>


          <div class="form-group col-md-8">
            <label for="roles[]" class="col-sm-2 control-label">Permissões</label>
            <div class="col-md-10">
              <select class="js-roles form-control" name="permissions[]" multiple="multiple" data-placeholder="Selecione as permissões da função.">
                @forelse($permissions as $permission)
                  @if($role->permissions->contains('id', $permission->id))
                    <option value="{{ $permission->id }}" selected>{{ $permission->label }}</option>
                  @else
                    <option value="{{ $permission->id }}">{{ $permission->label }}</option>
                  @endif
                @empty
                <option value="0" disabled>Nenhuma função disponível</option>
                @endforelse
              </select>
            </div>
          </div>

        </div>
        <div class="box-footer">
          <a href="{{ route('roles') }}" class="btn btn-default">Cancelar</a>
          <button type="submit" class="btn btn-default">Salvar</a>
        </div>
    </form>
  </div>

@stop
@section('plugins.Select2', true)
<!-- @section('js')
<script>
    $(document).ready(function() {
        $('.js-roles').select2();
    });
</script>
@stop -->
