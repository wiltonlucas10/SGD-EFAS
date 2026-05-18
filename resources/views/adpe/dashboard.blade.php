@extends('adpe.adpe-page')

@section('content')


  @can('super-user')
    @include('adpe.painel-administrativo')
  @endcan
  

  <div class="col-sm-12 d-flex justify-content-end mb-2 px-0">
    <a class="btn btn-adicionar" href="{{ route('adpe-create') }}">
      <i class="fas fa-plus mr-1"></i>
      <span class="font-weight-bold">Adicionar GDE</span>
    </a>
  </div>

  <div class="card" style="background-color:#FFF">
    <div class="card-header bg-primary">
      <div class="card-title">
        <span class="font-weight-bold text-uppercase">
          GDE - Gestão de desempenho escolar
        </span>
      </div>
    </div>
    <div class="card-body">
      <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
        <table class="table table-striped table-hover w-100">
          <thead class="bg-dark text-white text-uppercase text-center align-middle"
                style="position: sticky; top: 0; z-index: 1;">
            <tr>
              <th style="width: 20%">Título</th>
              <th style="width: 12%">Data Início</th>
              <th style="width: 12%">Data Final</th>
              <th style="width: 15%">Campos Avaliados</th>
              <th style="width: 15%">Status</th>
              <th style="width: 26%">Ações</th>
            </tr>
          </thead>
          <tbody>
            @forelse($adpes as $adpe)
              <tr class="text-center align-middle {{ $adpe->status == 'publicada' ? 'bg-light' : '' }}">
               <td class="align-middle text-center">
                  <a class="text-dark">
                    {{ $adpe->titulo }} 
                  </a>
                </td>
                <td class="align-middle">{{ $adpe->data_inicio->format('d/m/Y') }}</td>
                <td class="align-middle">{{ $adpe->data_final->format('d/m/Y') }}</td>
                <td class="align-middle">
                  @can('edit-adpe')
                    <form action="{{ route('adpe-edit-lista-campos') }}" method="get" class="d-flex justify-content-center align-items-center">
                      <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <button class="btn btn-default d-flex align-items-center" type="submit" style="gap: 0.5rem; border-color: #6c757d;">
                            <span class="badge badge-default" style="border: 1px solid #6c757d">{{ $adpe->lista_campos->count() }}</span>
                              <i class="fas fa-edit mb-1"></i>
                        </button>
                    </form>

                  @else
                    {{ $adpe->lista_campos->count() }}
                  @endcan
                </td>
                <td class="align-middle">{{ ucfirst($adpe->status) }}</td>
                <td class="align-middle">
                  <div class="d-flex justify-content-center flex-wrap">

                    <form action="{{ route('adpe', $adpe->id) }}" method="get" class="m-1">
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <button class="btn btn-sm btn-default" type="submit" data-toggle="tooltip" title="Visualizar ADPE"><i class="fas fa-eye"></i></button>
                      </form>

                    @can('edit-adpe')
                      <form action="{{ route('adpe-edit') }}" method="get" class="m-1">
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <input type="hidden" name="curso" value="{{ $curso }}">
                        <button class="btn btn-sm btn-default" type="submit" data-toggle="tooltip" title="Editar ADPE"><i class="fas fa-edit"></i></button>
                      </form>

                      @if($adpe->status == 'fechada')
                        <form action="{{ route('adpe-abrir') }}" method="post" class="m-1">
                          @csrf
                          <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                          <input type="hidden" name="curso" value="{{ $curso }}">
                          <button class="btn btn-sm btn-success" type="submit" data-toggle="tooltip" title="Abrir ADPE"><i class="fas fa-folder-open"></i></button>
                        </form>

                        <form action="{{ route('adpe-revisar') }}" method="post" class="m-1">
                          @csrf
                          <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                          <input type="hidden" name="curso" value="{{ $curso }}">
                          <button class="btn btn-sm btn-warning" type="submit" data-toggle="tooltip" title="Enviar para Revisão"><i class="fas fa-check"></i></button>
                        </form>
                      @elseif($adpe->status == 'revisao')
                        <form action="{{ route('adpe-publicar') }}" method="post" class="m-1">
                          @csrf
                          <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                          <input type="hidden" name="curso" value="{{ $curso }}">
                          <button class="btn btn-sm btn-success" type="submit" data-toggle="tooltip" title="Publicar ADPE"><i class="far fa-newspaper"></i></button>
                        </form>
                      @elseif($adpe->status == 'aberta' || $adpe->status == 'publicada')
                        <form action="{{ route('adpe-fechar') }}" method="post" class="m-1">
                          @csrf
                          <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                          <input type="hidden" name="curso" value="{{ $curso }}">
                          <button class="btn btn-sm btn-info" type="submit" data-toggle="tooltip" title="Fechar ADPE"><i class="fas fa-folder"></i></button>
                        </form>
                      @endif
                    @endcan

                    @can('delete-adpe')
                      <form action="{{ route('adpe-delete') }}" method="post" class="m-1">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="adpe_id" value="{{ $adpe->id }}">
                        <button class="btn btn-sm btn-danger" type="submit" data-toggle="tooltip" title="Excluir ADPE"><i class="fas fa-trash"></i></button>
                      </form>
                    @endcan
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">Nenhuma ADPE encontrada.</td>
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
