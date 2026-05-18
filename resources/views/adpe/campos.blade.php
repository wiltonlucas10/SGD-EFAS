@extends('adpe.adpe-page')

@section('content')

<div class="row mb-3">
  <div class="col-sm-12 d-flex justify-content-between">
    <a class="btn btn-primary mb-2" href="{{ URL::previous() }}">
      <i class="fa fa-arrow-left mr-2"></i>
      <span class="font-weight-bold">Voltar</span>
    </a>

    <a class="btn btn-success mb-2" href="{{ route('adpe-campos-create') }}">
      <i class="fas fa-plus mr-1"></i>
      <span class="font-weight-bold">Adicionar item</span>
    </a>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-header bg-titulo text-uppercase text-center">
    <h3 class="m-0">Itens Avaliados</h3>
  </div>

  <div class="card-body">
    <div class="table-responsive" style="max-height: 70vh; overflow-y: auto;">
      <table class="table table-striped table-hover w-100">
        <thead class="bg-dark text-white text-uppercase text-center align-middle"
               style="position: sticky; top: 0; z-index: 1;">
          <tr>
            <th style="width: 25%">Item</th>
            <th style="width: 45%">Descrição</th>
            <th style="width: 15%">Pontuação</th>
            <th style="width: 15%">Ações</th>
          </tr>
        </thead>
        <tbody>
          @forelse($campos as $c)
            <tr class="text-center align-middle">
              <td class="align-middle">{{ $c->titulo }}</td>
              <td class="align-middle text-justify">{{ $c->descricao }}</td>
              <td class="align-middle font-weight-bold" 
                  style="color: {{ $c->pontuacao >= 0 ? '#28a745' : '#dc3545' }};">
                {{ $c->pontuacao }}
              </td>
              <td class="align-middle">
                <form action="{{ route('adpe-delete') }}" method="POST" style="display:inline;">
                  @csrf
                  <input type="hidden" name="id" value="{{ $c->id }}">
                  <button type="submit" class="btn btn-sm btn-danger" title="Excluir item"
                          onclick="return confirm('Tem certeza que deseja excluir este item?');">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted py-4">
                Nenhum item encontrado.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Toast popup centralizado com moldura e header vermelhos --}}
<div id="toast-container" style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 2000; min-width: 300px; max-width: 500px;">
    <div class="toast border border-danger shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-delay="4000">
        <div class="toast-header bg-danger text-white" id="toast-header">
            <strong class="mr-auto" id="toast-title"></strong>
            <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="toast-body bg-white" id="toast-body" style="color: #000;"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    @if(session('toast'))
        var toastData = @json(session('toast'));
        var toastEl = document.querySelector('#toast-container .toast');
        var header = document.getElementById('toast-header');
        var title = document.getElementById('toast-title');
        var body = document.getElementById('toast-body');

        if(toastData.type === 'success') {
            header.className = 'toast-header bg-success text-white'; // sucesso ainda verde
            title.innerText = 'Sucesso';
        } else {
            header.className = 'toast-header bg-danger text-white'; // erro vermelho
            title.innerText = 'Erro';
        }

        body.innerText = toastData.message;
        body.style.fontSize = '16px';
        body.style.fontWeight = 'bold';
        body.style.textAlign = 'center';

        var toast = new bootstrap.Toast(toastEl);
        toast.show();
    @endif
});
</script>


@stop

