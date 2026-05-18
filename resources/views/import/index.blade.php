@extends('sgd-page')

@section('content')
<div class="row mb-3">
  <div class="col-12 d-flex justify-content-start">
    <a href="{{ route('home') }}" class="btn btn-primary font-weight-bold">
      <i class="fa fa-arrow-left mr-2"></i> Voltar
    </a>
  </div>
</div>

<div class="card shadow">
  <div class="card-header bg-primary text-white">
    <h3 class="text-center text-uppercase font-weight-bold mb-0">
      Importação de Dados
    </h3>
  </div>

  <div class="card-body bg-light">
    <div class="row">
      <!-- Militares -->
      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-center">
            <div class="mb-3">
              <i class="fas fa-user-friends fa-3x text-success"></i>
            </div>
            <h5 class="font-weight-bold text-dark">Militares</h5>
            <p class="text-muted small">Baixe o modelo e importe seus dados</p>
            <a href="{{ asset('arquivos/import-modelo-militares.csv') }}" class="btn btn-outline-success btn-lg btn-block mb-2">
              <i class="fa fa-file-csv mr-2"></i> Baixar Modelo
            </a>
            <a href="{{ route('import-militares') }}" class="btn btn-success btn-lg btn-block">
              <i class="fa fa-upload mr-2"></i> Importar Dados
            </a>
          </div>
        </div>
      </div>
      <!-- Fim Militares -->
    </div>
  </div>
</div>
@stop
