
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

@stop

@section('content')



  @can('create-pelotao')
    <a class="btn btn-default" href="{{ route('new-pelotao') }}">Adicionar novo Pelotão</a>
  @endcan

  <div class="card" >

    <div class="card-body">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Titulo</th>
            <th>Curso</th>
            <th>Corpo de Alunos</th>
          </tr>
        </thead>
        <tbody>
          @forelse(\App\Pelotao::orderby('id', 'desc')->get() as $p)
            <tr>
              <td>{{ $p->id }}</td>
              <td> <a href="{{ route('turma', $p->id )}}">{{ $p->titulo }}</a> </td>
              <td>{{ $p->curso->titulo }}</td>
              <td>{{ $p->ca != null?$p->ca->titulo:'' }}</td>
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
