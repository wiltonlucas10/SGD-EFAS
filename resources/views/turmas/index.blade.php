@extends('sgd-page')
@section('title', 'Minhas turmas')

@section('content_header')
  <div style="text-align:end; margin-right: 7px;">
    <a href="{{ route('home') }}">
      <button class="btn btn-primary">Voltar</button>
    </a>  
  </div>
@stop

@section('content')
<div style="margin-top: 2rem;" class="row">
  <!-- Exibe link das turmas -->
  @foreach($user->militar->responsavel_pelotoes as $p)
  <div class="col-lg-3 col-6">
    <div 
      style="
        margin:0 0px 25px 0px;
        padding-right:0px;
        padding-left:0px;
        box-shadow: 5px 5px 5px #777;
      "
    >
      <a href="{{ route('turma', [$p->pelotao->id]) }}">
        <div class=""
          style="
            background-image:url('{{asset('/img/modelo-2.png') }}'); 
            background-repeat: no-repeat;height: 150px; 
            background-position: center;
            background-size: cover"
          >
          <span class="" 
            style="position:absolute; margin-top:70px; margin-left:30%"
          >
            <h3 
              style="
                color:white; 
                font-weight:bold;
                text-shadow: 5px 5px 5px #000;
              "
            >
              {{ $p->pelotao->titulo }}
            <h3>
          </span>
        </div>
      </a>
    </div>
  </div>
  @endforeach
  <!-- Fim link das turmas -->
</div>
@stop