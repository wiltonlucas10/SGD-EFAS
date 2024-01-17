
@extends('sgd-page')
@section('title', 'Dashboard')
@can('read-user')


@section('content2')
    <div class="card">

      <div class="card-header bg-success" >
        <div class="col-12">
          <h3>Relatório de fatos acadêmicos positivos por discente</h3>
        </div>
      </div>

      <div class="card-body">

      <form class="form" action="{{ route('relatorio-positivas') }}" method="post" >
        @csrf
        <input type="hidden" name="curso" value="{{ $curso }}">
        <div class="row">


          <!-- <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label for="data_inicio">Tipo fato: </label>
              <select class="form-control" name="tipo_fato">
                <option value="1">Positivo</option>
                <option value="2">Negativo</option>
              </select>
            </div>
          </div> -->

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label for="data_inicio">Data inicial: </label>
              <input class="form-control" type="date" name="data_inicio" value="{{ $data_inicio }}"/>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label for="data_final">Data final: </label>
              <input class="form-control" type="date" name="data_final" value="{{ $data_final }}"/>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label for="limit">Turmas: </label>
              <select class="form-control" name="pelotao_id">

                  <option value="">Todas as turmas</option>
                @forelse($pelotoes as $p)
                  <option value="{{ $p->id }}" @if($pelotao_id == $p->id) selected @endif>{{ $p->titulo }}</option>
                @empty
                  <option value="" disabled>Nenhuma turma disponivel</option>
                @endforelse
              </select>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label for="limit">Qtd registros: </label>
              <input class="form-control" type="number" name="limit" value="{{ $limit }}"/>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <br>
              <a href="#" class="btn btn-success" >Positivas</a>
              <a href="{{ route('relatorio-negativas') }}" class="btn btn-secondary" disabled>Negativas</a>
            </div>
          </div>

          <div class="col-sm-12 col-md-2">
            <div class="form-group float-right">
              <br>
              <button type="submit" href="#" class="btn btn-primary">Gerar relatório</button>
            </div>
          </div>
        </div>

      </form>
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th></th>
              <th>Nome</th>
              <th>Turma</th>
              <th>Positivas</th>
              <th>Negativas</th>
              <th>
                <form class="form" action="{{ route('pdf-relatorio-positivas') }}" method="post" >
                  @csrf
                        <input class="form-control" type="hidden" name="data_inicio" value="{{ $data_inicio }}"/>

                        <input class="form-control" type="hidden" name="data_final" value="{{ $data_final }}"/>
                        <input class="form-control" type="hidden" name="pelotao_id" value="{{ $pelotao_id }}"/>

                        <input class="form-control" type="hidden" name="limit" value="{{ $limit }}"/>
                      <button type="submit" data-toggle="tooltip" data-placement="top" title="Gerar PDF" href="#"class="btn btn-default"><i class="fas fa-file-pdf text-danger"></i></submit>
                </form>
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse($discentes as $d)
            <tr>
              <th>{{ $count++ }}</th>
              <td> <a href="{{ route('profile-id', ['id' => $d->user_id ]) }}">{{ $d->sigla }} {!! \App\Util::negritoFuncional($d->nome_completo, $d->nome) !!}</a> </td>
              <td>{{ $d->pelotao!=null?$d->pelotao->titulo:'' }}</td>
              <td>{{ $d->positivas }}</td>
              <td>{{ $d->negativas }}</td>
              <td></td>
            </tr>
            @empty
            @endforelse

            <tr>
              <th>Total</th>
              <td></td>
              <td></td>
              <td>{{ $total_positivas }}</td>
              <td>{{ $total_negativas }}</td>
              <td></td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
@endcan