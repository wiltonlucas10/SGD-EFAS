@extends('adpe.adpe-page')

@section('content')


  @can('super-user')
    @include('adpe.painel-administrativo')
  @endcan

  <div class="card" style="background-color:#FFF">
    <div class="card-header" style="background-color:#006064  ;color:#FFF">
      <div class="card-title">
        GDE - Gestão de desempenho escolar
      </div>
    </div>

    <div class="card-body">

      <div class="row">
        <!-- Inicio  -->
        <div class="col-12 col-sm-6 col-md-12">
            <a class="btn btn-success float-right" href="{{ route('adpe-create') }}"><i class="fas fa-plus"></i></a>
        </div>
        <!-- FIM  -->
        <br>
        <br>
        <table class="table table-hover">
          <thead>
            <tr>
              <th>Titulo</th>
              <th>Data Inicio</th>
              <th>Data Final</th>
              <th style="text-align:center">Campos Avaliados</th>
              <th style="text-align:center">Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @forelse($adpes as $adpe)
              <tr>
                <td @if($adpe->status == 'publicada') class="bg-primary" @endif> <a href="{{ route('adpe', $adpe->id) }}" style="display:block; width:100%; height:100%">{{ $adpe->titulo }}</a> </td>
                <td @if($adpe->status == 'publicada') class="bg-primary" @endif>{{ $adpe->data_inicio->format('d/m/Y') }} </td>
                <td @if($adpe->status == 'publicada') class="bg-primary" @endif>{{ $adpe->data_final->format('d/m/Y') }}</td>
                <td @if($adpe->status == 'publicada') class="bg-primary" @endif style="text-align:center">
                  @can('edit-adpe')
                  <div class="row justify-content-md-center">
                    <form class="" action="{{ route('adpe-edit-lista-campos') }}" method="get">
                      <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                      <button class="btn" type="submit">{{ $adpe->lista_campos->count() }}</button>
                      <button class="btn" type="submit"><i class="fas fa-edit"></i></button>
                    </form>
                  </div>
                  @else
                    {{ $adpe->lista_campos->count() }}
                  @endcan
                </td>
                <td @if($adpe->status == 'publicada') class="bg-primary" @endif style="text-align:center">{{ $adpe->status }}</td>
                <td @if($adpe->status == 'publicada') class="bg-primary" @endif>
                  @can('edit-adpe')
                    <div class="row float-right">
                      <form class="" action="{{ route('adpe-edit') }}" method="get">
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <input type="hidden" name="curso" value="{{ $curso }}">
                        <button class="btn" type="submit"><i class="fas fa-edit"></i></button>
                      </form>
                      @if($adpe->status == "fechada")
                      <!-- Se fechada pode ser aberta ou publicada -->
                      <form class="" action="{{ route('adpe-abrir') }}" method="post">
                        @csrf
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <input type="hidden" name="curso" value="{{ $curso }}">
                        <button class="btn" type="submit" data-toggle="tooltip" data-placement="top" title="Abrir GDE"><i class="fas fa-folder-open"></i></button>
                      </form>

                      <form class="" action="{{ route('adpe-revisar') }}" method="post">
                        @csrf
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <input type="hidden" name="curso" value="{{ $curso }}">
                        <button class="btn" type="submit" data-toggle="tooltip" data-placement="top" title="Enviar para revisão"><i class="fas fa-folder-open"></i></button>
                      </form>

                      @elseif($adpe->status == "revisao")
                      <form class="" action="{{ route('adpe-publicar') }}" method="post">
                        @csrf
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <input type="hidden" name="curso" value="{{ $curso }}">
                        <button class="btn" type="submit" data-toggle="tooltip" data-placement="top" title="Publicar GDE"><i class="far fa-newspaper"></i></button>
                      </form>
                      @elseif($adpe->status == "aberta")
                      <!-- Se aberta pode ser fechada -->
                      <form class="" action="{{ route('adpe-fechar') }}" method="post">
                        @csrf
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <input type="hidden" name="curso" value="{{ $curso }}">
                        <button class="btn" type="submit" data-toggle="tooltip" data-placement="top" title="Fechar GDE"><i class="fas fa-folder"></i></button>
                      </form>
                      @elseif($adpe->status == "publicada")
                      <!-- Se publicada pode ser fechada -->
                      <form class="" action="{{ route('adpe-fechar') }}" method="post">
                        @csrf
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <input type="hidden" name="curso" value="{{ $curso }}">
                        <button class="btn" type="submit" data-toggle="tooltip" data-placement="top" title="Fechar GDE"><i class="fas fa-folder"></i></button>
                      </form>
                      @endif
                      @can('delete-adpe')
                        <form class="" action="{{ route('adpe-delete') }}" method="post">
                          @csrf
                          @method('DELETE')
                          <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                          <button class="btn text-danger" type="submit" data-toggle="tooltip" data-placement="top" title="Excluir GDE"><i class="fas fa-trash"></i></button>
                        </form>
                      @endcan
                    </div>
                  @endcan
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6"> Nenhuma ADPE encontrada.</td>
              </tr>

            @endforelse
          </tbody>
        </table>

      </div>
    </div>
  </div>
@stop

@section('js')
<script type="text/javascript">
  $('[data-toggle="tooltip"]').tooltip();
</script>
@stop
