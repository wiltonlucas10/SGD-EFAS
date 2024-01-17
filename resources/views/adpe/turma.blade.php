@extends('adpe.adpe-page')

@section('css2')
  <style media="screen">
    table thead tr th{
      text-transform: uppercase;
    }
    table tbody tr td{
      text-align: center;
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
    <a class="btn btn-primary float-right" href="{{ route('adpe-turmas', $adpe->id) }}">Voltar</a>
  </div>
</div>
<br>
  <div class="row  justify-content-md-center">

    <div class="col-md-11">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title" style="font-weight:bold" > {{ $discentes->first()->pelotao->titulo }}</h3>
        </div>
        <div class="card-body">

            @include('charts.adpe-turmas')
        </div>

      </div>
    </div>
    <div class="cal-md-4">
      <div class="card" >
        <div class="card-header">
          <h3 class="card-title" style="font-weight:bold" > {{ $discentes->first()->pelotao->titulo }}</h3>
        </div>
        <div class="card-body">
          <div class="row">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Classificação</th>
                  <th>Turma</th>
                  <th>Nota</th>
                </tr>
              </thead>
              <tbody>
                @forelse($discentes as $d)
                  <tr>
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}" >{{ $count++ }}°</td>
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}" > <a href="{{  route('adpe-discente', [ 'adpe_id' => $adpe->id, 'militar_id' => $d->id ]) }}">{{$d->pgrad->sigla}}  {!! \App\Util::negritoFuncional($d->nome_completo, $d->user->nome) !!}</a> </td>
                    <!-- style="background-color:#1a237e; color:#FFF" -->
                    <td class="{{ $d->adpe($adpe->id)->getColor() }}" >{{ $d->nota }}</td>
                  </tr>
                @empty
                  <p>Nenhuma Turma cadastrada</p>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>


@stop

@section('js')
  <script type="text/javascript">
    @include('charts.adpe-turma-js')
  </script>
@stop
