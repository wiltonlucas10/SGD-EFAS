@extends('adpe.adpe-page')

@section('content')

<div class="row">
  
  <div class="col-sm-10 col-md-2 mb-2">
    <a 
      class="btn btn-primary float-left" 
      href="{{ route('adpes') }}"
    >
      <i class="fa fa-arrow-left mr-2"></i>
      <span class="font-weight-bold">Voltar</span>
    </a>
  </div>
  <br>
  <br>
</div>

  <div class="card">
    <!-- 
      Trabalhar a ideia do gradiente para as cores heráldicas 
      style="background: linear-gradient(to right, blue, yellow, red);
    -->
    <div class="card-header bg-primary">
      <span class="card-title font-weight-bold text-uppercase text-white">
        Configurações
      </span>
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
