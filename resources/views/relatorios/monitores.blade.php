@extends('sgd-page')
@section('title', 'Relatório Monitores')
@can('read-user')


@section('content2')
    <div class="card">

      <div class="card-header bg-primary" >
        <div class="col-12">
          <h3>Relatório de fatos acadêmicos por Sgt Monitor</h3>
        </div>
      </div>

      <div class="card-body">

      <form class="form" action="{{ route('relatorio-cfas-monitores') }}" method="post" >
        @csrf
        <div class="row">
          <div class="col-sm-12 col-md-3">
            <div class="form-group float-left">
              <label for="data_inicio">Data inicial:</label>
              <input  class="form-control" type="date" name="data_inicio" value="{{ $data_inicio }}">
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div class="form-group float-left">
              <label for="data_inicio">Data final:</label>
              <input  class="form-control" type="date" name="data_final" value="{{ $data_final }}">
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div class="form-group float-right">
              <label for="data_inicio">Sgt Monitor:</label>
              <select  class="form-control" name="id_monitor">
                <option value="">Selecione...</option>
                  @forelse($monitores as $m)
                    <option value="{{ $m->id }}" @if($monitor != null && $monitor->id == $m->militar->id) selected @endif>{{ $m->militar->pgrad->sigla }} {{ $m->nome }}</option>
                  @empty

                @endforelse
              </select>
            </div>
          </div>
          <div class="col-sm-12 col-md-3">
            <div class="form-group float-right">
              <br>
              <button type="submit" href="#" class="btn btn-primary">Gerar relatório</button>
            </div>
          </div>
      </form>



        @if($monitor != null)
          <div class="col-sm-12 col-md-12">
            <div class="row">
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
            </div>
          <hr>
          <div class="col-sm-12 col-md-12">
            <form class="form" action="{{ route('pdf-relatorio-cfas-monitor') }}" method="post"  target="_blank">
                @csrf
                <input type="hidden" name="data_inicio" value="{{ $data_inicio }}">
                <input type="hidden" name="data_final" value="{{ $data_final }}">
                <input type="hidden" name="monitor" value="{{ $monitor->id }}">
              <div class="form-group float-right">
                <br>
                <button type="submit" class="btn btn-danger"> <i class="fas fa-file-pdf"></i></button>
              </div>
            </form>
          </div>
          </div>

        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>Turma</th>
                <th>Positivas</th>
                <th>Negativas</th>
                <th>Total </th>
              </tr>
            </thead>
            <tbody>
            <?php $total_positivas = 0; $total_negativas = 0; ?>
            @forelse(App\Pelotao::where('titulo', 'like', '%TURMA%')->get() as $p)
            <?php
              // <!-- Conta os fatos positivos arquivados com registro. -->
              $qtd_positivas = App\Fato::where('tipo_fato_id', 1)->where('status_fato_id', 2)->
              join('militars', 'militars.id', '=', 'fatos.comunicado_id')->
              join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')->

              where('pelotaos.id', $p->id)->
              where('fatos.comunicante_id', $monitor->id)
              ->where('data_hora', '>', $data_inicio != null?$data_inicio:'0000-00-00')
              ->where('data_hora', '<', $data_final)
              ->count();
              // <!-- Conta os fatos negativos que não foram arquivados sem registro. -->
              $qtd_negativas = App\Fato::where('tipo_fato_id', 2)->where('status_fato_id','<>', 3)->
              join('militars', 'militars.id', '=', 'fatos.comunicado_id')->
              join('pelotaos', 'pelotaos.id', '=', 'militars.pelotao_id')->
              where('pelotaos.id', $p->id)->
              where('fatos.comunicante_id', $monitor->id)
              ->where('data_hora', '>', $data_inicio != null?$data_inicio:'0000-00-00')
              ->where('data_hora', '<', $data_final)
              ->count();
              $total = $qtd_positivas + $qtd_negativas;

              //calcula a quantidade total, para isso acrescenta a quantidade de positivas e negativas nas respectivas variaveis
              $total_positivas += $qtd_positivas;
              $total_negativas += $qtd_negativas;

             ?>
            <tr>
              <th> <a href="{{ route('relatorio-cfas-monitor-detalhado', array('monitor' => $monitor->id, 'pelotao'=> $p->id, 'data_inicio' => $data_inicio, 'data_final' => $data_final )) }}">{{ $p->titulo }}</a> </th>
              <td>{{ $qtd_positivas }}</td>
              <td>{{ $qtd_negativas }}</td>
              <td>{{ $total }}</td>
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
      </div>

    @endif

    </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
@endcan