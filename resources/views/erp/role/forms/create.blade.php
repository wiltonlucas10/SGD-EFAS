
@extends('sgd-page')


@section('content')
  <div class="card">
    <div class="card-header bg-primary">
      <h3 class="text-center text-uppercase font-weight-bold">
        Adicionar nova Função
      </h3>
    </div>
  </div>

<div class="card">
  <div class="card-body">
    <form method="post" action="{{ route('store-role') }}">
        @method('POST')
        @csrf
        <div class="box-body">

          <div class="form-group">
            <label for="nome" class="control-label">Label</label>
            <div class="col-sm-12">
              <input type="text" class="form-control" name="label" placeholder="Label">
            </div>
          </div>

          <div class="form-group">
            <label for="nome" class="control-label">Descrição</label>
            <div class="col-sm-12">
              <input type="text" class="form-control" name="description" placeholder="Breve descrição">
            </div>
          </div>

        </div>
        <div class="box-footer">
          <a href="{{ route('roles') }}" class="btn btn-cancelar mr-2">Cancelar</a>
          <button type="submit" class="btn btn-salvar">Salvar</a>
        </div>
    </form>
  </div>
</div>
@stop

@section('js')
<script type="text/javascript">
$(document).ready(function() {

});
</script>
@stop
