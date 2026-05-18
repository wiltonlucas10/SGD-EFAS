
@extends('sgd-page')


@section('content')

<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ url()->previous() }}" >
          <button 
            class="btn btn-primary font-weight-bold" 
          >
            <i class="fa fa-arrow-left mr-2"></i> Voltar
          </button>
    </a>
  </div>
</div>
<br>
<div class="card-header bg-primary">
    <h3 class="text-center text-uppercase font-weight-bold">
      Adicionar Novo Curso
    </h3>
</div>
<div>
  <div class="card">

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
          </ul>
        </div>
      @endif

    <div class="card-body">

      <form method="post" action="{{ route('store-curso') }}">
          @method('POST')
          @csrf

          <div class="row">

            <div class="form-group col-md-4">
              <label for="nome" class="col-sm-12 control-label">Curso</label>
              <div class="col-sm-12">
                <input required type="text" class="form-control" id="titulo" name="titulo" placeholder="Nome do curso Ex: CFS 2025" value="{{ $curso->titulo }}">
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
                <input required type="text" class="form-control" id="descricao" name="descricao" placeholder="Descrição, ex: Curso de formação de Sargentos" value="{{ $curso->descricao }}">
              </div>
            </div>


            <div class="box-footer ml-3">
                <button type="reset" class="btn btn-cancelar mr-2">Limpar</button>
                <button type="submit" class="btn btn-salvar">Salvar</button>
            </div>
      </form>

    </div>
  </div>
</div>
@stop

<script type="text/javascript">


$(document).ready(function() {


});
</script>
