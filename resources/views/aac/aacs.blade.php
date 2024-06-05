@extends('sgd-page')
@section('title', 'AAC')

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

  <h1>Atividades de adequação de comportamento</h1>
  <br>
  @can('create-aac')
    <a class="btn btn-default" href="{{ route('new-aac') }}">Adicionar nova AAC</a>
    <a class="btn btn-default" href="{{ route('new-aac-col') }}">Adicionar nova AAC Coletiva</a>
  @endcan
@stop

@section('content2')
  <div class="card">
    <div class="card-body">
      <table id="table-aacs" class="table table-hover" width="100%">
        <thead>
          <tr>
            <th>ID</th>
            <th>Data e Hora</th>
            <th>Descrição</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          @forelse($aacs as $aac)
            <tr>
              <td class="align-middle text-center">{{ $aac->id }}</td>
              <td class="align-middle text-center">{{ $aac->data_hora->format('d/m/Y H\Hi') }}</td>
              <td class="align-middle" style="text-transform: uppercase;">{{ $aac->descricao }}</td>
              <td class="align-middle" style="text-transform:capitalize">
                <span style="font-size:15px" class="badge
                  @if ($aac->status->id == 1) bg-primary
                  @elseif ($aac->status->id == 2) bg-success
                  @elseif ($aac->status->id == 3) bg-secondary
                  @else bg-info @endif">
                  @if(Carbon\Carbon::parse($aac->data_hora) > Carbon\Carbon::parse(now()))
                    @if($aac->status->id == 2) Aguardando execução
                    @else {{ $aac->status->titulo }} @endif
                  @else {{ $aac->status->titulo }} @endif
                </span>
              </td>
              <td style="text-align:right;width:100px" class="align-middle">
                <a href="#" class="button"><span class="fas fa-eye-open fa-lg"></span></a>
                &nbsp
                <a href="{{ route('edit-aac', [$aac->id]) }}" class="button"><i class="fas fa-edit fa-lg text-dark"></i></a>
                &nbsp
                @if ($aac->status->id == 2)
                  <a href="{{ route('pdf-aac', [$aac->id])}}" target="_blank" class="button" data-toggle="tooltip" data-placement="top" title="Gerar PDF"><i class="fas fa-file-pdf fa-lg text-danger"></i></a>
                @endif

                @if ($aac->status->id == 1 || $aac->status->id == 4)
                  @can('aac-especial')
                      <a href="#" class="button" data-toggle="modal" data-target="#aacModal-{{ $aac->id }}" data-toggle="tooltip" data-placement="top" title="Área Restrita SAdm">
                          <i class="fas fa-lock fa-lg text-dark"></i>
                      </a>
                  @else
                      <a id="notAccEspecial" href="#" class="button" data-toggle="tooltip" data-placement="top" title="Área Restrita SAdm">
                          <i class="fas fa-lock fa-lg text-dark"></i>
                      </a>
                  @endcan
                @endif
              </td>
            </tr>

            @can('aac-especial')
              @if ($aac->status->id == 1 || $aac->status->id == 4)
                <div class="modal fade" id="aacModal-{{ $aac->id }}" tabindex="-1" role="dialog" aria-labelledby="aacModalLabel-{{ $aac->id }}" aria-hidden="true">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="aacModalLabel-{{ $aac->id }}">AAC Especial</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="modal-body">
                        <form action="{{ route('aac-especial', [$aac->id]) }}" method="POST">
                          @csrf
                          <input type="hidden" name="aac_id" value="{{ $aac->id }}">
                          <div class="form-group">
                            <label for="militaresDropdown-{{ $aac->id }}">Selecione o militar</label>
                            <select id="militaresDropdown-{{ $aac->id }}" name="militar" class="form-control militaresDropdown">
                              <option value="" selected disabled>Selecione um militar</option>
                              @foreach ($militares as $m)
                                <option value="{{ $m->id }}">{{ $m->nro_policia }} - {{ $m->nome }}</option>
                              @endforeach
                            </select>
                          </div>
                          <button type="submit" class="btn btn-primary">Adicionar</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              @endif
            @endcan
          @empty
            <p> Nenhuma AAC cadastrada.</p>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@stop

@section('plugins.Datatables', true)

@section('js')
  <!-- Select2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <!-- Select2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <script type="text/javascript">
    $(document).ready(function() {
      $('#table-aacs').DataTable({
        "language": {
          "lengthMenu": "Exibindo _MENU_ registros por página",
          "zeroRecords": "Nada encontrado",
          "info": "Exibindo _PAGE_ de _PAGES_",
          "infoEmpty": "Nenhum registro disponível",
          "infoFiltered": "(Total de _MAX_ registros)",
          "search": "Buscar:",
          "previous": "Anterior",
          "next": "Próxima",
        },
        "aaSorting": [[ 0, 'desc' ]],
        "columnDefs": [
          { "orderable": false, "targets": [1, 4] }
        ],
      });

      $('[data-toggle="tooltip"]').tooltip();

      $('.delete').click(function(e){
        e.preventDefault() // Don't post the form, unless confirmed
        if (confirm('Tem certeza que quer excluir este AAC?')) {
          // Post the form
          $(e.target).closest('form').submit() // Post the surrounding form
        }
      });

      // Inicializa Select2 para todos os dropdowns com a classe .militaresDropdown
      $('.militaresDropdown').select2({
        placeholder: 'Selecione o militar',
        allowClear: true,
        width: '100%'
      });
    });

    /*document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('notAccEspecial').addEventListener('click', function(event) {
            event.preventDefault();
            alert('Você não tem acesso a esta área.');
        });
    });*/
  </script>
@stop