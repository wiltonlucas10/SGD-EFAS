
@extends('sgd-page')
@section('title', 'Pelotão')

@section('content_header')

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
  <br>
  <div class="d-flex justify-content-between">
    <div>
      <a 
        class="btn btn-primary font-weight-bold" 
        href="{{ route('home') }}"
      >
        <i class="fa fa-arrow-left mr-2"></i> Voltar
      </a>
    </div>
    <div>
      @can('create-pelotao')
        <a 
          class="btn btn-primary font-weight-bold" 
          href="{{ route('new-pelotao') }}"
        >
          Adicionar novo Pelotão
        </a>
      @endcan
    </div>
  </div>

@stop

@section('content')

  <div class="card" >
    <div class="card-header bg-primary">
      <h4 class="text-center text-uppercase font-weight-bold">
        grupo de usuários
      </h4>
    </div>

    <div class="card-body">
      <table 
        class="table table-striped table-hover"
        width="100%" 
      >
        <thead>
          <tr>
            <th class="text-center text-uppercase">ID</th>
            <th class="text-center text-uppercase">Titulo</th>
            <th class="text-center text-uppercase">Curso</th>
            <th class="text-center text-uppercase">Corpo de Alunos</th>
            <th class="text-center text-uppercase">Visualizar</th>
          </tr>
        </thead>
        <tbody>
          @forelse(\App\Pelotao::orderby('id', 'desc')->get() as $p)
            <tr>
              <td class="text-center text-uppercase">{{ $p->id }}</td>
              <td class="text-center text-uppercase">{{ $p->titulo }}</a> </td>
              <td class="text-center text-uppercase">{{ $p->curso->titulo }}</td>
              <td class="text-center text-uppercase">{{ $p->ca != null?$p->ca->titulo:'' }}</td>
              <td class="d-flex justify-content-center">
                <a 
                  data-toggle="tooltip" 
                  data-placement="top" 
                  title="Visualizar" 
                  href="{{ route('turma', $p->id )}}"
                  class="btn btn-default"
                >
                  <i class="fas fa-eye"></i>
                </a>
              </td>
            </tr>
            @empty
            <tr>
              <p>Nenhuma Turma cadastrada</p>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@stop

@section('plugins.Datatables', true)
