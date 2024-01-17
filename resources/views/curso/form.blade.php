
@extends('sgd-page')

@section('content_header')
    <h1>Curso <small></small></h1>
@stop

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
  </div>
</div>

  <div class="card">
    <div class="card-header">
      Dados do curso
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

    <div class="card-body">

      <form method="post" action="{{ route('store-curso') }}">
          @method('POST')
          @csrf

          <div class="row">

            <div class="form-group col-md-4">
              <label for="nome" class="col-sm-12 control-label">Curso</label>
              <div class="col-sm-12">
                <input required type="text" class="form-control" id="titulo" name="titulo" placeholder="Nome do curso Ex: CFSd 2020" value="{{ $curso->titulo }}">
              </div>
            </div>

            <div class="form-group col-md-2">
              <label for="nome" class="col-sm-12 control-label">Quantidade de Turmas</label>
              <div class="col-sm-12">
                <input required type="number" class="form-control" id="qtd_pelotoes" name="qtd_pelotoes" placeholder="Quantidade de turmas do curso" value="{{ $curso->pelotoes->count() > 0?$curso->pelotoes->count() -1 : 0 }}">
              </div>
            </div>

            <div class="form-group col-md-6">
              <label for="nome" class="col-sm-12 control-label">Descrição</label>
              <div class="col-sm-12">
                <input required type="text" class="form-control" id="descricao" name="descricao" placeholder="Descrição, ex: Curso de formação de soldados 2020 RMBH" value="{{ $curso->descricao }}">
              </div>
            </div>


          <div class="box-footer">
            <!-- <a href="{{ route('users') }}" class="btn btn-default">Cancelar</a> -->
            <button type="submit" class="btn btn-primary">Salvar</a>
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
