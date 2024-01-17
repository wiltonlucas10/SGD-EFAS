
@extends('sgd-page')

@section('content_header')
    <h1>Militar <small>{{$user->name}}</small></h1>
@stop

@section('content')
  <div class="box">
    <div class="box-header">
      Dados do Militar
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
    <form method="post" action="{{ route('create-user') }}">
        @method('PATCH')
        @csrf
        <div class="box-body">
          <div class="form-group col-md-8">
            <label for="nome" class="col-sm-2 control-label">Nome</label>
            <div class="col-sm-10">
              <input type="nome" class="form-control" id="nome" name="nome" placeholder="Nome" value="{{ $user->name }}">
            </div>
          </div>

          <div class="form-group col-md-8">
            <label for="nro_policia" class="col-sm-4 control-label">Número de Polícia</label>
            <div class="col-sm-10">
              <input type="text" class="form-control" id="nro_policia" name="nro_policia" placeholder="Número de Polícia" value="{{ $user->nro_policia }}">
            </div>
          </div>
          <div class="form-group col-md-8">
            <label for="roles[]" class="col-sm-2 control-label">Funções</label>
            <div class="col-md-10">
              <select class="js-roles form-control" name="roles[]" id="roles[]" multiple="multiple" data-placeholder="Selecione as funções do Militar.">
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


          <div class="form-group col-md-8">
            <label for="senha" class="col-sm-2 control-label">Senha</label>
            <div class="col-sm-10">
              <input type="password" class="form-control" id="senha" name="senha" placeholder="Senha" value="{{ $user->senha }}">
            </div>
          </div>
        </div>
        <div class="box-footer">
          <a href="{{ route('users') }}" class="btn btn-default">Cancelar</a>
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
