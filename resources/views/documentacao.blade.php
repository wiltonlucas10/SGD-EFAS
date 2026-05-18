@extends('sgd-page')

@section('title', 'Documentação do Sistema')

@section('content')

<div class="row">
  <div class="col-12 d-flex justify-content-between">
    <a href="{{ url()->previous() }}">
      <button class="btn btn-primary font-weight-bold">
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </button>
    </a>
  </div>
</div>
<br>

<div class="card">
  <div class="card-header bg-primary">
    <h3 class="text-center text-uppercase font-weight-bold text-white">
      Documentação do Sistema
    </h3>
  </div>

  <div class="card-body">
  <div class="row">

    <!-- Item: Super User -->
    <div class="col-md-6 mb-4">
      <a href="{{ asset('arquivos/manual_superuser.pdf') }}" target="_blank"
         class="d-flex align-items-start p-4 border rounded shadow-sm h-100 text-decoration-none text-dark">
        <img 
          src="{{ asset('img/documentation.png') }}" 
          alt="Ícone" 
          style="width: 50px; height: auto; margin-right: 2rem;" 
          class="mt-1"
        >
        <div>
          <h5 class="mb-1 fw-bold">Manual do Super User</h5>
          <p class="mb-0 text-muted">
            Guia completo para usuários com permissões administrativas no sistema.
          </p>
        </div>
      </a>
    </div>

    <!-- Item: Agente Fiscalizador -->
    <div class="col-md-6 mb-4">
      <a href="{{ asset('arquivos/manual_agente_fiscalizador.pdf') }}" target="_blank"
         class="d-flex align-items-start p-4 border rounded shadow-sm h-100 text-decoration-none text-dark">
        <img 
          src="{{ asset('img/documentation.png') }}" 
          alt="Ícone" 
          style="width: 50px; height: auto; margin-right: 2rem;" 
          class="mt-1"
        >
        <div>
          <h5 class="mb-1 fw-bold">Manual do Agente Fiscalizador</h5>
          <p class="mb-0 text-muted">
            Orientações para agentes que executam fiscalização, monitoria e chefia dos discentes.
          </p>
        </div>
      </a>
    </div>

    <!-- Item: Discente -->
    <div class="col-md-6 mb-4">
      <a href="{{ asset('arquivos/manual_discente.pdf') }}" target="_blank"
         class="d-flex align-items-start p-4 border rounded shadow-sm h-100 text-decoration-none text-dark">
        <img 
          src="{{ asset('img/documentation.png') }}" 
          alt="Ícone" 
          style="width: 50px; height: auto; margin-right: 2rem;" 
          class="mt-1"
        >
        <div>
          <h5 class="mb-1 fw-bold">Manual do Discente</h5>
          <p class="mb-0 text-muted">
            Instruções práticas para os alunos acessarem e utilizarem o sistema.
          </p>
        </div>
      </a>
    </div>

    <!-- Item: Estrutura do Sistema -->
    <div class="col-md-6 mb-4">
      <a href="{{ asset('arquivos/manual_discente.pdf') }}" target="_blank"
         class="d-flex align-items-start p-4 border rounded shadow-sm h-100 text-decoration-none text-dark">
        <img 
          src="{{ asset('img/documentation.png') }}" 
          alt="Ícone" 
          style="width: 50px; height: auto; margin-right: 2rem;" 
          class="mt-1"
        >
        <div>
          <h5 class="mb-1 fw-bold">Estrutura do Sistema</h5>
          <p class="mb-0 text-muted">
            Visão geral dos módulos, fluxos e arquitetura da plataforma.
          </p>
        </div>
      </a>
    </div>

  </div>
</div>

</div>

@stop

