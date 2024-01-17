@extends('sgd-page')
@section('title', 'Relatório Monitores')


@section('content2')
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
      </div>
      <div class="col-sm-6 float-right">
        <a class="btn btn-primary float-right" href="{{ URL::previous() }}">Voltar</a>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>

    <div class="card">

      <div class="card-header bg-primary" >
        <div class="col-12">
          <h3>Relatório de fatos acadêmicos detalhado por Turma</h3>
        </div>
      </div>

      <div class="card-body">

        @if($monitor != null)
          <div class="col-sm-12 col-md-12">
            <div class="row">

              <div class="col-sm-12 col-md-10">
                <div class="row">
                  <div class="col-sm-12 col-md-6" style="margin-bottom:25px;margin-top:10px">
                    <h2>{{ $pelotao->titulo }} - {{ $pelotao->ca->titulo }} - {{ $pelotao->curso->titulo }}</h2>
                  </div>
                </div>
              </div>

              <div class="col-sm-12 col-md-2 text-center">
                <img class="profile-user-img img-fluid img-circle"
                id="foto"
                style="margin:0 auto;"
                src="{{ asset($monitor->getUrlFoto()) }}"
                alt="User profile picture">
              </div>
              <div class="col-sm-12 col-md-10">
                <div class="row">
                  <div class="col-sm-12 col-md-6" style="margin-bottom:25px;margin-top:10px">
                    <strong>Monitor: </strong> <a href="{{ route('profile-id', $monitor->user_id) }}"> {{ $monitor->pgrad->sigla }} {!! \App\Util::negritoFuncional($monitor->nome_completo, $monitor->user->nome ) !!} </a>
                    <br>
                  </div>
                </div>
              </div>

              <div class="col-sm-12 col-md-10">
                <div class="row">
                  <div class="col-sm-12 col-md-6" style="margin-bottom:25px;margin-top:10px">
                    <strong>Périodo: </strong> {{ (new Carbon\Carbon($data_inicio))->format('d/m/Y') }} à {{ (new Carbon\Carbon($data_final))->format('d/m/Y') }} </a>
                    <br>
                  </div>
                </div>
              </div>

            </div>
          <hr>
          </div>

        <div class="table-responsive">
          <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Positivas</th>
              <th>Negativas</th>
              <th>Total </th>
            </tr>
          </thead>
          <tbody>
            <?php $total_positivas = 0; $total_negativas = 0; ?>
            @forelse($discentes as $d)

            <tr>
              <th> <a href="{{ route('profile-id', $d->user->id) }}"> {{ $d->pgrad->sigla }} {{ $d->user->nome }}</a> </th>
              <td> {{ $d->positivas }}</td>
              <td> {{ $d->negativas }} </td>
              <td> {{ $d->positivas + $d->negativas }} </td>
              <?php
                $total_positivas += $d->positivas;
                $total_negativas += $d->negativas;
              ?>
            </tr>
            @empty
            @endforelse

            <tr>
              <th>Total</th>
              <td>{{ $total_positivas }}</td>
              <td>{{ $total_negativas }}</td>
              <td>{{ $total_positivas + $total_negativas}}</td>
            </tr>
          </tbody>
        </table>
        </div>

        <!-- <hr>
        <h3>Relatório detalhado por discente</h3>
        <table class="table table-striped table-hover" id="discentes">
          <thead>
            <tr>
              <th>Nome</th>
              <th>Turma</th>
              <th>Positivas</th>
              <th>Negativas</th>
            </tr>
          </thead>
          <tbody>

            @forelse($discentes as $d)

            @empty

            @endforelse

          </tbody>
        </table> -->
      </div>

    @endif

    </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
