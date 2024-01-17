@extends('sgd-page')

@section('content')
  <div class="card" style="background-color:#CCC">
    <div class="card-header" style="background-color:#1b5e20;color:#FFF">
      <div class="card-title">
        Militares Importados para o sistema
      </div>
    </div>
    <div class="card-body">

      <div class="row">
        <div class="col-sm-12 col-md-10">
        </div>
        <div class="col-sm-12 col-md-2 ">
          <a class="btn btn-primary float-right" href="{{ route('import-militares') }}">Voltar</a>
        </div>
      </div>
      <br>
      <div class="row">

        <div class="col">
          <table class="table">
            <thead>
              <tr>
                <th></th>
                <th>Nº PM</th>
                <th>Nome</th>
                <th>P/Grad</th>
                <th>Turma/Pelotão</th>
                <th>Cia</th>
                <th>Curso</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
                @forelse($rows as $m)
                <tr>
                  <td> <strong>{{ $m->count+1 }}</strong>  </td>
                  <td>{{ $m->user->nro_policia }}</td>
                  <td>{!! \App\Util::negritoFuncional($m->nome_completo, $m->user->nome) !!}</td>
                  <td>{{ $m->pgrad->sigla }} PM</td>
                  <td>{{ $m->pelotao->titulo }}</td>
                  <td>{{ ($m->pelotao->ca!=null?$m->pelotao->ca->titulo:'') }}</td>
                  <td>{{ $m->pelotao->curso->titulo }}</td>
                  <td><span style="@if($m->novo) color:green @else color:red @endif "> @if($m->novo) Cadastrado com sucesso! @else Já Cadastrado @endif</span></td>
                </tr>
                @empty

                @endforelse
            </tbody>
          </table>
        </div>

      </div>

    </div>
  </div>

@stop
