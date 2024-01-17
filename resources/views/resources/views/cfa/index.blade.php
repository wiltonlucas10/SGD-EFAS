
@extends('sgd-page')
@section('title', 'Militares')

@section('content_header')

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
      </ul>
    </div><br />
  @endif
  @if(session()->get('success'))
    <div class="alert alert-success">
      {{ session()->get('success') }}
    </div><br />
  @endif

  <h1>
    CFA
  </h1>
  <br>
  @can('create-fato')
  <a class="btn btn-default" href="{{ route('new-fato') }}">Adicionar nova CFA</a>
  @endcan
@stop

@section('content2')
<div class="card" >
  <div class="card-body" >
      <table id="table-fatos" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                Pelotão
              </th>
              <th>
                Comunicado
              </th>
              <th>
                Comunicante
              </th>
              <th>
                Tipo de Fato
              </th>
              <th>
                Data do fato
              </th>
              <th>
                status do fato
              </th>
              <th width="130px">

              </th>
            </tr>
            <tr>
              <form class="float-right" action="{{ route('fatos') }}" method="get">
                <th>
                    <input type="hidden" name="search" value="buscar">
                    <select class="form-control" name="search_pelotao_id">
                      <option value="">TODAS</option>
                      @forelse($pelotoes as $p)
                        <option value="{{ $p->id }}" @if($search_pelotao_id == $p->id) selected @endif>{{ $p->titulo }}</option>
                      @empty
                        <option value="" disabled>Nenhuma turma disponível</option>
                      @endforelse
                    </select>
                </th>
                <th>
                  <input class="form-control" type="text" placeholder="Comunicado" name="search_comunicado" value="{{ $search_comunicado != ''?$search_comunicado:'' }}">
                </th>
                <th>
                  @can('super-user')
                    <input class="form-control" type="text" placeholder="Comunicante" name="search_comunicante" value="{{ $search_comunicante != ''?$search_comunicante:'' }}">
                  @endcan
                </th>
                <th>
                  <select class="form-control" name="search_tipo_fato_id">
                    <option value="">TODOS</option>
                    @forelse($tipos_fato as $f)
                      <option value="{{ $f->id }}" @if($search_tipo_fato_id == $f->id) selected @endif>{{ $f->titulo }}</option>
                    @empty
                      <option value="" disabled>Nenhuma tipo de fato disponível</option>
                    @endforelse
                  </select>
                </th>
                <th>
                  <input class="form-control" type="hidden" placeholder="Data" name="search_data" value="{{ $search_data != ''?$search_data:'' }}">
                </th>
                <th>
                  <select class="form-control" name="search_status_fato_id">
                    <option value="">TODOS</option>
                    @forelse($status_fatos as $sf)
                      <option value="{{ $sf->id }}" @if($search_status_fato_id == $sf->id) selected @endif>{{ $sf->titulo }}</option>
                    @empty
                      <option value="" disabled>Nenhuma status disponível</option>
                    @endforelse
                  </select>
                </th>
                <th>
                  <input class="form-control btn-primary" type="submit" name="" value="Filtrar">
                </th>
              </form>
            </tr>
          </thead>
          <tbody>
          @forelse($fatos as $fato)
            <tr style="font-size:13px">
              <td >
                {{ $fato->comunicado->pelotao->titulo }}
              </td>
              <td >
                {{ $fato->comunicado->pgrad->sigla }} {{ $fato->comunicado->user->nome }}
              </td>
              <td>
                {{ $fato->comunicante->pgrad->sigla }} {{ $fato->comunicante->user->nome }}
              </td>
              <td>
                {{ $fato->tipo_fato->titulo }}
              </td>
              <td>
                {{ $fato->data_hora->format('d/m/Y H:i') }}
              </td>
              <td>
                {{ $fato->status->titulo }}
              </td>
              <td style="text-align:right;">
                <div class="row float-right">
                  <a href="{{ route('view-fato', [$fato->id]) }}" class="button"><span class="fas fa-eye fa-lg"></span></a>
                  &nbsp
                  &nbsp

                  @if($fato->status_fato_id == 1)
                    @can('edit-fato')
                      <a href="{{ route('edit-fato', [$fato->id]) }}" class="button"><span class="fas fa-edit fa-lg"></span></a>
                      &nbsp
                    @endcan
                    &nbsp
                    @can('excluir-fato')
                      <form action="{{ route('delete-fato', $fato->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <a type="submit" class="button delete text-danger"><span class="fas fa-trash fa-lg"></span></a>
                      </form>
                      &nbsp
                    @endcan
                  @endif
                </div>

              </td>
            </tr>
          @empty
            <p> Nenhuma CFA cadastrado.</p>
          @endforelse
        </tbody>
      </table>
      {{ $fatos->withQueryString()->links() }}
  </div>
</div>
@stop

@section('plugins.Datatables', true)
@section('js')
    <script type="text/javascript">
    $(document).ready(function() {

      $('.delete').click(function(e){
            e.preventDefault() // Don't post the form, unless confirmed
            if (confirm('Tem certeza que quer excluir este fato?')) {
                // Post the form
                $(e.target).closest('form').submit() // Post the surrounding form
            }
        });

    });
    </script>
@stop
