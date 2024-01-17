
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

  <h1>
    Atividades de adequação de comportamento
  </h1>
  <br>
  @can('create-aac')
  <a class="btn btn-default" href="{{ route('new-aac') }}">Adicionar nova AAC</a>
  @endcan
@stop

@section('content2')
  <div class="card" >

    <div class="card-body">
      <table id="table-aacs" class="table table-hover" width="100%">
          <thead>
            <tr>
              <th>
                ID
              </th>
              <th>
                Data e Hora
              </th>
              <th>
                Descrição
              </th>
              <th>
                Status
              </th>
              <th>

              </th>
            </tr>
          </thead>
          <tbody>
          @forelse($aacs as $aac)
            <tr>
              <td class="align-middle text-center">
                {{ $aac->id }}
              </td>
              <td class="align-middle text-center">
                {{ $aac->data_hora->format('d/m/Y H\Hi') }}
              </td>
              <td class="align-middle" style="text-transform: uppercase; ">
                {{ $aac->descricao}}
              </td>
              <td class="align-middle" style="text-transform:capitalize">
                <span style="font-size:15px" class="badge

                  @if ($aac->status->id == 1)
                      bg-primary
                  @elseif ($aac->status->id == 2)
                      bg-success
                  @elseif ($aac->status->id == 3)
                      bg-secondary
                  @else
                      bg-info
                  @endif

                ">
                @if(Carbon\Carbon::parse($aac->data_hora) > Carbon\Carbon::parse(now()))
                  @if($aac->status->id == 2)
                    Aguardando execução
                  @else
                    {{ $aac->status->titulo }}
                  @endif
                @else
                  {{ $aac->status->titulo }}
                @endif
                </span>
              </td>
              <td style="text-align:right;width:100px" class="align-middle">
                <a href="#" class="button"><span class="fas fa-eye-open fa-lg"></span></a>
                &nbsp
                <a href="{{ route('edit-aac', [$aac->id]) }}" class="button"><i class="fas fa-edit fa-lg text-dark"></i></a>
                &nbsp
                @if ($aac->status->id == 2)
                <a href="{{ route('pdf-aac', [$aac->id])}}" target="_blank" class="button" data-toggle="tooltip" data-placement="top" title="Gerar PDF"><i class="fas fa-file-pdf fa-lg text-danger" ></i></a>
                @endif
                <!-- <a href="#" class="button"><span class="fas fa-trash fa-lg"></span></a> -->
                <!-- <form action="{{ route('delete-aac', $aac->id)}}" method="post">
                  @csrf
                  @method('DELETE')
                  <a class="button" type="submit"><span class="fas fa-trash fa-lg"></span></a>
                </form> -->

              </td>
            </tr>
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

    });
    </script>
@stop
