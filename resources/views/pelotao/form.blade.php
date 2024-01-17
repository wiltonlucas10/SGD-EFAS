
@extends('sgd-page')

@section('content_header')
    <h1>Pelotao <small></small></h1>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
        </ul>
      </div><br />
    @endif
    @if(session()->get('success'))
      <div class="alert alert-success">
        {{ session()->get('success') }}
      </div><br />
    @endif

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
      Dados do pelotao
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

      <form method="post" action="{{ is_null($pelotao->id)?route('store-pelotao'):route('update-pelotao') }}">
          @method('POST')
          @csrf
          <input type="hidden" name="pelotao_id" value="{{ $pelotao->id }}">
          <div class="row">

            <div class="form-group col-md-4">
              <label for="nome" class="col-sm-12 control-label">Pelotao: </label>
              <div class="col-sm-12">
                <input required @if($pelotao->titulo == 'ADM') type="text" disabled @else type="number" @endif class="form-control" id="titulo" name="titulo" placeholder="Numero do pelotao / turma" value="{{ ($pelotao->titulo == 'ADM')?$pelotao->titulo:substr($pelotao->titulo, -2) }}">
              </div>
            </div>

            <div class="form-group col-md-4">
              <label for="nome" class="col-sm-12 control-label">Cia / Corpo de alunos</label>
              <div class="col-sm-12">
                <select required type="text" class="form-control" id="ca" name="ca" placeholder="Selecione..." value="{{ $pelotao->descricao }}">
                  @forelse($cas as $c)
                    <option value="{{ $c->id }}" @if($pelotao->c_a_id == $c->id) selected @endif>{{ $c->titulo }}</option>
                  @empty
                    <option value="">Nenhum CA cadastrado</option>
                  @endforelse
                </select>
              </div>
            </div>

            <div class="form-group col-md-4">
              <label for="nome" class="col-sm-12 control-label">Curso</label>
              <div class="col-sm-12">
                <select required type="text" class="form-control" id="curso" name="curso" placeholder="Selecione..." value="{{ $pelotao->descricao }}">
                  @forelse($cursos as $c)
                    <option value="{{ $c->id }}" @if($pelotao->curso_id == $c->id) selected @endif>{{ $c->titulo }}</option>
                  @empty
                    <option value="">Nenhum CA cadastrado</option>
                  @endforelse
                </select>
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
