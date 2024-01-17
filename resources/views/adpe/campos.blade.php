@extends('adpe.adpe-page')

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
  </div>
  <br>
  <br>
</div>

  <div class="card">
    <div class="card-header" style="background-color:#1b5e20;color:#FFF">
      <span class="card-title" >Itens Avaliados</span>
    </div>
    <div class="card-body">

      <div class="col-12 col-sm-6 col-md-12">
          <a class="btn btn-success float-right" href="{{ route('adpe-campos-create') }}"><i class="fas fa-plus"></i></a>
      </div>
      <table class="table">
        <thead>
          <tr>
            <th>Item</th>
            <th>Descrição</th>
            <th>Pontuação</th>
            <th>Tipo Item</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($campos as $c)
          <tr>
            <td>{{ $c->titulo }}</td>
            <td>{{ $c->descricao }}</td>
            <td>{{ $c->pontuacao }}</td>
            <td>{{ $c->type }}</td>
            <td></td>
          </tr>
          @empty
            <tr>
              <td colspan="5"></td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@stop
