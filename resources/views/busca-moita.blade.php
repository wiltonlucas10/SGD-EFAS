
@extends('sgd-page')
@section('title', 'Dashboard')

@section('content_header')
    <h1>Busca por Habilidades</h1>
@stop

@section('content2')
    <div class="card">
      <form class="form" action="{{ route('busca-habilidades') }}" method="get">

        <div class="card-header bg-primary">
          <div class="card-title">
            <div class="form-group">
              <div class="input-group input-group-sm">
                <input type="text" class="form-control" id="search" name="search" placeholder="Digite a habilidade" target-npm="true" value="{{ $search }}">
                <span class="input-group-append">
                  <button type="submit" class="btn btn-primary btn-lg" data-toggle="modal" data-target="#buscaOnpm">
                    Buscar
                  </button>
                  &nbsp; {{ $result->count()>0?$result->count().' resultados encontrados':(empty($search)?'':'Nenhum resultado encontrado') }}
                </span>
              </div>
            </div>
          </div>
        </div>

        @if($result->count()>0)
        <div class="card-body">
          <table class="table">
            <thead>
              <tr>
                <th></th>
                <th>Nome</th>
                <th>Turma</th>
                <th>Formação</th>
                <th>Habilidades</th>
              </tr>
            </thead>
            <tbody>
              @forelse($result as $row)
              <tr>
                <td><img id="foto-testemunha" class="img-circle" src="{{ asset( $row->militar->getUrlFoto() ) }}" height="100px" alt="User Image"></td>
                <td> <a href="{{ route('profile-id', $row->militar->user->id) }}">{{ $row->militar->pgrad->sigla }} {!! \App\Util::negritoFuncional($row->militar->nome_completo, $row->militar->user->nome) !!}</a> </td>
                <td>{{ $row->militar->pelotao->titulo }}</td>
                <td>{{ $row->formacao_academica }}</td>
                <td>{{ $row->habilidades }}</td>
              </tr>
              @empty

              @endforelse
            </tbody>
          </table>
        </div>
        @endif
      </form>
    </div>
@stop

@section('js')
    <script> console.log('Hi!'); </script>
@stop
