@extends('adpe.adpe-page')

@section('content')

<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('adpes') }}">Voltar</a>
  </div>
  <br>
  <br>
</div>

  <div class="card">
    <div class="card-header" style="background-color:#616161 ;color:#FFF">
      <span class="card-title" >Configurações</span>
    </div>
    <div class="card-body">
      <table class="table">
        <thead>
          <tr>
            <th>Parâmetro</th>
            <th>Descrição</th>
            <th>Valor</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($settings as $s)
          <tr>
            <td>{{ $s->titulo }}</td>
            <td>{{ $s->descricao }}</td>
            <td>{{ $s->valor }}</td>
            <td></td>
          </tr>
          @empty
            <tr>
              <td colspan="4"></td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@stop
