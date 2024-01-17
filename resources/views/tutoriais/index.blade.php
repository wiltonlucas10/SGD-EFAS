
@extends('sgd-page')
@section('title', 'Tutoriais')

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
  <div class="card">
    <div class="card-header bg-primary">
      <div class="card-title">
        TUTORIAIS
      </div>
    </div>
    <div class="card-body">
      <table class="table table-hover">
        <thead>
          <tr>
            <th></th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($tutoriais as $t)
            <tr>
              <td> <a href="{{ asset('arquivos/tutoriais/'.$t->link)}}" target="_blank"> {{ $t->titulo }} </a></td>
              <td></td>
            </tr>
          @empty
            <tr>
              <td colspan="2">Nenhum Tutorial cadastrado</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
@stop
