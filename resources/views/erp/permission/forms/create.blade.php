
@extends('sgd-page')

@section('content_header')
    <h1>Permissão <small>Nova</small></h1>
@stop

@section('content')
  <div class="box">
    <div class="box-header">
      Dados da nova permissão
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
    <form method="post" action="{{ route('store-permission') }}">
        @method('POST')
        @csrf
        <div class="box-body">
          <div class="form-group col-md-8">
            <label for="nome" class="col-sm-2 control-label">Label</label>
            <div class="col-sm-10">
              <input type="nome" class="form-control" name="label" placeholder="Nome">
            </div>
          </div>

          <div class="form-group col-md-8">
            <label for="nome" class="col-sm-2 control-label">Descricao</label>
            <div class="col-sm-10">
              <input type="nome" class="form-control" name="descricao" placeholder="Breve descrição">
            </div>
          </div>

          <div class="form-group col-md-8">
            <label for="nome" class="col-sm-2 control-label">Name</label>
            <div class="col-sm-10">
              <input type="nome" class="form-control" name="name" placeholder="Nome">
            </div>
          </div>

        </div>
        <div class="box-footer">
          <a href="{{ route('permissions') }}" class="btn btn-default">Cancelar</a>
          <button type="submit" class="btn btn-default">Salvar</a>
        </div>
    </form>
  </div>

@stop

@section('js')
<script type="text/javascript">
$(document).ready(function() {

});
</script>
@stop
