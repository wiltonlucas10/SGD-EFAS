@extends('sgd-page')

@section('content')


<div class="row mb-3">
  <div class="col-12 d-flex justify-content-start">
    <a href="{{route('imports')}}" class="btn btn-primary font-weight-bold">
      <i class="fa fa-arrow-left mr-2"></i> Voltar
    </a>
  </div>
</div>

<div class="card shadow border-0">
  <div class="card shadow border-0">
  <div class="card-header bg-primary text-white">
    <h3 class="text-center text-uppercase font-weight-bold mb-0">
      Importação de dados - militares
    </h3>
  </div>
  </div>

  <div class="card-body bg-light">
    <form class="form" action="{{ route('import-militares') }}" method="post" enctype="multipart/form-data">
      @csrf
      <div class="form-group">
        <label for="curso" class="font-weight-bold text-dark">Selecione o Curso</label>
        <select class="form-control form-control-lg" name="curso" id="curso" required>
          @forelse(\App\Curso::all() as $c)
            <option value="{{ $c->id }}">{{ $c->titulo }}</option>
          @empty
            <option value="" disabled>Nenhum curso cadastrado</option>
          @endforelse
        </select>
      </div>

      <div class="form-group">
        <label for="role" class="font-weight-bold text-dark">Tipo de Permissão dos Militares</label>
        <select name="role" class="form-control form-control-lg" id="role" required>
          @forelse(\App\Role::all() as $r)
            <option value="{{ $r->id }}">{{ $r->label }}</option>
          @empty
            <option value="" disabled>Nenhuma função cadastrada</option>
          @endforelse
        </select>
      </div>

      <div class="form-group">
        <label for="csv" class="font-weight-bold text-dark">Selecione o Arquivo .CSV</label>
        <input required name="csv" type="file" class="form-control-file form-control-lg" id="csv" accept=".csv">
        <small class="form-text text-muted">Somente arquivos no formato .CSV são aceitos.</small>
      </div>

      <div class="form-group mt-4">
        <button type="submit" class="btn btn-success btn-lg btn-block font-weight-bold">
          <i class="fa fa-upload mr-2"></i> Importar Dados
        </button>
      </div>
    </form>
  </div>
</div>
@stop
