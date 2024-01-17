@extends('adpe.adpe-page')

@section('css2')
  <style media="screen">
    table thead tr th{
      text-transform: uppercase;
    }
    table tbody tr td{
      text-align: left;
      height: 10px !important;
      padding: 0px !important;
    }
  </style>
@stop


@section('content')
@if($adpe->status == 'revisao')
  @include('adpe.revisao')
@endif
<div class="row">
  <div class="col-sm-12 col-md-10">
  </div>
  <div class="col-sm-12 col-md-2 ">
    <a class="btn btn-primary float-right" href="{{ route('adpe-cas', $adpe->id) }}">Voltar</a>
  </div>
</div>
<br>
  <div class="row  justify-content-md-center">

    <div class="row  justify-content-md-center">

      <div class="col-md-12">
        <div class="card">
          <div class="card-header" style="background-color:{{ $ca->color }}; color:{{ $ca->text_color }}">
            <div class="card-title">
                {{ $ca->titulo }} - {{ $campoAvaliado->titulo }}
            </div>
          </div>
          <div class="card-body">
            <table>
              <thead>
                <tr>
                  <th>Militar</th>
                  <th>Quantidade</th>
                </tr>
              </thead>
              <tbody>
                @forelse($militares as $m)
                  <tr>
                      <td> <a href="{{ route('adpe-discente', array($adpe->id, $m->militar_id)) }}">{{ $m->nome_completo }}</a> </td> <td style="text-align:right">{{ $m->qtd }}</td>
                    @empty
                      <td colspan="2"> Nenhum militar avaliado </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>

@stop
