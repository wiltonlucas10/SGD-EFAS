
@extends('sgd-page')
@section('title', 'Dashboard')


@section('content2')
    <div class="card">
    @can('create-aac')
      <div class="card-header" >
        <div class="col-12">
          <h3>Relatório de fatos acadêmicos por discentes</h3>
        </div>
      </div>

      <div class="card-body">

      <form class="form" action="{{ route('relatorio-fatos-discente') }}" method="post" >
        @csrf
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
              <label for="data_inicio">N° PM: </label>
              <input class="form-control" type="number" name="nro_policia" value="{{ $discente != null?$discente->user->nro_policia:'' }}"/>
            </div>
          </div>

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
            <!-- <div class="form-group">
              <label for="limit">Qtd registros: </label>
              <input class="form-control" type="number" name="limit" value="{{ $limit }}"/>
            </div> -->
          </div>

          <!-- <div class="col-sm-12 col-md-2">
            <div class="form-group">
              <label for="limit">Turmas: </label>
              <select class="form-control" name="turma">
                <option value="">Todas as turmas</option>
              </select>
            </div>
          </div> -->
          <div class="col-sm-12 col-md-4">
            <div class="form-group float-right">
              <br>
              <button type="submit" href="#" class="btn btn-primary">Gerar relatório</button>
            </div>
          </div>
        </div>

      </form>
      <hr>
      @if($discente != null)
        <div class="row">
          <div class="col-sm-12 col-md-2 text-center">
            <img class="profile-user-img img-fluid img-circle"
               id="foto"
               style="margin:0 auto;"
               src="{{ asset($discente->getUrlFoto()) }}"
               alt="User profile picture">
          </div>
          <div class="col-sm-12 col-md-10">
            <div class="row">
              <div class="col-sm-12 col-md-6" style="margin-bottom:25px;margin-top:10px">
                <strong>Discente: </strong> {{ $discente->pgrad->sigla }} {!! \App\Util::negritoFuncional($discente->nome_completo, $discente->user->nome ) !!}
                <br>
              </div>
              <div class="col-sm-12 col-md-4">
                <strong>Função atual: </strong> {{ $discente->dados->funcao_pm}}
              </div>
              <div class="col-sm-12 col-md-2">
                <form class="form float-right" action="{{ route('pdf-relatorio-fatos-discente') }}" method="post" >
                @csrf
                      <input class="form-control" type="hidden" name="militar_id" value="{{ $discente->id }}"/>
                      <input class="form-control" type="hidden" name="nro_policia" value="{{ $discente->user->nro_policia }}"/>
                      <input class="form-control" type="hidden" name="data_inicio" value="{{ $data_inicio }}"/>

                      <input class="form-control" type="hidden" name="data_final" value="{{ $data_final }}"/>

                      <input class="form-control" type="hidden" name="limit" value="{{ $limit }}"/>
                    <button type="submit" target="_blank" data-toggle="tooltip" data-placement="top" title="Gerar PDF" href="#"class="btn btn-default"><i class="fas fa-file-pdf text-danger"></i></submit>
                </form>
              </div>

              <div class="col-sm-12 col-md-3">
                <strong>Fatos positivos: </strong> {{ $discente->fatos->where('data_hora', '>', $data_inicio)->where('data_hora', '<', $data_final)->where('tipo_fato_id', 1)->where('status_fato_id', '<>', 1)->count() }}
              </div>
              <div class="col-sm-12 col-md-3">
                <strong>Fatos negativos: </strong> {{ $discente->fatos->where('data_hora', '>', $data_inicio)->where('data_hora', '<', $data_final)->where('tipo_fato_id', 2)->where('status_fato_id', '<>', 1)->count() }}
              </div>
              <div class="col-sm-12 col-md-3">
                <strong>Fatos neutros: </strong> {{ $discente->fatos->where('data_hora', '>', $data_inicio)->where('data_hora', '<', $data_final)->where('tipo_fato_id', 3)->where('status_fato_id', '<>', 1)->count() }}
              </div>
            </div>
          </div>
        </div>
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th></th>
              <th>Data</th>
              <th>Comunicante</th>
              <th>Descricao do fato</th>
              <th>Tipo de fato</th>
              <th>
              </th>
            </tr>
          </thead>
          <tbody>
            @forelse($fatos as $f)
            <tr>
              <th>{{ $count++ }}</th>
              <td>{{ $f->data_hora->format('d/m/Y H:i') }}</td>
              <td>{{ $f->comunicante->pgrad->sigla }} {!! \App\Util::negritoFuncional($f->comunicante->nome_completo, $f->comunicante->user->nome) !!}</td>
              <td>{{ $f->descricao }}</td>
              <td>{{ $f->tipo_fato->titulo }}</td>
              <td>{{ $f->status->titulo }}</td>
            </tr>
            @empty
            @endforelse
          </tbody>
        </table>
      @endif
      </div>
      @endcan

    </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
