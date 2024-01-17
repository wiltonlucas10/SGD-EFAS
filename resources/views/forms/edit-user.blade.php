
@extends('sgd-page')

@section('content_header')
    <h1>Usuário <small>{{$user->name}}</small></h1>
@stop

@section('content')
  <div class="box">
    <div class="box-header">
      Dados do usuário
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
    <form method="post" action="{{ route('update-user', $user->id) }}">
        @method('PATCH')
        @csrf
        <div class="box-body">
          <div class="form-group col-md-8">
            <label for="nome" class="col-sm-2 control-label">Nome</label>
            <div class="col-sm-10">
              <input type="nome" class="form-control" id="nome" name="nome" placeholder="Nome" value="{{ $user->nome }}">
            </div>
          </div>

          <div class="form-group col-md-8">
            <label for="roles[]" class="col-sm-2 control-label">Funções</label>
            <div class="col-md-10">
              <select class="js-roles form-control" name="roles[]" id="roles[]" multiple="multiple" data-placeholder="Selecione as funções do usuário.">
                @forelse($roles as $role)
                  @if($user->roles->contains('id', $role->id))
                    <option value="{{ $role->id }}" selected>{{ $role->label }}</option>
                  @else
                    <option value="{{ $role->id }}">{{ $role->label }}</option>
                  @endif
                @empty
                <option value="0" disabled>Nenhuma função disponível</option>
                @endforelse
              </select>
            </div>
          </div>
        </div>
        <div class="box-footer">
          <a href="{{ URL::previous() }}" class="btn btn-default">Cancelar</a>
          <button type="submit" class="btn btn-default">Salvar</a>
        </div>
    </form>
  </div>

@stop

@section('js')
<script type="text/javascript">
$(document).ready(function() {
    $('.js-roles').select2();

});
</script>
@stop
