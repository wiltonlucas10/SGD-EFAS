@extends('sgd-page')

@section('content')
  <div class="card" style="background-color:#CCC">
    <div class="card-header" style="background-color:#1b5e20;color:#FFF">
      <div class="card-title">
        Importação de dados Militares
      </div>
    </div>
    <div class="card-body">

      <div class="row">
        <!-- Inicio Turmas -->
        <form class="form" action="{{ route('import-militares') }}" method="post" enctype="multipart/form-data">
          @csrf
          <div class="form-group">
            <label for="curso">SELECIONE O CURSO</label>
            <select class="form-control" name="curso" id="curso">
              @forelse(\App\Curso::all() as $c)
                <option value="{{ $c->id }}">{{ $c->titulo }}</option>
              @empty
                <option value="" disabled>Nenhum curso cadastrado</option>
              @endforelse
            </select>
          </div>

          <div class="form-group">
            <label for="role">SELECIONE O TIPO DE PERMISSÃO DOS MILITARES IMPORTADOS</label>
            <select name="role" class="form-control" id="role">
              @forelse(\App\Role::all() as $r)
                <option value="{{ $r->id }}">{{ $r->label }}</option>
              @empty
                <option value="" disabled>Nenhuma função cadastrada</option>
              @endforelse
            </select>
          </div>

          <div class="form-group">
            <label for="csv">SELECIONE O ARQUIVO .CSV</label>
            <input required name="csv" type="file" class="form-control-file" id="csv">
          </div>

          <div class="form-group">
            <button type="submit" class="btn btn-primary" name="button">Importar Dados</button>
          </div>
        </form>

      </div>

    </div>
  </div>
@stop
